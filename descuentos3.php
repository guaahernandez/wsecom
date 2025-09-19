<?php
/*
1 - Crear array de sku con sus propiedades.
2 - Busca la definición de combos copro al que pertenece el codigo
3 - Busca si los productos que recibe estan en algun combo, si estan recorre la consulta 
revisando si cumplen con los parametros para que aplique el descuento.
4 - Recorre los codigos para buscar descuentos en lista.
5 - Busca en cuadro promocional.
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
$sku = "";
$compa = (isset($compa)) ? $compa : 1;
//$codcliente = $codigo;
$codigo = explode('|', $codigos);//para recorrer los codigos


//print_r($codcliente);
//1 - Crear array de sku con sus propiedades.
$bd = array();
foreach ($codigo as $cod){
    $sku .= $sep."'".explode(':',$cod)[0]."'";
    $bd[explode(':', $cod)[0]]["canti"]=doubleval(explode(':', $cod)[1]);
    $bd[explode(':', $cod)[0]]["pbrut"]=doubleval(explode(':', $cod)[2]);
    $bd[explode(':', $cod)[0]]["descu"]=0;
    $bd[explode(':', $cod)[0]]["descm"]=0;
    $bd[explode(':', $cod)[0]]["pneto"]=0;
    $sep = ",";
}
$sep="";
//print_r($bd);


//2 - Busca la definición de combos copro al que pertenece el codigo
$s = "SELECT i.`inv_codigo`, i.`inv_copro`, c.`id`, c.`cansku`, c.`cantot`, c.`descu`, (i.`inv_descuento`-1)*5 descu2
,round(i.inv_preciodetalle*(i.inv_iva/100+1),0) precio
FROM tienda.`inventario` i 
LEFT JOIN `promos`.`prmcomboco` c ON c.`copro`=i.`inv_copro` AND NOW() BETWEEN c.`fechain` AND c.`fechafi`
WHERE i.`compa`=$compa AND i.`inv_codigo` IN ($sku);";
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
            //print_r( $aplicagen );
        }else{ $sep=""; }
        $aplica="";
        $cantot=$row["cantot"];//cantidad que debe cumplir para aplicar
        //echo "cantot: ".$cantot;
        $contr=0;//reincia ambos contadores
        $conta=0;
        $canfac=0;
    }
    $contr++;//incrementa el contador de registros

    //echo $bd[$row["inv_codigo"]]["pbrut"];
    if($bd[$row["inv_codigo"]]["pbrut"]==0){//si el precio obtenido es 0 asigna el de BD
        $bd[$row["inv_codigo"]]["pbrut"] = $row["precio"];
    }
    //echo "pbrut: ".$bd[$row["inv_codigo"]]["pbrut"];
    //echo "id: ".$row["id"];
    if($row["id"]!=''){
        //echo "canti: ".$bd[$row["inv_codigo"]]["canti"];
        //echo "cansku: ".$row["cansku"];
        if($bd[$row["inv_codigo"]]["canti"]>=$row["cansku"]){//si la cantidad de sku cumple            
            $conta++;//incrementa el contador de aplicados
            $canfac += $bd[$row["inv_codigo"]]["canti"];
            $aplica .= $sep.$row["inv_codigo"].":".$row["descu"]; //registra temporal el elemento del combo             
            $sep="|"; //variable separador            
        }    
    }else{
        $bd[$row["inv_codigo"]]["pneto"] = $bd[$row["inv_codigo"]]["pbrut"];
    }
}

if($contr>0){ //si recorrio registros
    if($canfac>=$cantot){//si cumple con la cantidad total el combo aplica
        $aplicagen.=$sepg.$aplica;//guarda el temporal en el definitivo
    }
}

if($aplicagen!=''){
    foreach (explode('|',$aplicagen) as $cod){
        $c = explode(':', $cod);
        $bd[$c[0]]['descu']=doubleval($c[1]);
        $bd[$c[0]]['descm']=$bd[$c[0]]['pbrut']*($c[1]/100);
        $bd[$c[0]]['pneto']=$bd[$c[0]]['pbrut']-$bd[$c[0]]['descm'];
    }
}
$aplicagen="";
/** */
/////////////////////////////////////////////

