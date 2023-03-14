<?php
	//header('Content-type: application/json');
    //$cia = $_POST["cia"];
    //$codigos = $_POST["codigos"];
    //datos a enviar
    //echo $codigos;
    $data = "?cia=00&codigos=".$codigos."&test=".$dirpruebas;

    //url contra la que atacamos
    $ch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv_tot2.prg".$data);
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

	echo $json;
    $respuesta = "200";

//echo "http://".$ip_apache_harbour."/ws/ws_verificar_inv_tot2.prg".$data;
/**/
?>