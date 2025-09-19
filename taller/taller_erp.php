    <?php


   try{
       
       
       $json_proc = str_ireplace("<", "{", $json);
       $json_proc = str_ireplace(">", "}", $json_proc);
       $json_proc = str_ireplace("'", "", $json_proc);
       $json_proc = str_ireplace("?", "\"", $json_proc);

       $info = json_decode($json_proc, true);
       $ciataller = "";
       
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
           SalvaError('taller_erp.php', "Bad Request Nodos", $errormsg, $dbcon);
           goto end;
       }       
       
       
       $sqlinsert = "insert into taller.applog_event (metodo, fecha, detalle)values ";       
       $sqlinsert .= "('t_pedido', now(), :json)";
       $sqll = $dbcon->prepare($sqlinsert); 
       $sqll->bindParam(':json', $json_proc);
       $sqll->execute();
       /**/

       /*
       $sqlinsert = "insert into taller.orden_enc (idweb, fecha, cliente, vendedor, json, sucursal, ordengc)values ";       
       $sqlinsert .= "('".$info["IdWeb"]."', '".$info["Fecha"]."', '".$info["Cliente"]."', '".$info["Vendedor"]."',:json, '".$sucursal."', '".$info["idInterno"]."')";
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
       //OBTIENE LA BODEGA DE TALLER
       $ciataller = ObtDato($dbcon, "SELECT DISTINCT c1.comgs00
            FROM taller.prefawms p
            LEFT JOIN tienda.`pcia` c1 ON c1.compa00=p.`ciage`
            WHERE facno='".$info["idInterno"]."';");
        // echo "CIA TALLER: ". $ciataller; 
       //Busca si hay registros nuevo para envialos en el Json

       $sql = "SELECT d.`compa`, d.`idweb`, i.`inv_categ` categ, i.`inv_subca` subca, i.`inv_itnbr` itnbr, i.`inv_descripcion` descr, d.`cantidad`
       , d.`precio`, i.`inv_descuento`, i.numpart
       FROM taller.orden_det d
       INNER JOIN taller.orden_enc e ON e.`idweb`=d.`idweb` AND e.`ordengc`='".$info["idInterno"]."' /*e.`ordengc`='3119359'*/
       LEFT JOIN tienda.`inventario` i ON i.`compa`=d.`compa` AND i.`inv_codigo`=d.`codigo`
       LEFT JOIN taller.prefawms p ON p.`facno`=e.`ordengc` AND IF(p.`compatip`='N',1,2)=d.`compa` AND p.`codig`=d.`codigo`
       LEFT JOIN tienda.`pcia` c1 ON c1.compa00=e.`sucursal`
       LEFT JOIN tienda.`pcia` c2 ON c2.compa00=c1.comhe00
       WHERE p.`codig` IS NULL;";

        //echo $sql;

       $sqlN = $dbcon->prepare($sql);
       $json = "";
       $sqlN->execute();
       if ($sqlN->rowCount() > 0){
            $sql = "SELECT p.`facno`, p.`fecha`, tipo0, clien, nombr, ciage, agent, hotra, usrte, login
            ,c1.`comgs00` gsnuevos,c2.`comgs00` gsusados, ritip, ano, model, marca, poiv0, coiv0, email, cedul, placa, telef
            FROM taller.prefawms p 
            LEFT JOIN tienda.`pcia` c1 ON c1.compa00=p.`ciage`
            LEFT JOIN tienda.`pcia` c2 ON c2.compa00=c1.comhe00
            WHERE p.`facno`='".$info["idInterno"]."';";
            //echo $sql;
            $sqlt = $dbcon->prepare($sql);

            $sqlt->execute();

            $row = $sqlt->fetch();
            $json = '[{ "facno" : "'.str_pad($row["facno"],7," ", STR_PAD_LEFT).'"';
            $json .= ', "fecha" : "'.$row["fecha"].'"';
            $json .= ', "tipo0" : "'.$row["tipo0"].'"';
            $json .= ', "clien" : "'.$row["clien"].'"';
            $json .= ', "nombr" : "'.$row["nombr"].'"';
            $json .= ', "ciage" : "-ciage-"';
            $json .= ', "agent" : "'.$row["agent"].'"';
            $json .= ', "hotra" : "'.$row["hotra"].'"';
            $json .= ', "usrte" : "'.$row["usrte"].'"';
            $json .= ', "login" : "'.$row["login"].'"';

            $json .= ', "ritip" : "'.$row["ritip"].'"';
            $json .= ', "ano00" : "'.$row["ano"].'"';
            $json .= ', "model" : "'.$row["model"].'"';
            $json .= ', "marca" : "'.$row["marca"].'"';

            $json .= ', "poiv0" : "'.$row["poiv0"].'"';
            $json .= ', "coiv0" : "'.$row["coiv0"].'"';
            $json .= ', "email" : "'.$row["email"].'"';
            $json .= ', "cedde" : "'.$row["cedul"].'"';
            $json .= ', "telef" : "'.$row["telef"].'"';
            $json .= ', "placa" : "'.$row["placa"].'"';
            $json .= ', "preci" : "D"';
            $json .= ', "apart" : "N"';
            $json .= ', "exent" : "N"';
            

            $json .= ', "items" : [';
                $rows = $sqlN->fetchAll();
                foreach ($rows as $reg){
                    if($reg['compa']=="1"){
                        $guacaservice = $row["gsnuevos"];
                    }else{
                        $guacaservice = $row["gsusados"];
                    }
                    $json .= '{';
                    $json .= '"categ" : "'.$reg['categ'].'"';
                    $json .= ',"subca" : "'.$reg['subca'].'"';
                    $json .= ',"itnbr" : "'.$reg['itnbr'].'"';
                    $json .= ',"descr" : "'.$reg['descr'].'"';
                    $json .= ',"canti" : "'.$reg['cantidad'].'"';
                    $json .= ',"pvent" : "'.$reg['precio'].'"';
                    $json .= ',"compa" : "'.$guacaservice.'"';
                    $json .= ',"vent4" : "'.$reg['inv_descuento'].'"';
                    $json .= ',"nupar" : "'.$reg['numpart'].'"';
                    $json .= ',"gserv" : "'.$row["gsnuevos"].'"';
                    $json .= '},';
                }
            $json = substr($json,0,strlen($json)-1);
            $json .= ']';
            $json .= '}]';
       }
       if($json!=''){
        $json = str_replace("-ciage-", $guacaservice, $json);
       }else{
        
       }
       //echo $json;

       $json = base64_encode($json);
       //echo $json;
       //envia pedido para realizar la prefactura - crea registros en taller + 'cia'
        $data = "?pedido=".$info["idInterno"]."&json=".$json."&ciataller=".$ciataller;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/tal_taller_erp.prg'.$data; //llama webservice de orden de facturar
       //echo $apiUrl;

       
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
        
        $respuesta = "200";
        echo $json;
       /* */
       
       
    } catch(Exception $e) {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => substr($sqlinsert,0,11).'...' ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = $e->getMessage();
        SalvaError('taller_erp.php', $e->getMessage(), $sqlinsert, $dbcon);
        /** */
    }
	
	
end:
?>