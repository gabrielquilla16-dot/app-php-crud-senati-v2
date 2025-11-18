<?php
session_start();
require 'config/db.php';
include 'includes/header.php';


if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    //var_dump("entro en el if");
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("select * from usuarios where usuario = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && $password == $usuario['password']) {

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = 'Gaby';
        $_SESSION['rol'] = $usuario['rol'];

        header('Location: index.php');
        echo "Excelente Ingresaste con Exito.👌";
    } else {
        echo "Usuario o Contraseña Incorrecta. 👍";
    }
}
?>
<h2> Iniciar 👍 </h2>
<form method="POST">
    <div class="mb-3">
        <label for="correo"
            class="form-label">Correo</label>
        <input type="email"
            class="form-control"
            id="correo"
            name="correo">
    </div>

    <div class="mb-3">
        <label for="Password"
            class="form-label">Contraseña</label>
        <input type="password"
            class="form-control"
            id="password"
            name="password">
    </div>

    <button type="submit" class="btn btn-primary">Iniciar 🫃</button>
    <?php
    include 'includes/footer.php'
    ?>