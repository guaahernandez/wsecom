<?php

   //try{
        $respuesta = "200";
        
        $json_proc = isset($_POST['json']) ? $_POST['json'] : "";
         if($json_proc=="") $json_proc = isset($_GET['json']) ? $_GET['json'] : "";
        //echo "JSON Recibido: ".$json_proc."<br>";
        $json_proc = base64_decode($json_proc);
        $json_proc = str_ireplace("<", "{", $json_proc);
        $json_proc = str_ireplace(">", "}", $json_proc);
        $json_proc = str_ireplace("'", "", $json_proc);
        $json_proc = str_ireplace("?", "\"", $json_proc);       

        $conse = isset($_POST['prefa']) ? $_POST['prefa'] : "";
        if($conse=="") $conse = isset($_GET['prefa']) ? $_GET['prefa'] : "";

        $dirpruebas = isset($_POST['test']) ? $_POST['test'] : "1";
        if($dirpruebas=="1") $dirpruebas = isset($_GET['test']) ? $_GET['test'] : "1";        

        $info = json_decode($json_proc, true);        

        foreach($info[0]["LINEAS"] as $data){//recorre las lineas del pedido
            $codigos .= $data["CODIGO"].":".$data["CANTI04"]."|";
        }
        $codigos = substr($codigos, 0, -1); //quita el ultimo caracter "|"
        
        if(substr($info[0]["CLIEN04"],0, 1) == 'S'){ //si biene con S-01, S-02, etc.
            $cia = substr($info[0]["CLIEN04"], 2); //obtiene el 01 de S-01
        }else{
            $cia = $info[0]["CLIEN04"]; //si no biene con S-01, S-02, etc. entonces es el codigo de la cia
        }

        //[{"TIREG04":"S","FACNO04":67,"CLIEN04":"S-04","ORIGEN":"06","AGENT04":"1103","PEDID04":"CORT","SOLIC04":"ERP"
        //,"LINEAS":[{"CODIGO":"01-AE100-015R","CANTI04":1}]}]

        $ciapedir = $info[0]["ORIGEN"];
        $TIREG04 = 'P';//$info[0]["TIREG04"];
        $AGENT04 = $info[0]["AGENT04"];
        $ORDEN04 = 'PEDIDO';//$info[0]["FACNO04"];
        $PEDID04 = $info[0]["PEDID04"];
        $SOLIC04 = $info[0]["SOLIC04"];
        $CARA104 = (isset($info[0]["OBSERVACIONES"])) ? $info[0]["OBSERVACIONES"] : '';

        $USERNAME = (isset($info[0]["USERNAME"])) ? $info[0]["USERNAME"] : $AGENT04;
        
        $sqlinsert = "insert into erp.json_log ( documento, metodo, json, fc, test)values ";
        $sqlinsert .= "('".$conse."','".$pagin."',:json, NOW(), :test)";
        $sqlt = $dbcon->prepare($sqlinsert); 
        $sqlt->bindParam(':json', $json_proc);
        $sqlt->bindParam(':test', $dirpruebas);
        $sqlt->execute();

        $pidtra = ObtDato($dbcon, "SELECT last_insert_id();"); 

        if($ciapedir != "51"){
            //Verificar si hay inventario       
            $vdata = "?cia=" . $ciapedir . "&codigos=".$codigos."&test=".$dirpruebas."&ciapedir=UNICA"; 
            
            //
            //echo "Verificando inventario disponible: <br>";

            $vch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv_tot2.prg".$vdata);    
            curl_setopt($vch, CURLOPT_RETURNTRANSFER, true);    
            curl_setopt($vch, CURLOPT_CUSTOMREQUEST, "GET");    
            $vjson = curl_exec($vch);    
            curl_close($vch);
            $vinfo = json_decode($vjson, true);
            $respuesta = $vinfo[0]["code"];
            
            $sqlinsert = "update erp.json_log set respuesta = :json where ind = ".$pidtra;
            $sqlr = $dbcon->prepare($sqlinsert); 
            $sqlr->bindParam(':json', $vjson);
            $sqlr->execute();
        }else{
            $vinfo[0]["code"] = '200';
        }

        if($vinfo[0]["code"] != '200'){ //code <> 200 = no alcanza el inventario disponible
            header('HTTP/1.1 500 Internal Server Error');
            echo $vjson;
            //SalvaError('reservar.php-verificartot', 'Inventario insuficiente', $vdata, $dbcon);
        }else{   
            if($ciapedir == "51"){
                // _CODIGOS = hb_ATokens(DATA["codigos"],"|")  
                // _TEST = ntoc(DATA["test"])    
                // _PEDID = DATA["pedid"]
                // _CIAdes = DATA["cia"]
                // _PREFA = DATA["prefa"]
                $data = "?pedido=".$conse."&codigos=".$codigos."&cia=".$cia."&test=".$dirpruebas."&ciapedir=".$ciapedir;
                $data .= "&TIREG04=".$TIREG04."&AGENT04=".$AGENT04."&ORDEN04=".$ORDEN04."&PEDID04=".$PEDID04."&SOLIC04=".$SOLIC04."&USERNAME=".$USERNAME."&CARA104=".urlencode($CARA104);
                $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_pedidos_m2.prg'.$data;
            }else{
                // M_TIREG04
                // M_AGENT04
                // M_ORDEN04
                // M_PEDID04
                // M_SOLIC04
                $data = "?pedido=".$conse."&codigos=".$codigos."&cia=".$cia."&test=".$dirpruebas."&ciapedir=".$ciapedir;
                $data .= "&TIREG04=".$TIREG04."&AGENT04=".$AGENT04."&ORDEN04=".$ORDEN04."&PEDID04=".$PEDID04."&SOLIC04=".$SOLIC04."&USERNAME=".$USERNAME."&CARA104=".urlencode($CARA104);
                $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_reservar_v2.prg'.$data;
                //echo $apiUrl;
            }
            //echo $apiUrl;
            //goto end;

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
       }
       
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