<?php
/*
1 - Busca si los productos que recibe estan en algun combo, si estan recorre la consulta 
revisando si cumplen con los parametros para que aplique el descuento.

2 - Recorre los codigos para buscar descuentos en lista, ignora los que aplicaron en un combo.
    2.1 - Si no esta en lista lo busca en cuado promocional.
*/
//header('Content-type: application/text');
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
$noimp = (isset($noimpr)) ? isset($noimpr) : 0;
$codigo = explode('|', $codigos);//para recorrer los codigos
//echo "codigos=".$codigos;
foreach ($codigo as $cod) {//recorre los codigos
    $contr = 0; //reinicia ambos contadores
    $conta=0; 
    $aplica="";
    $sep="";
    /*busca la definicion de combo para los codigos recibidos */
    //echo "<br>Cod=".$cod;
    $c = explode(":", $cod);//separa el codigo de la cantidad
    //echo "<br>Busca=".$c[0];//codigo a buscar
    //select para buscar la defincion del combo al que pertenece el codigo
    $s = "SELECT d.nucom, d.`codig`,d.`canti`, d.`descu` 
    FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom`
    WHERE e.`compa`=1 AND e.`nucom`=(
    SELECT e.`nucom` FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom` AND d.`codig`='$c[0]'
    WHERE e.`compa`=1 
    -- AND '2022-06-01' 
    AND NOW()
    BETWEEN e.`feini` AND e.`fefin` 
    LIMIT 1) order by d.nucom;";
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
    $rows = $sql->fetchAll();

    foreach ($rows as $row) {//recorre los registros de la definicion
        if($nucom!=$row["nucom"]){//si esta iniciando o si cambia el combo
            $nucom=$row["nucom"];//guarda el combo activo
            //echo "<br>Nucom=".$nucom;
            if($contr==$conta){//si los dos contadores son iguales el combo aplica
                $aplicagen.=$aplica;
                $aplica="";//reinicia el registro aplica
            }
            $contr=0;//reincia ambos contadores
            $conta=0;
        }
        $contr++;//incrementa el contador de registros
        //echo "<br>contr=".$contr."-Codig=".$row["codig"];
        if(strpos(" ".$aplicagen, $row["codig"])==0){//si el codigo no esta agregado ya
            if(strpos(" ".$codigos, $row["codig"].':'.$row["canti"])>0)//si el codigo y la cantidad estan
            {
                $conta++;//incrementa el contador de aplicados
                //echo "<br>conta=".$conta."-Encon=".$contr."-".$row["codig"].':'.$row["canti"];
                $aplica .= $sep.$row["codig"].":".$c[1].":".$row["descu"]; //registra temporal el elemeto del combo             
                $sep="|"; //variable separador
            }
        }
        
    }
    if($contr>0){ //si recorrio registros
        //echo "<br>contr=".$contr;
        //echo "<br>conta=".$conta;
        if($contr==$conta){//si son iguales aplica el combo
            $aplicagen.=$sepg.$aplica;//guarda el temporal en el definitivo
            $aplica="";
            $sepg="|";
        }
    }
}
/*
echo "<br>contr=".$contr;
echo "<br>conta=".$conta;
if($contr==$conta){
    $aplicagen.=$aplica;
    $aplica="";
}
*/
foreach ($codigo as $cod) {//recorre los codigos para buscar descuentos en lista ignorando los de combo
    $c = explode(":", $cod);
    $cant = ($c[1]>1) ? $c[1] : 0;//si la cantidad es = 1 la pasa a 0, 0 es lo que tiene la lista cuando no aplica cantidad
    //if($c[1] > 1){//busca solo si la cantidad > 1
        if(strpos(" ".$aplicagen, $c[0])==0){//busca solo si no esta en un combo
            $s = "select l.descu from promos.prmlista l 
            where l.cia='01' and now() between l.fechaini and l.fechafin and l.codigo='".$c[0]."' and l.canti=".$cant." limit 1"; 
            $sql = $dbcon->prepare($s);
            $sql->execute();
            if($sql->rowCount() >0){
                $dat = $sql->fetch();
                if($dat["descu"]>0){
                    $aplicagen .= $sepl.$c[0].":".$c[1].":".$dat["descu"];
                    $sepl = "|";
                }
            }else{//Si no esta en lista lo busca en cuado promocional.
                //echo "<br>codigo=".$c[0];
                $s = "SELECT promos.`CalcDescuentoB`('', '".$c[0]."')DC;"; 
                $sql = $dbcon->prepare($s);
                $sql->execute();
                if($sql->rowCount() >0){
                    $dat = $sql->fetch();
                    if($dat["DC"]>0){
                        $aplicagen .= $sepl.$c[0].":".$c[1].":".$dat["DC"];
                        $sepl = "|";
                    }
                }
            }
        }
    //}
}
$conta = 0;
$s = "";
//echo "app:".$aplicagen;
if($monto==1 and $aplicagen!=''){//si lo que solicita es el monto global del descuento
    $codigo = explode('|', $aplicagen);//para recorrer los codigos
    foreach ($codigo as $cod) {//recorre los codigos
        $c = explode(":", $cod);
        if($conta>0) $s .= " UNION ";
        $s .= "SELECT (ROUND(i.`inv_preciodetalle`*(i.`inv_iva`/100+1),0)*($c[2]/100))*$c[1] descu FROM tienda.`inventario` i WHERE i.`inv_codigo` = '$c[0]'";            
        $conta++;
    }
    $s = "SELECT SUM(descu) descu FROM($s) AS s";
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
    if($sql->rowCount() >0){
        $dat = $sql->fetch();
        if($dat["descu"]>0){
            echo $dat["descu"];
        }else{ echo "0"; }
    }else{ echo "0"; }
}else{
    if($noimp == 0){
        echo $aplicagen;
    }
}

?>