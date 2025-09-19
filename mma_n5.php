<?php
//include('conn.php');
$dbcon = connect($db);

$year = $fecha;
$count = 0;

$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

//if($key<>'tester2024'){
    $s = "insert into consumows_log(metodo, pagin, canti, fecha) values ('mma_n5',$saltar, $tam_pag, '$fecha')";
    $sql = $dbcon->prepare($s);
    $sql->execute();
//}

$st = "create temporary table tmma SELECT t.`marca`, t.`MODEL` modelo, t.`YEAR` anno, t.`motor` motor, t.`descrip` descripcion, t.`familia` 
FROM `mma_v2` t
INNER JOIN `marcas_activas` a ON a.`marca`=t.`MARCA`
WHERE t.fecham>='$fecha' ORDER BY t.marca, t.MODEL, t.YEAR, t.motor limit $saltar, $tampag;";
echo $st;
Ejecutar($dbcon, $st);

$s = "SELECT * FROM `tmma` ORDER BY marca, modelo, anno, motor;";
//echo $s;
$sql = $dbcon->prepare($s);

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
        echo "{";    
        //echo '"sql" : "'.$st.'",';
        echo '"datos" : [';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $marcas = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($marcas as $marca){
            $cmodel = "";
            echo $coma;
            echo "{";                
            echo '"MARCA" : "'.strtoupper($marca["marca"]).'",';
            echo '"MODELO" : "'.strtoupper($marca["modelo"]).'",';
            echo '"ANNO" : "'.strtoupper($marca["anno"]).'",';
            echo '"MOTOR" : "'.strtoupper($marca["motor"]).'",';
            echo '"DESCRIPCION" : "'.strtoupper($marca["descripcion"]).'",';
            echo '"FAMILIA" : "'.strtoupper($marca["familia"]).'"';
            
            $count++;
                            
            echo "}";            
            $coma = ",";             
            
        }
        echo '],';
        
        if($count==$tampag) {
            echo '"saltar" : "'. ($saltar+$tampag) .'"}';
        }else{
            echo '"saltar" : "0" }';
        }

        //echo "<br>Count: ".$count;
        //echo "<br>TamPag:".$tampag;
    }else{

        header('HTTP/1.1 404 No Found');
        echo json_encode(array('No Content'=>'204'));
    }

?>