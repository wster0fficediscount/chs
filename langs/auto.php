<?php 

function getIpInfo($data){
    $api = "http://ip-api.com/json/".$_SERVER['REMOTE_ADDR'];
    $c = curl_init($api);
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($c, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($c, CURLOPT_SSL_VERIFYHOST, true);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($c);
    $json_data = json_decode($res, true);
    return $json_data[$data];
}

$country_code = @getIpInfo("countryCode");

$en_arr = array("GB","US","CA","AU","NG","ZA","DE");

if(in_array($country_code, $en_arr)){
    return require 'lang/en.php';
}




?>