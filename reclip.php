<?php
date_default_timezone_set('America/Costa_Rica');
setlocale(LC_TIME, 'spanish');


    //Envia los datos a WS
    $data = "?test=".$test."&campos=".$campos."&ruta=".$ruta."&tabla=".$tabla."&where=".$where."&order=$order";
    
    $apiUrl = 'http://'.$ip_apache_harbour.'/ws/reclip.prg'.$data;
    
    // echo $apiUrl;
    $curl = curl_init($apiUrl);
    curl_setopt($curl, CURLOPT_ENCODING,"");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);  
    $json = curl_exec($curl);
    $info = json_decode($json, true);
    ////////////////////

    
    echo $json;
    

?>