<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckcontentController extends Controller
{
  static function checkContent($path,$filename){
    $readfile=$path.'/'.$filename;
    $section = strtoupper(base64_encode(file_get_contents($readfile)));
    $nsection = substr($section, 0, 8);
    $handle = fopen($readfile, "rb");
    $fsize = filesize($readfile);
    $contents = fread($handle, $fsize);
    $pdf = substr($contents, 0, 4);

    if ($nsection == "JVBERI0X" || $nsection == "/9J/4AAQ" || $nsection == "IVBORW0K") {
        if ($pdf != '%PDF'){
            return ['msg' => 'File content is not Valid!', 'type'=> 'error'];
        }elseif (strpos($contents, 'php') == true || strpos($contents, 'console') == true || strpos($contents, 'prompt') == true || strpos($contents, 'alert') == true) {
            return ['msg' => 'File content is not Valid!', 'type'=> 'error'];
        }
    }

    /*
        
    if ($nsection == "JVBERI0X" || $nsection == "/9J/4AAQ" || $nsection == "IVBORW0K") {
        if ($pdf != '%PDF' || strpos($contents, 'obj') === false || strpos($contents, 'endobj') === false || strpos($contents, 'Creator') === false || strpos($contents, 'Producer') === false){
           
            return ['msg' => 'File content is not Valid!', 'type'=> 'error'];
        }elseif (strpos($contents, 'script') == true || strpos($contents, 'php') == true || strpos($contents, 'prompt') == true || strpos($contents, 'alert') == true) {
          
            return ['msg' => 'File content is not Valid!', 'type'=> 'error'];
        }
    }*/

  
    /*$contents = file_get_contents($readfile);
    if (strpos($contents, 'prompt') == true || strpos($contents, 'alert') == true) {
        return ['msg' => 'File content is not Valid!', 'type'=> 'error'];
    }*/

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $readfile);
    $mimearray = array('application/pdf');
    $fileextension =  array("pdf");
            if(!in_array($mime,$mimearray)){
                return ['msg' => 'File type is not Valid!', 'type'=> 'error'];
            }

        $ext = pathinfo($filename,PATHINFO_EXTENSION); 
        if(!in_array(strtolower($ext),$fileextension)){
            return ['msg' => 'File extension is not Valid!', 'type'=> 'error'];
        }

   }
}
