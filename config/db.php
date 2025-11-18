<?php 
$host = "localhost";
$dbname = "php_crud";
$username = "root";
$password = "";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Configurar el modo de error de PDO a excepción
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Conexión exitosa......";
    // echo "Conexión exitosa a la base de datos.";
} catch (PDOException $e) {
    echo "Error de conectarte a la db: " . $e->getMessage();
}
         
        ?>