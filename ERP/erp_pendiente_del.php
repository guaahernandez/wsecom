<?php
   try{
       //$prefa = (isset($_POST['prefa'])) ? $_POST['prefa'] : "";
       $prefa = isset($_POST['prefa']) ? $_POST['prefa'] : "";
       if($prefa=="") $prefa = isset($_GET['prefa']) ? $_GET['prefa'] : "";

        // if ($prefa == ""){                                   //si el dato pedido esta en blanco
        //     header('HTTP/1.1 404 No Found');
        //     echo json_encode(array('code' => '204', 'message'=>'No Content', 'detail' => 'El # prefa es requerido'));
        //     $respuesta = "204-Prefa en blanco";
        //     unset($sql); 
        //     //SalvaError('orden_fact.php', "El pedido es requerido", "El pedido es requerido.", $dbcon);
        //     goto end;
        // }    

       
        //envia PREFA para elminar de pendientes
        $dirpruebas = isset($_POST['test']) ? $_POST['test'] : "1";
        if($dirpruebas=="1") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "1";

        $data = "?prefa=".$prefa."&test=".$dirpruebas;//."&cia_res=".$row["cia_res"];
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ERP_pendientes_del.prg'.$data; //llama webservice de orden de facturar
       
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
        
        if($info[0]["code"] != '200'){                       //si se presenta error
            header('HTTP/1.1 500 Internal Server Error');
            echo $json;
            $respuesta = "500";
            //SalvaError('ERP_pendientes.prg', "Internal Server Error", $json, $dbcon);
            goto end;
        }   
          
        
       
        header('HTTP/1.1 200 OK');
        //echo "[".json_encode(array('code' => '200', 'pedido' =>  $pedido))."]";
       echo json_encode(array('code' => '200', 'prefa' =>  $prefa));
        unset($sql); 
       $respuesta = "200";
       
       //envia correo
       
       /**/
       
       
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => $sqlinsert ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = $e->getMessage();
        SalvaError('orden_fact.php', $e->getMessage(), $sqlinsert, $dbcon);
    }
	
	
end:
?>