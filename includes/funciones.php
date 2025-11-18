<?php 

function obtenerCategorias($pdo){
    $stmt = $pdo->query("SELECT* from categorias");
    return $stmt-> fetchALL(PDO::FETCH_ASSOC);
}

function obtenerMarcas($pdo){
    $stmt = $pdo->query("SELECT* from marcas");
    return $stmt-> fetchALL(PDO::FETCH_ASSOC);
}

?>