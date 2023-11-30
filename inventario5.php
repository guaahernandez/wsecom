<?php
$dbcon = connect($db);
/*INVENTARIO CON SUBCATEGORIAS */
//include('conn.php');
$s = "insert into inventariows_log(pagin, canti, fecha) values ($pagina, $tam_pag, '$fecha')";
$sql = $dbcon->prepare($s);
$sql->execute();

/**07-Nov-2022%207%3A18%3A04%20AM */
$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

$sqlbase="SELECT `i`.`inv_codigo`
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
    /*LEFT JOIN `mma_def` `m` ON `m`.`SUBCA` = `i`.`inv_subca`
    LEFT JOIN `copro` `c` ON `c`.`copro` = `i`.`inv_copro`
    LEFT JOIN `subcategorias_2` s ON s.`copro`=i.`inv_copro` AND NOT s.`categ` IN('E4','02')*/
    LEFT JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
    /*LEFT JOIN `equivalencias` `e` ON `e`.`categf` = `i`.`inv_categ` AND `e`.`subcaf` = `i`.`inv_subca` AND `e`.`itnbrf` = `i`.`inv_itnbr`*/
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND NOT `inv_categ` IN ('E4') AND n.`NCAT`!='02' /*and i.inv_codigo like '01-hd65%'*/
   GROUP BY `i`.`inv_codigo`
   ORDER BY i.`inv_codigo`";

$sqltot="SELECT `i`.`inv_codigo`, `i`.`inv_categ`, `i`.`inv_subca`, `i`.`inv_itnbr`, `ucfirst2`(`i`.`inv_descripcion`)inv_descripcion, `id`.`descrip` as 'etiqueta', '' `codsub`, `i`.`inv_barra`, round(`i`.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)inv_preciodetalle, CEIL(`i`.`inv_preciomayor`*(i.`inv_iva`/100+1))inv_preciomayor, `i`.`inv_descuento`, (`i`.`stock`) as 'Stock', `i`.`inv_iva`, `m`.`desde`, `m`.`hasta`, `m`.`marca`, `m`.`model`, CONCAT_WS('-',`e`.`categf`,`e`.`subcaf`,`e`.`itnbrf`) AS `equivalencias`, `e`.`categ` categf, `e`.`subca` subcaf, `e`.`itnbr` itnbrf, `a`.`fc` as 'fm', `i`.`inv_obsoleto` as 'obsoleto', f.descr as 'copro_f'
/*, `fun_atributos_ul`(`i`.`inv_categ`,`i`.`inv_subca`,`i`.`inv_itnbr`)  AS `atributos`
, fun_imagenes2(`i`.`inv_codigo`) AS imagenes
, IFNULL(`fun_atributos4`(c.`descr`
    ,(SELECT IFNULL(GROUP_CONCAT(valor),'') FROM atributos a WHERE a.categ=i.`inv_categ` AND a.subca=i.`inv_subca` AND a.itnbr=i.`inv_itnbr` AND codig = 'POSICION')
    ,(SELECT IFNULL(GROUP_CONCAT(valor),'') FROM atributos a WHERE a.categ=i.`inv_categ` AND a.subca=i.`inv_subca` AND a.itnbr=i.`inv_itnbr` AND codig = 'UBICACION')
    ,(SELECT IFNULL(GROUP_CONCAT(valor),'') FROM atributos a WHERE a.categ=i.`inv_categ` AND a.subca=i.`inv_subca` AND a.itnbr=i.`inv_itnbr` AND codig = 'LADO')
    ),f.descr) etiqueta2*/
    , n.`XCAT`, n.`XSCA`
    /*,CEIL((`i`.`inv_preciodetalle`*((100-`promos`.CalcDescuento('', IF(i.`inv_descuento`=5,4,i.`inv_descuento`), promos.`FunSTKMES`(1, i.`inv_codigo`, i.`stock`),((i.`inv_preciodetalle`-i.`costo`)/i.`costo`+100),'','',i.`inv_codigo`, i.`generic`))/100))*(i.`inv_iva`/100+1))inv_preciooferta*/
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `mma_def` `m` ON `m`.`SUBCA` = `i`.`inv_subca`
    LEFT JOIN `copro` `c` ON `c`.`copro` = `i`.`inv_copro`
    LEFT JOIN `copro_faltantes` `f` ON `f`.`copro` = `i`.`inv_copro`
    /*LEFT JOIN `subcategorias_2` s ON s.`copro`=i.`inv_copro` AND NOT s.`categ` IN('E4','02')*/
    LEFT JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
    LEFT JOIN `equivalencias` `e` ON `e`.`categf` = `i`.`inv_categ` AND `e`.`subcaf` = `i`.`inv_subca` AND `e`.`itnbrf` = `i`.`inv_itnbr`
    LEFT JOIN inventario_descrip id on id.compa=i.compa and id.codigo=i.inv_codigo	
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND NOT `inv_categ` IN ('E4') AND n.`NCAT`!='02' 
 /*and i.inv_codigo like '%03-HN501-524R%'/**/
