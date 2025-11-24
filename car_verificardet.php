<?php
	
    $dirpruebas = isset($_POST['test']) ? $_POST['test'] : "0";
    if($dirpruebas=="") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "0";

    $all = isset($_POST['all']) ? $_POST['all'] : "0";
    if($all=="") $all = isset($_GET['all']) ? $_GET['all'] : "0";

    $bodeg = isset($_POST['bodeg']) ? $_POST['bodeg'] : "";
    if($bodeg=="") $bodeg = isset($_GET['bodeg']) ? $_GET['bodeg'] : "";

    $data = "?codigo=".$codigo."&test=".$dirpruebas."&all=".$all."&bodeg=".$bodeg;
    //echo $data;
    $ch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv2res.prg".$data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    
    //obtenemos la respuesta
    $json = curl_exec($ch);
    $json = mb_convert_encoding($json, 'UTF-8', 'ISO-8859-1');
    $info = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        die('Error al decodificar JSON: ' . json_last_error_msg());
    }

    // Se cierra el recurso CURL y se liberan los recursos del sistema
    curl_close($ch); 
    
    // if($info[0]["CODE"] <> '200'){
    //     SalvaError('car_verificardet.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["CIA"], $dbcon);        
    // }
    /**/
	
    echo $json;
    
    $respuesta = "200";
/**/
?>