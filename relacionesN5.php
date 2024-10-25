<?php
    $dbcon = connect($db);

    Ejecutar($dbcon, "SET SESSION group_concat_max_len = 10000;");


    /**07-Nov-2022%207%3A18%3A04%20AM */
    $fecha = str_replace('%3A', ':', $fecha);
    $fecha = str_replace('%20', ' ', $fecha);
    $fecha = str_replace('%22', '', $fecha);
    $fecha = date("Y-m-d H:i:s", strtotime($fecha));

    $s = "SELECT i.inv_codigo, fun_act_total3(i.inv_codigo,'$fecha') relaciones, t.`inv_codigo` cod
    FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `act_total` t ON t.`inv_codigo` = `i`.`inv_codigo` AND t.`fc`>'$fecha'
    WHERE i.compa=1 AND a.`fc` > '$fecha' AND `inv_categ` IN ('01','02','03','04','05','08','09') AND i.eliminado=0 AND i.inv_preciodetalle > 0
    AND NOT i.inv_codigo IN ('05-NAPA-10W3L','05-NAPA-5W30L')"; 
    if($codigo != '') $s .= " and i.inv_codigo = '$codigo'";
    $s .= " GROUP BY `i`.`inv_codigo` HAVING NOT cod IS NULL ORDER BY i.`inv_codigo`";

    $sql = $dbcon->prepare($s);

    //echo $s;

   
      $sql->execute();
   
	
	if ($sql->rowCount() > 0){
        $coma = "";

		header('HTTP/1.1 200 OK');
     
	
         $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
         foreach ($regis as $reg){
             echo $coma;
             echo "{";
             echo '"inv_codigo" : "'.$reg["inv_codigo"].'",';
    
             echo $reg["relaciones"];

    
             echo "}";
             $coma = ",";
    
         }
	 	unset($sql); unset($dbcon);
	 	exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>

