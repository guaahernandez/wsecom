<?php
//include('conn.php');
$dbcon = connect($db);

/**07-Nov-2022%207%3A18%3A04%20AM */
$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

/*  */
$sql = $dbcon->prepare("SELECT e.inv_codigo codigo FROM act_eliminados e 
WHERE e.`fc` > '$fecha' AND LEFT(e.`inv_codigo`,2) IN ('01','02','03','04','05','08','09');");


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