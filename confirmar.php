<?php
//include('conn.php');

$referencia = isset($_POST['referencia']) ? ($_POST['referencia']) : '';
$autorizacion = isset($_POST['autorizacion']) ? ($_POST['autorizacion']) : '';
$tarjeta = isset($_POST['tarjeta']) ? ($_POST['tarjeta']) : '';
$terminal = isset($_POST['terminal']) ? ($_POST['terminal']) : '';

$sqlbase="update reserva_enc set estado = 'CO'
, pago = :pago00
, referencia = :referencia00
, autorizacion = :autorizacion00
, tarjeta = :tarjeta00
, terminal = :terminal00
where pedido = :pedido";

$dbcon = connect($db);

$idioma = $dbcon->prepare("SET lc_time_names = 'es_ES';");
$idioma->execute();

$sql = $dbcon->prepare($sqlbase);
$sql->bindParam(':pago00', $datospago);
$sql->bindParam(':pedido', $pedido);
$sql->bindParam(':referencia00', $referencia);
$sql->bindParam(':autorizacion00', $autorizacion);
$sql->bindParam(':tarjeta00', $tarjeta);
$sql->bindParam(':terminal00', $terminal);


   try{
        $sql->execute();
       
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('code'=>'500', 'message'=>$e->getMessage()));
        unset($sql); unset($dbcon);
        exit();
    }
	
	
    header('HTTP/1.1 200 OK');

    echo '[{ "code": "200","pedido": "'.$pedido.'" }]';

    unset($sql); unset($dbcon);
    exit();
	

?>