<?php
//include('conn.php');

$sqlbase="SELECT DISTINCT o.`pedido`, fun_tracking2(o.pedido)trac
FROM ordenes_enc o
WHERE o.pedido = '".$pedido."'";

$respuesta = $sqlbase;
$sqll = $dbcon->prepare("UPDATE procesos_log SET estado='2', ffin=NOW(), respuesta=:RESPUESTA WHERE pid=:PID");
        $sqll->bindValue(':RESPUESTA', $respuesta);
        $sqll->bindValue(':PID', $pidlog);
        $sqll->execute();

$idioma = $dbcon->prepare("SET lc_time_names = 'es_ES';");
$idioma->execute();
/*
$s = "insert into consumows_log(metodo, pagin, canti, fecha) values ('ordenes',0, 0, '$pedido')";
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
*/
$sql = $dbcon->prepare($sqlbase);

   try{
        $sql->execute();
       //$sqlt->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); 
        goto continuar;
        //unset($dbcon);
        //exit();
    }
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
        $dat = $sql->fetch();
        
        $fecha = ObtDato($dbcon,"SELECT IFNULL(MAX(t2.`fecha`),NOW())fecha FROM `track_base_spider` t
        LEFT JOIN `tracking_2` t2 ON t2.`evento`=t.`evento`
        WHERE t2.`pedido` = '".$dat["pedido"]."' AND t.`orden`=".$dat["trac"]."");

        echo '{"pedido": "'.$dat["pedido"].'", "status" : "';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        echo $dat["trac"];
        echo '", "fecha": "'.$fecha.'"}';
		unset($sql); 
        goto continuar;
        //unset($dbcon);
		//exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

continuar:

?>