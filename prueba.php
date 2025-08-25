<?php

require 'vendor/autoload.php';
//echo extension_loaded("mongodb") ? "loaded\n" : "not loaded\n";

$client = new MongoDB\Client("mongodb://localhost:27017");
$dbpruebas = $client->miBaseDeDatos;
$usuarios = $dbpruebas->Usuarios;

// Todos los documentos de la colección
$cursor = $usuarios->find()->toArray();

// Recorre el array de documentos
foreach ($cursor as $usuario){
 print_r($usuario);
}
   echo "Conexion exitosa"; //porque no hubo excepciones

?>