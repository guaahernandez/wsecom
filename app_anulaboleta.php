<?php
if($autoanula == 0){
    //include('conn.php');
    //$dbcon = connect($db);
}
/* sacamos las facturas de la bd */
 //error_reporting(E_ALL);
   try{
       $data = "?boleta=".$boleta;
       if($test=='1'){
            $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_anulaboleta_test.prg'.$data;
       }else{
            $apiUrl = 'http://'.$ip_apache_harbour.'/ws/app_anulaboleta.prg'.$data;
       }
       //echo $apiUrl;
        $curl = curl_init($apiUrl);
        curl_setopt($curl, CURLOPT_ENCODING,"");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $json = curl_exec($curl);
        $info = json_decode($json, true);
       //echo $json;
       
       if($info[0]["code"] == '200'){
            $respuesta = "200";
           $str = "update app_guacaclub.wsboletas set fa = NOW(), estado='1', detalle='".$info[0]["message"]."'";
            $str .= " where boleta='$boleta'";
            $sql = $dbcon->prepare($str);
            $sql->execute();
           echo $json;
       }else{
           if($info[0]["code"] == '404'){
                header('HTTP/1.1 404 No procesado');
               echo $json;
               $respuesta = "404";

                $str = "update app_guacaclub.wsboletas set fa = NOW(), estado='2', detalle='".$info[0]["message"]."'";
                $str .= " where boleta='$boleta'";
                $sql = $dbcon->prepare($str);
                $sql->execute();

           }else{
               header('HTTP/1.1 500 Internal Server Error');
               echo $json;
               $respuesta = $info[0]["code"];

               $str = "update app_guacaclub.wsboletas set fa = NOW(), estado='3', detalle='".$info[0]["message"]."'";
                $str .= " where boleta='$boleta'";
                $sql = $dbcon->prepare($str);
                $sql->execute();
           }           
       }
       
    } catch(Exception $e) {
        $respuesta = "500";
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('code' => '500', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); 
        $respuesta = $e->getMessage();
        
       
    }

?>