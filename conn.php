<?php
$db = [
    'host' => 'ws.laguacamaya.cr:13568',
    'username' => 'webservice',
    'password' => 'argcmy@10!',
    'db' => 'tienda' //Cambiar al nombre de tu base de datos
];

/*'host' => '10.0.1.55'*/
//Abrir conexion a la base de datos
  function connect($db)
  {
      try {
          $conn = new PDO("mysql:host={$db['host']};dbname={$db['db']};charset=utf8", $db['username'], $db['password']);
          // set the PDO error mode to exception
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          return $conn;
      } catch (PDOException $exception) {
          exit($exception->getMessage());
      }
  }
 
?>