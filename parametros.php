<?php

header('Content-type: application/json');

//conn2.php contiene la funcion connect($db) y ObtDato($dbcon, $sql) en pruebas
include('conn.php');
//conn.php contiene la funcion connect($db) y ObtDato($dbcon, $sql) en produccion
//include('conn.php'); // contiene $db, $ip_apache_harbour
$dbcon = connect($db);

$dirpruebas = 0;//ObtDato($dbcon, "SELECT dato FROM parametros where nombre = 'enpruebas';");

$enlinea = ObtDato($dbcon, "SELECT dato FROM parametros where nombre = 'enlinea';");
if($enlinea == '0'){
    header('HTTP/1.1 405 Not Allowed');
    echo json_encode(array('code'=>'405', 'message'=>'Servicio fuera de línea'));
    exit;
}

?>