<?php
//include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT a.`codigo`, d.`descrip`, ROUND(i.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)precio, i.`stock` 
,IFNULL((SELECT direccion FROM imagenes_url WHERE codigo=i.`inv_codigo` AND posicion=1),'')Img
FROM `aplicaciones_a` a 
INNER JOIN `inventario` i ON i.`compa`=1 AND i.`inv_codigo`=a.`codigo`
LEFT JOIN `inventario_descrip` d ON d.`compa`=i.`compa` AND d.`codigo`=i.`inv_codigo`
WHERE a.`aplic`='$familia' AND d.`descrip` LIKE '%".str_replace(' ','%', $descrip)."%';");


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