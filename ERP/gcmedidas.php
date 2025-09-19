<?php

try{
    $sku = $_POST['sku'];
    $length = $_POST['length'];
    $width = $_POST['width'];
    $height = $_POST['height'];
    $actualWeight = $_POST['actualWeight'];
    $cubicVolume = $_POST['cubicVolume'];
    $status = $_POST['status'];

    $data = "?sku=".$sku."&length=".$length."&width=".$width."&height=".$height."&actualWeight=".$actualWeight."&cubicVolume=".$cubicVolume."&status=".$status."&ind=".$_POST["ind"]."&dimensionUnit=".$_POST["dimensionUnit"]."&weightUnit=".$_POST["weightUnit"];
    $apiUrl = 'http://'.$ip_apache_harbour.'/ws/wh_gcmedidas.prg'.$data;

    //echo "apiUrl: ".$apiUrl;

    $sqlinsert = "update whs.gcmedidas set procesado = '1'";
    $sqlinsert .= " where ind = :ind";
    $sqlt = $dbcon->prepare($sqlinsert); 
    $sqlt->bindParam(':ind', $_POST["ind"]);
    $sqlt->execute();

    $curl = curl_init($apiUrl);
    curl_setopt($curl, CURLOPT_ENCODING,"");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    $json = curl_exec($curl);
    $info = json_decode($json, true);

    $respuesta = "200";
    
    echo $json;
    
    // if($info[0]["code"] == '200'){
    //     $respuesta = "200";    
    //     header('HTTP/1.1 200 OK');
    //     echo "[".json_encode(array('code' => '200', 'message' =>  'Ok'))."]";  
    // }else{        
    //     header('HTTP/1.1 204 No Found');
    //     echo $json;
    //     $respuesta = "204";
    // }
    
} catch(Exception $e) {
    
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('code' => '500', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
    unset($sql); 
        $respuesta = $e->getMessage();
    
    
}

?>