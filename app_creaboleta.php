<?php
date_default_timezone_set('America/Costa_Rica');
setlocale(LC_TIME, 'spanish');

//Obtiene el consecutivo de la siguiente boleta
$sqlt = $dbcon->prepare("LOCK TABLES ws_consec WRITE;"); //bloquea la tabla 

$sql = $dbcon->prepare("SELECT consec FROM ws_consec where codigo='BT';"); //obtiene el consecutivo
$sql->execute();
$datos = $sql->fetch();
$conse = substr("000000".$datos["consec"],-6);
$conse = "B".$conse;

$sql = $dbcon->prepare("update ws_consec set consec = consec + 1 where codigo='BT';");
$sql->execute();

$sqlt = $dbcon->prepare("UNLOCK TABLES;");
$sqlt->execute();
////////////////////

//busca el codigo de cliente y el nombre
$sql = $dbcon->prepare("SELECT clien01, nombr01 FROM app_guacaclub.wsdp_total where cedula=$dpi and statu01!='I' and promo01='true';"); //obtiene el consecutivo
$sql->execute();
$datos = $sql->fetch();
$dpi = $datos["clien01"];
$cli = str_ireplace(" ","|",$datos["nombr01"]);
/////////////////////

//Guarda la boleta
$fecha_c = new DateTime();
$fecha_n = new DateTime();
$fecha_n->modify('+20 minute'); 
$str = "insert into app_guacaclub.wsboletas (boleta, cliente, destino, monto, fc, fv) values (";
$str .= "'$conse', '$dpi', '$destino', $monto, '".$fecha_c->format('Y-m-d H:i:s')."', '".$fecha_n->format('Y-m-d H:i:s')."')";
$sql = $dbcon->prepare($str);
$sql->execute();
////////////////////

//Envia los datos a WS
$data = "?boleta=".$conse."&dpi=".$dpi."&test=1&monto=".$monto."&destino=".$destino."&cliente=$cli";
$apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creaboleta.prg'.$data;
//echo $apiUrl;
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
    echo '"code" : "200",';
    echo '"boleta" : "'.$conse.'",';
    echo '"vence" : "'.$fecha_n->format('Y-m-d H:i:s').'"';
    echo "}";
    echo "]";
}else{
    echo $json;
}
?>