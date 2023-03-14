<?php
//include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
/*
$sql = $dbcon->prepare("SELECT u.`codigo`, CONCAT('http://ws.laguacamaya.cr:13569/imagenes/', u.`direccion`) url FROM imagenes_url u
INNER JOIN act_img t ON t.`inv_codigo`=u.`codigo`
WHERE t.fc > '".$fecha."';");
*/
$sql = $dbcon->prepare("SELECT a.codigo, GROUP_CONCAT(a.`aplic` SEPARATOR '|')aplicaciones FROM aplicaciones_a a
WHERE a.fm > '".$fecha."' GROUP BY a.codigo;");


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
            echo '"aplicaciones" : "'.$reg["aplicaciones"].'"';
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