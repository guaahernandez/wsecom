<?php
   try{
        $respuesta="200";
         /** */
         $json_proc = isset($_POST['json']) ? $_POST['json'] : "";
         //if($json_proc=="") $json_proc = isset($_GET['json']) ? $_GET['json'] : "";

        $json_proc = base64_decode($json_proc);
        $json_proc = str_ireplace("<", "{", $json_proc);
        $json_proc = str_ireplace(">", "}", $json_proc);
        $json_proc = str_ireplace("'", "", $json_proc);
        $json_proc = str_ireplace("?", "\"", $json_proc);

       $prefa = isset($_POST['prefa']) ? $_POST['prefa'] : "";
       //if($prefa=="") $prefa = isset($_GET['prefa']) ? $_GET['prefa'] : "";

       //echo $json_proc;
       /**Agrega Log_2*/
    	$dirpruebas = isset($_POST['test']) ? $_POST['test'] : "1";
        if($dirpruebas=="1") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "1";

        /*
       $sqlinsert = "insert into erp.json_log ( documento, metodo, json, fc, test)values ";
       $sqlinsert .= "('".$prefa."','".$pagin."',:json, NOW(), :test)";
       $sqlt = $dbcon->prepare($sqlinsert); 
       $sqlt->bindParam(':json', $json_proc);
       $sqlt->bindParam(':test', $dirpruebas);
       $sqlt->execute();
       /**/

       //$pidtra = ObtDato($dbcon, "SELECT last_insert_id();"); 

       if ($prefa == ""){                                   //si el dato pedido esta en blanco
            header('HTTP/1.1 404 No Found');
            echo json_encode(array('code' => '204', 'message'=>'No Content', 'detail' => 'El # prefa es requerido'));
            $respuesta = "204-Prefa en blanco";
            unset($sql); 
            //SalvaError('orden_fact.php', "El pedido es requerido", "El pedido es requerido.", $dbcon);
            goto end;
        }    
        

       $info = json_decode($json_proc, true);
         if($info === null || !is_array($info) || count($info) == 0){ //si no se recibe un json valido
                header('HTTP/1.1 400 Bad Request');
                echo json_encode(array('code' => '400', 'message'=>'Bad Request', 'detail' => 'El JSON recibido no es válido'));
                $respuesta = "400-Bad Request";
                unset($sql); 
                //SalvaError('erp_pendiente.php', "Bad Request JSON", $json_proc, $dbcon);
                goto end;
          }
       //print_r($info);
       $errormsg = "";
       //if(!isset($info[0]["SUCURSAL"])) $errormsg .= "-SUCURSAL ";       
       //if(!isset($info[0]["TIPO"])) $errormsg .= "-TIPO ";        
       if(!isset($info[0]["CEDULA"])) $errormsg .= "-CEDULA ";
       if(!isset($info[0]["DIRECCION"])) $errormsg .= "-DIRECCION ";
       if(!isset($info[0]["OBSERVACIONES"])) $errormsg .= "-OBSERVACIONES ";
       if(!isset($info[0]["NOMBRE"])) $errormsg .= "-NOMBRE ";       
       if(!isset($info[0]["TIPOID"])) $errormsg .= "-TIPOID ";
       if(!isset($info[0]["CODIGOCLIENTE"])) $errormsg .= "-CODIGOCLIENTE "; 
       if(!isset($info[0]["EMAIL"])) $errormsg .= "-EMAIL "; 
       if(!isset($info[0]["TELEFONO"])) $errormsg .= "-TELEFONO "; 
       if(!isset($info[0]["PLACA"])) $errormsg .= "-PLACA "; 
       if(!isset($info[0]["MARCA"])) $errormsg .= "-MARCA "; 
       if(!isset($info[0]["MODELO"])) $errormsg .= "-MODELO "; 
       if(!isset($info[0]["ANNO"])) $errormsg .= "-ANNO "; 
       if(!isset($info[0]["CLASE"])) $errormsg .= "-CLASE "; 
       if(!isset($info[0]["VERSION"])) $errormsg .= "-VERSION ";
       if(!isset($info[0]["CILINDRAJE"])) $errormsg .= "-CILINDRAJE ";
       if(!isset($info[0]["CIAGE04"])) $errormsg .= "-CIAGE04 "; 
       if(!isset($info[0]["AGENT04"])) $errormsg .= "-AGENT04 ";
       if(!isset($info[0]["USERNAME"])) $errormsg .= "-USERNAME ";
       if(!isset($info[0]["LOGIN04"])) $errormsg .= "-LOGIN04 ";
       if(!isset($info[0]["NUCOM04"])) $errormsg .= "-NUCOM04 ";
       if(!isset($info[0]["CLASS04"])) $errormsg .= "-CLASS04 ";
       if(!isset($info[0]["IDLLA04"])) $errormsg .= "-IDLLA04 ";
       if(!isset($info[0]["TIPFE04"])) $errormsg .= "-TIPFE04 ";
       if(!isset($info[0]["TICKE04"])) $errormsg .= "-TICKE04 ";
       if(!isset($info[0]["SERIE04"])) $errormsg .= "-SERIE04 ";
       if(!isset($info[0]["RECTK04"])) $errormsg .= "-RECTK04 ";
       if(!isset($info[0]["TPEXO04"])) $errormsg .= "-TPEXO04 ";
       if(!isset($info[0]["NUEXO04"])) $errormsg .= "-NUEXO04 ";
       if(!isset($info[0]["FEEXO04"])) $errormsg .= "-FEEXO04 ";
       if(!isset($info[0]["NOEXO04"])) $errormsg .= "-NOEXO04 ";
       if(!isset($info[0]["CEDDE04"])) $errormsg .= "-CEDDE04 ";
       if(!isset($info[0]["NOMDE04"])) $errormsg .= "-NOMDE04 ";
       if($tipojson == "imp_directa"){
            if(!isset($info[0]["MEDIOPAGO"])) $errormsg .= "-MEDIOPAGO";
       }
       $lin = 0;
       foreach($info[0]["LINEAS"] as $infn){
           $lin++;
           if(!isset($infn["BODEGA"])) $errormsg .= "-L".$lin." BODEGA ";
           if(!isset($infn["CODIGO"])) $errormsg .= "-L".$lin." CODIGO ";
           if(!isset($infn["DESCRIPCION"])) $errormsg .= "-L".$lin." DESCRIPCION ";
           if(!isset($infn["CANTIDAD"])) $errormsg .= "-L".$lin." CANTIDAD ";
           if(!isset($infn["PRECIO"])) $errormsg .= "-L".$lin." PRECIO ";
           if(!isset($infn["PORCDESCU"])) $errormsg .= "-L".$lin." PORCDESCU ";
           if(!isset($infn["CLAVEDESCUENTO"])) $errormsg .= "-L".$lin." CLAVEDESCUENTO ";
           if(!isset($infn["IVA"])) $errormsg .= "-L".$lin." IVA ";
           if(!isset($infn["NUMPARTE"])) $errormsg .= "-L".$lin." NUMPARTE ";
           if(!isset($infn["UBICACION"])) $errormsg .= "-L".$lin." UBICACION ";
           if(!isset($infn["CONTENEDOR"])) $errormsg .= "-L".$lin." CONTENEDOR ";
           if(!isset($infn["PRECI04"])) $errormsg .= "-L".$lin." PRECI04 ";
           if(!isset($infn["COIV004"])) $errormsg .= "-L".$lin." COIV004 ";
           if(!isset($infn["TIPO004"])) $errormsg .= "-L".$lin." TIPO004 "; //G
           if(!isset($infn["DPROM04"])) $errormsg .= "-L".$lin." DPROM04 ";
           if(!isset($infn["POEXO04"])) $errormsg .= "-L".$lin." POEXO04 ";
       }
       
       if($errormsg != ''){
           header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('code' => '400', 'message'=>'Nodos requeridos', 'detail'=>$errormsg));
           $respuesta = $errormsg;
           unset($sql); 
           SalvaError('erp_pendiente.php', "Bad Request Nodos", $errormsg, $dbcon);
           goto end;
       }
       /**/
       
       $errormsg = "";
       if($info[0]["NOMBRE"]=='') $errormsg .= "-NOMBRE ";
       if($info[0]["TIPO"]=='') $errormsg .= "-TIPO "; 
       if($info[0]["TIPO"]=='FE'){
            if($info[0]["CEDULA"]=='') $errormsg .= "-CEDULA ";
            if($info[0]["TIPOID"]=='') $errormsg .= "-TIPOID ";
        }
       //if($info[0]["EMAIL"]=='') $errormsg .= "-EMAIL ";
       //if($info[0]["TELEFONO"]=='') $errormsg .= "-TELEFONO ";
       //if($info[0]["PAGO"]=='') $errormsg .= "-PAGO ";
       $lin = 0;
       foreach($info[0]["LINEAS"] as $infn){
           $lin++;
           if($infn["CODIGO"]=='') $errormsg .= "-L".$lin." CODIGO ";
           if($infn["DESCRIPCION"]=='') $errormsg .= "-L".$lin." DESCRIPCION ";
           if($infn["CANTIDAD"]='') $errormsg .= "-L".$lin." CANTIDAD ";
           if($infn["PRECIO"]=='') $errormsg .= "-L".$lin." PRECIO ";
           //if($infn["UBICACION"]=='') $errormsg .= "-L".$lin." UBICACION ";
           if($infn["BODEGA"]=='') $errormsg .= "-L".$lin." BODEGA ";
       }
       
       if($errormsg != ''){
           header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('code' => '400', 'message'=>'Datos requeridos', 'detail'=>$errormsg));
           $respuesta = $errormsg;
           unset($sql); 
           SalvaError('erp_pendiente.php', "Bad Request Datos", $errormsg, $dbcon);
           goto end;
       }
       /**/
       
       $lineas = $info[0]['LINEAS'];
       // 5. Preparar la consulta de inserción
        $sql = "REPLACE INTO erp.lineas_pedido (prefa,
            bodega, codigo, descripcion, cantidad, precio, 
            porcdescu, clavedescuento, iva, tipo004, numparte, ubicacion, contenedor,
            preci04, coiv004, dprom04, poexo04, tipdesc, ivamonto
        ) VALUES (
            :prefa, :bodega, :codigo, :descripcion, :cantidad, :precio,
            :porcdescu, :clavedescuento, :iva, :tipo004, :numparte, :ubicacion, :contenedor, 
            :preci04, :coiv004, :dprom04, :poexo04, :tipdesc, :ivamonto
        )
        ";

        $stmt = $dbcon->prepare($sql);

        // 6. Insertar cada línea
        $contador = 0;
        foreach ($lineas as $item) {
        try {
            $stmt->execute([
                ':prefa'          => $prefa,
                ':bodega'         => $item['BODEGA'],
                ':codigo'         => $item['CODIGO'],
                ':descripcion'    => $item['DESCRIPCION'],
                ':cantidad'       => (float)$item['CANTIDAD'],
                ':precio'         => (float)$item['PRECIO'],
                ':porcdescu'      => (float)($item['PORCDESCU'] ?? 0),
                ':clavedescuento' => (int)($item['CLAVEDESCUENTO'] ?? 0),
                ':iva'            => (float)$item['IVA'],
                ':tipo004'        => $item['TIPO004'] ?? '',
                ':numparte'       => $item['NUMPARTE'] ?? '',
                ':ubicacion'      => $item['UBICACION'] ?? '',
                ':contenedor'     => $item['CONTENEDOR'] ?? '',
                ':preci04'        => (float)($item['PRECI04'] ?? 0),
                ':coiv004'        => $item['COIV004'] ?? '',
                ':dprom04'        => (float)($item['DPROM04'] ?? 0),
                ':poexo04'        => (float)($item['POEXO04'] ?? 0),
                ':tipdesc'       => $item['TIPDESC'] ?? '',
                ':ivamonto'       => (float)$item['IVAMONTO']
            ]);
            $contador++;
            } catch (PDOException $e) {
                // Opcional: registrar error y continuar o detener
                echo("Error al insertar línea: " . $e->getMessage());
                SalvaError('erp_pendiente.php', $e->getMessage(), $sql, $dbcon);
            }
        }
        unset($info[0]['LINEAS']);
        $json_proc = json_encode($info);
        echo $json_proc;
