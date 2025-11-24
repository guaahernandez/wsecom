<?php

try {
    // Validación de entrada
    if (empty($fecha) || empty($pagina) || empty($tam_pag)) {
        throw new Exception('Parámetros requeridos faltantes: fecha, página o tamaño de página', 400);
    }

    $otros = "";

    // Configuración inicial
    Ejecutar($dbcon, "SET SESSION group_concat_max_len = 10000;");

    // Formateo de la fecha
    $fecha = str_replace(['%3A', '%20', '%22'], [':', ' ', ''], $fecha);
    $fecha = date("Y-m-d H:i:s", strtotime($fecha));

    // Inserción en el log
    $s = "INSERT INTO inventariows_log (pagin, canti, fecha, consu) VALUES (:pagina, :tam_pag, :fecha, :consulta)";
    $sql = $dbcon->prepare($s);
    $sql->bindParam(':pagina', $pagina);
    $sql->bindParam(':tam_pag', $tam_pag);
    $sql->bindParam(':fecha', $fecha);
    $sql->bindParam(':consulta', $consulta);
    $sql->execute();

    // Construcción de la consulta base
    $sqltot = "SELECT i.inv_codigo, i.inv_categ, i.inv_subca, i.inv_itnbr,
        IFNULL(CONCAT('Versión: ', v.version), i.inv_descripcion) AS inv_descripcion,
        id.descrip AS etiqueta, i.inv_barra,
        ROUND(i.inv_preciodetalle * (i.inv_iva / 100 + 1), 0) AS inv_preciodetalle,
        CEIL(i.inv_preciomayor * (i.inv_iva / 100 + 1)) AS inv_preciomayor,
        i.inv_descuento, IF(i.inv_categ = '14', 20, i.stock) AS Stock,
        i.inv_iva, i.inv_copro, m.desde,
        CASE 
            WHEN m.HASTA IS NULL THEN YEAR(NOW())
            WHEN m.HASTA = 'UP' THEN YEAR(NOW())
            ELSE m.HASTA
        END AS hasta,
        m.marca, m.model, i.version, a.fc AS fm, i.inv_obsoleto AS obsoleto,
        n.XCAT, n.XSCA, IFNULL(ab.description, '') AS description,
        IF(i.inv_categ = '02', ind_serie, '') AS serie,
        IF(ab.marca = 0, ms.codigo, ab.marca) AS idmarca,
        IFNULL(ab.briefDescription, '') AS as_name,
        ie.etiquetas AS etiq_erp, IFNULL(G50G.IND, 6) AS garantia,
        IFNULL(IF(dl.precio > 0, dl.precio, dl.PrecioEspecial), 0) AS PrecioEspecial,
        IFNULL(le.etiqueta, IFNULL(dl.nombre, 2)) AS tipoPrecioEspecial
    FROM inventario i
    JOIN act_inv a ON a.inv_codigo = i.inv_codigo
    JOIN imagenes_url u ON u.codigo = i.inv_codigo
    LEFT JOIN v_mma m ON m.SUBCA = i.inv_subca
    INNER JOIN copro c ON c.copro = i.inv_copro
    INNER JOIN ncopros n ON n.COPRO = i.inv_copro
    LEFT JOIN inventario_descrip id ON id.compa = i.compa AND id.codigo = i.inv_codigo
    LEFT JOIN atributos_site ab ON ab.sku = i.inv_codigo
    LEFT JOIN versiones v ON v.codigo = i.version
    LEFT JOIN ind_series s ON s.serie = i.inv_subca
    LEFT JOIN marcas ms ON ms.marca = i.marca
    LEFT JOIN inventario_etiq ie ON ie.compa = i.compa AND ie.codigo = i.inv_codigo
    LEFT JOIN act_total t ON t.inv_codigo = i.inv_codigo AND t.fc > '$fecha'
    LEFT JOIN abc ON abc.compa = i.compa AND abc.codigo = i.inv_codigo
    LEFT JOIN G50G ON G50G.GRPCOD = abc.grpcod
    LEFT JOIN v_descxlista dl ON dl.codigo = i.inv_codigo
    LEFT JOIN promos.prmlista_etiqueta le ON le.codigo = i.inv_codigo AND NOW() BETWEEN le.fini AND le.ffin
    WHERE i.compa = 1 AND a.fc > '$fecha'
    AND i.inv_categ IN ('05', '09', '14', '27')
    AND i.eliminado = 0 AND i.ocultotlinea = 0 AND i.inv_preciodetalle > 1";

    if ($codigo != '') {
        $sqltot .= " AND i.inv_codigo = '$codigo'";
    }

    $sqltot .= " GROUP BY i.inv_codigo ORDER BY i.inv_codigo";

    // Paginación
    $ini = ($pagina - 1) * $tam_pag;
    $fin = $tam_pag;

    $productos = ObtDato($dbcon, "SELECT COUNT(*) FROM ($sqltot) AS S;");
    $paginas = ceil($productos / $tam_pag);

    $s = "SELECT *,
        IF(description != '', description, fun_atributos_ul(inv_categ, inv_subca, inv_itnbr)) AS atributos,
        fun_imagenes2(inv_codigo) AS imagenes,
        fun_equival4(inv_codigo) AS equival,
        IF(etiqueta = '', inv_descripcion, etiqueta) AS etiqueta2,
        fun_act_total3(inv_codigo, :fecha) AS relaciones
    FROM ($sqltot) AS S
    ORDER BY inv_codigo
    LIMIT $ini, $fin";

    $sql = $dbcon->prepare($s);
    $sql->bindParam(':fecha', $fecha);

    $sql->execute();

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
    } else {
        throw new Exception('No se encontraron resultados', 404);
    }

} catch (Exception $e) {
    $code = $e->getCode() ?: 500;
    header("HTTP/1.1 $code " . ($code == 500 ? "Internal Server Error" : "Bad Request"));
    echo json_encode(['code' => $code, 'message' => $e->getMessage()]);
}
?>

