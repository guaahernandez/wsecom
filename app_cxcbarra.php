<?php
date_default_timezone_set('America/Costa_Rica');
setlocale(LC_TIME, 'spanish');

//obtiene el codigo, si no lo encuentra se sale
$clien01 = ObtDato($dbcon, "SELECT IFNULL(MAX(t.clien01),'')clien01 FROM app_guacaclub.`wsdp_total` t LEFT JOIN app_guacaclub.`ws_cxcbarra` b ON b.`CLIEN01`=t.`clien01` WHERE cedula = '$dpi' AND b.`CLIEN01` IS NULL;");
if($clien01==''){
    goto continuar;
}

//Envia los datos a WS
$data = "?CLIEN=".$clien01;
$apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creacxcbarra.prg'.$data;
// echo $apiUrl;
$curl = curl_init($apiUrl);
curl_setopt($curl, CURLOPT_ENCODING,"");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);  
$json = curl_exec($curl);
$info = json_decode($json, true);
////////////////////

if($info[0]["code"]=='200'){
    echo "[";
    echo "{";
    echo '"code" : "'.$info[0]["code"].'",';
    echo '"message" : "'.$info[0]["message"].'",';
    echo "}";
    echo "]";
    $respuesta = '200';
    goto continuar2;
}else{
    echo $json;
    $respuesta = '400';
    goto continuar2;
}

continuar:
echo "[";
echo "{";
echo '"code" : "204",';
echo '"message" : "No Content",';
echo "}";
echo "]";
$respuesta = '204';

continuar2:

?>