<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    <h1>PHP Básico</h1>
    <hr>
    <section>
        <h2>Variables</h2>
        <?php
            // Declaración de variables
            $nombre = "Gabriel"; // Nombre
            //String nombre = "Gabriel"; // JAVA
            //nombre = "Gabriel"; // Python
            echo "Nombre: " .$nombre ."<br>";
            $flotante = 10.5; // Flotante
            $cadena = "Hola, Mundo!"; // Cadena de texto
            $booleano = true; // Booleano
            $edad = 18; // Entero
            echo "edad:" .$edad ."<br>";

             $estudiante = true; // Entero
            echo "Es estudiante?:" .$estudiante ."<br>";

             $talla = 1.74; // Entero
            echo "Talla:" .$talla ."<br>";
            // Mostrar variables
            echo "<p>Entero: $entero</p>";
            echo "<p>Flotante: $flotante</p>";
            echo "<p>Cadena: $cadena</p>";
            echo "<p>Booleano: " . ($booleano ? 'true' : 'false') . "</p>";
        ?>

    </section>
    <hr>
    <section>
        <h2>Control de flujo</h2>
        <?php
            $hora = "14:15";
            date_default_timezone_set('America/Guayaquil'); // zona horaria de Ecuador
            $hora_actual = date("H:i:S"); // formato 24 horas
            echo "La hora actual en Ecuador es: $horaactual<br>";
                  if ($hora >= $hora_salida) {
            echo "Ya es hora de salida 😄";
        } else {
            echo "Aún falta para la salida ⏰";
        }
    ?>
</section>
<?php
            date_default_timezone_set('America/Guayaquil'); // zona horaria de Ecuador
            $hora_actual = date("H:i:S"); // formato 24 horas

                echo "<p>Buenos días</p>";
                echo "<p>Buenas tardes</p>";
                echo "<p>Buenas noches</p>";
            $a = 10;
            $b = 5;

            $suma = $a + $b;
            $resta = $a - $b;
            $multiplicacion = $a * $b;
            $division = $a / $b;
            $modulo = $a % $b;

            echo "<p>Suma: $suma</p>";
            echo "<p>Resta: $resta</p>";
            echo "<p>Multiplicación: $multiplicacion</p>";
            echo "<p>División: $division</p>";
            echo "<p>Módulo: $modulo</p>";
        ?>
    </section>
</body>
</html>