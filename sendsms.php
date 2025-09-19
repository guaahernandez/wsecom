<?php
require_once 'tools.php';
require_once 'conn.php';
$dbcon = connect($db);

$sql = "SELECT CONCAT_WS('|', s.`campana`, s.`autoriz`) FROM camp_sms s WHERE s.id = 2;";

$datos_sms = Obtdato($dbcon, $sql);

$datos_sms = explode("|", $datos_sms);
if($datos_sms[0] != '' and $datos_sms[1] != ''){
    $telefono = $_POST['telefono'];
    $mensaje = '"'.$_POST['mensaje'].'"';
    $campaña = (isset($_POST['campana'])) ? $_POST['campana'] : $datos_sms[0];
    
    $autoriz = $datos_sms[1];//base64_encode('usuario:contraseña');
    //echo $autoriz;
    $respuesta = send_sms($telefono, $mensaje, $campaña, $autoriz);
    echo $respuesta;
}else{
    $respuesta = "No se han configurado los datos de la campaña de SMS.";
    echo "No se han configurado los datos de la campaña de SMS.";
    exit();
}

$sql = "INSERT INTO `camp_sms_log` (`campana`, `telefono`, `mensaje`, `respuesta`)
VALUES ('$campaña', '$telefono', '$mensaje', '$respuesta');";
Ejecutar($dbcon, $sql);
//campaña, telefono, mensaje, respuesta
?>