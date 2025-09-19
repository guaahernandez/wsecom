<?php

   try{
       $data = "?dpi=".$dpi;
        $apiUrl = 'http://'.$ip_apache_harbour.'/ws/ws_dp.prg'.$data;
       //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
       //echo $info["code"];
       if($info["code"] == '200'){           
            echo $json;   
            $respuesta = "200";        
       }else{
           
           header('HTTP/1.1 500 Internal Server Error');
           echo $json;
           $respuesta = "500";
           //exit();
       }
       
       
    } catch(Exception $e) {
       
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('code' => '500', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); 
           $respuesta = $e->getMessage();
        
       
    }

?>