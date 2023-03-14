<?php
include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT CONCAT(model,' ', desde,'-',CASE WHEN ISNUMERIC(hasta)=1 THEN hasta else YEAR(NOW()) END)dato, subca as indice FROM marcamodeloano 
        where ISNUMERIC(desde)=1 and marca='".$marca."'
        and desde <=  ".$year." and  ".$year." <=CASE WHEN ISNUMERIC(hasta)=1 THEN hasta else YEAR(NOW()) END order by dato");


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