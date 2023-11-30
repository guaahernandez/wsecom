<?php
	//header('Content-type: application/json');
    //$cia = $_POST["cia"];
    //$codigos = $_POST["codigos"];
    //datos a enviar
    //echo $codigos;
    $data = "?codigo=".$codigo."&test=".$dirpruebas;
    //$data = "?codigo=".$codigo."&test=0";
    
    //url contra la que atacamos
    //$ch = curl_init("http://10.0.5.40/ws/ws_verificar_inv2.prg".$data);
    //echo "http://".$ip_apache_harbour."/ws/ws_verificar_inv2.prg".$data;
    $ch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv2.prg".$data);
    //a true, obtendremos una respuesta de la url, en otro caso, 
    //true si es correcto, false si no lo es
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //establecemos el verbo http que queremos utilizar para la petición
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    
    //obtenemos la respuesta
    $json = curl_exec($ch);
    //echo $json;
    $info = json_decode($json, true);
    // Se cierra el recurso CURL y se liberan los recursos del sistema
    curl_close($ch);   
    
    if($info[0]["CODE"] <> '200'){
        SalvaError('car_verificardet.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["CIA"], $dbcon);
        //SalvaError('metodo', 'error', 'sql', $dbcon);
    }
    /**/
	//echo $enlinea."<br>";
    //echo $dirpruebas."<br>";

    echo $json;
    
    $respuesta = "200";
/**/
?>