<?php

if(session_status() == PHP_SESSION_NONE){
  session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> CRU PHP Gaby</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="index.php">CRUD.PHP</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Features</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Pricing</a>
              </li>
              <li class="nav-item">
                <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
              </li>
            </ul>
          </div>


        <div class="container-fluid">
          <a class="navbar-brand" href="index.php">CRUD.PHP</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
              <?php if (!empty($_SESSION['id_usuario'])):?>
              <li class="nav-item">
                <?php if ($_SESSION['rol']== 'caja' || $_SESSION['rol']== 'administrador'):?>
                <a class="nav-link active" aria-current="page" href="index.php"></a>
                <?php endif ?>
              </li>
              <li class="nav-item">
                <?php if($_SESSION['rol']== 'administrador'):?>
                <a class="nav-link" href="#">Categorias</a>
                <?php endif ?>
              </li>
              <li class="nav-item">
                 <?php if($_SESSION['rol']== 'administrador'):?>
                <a class="nav-link" href="#">Marcas</a>
                <?php endif ?>
              </li>
              <li class="nav-item">
                <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
              </li>
            </ul>
            <?php endif ?>
            
          </div>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="index.php">Productos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Categorias</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Marcas</a>
              </li>
              <li class="nav-item">
                <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
              </li>
            </ul>
          </div>
          <div>
            <ul class="navar-nav">
              <li>
                <div class="pe-2">
                  <?php if(!empty($_SESSION['id_usuario'])):?>
                    <p class="p-0 m-0 small"><?= $_SESSION['nombre']?></p>
                    <small> <?= $_SESSION['rol'] ?></small>
                  <?php endif ?>
                </div>
              </li>
              <li>
                <?php if(!empty($_SESSION['id_usuario'])):?>
                  <a class="nav-link" href="logout.php"> Cerrar Sesión </a>
                  <?php else: ?>
                  <a class="nav-link" href="login.php"> Login.php </a>
                  <?php endif ?>
              </li>
            </ul>
          </div>
        </div>
    </nav>
    <main class="container py-4">