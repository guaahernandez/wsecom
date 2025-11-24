<?php

try {
    // Validación de entrada
    if (empty($pedido) || empty($json) || empty($ruta)) {
        throw new Exception('Parámetros requeridos faltantes: pedido, json o ruta', 400);
    }

    $jsond = base64_decode($json); // Decodifica JSON

    // Inserta en el log
    $sqlinsert = "INSERT INTO taller.json_log (documento, json, fc, test) VALUES (:pedido, :json, NOW(), :test)";
    $sqlt = $dbcon->prepare($sqlinsert);
    $sqlt->bindParam(':pedido', $pedido);
    $sqlt->bindParam(':json', $jsond);
    $sqlt->bindParam(':test', $test);
    $sqlt->execute();

    $pidtra = ObtDato($dbcon, "SELECT last_insert_id();");

    // Envía datos para crear el pedido
    $data = http_build_query([
        'pedido' => $pedido,
        'json' => $json,
        'ruta' => $ruta,
        'ciaenvia' => $ciaenvia,
        'ciarecibe' => $ciarecibe,
        'test' => $test,
        'alium' => $alium,
        'excep' => $excep
    ]);
    $apiUrl = "http://$ip_apache_harbour/ws/tal_erp_taller.prg?$data";

    $curl = curl_init($apiUrl);
    curl_setopt($curl, CURLOPT_ENCODING, "");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    $jsonResponse = curl_exec($curl);

    if (curl_errno($curl)) {
        throw new Exception('Error en la solicitud CURL: ' . curl_error($curl), 500);
    }

    $info = json_decode($jsonResponse, true);
    echo $jsonResponse;

    // Actualiza el log con la respuesta
    $sqlupdate = "UPDATE taller.json_log SET respuesta = :json WHERE ind = :pidtra";
    $sqlr = $dbcon->prepare($sqlupdate);
    $sqlr->bindParam(':json', $jsonResponse);
    $sqlr->bindParam(':pidtra', $pidtra);
    $sqlr->execute();

    $respuesta = "200";

} catch (Exception $e) {
    $code = $e->getCode() ?: 500;
    header("HTTP/1.1 $code " . ($code == 500 ? "Internal Server Error" : "Bad Request"));
    echo json_encode([
        'code' => $code,
        'message' => $e->getMessage(),
        'sql' => isset($sqlinsert) ? substr($sqlinsert, 0, 50) . '...' : ''
    ]);
    SalvaError('erp_taller.php', $e->getMessage(), $sqlinsert ?? '', $dbcon);
}
?>