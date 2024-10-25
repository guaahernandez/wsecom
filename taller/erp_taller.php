    <?php
   try{       

       //envia datos para crear el pedido
        $data = "?pedido=".$pedido."&json=".$json."&ruta=".$ruta."&ciaenvia=".$ciaenvia."&ciarecibe=".$ciarecibe
        ."&test=".$test."&alium=".$alium."&excep=".$excep;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/tal_erp_taller_test.prg'.$data; //llama webservice de crear pedido
        //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
        
        echo $json;

       $respuesta = "200";
       
    } catch(Exception $e) {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500', 'sql' => substr($sqlinsert,0,50).'...' ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = "500";
        SalvaError('erp_taller.php', $e->getMessage(), $sqlinsert, $dbcon);
        /** */
    }
	
	
end:
?>