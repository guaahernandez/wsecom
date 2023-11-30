<?php
//include('conn.php');
$dbcon = connect($db);

$year = $fecha;
$count = 0;

$st = "create temporary table tmma SELECT * FROM `mma_v2` WHERE fecham>='$year' ORDER BY marca, MODEL, YEAR, SERIE, des_version limit $saltar, $tampag;";
Ejecutar($dbcon, $st);

$s = "SELECT marca FROM `tmma` WHERE fecham>='$year' GROUP BY marca ORDER BY marca;";

$sql = $dbcon->prepare($s);

//echo $s;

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
                echo '"MARCA" : "'.strtoupper($marca["marca"]).'",';
                echo '"MODELOS" : [';
                
                //MODELOS
                $models = getdatos($dbcon,"SELECT model FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' GROUP BY marca, MODEL ORDER BY marca, MODEL;");
                foreach ($models as $model){
                    $canno = "";
                    echo $cmodel;
                    echo "{";                
                    echo '"MODELO" : "'.strtoupper($model["model"]).'",'; 
                    echo '"ANNOS" : [';   

                    //ANNOS
                    $annos = getdatos($dbcon,"SELECT YEAR FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' GROUP BY marca, MODEL,YEAR ORDER BY marca, MODEL, YEAR;");
                    foreach ($annos as $anno){
                        $cserie = "";
                        echo $canno;
                        echo "{";                
                        echo '"ANNO" : "'.strtoupper($anno["YEAR"]).'",'; 
                        echo '"SERIES" : [';   
                        
                        //SERIES
                        $series = getdatos($dbcon,"SELECT SERIE, DESCRIP FROM `tmma` 
                        WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' AND YEAR='".$anno["YEAR"]."' GROUP BY marca, MODEL,YEAR, SERIE ORDER BY marca, MODEL, YEAR, SERIE;");
                        foreach ($series as $serie){
                            $cversion = "";
                            echo $cserie;
                            echo "{";                
                            echo '"SERIE" : "'.strtoupper($serie["SERIE"]).'",'; 
                            echo '"DESCRIPCION" : "'.strtoupper($serie["DESCRIP"]).'",'; 
                            echo '"VERSIONES" : ['; 
                            
                            //SERIES
                            $versions = getdatos($dbcon,"SELECT cod_version, des_version, FAMILIA 
                            FROM `tmma` WHERE fecham>='$year' and marca='".$marca["marca"]."' AND MODEL='".$model["model"]."' AND YEAR='".$anno["YEAR"]."' AND SERIE='".$serie["SERIE"]."' 
                            /*GROUP BY marca, MODEL,YEAR, SERIE, cod_version */
                            GROUP BY FAMILIA
                            ORDER BY marca, MODEL, YEAR, SERIE, des_version;");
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
                            //FIN SERIES

                            echo "]}";
                            $cserie = ","; 
                        }
                        //FIN SERIES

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
    }else{

        header('HTTP/1.1 404 No Found');
        echo json_encode(array('No Content'=>'204'));
    }

?>