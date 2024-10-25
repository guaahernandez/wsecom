<?php
//include('conn.php');
$dbcon = connect($db);

/**07-Nov-2022%207%3A18%3A04%20AM */
$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

$s = "insert into consumows_log(metodo, pagin, canti, fecha) values ('Eliminar',$saltar, $tam_pag, '$fecha')";
$sql = $dbcon->prepare($s);
$sql->execute();

/*  */
$s = "SELECT a.inv_codigo FROM `act_eliminados` a 
INNER JOIN `inventario` i ON i.`inv_codigo`=a.`inv_codigo`
WHERE i.`compa`=1 AND a.fc > '$fecha' AND i.`inv_categ` IN ('01','02','03','04','05','08','09');";
$sql = $dbcon->prepare($s);

//echo $s;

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
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>