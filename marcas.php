<?php
//include('conn.php');
//$dbcon = connect($db);

$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

//if($key<>'tester2024'){
    $s = "insert into consumows_log(metodo, pagin, canti, fecha) values ('marcas',0, 0, '$fecha')";
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
//}

$urll=ObtDato($dbcon, "select dato from parametros where nombre='urllogos'");
$urlb=ObtDato($dbcon,"select dato from parametros where nombre='urlbanner'");

/* sacamos las facturas de la bd */
$sql = $dbcon->prepare("SELECT concat('',codigo) codigo, marca, if(urllogo!='',concat('".$urll."',urllogo),'')urllogo, if(urlbanner!='',concat('".$urlb."',urlbanner),'')urlbanner FROM marcas");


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
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC),JSON_UNESCAPED_SLASHES );
        // echo "[";    
        //     //echo '"sql" : "'.$st.'",';
        //     echo '"datos" : [';
        //     //echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        //     $marcas = $sql->fetchALL(PDO::FETCH_ASSOC);
        //     foreach ($marcas as $marca){
        //             $cmodel = "";
        //             echo $coma;
        //             echo "{";                
        //             echo '"IND_MARCA" : '.$marca["ind_marca"].',';
		unset($sql); 
        goto continuar;
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));
continuar:
?>