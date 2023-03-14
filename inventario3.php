<?php
include('conn.php');

$sqlbase="SELECT	`i`.`inv_codigo`, `i`.`inv_categ`, `i`.`inv_subca`, `i`.`inv_itnbr`, `i`.`inv_descripcion`, `c`.`descr` as 'etiqueta', `i`.`inv_barra`, `i`.`inv_preciodetalle`, `i`.`inv_preciomayor`, `i`.`inv_descuento`, SUM(`i`.`stock`) as 'Stock', `i`.`inv_iva`, `m`.`desde`, `m`.`hasta`, `m`.`marca`, `m`.`model`, CONCAT_WS('-',`e`.`categf`,`e`.`subcaf`,`e`.`itnbrf`) AS `equivalencias`, `e`.`categ` categf, `e`.`subca` subcaf, `e`.`itnbr` itnbrf, `a`.`fc` as 'fm', `i`.`inv_obsoleto` as 'obsoleto',   `fun_atributos`(`i`.`inv_categ`,`i`.`inv_subca`,`i`.`inv_itnbr`)  AS `atributos`
FROM `inventario` `i`
    JOIN `act_inv` `a` ON `a`.`inv_codigo` = `i`.`inv_codigo`
    JOIN `imagenes_url` `u` ON `u`.`codigo` = `i`.`inv_codigo`
    LEFT JOIN `marcamodeloano` `m` ON `m`.`SUBCA` = `i`.`inv_subca`
    LEFT JOIN `copro` `c` ON `c`.`copro` = `i`.`inv_copro`
    LEFT JOIN `equivalencias` `e` ON `e`.`categf` = `i`.`inv_categ` AND `e`.`subcaf` = `i`.`inv_subca` AND `e`.`itnbrf` = `i`.`inv_itnbr`
WHERE a.`fc` > '".$fecha."'   
   GROUP BY `i`.`inv_codigo`
   ORDER BY i.`inv_codigo`";

$dbcon = connect($db);
/* sacamos las facturas de la bd */
$ini = (($pagina-1)*$tam_pag)+1;
$fin = $tam_pag;
$paginas = ObtDato($dbcon, "SELECT CEIL(COUNT(*)/".$tam_pag.") FROM (".$sqlbase.") as S;");
$sql = $dbcon->prepare("SELECT * FROM (".$sqlbase.") as S order by inv_codigo limit ".$ini.",  ".$fin.";");


   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
        echo '[{"can_pag": '.$paginas.', "pagina": '.$pagina.', "productos": ';
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        echo '}]';
		unset($sql); unset($dbcon);
		exit();
	}

header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>