//3 - Busca si los productos que recibe estan en algun combo, si estan recorre la consulta 
//revisando si cumplen con los parametros para que aplique el descuento.
foreach ($codigo as $cod) {//recorre los codigos
    $contr = 0; //reinicia ambos contadores
    $conta=0; 
    $aplica="";
    $sep="";
    //busca la definicion de combo para los codigos recibidos 
    //echo "<br>Cod=".$cod;
    $c = explode(":", $cod);//separa el codigo de la cantidad
    //echo "<br>Busca=".$c[0];//codigo a buscar
    //select para buscar la defincion del combo al que pertenece el codigo
    $s = "SELECT d.nucom, d.`codig`,d.`canti`, d.`descu` 
    FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom`
    WHERE e.`compa`=$compa AND e.`nucom`=(
    SELECT e.`nucom` FROM promos.`prmscombo` e
    INNER JOIN promos.`prmscombodet` d ON d.`compa`=e.`compa` AND d.`nucom`=e.`nucom` AND d.`codig`='$c[0]'
    WHERE e.`compa`=$compa 
    -- AND '2022-06-01' 
    AND date(NOW())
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
                $aplica .= $sep.$row["codig"].":".$row["descu"]; //registra temporal el elemeto del combo             
                $sep="|"; //variable separador
            }
        }
        
    }
    if($contr>0){ //si recorrio registros
        if($contr==$conta){//si son iguales aplica el combo
            $aplicagen.=$sepg.$aplica;//guarda el temporal en el definitivo
            $aplica="";
            $sepg="|";
        }
    }
}
if($aplicagen!=''){
    foreach (explode('|',$aplicagen) as $cod){
        $c = explode(':', $cod);
        if($bd[$c[0]]['descu']<doubleval($c[1])){
            $bd[$c[0]]['descu']=doubleval($c[1]);
            $bd[$c[0]]['descm']=$bd[$c[0]]['pbrut']*($c[1]/100);
            $bd[$c[0]]['pneto']=$bd[$c[0]]['pbrut']-$bd[$c[0]]['descm'];
        }
    }
}
//print_r($bd);

$aplicagen="";
/** */
/////////////////////////////////////////////


//4 - Recorre los codigos para buscar descuentos en lista.
foreach ($codigo as $cod) {//recorre los codigos para buscar descuentos en lista.
    $c = explode(":", $cod);
    $cant = ($c[1]>0) ? $c[1] : 0;//si la cantidad es = 1 la pasa a 0, 0 es lo que tiene la lista cuando no aplica cantidad
    
    $s = "select l.`descu`, l.`precio`, l.`cliente` from promos.prmlista l
    left join promos.prmlista_excep e on e.codigo=l.codigo and now() between e.fini and e.ffin
    where l.compa=$compa and e.codigo is null
    and now() between l.fechaini and DATE_ADD(l.fechafin,INTERVAL 1 DAY) and l.codigo='".$c[0]."' 
    and (l.canti<=".$cant." OR l.canti=0) and ((l.cliente='".$codcliente."')or(l.cliente='')) 
    order by l.`ind`
    limit 1"; 

    //echo $s;

    $sql = $dbcon->prepare($s);
    $sql->execute();
    if($sql->rowCount() >0){
        $dat = $sql->fetch();
        if($dat["descu"]>0 || $dat["precio"]>0){
            if($dat["precio"]>0){//si hay descuento por precio digitado
                //obtiene el precio bruto que envian, lo divide en unitario y quita el impuesto                        
                $ldescu = ($bd[$c[0]]['pbrut']/$bd[$c[0]]['canti']);///1.13;
                //echo "ldescu:".$ldescu."\n";
                //echo "precio:".$dat["precio"]."\n";
                //si el precio obtenido es mayor al de la lista de promocion calcula el monto y % de descuento
                if(round(round($ldescu,2)>$dat["precio"],2)){
                    $ldescu = ($ldescu - $dat["precio"])/$ldescu*100;//porcentaje de descuento

                    if($bd[$c[0]]['descu']<$ldescu){
                        $bd[$c[0]]['descm'] = $ldescu - $dat["precio"];//monto de descuento                    
                        $bd[$c[0]]['descu']=$ldescu;
                        $bd[$c[0]]['pneto']=$dat["precio"]*1.13;
                    }
                    
                }  else{                    
                    $ldescu = 0;
                    $bd[$c[0]]['descu']=$ldescu;
                } 
                
                //echo "ldescu:".$ldescu."\n";
            }else{
                if($bd[$c[0]]['descu']<doubleval($dat["descu"])){
                    $bd[$c[0]]['descu']=doubleval($dat["descu"]);
                    $bd[$c[0]]['descm']=$bd[$c[0]]['pbrut']*($dat["descu"]/100);
                    $bd[$c[0]]['pneto']=$bd[$c[0]]['pbrut']-$bd[$c[0]]['descm'];
                }
            }
        }
    }
}
//print_r($bd);

/** */
/////////////////////////////////////////////
/*
//5 - Busca en cuadros promocionales.
foreach ($codigo as $cod) {//recorre los codigos.
    $c = explode(":", $cod);    
    $s = "SELECT promos.`CalcDescuentoB`('', '".$c[0]."')DC;"; 
    //echo $s;
    $sql = $dbcon->prepare($s);
    $sql->execute();
    if($sql->rowCount() >0){
        $dat = $sql->fetch();
        if($dat["DC"]>0){
            if($bd[$c[0]]['descu']<doubleval($dat["DC"])){
                $bd[$c[0]]['descu']=doubleval($dat["DC"]);
                $bd[$c[0]]['descm']=$bd[$c[0]]['pbrut']*($dat["DC"]/100);
                $bd[$c[0]]['pneto']=$bd[$c[0]]['pbrut']-$bd[$c[0]]['descm'];
            }
        }
    }       
}
/** */
/////////////////////////////////////////////

$sep = "";
$tmp = "";


foreach($bd as $dat => $det){

    $tmp .= $sep.$dat;
    //$tmp.=':'.$det["canti"];
    //$tmp.=':'.$det["pbrut"];
    $tmp.=':'.$det["descu"];
    //$tmp.=':'.$det["pneto"];//precio neto
    $tmp.=':'.$det["pbrut"]*($det["descu"]/100);//*$det["canti"];//precio neto

    //$tmp.= ($monto==1) ? ':'.$det["pneto"] : ':'.$det["descu"];	
    $sep = "|";
        
}
if($noimp == "0"){ 
    echo $tmp; 
}
$aplicagen= $tmp;
//echo $tmp;
?>