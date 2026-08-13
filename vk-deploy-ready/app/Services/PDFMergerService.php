<?php

namespace App\Services;
//  use setasign\Fpdi\Fpdi;

use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;

//  require_once(base_path('vendor/setasign/fpdi/src/autoload.php'));
 require_once(base_path('vendor/setasign/fpdi/src/autoload.php'));
 require_once(base_path('vendor/setasign/fpdf/fpdf.php'));
 require_once(base_path('vendor/clegginabox/pdf-merger/src/PDFMerger/PDFMerger.php'));

class PDFMergerService
{
    // public function mergePDFsOld($pdf1Path, $pdf2Path, $outputPath)
    // {

        
    //     // Create a DOMPDF instance
    //     $options = new Options();
    //     $options->set('isHtml5ParserEnabled', true);
    //     $dompdf = new Pdf($options);
      
    //     // Load the first PDF file
    //     $dompdf::loadHtml(file_get_contents($pdf1Path));
    //     $dompdf::setBasePath($pdf1Path);
        
    //     // Render the PDF
    //      $dompdf::render();
      
    //     // Create a new page    
    //     $dompdf::addPage();
       
    //     // Load the second PDF file
    //     $dompdf::loadHtml(file_get_contents($pdf2Path), 'UTF-8');
    //     $dompdf::setBasePath($pdf2Path);
      
    //     // Render the second PDF
    //     $dompdf::render();

    //     // Get the output of the merged PDF
    //     $mergedPdf = $dompdf::output();
           
    //     // Save the merged PDF to the desired output path
    //     file_put_contents($outputPath, $mergedPdf);
    // }


    public function mergePDFs($files , $outputPath)
    {
      
        $pdf =  new \setasign\Fpdi\Fpdi();
       
        // Add first PDF
       // $pdf->addPage();
        // $pdf->setSourceFile(storage_path('app/pdf1.pdf'));
        // $pageCount1= $pdf->setSourceFile($pdf1Path);
        // $template = $pdf->importPage($pageCount1);
        // $pdf->useTemplate($template);
        
        // // Add second PDF
        // $pdf->addPage();
        // // $pdf->setSourceFile(storage_path('app/pdf2.pdf'));
        // $pageCount2=$pdf->setSourceFile($pdf2Path);

        // $template = $pdf->importPage($pageCount2);
        // $pdf->useTemplate($template);
     
        // $pageCount = $pdf->setSourceFile($files);
        // print_r($pageCount);
        // die();
        foreach ($files as $file) {
            // set the source file and get the number of pages in the document
            $pageCount =  $pdf->setSourceFile($file);
            
            for ($i=0; $i < $pageCount; $i++) { 
                //create a page
                $pdf->AddPage();
                //import a page then get the id and will be used in the template
                $tplId = $pdf->importPage($i+1);
                //use the template of the imporated page
                $pdf->useTemplate($tplId);
            }
        }
      
        // Output merged PDF
        $pdf->Output($outputPath, 'F');
        return true;
    }

    // public function mergePdfNew(array $files, $outputPath){
    //     $pdf = new \Clegginabox\PDFMerger\PDFMerger;
    //     foreach ($files as $file) {
    //     $pdf->addPDF($file, 'all');
    //     }  
    //         $pdf->merge('file', $outputPath);
    //         return true; 
    // }
}
