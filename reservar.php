<?php
//include('conn.php');
//$dbcon = connect($db);
/* sacamos las facturas de la bd */

   //try{
       
       /*Verificar si hay inventario*/
       $vdata = "?cia=00&codigos=".$codigos."&test=".$dirpruebas."&ciapedir=TL"; 
       //echo $vdata;   
        $vch = curl_init("http://".$ip_apache_harbour."/ws/ws_verificar_inv_tot2.prg".$vdata);    
        curl_setopt($vch, CURLOPT_RETURNTRANSFER, true);    
        curl_setopt($vch, CURLOPT_CUSTOMREQUEST, "GET");    
        $vjson = curl_exec($vch);    
        curl_close($vch);
       $vinfo = json_decode($vjson, true);
       if($vinfo[0]["code"] != '200'){ /*code <> 200 = no alcanza el inventario disponible*/
           echo $vjson;
           SalvaError('reservar.php-verificartot', 'Inventario insuficiente', $vdata, $dbcon);
       }else{
           /****************************/
           $sqlt = $dbcon->prepare("LOCK TABLES ws_consec WRITE;"); //bloquea la tabla 
           //$sqlt->execute();
           
           $sql = $dbcon->prepare("SELECT consec FROM ws_consec where codigo='PT';"); //obtiene el consecutivo
           $sql->execute();
           $datos = $sql->fetch();
           $conse = "F".substr("000000".$datos["consec"],-7);

           $sql = $dbcon->prepare("update ws_consec set consec = consec + 1 where codigo='PT';");
           $sql->execute();

           $sqlt = $dbcon->prepare("UNLOCK TABLES;");
           $sqlt->execute();

           $d_codigos = explode("|", $_POST["codigos"]);
           //echo $_POST["codigos"];

           $sqlinsert = "insert into reserva_enc (pedido, cia_des, codigo, cant_ped, estado, fc, rprecio)values";
           $coma = "";
           foreach($d_codigos as $cod){
               $codigo = explode(":", $cod);
               $sqlinsert .= $coma."('".$conse."','".$_POST["cia"]."','".$codigo[0]."', ".$codigo[1].", 'PE', NOW(),".$codigo[2].")";
               $coma=", ";
               //echo " codigo: ".$codigo[0]. " stock: ".$codigo[1] ;
           }

           //echo $sqlinsert;
           $sql = $dbcon->prepare($sqlinsert);
           $sql->execute();

           $data = "?pedido=".$conse."&codigos=".$_POST["codigos"]."&cia=".$_POST["cia"]."&test=".$dirpruebas;
            $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_reservar.prg'.$data;
           //echo $apiUrl;
            $curl = curl_init($apiUrl);
            curl_setopt($curl, CURLOPT_ENCODING,"");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);  
            $json = curl_exec($curl);
            $info = json_decode($json, true);
           //echo $json;
           //echo $codigos;
           if($info[0]["code"] == '200'){
                $noimp = "1";
                $compa = 1;
                include('descuentos3.php');

               $sql_lc = $dbcon->prepare("SET lc_time_names = 'es_ES';");
               $sql_lc->execute();
               
               $sql = 'SELECT CONCAT(\'"fec_larga" : "\',IFNULL(llegada5(o.`cia_des`, o.`fc`, o.`pedido`),\'Entrega inmediata\'),\'", "dias" : "\',
                IFNULL(llegada2(o.`cia_des`, o.`fc`, o.`pedido`),0),\'", "fec_corta" : "\',
                DATE_FORMAT(DATE_ADD(o.fc, INTERVAL IFNULL(llegada2(o.`cia_des`, o.`fc`, o.`pedido`),0)*24 HOUR),\'%Y-%m-%d\'),\'"\')llegadafecha 
                FROM reserva_enc o WHERE o.`pedido`=\''.$info[0]["pedido"].'\';';
               
               echo '[{ "code" : "200" , "pedido" : "'.$info[0]["pedido"].'", ';
               echo ObtDato($dbcon, $sql);
               echo ', "descuentos" : [';
               $d1 = explode('|', $aplicagen);
               $coma="";
               foreach ($d1 as $d2) {
                $d = explode(':', $d2);

                $sql = "select round(i.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)PRECIO_UNITARIO, IFNULL(d.`PrecioEspecial`,0)PRECIO_OFERTA_UNITARIO, IFNULL(d.`nombre`,'') TIPO_OFERTA from `inventario` i 
                left join `v_descxlista` d on d.`codigo`=i.`inv_codigo`
                where i.`compa`=1 and i.`inv_codigo` = '".$d[0]."';";
                $sqlE = $dbcon->prepare($sql);
                $sqlE->execute();
                $infoE = $sqlE->fetchAll(PDO::FETCH_ASSOC);
                //Comentado para que no aplique el descuento - 28/01/2025
                echo $coma.'{"SKU" : "'.$d[0].'", "DESCUENTO" : '.$d[1].', "PRECIO" : '.$d["2"];
                echo ',"PRECIO_UNITARIO" : '.$infoE[0]["PRECIO_UNITARIO"];
                echo ',"PRECIO_OFERTA_UNITARIO" : '.$infoE[0]["PRECIO_OFERTA_UNITARIO"];
                if($infoE[0]["PRECIO_OFERTA_UNITARIO"]==$infoE[0]["PRECIO_UNITARIO"]){
                    $infoE[0]["TIPO_OFERTA"] = '0';
                }
                echo ',"TIPO_OFERTA" : "'.$infoE[0]["TIPO_OFERTA"].'"';
                echo '}';
                
                
                //echo $coma.'{"SKU" : "'.$d[0].'", "DESCUENTO" : 0, "PRECIO" : 0 }';
                $coma=", ";
               }
               echo ']}]';

               //enviaCorreo('','alvaro.hernandez@laguaca.cr','','','Reserva '.$info[0]["pedido"], '', '<h2>Reserva Nueva</h2><p>#'.$info[0]["pedido"].'</p><p>'.$sqlinsert.'</p>');
               
               //guarda el porcentaje de descuento aplicado
               if($aplicagen!=''){
                foreach (explode('|', $aplicagen) as $apl) {//recorre los codigos para buscar descuentos en lista 
                    $c = explode(":", $apl);
                    //Comentado para que no aplique el descuento - 28/01/2025
                    Ejecutar($dbcon,"UPDATE reserva_enc SET descuento = $c[1] where pedido = '$conse' and codigo = '$c[0]';");
                    //Agregar el descuento en 0 por el momento - 28/01/2025
                    //Ejecutar($dbcon,"UPDATE reserva_enc SET descuento = 0 where pedido = '$conse' and codigo = '$c[0]';");
                }
                }
               $respuesta = "200";
           }else{
               if($info[0]["code"] == '7008'){
                    header('HTTP/1.1 500 Internal Server Error');
                   echo "[".json_encode(array("code" => "500", "MESSAGE_" => $info[0]["MESSAGE"], "pedido" => $info[0]["pedido"]))."]"; 
                   $respuesta = $info[0]["MESSAGE"];
                   //------------anula la reserva
                   $pedido=$conse;
                   $autoanula = 1;
                   include("anula_reserva.php");
                   //----------------------------
                   SalvaError('reservar.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["ruta"], $dbcon);
               }else{
                   header('HTTP/1.1 500 Internal Server Error');
                   echo $json;
                   $respuesta = "500";
                   SalvaError('reservar.php', $info[0]["DESCRIPTION"]."-".$info[0]["MESSAGE"], $info[0]["ruta"], $dbcon);
              }

           }
       }
       /**/
       /*
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'))."]";
       $respuesta = $e->getMessage();
       SalvaError("reservar.php", $e->getMessage(), "", $dbcon);
       unset($sql);
    }
	/** */
?>