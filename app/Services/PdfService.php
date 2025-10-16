<?php

namespace App\Services;

use Mpdf\Mpdf;
use Illuminate\Support\Facades\File;

class PdfService
{
    public function makeFromView(string $view, array $data = [], string $cssPublicPath = null): Mpdf
    {
        // mPDF config: বাংলা/ইউনিকোড + A4 Landscape + zero margin (আপনার @page অনুযায়ী)
        $mpdf = new Mpdf([
            'mode'               => 'utf-8',
            'format'             => 'A4-L',
            'margin_top'         => 0,
            'margin_bottom'      => 0,
            'margin_left'        => 0,
            'margin_right'       => 0,
            'tempDir'            => storage_path('app/mpdf-temp'),
            'fontDir'            => [storage_path('fonts')],
            'fontdata'           => [
                'solaimanlipi' => ['R' => 'solaimanlipi.ttf'],
            ],
            'default_font'       => 'solaimanlipi',
            'autoScriptToLang'   => true,
            'autoLangToFont'     => true,
        ]);

        // External resource অনুমতি (remote image ইত্যাদি)
        $mpdf->setBasePath(public_path()); // CSS/ইমেজ রিলেটিভ হলে
        $mpdf->showImageErrors = true;

        // CSS থাকলে আলাদা পাসে লোড (সুপারিশকৃত)
        if ($cssPublicPath && File::exists($cssPublicPath)) {
            $css = File::get($cssPublicPath);
            $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
        }

        // Blade → HTML
        $html = view($view, $data)->render();
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

        return $mpdf;
    }
}
