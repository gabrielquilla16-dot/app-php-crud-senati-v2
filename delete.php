<?php
require 'config/db.php';

if(!isset($GET['id_producto'])){
    header("Location: index.php");
}

$id_producto = $_GET['id_producto'];
$stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
$stmt->execute([$id_producto]);

header("Location: index.php");

exit;
//var_dump($prueba. $nombre);
?>