/*AND i.`generic`='500'*/
   GROUP BY `i`.`inv_codigo`
   /*HAVING NOT etiqueta2 IS NULL*/
   ORDER BY i.`inv_codigo`";

echo $sqltot; 
/*
$fh = fopen("sqltot.txt", 'w') or die("Se produjo un error al crear el archivo");
fwrite($fh, $sqltot) or die("No se pudo escribir en el archivo");  
fclose($fh);  
*/

/* sacamos las facturas de la bd */
$ini = (($pagina-1)*$tam_pag);
$fin = $tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");
$sql = $dbcon->prepare("SELECT *
, `fun_atributos_ul`(`inv_categ`,`inv_subca`,`inv_itnbr`)  AS `atributos`
, fun_imagenes2(`inv_codigo`) AS imagenes 
, if(etiqueta='',inv_descripcion, etiqueta) etiqueta2
FROM (".$sqltot.") as S order by inv_codigo limit ".$ini.", ".$fin.";");

//echo "SELECT * FROM (".$sqltot.") as S order by inv_codigo limit ".$ini.",".$fin.";";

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
            echo '"inv_categ" : "'.$reg["inv_categ"].'",';
            echo '"inv_subca" : "'.$reg["inv_subca"].'",';
            echo '"inv_itnbr" : "'.$reg["inv_itnbr"].'",';
            echo '"inv_descripcion" : "'.$reg["inv_descripcion"].'",';
            //echo '"etiqueta" : "'.$reg["etiqueta"].'",';
            echo '"etiqueta" : "'.trim($reg["etiqueta2"]).'",';
            //echo '"codsub" : "'.$reg["codsub"].'",';
            echo '"XCAT" : "'.$reg["XCAT"].'",';
            echo '"XSCA" : "'.$reg["XSCA"].'",';
            echo '"inv_barra" : "'.$reg["inv_barra"].'",';
            echo '"inv_preciodetalle" : "'.$reg["inv_preciodetalle"].'",';
            echo '"inv_preciomayor" : "'.$reg["inv_preciomayor"].'",';
            //echo '"inv_preciooferta" : "'.$reg["inv_preciooferta"].'",';
            echo '"inv_descuento" : "'.$reg["inv_descuento"].'",';
            echo '"Stock" : "'.$reg["Stock"].'",';
            echo '"inv_iva" : "'.$reg["inv_iva"].'",';
            echo '"desde" : "'.$reg["desde"].'",';
            echo '"hasta" : "'.$reg["hasta"].'",';
            echo '"marca" : "'.$reg["marca"].'",';
            echo '"model" : "'.$reg["model"].'",';
            echo '"equivalencias" : "'.$reg["equivalencias"].'",';
            echo '"categf" : "'.$reg["categf"].'",';
            echo '"subcaf" : "'.$reg["subcaf"].'",';
            echo '"itnbrf" : "'.$reg["itnbrf"].'",';
            echo '"fm" : "'.$reg["fm"].'",';
            echo '"obsoleto" : "'.$reg["obsoleto"].'",';
            
            $atrib = $reg["atributos"];
            $atrib = str_ireplace('"','',$atrib);
            $atrib = str_ireplace("'","",$atrib);
            $atrib = str_ireplace("\\","",$atrib);
            echo '"atributos" : "'.$atrib.'",';
            
            //echo '"imagenes" : '.$reg["imagenes"];
            echo $reg["imagenes"];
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

