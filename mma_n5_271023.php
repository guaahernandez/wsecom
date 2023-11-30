<?php
//include('conn.php');
$dbcon = connect($db);

$year = $fecha;
$count = 0;

$st = "create temporary table tmma SELECT t.*, m.`ind_marca`, l.`ind_model`, a.`ind_year`, s.`ind_motor` FROM `mma_v2` t 
LEFT JOIN ind_marcas m ON m.`marca`=t.`MARCA`
LEFT JOIN ind_models l ON l.`model`=t.`MODEL`
LEFT JOIN ind_years a ON a.`year`=t.`YEAR`
LEFT JOIN ind_motors s ON s.`motor`=t.`motor` WHERE
/*t.marca = 'BMW' and t.model='serie 3' and*/
t.fecham>='$year' ORDER BY t.marca, t.MODEL, t.YEAR, t.motor limit $saltar, $tampag;";
//echo $st;
Ejecutar($dbcon, $st);

$s = "SELECT marca, ind_marca FROM `tmma` WHERE fecham>='$year' GROUP BY marca ORDER BY marca;";
//echo $s;
$sql = $dbcon->prepare($s);

   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql); unset($dbcon);
        exit();
    }
	
    if ($sql->rowCount() > 0){
        $coma = "";
		header('HTTP/1.1 200 OK');
        echo "{";    
        //echo '"sql" : "'.$st.'",';
        echo '"datos" : [';
		//echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
        $marcas = $sql->fetchALL(PDO::FETCH_ASSOC);
        foreach ($marcas as $marca){
                $cmodel = "";
                echo $coma;
                echo "{";                
                echo '"IND_MARCA" : '.$marca["ind_marca"].',';
                echo '"MARCA" : "'.strtoupper($marca["marca"]).'",';
                echo '"MODELOS" : [';
                
                //MODELOS
                $s = "SELECT model, ind_model FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' GROUP BY marca, MODEL ORDER BY marca, MODEL;";
                //echo $s;
                $models = getdatos($dbcon,$s);
                foreach ($models as $model){
                    $canno = "";
                    echo $cmodel;
                    echo "{";                
                    echo '"IND_MODELO" : '.$model["ind_model"].',';
                    echo '"MODELO" : "'.strtoupper($model["model"]).'",'; 
                    echo '"ANNOS" : [';   

                    //ANNOS
                    $s="SELECT YEAR, ind_year FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' GROUP BY marca, MODEL,YEAR ORDER BY marca, MODEL, YEAR;";
                    //echo $s;
                    $annos = getdatos($dbcon,$s);
                    foreach ($annos as $anno){
                        $cmotor = "";
                        echo $canno;
                        echo "{";                
                        echo '"IND_ANNO" : '.$anno["ind_year"].',';
                        echo '"ANNO" : "'.strtoupper($anno["YEAR"]).'",'; 
                        echo '"MOTORES" : [';   
                        
                        //motorS
                        $s = "SELECT motor, DESCRIP, FAMILIA, ind_motor FROM `tmma` 
                        WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' AND YEAR='".$anno["YEAR"]."' GROUP BY subca, marca, MODEL,YEAR, motor ORDER BY marca, MODEL, YEAR, motor;";
                        //echo $s;
                        $motors = getdatos($dbcon, $s);
                        foreach ($motors as $motor){
                            $cversion = "";
                            echo $cmotor;
                            echo "{";                
                            echo '"IND_MOTOR" : '.$motor["ind_motor"].',';
                            echo '"MOTOR" : "'.strtoupper($motor["motor"]).'",'; 
                            echo '"DESCRIPCION" : "'.strtoupper($motor["DESCRIP"]).'",'; 
                            echo '"FAMILIA" : "'.strtoupper($motor["FAMILIA"]).'"';
                            $count++;
                            //echo ',"COUNT" : "' .$count. '"';
                            echo "}";
                            
                            /*echo '"VERSIONES" : ['; 
                            
                            //motorS
                            $versions = getdatos($dbcon,"SELECT cod_version, des_version, FAMILIA 
                            FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' AND YEAR='".$anno["YEAR"]."' AND motor='".$motor["motor"]."' 
                            
                            GROUP BY FAMILIA
                            ORDER BY marca, MODEL, YEAR, motor, des_version;");
                            foreach ($versions as $version){
                                echo $cversion;
                                $count++;
                                echo "{";                
                                echo '"CODIGO" : "'.strtoupper($version["cod_version"]).'",'; 
                                echo '"DESCRIPCION" : "'.strtoupper($version["des_version"]).'",'; 
                                echo '"FAMILIA" : "'.strtoupper($version["FAMILIA"]).'"';
                                //echo '"count" : "'.$count.'"';             
                                echo "}";
                                $cversion = ","; 
                                
                            }
                            //FIN motorS

                            echo "]}";*/
                            $cmotor = ","; 
                        }
                        //FIN motorS

                        echo "]}";
                        $canno = ","; 
                    }
                    //FIN ANNOS

                    echo "]}";
                    $cmodel = ","; 
                }
                //FIN MODELOS
                             
                echo "]}";            
                $coma = ",";
             
            
        }
        echo '],';
        
        if($count==$tampag) {
            echo '"saltar" : "'. ($saltar+$tampag) .'"}';
        }else{
            echo '"saltar" : "0" }';
        }

        //echo "<br>Count: ".$count;
        //echo "<br>TamPag:".$tampag;
    }else{

        header('HTTP/1.1 404 No Found');
        echo json_encode(array('No Content'=>'204'));
    }

?>