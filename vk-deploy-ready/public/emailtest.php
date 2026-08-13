<?php

ini_set("display_errors",1);
$header = "MIME-Version: 1.0"." \r\n";
$header .= "Content-type:text/html;charset=UTF-8"." \r\n";
$header .= "From: vidya.kosh<vidya.kosh@nic.in> \r\n"; 
$to = "vidya.kosh@nic.in";
//$to = "mb.balagopal@nic.in";

$subject="email test on 68";
$message="Hello email testing";
$ret = mail($to,$subject,$message,$header);
echo $ret;

if(!$ret)
{
	print_r(error_get_last());
}else{echo " Mail sent ok";}

     


?>
