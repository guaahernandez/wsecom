<?php
//$nombre_archivo = 'prueba.txt';
//$contenido = "Añade esto al archivo\n";

function ConvertBase64tofile($nombre_archivo, $contenido){
    // Primero vamos a asegurarnos de que el archivo existe y es escribible.
    if (is_writable($nombre_archivo)) {
        $cont = base64_decode($contenido);
        // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adición.
        // El puntero al archivo está al final del archivo
        // donde irá $contenido cuando usemos fwrite() sobre él.
        if (!$gestor = fopen($nombre_archivo, 'a')) {
             echo "No se puede abrir el archivo ($nombre_archivo)";
             exit;
        }

        // Escribir $contenido a nuestro archivo abierto.
        if (fwrite($gestor, $cont) === FALSE) {
            echo "No se puede escribir en el archivo ($nombre_archivo)";
            exit;
        }

        echo "Éxito, se escribió en el archivo ($nombre_archivo)";

        fclose($gestor);

    } else {
        echo "El archivo $nombre_archivo no es escribible";
    }
}

function ObtDato($CNN, $SQL){
    $sql = $CNN->prepare($SQL);
    $sql->execute();
    $dato = $sql->fetch();
    return($dato[0]);
}

function Ejecutar($CNN, $SQL){
    $sql = $CNN->prepare($SQL);
    return( $sql->execute() );
}

function SalvaError($METODO_, $ERROR_, $SQL_, $CNN){
    $sql = $CNN->prepare("insert into applog (metodo, fecha, error, _sql) values(:METODO, NOW(), :ERROR, :SQL)");
    $sql->bindValue(':METODO', $METODO_);
    $sql->bindValue(':ERROR', $ERROR_);
    $sql->bindValue(':SQL', $SQL_);
    return($sql->execute());
}

function clstr($val_){
    $val_ = str_replace('Á', '&Aacute;', $val_);
    $val_ = str_replace('É', '&Eacute;', $val_);
    $val_ = str_replace('Í', '&Iacute;', $val_);
    $val_ = str_replace('Ó', '&Oacute;', $val_);
    $val_ = str_replace('Ú', '&Uacute;', $val_);
    $val_ = str_replace('Ñ', '&Ntilde;', $val_);
    $val_ = str_replace('á', '&aacute;', $val_);
    $val_ = str_replace('é', '&eacute;', $val_);
    $val_ = str_replace('í', '&iacute;', $val_);
    $val_ = str_replace('ó', '&oacute;', $val_);
    $val_ = str_replace('ú', '&uacute;', $val_);
    $val_ = str_replace('ñ', '&ntilde;', $val_);
    $val_ = str_replace('"', '\"', $val_);
    $val_ = str_replace('°', '&#176;', $val_);
    $val_ = str_replace('×', '&#215;', $val_);
    $val_ = str_replace('•', '&#8226;', $val_);
    $val_ = str_replace('¡', '&#161;', $val_);
    $val_ = str_replace('¼', '&#188;', $val_);
    $val_ = str_replace('½', '&#189;', $val_);
    $val_ = str_replace('¾', '&#190;', $val_);
    
    return $val_;
}

function getdatos($con, $s){
    $sql = $con->prepare($s);
   try{
        $sql->execute();
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('Caught exception: ',  $e->getMessage(), "\n"=>'500'));
        unset($sql);
        exit();
    }
	
    if ($sql->rowCount() > 0){
        $regis = $sql->fetchALL(PDO::FETCH_ASSOC);
    }
    return $regis;
}

?>