<?php
$dbcon = connect($db);

Ejecutar($dbcon, "SET SESSION group_concat_max_len = 10000;");

/*INVENTARIO CON SUBCATEGORIAS */
//include('conn.php');
if($key<>'test2021'){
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
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    left JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('01','02','03','04','05','08','09')
 /*and i.inv_codigo like '01-hd65%'*/
   GROUP BY `i`.`inv_codigo`
   ORDER BY i.`inv_codigo`";

//echo $sqlbase;

$sqltot="SELECT `i`.`inv_codigo`, `i`.`inv_categ`, `i`.`inv_subca`, `i`.`inv_itnbr`, IFNULL(CONCAT(CAST('Versi&oacute;n: ' AS CHAR),`ucfirst2`(v.version)),`ucfirst2`(i.inv_descripcion))inv_descripcion, `id`.`descrip` as 'etiqueta', '' `codsub`, `i`.`inv_barra`, round(`i`.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)inv_preciodetalle, CEIL(`i`.`inv_preciomayor`*(i.`inv_iva`/100+1))inv_preciomayor, `i`.`inv_descuento`, (`i`.`stock`) as 'Stock', `i`.`inv_iva`, `m`.`desde` 
,CASE 
    WHEN m.HASTA IS NULL THEN YEAR(NOW()) 
    WHEN m.HASTA = 'UP' THEN YEAR(NOW()) 
    ELSE m.HASTA END AS hasta
, `m`.`marca`, `m`.`model`, i.version
, `a`.`fc` as 'fm', `i`.`inv_obsoleto` as 'obsoleto'
, n.`XCAT`, n.`XSCA`, IFNULL(ab.description,'')description, if(inv_categ='02', ind_serie,'')serie, ifnull(ms.codigo,0) idmarca
, IF(ISNULL(t.inv_codigo),'N','S')acttotal, IFNULL(ab.briefDescription,'')as_name
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `act_img` `u` ON `u`.`inv_codigo` = `i`.`inv_codigo`
    LEFT JOIN `v_mma` `m` ON `m`.`SUBCA` = `i`.`inv_subca`
    INNER JOIN `copro` `c` ON `c`.`copro` = `i`.`inv_copro`
    INNER JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
    LEFT JOIN inventario_descrip id on id.compa=i.compa and id.codigo=i.inv_codigo
    LEFT JOIN atributos_site ab ON ab.sku=i.inv_codigo
    LEFT JOIN `versiones` v ON v.codigo=i.version
    LEFT JOIN `ind_series` s ON s.serie=i.inv_subca
    LEFT JOIN `marcas` ms ON ms.marca=i.marca
    LEFT JOIN act_total t ON t.inv_codigo=i.inv_codigo AND t.fc > '".$fecha."'
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('01','02','03','04','05','08','09') and i.eliminado=0
AND not i.inv_codigo in ('05-NAPA-10W3L','05-NAPA-5W30L')
/*AND `inv_categ` IN ('05-NAPA-10W3L','05-NAPA-5W30L')/**/
/*AND n.`NCAT`='02'/**/";
if($codigo != '') $sqltot .= " and i.inv_codigo = '$codigo'";
$sqltot .= " GROUP BY `i`.`inv_codigo` ORDER BY i.`inv_codigo`";

//echo $sqltot; 
/*
$fh = fopen("sqltot.txt", 'w') or die("Se produjo un error al crear el archivo");
fwrite($fh, $sqltot) or die("No se pudo escribir en el archivo");  
fclose($fh);  
*/

/* sacamos las facturas de la bd */
$ini = (($pagina-1)*$tam_pag);
$fin = $tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");

$s = "SELECT *
, IF(description!='',description, `fun_atributos_ul`(`inv_categ`,`inv_subca`,`inv_itnbr`)) AS `atributos`
, fun_imagenes2(`inv_codigo`) AS imagenes 
/*, fun_series(`inv_subca`)serie*/
, fun_equival4(`inv_codigo`)equival
, if(etiqueta='',inv_descripcion, etiqueta) etiqueta2
FROM (".$sqltot.") as S order by inv_codigo limit ".$ini.", ".$fin.";";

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
            echo '"inv_categ" : "'.$reg["inv_categ"].'",';
            echo '"inv_subca" : "'.$reg["inv_subca"].'",';
            echo '"inv_itnbr" : "'.$reg["inv_itnbr"].'",';
            echo '"inv_descripcion" : "';
            
            // if($reg["inv_categ"]=='05') {
            echo 'Nota: favor verificar que el producto se ajuste a su veh&iacute;culo.'; 
            // }else{
            //     echo clstr($reg["inv_descripcion"]);
            // }
            echo '",';   
            //echo '"etiqueta" : "'.$reg["etiqueta"].'",';
            echo '"etiqueta" : "';
            if($reg["as_name"]!='') { echo $reg["as_name"];}
            else{ echo clstr(trim($reg["etiqueta2"])); };
            echo '",'; 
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
            echo '"version" : "'.$reg["version"].'",';
            echo '"serie" : "'.$reg["serie"].'",';    
            //echo '"equivalencias" : "'.$reg["equivalencias"].'",';
            //echo '"categf" : "'.$reg["categf"].'",';
            //echo '"subcaf" : "'.$reg["subcaf"].'",';
            //echo '"itnbrf" : "'.$reg["itnbrf"].'",';

            echo '"fm" : "'.$reg["fm"].'",';
            echo '"obsoleto" : "'.$reg["obsoleto"].'",';
            echo '"idmarca" : '.$reg["idmarca"].',';
            echo '"universal" : "';
            if($reg["inv_categ"]=='05') echo 'S';  else echo 'N';
            echo '",';    
            echo '"forzar_act" : "'.$reg["acttotal"].'",';
            //echo '"mma_motor" : '.$reg["serie"].',';

            echo '"equivalencias" : "'.$reg["equival"].'",';

            $atrib = clstr($reg["atributos"]);
            $atrib = str_ireplace('"','',$atrib);
            $atrib = str_ireplace("'","",$atrib);
            $atrib = str_ireplace("\\","",$atrib);
            echo '"atributos" : "'.$atrib.'",';
            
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

