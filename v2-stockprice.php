<?php
$dbcon = connect($db);

Ejecutar($dbcon, "SET SESSION group_concat_max_len = 10000;");

/*INVENTARIO CON SUBCATEGORIAS */
//include('conn.php');
if($key<>'tester2024'){
    $s = "insert into inventariows_log(pagin, canti, fecha) values ($pagina, $tam_pag, '$fecha')";
    $sql = $dbcon->prepare($s);
    $sql->execute();
}

/**07-Nov-2022%207%3A18%3A04%20AM */
$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

$sqlbase="SELECT `i`.`inv_codigo`
FROM `inventario` `i`
    JOIN `act_stockprecio` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('01','02','03','04','05','08','09') 
/*AND n.`NCAT`!='02'*/ 
/*and i.inv_codigo like '01-hd65%'*/
   GROUP BY `i`.`inv_codigo`
   ORDER BY i.`inv_codigo`";

//echo $sqlbase;

$sqltot="SELECT `i`.`inv_codigo`, round(`i`.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)inv_preciodetalle, CEIL(`i`.`inv_preciomayor`*(i.`inv_iva`/100+1))inv_preciomayor, `i`.`inv_descuento`, (`i`.`stock`) as 'Stock'
FROM `inventario` `i`
    JOIN `act_stockprecio` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('01','02','03','04','05','08','09') 
/*AND `inv_categ` IN ('02')/**/
/*AND n.`NCAT`!='02'/**/
/*and i.inv_codigo = '03-IS75-409'/**/
/*AND i.`generic`='500'/**/
   GROUP BY `i`.`inv_codigo`
   /*HAVING NOT etiqueta2 IS NULL*/
   ORDER BY i.`inv_codigo`";

//echo $sqltot; 

/*  */
$ini = (($pagina-1)*$tam_pag);
$fin = $tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");

$s = "SELECT * FROM (".$sqltot.") as S order by inv_codigo limit ".$ini.", ".$fin.";";

$sql = $dbcon->prepare($s);

//echo $s;

   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('500'=>'Internal Server Error', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
	if ($sql->rowCount() > 0){
        $coma = "";
		header('HTTP/1.1 200 OK');
        echo '[{"can_pag": '.$paginas.', "pagina": '.$pagina.', "productos": [';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($regis as $reg){
            echo $coma;
            echo "{";
            echo '"inv_codigo" : "'.$reg["inv_codigo"].'",';
            echo '"inv_preciodetalle" : "'.$reg["inv_preciodetalle"].'",';
            echo '"inv_preciomayor" : "'.$reg["inv_preciomayor"].'",';
            echo '"inv_descuento" : "'.$reg["inv_descuento"].'",';
            echo '"Stock" : "'.$reg["Stock"].'",';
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

