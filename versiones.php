<?php
$dbcon = connect($db);

if($key<>'test2021'){
    $s = "insert into consumows_log(metodo, pagin, canti, fecha) values ('versiones',0, 0, '$fecha')";
    $sql = $dbcon->prepare($s);
    $sql->execute();
}

$sql = $dbcon->prepare("SELECT * FROM versiones;");


   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
        $coma = '';
        echo "[";
        foreach ($regis as $reg){
            echo $coma;            
            echo '{"codigo" : "'.$reg["codigo"].'",';            
            echo '"version" : "'.$reg["version"].'"';
            echo '}';           
            $coma = ',';
        }
        echo "]";
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>