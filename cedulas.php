<?php
//datos a enviar
    $data = "?identificacion=".$dpi;
    //url contra la que atacamos
    $ch = curl_init("https://api.hacienda.go.cr/fe/ae".$data);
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

	$info = json_decode($json, true);
    
    if(isset($info["nombre"])){
        header('HTTP/1.1 200 OK');
        echo "[";
        echo json_encode(array("code"=>"200", "nombre"=>$info['nombre'], "tipoid"=>$info['tipoIdentificacion'])) ;
        echo "]";
    }else{
        echo "[";
        echo $json;
        echo "]";
    }
