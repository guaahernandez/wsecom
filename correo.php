<?php
//datos a enviar
    header('Content-type: application/json');

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if(isset($_GET['ident'])) $dpi = $_GET['ident'];
    $data = "?identificacion=".$dpi;
    
    //url contra la que atacamos
    $ch = curl_init("https://api.hacienda.go.cr/fe/mifacturacorreo".$data);
    //a true, obtendremos una respuesta de la url, en otro caso, 
    //true si es correcto, false si no lo es
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //establecemos el verbo http que queremos utilizar para la petición
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    //enviamos el array data
    //curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($data));
    //obtenemos la respuesta
    $json = curl_exec($ch);
    // Se cierra el recurso CURL y se liberan los recursos del sistema
    curl_close($ch);   

	//$info = json_decode($json, true);
    //echo "https://api.hacienda.go.cr/fe/mifacturacorreo".$data;
    echo $json;
    ?>