/*        
       //enviaCorreo('','alvaro.hernandez@laguaca.cr','','','Pedifo '.$pedido, '', '<h2>Orden de facturación</h2><p>#'.$pedido.'</p><p>'.$sqlinsert.'</p>');
       $json_proc = base64_encode($json_proc);
       //envia PREFA para insertar en pendientes
       

       $data = "?prefa=".$prefa."&test=".$dirpruebas."&json=".$json_proc."&tipojson=".$tipojson;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ERP_pendientes.prg'.$data; //llama webservice de orden de facturar
       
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
            SalvaError('erp_pendiente.prg', "Internal Server Error", $json, $dbcon);
            goto end;
        }   
       
        header('HTTP/1.1 200 OK');
        echo $json;
        unset($sql); 
       $respuesta = "200";
       
        //actualiza log con respuesta
        $sqlinsert = "update erp.json_log set respuesta = :json where ind = ".$pidtra;
        $sqlr = $dbcon->prepare($sqlinsert); 
        $sqlr->bindParam(':json', $json);
        $sqlr->execute();

       //envia correo
       
       /**/
       
       
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => $sqlinsert ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = $e->getMessage();
        SalvaError('erp_pendiente.php', $e->getMessage(), $sqlinsert, $dbcon);
    }
	
	
end:
?>