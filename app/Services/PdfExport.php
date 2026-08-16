<?php

namespace App\Services;

use Illuminate\Http\Response;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class PdfExport
{
    private static function makeMpdf(array $options = []): Mpdf
    {
        return new Mpdf(array_merge([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 12,
            'margin_bottom' => 12,
            'default_font' => 'dejavusans',
            'directionality' => 'rtl',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ], $options));
    }

    public static function download(string $view, array $data, string $filename, array $options = []): Response
    {
        $html = view($view, $data)->render();
        $mpdf = self::makeMpdf($options);
        $mpdf->WriteHTML($html);

        return response($mpdf->Output($filename, Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public static function save(string $view, array $data, string $path, array $options = []): void
    {
        $html = view($view, $data)->render();
        $mpdf = self::makeMpdf($options);
        $mpdf->WriteHTML($html);
        $mpdf->Output($path, Destination::FILE);
    }
}
