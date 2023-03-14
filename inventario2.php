<?php
include('conn.php');
//include('tools.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
$ini = (($pagina-1)*$tam_pag)+1;
$fin = $pagina*$tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM v_inventario WHERE fm > '".$fecha."';");
$sql = $dbcon->prepare("SELECT i.* FROM v_inventario i WHERE fm > '".$fecha."' order by i.inv_codigo limit ".$ini.",  ".$fin.";");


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
        echo '[{"can_pag": '.$paginas.', "pagina": '.$pagina.', "productos": ';
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        echo '}]';
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>