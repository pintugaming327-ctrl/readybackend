<?php

namespace App\Services;

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Illuminate\Support\Facades\Storage;

class PdfService
{
    /**
     * Generate a PDF from HTML content
     *
     * @param string $html
     * @param string $directory
     * @param string|null $fileName
     * @return string PDF file path (relative to storage disk)
     * @throws \Mpdf\MpdfException
     */
    public function generatePdf(string $html, string $directory = 'pdf/temp', string $fileName = null): string
    {
        // Configure fonts
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData + [
                'NotoSansDevanagari' => [
                    'R'  => 'NotoSansDevanagari-Regular.ttf',
                    'B'  => 'NotoSansDevanagari-Bold.ttf',
                    'I'  => 'NotoSansDevanagari-Italic.ttf',
                    'BI' => 'NotoSansDevanagari-BoldItalic.ttf',
                ],
            ],
            'default_font' => 'freeserif'
        ]);

        // Write content
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

        // File name
        $fileName = $fileName ?? ('generated_' . time() . '.pdf');
        $pdfPath = $directory . '/' . $fileName;

        // Ensure directory exists
        if (!Storage::disk('custom_storage')->exists($directory)) {
            Storage::disk('custom_storage')->makeDirectory($directory, 0777, true, true);
        }

        // Save PDF to storage
        $pdfContent = $mpdf->Output('', 'S');
        Storage::disk('custom_storage')->put($pdfPath, $pdfContent);

        return $pdfPath;
    }
}
