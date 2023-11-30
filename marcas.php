<?php
//include('conn.php');
$dbcon = connect($db);

$urll=ObtDato($dbcon, "select dato from parametros where nombre='urllogos'");
$urlb=ObtDato($dbcon,"select dato from parametros where nombre='urlbanner'");

/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT codigo, marca, if(urllogo!='',concat('".$urll."',urllogo),'')urllogo, if(urlbanner!='',concat('".$urlb."',urlbanner),'')urlbanner FROM marcas");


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