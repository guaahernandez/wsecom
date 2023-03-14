<?php
include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT SUBCA, DESDE, 
CASE 
WHEN HASTA='UP' THEN YEAR(NOW()) 
WHEN HASTA='-' THEN YEAR(NOW())
WHEN HASTA='-UP' THEN YEAR(NOW())
ELSE HASTA END AS 'HASTA',
MARCA, MODEL 
FROM `marcamodeloano` WHERE NOT subca IN ('','13B.') AND DESDE != 0 AND NOT model IN ('.','','-','2012','2019')");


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