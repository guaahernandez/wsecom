<?php

include("tools.php");
include("parametros.php");
header('Content-type: application/json');
set_time_limit(60);

$key = getRequestParam('key');

$keys = [
    'tester2024',
    'test2021',
    '76fbd75f96a01e779354f84f233ac550', // EX2
    'cd3dc8b6cffb41e4163dcbd857ca87da', // SPIDER
    '6d7ee0d995ce1a025ca92ea235db6853', // BOT2023
    'abeca24bb5ade915abe625d4b5ecd59f', // APPro
    'APPro2024*',                       // APPro
    'f48de3c3e4446ea6ee5ff8512e06e4d3'  // bigshotapps.com
];

$autoanula = 0;

//ip del servidor apache con mod_harbour al que consulta
$ip_apache_harbour = '10.0.1.151';
$ip_apache_harbour81 = '10.0.1.151:84';
//$ip_apache_harbour = '10.0.5.40';
//echo $ip_apache_harbour;

if(in_array($key, $keys)){    
    /* utilizar la variable que nos viene o establecerla nosotros */
    //sucursal=S-05&destino=E&estado=3&tiquete=E-199&factura=5646&monto=500&tipodoc=V&codtrans=49
    $pagin = getRequestParam('metodo', '');
    $sucursal = getRequestParam('sucursal', '');
    $destino = getRequestParam('destino', '');
    $estado = getRequestParam('estado', '');
    $tiquete = getRequestParam('tiquete', '');
    $factura = getRequestParam('factura', '');
    $monto = getRequestParam('monto', 0);
    $tipodoc = getRequestParam('tipodoc', '');
    $codtrans = getRequestParam('codtrans', 0);
    $compa = getRequestParam('compa', 1);
    $saltar = getRequestParam('saltar', 0);
    $placa = getRequestParam('placa', '');
    $clase = getRequestParam('clase', '');
    $subca = getRequestParam('subca', '');
    $categ = getRequestParam('categ', '');
    $year = getRequestParam('year', '');
    $marca = getRequestParam('marca', '');
    $codigos = getRequestParam('codigos', '');
    $codigo = getRequestParam('codigo', '');
    $codcliente = getRequestParam('codcliente', '');
    $fecha = getRequestParam('fecha', '');
    $pedido = getRequestParam('pedido', '');
    $status = getRequestParam('status', '');
    $control = getRequestParam('control', '');
    $tam_pag = getRequestParam('tam_pag', 50);
    $pagina = getRequestParam('pagina', 1);
    $tampag = getRequestParam('tampag', 50);
    $dpi = getRequestParam('dpi', '');
    $datospago = getRequestParam('datospago', '');
    $boleta = getRequestParam('boleta', '');
    $cia = getRequestParam('cia', 1);
    $ciaenvia = getRequestParam('ciaenvia', '');
    $ciarecibe = getRequestParam('ciarecibe', '');
    $noimp = getRequestParam('noimpr', '0');
    $pid = 0;
    $modelo = getRequestParam('modelo', '');
    $familia = getRequestParam('familia', '');
    $descrip = getRequestParam('descrip', '');
    $test = getRequestParam('test', '0');
    $campos = getRequestParam('campos', '');
    $ruta = getRequestParam('ruta', '');
    $tabla = getRequestParam('tabla', '');
    $where = getRequestParam('where', '');
    $order = getRequestParam('order', '');
    $json = getRequestParam('json', '');
    $alium = getRequestParam('alium', '0');
    $excep = getRequestParam('excep', '');
    $consulta = getRequestParam('consulta', '0');
    
    $dbcon = connect($db);
    Ejecutar($dbcon, "INSERT INTO procesos_log (proceso, fini, respuesta) values('".$pagin."', NOW(),'410')");   //inserta proceso actual
    $pidlog = ObtDato($dbcon, "SELECT last_insert_id();");                                     //consulta pid de proceso creado

    $respuesta = "410";
    
    try{
        if(strpos(' erp_guacaservice erp_desbloquear erp_prestamo anula_reserva_v2 reservar_v2 gcmedidas erp_imp_directa erp_pendiente_del erp_pendiente t_pedido ob_puntos filas_entrega_add t_verific_stock verificar codigos anula_reserva reservar verificardet orden_fact app_anulaboleta app_creaboleta ws_dp app_cxcbarra reclip t_erp_taller t_taller_erp ', $pagin) > 0){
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
        case "erp_guacaservice":
            $tipojson = "guacaservice";
            include('ERP/erp_pendiente.php');
            break;
        case "erp_desbloquear":
            include('ERP/erp_desbloquear.php');
            break;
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
        case "erp_pendiente_v2": /**para probar el envio post */
            $tipojson = "pendiente";
            include('ERP/erp_pendiente_v2.php');
            break;
        case "erp_pendiente":
            $tipojson = "pendiente";
            include('ERP/erp_pendiente.php');
            break;
        case "erp_imp_directa":
            $tipojson = "imp_directa";
            include('ERP/erp_pendiente_v2.php');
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
        if($pagin == 'app_cxcbarra' && $respuesta == '204'){
            $sql = $dbcon->prepare("DELETE FROM procesos WHERE pid=:PID");
            $sql->bindValue(':PID', $pid);
            $sql->execute();
        }else{
            $sql = $dbcon->prepare("UPDATE procesos SET estado='0', ffin=NOW(), respuesta=:RESPUESTA WHERE pid=:PID");
            $sql->bindValue(':RESPUESTA', $respuesta);
            $sql->bindValue(':PID', $pid);
            $sql->execute();       
            
            $sqll = $dbcon->prepare("UPDATE procesos_log SET estado='0', ffin=NOW(), respuesta=:RESPUESTA WHERE pid=:PID");
            $sqll->bindValue(':RESPUESTA', $respuesta);
            $sqll->bindValue(':PID', $pidlog);
            $sqll->execute();
        }        
    }
    unset($dbcon);
}else{
    header('HTTP/1.1 405 Not Allowed');
    echo json_encode(array('Error de licenciamiento'=>'Key no valido - key: '.$key));
    exit;
}
?>