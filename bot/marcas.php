<?php
//include('conn.php');

/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT * FROM `botmarcas` ORDER BY marca;");


   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); 
        goto continuar;
    }
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
		unset($sql);
        goto continuar;
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));
continuar:
?>