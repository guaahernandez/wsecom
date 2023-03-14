<?php
//include('conn.php');
$dbcon = connect($db);
/* sacamos las facturas de la bd */
/*
$sql = $dbcon->prepare("SELECT SUBCA, DESDE, 
CASE 
WHEN HASTA='UP' THEN YEAR(NOW()) 
WHEN HASTA='-' THEN YEAR(NOW())
WHEN HASTA='-UP' THEN YEAR(NOW())
ELSE HASTA END AS 'HASTA',
MARCA, MODEL 
FROM `marcamodeloano` WHERE NOT subca IN ('','13B.') AND DESDE != 0 AND NOT model IN ('.','','-','2012','2019')");
/* */

$s = "SELECT SUBCA, DESDE, 
CASE 
WHEN HASTA IS NULL THEN YEAR(NOW()) 
ELSE HASTA END AS 'HASTA',
MARCA, MODEL, SUM(i.stock)sumstk 
FROM mma_def m 
LEFT JOIN inventario i ON i.inv_subca=m.subca
WHERE m.`tipo`='c' AND estatus='OK'
GROUP BY marca, model, desde, hasta
HAVING sumstk > 0
ORDER BY marca, model;";

$sql = $dbcon->prepare($s);

echo $s;

   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	/*
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
		unset($sql); unset($dbcon);
		exit();
	}
    */
    if ($sql->rowCount() > 0){
        $coma = "";
        $desde = 0;
		header('HTTP/1.1 200 OK');
        echo '[';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($regis as $reg){
            $desde = $reg["DESDE"];
            while($desde<=$reg["HASTA"]){
                echo $coma;
                echo "{";
                echo '"SUBCA" : "'.$reg["SUBCA"].'",';
                //echo '"DESDE" : "'.$reg["DESDE"].'",';
                echo '"ANO" : "'.$desde.'",';
                echo '"MARCA" : "'.strtoupper($reg["MARCA"]).'",';
                echo '"MODEL" : "'.strtoupper($reg["MODEL"]).'"';
                echo "}";            
                $coma = ",";
                $desde++;
            }
        }
        echo ']';
    }else{

        header('HTTP/1.1 404 No Found');
        echo json_encode(array('No Content'=>'204'));
    }

?>