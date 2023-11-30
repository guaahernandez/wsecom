    <?php
   try{       
       
    //    $json_proc = str_ireplace("<", "{", $json);
    //    $json_proc = str_ireplace(">", "}", $json_proc);
    //    $json_proc = str_ireplace("'", "", $json_proc);
    //    $json_proc = str_ireplace("?", "\"", $json_proc);
       
       //echo $json;
       //envia datos para crear el pedido
        $data = "?pedido=".$pedido."&json=".$json."&ruta=".$ruta."&cia=".$cia."&test=1";
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/taller_orden.prg'.$data; //llama webservice de orden de facturar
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
        SalvaError('orden_taller.php', $e->getMessage(), $sqlinsert, $dbcon);
        /** */
    }
	
	
end:
?>