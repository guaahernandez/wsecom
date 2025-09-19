<?php

include("tools.php");
include("parametros.php");
header('Content-type: application/json');
set_time_limit(60);
//echo $_POST['key'];
$key = isset($_POST['key']) ? $_POST['key'] : ""; //'' es por defecto
if($key=="") $key = isset($_GET['key']) ? $_GET['key'] : ""; //'' es por defecto

$keys = array();
array_push($keys, 'tester2024');
array_push($keys, 'test2021');
array_push($keys, '76fbd75f96a01e779354f84f233ac550');//EX2
array_push($keys, 'cd3dc8b6cffb41e4163dcbd857ca87da');//SPIDER
array_push($keys, '6d7ee0d995ce1a025ca92ea235db6853');//BOT2023
array_push($keys, 'abeca24bb5ade915abe625d4b5ecd59f');//APPro
array_push($keys, 'APPro2024*');//APPro
array_push($keys, 'f48de3c3e4446ea6ee5ff8512e06e4d3');//bigshotapps.com

$autoanula = 0;

//ip del servidor apache con mod_harbour al que consulta
$ip_apache_harbour = '10.0.1.151';
$ip_apache_harbour81 = '10.0.1.151:84';
//$ip_apache_harbour = '10.0.5.40';
//echo $ip_apache_harbour;

