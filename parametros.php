<?php

header('Content-type: application/json');

include('conn.php');
$dbcon = connect($db);

$dirpruebas = 0;//ObtDato($dbcon, "SELECT dato FROM parametros where nombre = 'enpruebas';");

$enlinea = ObtDato($dbcon, "SELECT dato FROM parametros where nombre = 'enlinea';");
if($enlinea == '0'){
    header('HTTP/1.1 405 Not Allowed');
    echo json_encode(array('code'=>'405', 'message'=>'Servicio fuera de linea'));
    exit;
}

?>