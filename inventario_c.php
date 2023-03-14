<?php
include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */

$sqli = "select INV_CODIGO as CODIGO, INV_DESCRIPCION AS DESCRIPCION, INV_PRECIODETALLE AS PRECIODETALLE,
        INV_PRECIOMAYOR AS PRECIOMAYOR, sum(INV_Stock) STOCK, concat('http://ws.laguacamaya.cr:13569/imagenes/',u.`direccion`) direccion
        from inventario i
        left join imagenes_url u on u.codigo=i.inv_codigo AND u.`posicion`=1
        where inv_subca = '".$subca."' and INV_Stock>0";
    if($categ != '') $sqli .= " and inv_categ = '".$categ."'";
        $sqli .= " group by INV_CODIGO
        ORDER BY i.`inv_descripcion`";
    
    $sql = $dbcon->prepare($sqli);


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