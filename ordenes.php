<?php
//include('conn.php');

$sqlbase="SELECT DISTINCT o.`pedido`, o.`cedula`, o.`nombre`, c.`desc_trasa` as destino, o.`correo`, o.`observaciones`, o.`placa`, o.`marca`, o.`modelo`, o.`anno`
, o.`fc`, o.`clase`, o.`tipofe`, s.control, s.cia_res, fun_tracking(o.pedido)trac,
llegada(o.`sucursal`, o.`fc`, o.`pedido`)llegatxt, 
llegada2(o.`sucursal`, o.`fc`, o.`pedido`)llegadias,
DATE_FORMAT(DATE_ADD(o.fc, INTERVAL llegada2(o.`sucursal`, o.`fc`, o.`pedido`)*24 HOUR),'%Y-%m-%d')llegadafecha
FROM ordenes_enc o
LEFT JOIN cias c ON c.`codigo`=o.`sucursal`
LEFT JOIN(
SELECT pedido, GROUP_CONCAT(adaiasal)control, GROUP_CONCAT(cia_res) cia_res FROM(
SELECT o.`pedido`,d.`adaiasal`, d.`cia_res` 
FROM ordenes_enc o 
INNER JOIN `reserva_det` d ON d.`pedido`=o.`pedido`
WHERE o.pedido = '".$pedido."'
GROUP BY o.`pedido`, d.`adaiasal`) AS s GROUP BY pedido
) AS s ON s.pedido=o.`pedido`
WHERE o.pedido = '".$pedido."'";

$dbcon = connect($db);

$idioma = $dbcon->prepare("SET lc_time_names = 'es_ES';");
$idioma->execute();

$sql = $dbcon->prepare($sqlbase);
/*
$sqltrac = "SELECT b.pasos, s.fecha FROM `track_base` b
LEFT JOIN (SELECT evento, MAX(fecha) fecha FROM `tracking_2` d
WHERE d.`pedido`='".$pedido."'
GROUP BY pedido, evento
HAVING COUNT(*) = (SELECT COUNT(*) FROM `reserva_det` WHERE `pedido`='".$pedido."')) s ON s.evento=b.`pasos`
WHERE b.`estado`=1 ORDER BY b.`orden`;";

$sqlt = $dbcon->prepare($sqltrac);
*/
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
        //echo '[{"pedido": "'.$dat["pedido"].'", "cedula": "'.$dat["cedula"].'", "nombre": "'.$dat["nombre"].'", "destino": "'.$dat["destino"].'", "correo": "'.$dat["correo"].'", "observaciones": "'.$dat["observaciones"].'", "placa": "'.$dat["placa"].'", "marca": "'.$dat["marca"].'", "modelo": "'.$dat["modelo"].'", "anno": "'.$dat["anno"].'", "fc": "'.$dat["fc"].'", "clase": "'.$dat["clase"].'", "tipofe": "'.$dat["tipofe"].'", "tracking": ';
        echo '[{"pedido": "'.$dat["pedido"].'", "cedula": "'.$dat["cedula"].'", "nombre": "'.$dat["nombre"].'", "destino": "'.$dat["destino"].'"
            , "correo": "'.$dat["correo"].'", "observaciones": "'.$dat["observaciones"].'", "placa": "'.$dat["placa"].'", "marca": "'.$dat["marca"].'"
            , "modelo": "'.$dat["modelo"].'", "anno": "'.$dat["anno"].'", "fc": "'.$dat["fc"].'", "clase": "'.$dat["clase"].'", "tipofe": "'.$dat["tipofe"].'"
            , "llegatxt" : "'.$dat["llegatxt"].'", "llegadias" : "'.$dat["llegadias"].'",';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        echo $dat["trac"];
        echo '}]';
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>