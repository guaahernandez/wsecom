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

    //enviar correo
    enviaCorreo('','alvaro.hernandez@laguaca.cr','','',$METODO_, '', $ERROR_.'<br>'.$SQL_);

    $sql = $CNN->prepare("insert into applog (metodo, fecha, error, _sql) values(:METODO, NOW(), :ERROR, :SQL)");
    $sql->bindValue(':METODO', $METODO_);
    $sql->bindValue(':ERROR', $ERROR_);
    $sql->bindValue(':SQL', $SQL_);
    return($sql->execute());

}

function SalvaBit($METODO_, $DATOS_, $CNN){

    $sql = $CNN->prepare("insert into `applog_bit` (`metodo`, `fecha`, `datos`) values (:METODO, NOW(), :DATOS);");
    $sql->bindValue(':METODO', $METODO_);
    $sql->bindValue(':DATOS', $DATOS_);
    return($sql->execute());

}

function enviaCorreo($from, $to, $cc, $bcc, $subject, $text, $html){
    $efrom = ($from != '') ? $from : 'NoResponder <noresponder@laguacamaya.cr>'; //'' es por defecto


//datos a enviar
    $data = array("from" => $efrom, "to" => $to, "cc" => $cc, "bcc" => $bcc, "subject" => $subject, "html" => $html, "text" => $text, "key" => "test2021");
    //url contra la que atacamos
    //$ch = curl_init("http://ws.laguacamaya.cr:13565/sendmail/send_att.php");
    $ch = curl_init("http://localhost/sendmail/");
    //a true, obtendremos una respuesta de la url, en otro caso, 
    //true si es correcto, false si no lo es
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //establecemos el verbo http que queremos utilizar para la petición
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //enviamos el array data
    curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($data));
    //obtenemos la respuesta
    $json = curl_exec($ch);
    // Se cierra el recurso CURL y se liberan los recursos del sistema
    //echo $json;
    curl_close($ch);  
}

/**
 * Convierte caracteres especiales en una cadena a sus correspondientes entidades HTML.
 *
 * @param string $val_ La cadena de entrada a convertir.
 * @param bool $CambiaComillasDobles Opcional. Si es true, las comillas dobles (") se reemplazan con ' Pulg.'. 
 *                                   Si es false, las comillas dobles se escapan con una barra invertida (\"). El valor predeterminado es true.
 * @return string La cadena convertida con caracteres especiales reemplazados por entidades HTML.
 */
function clstr($val_, $CambiaComillasDobles = true){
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
    if($CambiaComillasDobles){
        $val_ = str_replace('"', ' Pulg.', $val_);        
    }else{
       $val_ = str_replace('"', '\"', $val_);
    }
    $val_ = str_replace('°', '&#176;', $val_);
    $val_ = str_replace('×', '&#215;', $val_);
    $val_ = str_replace('•', '&#8226;', $val_);
    $val_ = str_replace('¡', '&#161;', $val_);
    $val_ = str_replace('¼', '&#188;', $val_);
    $val_ = str_replace('½', '&#189;', $val_);
    $val_ = str_replace('¾', '&#190;', $val_);
    
    return $val_;
}

/**
 * Ejecuta una consulta SQL dada y devuelve el resultado como un array asociativo.
 *
 * @param PDO $con El objeto de conexión PDO.
 * @param string $s La cadena de consulta SQL a ejecutar.
 * @return array|null El conjunto de resultados como un array asociativo, o null si no se encuentran filas.
 * @throws Exception Si hay un error al ejecutar la consulta.
 */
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

/**
 * Envía un mensaje SMS utilizando la API de Kolbi.
 *
 * @param string $telefono El número de teléfono del destinatario.
 * @param string $mensaje El contenido del mensaje a enviar.
 * @param int $campaña El ID de la campaña de SMS.
 * @param string $autoriz La autorización en formato Base64 para la autenticación de la API.
 *
 * @return string La respuesta de la API de Kolbi en formato JSON.
 *
 * Ejemplo de uso:
 * ```php
 * $telefono = '1234567890';
 * $mensaje = 'Hola, este es un mensaje de prueba.';
 * $campaña = 1;
 * $autoriz = base64_encode('usuario:contraseña');
 * $respuesta = send_sms($telefono, $mensaje, $campaña, $autoriz);
 * echo $respuesta;
 * ```
 */
function send_sms($telefono, $mensaje, $campaña, $autoriz){
    $curl = curl_init();
    // echo "Telefono: ".$telefono."\n";
    // echo "Mensaje: ".$mensaje."\n";
    // echo "Campaña: ".$campaña."\n";
    // echo "Autorización: ".$autoriz."\n";

    curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://sms.kolbi.cr/api/v1/rest/mensaje/enviar',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
    "idCampana": '.$campaña.',
    "destinatarios": [
        {
        "cliente": "'.$telefono.'",
        "parametros": [
            '.$mensaje.'
        ]
        }
    ]
    }',
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Authorization: Basic '.$autoriz.''
    ),
    ));
    
    //$response = '{"correlator":"49965125","resultCode":0}';
    $response = curl_exec($curl);

    curl_close($curl);
    //echo $response;
    return $response;
};

// Función para obtener valores de $_POST o $_GET con un valor predeterminado
function getRequestParam($param, $default = '') {
    return isset($_POST[$param]) ? $_POST[$param] : (isset($_GET[$param]) ? $_GET[$param] : $default);
}

function corregirErroresJSON($jsonString) {
    // Reemplazar caracteres de control inválidos
    $jsonString = preg_replace('/[\x00-\x1F\x7F]/', '', $jsonString);

    // Corregir comillas dobles no escapadas
    $jsonString = preg_replace('/(?<!\\\\)"/', '\"', $jsonString);

    return $jsonString;
}

function acentos($string)
{

    $string = trim($string);

    $string = str_replace(
        array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
        array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
        $string
    );

    $string = str_replace(
        array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
        array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
        $string
    );

    $string = str_replace(
        array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
        array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
        $string
    );

    $string = str_replace(
        array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
        array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
        $string
    );

    $string = str_replace(
        array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
        array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
        $string
    );

    $string = str_replace(
        array('ñ', 'Ñ', 'ç', 'Ç'),
        array('n', 'N', 'c', 'C',),
        $string
    );

    

    return $string;
}

?>