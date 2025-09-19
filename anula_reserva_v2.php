<?php

try{
    $respuesta = "200";
    $dirpruebas = isset($_POST['test']) ? $_POST['test'] : "1";
    if($dirpruebas=="1") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "1";
    $ruta = isset($_POST['ruta']) ? $_POST['ruta'] : "";
    if($ruta=="") $ruta = isset($_GET['ruta']) ? $_GET['ruta'] : "";
    
    $ruta = base64_encode($ruta);
    $data = "?ruta=".$ruta."&test=".$dirpruebas;
    $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_anula_reserva_v2.prg'.$data;
    //echo "apiUrl: ".$apiUrl;
    
    
    $vch = curl_init($apiUrl);    
    curl_setopt($vch, CURLOPT_RETURNTRANSFER, true);    
    curl_setopt($vch, CURLOPT_CUSTOMREQUEST, "GET");    
    $json = curl_exec($vch);    
    curl_close($vch);
    $info = json_decode($json, true);


    echo $json;
    /*
    if($info[0]["code"] == '200'){
        //$sqlupdate = "update reserva_enc set estado = 'AN', FA=NOW() WHERE pedido='".$pedido."'";
        $respuesta = "200";
        // $sql = $dbcon->prepare($sqlupdate);
        // $sql->execute();
        
        if($autoanula == 0){
            if ($sql->rowCount() > 0){
                header('HTTP/1.1 200 OK');
                echo "[".json_encode(array('code' => '200', 'pedido' =>  $pedido))."]";
                //echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
                unset($sql); 
                //exit();
            }
            
        }
        
    }else{
        if($autoanula == 0){
            header('HTTP/1.1 204 No Found');
            echo $json;
            $respuesta = "204";
            //exit();
        }
    }
    /**/
} catch(Exception $e) {
    if($autoanula == 0){
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('code' => '500', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
    unset($sql); 
        $respuesta = $e->getMessage();
    
    }
}

$autoanula=0;
?>