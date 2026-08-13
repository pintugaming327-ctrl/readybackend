<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\OfficeOrderUpload;
use Illuminate\Http\Request;
use App\Services\ESignService;
use App\Models\FinancialYear;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\UserLoginService;
use Carbon\Carbon;
use Crypt;
use DOMDocument;
use Exception;
use Illuminate\Support\Facades\Http;
use Log;
use Session;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use setasign\Fpdi\Fpdi;
use Storage;


class ESignController extends Controller
{

    protected $esignService;
    public function __construct(ESignService $esignService)
    {
    
        $this->esignService = $esignService;
    }
    public function index(Request $request)
    {
        return view('backend.esign.index');
    }
    public function submit(Request $request)
    {
        // Generate image
        $fileName = 'your_pdf_file.png';
        $imageFileName = $this->esignService->generateImage($fileName);
        // Create PDF
        $docPath = $this->esignService->createPdf($imageFileName);
        $training = Crttraining::findorfail($request->training_id);
        $officeOrderDoc = OfficeorderController::generateOfficerOrderPdf($training);
        // Sign XML
        $signXML = $this->esignService->signXml($officeOrderDoc, $request->training_id);
        // Return the signed XML in a hidden input for form submission
        return view('backend.esign.submit', [
            'signXML' => $signXML,
            'txn' => "999-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999),
            'training_id' => $request->training_id,
        ]);
    }
    public function response(Request $request, $training, $authid)
    {
        // dd($request->session(),$training,$authid,$request->input('respon'));
        //   dd($request->all(),$request->query('respon'),$request->input('respon'));
        $financialYear = FinancialYear::orderByDesc('start_date')->get();
        try {
            // $training=305;
            $training = Crypt::decrypt($training);
            $authid = Crypt::decrypt($authid);
            $userLogin = User::where('active', 1)->where('id', $authid)->orderBy('created_at', 'desc')->first();
            UserLoginService::loginById($authid);
            // Ensure 'respon' is present in POST data
            if (!$request->has('respon') || empty($request->input('respon'))) {

                return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'No response data received.']);
            }
            $training = Crttraining::findOrFail($training); // Automatically throws a 404 error if not found
            $authSignUserName = User::where('id', $training->officeOrder->signing_authority)->pluck('last_name')->first();
            $authSignUserNameHindi = User::where('id', $training->officeOrder->signing_authority)->pluck('name_hindi')->first();
            // $authSignUserName = 'Lavkush Singh';
            // Get the URL-encoded data from the POST request
            $urlEncodedData = $request->input('respon');
            $xml = new \SimpleXMLElement($request->input('respon'));
            $certificate = (string)$xml->UserX509Certificate;
            $signatureValue = (string)$xml->Signature->SignatureValue;
            $signedInfo = $xml->Signature->SignedInfo->asXML();
            // dd($signedInfo, $pemCert);
            // dd($this->verifyXmlSignature($signedInfo, $signatureValue, $certificate));
            // dd($urlEncodedData);
            //$decoded_cert = base64_decode($urlEncodedData);
            $decoded_cert = base64_decode($certificate);
            $cert_pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($decoded_cert), 64, "\n") . "-----END CERTIFICATE-----";
            // Step 3: Parse the certificate using OpenSSL
            //    dd($cert_pem);
            $cert_info = openssl_x509_parse($cert_pem);
            // dd($cert_info);
            if ($cert_info === false) {
                return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'Failed to parse certificate.']);
            }

            // Step 4: Validate the certificate
            if ($cert_info['subject']['CN'] !== $authSignUserName) {
                return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'Certificate does not match the signing authority.']);
            }
            // $this->generateOfficeOrderwithEsign($training, $authSignUserName, $authSignUserNameHindi);
            // If validation passes
            // return response()->json(['message' => 'Certificate verified successfully.'], 200);
            //  return view('backend.officeorder.all')->withSuccess(['message' => 'Certificate verified successfully']);
            // return view('backend.officeorder.all', compact('financialYear'))->with('success', 'Certificate verified successfully');
            //} catch (\Exception $e) {
            // Handle errors such as failed decryption or model lookup
            //  return view('backend.officeorder.all', compact('financialYear'))->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
            // }

            //  Generate signed office order
            $isGenerated = $this->generateOfficeOrderwithEsign($training, $authSignUserName, $authSignUserNameHindi);
            if ($isGenerated) {
                return view('backend.officeorder.all', compact('financialYear'))
                    ->with('success', 'Certificate verified and Office Order generated successfully.');
            } else {
                return view('backend.officeorder.all', compact('financialYear'))
                    ->withErrors(['message' => 'Certificate verified but failed to generate Office Order.']);
            }
        } catch (\Exception $e) {
            return view('backend.officeorder.all', compact('financialYear'))
                ->withErrors(['message' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function parseEsignXml($xmlString)
    {
        // Assume the XML is stored in a string variable
        // $xmlString = $request->input('xml'); // Or get from file or HTTP response
        try {
            $xml = new \SimpleXMLElement($xmlString);
            $errCode = (string)$xml['errCode'];
            $errMsg = (string)$xml['errMsg'];
            $status = (string)$xml['status'];
            $resCode = (string)$xml['resCode'];
            $txn = (string)$xml['txn'];
            $certificate = (string)$xml->UserX509Certificate;
            $signatureValue = (string)$xml->Signature->SignatureValue;
            $signedInfo = (string)$xml->Signature->SignedInfo;;
            return response()->json([
                'errCode' => $errCode,
                'errMsg' => $errMsg,
                'status' => $status,
                'resCode' => $resCode,
                'txn' => $txn,
                'certificate' => $certificate,
                'signatureValue' => $signatureValue,
                'signedInfo' => $signedInfo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to parse XML',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function verifyXmlSignature(string $signedInfoXml, string $signatureValueBase64, string $userX509Base64): bool
    {
        // Decode the user certificate from base64
        $der = base64_decode($userX509Base64, true);
        if ($der === false) {
            throw new Exception("Invalid base64 for X509 Certificate");
        }
        // Convert DER to PEM
        $certPem = "-----BEGIN CERTIFICATE-----\n" .
            chunk_split(base64_encode($der), 64, "\n") .
            "-----END CERTIFICATE-----\n";
        // Load SignedInfo and canonicalize
        $doc = new DOMDocument();
        $doc->loadXML($signedInfoXml);
        $c14nSignedInfo = $doc->C14N(true, false);
        // Decode signature
        $signature = base64_decode($signatureValueBase64, true);
        if ($signature === false) {
            throw new Exception("Invalid base64 for SignatureValue");
        }
        // Load public key
        $pubKey = openssl_pkey_get_public($certPem);
        if (!$pubKey) {
            throw new Exception("Invalid certificate PEM format.");
        }
        // Verify using SHA1
        // $result = openssl_verify($c14nSignedInfo, $signature, $pubKey, OPENSSL_ALGO_SHA1);
        $result = openssl_verify($c14nSignedInfo, $signature, $pubKey, OPENSSL_ALGO_SHA256);
        // Free resources
        openssl_free_key($pubKey);
        // Handle errors
        if ($result === -1) {
            while ($msg = openssl_error_string()) {
                error_log("OpenSSL error: " . $msg);
            }
            throw new Exception("OpenSSL verification error occurred.");
        }
        return $result === 1;
    }
    public function generateOfficeOrderwithEsign($training, $authSignUserName, $authSignUserNameHindi)
    {
        try {
            $editorHtml = $training->officeOrder->officeOrderLog()->where('final_submit', 1)->pluck('editor_details')->first();

            if (!$editorHtml) {
                return false; // No office order content found
            }

            $now = Carbon::now('Asia/Kolkata')->format('Y.m.d H:i:s') . ' IST';
            $signedName = e($authSignUserName);
            $authSignfullName = $authSignUserNameHindi . ' / ' . $authSignUserName;

            $signatureHtml = '
<div style="padding:8px 12px; font-size:12px;text-align:right;">
    <p style="margin:0;"><strong>Digitally Signed By: </strong>' . e($authSignUserName) . '</p>
    <p style="margin:0;"><strong>Date:</strong> ' . e($now) . '</p>
</div>';

            $findclassName = "signature";
            $updatedEditorHtml = preg_replace_callback(
                '/^(.*' . preg_quote($findclassName, '/') . '.*)$/m',
                function ($matches) use ($signatureHtml) {
                    return $signatureHtml . "\n" . $matches[1];
                },
                $editorHtml,
                1
            );

            // ✅ Generate PDF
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

            $directory = 'office_order_file/temp';
            $pdfFileName = 'ckeditor_content_' . time() . '.pdf';
            $pdfPath = $directory . '/' . $pdfFileName;

            if (!Storage::disk('custom_storage')->exists($directory)) {
                Storage::disk('custom_storage')->makeDirectory($directory, 0777, true, true);
            }

            $pdfContent = $mpdf->Output('', 'S');
            Storage::disk('custom_storage')->put($pdfPath, $pdfContent);

            // ✅ Add Signature using FPDI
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
                    }
                }

                // ✅ Save the final signed PDF
                $dirYear = $training->officeorder->created_at->year;
                $storagePath = storage_path("office_order_file/{$dirYear}");
                $filename = $training->id . "_" . auth()->id() . "_" . time() . ".pdf";
                $finalFullPath = $storagePath . '/' . $filename;

                if (!file_exists($storagePath)) {
                    mkdir($storagePath, 0755, true);
                }

                OfficeOrderUpload::updateOrCreate(
                    ['training_id' => $training->id],
                    ['file_name' => $filename, 'year' => $dirYear, 'created_by' => auth()->user()->id]
                );

                $fpdf->Output($finalFullPath, 'F');

                // ✅ Downgrade PDF version to 1.4
                $tempPath = str_replace('.pdf', '_v1.4.pdf', $finalFullPath);
                $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile=\"$tempPath\" \"$finalFullPath\"";
                exec($command);

                if (file_exists($tempPath)) {
                    unlink($finalFullPath);
                    rename($tempPath, $finalFullPath);
                }

                return file_exists($finalFullPath); // ✅ return true if final file exists
            }

            return false;
        } catch (\Exception $e) {
            logger()->error("Office Order eSign generation failed: " . $e->getMessage());
            return false;
        }
    }

    public function generateOfficeOrderwithEsign29Aug($training, $authSignUserName, $authSignUserNameHindi)
    {
        $editorHtml = $training->officeOrder->officeOrderLog()->where('final_submit', 1)->pluck('editor_details')->first();
        $now = Carbon::now('Asia/Kolkata')->format('Y.m.d H:i:s') . ' IST';
        // Step 1: Generate initial PDF from HTML
        // Escape content for safety
        $signedName = e($authSignUserName);
        $authSignfullName = $authSignUserNameHindi . ' / ' . $authSignUserName;
        $signatureHtml = '
<div style="padding:8px 12px; font-size:12px;text-align:right;">
    <p style="margin:0;"><strong>Digitally Signed By: </strong>' . e($authSignUserName) . '</p>
    <p style="margin:0;"><strong>Date:</strong> ' . e($now) . ' IST</p>
</div>';
        $findclassName = "signature";
        // Safely insert above any line that contains the English name
        $updatedEditorHtml = preg_replace_callback(
            '/^(.*' . preg_quote($findclassName, '/') . '.*)$/m',
            function ($matches) use ($signatureHtml) {
                return $signatureHtml . "\n" . $matches[1];
            },
            $editorHtml,
            1 // Only first match
        );
        // Generate PDF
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
                    'I' => 'NotoSansDevanagari-Italic.ttf',       // optional
                    'BI' => 'NotoSansDevanagari-BoldItalic.ttf'    // optional
                ],
            ],
            // 'default_font' => 'NotoSansDevanagari'
            'default_font' => 'freeserif'
        ]);
        // Write HTML to the PDF
        $mpdf->WriteHTML($updatedEditorHtml, \Mpdf\HTMLParserMode::HTML_BODY);
        $directory = 'office_order_file/temp';
        $pdfFileName = 'ckeditor_content_' . time() . '.pdf';
        $pdfPath = $directory . '/' . $pdfFileName;
        // Ensure temp directory exists
        if (!Storage::disk('custom_storage')->exists($directory)) {
            Storage::disk('custom_storage')->makeDirectory($directory, 0777, true, true);
        }
        $pdfContent = $mpdf->Output('', 'S');
        Storage::disk('custom_storage')->put($pdfPath, $pdfContent);
        // Step 2: Add Signature using FPDI
        if (Storage::disk('custom_storage')->exists($pdfPath)) {
            $existingPdfPath = Storage::disk('custom_storage')->path($pdfPath);
            $fpdf = new Fpdi();
            $pageCount = $fpdf->setSourceFile($existingPdfPath);
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $fpdf->AddPage();
                $templateId = $fpdf->importPage($pageNo);
                $fpdf->useTemplate($templateId);
                if ($pageNo === $pageCount) {
                    // Add signature text to last page
                    $fpdf->SetFont('Arial', '', 10);
                    $fpdf->SetXY(130, 197);
                }
            }
            // Step 3: Save the final signed PDF
            $dirYear = $training->officeorder->created_at->year;
            $storagePath = storage_path("office_order_file/{$dirYear}");
            $filename = $training->id . "_" . auth()->id() . "_" . time() . ".pdf";
            $finalFullPath = $storagePath . '/' . $filename;
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0755, true);
            }
            OfficeOrderUpload::updateOrCreate(
                ['training_id' => $training->id],
                ['file_name' => $filename, 'year' => $dirYear, 'created_by' => auth()->user()->id]
            );
            $fpdf->Output($finalFullPath, 'F');
            // Step 4: Downgrade PDF version to 1.4 using Ghostscript
            $tempPath = str_replace('.pdf', '_v1.4.pdf', $finalFullPath);
            $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile=\"$tempPath\" \"$finalFullPath\"";
            exec($command);
            // Replace original with downgraded PDF
            if (file_exists($tempPath)) {
                unlink($finalFullPath);
                rename($tempPath, $finalFullPath);
            }
            // Optional: Check and log final PDF version
            $pdfHeader = file_get_contents($finalFullPath);
            preg_match('/%PDF-(\d\.\d)/', $pdfHeader, $matches);
            logger('Final PDF Version: ' . ($matches[1] ?? 'Unknown'));
        }
    }

    public function generateOfficeOrderwithEsignOlder($training, $authSignUserName)
    {
        $editorHtml = $training->officeOrder->officeOrderLog()->where('final_submit', 1)->pluck('editor_details')->first();
        $now = Carbon::now()->format('d-m-Y H:i:s');
        // Step 1: Generate initial PDF from HTML
        $pdf = Pdf::loadHTML('
    <html><head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <style>
            @font-face {
                font-family: "NotoSerifDevanagari";
                src: url("' . public_path('fonts/Noto_Serif_Devanagari/static/NotoSerifDevanagari-Regular.ttf') . '") format("truetype");
                font-weight: normal;
            }
            @font-face {
                font-family: "NotoSerifDevanagari";
                src: url("' . public_path('fonts/Noto_Serif_Devanagari/static/NotoSerifDevanagari-Bold.ttf') . '") format("truetype");
                font-weight: bold;
            }
            body {
                font-family: "NotoSerifDevanagari", sans-serif;
                font-size: 14px;
            }
            b, strong, .bold-text {
                font-weight: bold;
            }
            .page-break {
                page-break-after: always;
            }
            .signature-block {
                padding-bottom: 100px;
                margin-bottom: 200px;
                text-align: right;
            }
        </style>
    </head><body>' . $editorHtml . '
        <div id="signature-block" class="signature-block">
            <p>Digitally Signed By: ' . $authSignUserName . '</p>
            <p>Date: ' . $now . '</p>
        </div>
    </body></html>')
            ->setPaper('a4', 'portrait');
        $directory = 'office_order_file/temp';
        $pdfFileName = 'ckeditor_content_' . time() . '.pdf';
        $pdfPath = $directory . '/' . $pdfFileName;
        // Ensure temp directory exists
        if (!Storage::disk('custom_storage')->exists($directory)) {
            Storage::disk('custom_storage')->makeDirectory($directory, 0777, true, true);
        }
        // Save the generated HTML PDF
        Storage::disk('custom_storage')->put($pdfPath, $pdf->output());
        // Step 2: Add Signature using FPDI
        if (Storage::disk('custom_storage')->exists($pdfPath)) {
            $existingPdfPath = Storage::disk('custom_storage')->path($pdfPath);
            $fpdf = new Fpdi();
            $pageCount = $fpdf->setSourceFile($existingPdfPath);
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $fpdf->AddPage();
                $templateId = $fpdf->importPage($pageNo);
                $fpdf->useTemplate($templateId);
                if ($pageNo === $pageCount) {
                    // Add signature text to last page
                    $fpdf->SetFont('Arial', '', 10);
                    $fpdf->SetXY(130, 197);
                    // $fpdf->Write(0, 'Digitally Signed By: ' . $authSignUserName);
                    // $fpdf->SetXY(130, 200);
                    // $fpdf->Write(5, 'Date: ' . $now);
                }
            }
            // Step 3: Save the final signed PDF
            $dirYear = $training->officeorder->created_at->year;
            $storagePath = storage_path("office_order_file/{$dirYear}");
            $filename = $training->id . "_" . auth()->id() . "_" . time() . ".pdf";
            $finalFullPath = $storagePath . '/' . $filename;
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0755, true);
            }
            OfficeOrderUpload::updateOrCreate(
                ['training_id' => $training->id],
                ['file_name' => $filename, 'year' => $dirYear]
            );
            $fpdf->Output($finalFullPath, 'F');
            // Step 4: Downgrade PDF version to 1.4 using Ghostscript
            $tempPath = str_replace('.pdf', '_v1.4.pdf', $finalFullPath);
            $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile=\"$tempPath\" \"$finalFullPath\"";
            exec($command);
            // Replace original with downgraded PDF
            if (file_exists($tempPath)) {
                unlink($finalFullPath);
                rename($tempPath, $finalFullPath);
            }
            // Optional: Check and log final PDF version
            $pdfHeader = file_get_contents($finalFullPath);
            preg_match('/%PDF-(\d\.\d)/', $pdfHeader, $matches);
            logger('Final PDF Version: ' . ($matches[1] ?? 'Unknown'));
        }
    }
}
