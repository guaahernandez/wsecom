<?php
if($autoanula == 0){
    //include('conn.php');
    //$dbcon = connect($db);
}
/* sacamos las facturas de la bd */

   try{
       $data = "?pedido=".$pedido."&test=".$dirpruebas;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_anula_reserva.prg'.$data;
       //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
       
       if($info[0]["code"] == '200'){
           $sqlupdate = "update reserva_enc set estado = 'AN', FA=NOW() WHERE pedido='".$pedido."'";
            $respuesta = "200";
           $sql = $dbcon->prepare($sqlupdate);
           $sql->execute();
           
           if($autoanula == 0){
                if ($sql->rowCount() > 0){
                    header('HTTP/1.1 200 OK');
                    echo "[".json_encode(array('code' => '200', 'pedido' =>  $pedido))."]";
                    //echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
                    unset($sql); 
                    //exit();
                }
                /*
                header('HTTP/1.1 204 No Found');
                echo json_encode(array('code' => '204', 'message' => 'No Content'));
                $respuesta = "204";
                */
            }
           
       }else{
           if($autoanula == 0){
               header('HTTP/1.1 500 Internal Server Error');
               echo $json;
               $respuesta = "500";
               //exit();
           }
       }
       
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