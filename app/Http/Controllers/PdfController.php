<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\TrainingResult;
use App\Models\Training;
use Throwable;

class PdfController extends Controller
{
    // Engine knobs
    private const WKHTML_BINARY = '/usr/bin/wkhtmltopdf';
    private const WKHTML_PRIMARY = true; // << use wkhtmltopdf first for speed
    private const PDF_MIN_BYTES = 1500;

    public function generateCertificate(Request $request, $traineeId)
    {
        // 0) Validate (same as before)
        $v = Validator::make(
            [
                'training_year_id' => $request->input('training_year_id'),
                'training_id'      => $request->input('training_id'),
                'trainee_id'       => $traineeId,
            ],
            [
                'training_year_id' => ['required','integer','min:1'],
                'training_id'      => ['required','integer','min:1','exists:trainings,id'],
                'trainee_id'       => ['required','integer','min:1'],
            ]
        );
        if ($v->fails()) {
            return response(
                "Invalid parameters:\n".implode("\n", $v->errors()->all()),
                422,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }

        try {
            // 1) Data build (unchanged semantics; adds QR SVG + light caching)
            [$traineeInfo, $trainingInfo, $trainingConfigurationInfo, $traineeRank, $certificateNo, $qrPng, $qrSvg, $photoData, $govLogoData]
                = $this->buildCertificateData($request, (int)$traineeId);

            // 2) Render Blade. For wkhtml (fast path), use file:// fonts & images (no base64).
            $isPdf = true;
            $html = view('traineeManagement.course-certification.pdf-certificate', [
                'request'                   => $request,
                'traineeInfo'               => $traineeInfo,
                'trainingConfigurationInfo' => $trainingConfigurationInfo,
                'trainingInfo'              => $trainingInfo,
                'traineeRank'               => $traineeRank,
                'certificateNo'             => $certificateNo,
                'qrPng'                     => $qrPng,   // Browsershot fallback
                'qrSvg'                     => $qrSvg,   // wkhtml primary (faster)
                'photoData'                 => $photoData,
                'govLogoData'               => $govLogoData,
                'isPdf'                     => $isPdf,
            ])->render();

            // 3) Only embed base64 fonts for Browsershot path (Chrome needs them for accuracy).
            $htmlForBrowsershot = $this->injectChromeFonts($html);

            if (config('app.debug')) {
                @file_put_contents(storage_path('app/cert-debug.html'), $html);
            }

            $displayName = 'certificate-'.$certificateNo.'.pdf';

            // ===== FAST PATH: wkhtmltopdf from memory (no disk I/O) =====
            if (self::WKHTML_PRIMARY) {
                try {
                    PDF::setBinary(self::WKHTML_BINARY);

                    $pdf = \PDF::loadHTML($html)
                        // speed-oriented options
                        ->setOption('quiet', true)
                        ->setOption('disable-javascript', true)
                        ->setOption('images', true)
                        ->setOption('enable-local-file-access', true)
                        ->setOption('dpi', 96)
                        // layout options
                        ->setOption('orientation', 'Landscape')
                        ->setOption('page-size', 'A4')
                        ->setOption('margin-top', 0)
                        ->setOption('margin-bottom', 0)
                        ->setOption('margin-left', 0)
                        ->setOption('margin-right', 0)
                        ->setOption('print-media-type', true)
                        ->setOption('disable-smart-shrinking', true);

                    $binary = $pdf->output(); // in-memory
                    $this->assertValidPdfBinary($binary);

                    // inline response without touching storage
                    return response($binary, 200, [
                        'Content-Type'        => 'application/pdf',
                        'Content-Disposition' => 'inline; filename="'.$displayName.'"',
                        'Content-Length'      => strlen($binary),
                    ]);
                } catch (Throwable $e) {
                    Log::warning('wkhtmltopdf fast path failed; falling back to Browsershot', [
                        'error' => $e->getMessage(),
                        'type'  => get_class($e),
                    ]);
                }
            }

            // ===== FALLBACK: Browsershot (Chromium) =====
            $tmpKey  = 'pdfs/'.'certificate-'.$certificateNo.'-'.now()->format('Ymd-His').'-'.Str::random(6).'.pdf';
            $outPath = Storage::path($tmpKey);
            @mkdir(dirname($outPath), 0775, true);

            Browsershot::html($htmlForBrowsershot)
                ->showBackground()
                ->emulateMedia('print')
                ->margins(0, 0, 0, 0)
                ->format('A4')
                ->landscape()
                // perf flags
                ->setOption('args', [
                    '--no-sandbox',
                    '--disable-gpu',
                    '--disable-dev-shm-usage',
                    '--disable-extensions',
                    '--single-process',
                    '--font-render-hinting=none',
                ])
                ->setOption('preferCSSPageSize', true)
                ->setOption('printBackground', true)
                ->setOption('displayHeaderFooter', false)
                ->timeout(90)
                ->savePdf($outPath);

            $this->assertValidPdf($outPath);

            return response()->file($outPath, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$displayName.'"',
            ]);

        } catch (Throwable $e) {
            Log::error('PDF generation failed', ['exception' => $e]);
            return response(
                "PDF generation failed.\n\n"
                .(config('app.debug') ? "Open this HTML to verify content:\n".storage_path('app/cert-debug.html')."\n\n" : '')
                ."Error: ".$e->getMessage(),
                500,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }
    }

    /**
     * Returns:
     * [$traineeInfo, $trainingInfo, $trainingConfigurationInfo, $traineeRank, $certificateNo, $qrPng, $qrSvg, $photoData, $govLogoData]
     */
    private function buildCertificateData(Request $request, int $traineeId): array
    {
        $base = TrainingResult::query()
            ->with([
                'member.memberNidInfo',
                'member.permanentAddress.union',
                'member.permanentAddress.ward',
                'member.permanentAddress.cityCorporation',
                'member.permanentAddress.pourashava',
                'member.permanentAddress.district',
                'member.permanentAddress.upazila',
                'training',
            ])
            ->where('training_year_id', $request->integer('training_year_id'))
            ->where('training_id',      $request->integer('training_id'));

        $orderedIds = (clone $base)->orderBy('trainee_id')->pluck('trainee_id');
        if ($orderedIds->isEmpty()) {
            abort(404, 'No qualified trainees found for the provided training context.');
        }

        $traineeInfo = (clone $base)->where('trainee_id', $traineeId)->firstOrFail();

        $traineeRank = $orderedIds->search($traineeId);
        if ($traineeRank === false) $traineeRank = 0;

        $trainingInfo = Training::findOrFail($request->integer('training_id'));
        $trainingConfigurationInfo = DB::table('training_configurations')
            ->where('training_year_id', $request->integer('training_year_id'))
            ->where('training_id',      $request->integer('training_id'))
            ->first();

        $certificateNo = sprintf('%s-%06d', (string)($trainingInfo->code ?? 'CERT'), ((int)$traineeRank) + 1);

        $member = $traineeInfo->member;
        $nid    = $member->memberNidInfo ?? null;
        $course = $traineeInfo->training->title ?? '';

        $qrPayload = "Certificate Number:{$certificateNo}\n"
                   . "Name:".($nid->name ?? '')."\n"
                   . "NID:".($nid->nid_no ?? '')."\n"
                   . "Phone:".($member->mobile_no ?? '')."\n"
                   . "Course Name: ".$course;

        // SPEED: prefer SVG (tiny, renders fast in wkhtml)
        $qrSvg = QrCode::format('svg')->size(90)->eye('circle')->generate($qrPayload);
        // Keep PNG for Browsershot fallback
        $qrPng = base64_encode(QrCode::format('png')->size(120)->eye('circle')->generate($qrPayload));

        // Images -> data URIs (small) with simple caching to avoid file reads
        $govLogoData = $this->cachedDataUri(public_path('img/svg/bd_govt_logo.svg'), 'image/svg+xml');

        $photoData = $govLogoData;
        $rel = $member->photo ?? null;
        if (is_string($rel) && $rel !== '') {
            $abs = public_path('storage/' . ltrim($rel, '/'));
            $photoData = $this->cachedDataUri($abs, $this->mimeFromPath($abs)) ?? $govLogoData;
        }

        return [
            $traineeInfo,
            $trainingInfo,
            $trainingConfigurationInfo,
            $traineeRank,
            $certificateNo,
            $qrPng,
            $qrSvg,
            $photoData,
            $govLogoData
        ];
    }

    /* ===================== helpers ===================== */

    /** For Chrome path only: embed fonts as base64 once (cache to RAM). */
    private function injectChromeFonts(string $html): string
    {
        $css = Cache::remember('font-css-solaiman-corsiva', 3600, function () {
            $solaiman = $this->fontFace(public_path('fonts/SolaimanLipi.ttf'), 'SolaimanLipi', 'truetype');
            $corsiva  = $this->fontFace(public_path('fonts/monotype-corsiva-bold.otf'), 'MonotypeCorsivaBold', 'opentype');
            $extra = "html,body{font-family:'SolaimanLipi',sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
.certificate-title,.ribbon{font-family:'MonotypeCorsivaBold','Times New Roman',Georgia,'DejaVu Serif',serif;font-style:italic;font-weight:700;color:#086D38;}";
            return "<style>{$solaiman}{$corsiva}{$extra}</style>";
        });
        return $this->injectIntoHead($html, $css);
    }

    private function fontFace(string $path, string $family, string $format = 'truetype'): string
    {
        if (!is_file($path)) return '';
        // 5MB cap
        $size = filesize($path);
        if ($size === false || $size <= 0 || $size > 5 * 1024 * 1024) return '';
        $b64  = base64_encode((string) @file_get_contents($path));
        $mime = $format === 'opentype' ? 'font/otf' : 'font/ttf';
        return "@font-face{font-family:'{$family}';src:url('data:{$mime};base64,{$b64}') format('{$format}');font-weight:normal;font-style:normal;font-display:swap;}";
    }

    /** In-memory PDF validation. */
    private function assertValidPdfBinary(string $binary, int $minBytes = self::PDF_MIN_BYTES): void
    {
        if (strlen($binary) < $minBytes || substr($binary, 0, 5) !== '%PDF-') {
            throw new \RuntimeException('Invalid/empty PDF binary.');
        }
    }

    /** On-disk PDF validation (Browsershot). */
    private function assertValidPdf(?string $path, int $minBytes = self::PDF_MIN_BYTES): void
    {
        if (!$path || !is_file($path) || filesize($path) < $minBytes) {
            throw new \RuntimeException('Renderer produced no/too-small PDF.');
        }
        $fh = fopen($path, 'rb');
        if ($fh) {
            $head = fread($fh, 5);
            fclose($fh);
            if ($head !== '%PDF-') {
                throw new \RuntimeException('Generated file is not a PDF.');
            }
        }
    }

    /** Insert CSS in <head>. */
    private function injectIntoHead(string $html, string $block): string
    {
        $count = 0;
        $new   = preg_replace('~<head[^>]*>~i', '$0'.$block, $html, 1, $count);
        return $count ? $new : ($block.$html);
    }

    /** tiny cached data-URI helper */
    private function cachedDataUri(string $absPath, ?string $mime, int $ttl = 3600): ?string
    {
        if (!is_file($absPath) || !$mime) return null;
        $key = 'datauri:'.md5($absPath.filemtime($absPath).$mime);
        return Cache::remember($key, $ttl, function () use ($absPath, $mime) {
            $size = filesize($absPath);
            if ($size === false || $size <= 0 || $size > 3 * 1024 * 1024) return null;
            $data = @file_get_contents($absPath);
            if ($data === false) return null;
            return 'data:'.$mime.';base64,'.base64_encode($data);
        });
    }

    private function mimeFromPath(string $abs): ?string
    {
        $ext = strtolower(pathinfo($abs, PATHINFO_EXTENSION));
        return match ($ext) {
            'svg'  => 'image/svg+xml',
            'jpg','jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            default => null,
        };
    }
}
