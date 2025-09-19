<?php
date_default_timezone_set('America/Costa_Rica');
setlocale(LC_TIME, 'spanish');

//guarda en log de solicitudes
$sql = $dbcon->prepare("INSERT INTO app_guacaclub.wsboletas_log(cedula, fecha)values('$dpi', NOW());");
$sql->execute();

//consulta si la cedula que recibe esta bloqueada, si es el caso lo envia al json de no encontrado
if(ObtDato($dbcon, "SELECT COUNT(0) FROM app_guacaclub.`wsbloqueado` WHERE id_org = '$dpi' and activo=1;")>0){
    goto continuar;
}

//consulta si la cedula que recibe esta autorizada y la reemplaza con la original
$id_tmp = ObtDato($dbcon, "SELECT IFNULL(MAX(id_org),'') FROM app_guacaclub.`wsbloqueado` WHERE id_aut = '$dpi' and activo=1;");
if($id_tmp!='') $dpi = $id_tmp;

//
//busca el codigo de cliente y el nombre
$sqlc = $dbcon->prepare("SELECT clien01, nombr01 FROM app_guacaclub.wsdp_total where (cedula=$dpi or clien01=$dpi) and statu01!='I' and promo01='true';"); //obtiene el consecutivo
$sqlc->execute();
if($sqlc->rowCount()>0){
    //Obtiene el consecutivo de la siguiente boleta
    $sqlt = $dbcon->prepare("LOCK TABLES app_guacaclub.ws_consec WRITE;"); //bloquea la tabla 

    $sql = $dbcon->prepare("SELECT consec FROM app_guacaclub.ws_consec where codigo='BT';"); //obtiene el consecutivo
    $sql->execute();
    $datos = $sql->fetch();
    $conse = substr("000000".$datos["consec"],-6);
    $conse = "B".$conse;

    $sql = $dbcon->prepare("update app_guacaclub.ws_consec set consec = consec + 1 where codigo='BT';");
    $sql->execute();

    $sqlt = $dbcon->prepare("UNLOCK TABLES;");
    $sqlt->execute();
    ////////////////////


    $datos = $sqlc->fetch();
    $dpi = $datos["clien01"];
    $cli = str_ireplace(" ","|",$datos["nombr01"]);
    /////////////////////

    //Guarda la boleta
    $fecha_c = new DateTime();
    $fecha_n = new DateTime();
    $fecha_n->modify('+20 minute'); 

    //Envia los datos a WS
    $data = "?boleta=".$conse."&dpi=".$dpi."&test=0&monto=".$monto."&destino=".$destino."&cliente=$cli";
    // if($test=='1'){
    //     $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creaboleta_test.prg'.$data;
    // }else{
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creaboleta.prg'.$data;
    // }

    $str = "insert into app_guacaclub.wsboletas (boleta, cliente, destino, monto, fc, fv, test, endpoint) values (";
    $str .= "'$conse', '$dpi', '$destino', $monto, '".$fecha_c->format('Y-m-d H:i:s')."', '".$fecha_n->format('Y-m-d H:i:s')."','$test','$apiUrl')";
    $sql = $dbcon->prepare($str);
    $sql->execute();
    ////////////////////

    //Envia los datos a WS
    $data = "?boleta=".$conse."&dpi=".$dpi."&test=0&monto=".$monto."&destino=".$destino."&cliente=$cli";
    // if($test=='1'){
    //     $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creaboleta_test.prg'.$data;
    // }else{
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_creaboleta.prg'.$data;
    // }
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
        echo '"code" : "200",';
        echo '"boleta" : "'.$conse.'",';
        echo '"vence" : "'.$fecha_n->format('Y-m-d H:i:s').'"';
        echo "}";
        echo "]";
        $str = "UPDATE app_guacaclub.wsboletas set puntos=".$info[0]["puntos"].", cambia=".$info[0]["cambia"]." WHERE boleta='$conse';";
        $sql = $dbcon->prepare($str);
        $sql->execute();    
        $respuesta = '200';
    }else{
        echo $json;
        $respuesta = '404';
    }
}else{
    continuar:
    echo "[";
    echo "{";
    echo '"code" : "204",';
    echo '"message" : "No Content",';
    echo "}";
    echo "]";
    $respuesta = '204';
}
?>