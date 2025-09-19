    <?php
       ini_set('display_errors', 1);
       ini_set('display_startup_errors', 1);
       error_reporting(E_ALL);

   try{     
        $tiquete = (isset($_POST['tiquete'])) ? $_POST['tiquete'] : "";
        $vendedor = (isset($_POST['vendedor'])) ? $_POST['vendedor'] : "";
        $prefac = (isset($_POST['prefac'])) ? $_POST['prefac'] : "";
        $agente = (isset($_POST['agente'])) ? $_POST['agente'] : "";
        $segme = (isset($_POST['segme'])) ? $_POST['segme'] : "";
        $cliente = (isset($_POST['cliente'])) ? $_POST['cliente'] : "";
        $guacac = (isset($_POST['guacac'])) ? $_POST['guacac'] : "";
        $nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
        $codigo = (isset($_POST['codtrans'])) ? $_POST['codtrans'] : "";

        $nombre = base64_encode($nombre);
          
        if($tiquete == "") {   
                    
            $sql = "SELECT IF(fechac<DATE(NOW()),0,IFNULL(MAX(consec),0))consec FROM xama.consecutivos where agenci='$sucursal' and tipoco='$tipodoc'";
            $detalle = $sql;
            $consec = ObtDato($dbcon, $sql);
            //echo "consec=".$consec;
            If ($consec == "0"){
                $sql = "replace into xama.consecutivos(agenci, tipoco, consec, fechac) values ('$sucursal','$tipodoc',1, NOW())";
                //echo "sql=".$sql;
                Ejecutar($dbcon, $sql);
                $consec = "1";
            }else{
                $sql = "update xama.consecutivos set consec = $consec + 1, fechac=NOW() where agenci = '$sucursal' and tipoco='$tipodoc'";
                Ejecutar($dbcon, $sql);
                $consec = $consec + 1;
            }
            $tiquete = $tipodoc."-".$consec;

            $sql = "INSERT INTO xama.ticket_enc (n_sede, ticket, vended, prefer, destin, factur, monto, fechac, horenv) VALUES ('$sucursal','$tiquete','', 0, '$tipodoc','$factura', 0, NOW(),NOW())";
            $detalle = $sql;
            Ejecutar($dbcon, $sql);
            $codigo = ObtDato($dbcon, "SELECT LAST_INSERT_ID();");

            $sql = "INSERT INTO xama.ticket_det (n_sede, ticket, fechac, ubicac, llamar, destin, codigt, factur, segund) VALUES (
            '$sucursal','$tiquete', NOW(), 'E', 0, 'ENTREGAS', $codigo, '$factura',0)";
            $detalle = $sql;
            Ejecutar($dbcon, $sql);
        }

       //envia datos 
        $data = "?sucursal=$sucursal&destino=$destino&estado=$estado&tiquete=$tiquete&factura=$factura&monto=$monto&tipodoc=$tipodoc&codtrans=$codigo&vendedor=$vendedor&nombre=$nombre&agente=$agente&segme=$segme&cliente=$cliente&guacac=$guacac&prefac=$prefac";
        $detalle = $data;

        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/filas_entrega_add.prg'.$data; //llamada webservice
        //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        curl_close($curl);        
        echo $json;
        
        $info = json_decode($json, true);
        
        $respuesta = '200';
       
       
    } catch(Exception $e) {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500' ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = "500";
        SalvaError('filas_entrega_add.php', $e->getMessage(), $detalle, $dbcon);
        /** */
    }
	
	
end:
?>