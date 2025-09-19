<?php
//$dbcon = connect($db);
$otros = "";

Ejecutar($dbcon, "SET SESSION group_concat_max_len = 10000;");

/*INVENTARIO CON SUBCATEGORIAS */
//include('conn.php');
//if($key<>'tester2024'){
    $s = "insert into inventariows_log(pagin, canti, fecha, consu) values ($pagina, $tam_pag, '$fecha','$consulta')";
    $sql = $dbcon->prepare($s);
    $sql->execute();

    // $s = "update inventario set inv_copro = '05-KITLIMPIEZA' where inv_codigo = '27-MEGU-KIT'";
    // $sql = $dbcon->prepare($s);
    // $sql->execute();
//}

/**07-Nov-2022%207%3A18%3A04%20AM */
$fecha = str_replace('%3A', ':', $fecha);
$fecha = str_replace('%20', ' ', $fecha);
$fecha = str_replace('%22', '', $fecha);
$fecha = date("Y-m-d H:i:s", strtotime($fecha));

$sqlbase="SELECT `i`.`inv_codigo`
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `imagenes_url` `u` ON `u`.`codigo` = `i`.`inv_codigo`
    LEFT JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`";

//$consulta -  0=todo, 1=stock y precio, 2=otros
if($consulta=="0") {
    $sqlbase .= " LEFT";
}
if($consulta=="1") {
    $sqlbase .= " LEFT";
    $otros = " and t.inv_codigo is null";
}
if($consulta=="2") {
    $sqlbase .= " INNER";
}
$sqlbase .= " JOIN act_total t ON t.inv_codigo=i.inv_codigo AND t.fc > '".$fecha."'";
//$sqlbase .= " WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('01','02','03','04','05','08','09') ".$otros." and i.inv_preciodetalle > 0
$sqlbase .= " WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('05','09','14','27') ".$otros."  and i.eliminado=0 and i.ocultotlinea=0 and i.inv_preciodetalle > 0
   GROUP BY `i`.`inv_codigo`
   ORDER BY i.`inv_codigo`";

//echo $sqlbase;

$sqltot="SELECT `i`.`inv_codigo`, `i`.`inv_categ`, `i`.`inv_subca`, `i`.`inv_itnbr`
, IFNULL(CONCAT(CAST('Versi&oacute;n: ' AS CHAR),`ucfirst2`(v.version)),`ucfirst2`(i.inv_descripcion))inv_descripcion
, `id`.`descrip` as 'etiqueta', `i`.`inv_barra`, round(`i`.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)inv_preciodetalle
, CEIL(`i`.`inv_preciomayor`*(i.`inv_iva`/100+1))inv_preciomayor, `i`.`inv_descuento`, 
IF(i.inv_categ='14', 20, `i`.`stock`) as 'Stock', `i`.`inv_iva`, i.inv_copro,`m`.`desde` 
,CASE 
    WHEN m.HASTA IS NULL THEN YEAR(NOW()) 
    WHEN m.HASTA = 'UP' THEN YEAR(NOW()) 
    ELSE m.HASTA END AS hasta
, `m`.`marca`, `m`.`model`, i.version
, `a`.`fc` as 'fm', `i`.`inv_obsoleto` as 'obsoleto'
, n.`XCAT`, n.`XSCA`, IFNULL(ab.description,'')description, if(inv_categ='02', ind_serie,'')serie, if(ab.marca=0,ms.codigo,ab.marca) idmarca
, IFNULL(ab.briefDescription,'')as_name
, ie.etiquetas etiq_erp,ifnull(G50G.`IND`,6) garantia, IFNULL(if(dl.precio>0,dl.precio,dl.PrecioEspecial),0)PrecioEspecial
, ifnull(le.`etiqueta`, IFNULL(dl.nombre,2)) tipoPrecioEspecial
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `imagenes_url` `u` ON `u`.`codigo` = `i`.`inv_codigo`
    LEFT JOIN `v_mma` `m` ON `m`.`SUBCA` = `i`.`inv_subca`
    INNER JOIN `copro` `c` ON `c`.`copro` = `i`.`inv_copro`
    INNER JOIN `ncopros` n ON n.`COPRO`=i.`inv_copro`
    LEFT JOIN inventario_descrip id on id.compa=i.compa and id.codigo=i.inv_codigo
    LEFT JOIN atributos_site ab ON ab.sku=i.inv_codigo
    LEFT JOIN `versiones` v ON v.codigo=i.version
    LEFT JOIN `ind_series` s ON s.serie=i.inv_subca
    LEFT JOIN `marcas` ms ON ms.marca=i.marca
    LEFT JOIN `inventario_etiq` ie ON ie.compa=i.compa AND ie.codigo=i.inv_codigo";
    if($consulta=="0") {
        $sqltot .= " LEFT";
    }
    if($consulta=="1") {
        $sqltot .= " LEFT";
        $otros = " and t.inv_codigo is null";
    }
    if($consulta=="2") {
        $sqltot .= " INNER";
    }
$sqltot .= " JOIN act_total t ON t.inv_codigo=i.inv_codigo AND t.fc > '".$fecha."'
LEFT JOIN `abc` ON abc.`compa`=i.`compa` AND abc.`codigo`=i.`inv_codigo` 
LEFT JOIN G50G ON G50G.`GRPCOD`=abc.`grpcod`
LEFT JOIN `v_descxlista` dl ON dl.codigo=i.inv_codigo /*and dl.ind<100000*/
left join promos.`prmlista_etiqueta` le on le.`codigo`=i.`inv_codigo` and now() between le.`fini` and le.`ffin`
WHERE i.compa=1 and a.`fc` > '".$fecha."' AND `inv_categ` IN ('05','09','14','27') and i.eliminado=0 and i.ocultotlinea=0 and i.inv_preciodetalle > 1";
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
//$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");
$productos = ObtDato($dbcon, "SELECT COUNT(*) FROM (".$sqltot.") as S;");
$paginas = ceil($productos/$tam_pag);

$s = "SELECT *
, IF(description!='',description, `fun_atributos_ul`(`inv_categ`,`inv_subca`,`inv_itnbr`)) AS `atributos`
, fun_imagenes2(`inv_codigo`) AS imagenes 
, fun_equival4(`inv_codigo`)equival
, if(etiqueta='',inv_descripcion, etiqueta) etiqueta2
, fun_act_total3(inv_codigo,'".$fecha."') relaciones
FROM (".$sqltot.") as S order by inv_codigo limit ".$ini.", ".$fin.";";

$sql = $dbcon->prepare($s);

//echo $s;

   //try{
        $sql->execute();
    // } catch(Exception $e) {
    //     header('HTTP/1.1 500 Internal Server Error');
    //     echo json_encode(array('500'=>'Internal Server Error', 'Caught exception: ',  $e->getMessage(), "\n"=>'500'));
    //     unset($sql); unset($dbcon);
    //     exit();
    // }
	
	if ($sql->rowCount() > 0){
        $coma = "";
		header('HTTP/1.1 200 OK');
        echo '[{"skus": '.$productos.', "can_pag": '.$paginas.', "pagina": '.$pagina.', "productos": [';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($regis as $reg){
            echo $coma;
            echo "{";
            echo '"inv_codigo" : "'.$reg["inv_codigo"].'",';
            echo '"inv_categ" : "'.$reg["inv_categ"].'",';
            echo '"inv_subca" : "'.$reg["inv_subca"].'",';
            echo '"inv_itnbr" : "'.$reg["inv_itnbr"].'",';
            echo '"inv_copro" : "'.$reg["inv_copro"].'",';
            echo '"inv_descripcion" : "';
            
            // if($reg["inv_categ"]=='05') {
            echo 'Nota: favor verificar que el producto se ajuste a su veh&iacute;culo.'; 
            // }else{
            //     echo clstr($reg["inv_descripcion"]);
            // }
            echo '",';   
            //echo '"etiqueta" : "'.$reg["etiqueta"].'",';
            echo '"etiqueta" : "';
            if($reg["as_name"]!='') { echo clstr($reg["as_name"]);}
            else{ echo clstr(trim($reg["etiqueta2"])); };
            echo '",'; 
            echo '"etiq_erp" : "'.clstr($reg["etiq_erp"]).'",';
            echo '"XCAT" : "'.$reg["XCAT"].'",';
            echo '"XSCA" : "'.$reg["XSCA"].'",';
            echo '"inv_barra" : "'.$reg["inv_barra"].'",';
            echo '"inv_preciodetalle" : "'.$reg["inv_preciodetalle"].'",';
            echo '"inv_preciomayor" : "'.$reg["inv_preciomayor"].'",';
            echo '"precioespecial" : "'.$reg["PrecioEspecial"].'",';
            echo '"tipoprecioespecial" : "';
            echo ($reg["PrecioEspecial"]<$reg["inv_preciodetalle"]) ? $reg["tipoPrecioEspecial"] : 0;
            echo '",';
            echo '"inv_descuento" : "'.$reg["inv_descuento"].'",';
            if($reg["Stock"]<2) $reg["Stock"]=0;///poner 0 si stock menor a 2, solicitado por Marcial, enero 2025
            echo '"Stock" : "'.$reg["Stock"].'",';
            echo '"inv_iva" : "'.$reg["inv_iva"].'",';
            echo '"desde" : "'.$reg["desde"].'",';
            echo '"hasta" : "'.$reg["hasta"].'",';
            echo '"marca" : "'.$reg["marca"].'",';
            echo '"model" : "'.$reg["model"].'",';
            echo '"version" : "'.$reg["version"].'",';
            echo '"serie" : "'.$reg["serie"].'",';
            echo '"garantia" : "'.$reg["garantia"].'",';    
            //echo '"equivalencias" : "'.$reg["equivalencias"].'",';
            //echo '"categf" : "'.$reg["categf"].'",';
            //echo '"subcaf" : "'.$reg["subcaf"].'",';
            //echo '"itnbrf" : "'.$reg["itnbrf"].'",';

            echo '"fm" : "'.$reg["fm"].'",';
            echo '"obsoleto" : "'.$reg["obsoleto"].'",';
            echo '"idmarca" : '.$reg["idmarca"].',';
            echo '"universal" : "';
            if($reg["inv_categ"]=='05' or $reg["inv_categ"]=='09') echo 'S';  else echo 'N';
            echo '",';    
            //echo '"forzar_act" : "'.$reg["acttotal"].'",';
            // echo '"relaciones" : "'.$reg["relaciones"].'",';
            echo $reg["relaciones"].',';

            echo '"equivalencias" : "'.$reg["equival"].'",';

            $atrib = corregirErroresJSON(clstr($reg["atributos"],false));
            $atrib = str_ireplace('"','',$atrib);
            $atrib = str_ireplace("'","",$atrib);
            $atrib = str_ireplace("\\","",$atrib);
            echo '"atributos" : "'.$atrib.'",';
            
            echo $reg["imagenes"];
            echo "}";
            $coma = ",";
            // if($reg["relaciones"]!='' && $key != 'tester2024'){
            //     $tmp = "insert into act_total_log(codigo, fecha, pagina, relacion)values('".$reg["inv_codigo"]."','".$fecha."', $pagina, '".$reg["relaciones"]."')";
            //     $sqllog = $dbcon->prepare($tmp);
            //     $sqllog->execute();
            // }
        }
        echo ']}]';
		unset($sql); 
        goto continuar;
	}

    header('HTTP/1.1 404 No Found');
    echo json_encode(array('No Content'=>'204'));
    //echo '[{"skus": 0, "can_pag": 0, "pagina": 0, "productos": []}]';
    continuar:
?>

