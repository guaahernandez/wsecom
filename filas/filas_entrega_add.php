    <?php
       ini_set('display_errors', 1);
       ini_set('display_startup_errors', 1);
       error_reporting(E_ALL);

   try{       
       
        
       //envia datos 
        // $data = "?sucursal=$sucursal&destino=$destino&estado=$estado&tiquete=$tiquete&factura=$factura&monto=$monto&tipodoc=$tipodoc&codtrans=$codtrans";
        // $apiUrl = 'http://'.$ip_apache_harbour.'/ws/filas_entrega_add.prg'.$data; //llamada webservice
        
        // echo $apiUrl;

        // $curl = curl_init($apiUrl);
        // curl_setopt($curl, CURLOPT_ENCODING,"");
        // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        // $json = curl_exec($curl);
        // curl_close($curl);        
        // echo $json;
        
        // $info = json_decode($json, true);
        
        $respuesta = '200';
       
       
    } catch(Exception $e) {
        
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('code' => '500' ,'Caught exception: ',  $e->getMessage()))."]";
        unset($sql);
        $respuesta = "500";
        SalvaError('filas_entrega_add.php', $e->getMessage(), $sqlinsert, $dbcon);
        /** */
    }
	
	
end:
?>