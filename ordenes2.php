<?php
//include('conn.php');

$sqlbase="SELECT DISTINCT o.`pedido`, fun_tracking2(o.pedido)trac
FROM ordenes_enc o
WHERE o.pedido = '".$pedido."'";

$dbcon = connect($db);

$idioma = $dbcon->prepare("SET lc_time_names = 'es_ES';");
$idioma->execute();

$sql = $dbcon->prepare($sqlbase);

   try{
        $sql->execute();
       //$sqlt->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
        $dat = $sql->fetch();
        
        echo '{"pedido": "'.$dat["pedido"].'", "status" : "';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        echo $dat["trac"];
        echo '"}';
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>