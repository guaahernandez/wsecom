<?php

   //try{
        $respuesta = "200";
        
        $bloqueo = isset($_POST['bloqueo']) ? $_POST['bloqueo'] : "";
        if($bloqueo=="") $bloqueo = isset($_GET['bloqueo']) ? $_GET['bloqueo'] : "";
        $username = isset($_POST['username']) ? $_POST['username'] : "";
        if($username=="") $username = isset($_GET['username']) ? $_GET['username'] : "";

        $username = str_replace(" ", "_", $username);

        $test = isset($_POST['test']) ? $_POST['test'] : "1";
        if($test=="1") $test = isset($_GET['test']) ? $_GET['test'] : "1";        

        
        $sqlinsert = "insert into erp.json_log ( documento, metodo, json, fc, test)values ";
        $sqlinsert .= "('".$bloqueo."','".$pagin."',:json, NOW(), :test)";
        $sqlt = $dbcon->prepare($sqlinsert); 
        $sqlt->bindParam(':json', $username);
        $sqlt->bindParam(':test', $test);
        $sqlt->execute();

        $pidtra = ObtDato($dbcon, "SELECT last_insert_id();"); 

        
        $data = "?bloqueo=".$bloqueo."&username=".$username."&test=".$test;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_desbloquear.prg'.$data;            
        //echo $apiUrl; exit;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);  
        $json = curl_exec($curl);

        if($json === false) {
            $error = curl_error($curl);
            header('HTTP/1.1 500 Internal Server Error');
            echo "[".json_encode(array("code" => "500", "MESSAGE_" => $error))."]";
            $respuesta = "500";
        }
            
        $sqlinsert = "update erp.json_log set respuesta = :json where ind = ".$pidtra;
        $sqlr = $dbcon->prepare($sqlinsert); 
        $sqlr->bindParam(':json', $json);
        $sqlr->execute();
        
        $info = json_decode($json, true);
        if($info === null) {

            header('HTTP/1.1 500 Internal Server Error');
            echo "[".json_encode(array("code" => "500", "MESSAGE_" => "Error decoding JSON response"))."]";
            $respuesta = "500";
            
        }
        
        curl_close($curl);
            
            
        if($info[0]["code"] == "200"){                
            // header('HTTP/1.1 200 OK');
            $sql_lc = $dbcon->prepare("SET lc_time_names = 'es_ES';");
            $sql_lc->execute();               
            
            echo $json;              
            
            $respuesta = "200";
        }else{
            if($info[0]["code"] == '7008'){
                header('HTTP/1.1 500 Internal Server Error');
                echo "[".json_encode(array("code" => "500", "MESSAGE_" => $info[0]["MESSAGE"], "pedido" => $info[0]["pedido"]))."]"; 
                $respuesta = $info[0]["MESSAGE"];
                //------------anula la reserva
                $pedido=$conse;
                $autoanula = 1;
                //include("anula_reserva.php");
                //----------------------------
                //SalvaError('reservar.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["ruta"], $dbcon);
            }else{
                header('HTTP/1.1 500 Internal Server Error-');
                echo $json;
                $respuesta = "500";
                //SalvaError('reservar.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["ruta"], $dbcon);
            }

        }
             /** */ 
        unset($sqlt);
        unset($sqlr);
       
       /*
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'))."]";
       $respuesta = $e->getMessage();
       SalvaError("reservar.php", $e->getMessage(), "", $dbcon);
       unset($sql);
    }
	/** */
end:
?>