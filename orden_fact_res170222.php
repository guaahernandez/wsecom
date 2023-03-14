<?php
//include('conn.php');
//$dbcon = connect($db);
/* sacamos las facturas de la bd */

   try{
       
       $sql = $dbcon->prepare("select distinct cia_res from reserva_det where pedido='".$pedido."'");
       $sql->execute();
       
       if ($sql->rowCount() == 0){                                   //si esta reservado el pedido
           header('HTTP/1.1 404 No Found');
            echo json_encode(array('code' => '204', 'message'=>'No Content', 'detail' => 'No hay reserva para el pedido '.$pedido));
           $respuesta = "No hay reserva para el pedido ".$pedido;
           unset($sql); 
           goto end;
       }    
       
       $sqlinsert = "insert into ordenes_log (skey, pedido, json, fc)values ";
       $sqlinsert .= "('".$_POST["key"]."', '".$_POST["pedido"]."','".$_POST["json"]."', NOW())";
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->execute();
       
       $info = json_decode($_POST["json"], true);
       
       $direccion = str_replace("'","",$info[0]["DIRECCION"]);
       $observaciones = str_replace("'","",$info[0]["OBSERVACIONES"]);
       
       //echo $observaciones;
       
       $sqlinsert = "INSERT INTO `ordenes_enc` (`skey`, `pedido`, `cedula`, `nombre`, `sucursal`, `mediopago`, `tipoid`, `codigocliente`, `correo`, `telefono`, `direccion`, `observaciones`, `placa`, `marca`, `modelo`, `anno`, `pago`, `fc`, clase, tipofe, COIV004) VALUES ";
       $sqlinsert .= "( '".$key."', '".$pedido."', '".$info[0]["CEDULA"]."', '".$info[0]["NOMBRE"]."', '".$info[0]["SUCURSAL"]."', '".$info[0]["MEDIOPAGO"]."', '".$info[0]["TIPOID"]."', '".$info[0]["CODIGOCLIENTE"]."', '".$info[0]["EMAIL"]."', '".$info[0]["TELEFONO"]."', '".$direccion."', '".$observaciones."', '".$info[0]["PLACA"]."', '".$info[0]["MARCA"]."', '".$info[0]["MODELO"]."', '".$info[0]["ANNO"]."', '".$info[0]["PAGO"]."',NOW(),'".$info[0]["CLASE"]."', '".$info[0]["TIPO"]."', '".$info[0]["COIV004"]."');";
       
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->execute();
       
       
       $coma = "";
       $sqlinsert = "INSERT INTO `ordenes_det`(`pedido`, `codigo`, `descripcion`, `cantidad`, `precio`, `porcdescu`, `iva`)values";
       foreach($info[0]["LINEAS"] as $inf){
           //echo $inf["CODIGO"];
           $sqlinsert .= $coma."('".$pedido."','".$inf["CODIGO"]."','".$inf["DESCRIPCION"]."', ".$inf["CANTIDAD"].", ".$inf["PRECIO"].", ".$inf["PORCDESCU"].", ".$inf["IVA"].")";
           $coma=", ";
       }
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->execute();
       /**/
       
       $sql = "select distinct cia_res from reserva_det where pedido='".$pedido."'";  
       
        foreach ($dbcon->query($sql) as $row) { 
            
           $data = "?pedido=".$pedido."&cia_res=".$row["cia_res"];
            $apiUrl = 'http://'.$ip_apache_harbour.'/ws/web_orden_fact.prg'.$data; //llama webservice de orden de facturar
           //echo $apiUrl;
           
            $curl = curl_init($apiUrl);
            curl_setopt($curl, CURLOPT_ENCODING,"");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            $json = curl_exec($curl);
            $info = json_decode($json, true);
            //echo $json;
            
            
           if($info[0]["code"] != '200'){                       //si se presenta error
               header('HTTP/1.1 500 Internal Server Error');
               echo $json;
               $respuesta = "500";
               goto end;
           }else{
               $sqlupd = "update reserva_enc set estado = 'PR' where pedido = '".$pedido."' and cia_des = '".$row["cia_res"]."'";
               $sqlt = $dbcon->prepare($sqlupd); 
                $sqlt->execute();
               
           }
           /**/
        }
       
        header('HTTP/1.1 200 OK');
        echo "[".json_encode(array('code' => '200', 'pedido' =>  $pedido))."]";
        unset($sql); 
       $respuesta = "200";
       
       //envia correo
        $data = "?pedido=".$pedido;
        $apiUrl = 'http://localhost/wsecom/seguimiento1.php'.$data; //
       //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
       /**/
       
       
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => $sqlinsert ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = $e->getMessage();
        
    }
	
	/*
    if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
        echo "[".json_encode(array('code' => '200', 'pedido' =>  $conse))."]";
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
		unset($sql); unset($dbcon);
		exit();
	}
    */
    
/*
header('HTTP/1.1 404 No Found');
echo "[".json_encode(array('code' => '204', 'message'=>'No Content'))."]";
$respuesta = "204";
*/
end:
?>