<?php

namespace App\Services;

use Carbon\Carbon;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\OfficeOrderUpload;
use Exception;

class PdfEsignService
{
    /**
     * Generate and sign PDF document (OfficeOrder, WorkOrder, Corrigendum, etc.)
     *
     * @param  mixed   $training
     * @param  string  $docType       workorder | officeorder | corrigendum
     * @param  string  $docPath       storage path (e.g. office_order_file/temp)
     * @param  string  $authSignUserName
     * @param  string  $authSignUserNameHindi
     * @return string|null   Final signed PDF path or null on failure
     */
    public function generateFileWithEsign(string $editorHtml, string $docPath, $filename, string $authSignUserName, string $authSignUserNameHindi): ?string
    {
        try {

            if (!$editorHtml) {
                throw new Exception("No editor HTML found");
            }

            // 2️⃣ Add Signature HTML
            $now = Carbon::now('Asia/Kolkata')->format('d.m.Y H:i:s') . ' IST';
            $signatureHtml = '
<div style="padding:8px 12px; font-size:12px;text-align:right;">
    <p style="margin:0;"><strong>Digitally Signed By: </strong>' . e($authSignUserName) . '</p>
    <p style="margin:0;"><strong>Date:</strong> ' . e($now) . '</p>
</div>';

            $updatedEditorHtml = preg_replace_callback(
                '/^(.*signature.*)$/m',
                fn($matches) => $signatureHtml . "\n" . $matches[1],
                $editorHtml,
                1
            );

            // 3️⃣ Generate Initial PDF using mPDF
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
                        'R' => 'NotoSansDevanagari-Regular.ttf',
                        'B' => 'NotoSansDevanagari-Bold.ttf',
                        'I' => 'NotoSansDevanagari-Italic.ttf',
                        'BI' => 'NotoSansDevanagari-BoldItalic.ttf'
                    ],
                ],
                'default_font' => 'freeserif'
            ]);

            $mpdf->WriteHTML($updatedEditorHtml, \Mpdf\HTMLParserMode::HTML_BODY);

            // Ensure directory
            if (!Storage::disk('custom_storage')->exists($docPath)) {
                Storage::disk('custom_storage')->makeDirectory($docPath, 0777, true, true);
            }

            $pdfFileName =  time() . '.pdf';
            $pdfPath = $docPath . '/' . $pdfFileName;
            $pdfContent = $mpdf->Output('', 'S');
            Storage::disk('custom_storage')->put($pdfPath, $pdfContent);

            // 4️⃣ Overlay signature with FPDI
            if (Storage::disk('custom_storage')->exists($pdfPath)) {
                $existingPdfPath = Storage::disk('custom_storage')->path($pdfPath);
                $fpdf = new Fpdi();
                $pageCount = $fpdf->setSourceFile($existingPdfPath);

                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $fpdf->AddPage();
                    $templateId = $fpdf->importPage($pageNo);
                    $fpdf->useTemplate($templateId);

                    if ($pageNo === $pageCount) {
                        $fpdf->SetFont('Arial', '', 10);
                        $fpdf->SetXY(130, 197);
                        // $fpdf->Write(0, 'Digitally Signed By: ' . $authSignUserName);
                        // $fpdf->SetXY(130, 202);
                        // $fpdf->Write(5, 'Date: ' . $now);
                    }
                }

                // Save final file
                $storagePath = storage_path("{$docPath}");
                if (!file_exists($storagePath)) {
                    mkdir($storagePath, 0755, true);
                }
            
                $finalFullPath = $storagePath . '/' . $filename;
                $fpdf->Output($finalFullPath, 'F');

                // Downgrade PDF version to 1.4 using Ghostscript
                $tempPath = str_replace('.pdf', '_v1.4.pdf', $finalFullPath);
                $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile=\"$tempPath\" \"$finalFullPath\"";
                exec($command);
                if (file_exists($tempPath)) {
                    unlink($finalFullPath);
                    rename($tempPath, $finalFullPath);
                }
                return file_exists($finalFullPath); 
            }
            return false;
        } catch (Exception $e) {
            Log::error("Document eSign generation failed" . $e->getMessage());
            return null;
        }
    }
}
