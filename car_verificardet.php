<?php
	
    $dirpruebas = isset($_POST['test']) ? $_POST['test'] : "0";
    if($dirpruebas=="") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "0";

    $data = "?codigo=".$codigo."&test=".$dirpruebas;
    //echo $data;
    $ch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv2.prg".$data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    
    //obtenemos la respuesta
    $json = curl_exec($ch);
    $info = json_decode($json, true);
    // Se cierra el recurso CURL y se liberan los recursos del sistema
    curl_close($ch);   
    
    if($info[0]["CODE"] <> '200'){
        SalvaError('car_verificardet.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["CIA"], $dbcon);
        //SalvaError('metodo', 'error', 'sql', $dbcon);
    }
    /**/
	
    echo $json;
    
    $respuesta = "200";
/**/
?>