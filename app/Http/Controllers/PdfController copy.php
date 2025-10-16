<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Browsershot\Browsershot;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\TrainingResult;
use App\Models\Training;
use Throwable;

class PdfController extends Controller
{
    /**
     * GET /pdf-certification/{traineeId}/generate
     * name: pdfCertification.generate
     */
    public function generateCertificate(Request $request, $traineeId)
    {
        try {
            // 1) Build data (your original query logic preserved)
            [$traineeInfo, $trainingInfo, $trainingConfigurationInfo, $traineeRank, $certificateNo, $qrPng, $photoData, $govLogoData]
                = $this->buildCertificateData($request, $traineeId);


            // 2) Render Blade (tell it we’re rendering for PDF + pass data-URI images)
            $html = view('traineeManagement.course-certification.pdf-certificate', [
                'request'                   => $request,
                'traineeInfo'               => $traineeInfo,
                'trainingConfigurationInfo' => $trainingConfigurationInfo,
                'trainingInfo'              => $trainingInfo,
                'traineeRank'               => $traineeRank,
                'certificateNo'             => $certificateNo,
                'qrPng'                     => $qrPng,       // base64 png string (no prefix)
                'photoData'                 => $photoData,   // data:image/...;base64,....
                'govLogoData'               => $govLogoData, // data:image/...;base64,....
                'isPdf'                     => true,
            ])->render();

/*             $html = $this->injectIntoHead($html, <<<CSS
            <style>
            @page { size: A4 landscape; margin: 0; }
            html, body { margin:0; padding:0; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            </style>
            CSS); */

            // Remove preconnect/preload (no network in PDF)
            //$html = preg_replace('~<link[^>]+rel=["\']pre(connect|load)["\'][^>]*>~i', '', $html);
            

            // 3) Embed fonts (data-URI) & full-bleed page (margin:0)
            // Bangla: SolaimanLipi
/*             $html = $this->injectFont(
                $html,
                public_path('fonts/SolaimanLipi.ttf'),
                'SolaimanLipi',
                'truetype',
                // global base + full-bleed page
                "html,body{font-family:'SolaimanLipi',sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
                 @page{size:A4 landscape;margin:0;}"
            ); */

            $html = $this->injectFont(
    $html,
    public_path('fonts/SolaimanLipi.ttf'),
    'SolaimanLipi',
    'truetype',
    "html,body{font-family:'SolaimanLipi',sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact;}"
);

            // English display: Monotype Corsiva Bold (your file)
            $html = $this->injectFont(
                $html,
                public_path('fonts/monotype-corsiva-bold.otf'),
                'MonotypeCorsivaBold',
                'opentype',
                // apply to headings/ribbon (tweak as you like)
                ".certificate-title,.ribbon{font-family:'MonotypeCorsivaBold','Times New Roman',Georgia,'DejaVu Serif',serif;font-style:italic;font-weight:700;color:#086D38;}",
            );

            // 5) Save HTML for easy debugging
            @file_put_contents(storage_path('app/cert-debug.html'), $html);

            // 6) Prepare output path (unique file) + user-friendly name
            $outDir = storage_path('app/pdfs');
            if (!is_dir($outDir)) @mkdir($outDir, 0775, true);
            $displayName = 'certificate-'.$certificateNo.'.pdf';
            $outPath     = $outDir.'/certificate-'.$certificateNo.'-'.date('Ymd-His').'-'.bin2hex(random_bytes(3)).'.pdf';

            // 7) Primary: Browsershot (Chromium) — best for CSS/backgrounds
            try {

 /*            $bs = Browsershot::html($html)
            ->showBackground()
            ->emulateMedia('print')
            ->deviceScaleFactor(2)
            //->format('A4')                     // ✅ রাখুন
            ->landscape()                      // ✅ রাখুন
            ->margins(0, 0, 0, 0)
            ->setOption('preferCSSPageSize', true)
            ->setOption('displayHeaderFooter', false)
            //->setOption('scale', 1)
            //->windowSize(1130, 802)            // ✅ একটু বড় viewport, যেন ডান/নিচে কাটে না
            ->waitUntilNetworkIdle()->timeout(120)
            ->setChromePath('/usr/bin/chromium-browser')
            ->setNodeBinary('/usr/bin/node')
            ->setChromeArguments([
                '--no-sandbox','--disable-setuid-sandbox','--disable-dev-shm-usage',
                '--headless=new','--disable-gpu','--hide-scrollbars',
            ]); */

           // ...
/*             $bs = Browsershot::html($html)
                ->showBackground()
                ->emulateMedia('print')
                ->margins(0, 0, 0, 0)
                ->format('A4')
                ->landscape()
                ->setOption('preferCSSPageSize', true)
                ->setOption('printBackground', true) // যেন ব্যাকগ্রাউন্ড ইমেজ প্রিন্ট হয়
                ->setOption('displayHeaderFooter', false)
                // ->setOption('scale', 1) // ❌ scale:1 মাঝে মাঝে অতিরিক্ত জুম করে
                ->setOption('scale', 0.99) // 💡 0.99 সেট করে দেখুন, স্কেলিং সমস্যা এড়ানোর জন্য
                ->setOption('viewport', [2970, 2100])
                ->timeout(120); */
// ...




                $bs->savePdf($outPath);
                if (!is_file($outPath) || filesize($outPath) < 1000) {
                    throw new \RuntimeException('Browsershot produced no/too-small PDF.');
                }

                return response()->file($outPath, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="'.$displayName.'"',
                ]);
            } catch (Throwable $e) {
                Log::warning('Browsershot failed — falling back to wkhtmltopdf', ['msg' => $e->getMessage()]);
            }

            // 8) Fallback: wkhtmltopdf (Snappy)
            PDF::setBinary('/usr/bin/wkhtmltopdf'); // ensure correct binary

            /* $pdf = \PDF::loadHTML($html)
            ->setOption('orientation', 'Landscape')       // অবশ্যই দিতে হবে
            ->setOption('page-size', 'A4')
            ->setOption('margin-top', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('disable-smart-shrinking', true)
            ->setOption('zoom', 1)
            ->setOption('dpi', 144)
            ->setOption('enable-local-file-access', true)
            ->setOption('print-media-type', true)
            ->setOption('images', true);
 */

/*             $pdf = \PDF::loadHTML($html)
            ->setOption('orientation', 'Landscape')
            ->setOption('page-size', 'A4')
            ->setOption('margin-top', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('disable-smart-shrinking', true)
            // ->setOption('zoom', 1) // ❌ zoom:1 বাদ দিন
            // ->setOption('dpi', 144) // ❌ dpi:144 বাদ দিন
            ->setOption('enable-local-file-access', true) // ফাইল অ্যাক্সেসের জন্য গুরুত্বপূর্ণ
            ->setOption('print-media-type', true) // ব্যাকগ্রাউন্ড প্রিন্টের জন্য গুরুত্বপূর্ণ
            ->setOption('images', true)
            ->setOption('no-stop-slow-scripts', true); // টাইমআউট এড়াতে */


                       PDF::setBinary('/usr/bin/wkhtmltopdf');

            $pdf = \PDF::loadHTML($html)
            ->setOption('orientation', 'Landscape')
            ->setOption('page-size', 'A4')
            ->setOption('margin-top', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('disable-smart-shrinking', true)
            // ->setOption('zoom', 1) // ❌ এই দুটি লাইন পুরোপুরি বাদ দিন
            // ->setOption('dpi', 144) // ❌
            ->setOption('enable-local-file-access', true)
            ->setOption('print-media-type', true) // ব্যাকগ্রাউন্ড প্রিন্টের জন্য গুরুত্বপূর্ণ
            ->setOption('images', true)
            ->setOption('no-stop-slow-scripts', true);



            $pdf->save($outPath);
            if (!is_file($outPath) || filesize($outPath) < 1000) {
                throw new \RuntimeException('wkhtmltopdf produced no/too-small PDF.');
            }

            return response()->file($outPath, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$displayName.'"',
            ]);

        } catch (Throwable $e) {
            Log::error('PDF generation failed', ['exception' => $e]);
            return response(
                "PDF generation failed.\n\nOpen this HTML to verify content:\n".storage_path('app/cert-debug.html')."\n\nError: ".$e->getMessage(),
                500,
                ['Content-Type' => 'text/plain; charset=utf-8']
            );
        }
    }

    /**
     *  original data fetching — unchanged structure.
     * Returns: [$traineeInfo, $trainingInfo, $trainingConfigurationInfo, $traineeRank, $certificateNo, $qrPng, $photoData, $govLogoData]
     */
    private function buildCertificateData(Request $request, $traineeId): array
    {
        $baseQuery = TrainingResult::with([
            'member.memberNidInfo',
            'member.permanentAddress.union',
            'member.permanentAddress.ward',
            'member.permanentAddress.cityCorporation',
            'member.permanentAddress.pourashava',
            'member.permanentAddress.district',
            'member.permanentAddress.upazila',
            'training',
        ])
        ->where('training_year_id', $request->training_year_id)
        ->where('training_id',      $request->training_id);

        $totalQualified = (clone $baseQuery)->get();

        $traineeInfo = (clone $baseQuery)
            ->where('trainee_id', $traineeId)
            ->firstOrFail();

        $trainingConfigurationInfo = DB::table('training_configurations')
            ->where('training_year_id', $request->training_year_id)
            ->where('training_id',      $request->training_id)
            ->first();

        $trainingInfo = Training::findOrFail($request->training_id);

        $traineeRank = $totalQualified->search(
            fn($item) => (string)$item->trainee_id === (string)$traineeId
        );
        if ($traineeRank === false) $traineeRank = 0;

        $certificateNo = sprintf('%s-%06d', (string)$trainingInfo->code, $traineeRank + 1);

        // QR payload
        $member = $traineeInfo->member;
        $nid    = $member->memberNidInfo ?? null;
        $course = $traineeInfo->training->title ?? '';

        $qrPayload = "Certificate Number:{$certificateNo}\n"
                   . "Name:".($nid->name ?? '')."\n"
                   . "NID:".($nid->nid_no ?? '')."\n"
                   . "Phone:".($member->mobile_no ?? '')."\n"
                   . "Course Name: ".$course;

        $qrPng = base64_encode(
            QrCode::format('png')->size(120)->eye('circle')->generate($qrPayload)
        );

        // Images -> data URIs
        $govLogoData = $this->dataUriIfExists(public_path('img/svg/bd_govt_logo.svg'), 'image/svg+xml');

        $photoData = $govLogoData; // fallback to logo
        $rel = $member->photo ?? null;
        if ($rel) {
            $abs = public_path('storage/' . ltrim($rel, '/'));
            if (is_file($abs)) {
                $ext  = strtolower(pathinfo($abs, PATHINFO_EXTENSION));
                $mime = match ($ext) {
                    'jpg','jpeg' => 'image/jpeg',
                    'png'        => 'image/png',
                    'gif'        => 'image/gif',
                    'webp'       => 'image/webp',
                    default      => 'application/octet-stream',
                };
                $photoData = $this->dataUriIfExists($abs, $mime, $govLogoData) ?? $govLogoData;
            }
        }

        return [
            $traineeInfo,
            $trainingInfo,
            $trainingConfigurationInfo,
            $traineeRank,
            $certificateNo,
            $qrPng,
            $photoData,
            $govLogoData
        ];
    }

    /* ===================== helpers ===================== */

    /** Inject a <style> block right after <head> (or prepend if no <head>). */
    private function injectIntoHead(string $html, string $block): string
    {
        $count = 0;
        $new   = preg_replace('~<head[^>]*>~i', '$0'.$block, $html, 1, $count);
        return $count ? $new : ($block.$html);
    }

    /** Generic font injector: embed TTF/OTF as data-URI and optionally append CSS. */
    private function injectFont(string $html, string $fontPath, string $family, string $format = 'truetype', string $extraCss = ''): string
    {
        if (!is_file($fontPath)) return $html;
        $b64  = base64_encode(file_get_contents($fontPath));
        $mime = $format === 'opentype' ? 'font/otf' : 'font/ttf';

        $css = "<style>
@font-face{
  font-family:'{$family}';
  src:url('data:{$mime};base64,{$b64}') format('{$format}');
  font-weight:normal; font-style:normal; font-display:swap;
}
{$extraCss}
</style>";

        // Remove existing @font-face for this family to avoid duplicates
        $pattern = '~@font-face\s*\{[^}]*font-family\s*:\s*[\'"]'.$family.'[\'"][^}]*\}~i';
        $html = preg_replace($pattern, '', $html);
        return $this->injectIntoHead($html, $css);
    }

    /** File -> data URI or fallback. */
    private function dataUriIfExists(string $absPath, string $mime, ?string $fallback = null): ?string
    {
        if (!is_file($absPath)) return $fallback;
        $data = @file_get_contents($absPath);
        return $data === false ? $fallback : 'data:'.$mime.';base64,'.base64_encode($data);
    }
}
