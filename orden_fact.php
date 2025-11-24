<?php
   try{
         /** */
       $json_proc = str_ireplace("<", "{", $_POST["json"]);
       $json_proc = str_ireplace(">", "}", $json_proc);
       $json_proc = str_ireplace("'", "", $json_proc);
       $json_proc = str_ireplace("?", "\"", $json_proc);

        $dirpruebas = getRequestParam('test', '0');

        //echo "Json: ".$json_proc;
       //$json_proc = acentos($json_proc);
       /**Agrega Log_2*/
       
       $sqlinsert = "insert into ordenes_log_2 (skey, pedido, json, fc)values ";
       $sqlinsert .= "('".$_POST["key"]."', '".$_POST["pedido"]."',:json, NOW())";
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->bindParam(':json', $json_proc);
       $sqlt->execute();
       /**/

       if ($pedido == ""){                                   //si el dato pedido esta en blanco
            header('HTTP/1.1 404 No Found');
            echo json_encode(array('code' => '204', 'message'=>'No Content', 'detail' => 'El pedido es requerido'));
            $respuesta = "204-Pedido en blanco";
            unset($sql); 
            SalvaError('orden_fact.php', "El pedido es requerido", "El pedido es requerido.", $dbcon);
            goto end;
        }    
        
       $sql = $dbcon->prepare("select distinct cia_res from reserva_det where pedido='".$pedido."'");
       $sql->execute();
       
       if ($sql->rowCount() == 0){                                   //si esta reservado el pedido
           header('HTTP/1.1 404 No Found');
            echo json_encode(array('code' => '204', 'message'=>'No Content', 'detail' => 'No hay reserva para el pedido '.$pedido));
           $respuesta = "No hay reserva para el pedido ".$pedido;
           unset($sql); 
           SalvaError('orden_fact.php', "No Content", "No hay reserva para el pedido ".$pedido, $dbcon);
           goto end;
       }
       
       $sql = $dbcon->prepare("select orden from reserva_enc where pedido='".$pedido."'");
       $sql->execute();
       $orden = $sql->fetch();
       if ($orden["orden"] == 1){ 
            header('HTTP/1.1 409');
            echo json_encode(array('code' => '409', 'message'=>'Duplicado', 'detail' => 'Ya existe una orden para el pedido '.$pedido));
            $respuesta = "Ya existe orden del pedido ".$pedido;
            unset($sql); 
            SalvaError('orden_fact.php', "Duplicado", "Ya existe una orden para el pedido ".$pedido, $dbcon);
            goto end;
        }    
        /** */
       $info = json_decode($json_proc, true);
       
       $errormsg = "";
       if(!isset($info[0]["SUCURSAL"])) $errormsg .= "-SUCURSAL ";       
       if(!isset($info[0]["TIPO"])) $errormsg .= "-TIPO ";        
       if(!isset($info[0]["CEDULA"])) $errormsg .= "-CEDULA ";
       if(!isset($info[0]["DIRECCION"])) $errormsg .= "-DIRECCION ";
       if(!isset($info[0]["OBSERVACIONES"])) $errormsg .= "-OBSERVACIONES ";
       if(!isset($info[0]["NOMBRE"])) $errormsg .= "-NOMBRE ";
       if(!isset($info[0]["MEDIOPAGO"])) $errormsg .= "-MEDIOPAGO";
       if(!isset($info[0]["TIPOID"])) $errormsg .= "-TIPOID ";
       if(!isset($info[0]["CODIGOCLIENTE"])) $errormsg .= "-CODIGOCLIENTE "; 
       if(!isset($info[0]["EMAIL"])) $errormsg .= "-EMAIL "; 
       if(!isset($info[0]["TELEFONO"])) $errormsg .= "-TELEFONO "; 
       if(!isset($info[0]["PLACA"])) $errormsg .= "-PLACA "; 
       if(!isset($info[0]["MARCA"])) $errormsg .= "-MARCA "; 
       if(!isset($info[0]["MODELO"])) $errormsg .= "-MODELO "; 
       if(!isset($info[0]["ANNO"])) $errormsg .= "-ANNO "; 
       //if(!isset($info[0]["PAGO"])) $errormsg .= "-PAGO ";
       if(!isset($info[0]["CLASE"])) $errormsg .= "-CLASE "; 
       if(!isset($info[0]["COIV004"])) $errormsg .= "-COIV004 "; 
       $lin = 0;
       foreach($info[0]["LINEAS"] as $infn){
           $lin++;
           if(!isset($infn["CODIGO"])) $errormsg .= "-L".$lin." CODIGO ";
           if(!isset($infn["DESCRIPCION"])) $errormsg .= "-L".$lin." DESCRIPCION ";
           if(!isset($infn["CANTIDAD"])) $errormsg .= "-L".$lin." CANTIDAD ";
           if(!isset($infn["PRECIO"])) $errormsg .= "-L".$lin." PRECIO ";
           if(!isset($infn["PORCDESCU"])) $errormsg .= "-L".$lin." PORCDESCU ";
           if(!isset($infn["IVA"])) $errormsg .= "-L".$lin." IVA ";
       }
       
       if($errormsg != ''){
           header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('code' => '400', 'message'=>'Nodos requeridos', 'detail'=>$errormsg));
           $respuesta = $errormsg;
           unset($sql); 
           SalvaError('orden_fact.php', "Bad Request Nodos", $errormsg, $dbcon);
           goto end;
       }
       /**/

        $actividad = (isset($info[0]["ACTIVIDAD"]) ? $info[0]["ACTIVIDAD"] : (isset($info[0]["actividad"]) ? $info[0]["actividad"] : ""));
        $canalpago = (isset($info[0]["CANALPAGO"]) ? $info[0]["CANALPAGO"] : (isset($info[0]["canalpago"]) ? $info[0]["canalpago"] : ""));
       
       $errormsg = "";
       if($info[0]["NOMBRE"]=='') $errormsg .= "-NOMBRE ";
       if($info[0]["TIPO"]=='') $errormsg .= "-TIPO "; 
       if($info[0]["TIPO"]=='FE'){
            if($info[0]["CEDULA"]=='') $errormsg .= "-CEDULA ";
            if($info[0]["TIPOID"]=='') $errormsg .= "-TIPOID ";
        }
       if($info[0]["SUCURSAL"]=='') $errormsg .= "-SUCURSAL ";
       if($info[0]["EMAIL"]=='') $errormsg .= "-EMAIL ";
       if($info[0]["TELEFONO"]=='') $errormsg .= "-TELEFONO ";
       //if($info[0]["PAGO"]=='') $errormsg .= "-PAGO ";
       $lin = 0;
       foreach($info[0]["LINEAS"] as $infn){
           $lin++;
           if($infn["CODIGO"]=='') $errormsg .= "-L".$lin." CODIGO ";
           if($infn["DESCRIPCION"]=='') $errormsg .= "-L".$lin." DESCRIPCION ";
           if($infn["CANTIDAD"]='') $errormsg .= "-L".$lin." CANTIDAD ";
           if($infn["PRECIO"]=='') $errormsg .= "-L".$lin." PRECIO ";
       }
       
       if($errormsg != ''){
           header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('code' => '400', 'message'=>'Datos requeridos', 'detail'=>$errormsg));
           $respuesta = $errormsg;
           unset($sql); 
           SalvaError('orden_fact.php', "Bad Request Datos", $errormsg, $dbcon);
           goto end;
       }
       /**/
       
       /**Agrega Log */
       
       $sqlinsert = "insert into ordenes_log (skey, pedido, json, fc)values ";
       $sqlinsert .= "('".$_POST["key"]."', '".$_POST["pedido"]."',:json, NOW())";
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->bindParam(':json', $json_proc);
       $sqlt->execute();
       /**/
         //inserta encabezado de la orden
       $sucursal = ObtDato($dbcon, "SELECT cia_des FROM `reserva_enc` WHERE pedido='".$pedido."' LIMIT 1;");
       
       $direccion = acentos(str_ireplace("'","",$info[0]["DIRECCION"]));
       $direccion = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $direccion);

       $observaciones = 'PED:'.$pedido.' ';
       $observaciones .= acentos(str_ireplace("'","",$info[0]["OBSERVACIONES"]));

       $tipoid = '';
       
       

       if($info[0]["TIPOID"]!='') $tipoid = '0'.$info[0]["TIPOID"];
       
        $cedula = str_replace("-","",$info[0]["CEDULA"]);
        $cedula = str_replace(" ","",$cedula);
       
       $sqlinsert = "INSERT INTO `ordenes_enc` (`skey`, `pedido`, `cedula`, `nombre`, `sucursal`, `mediopago`, `tipoid`, `codigocliente`, `correo`, `telefono`, `direccion`, `observaciones`, `placa`, `marca`, `modelo`, `anno`, `pago`, `fc`, clase, tipofe, COIV004, actividad, canalpago) VALUES ";
        $sqlinsert .= "( '".$key."', '".$pedido."', '".$cedula."', '". strtoupper(acentos($info[0]["NOMBRE"]))."', '".$sucursal."', '".$info[0]["MEDIOPAGO"]."', '".$tipoid."', '".$info[0]["CODIGOCLIENTE"]."', '".$info[0]["EMAIL"]."', '".$info[0]["TELEFONO"]."'";
       $sqlinsert .= ", :direccion, :observaciones, '".$info[0]["PLACA"]."', '".$info[0]["MARCA"]."', '".$info[0]["MODELO"]."', '".$info[0]["ANNO"]."', '".$info[0]["PAGO"]."',NOW(),'".$info[0]["CLASE"]."', '".$info[0]["TIPO"]."', '".$info[0]["COIV004"]."', '".$actividad."', '".$canalpago."');";
       
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->bindParam(':direccion', $direccion);
       $sqlt->bindParam(':observaciones', $observaciones);
       $sqlt->execute();

       $Update = "UPDATE `reserva_enc` set orden=1 where pedido='".$pedido."';";
       
       $sqlt = $dbcon->prepare($Update); 
       $sqlt->execute();
       /** */
       
         //inserta detalle de la orden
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
       
       //enviaCorreo('','alvaro.hernandez@laguaca.cr','','','Pedifo '.$pedido, '', '<h2>Orden de facturación</h2><p>#'.$pedido.'</p><p>'.$sqlinsert.'</p>');
       //envia orden para realizar la factura - crea registros en prefawms
       $pendient = "0";
       //echo "Canal de pago: ".$canalpago;
       if(strtolower($canalpago) == 'cajas') {
        //si no hay referencia es porque no hubo pago, envia a pendientes
        $dirpruebas = 0;
        $pendient = "1";
        //echo "Pruebas: ".$dirpruebas;
        //goto end;
       }
       
       $data = "?pedido=".$pedido."&test=".$dirpruebas."&pendient=".$pendient;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/web_orden_facturacion2.prg'.$data; //llama webservice de orden de facturar
       // echo $apiUrl;
       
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
            SalvaError('web_orden_facturacion.prg', "Internal Server Error", $json, $dbcon);
            goto end;
        }
       /** */
       //select para recorrer las sucursales donde se reservo inventario
       $sql = "select distinct cia_res from reserva_det where pedido='".$pedido."'";  
       
        foreach ($dbcon->query($sql) as $row) { 
            
           $data = "?pedido=".$pedido."&cia_res=".$row["cia_res"]."&test=".$dirpruebas;
            $apiUrl = 'http://'.$ip_apache_harbour.'/ws/web_orden_fact2.prg'.$data; //llama webservice de orden de facturar
            //echo $apiUrl;
           
            $curl = curl_init($apiUrl);
            curl_setopt($curl, CURLOPT_ENCODING,"");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            $json = curl_exec($curl);
            $info = json_decode($json, true);
            //echo $json;
            
            
           if($info[0]["code"] != '200'){ //si se presenta error
               header('HTTP/1.1 500 Internal Server Error');
               echo $json;
               $respuesta = "500";
               SalvaError('web_orden_fact.prg', "Internal Server Error", $json, $dbcon);
               goto end;
           }else{
                $sql = "update reserva_det set alium = '".$info[0]["alium"]."', impresion='".$info[0]["impresion"]."' where pedido = '".$pedido."' and cia_res = '".$row["cia_res"]."'";               
                $sqlt = $dbcon->prepare($sql);
                $sqlt->execute();
           }
           /**/
        }
        
        $sqlupd = "update reserva_enc set estado = 'PR' where pedido = '".$pedido."'";
        $sqlt = $dbcon->prepare($sqlupd); 
         $sqlt->execute();
       /** */
        header('HTTP/1.1 200 OK');
        //echo "[".json_encode(array('code' => '200', 'pedido' =>  $pedido))."]";
       echo json_encode(array('code' => '200', 'pedido' =>  $pedido));
        unset($sql); 
       $respuesta = "200";
       /** */
       //envia correo
       /*
        $data = "?pedido=".$pedido;
        $apiUrl = 'http://localhost/wsecom/seguimiento1.php'.$data; //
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
        SalvaError('orden_fact.php', $e->getMessage(), $sqlinsert, $dbcon);
    }
	
	
end:
?>