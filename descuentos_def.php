<?php
/*
1 - Busca si el producto que recibe estan en algun combo, si esta recorre la consulta 
creando la lista.
*/
header('Content-type: application/text');
$dbcon = connect($db);

/**inicio de variables */
$aplicagen = "";
$sep = "";
$sepg = "";
$sepl = "";
$nucom = "";
$aplica = ""; 
$contr = 0;
$conta = 0;
$codigo = explode('|', $codigos);//para recorrer los codigos
//echo "codigos=".$codigos;
foreach ($codigo as $cod) {//recorre los codigos
    $contr = 0; //reinicia ambos contadores
    $conta=0; 
    $aplica="";
    $sep="";
    /*busca la definicion de combo para los codigos recibidos */
    //echo "<br>Cod=".$cod;
    //$c = explode(":", $cod);//separa el codigo de la cantidad
    //echo "<br>Busca=".$c[0];//codigo a buscar
    //select para buscar la defincion del combo al que pertenece el codigo
    $s = "SELECT d.nucom, e.`descr`,d.`codig`, i.`inv_descripcion`,d.`canti`, ROUND(i.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)precio 
    FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom`
    LEFT JOIN `tienda`.`inventario` i ON i.`inv_codigo`=d.`codig`
    WHERE e.`compa`=1 AND e.`nucom`=(
    SELECT e.`nucom` FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom` AND d.`codig`='$cod'
    WHERE e.`compa`=1 and e.`feini` = '1900-01-01' 
    LIMIT 1) order by d.nucom;";
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
    $rows = $sql->fetchAll();

    foreach ($rows as $row) {//recorre los registros de la definicion
        $aplica .= $sep.$row["nucom"].":".$row["descr"].":".$row["codig"].":".$row["inv_descripcion"].":".$row["canti"].":".$row["precio"]; //registra temporal el elemeto del combo             
        $sep="|"; //variable separador
    }
}

echo $aplica;
?>