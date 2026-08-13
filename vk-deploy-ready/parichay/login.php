<?php

$curlSession = curl_init();

curl_setopt($curlSession , CURLOPT_URL, 'https://10.122.34.136/Accounts/Services?service=ELearning');
curl_setopt($curlSession , CURLOPT_RETURNTRANSFER, true);
curl_setopt($curlSession , CURLOPT_HEADER, false);

$result = curl_exec($curlSession );
curl_close($curlSession );
echo 'Result goes here: ' . $result;
?>