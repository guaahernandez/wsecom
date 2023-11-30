<?php
include("tools.php");
include("parametros.php");
header('Content-type: application/json');
set_time_limit(60);
//echo $_POST['key'];
$key = isset($_POST['key']) ? $_POST['key'] : ''; //'' es por defecto

$keys = array();
array_push($keys, 'test2021');
array_push($keys, '76fbd75f96a01e779354f84f233ac550');//EX2
array_push($keys, 'cd3dc8b6cffb41e4163dcbd857ca87da');//SPIDER

$autoanula = 0;

//ip del servidor apache con mod_harbour al que consulta
$ip_apache_harbour = '10.0.1.151';
$ip_apache_harbour81 = '10.0.1.151:84';
//$ip_apache_harbour = '10.0.5.40';

if(in_array($key, $keys)){
    
    /* utilizar la variable que nos viene o establecerla nosotros */

    $pagin = isset($_POST['metodo']) ? ($_POST['metodo']) : '';
    $saltar = isset($_POST['saltar']) ? $_POST['saltar'] : 0;
    $placa = isset($_POST['placa']) ? ($_POST['placa']) : '';
    $clase = isset($_POST['clase']) ? ($_POST['clase']) : '';
    $subca = isset($_POST['subca']) ? ($_POST['subca']) : '';
    $categ = isset($_POST['categ']) ? ($_POST['categ']) : '';
    $year = isset($_POST['year']) ? ($_POST['year']) : '';
    $marca = isset($_POST['marca']) ? ($_POST['marca']) : '';
    $codigos = isset($_POST['codigos']) ? ($_POST['codigos']) : '';
    $codigo = isset($_POST['codigo']) ? ($_POST['codigo']) : '';
    $fecha = isset($_POST['fecha']) ? ($_POST['fecha']) : '';
    $pedido = isset($_POST['pedido']) ? ($_POST['pedido']) : '';
    $status = isset($_POST['status']) ? ($_POST['status']) : '';
    $control = isset($_POST['control']) ? ($_POST['control']) : '';
    $tam_pag = isset($_POST['tam_pag']) ? ($_POST['tam_pag']) : 50;
    $pagina = isset($_POST['pagina']) ? ($_POST['pagina']) : 1;
    $tampag = isset($_POST['tampag']) ? ($_POST['tampag']) : 50;
    $dpi = isset($_POST['dpi']) ? ($_POST['dpi']) : '';
    $datospago = isset($_POST['datospago']) ? ($_POST['datospago']) : '';
    $boleta = isset($_POST['boleta']) ? ($_POST['boleta']) : '';
    $monto = isset($_POST['monto']) ? ($_POST['monto']) : 0;
    $destino = isset($_POST['destino']) ? ($_POST['destino']) : '';
    $cia = isset($_POST['cia']) ? ($_POST['cia']) : 1;
    $noimp = (isset($_POST['noimpr'])) ? $_POST['noimpr'] : "0";
    $pid = 0;
    $modelo = (isset($_POST['modelo'])) ? $_POST['modelo'] : "";
    $marca = (isset($_POST['marca'])) ? $_POST['marca'] : "";
    
    $respuesta = "";
    
    //if(strpos(' verificar codigos anula_reserva reservar verificardet orden_fact', $pagin) > 0){
    try{
        if(strpos(' verificar codigos anula_reserva reservar verificardet orden_fact app_anulaboleta app_creaboleta ws_dp', $pagin) > 0){
            //include('conn.php');
            $dbcon = connect($db);

            /**elimina la cola de procesos un dia hacia atras */
            Ejecutar($dbcon, "DELETE FROM procesos WHERE fini < DATE_SUB(NOW(), INTERVAL 5 DAY);");

            Ejecutar($dbcon, "INSERT INTO procesos (proceso, fini) values('".$pagin."', NOW())");   //inserta proceso actual
            $pid = ObtDato($dbcon, "SELECT last_insert_id();");                                     //consulta pid de proceso creado
                                                                                                    // consulta si hay procesos activos
            $pro = ObtDato($dbcon, "SELECT count(*)cont FROM procesos where estado='1' AND fini > DATE_SUB(NOW(), INTERVAL 60 SECOND);");

            $num = 60;                  //se prepara pa consultar durante los segundos
            if($pro > 1) $num = 0;      //si hay procesos activos pone los segundos en 0

            while ($num < 60){          //se ejecuta mientras no se acaben los segundos
                /*                        //consulta si el proceso actual ya es el que sigue
                if (ObtDato($dbcon, "SELECT MIN(pid) FROM procesos WHERE estado='1' AND fini > DATE_SUB(NOW(), INTERVAL 60 SECOND)") == $pid){
                    $num = 60;          //termina el proceso
                }else{
                    usleep(1000000);    //pausa de un segundo
                    $num += 1;	        //incrementa el contador de segundos 
                }*/

                $sqlt = $dbcon->prepare("LOCK TABLES procesos_inst i read, procesos p write;"); //bloquea la tabla 
                $sqlt->execute();
                

                //consulta si hay alguna instancia disponible
                $sqlins = "SELECT CONCAT(i.`id`, '|',i.`direccion`) FROM `procesos_inst` i
                LEFT JOIN `procesos` p ON p.`instancia`=i.`id` AND p.`estado`=1 AND fini > DATE_SUB(NOW(), INTERVAL 60 SECOND)
                WHERE i.`estado`=1 AND p.`instancia` IS NULL ORDER BY i.`id` LIMIT 1";

                $sqlins = ObtDato($dbcon, $sqlins);
                if ($sqlins <> ''){
                    $params = explode("|",$sqlins);
                    $sqlins = "update procesos p SET instancia=".$params[0]." WHERE pid=".$pid;
                    Ejecutar($dbcon, $sqlins);
                    $ip_apache_harbour = $params[1];
                    $num = 60;          //termina el proceso
                }else{
                    usleep(1000000);    //pausa de un segundo
                    $num += 1;	        //incrementa el contador de segundos 
                }
                $sqlt = $dbcon->prepare("UNLOCK TABLES;");
                $sqlt->execute();
            } 
        }
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'))."]";
    }
    /**/
    switch ($pagin){
        case "botyears": 
            include('bot/years.php');
            break;
        case "botmarcas": 
            include('bot/marcas.php');
            break;
        case "botmodelos": 
            include('bot/modelos.php');
            break;
        case "cias_filas": 
            include('cias_filas.php');
            break;
        case "skunuevos": 
            include('v2-skunuevos.php');
            break;
        case "aplicaciones": 
            include('v2-aplicaciones.php');
            break;
        case "imagenes": 
            include('v2-imagenes.php');
            break;
        case "stockprice": 
            include('v2-stockprice.php');
            break;
        case "descripciones": 
            include('v2-descripciones.php');
            break;
        case "inventario": 
            include('inventario5.php');
            break;
        case "inventarioN5": 
            include('inventarioN5.php');
            break;
        case "inventario_img": 
            include('inventario5.php');
            break;
        case "placa": 
            include('placa.php');
            break;
        case "placas": 
            include('placas.php');
            break;
        case "codigos": 
            include('car_verificar.php');
            break;
        case "cias": 
            include('cias.php');
            break;
        case "categorias": 
            include('categorias.php');
            break;
        case "inventario_c": 
            include('inventario_c.php');
            break;
        case "years": 
            include('years.php');
            break;
        case "marcas": 
            include('marcas.php');
            break;
        case "modelos": 
            include('modelos.php');
            break;
        case "imagen": 
            include('imagen.php');
            break;
        case "reservar": 
            include('reservar.php');
            break;
        case "anula_reserva": 
            include('anula_reserva.php');
            break;
        case "orden_fact": 
            include('orden_fact.php');
            break;
        case "status": 
            include('status.php');
            break;
        case "verificar": 
            include('car_verificar.php');
            break;
        case "verificardet": 
            include('car_verificardet.php');
            break;
        case "verificardet81": 
            include('car_verificardet81.php');
            break;
        case "cedula": 
            include('cedulas.php');
            break;
        case "correo": 
            include('correo.php');
            break;
        case "ordenes": 
            include('ordenes2.php');
            break;
        case "ordenesfin": 
            include('ordenesfin.php');
            break;
        case "statusord": 
            include('ordenes3.php');
            break;
        case "imgs_correo": 
            include('imgs_correo.php');
            break;  
        case "mma": 
            include('mma2.php');
            break;
        case "mma_n5": 
            include('mma_n5.php');
            break;
        case "confirmar": 
            include('confirmar.php');
            break;
        case "app_anulaboleta":
            include('app_anulaboleta.php');
            break;
        case "app_creaboleta":
            include('app_creaboleta.php');
            break;
        case "ws_dp":
            include('ws_dp.php');
            break;
        case "descuentos":
            include('descuentos.php');
            break;
        case "descuentos_def":
            include('descuentos_def.php');
            break;
        case "descuentos2":
            include('descuentos2.php');
            break;
        case "descuentos3":
            include('descuentos3.php');
            break;
        default:
            header('HTTP/1.1 405 Method Not Allowed');
            echo json_encode(array('Method Not Allowed'=>'405'));
    }
    //finalizado el proceso en cola lo quita para que continue el proximo
    if($pid > 0) {
        Ejecutar($dbcon, "UPDATE procesos SET estado='0', ffin=NOW(), respuesta='".$respuesta."' WHERE pid=".$pid."");
        unset($dbcon);
    }
}else{
    header('HTTP/1.1 405 Not Allowed');
    echo json_encode(array('Error de licenciamiento'=>'Key no valido'));
    exit;
}
?>