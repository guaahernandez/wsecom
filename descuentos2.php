<?php
/*
1 - Busca si los productos que recibe estan en algun combo, si estan recorre la consulta 
revisando si cumplen con los parametros para que aplique el descuento.

2 - Recorre los codigos para buscar descuentos en lista, ignora los que aplicaron en un combo.
    2.1 - Si no esta en lista lo busca en cuado promocional.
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
$cantot = 0;
$canfac = 0;
$noimp = (isset($noimpr)) ? isset($noimpr) : 0;
$codigo = explode('|', $codigos);//para recorrer los codigos
//echo "codigos=".$codigos;
$sku = "";
$bd = array();
foreach ($codigo as $cod){//crear array de sku con sus propiedades
    $sku .= $sep."'".explode(':',$cod)[0]."'";
    $bd[explode(':', $cod)[0]]["canti"]=doubleval(explode(':', $cod)[1]);
    $bd[explode(':', $cod)[0]]["pbrut"]=doubleval(explode(':', $cod)[2]);
    $bd[explode(':', $cod)[0]]["descu"]=0;
    $bd[explode(':', $cod)[0]]["descm"]=0;
    $bd[explode(':', $cod)[0]]["pneto"]=0;
    $sep = ",";
}

$sep="";

//select para buscar la definicion de combos copro al que pertenece el codigo
$s = "SELECT i.`inv_codigo`, i.`inv_copro`, c.`id`, c.`cansku`, c.`cantot`, c.`descu`
FROM tienda.`inventario` i 
LEFT JOIN `promos`.`prmcomboco` c ON c.`copro`=i.`inv_copro` AND NOW() BETWEEN c.`fechain` AND c.`fechafi`
WHERE i.`compa`=1 AND i.`inv_codigo` IN ($sku) HAVING NOT id IS NULL;";
//echo $s;
$sql = $dbcon->prepare($s);
$sql->execute();
$rows = $sql->fetchAll();

foreach ($rows as $row) {//recorre los registros de la definicion
    if($nucom!=$row["id"]){//si esta iniciando o si cambia el combo
        $nucom=$row["id"];//guarda el combo activo
        
        if($canfac>=$cantot){//si cumple con la cantidad total el combo aplica
            $aplicagen.=$aplica;
            $aplica="";//reinicia el registro aplica
        }else{ $sep=""; }
        $aplica="";
        $cantot=$row["cantot"];//cantidad que debe cumplir para aplicar
        $contr=0;//reincia ambos contadores
        $conta=0;
        $canfac=0;
    }
    $contr++;//incrementa el contador de registros
    
    if($bd[$row["inv_codigo"]]["canti"]>=$row["cansku"]){//si la cantidad de sku cumple            
        $conta++;//incrementa el contador de aplicados
        $canfac += $bd[$row["inv_codigo"]]["canti"];
        $aplica .= $sep.$row["inv_codigo"].":".$row["descu"]; //registra temporal el elemeto del combo             
        $sep="|"; //variable separador            
    }    
}

if($contr>0){ //si recorrio registros
    if($canfac>=$cantot){//si cumple con la cantidad total el combo aplica
        $aplicagen.=$sepg.$aplica;//guarda el temporal en el definitivo
        $aplica="";
        $sepg="|";
    }
}

$sep="";
$tmp="";
if($aplicagen!=''){
    foreach (explode('|',$aplicagen) as $cod){
        $c = explode(':', $cod);
        $bd[$c[0]]['descu']=doubleval($c[1]);
        $bd[$c[0]]['descm']=$bd[$c[0]]['pbrut']*($c[1]/100);
        $bd[$c[0]]['pneto']=$bd[$c[0]]['pbrut']-$bd[$c[0]]['descm'];

        $tmp .= $sep.$c[0].':'.$bd[$c[0]]['canti'].':';
        $tmp .= ($monto==1) ? $bd[$c[0]]['pneto'] : $bd[$c[0]]['descu'];
        
        $sep="|";
    }
    $aplicagen=$tmp;
}



if($noimp == 0){
    echo $aplicagen;
//    var_dump($bd);
    //print_r($bd);
}


?>