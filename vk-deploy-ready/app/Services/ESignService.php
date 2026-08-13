<?php

namespace App\Services;

use App\Models\Crttraining;
use Crypt;
use TCPDF;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use DOMDocument;
use Carbon\Carbon;
use DOMXPath;
use Log;

class ESignService
{
    protected $tmpPath;

    public function __construct()
    {
        // require_once base_path('vendor/tecnickcom/tcpdf/tcpdf.php');
        // require_once base_path('vendor/tecnickcom/tcpdf/tcpdf.php');
        // require_once base_path('vendor/robrichards/xmlseclibs/src/XMLSecurityDSig.php');
        // require_once base_path('vendor/robrichards/xmlseclibs/src/XMLSecurityKey.php');
        $this->tmpPath = storage_path('esign/tmp/');
    }

    public function generateImage($fileName)
    {
        // Create an image with text
        $width = 560;
        $height = 1024;
        $image = imagecreatetruecolor($width, $height);
        $bgColor = imagecolorallocate($image, 255, 255, 255); // white background
        imagefill($image, 10, 10, $bgColor);
        $captchaFillColor = imagecolorallocate($image, 5, 5, 5);
        imagestring($image, 9, 9, 9, "lavksuh singh", $captchaFillColor);

        // Save the image to the specified path
        $imageFileName = $this->tmpPath . $fileName;
        imagepng($image, $imageFileName);
        imagedestroy($image);

        return $imageFileName;
    }


    public function createPdf($imageFileName)
    {
        // Create PDF instance
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->AddPage();
        $pdf->Image($imageFileName, '', '', 0, 0, '', '', '', true, 300);

        // Add signature placeholder
        $pdf->SetAlpha(0.5);
        $pdf->setSignatureAppearance(140, 255, 60, 17);
        $pdf->SetFont('times', '', 8);
        $pdf->setCellPaddings(1, 2, 1, 1);
        $pdf->MultiCell(40, 10, 'Digitally Signed by: Person Name' . "\n" . 'Date: ' . now()->format('d-m-Y') . "\n" . now()->format('h:i a'), 0, '', 0, 1, 157, 255, true);

        // Save PDF to file
        $docPath = $this->tmpPath . 'unsigned-' . pathinfo($imageFileName, PATHINFO_FILENAME) . '.pdf';
        $pdf->output($docPath, 'F');
        return $docPath;
    }


    public function signXml($docPath,int $training_id,String $responseUrlFor)
    {
        $p12FilePath = storage_path('esign/cert/110-HDLM.p12');
        $p12Password = env('PRIVATE_KEY_PASSWORD');
        // Read the .p12 file
        $p12Content = file_get_contents($p12FilePath);
        $certs = [];
        if (!openssl_pkcs12_read($p12Content, $certs, $p12Password)) {
            throw new \Exception("Unable to read the .p12 file. Check password and format.");
        }

        if (empty($certs['pkey']) || empty($certs['cert'])) {
            throw new \Exception("Private key or certificate is missing in the .p12 file.");
        }
        // Force certificate to PEM format if necessary
        $cert = $certs['cert'];
        if (strpos($cert, 'BEGIN CERTIFICATE') === false) {
            $cert = chunk_split(base64_encode($cert), 64, "\n");
            $cert = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($cert), 64, "\n") . "-----END CERTIFICATE-----";
        }

        // Optional: Validate certificate after conversion
        if (!openssl_x509_read($cert)) {
            throw new \Exception("Certificate format invalid or unreadable.");
        }

        // Create file hash
        $fileHash = hash_file('sha256', $docPath);

        $appId = '110-HDLM';
        $now = Carbon::now(); // or use now()
        $datePart = $now->format('Ymd'); // 20250723
        $timePart = $now->format('His'); // 152802
        $sequence = rand(100000, 999999); // You can change this logic if needed

         $txn = "{$appId}-{$datePart}-{$timePart}-{$sequence}";
         $ts = Carbon::now()->format('Y-m-d\TH:i:s');

        $responseUrl = env('ESIGN_RESPONSE_URL') .'/'.$responseUrlFor. '/' . Crypt::encrypt($training_id) . '/' . Crypt::encrypt(auth()->user()->id);
        // $responseUrl = htmlspecialchars($responseUrl, ENT_QUOTES, 'UTF-8');

