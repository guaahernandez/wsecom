<?php

header('Content-type: application/json');

if($codigos == ''){
    header('HTTP/1.1 404 No Found');
    echo json_encode(array('No Content'=>'204'));
    exit();
}
/*Se genera un token que funciona como sesion*/
$token = substr(md5(round(microtime(true) * 1000)),1,10);

include('conn.php');
$dbcon = connect($db);
/* agregamos la cedula a la bd */
$insert = "replace into wscodigos(skey, codigos, token) values ('".$key."', '".$codigos."','".$token."');";
$sql = $dbcon->prepare($insert);
$sql->execute();

/* sacamos los niveles de la bd */
$sql = $dbcon->prepare("SELECT codigo, sum(stock)stock FROM wscodigos where skey='".$key."' and estado = 1 and token = '".$token."' group by codigo;");

/* script para borrar */
$delete = "delete from wscodigos where skey = '".$key."' and token='".$token."';";
$del = $dbcon->prepare($delete);

$num = 0;

while ($num < 60){
	
	$sql->execute();
	
	if ($sql->rowCount() > 0){
		header('HTTP/1.1 200 OK');
		echo json_encode( $sql->fetchALL(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);
		
		$del->execute();
		
		exit();
	}else{
		usleep(1000000);
		$num += 1;	
	}
	
}
	
$del->execute();
header('HTTP/1.1 404 No Found');
echo json_encode(array('No Content'=>'204'));

?>