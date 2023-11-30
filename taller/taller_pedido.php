    <?php


   try{
       
       
       $json_proc = str_ireplace("<", "{", $json);
       $json_proc = str_ireplace(">", "}", $json_proc);
       $json_proc = str_ireplace("'", "", $json_proc);
       $json_proc = str_ireplace("?", "\"", $json_proc);

       $info = json_decode($json_proc, true);
       
       $errormsg = "";
       if(!isset($info["IdWeb"])) $errormsg .= "-IdWeb ";       
       if(!isset($info["Fecha"])) $errormsg .= "-Fecha ";        
       if(!isset($info["Cliente"])) $errormsg .= "-Cliente ";
       if(!isset($info["Vendedor"])) $errormsg .= "-Vendedor ";
       if(!isset($info["idInterno"])) $errormsg .= "-idInterno ";
       if(!isset($info["Items"])) $errormsg .= "-Items ";
       $lin = 0;
       foreach($info["Items"] as $infn){
           $lin++;
           if(!isset($infn["Codigo"])) $errormsg .= "-L".$lin." Codigo ";
           if(!isset($infn["Cantidad"])) $errormsg .= "-L".$lin." Cantidad ";
           if(!isset($infn["Precio"])) $errormsg .= "-L".$lin." Precio ";
       }
       
       if($errormsg != ''){
           header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('code' => '400', 'message'=>'Nodos requeridos', 'detail'=>$errormsg));
           $respuesta = $errormsg;
           unset($sql); 
           SalvaError('taller_pedido.php', "Bad Request Nodos", $errormsg, $dbcon);
           goto end;
       }       
       
       /**/
       /*
       $sqlinsert = "insert into taller.orden_enc (idweb, fecha, cliente, vendedor, json, sucursal, ordengc)values ";
       
       $sqlinsert .= "('".$info["IdWeb"]."', '".$info["Fecha"]."', '".$info["Cliente"]."', '".$info["Vendedor"]."',:json, '".$sucursal."', '".$info["OrdenGc"]."')";
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->bindParam(':json', $json_proc);
       $sqlt->execute();
       /**/
       /*
       $coma = "";
       $sqlinsert = "INSERT INTO taller.`orden_det`(`idweb`, `codigo`, `cantidad`, `precio`, compa)values";
       foreach($info["Items"] as $inf){
            $compa = substr($inf["Codigo"],0,1);
            $codig = substr($inf["Codigo"],2);
           $sqlinsert .= $coma."('".$info["IdWeb"]."','".$codig."','".$inf["Cantidad"]."', ".$inf["Precio"].", ".$compa.")";
           $coma=", ";
       }
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->execute();
       /**/

       //Busca si hay registros nuevo para envialos en el Json

       $sql = "SELECT d.`compa`, i.`inv_categ` categ, i.`inv_subca` subca, i.`inv_itnbr` itnbr, i.`inv_descripcion` descr, d.`cantidad`, d.`precio`, i.`inv_descuento` FROM taller.orden_det d
       INNER JOIN taller.orden_enc e ON e.`idweb`=d.`idweb` AND e.`ordengc`='".$info["idInterno"]."'
       INNER JOIN `inventario` i ON i.`inv_codigo`=d.`codigo`
       LEFT JOIN taller.prefawms p ON p.`compa`=d.`compa` AND p.`codig`=d.`codigo`
       WHERE p.`codig` IS NULL";
       $sqlN = $dbcon->prepare($sql);

       $sqlN->execute();
       if ($sqlN->rowCount() > 0){
            $sql = "SELECT p.`facno`, p.`fecha`, tipo0, clien, nombr, ciage, agent, hotra, usrte, login FROM taller.prefawms p WHERE p.`facno`='".$info["idInterno"]."' LIMIT 1;";
            //echo $sql;
            $sqlt = $dbcon->prepare($sql);

            $sqlt->execute();

            $row = $sqlt->fetch();
            $json = '[{ "facno" : "'.str_pad($row["facno"],7," ", STR_PAD_LEFT).'"';
            $json .= ', "fecha" : "'.$row["fecha"].'"';
            $json .= ', "tipo0" : "'.$row["tipo0"].'"';
            $json .= ', "clien" : "'.$row["clien"].'"';
            $json .= ', "nombr" : "'.$row["nombr"].'"';
            $json .= ', "ciage" : "'.$row["ciage"].'"';
            $json .= ', "agent" : "'.$row["agent"].'"';
            $json .= ', "hotra" : "'.$row["hotra"].'"';
            $json .= ', "usrte" : "'.$row["usrte"].'"';
            $json .= ', "login" : "'.$row["login"].'"';
            $json .= ', "items" : [';
                $rows = $sqlN->fetchAll();
                foreach ($rows as $reg){
                    $json .= '{';
                    $json .= '"categ" : "'.$reg['categ'].'"';
                    $json .= ',"subca" : "'.$reg['subca'].'"';
                    $json .= ',"itnbr" : "'.$reg['itnbr'].'"';
                    $json .= ',"descr" : "'.$reg['descr'].'"';
                    $json .= ',"canti" : "'.$reg['cantidad'].'"';
                    $json .= ',"pvent" : "'.$reg['precio'].'"';
                    $json .= ',"compa" : "'.$reg['compa'].'"';
                    $json .= ',"vent4" : "'.$reg['inv_descuento'].'"';
                    $json .= '},';
                }
            $json = substr($json,0,strlen($json)-1);
            $json .= ']';
            $json .= '}]';
       }
       $json = base64_encode($json);
       //echo $json;
       //envia pedido para realizar la prefactura - crea registros en taller + 'cia'
        $data = "?pedido=".$info["idInterno"]."&json=".$json;//."&cia_res=".$row["cia_res"];
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/taller_pedido_add.prg'.$data; //llama webservice de orden de facturar
       //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
        
        echo $json;

       
       
    } catch(Exception $e) {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => substr($sqlinsert,0,50).'...' ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = $e->getMessage();
        SalvaError('orden_fact.php', $e->getMessage(), $sqlinsert, $dbcon);
        /** */
    }
	
	
end:
?>