        $xmlstr = '<Esign AuthMode="1" aspId="' . env('ASPID') . '" ekycId="" ekycIdType="A" responseSigType="pkcs7" responseUrl="' . $responseUrl . '" sc="y" ts="' . $ts . '" txn="' . $txn . '" ver="2.1"><Docs><InputHash docInfo="' . $txn . '" hashAlgorithm="SHA256" id="1">' . $fileHash . '</InputHash></Docs></Esign>';
        // Create XML string for signing
        $doc = new \DOMDocument();
        $doc->loadXML($xmlstr);

        // Initialize XML signature
        $objDSig = new XMLSecurityDSig();
        $objDSig->setCanonicalMethod(XMLSecurityDSig::C14N);
        $objDSig->addReference(
            $doc,
            XMLSecurityDSig::SHA1,
            ['http://www.w3.org/2000/09/xmldsig#enveloped-signature'],
            ['force_uri' => true]
        );

        // Load private key (PEM string)
        $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ['type' => 'private']);
        $objKey->loadKey($certs['pkey']);

        // Sign and append
        $objDSig->sign($objKey);
        $objDSig->add509Cert($cert);
        $objDSig->appendSignature($doc->documentElement);
        return $doc->saveXML();
    }


    public function signXmlOld1($docPath, $training_id)
    {
        $p12FilePath = storage_path('esign/cert/110-HDLM.p12');
        $p12Password = env('PRIVATE_KEY_PASSWORD');

        // Read the .p12 file
        $p12Content = file_get_contents($p12FilePath);

        // Extract certificate and private key
        $certs = [];

        if (!openssl_pkcs12_read($p12Content, $certs, $p12Password)) {
            throw new \Exception("Unable to read the .p12 file. Check password and format.");
        }

        if (empty($certs['pkey']) || empty($certs['cert'])) {
            throw new \Exception("Private key or certificate is missing in the .p12 file.");
        }

        // Ensure certificate is in proper PEM format
        $cert = $certs['cert'];
        if (strpos($cert, 'BEGIN CERTIFICATE') === false) {
            $cert = "-----BEGIN CERTIFICATE-----\n" .
                chunk_split(base64_encode($cert), 64, "\n") .
                "-----END CERTIFICATE-----";
        }

        // Create file hash
        $fileHash = hash_file('sha256', $docPath);

        // Create XML string for signing
        $doc = new \DOMDocument();
        $txn = "110-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999);
        $ts = now()->format('Y-m-d\TH:i:s');

        $responseUrl = env('ESIGN_RESPONSE_URL') . '/' . Crypt::encrypt($training_id) . '/' . Crypt::encrypt(auth()->user()->id);
        $responseUrl = htmlspecialchars($responseUrl, ENT_QUOTES, 'UTF-8');

        $xmlstr = '<Esign AuthMode="1" aspId="' . env('ASPID') . '" ekycId="" ekycIdType="A" responseSigType="pkcs7" responseUrl="' . $responseUrl . '" sc="y" ts="' . $ts . '" txn="' . $txn . '" ver="2.1"><Docs><InputHash docInfo="' . $txn . '" hashAlgorithm="SHA256" id="1">' . $fileHash . '</InputHash></Docs></Esign>';
        $doc->loadXML($xmlstr);

        // Initialize XML signature
        $objDSig = new XMLSecurityDSig();
        $objDSig->setCanonicalMethod(XMLSecurityDSig::C14N);
        $objDSig->addReference(
            $doc,
            XMLSecurityDSig::SHA1,
            ['http://www.w3.org/2000/09/xmldsig#enveloped-signature'],
            ['force_uri' => true]
        );

        // Load private key from string
        $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ['type' => 'private']);
        $objKey->loadKey($certs['pkey'], false, true); // false = not a file, true = is string

        // Sign the document
        $objDSig->sign($objKey);

        // Add the certificate
        $objDSig->add509Cert($cert);

        // Append signature to the XML
        $objDSig->appendSignature($doc->documentElement);

        // Return signed XML
        return $doc->saveXML();
    }



    public function signXmlOld($docPath, $training_id)
    {


        $p12FilePath = storage_path('esign/cert/110-HDLM.p12');
        $p12Password = env('PRIVATE_KEY_PASSWORD'); // Replace with actual password
        // Read .p12 file
        $p12Content = file_get_contents($p12FilePath);
        // print_r($p12Content);
        // echo $p12Password.'Hello';
        // print_r($p12FilePath);
        // die();
        // Parse the .p12 content
        $certs = [];
        if (!openssl_pkcs12_read($p12Content, $certs, $p12Password)) {
            throw new \Exception("Unable to read the .p12 file. Check password and format.");
        }
        // $certs now contains:
        // - $certs['cert']: certificate
        // - $certs['pkey']: private key
        // - $certs['extracerts']: optional CA certs

        // Define private key file path
        // $privateKeyPath = storage_path('esign/cert/110-HDLM.p12');
        $privateKeyPath = $certs['pkey'];
        // Ensure private key file exists
        if (!file_exists($privateKeyPath)) {
            throw new \Exception("Private key file not found at: $privateKeyPath");
        }
        // Load private key content from file
        $privateKeyContent = file_get_contents($privateKeyPath);
        // Ensure that the private key is read properly
        if (empty($privateKeyContent)) {
            throw new \Exception('Private key could not be loaded');
        }
        // Get file hash
        $fileHash = hash_file('sha256', $docPath);
        $doc = new DOMDocument();
        $txn = "110-HDLM-" . now()->format('Ymd') . rand(111111111111, 999999999999);
        $ts = now()->format('Y-m-d\TH:i:s');
        $responseUrl = env('ESIGN_RESPONSE_URL') . '/' . Crypt::encrypt($training_id) . '&csrf_token=' . csrf_token();
        $responseUrl = htmlspecialchars($responseUrl, ENT_QUOTES, 'UTF-8'); // Escape special
        $responseUrl = env('ESIGN_RESPONSE_URL') . '/' . Crypt::encrypt($training_id) . '/' . Crypt::encrypt(auth()->user()->id);
        // $responseUrl= env('ESIGN_RESPONSE_URL').'?crtid='.Crypt::encrypt($training_id);
        // $responseUrl= env('ESIGN_RESPONSE_URL').'/';
        // dd( $responseUrl);
        // $xmlstr = '<Esign AuthMode="1" aspId="' . env('ASPID') . '" ekycId="" ekycIdType="A" responseSigType="pkcs7" responseUrl="' . env('ESIGN_RESPONSE_URL').'/'.Crypt::encrypt($training_id).'&'.csrf_token().'" sc="y" ts="' . $ts . '" txn="' . $txn . '" ver="2.1"><Docs><InputHash docInfo="' . $txn . '" hashAlgorithm="SHA256" id="1">' . $fileHash . '</InputHash></Docs></Esign>';
        $xmlstr = '<Esign AuthMode="1" aspId="' . env('ASPID') . '" ekycId="" ekycIdType="A" responseSigType="pkcs7" responseUrl="' . $responseUrl . '" sc="y" ts="' . $ts . '" txn="' . $txn . '" ver="2.1"><Docs><InputHash docInfo="' . $txn . '" hashAlgorithm="SHA256" id="1">' . $fileHash . '</InputHash></Docs></Esign>';

        $doc->loadXML($xmlstr);
        // Create a new Security object
        $objDSig = new XMLSecurityDSig();
        $objDSig->setCanonicalMethod(XMLSecurityDSig::C14N);
        $objDSig->addReference($doc, XMLSecurityDSig::SHA1, ['http://www.w3.org/2000/09/xmldsig#enveloped-signature'], ['force_uri' => true]);

        // Load private key
        $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ['type' => 'private']);
        // $objKey->loadKey(storage_path('esign/cert/999-HDLM.key'), true);
        $objKey->loadKey($privateKeyContent);
        // $objKey->loadKey($privateContent, true);
        // Sign the XML
        $objDSig->sign($objKey);
        // Add certificate
        // $certContent = file_get_contents(storage_path('esign/cert/110-HDLM.p1'));
        // dd($certContent,storage_path('esign'));
        if (empty($certContent)) {
            throw new \Exception('Certificate could not be loaded');
        }
        // $certData = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($certContent), 64, "\n") . "-----END CERTIFICATE-----";
        // $certData = trim($certData);
        $objDSig->add509Cert($certs['cert']);
        // Append signature to XML
        $objDSig->appendSignature($doc->documentElement);
        // dd($doc->saveXML());
        return $doc->saveXML();
    }
}
