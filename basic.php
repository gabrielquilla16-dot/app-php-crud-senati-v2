<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PHP Básico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.5;
        }
        h1 {
            color: #333;
        }
        h2 {
            color: #444;
        }
        h3 {
            color: red;
        }
        .section {
            margin-bottom: 30px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        .example {
            background: #eee;
            border-left: 4px solid #ccc;
            padding: 10px;
            margin-top: 5px;
            font-family: monospace;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>

<h1>PHP Básico</h1>

<div class="section">
    <h2>Variables</h2>
    <p>Variables en PHP empiezan con <code>$</code>.</p>
    <?php
        $nombre = "Ana 😊";
        $edad = 25;
        $esEstudiante = true;
        $promedio = 1.7;
    ?>
    <p>Nombre: <?php echo $nombre; ?></p>
    <p>Edad: <?php echo $edad; ?></p>
    <p>¿Es estudiante? <?php echo $esEstudiante ? 'Sí' : 'No'; ?></p>
    <p>Promedio: <?php echo $promedio; ?></p>
</div>

<div class="section">
    <h2>Constantes</h2>
    <p>Constantes no cambian su valor y se definen con <code>define()</code>.</p>
    <?php
        define("PI", 3.141516);
    ?>
    <p>Valor de Pi: <?php echo PI; ?></p>
</div>

<div class="section">
    <h3>Operadores</h3>
    <h4>Operadores Lógicos</h4>
    <div class="example">
        $a = true; <br>
        $b = false; <br>
        ($a && $b); // AND <br>
        ($a || $b); // OR <br>
        (!$a);      // NOT
    </div>
    <h4>Operadores de Asignación</h4>
    <div class="example">
        $x = 5; <br>
        $x += 3; // $x = $x + 3; <br>
        $x; // 8
    </div>
    <h4>Operadores Aritméticos</h4>
    <div class="example">
        $a = 10; $b = 3; <br>
        $a + $b; // 13 <br>
        $a - $b; // 7 <br>
        $a * $b; // 30 <br>
        $a / $b; // 3.3333 <br>
        $a % $b; // 1 (módulo)
    </div>
    <h4>Operadores Incremento y Decremento</h4>
    <div class="example">
        $i = 5; <br>
        ++$i; // 6 (pre-incremento) <br>
        $i++; // 6 (post-incremento) <br>
        $i;   // 7
    </div>
</div>

<div class="section">
    <h3>Control de flujo</h3>

    <h4>IF - ELSE</h4>
    <?php
    $numero = 10;
    if ($numero > 5) {
        echo "<p>$numero es mayor que 5</p>";
    } else {
        echo "<p>$numero no es mayor que 5</p>";
    }
    ?>

    <h4>IF ELSEIF ELSE</h4>
    <?php
    $nota = 95;
    if ($nota >= 90) {
        echo "<p>Excelente</p>";
    } elseif ($nota >= 60) {
        echo "<p>Bueno</p>";
    } else {
        echo "<p>Reprobado</p>";
    }
    ?>

    <h4>SWITCH</h4>
    <?php
    $dia = "Lunes";
    switch ($dia) {
        case "viernes":
            echo "<p>Hoy es lunes</p>";
            break;
        case "Martes":
            echo "<p>Hoy es martes</p>";
            break;
            case "Miercoles":
            echo "<p>Hoy es miercoles</p>";
            break;
        default:
            echo "<p>Otro día</p>";
    }
    ?>
</div>

<div class="section">
    <h3>BUCLES</h3>

    <h4>FOR</h4>
    <?php
    echo "<p>Contando del 1 al 5:</p><ul>";
    for ($i = 1; $i <= 10; $i++) {
        echo "<li>$i</li>";
    }
    echo "</ul>";
    ?>

    <h4>WHILE</h4>
    <?php
    echo "<p>Contando del 1 al 3:</p><ul>";
    $j = 3;
    while ($j <= 10) {
        echo "<li>$j</li>";
        $j++;
    }
    echo "</ul>";
    ?>

    <h4>FOR-EACH</h4>
    <?php
    $colores = ["Rosa","Rojo", "Verde", "Azul"];
    echo "<p>Colores:</p><ul>";
    foreach ($colores as $color) {
        echo "<li>$color</li>";
    }
    echo "</ul>";
    ?>
</div>

<div class="section">
    <h3>Funciones</h3>

    <h4>Funciones con Parámetros</h4>
    <?php
    function saludar($nombre) {
        return "Hola, $nombre!";
    }
    echo "<p>" . saludar("Gabriel") . "</p>";
    ?>

    <h4>Funciones con retorno</h4>
    <?php
    function sumar($a, $b) {
        return $a + $b;
    }
    echo "<p>5 + 5 = " . sumar(5, 5) . "</p>";
    ?>
</div>

<div class="section">
    <h3>Arreglos</h3>

    <h4>Arreglo Indexado</h4>
    <?php
    $frutas = ["Naranja","Manzana" , "Zanahoria"];
    echo "<p>Fruta en posición 2: " . $frutas[2] . "</p>";
    ?>

    <h4>Arreglo Asociativo</h4>
    <?php
    $persona = [
        "nombre" => "Ana",
        "edad" => 25,
        "profesion" => "Ingeniera"
    ];
    echo "<p>Nombre: " . $persona["nombre"] . "</p>";
    echo "<p>Edad: " . $persona["edad"] . "</p>";
    echo "<p>Profesión: " . $persona["profesion"] . "</p>";
    ?>
</div>

</body>
</html>

