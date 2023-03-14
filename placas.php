<?php

/*placas */
include('conn.php');

$sqlbase="SELECT * FROM flota_3 WHERE fc > '".$fecha."'";
    
$dbcon = connect($db);
/* sacamos los registros de la bd */
$ini = (($pagina-1)*$tam_pag)+1;
$fin = $tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");
$sql = $dbcon->prepare("SELECT * FROM (".$sqlbase.") as S order by placa limit ".$ini.",  ".$fin.";");


   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
	if ($sql->rowCount() > 0){
        $coma = "";
		header('HTTP/1.1 200 OK');
        echo '[{"can_pag": '.$paginas.', "pagina": '.$pagina.', "placas": [';
		//clase descr placa marca ano estilo ejes traccion motor combustibl ncil cilindrada estilo2 familia  fc
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($regis as $reg){
            echo $coma;
            echo "{";
            echo '"clase" : "'.$reg["clase"].'",';
            echo '"descr" : "'.$reg["descr"].'",';
            echo '"placa" : "'.$reg["placa"].'",';
            echo '"marca" : "'.$reg["marca"].'",';
            echo '"ano" : "'.$reg["ano"].'",';
            echo '"estilo" : "'.$reg["estilo"].'",';
            echo '"ejes" : "'.$reg["ejes"].'",';
            echo '"traccion" : "'.$reg["traccion"].'",';
            echo '"motor" : "'.$reg["motor"].'",';
            echo '"combustibl" : "'.$reg["combustibl"].'",';
            echo '"ncil" : "'.$reg["ncil"].'",';
            echo '"cilindrada" : "'.$reg["cilindrada"].'",';
            echo '"estilo2" : "'.$reg["estilo2"].'",';
            echo '"familia" : "'.$reg["familia"].'",';
            echo '"fc" : "'.$reg["fc"].'",';
            echo "}";
            $coma = ",";
        }
        echo ']}]';
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>