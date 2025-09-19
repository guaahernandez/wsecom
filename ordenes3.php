<?php
//include('conn.php');

if($status == ''){
    header('HTTP/1.1 404 No Found');
    echo json_encode(array('code' => '205', 'message'=>'El dato status es requerido'));
    exit();
}

$sqlbase="SELECT distinct e.`pedido` FROM `ordenes_enc` e
WHERE e.`fc` > DATE_SUB(NOW(),INTERVAL 1 MONTH) and e.estadobpi = 0
and `fun_tracking2`(e.`pedido`) = '".$status."'";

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
echo json_encode(array('code' => '204', 'message'=>'No Content'));
continuar:
?>