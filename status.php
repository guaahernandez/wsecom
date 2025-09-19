
<?php

    //include('conn.php');
    $dbcon = connect($db);

    $strsql = "SELECT e.`pedido`,e.`cedula`, e.`nombre`, d.`codigo`, d.`descripcion`, r.`cia_res`, r.`cant_res`, c1.`desc_trasa` destino, 
    c2.`desc_trasa` factura, p.`html`, p.`detalle`, e.`correo`, r.adaiasal
    , concat('http://ws.laguacamaya.cr:13569/imagenes/',u.`direccion`)imagen
    , d.`precio`, (d.`precio`*(d.iva/100)) as 'iva'
    FROM ordenes_enc e
    INNER JOIN `ordenes_det` d ON d.`pedido`=e.`pedido`
    INNER JOIN `reserva_det` r ON r.`pedido`=d.`pedido` AND r.`codigo`=d.`codigo`
    INNER JOIN cias c1 ON c1.`codigo`=e.`sucursal`
    INNER JOIN cias c2 ON c2.`codigo`=r.`cia_res`
    LEFT JOIN `imagenes_url` u ON u.`codigo`=d.`codigo` AND u.`posicion`=1
    CROSS JOIN plantillas p ON p.`nombre`='status3'    
    WHERE e.pedido= '".$pedido."' and r.adaiasal='".$control."';";

    //echo $strsql;

    $sql = $dbcon->prepare($strsql);
    //$sql->bindValue(':PEDIDO', $_GET["pedido"]);
    try{
        $sql->execute();
        $datos = $sql->fetch();	
        $pedido = $datos['pedido'];
        $nombre = $datos['nombre'];
        $destin = $datos['destino'];
        $correo = "alhcastro@gmail.com";// $datos['correo'];
        $html = $datos['html'];
        $detalle = $datos['detalle'];
        
        $html = str_replace("_nombre_",$nombre,$html);
        $html = str_replace("_destin_",$destin,$html);
        $html = str_replace("_pedido_",$pedido,$html);
        $html = str_replace("_STATUS_",$status,$html);
        
        $Sub = 0;
        $Iva = 0;
        
        foreach ($dbcon->query($strsql) as $row) {
            $html = str_replace("_tr_","$detalle",$html);
            $html = str_replace("_codigo_",$row["codigo"],$html); 
            $html = str_replace("_descripcion_",$row["descripcion"],$html); 
            $html = str_replace("_cant_res_",$row["cant_res"],$html);
            $html = str_replace("_factura_",$row["factura"],$html);
            $html = str_replace("_control_",$row["adaiasal"],$html);
            $html = str_replace("_precio_",number_format($row["precio"]*$row["cant_res"],2),$html);
            $html = str_replace("_direccion_",$row["imagen"],$html);
            $Sub += $row["precio"]*$row["cant_res"];
            $Iva += $row["iva"]*$row["cant_res"];
        }
        
        $html = str_replace("_subtotal_", number_format($Sub,2), $html);
        $html = str_replace("_iva_", number_format($Iva,2), $html);
        $html = str_replace("_total_", number_format($Sub + $Iva,2), $html);
        
        $html = str_replace("_tr_","",$html);
        
        
        //datos a enviar
        $data = array("subject" => "Status Pedido #".$pedido, "to" => $correo, "html" => $html);
        //url 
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
        curl_close($ch);   
        
        
    }catch(Exception $e){
        echo $e->getMessage();
    }
?>


  