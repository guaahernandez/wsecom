<?php
//include('conn.php');

if($pedido == ''){
    header('HTTP/1.1 404 No Found');
    echo json_encode(array('code' => '205', 'message'=>'El dato pedido es requerido'));
    exit();
}

$sqlbase="update `ordenes_enc` set estadobpi=1
WHERE pedido = '".$pedido."' and estado = 'ent'";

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
		echo json_encode(array('code' => '200', 'message'=>'Pedido Finalizado'));
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('code' => '204', 'message'=>'No Content'));

?>