if(in_array($key, $keys)){    
    /* utilizar la variable que nos viene o establecerla nosotros */
    //sucursal=S-05&destino=E&estado=3&tiquete=E-199&factura=5646&monto=500&tipodoc=V&codtrans=49
    $pagin = isset($_POST['metodo']) ? ($_POST['metodo']) : "";
    if($pagin=="") $pagin = isset($_GET['metodo']) ? $_GET['metodo'] : ""; //'' es por defecto

    $sucursal = isset($_POST['sucursal']) ? ($_POST['sucursal']) : '';
    if($sucursal=="") $sucursal = isset($_GET['sucursal']) ? $_GET['sucursal'] : ""; //'' es por defecto

    $destino = isset($_POST['destino']) ? ($_POST['destino']) : '';
    if($destino=="") $destino = isset($_GET['destino'])? $_GET['destino'] : ""; //'' es por defecto

    $estado = isset($_POST['estado']) ? ($_POST['estado']) : '';
    if($estado=="") $estado = isset($_GET['estado'])? $_GET['estado'] : ""; //'' es por defecto
    
    $tiquete = isset($_POST['tiquete']) ? ($_POST['tiquete']) : '';
    if($tiquete=="") $tiquete = isset($_GET['tiquete'])? $_GET['tiquete'] : ""; //'' es por defecto

    $factura = isset($_POST['factura']) ? ($_POST['factura']) : '';
    if($factura=="") $factura = isset($_GET['factura'])? $_GET['factura'] : ""; //'' es por defecto

    $monto = 0;
    $monto = isset($_POST['monto']) ? ($_POST['monto']) : 0;
    if($monto==0) $monto = isset($_GET['monto'])? $_GET['monto'] : 0; //'' es por defecto

    $tipodoc = isset($_POST['tipodoc']) ? ($_POST['tipodoc']) : '';
    if($tipodoc=="") $tipodoc = isset($_GET['tipodoc'])? $_GET['tipodoc'] : ""; //'' es por defecto

    $codtrans = 0;
    $codtrans = isset($_POST['codtrans']) ? ($_POST['codtrans']) : 0;
    if($codtrans==0) $codtrans = isset($_GET['codtrans'])? $_GET['codtrans'] : 0; //'' es por defecto

    $compa = 1;
    $compa = isset($_POST['compa']) ? ($_POST['compa']) : 1;
    if($compa==0) $compa = isset($_GET['compa'])? $_GET['compa'] : 1; //'' es por defecto
    //echo $codtrans;

    $saltar = isset($_POST['saltar']) ? $_POST['saltar'] : 0;
    $placa = isset($_POST['placa']) ? ($_POST['placa']) : '';
    $clase = isset($_POST['clase']) ? ($_POST['clase']) : '';
    $subca = isset($_POST['subca']) ? ($_POST['subca']) : '';
    $categ = isset($_POST['categ']) ? ($_POST['categ']) : '';
    $year = isset($_POST['year']) ? ($_POST['year']) : '';
    $marca = isset($_POST['marca']) ? ($_POST['marca']) : '';
    $codigos = isset($_POST['codigos']) ? ($_POST['codigos']) : '';
    $codigo = isset($_POST['codigo']) ? ($_POST['codigo']) : '';
    $codcliente = isset($_POST['codcliente']) ? ($_POST['codcliente']) : '';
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
    $cia = isset($_POST['cia']) ? ($_POST['cia']) : 1;
    $ciaenvia = isset($_POST['ciaenvia']) ? ($_POST['ciaenvia']) : "";
    $ciarecibe = isset($_POST['ciarecibe']) ? ($_POST['ciarecibe']) : "";
    $noimp = (isset($_POST['noimpr'])) ? $_POST['noimpr'] : "0";
    $pid = 0;
    $modelo = (isset($_POST['modelo'])) ? $_POST['modelo'] : "";
    $marca = (isset($_POST['marca'])) ? $_POST['marca'] : "";
    $familia = (isset($_POST['familia'])) ? $_POST['familia'] : "";
    $descrip = (isset($_POST['descrip'])) ? $_POST['descrip'] : "";
    $test = (isset($_POST['test'])) ? $_POST['test'] : "0";
    $campos = (isset($_POST['campos'])) ? $_POST['campos'] : "";
    $ruta = (isset($_POST['ruta'])) ? $_POST['ruta'] : "";
    $tabla = (isset($_POST['tabla'])) ? $_POST['tabla'] : "";
    $where = (isset($_POST['where'])) ? $_POST['where'] : "";
    $order = (isset($_POST['order'])) ? $_POST['order'] : "";
    $json = (isset($_POST['json'])) ? $_POST['json'] : "";
    $alium = (isset($_POST['alium'])) ? $_POST['alium'] : "0";
    $excep = (isset($_POST['excep'])) ? $_POST['excep'] : "";
    $consulta = (isset($_POST['consulta'])) ? $_POST['consulta'] : "0";//0=todo, 1=stock y precio, 2=otros, default=0
    
    $dbcon = connect($db);
    Ejecutar($dbcon, "INSERT INTO procesos_log (proceso, fini, respuesta) values('".$pagin."', NOW(),'410')");   //inserta proceso actual
    $pidlog = ObtDato($dbcon, "SELECT last_insert_id();");                                     //consulta pid de proceso creado

    $respuesta = "410";
    
    try{
        if(strpos(' erp_prestamo anula_reserva_v2 reservar_v2 gcmedidas erp_imp_directa erp_pendiente_del erp_pendiente t_pedido ob_puntos filas_entrega_add t_verific_stock verificar codigos anula_reserva reservar verificardet orden_fact app_anulaboleta app_creaboleta ws_dp app_cxcbarra reclip t_erp_taller t_taller_erp ', $pagin) > 0){
            //include('conn.php');
            

            /**elimina la cola de procesos viejos */
            Ejecutar($dbcon, "DELETE FROM procesos WHERE fini < DATE_SUB(NOW(), INTERVAL 3 DAY);");
        
            Ejecutar($dbcon, "INSERT INTO procesos (proceso, fini, respuesta) values('".$pagin."', NOW(),'410')");   //inserta proceso actual
            $pid = ObtDato($dbcon, "SELECT last_insert_id();");                                     //consulta pid de proceso creado
                                                                                                    // consulta si hay procesos activos
            $pro = ObtDato($dbcon, "SELECT count(*)cont FROM procesos where estado='1' AND fini > DATE_SUB(NOW(), INTERVAL 60 SECOND);");

            $num = 60;                  //se prepara para consultar durante los segundos
            if($pro > 1) $num = 0;      //si hay procesos activos pone los segundos en 0

            while ($num < 60){          //se ejecuta mientras no se acaben los segundos

                $sqlt = $dbcon->prepare("LOCK TABLES procesos_inst i read, procesos p write;"); //bloquea la tabla 
                $sqlt->execute();                

                //consulta si hay alguna instancia disponible, que no se uso en los ultimos 60 segundos
                //si no hay instancia disponible, espera 1 segundo y vuelve a consultar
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
                $sqlt = $dbcon->prepare("UNLOCK TABLES;");//Desbloquea la tabla
                $sqlt->execute();
            } 
        }
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo "[".json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'))."]";
    }
    /**/
    $tipojson = "";
    switch ($pagin){
        case "gcmedidas":
            include("ERP/gcmedidas.php");
            break;
        case "filas_entrega_add":
            include('filas/filas_entrega_add.php');
            break;
        case "erp_prestamo":
            $tipojson = "prestamo";
            include('ERP/erp_pendiente.php');
            break;
        case "erp_pendiente":
            $tipojson = "pendiente";
            include('ERP/erp_pendiente.php');
            break;
        case "erp_imp_directa":
            $tipojson = "imp_directa";
            include('ERP/erp_pendiente.php');
            break;
        case "erp_pendiente_del":
            include('ERP/erp_pendiente_del.php');
            break;
        case "relaciones":
            include('relacionesN5.php');
            break;
        case "t_verific_stock":
            include('taller/verific_stock.php');
            break;
        case "versiones":
            include('versiones.php');
            break;
        case "t_erp_taller":
            include('taller/erp_taller.php');
            break;
        case "t_pedido":
            include('taller/taller_erp.php');
            break;
        case "eliminar":
            include('eliminar_sku.php');
            break;
        case "reclip":
            include('reclip.php');
            break;
        case "series": 
            include('series.php');
            break;
        case "app_cxcbarra": 
            include('app_cxcbarra.php');
            break;
        case "botarticulos": 
            include('bot/articulos.php');
            break;
        case "botmotores": 
            include('bot/motores.php');
            break;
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
        case "reservar_v2": 
            include('reservar_v2.php');
            break;
        case "anula_reserva": 
            include('anula_reserva.php');
            break;
        case "anula_reserva_v2": 
            include('anula_reserva_v2.php');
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
            //echo "verificardet";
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
        case "ob_puntos":
            include('ws_puntos.php');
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
        case "descuento":
            include('descuentos3.php');
            break;
        case "garantias":
            include('garantias.php');
            break;
        case "sendsms":
            include('sendsms.php');
            break;
        default:
            header('HTTP/1.1 405 Method Not Allowed');
            echo json_encode(array('code' => '405', 'message'=>'Method Not Allowed'));
    }
    //finalizado el proceso en cola, lo quita para que continue el proximo
    if($pid > 0) {
        //Ejecutar($dbcon, "UPDATE procesos SET estado='0', ffin=NOW(), respuesta='".$respuesta."' WHERE pid=".$pid."");
        $sql = $dbcon->prepare("UPDATE procesos SET estado='0', ffin=NOW(), respuesta=:RESPUESTA WHERE pid=:PID");
        $sql->bindValue(':RESPUESTA', $respuesta);
        $sql->bindValue(':PID', $pid);
        $sql->execute();        
    }

    $sqll = $dbcon->prepare("UPDATE procesos_log SET estado='0', ffin=NOW(), respuesta=:RESPUESTA WHERE pid=:PID");
        $sqll->bindValue(':RESPUESTA', $respuesta);
        $sqll->bindValue(':PID', $pidlog);
        $sqll->execute();

    unset($dbcon);

}else{
    header('HTTP/1.1 405 Not Allowed');
    echo json_encode(array('Error de licenciamiento'=>'Key no valido - key: '.$key));
    exit;
}
?>