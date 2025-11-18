<?php
require 'config/db.php';
require 'includes/funciones.php';
include 'includes/header.php';

$marcas = obtenerMarcas($pdo);
$categorias = obtenerCategorias($pdo);

//var_dump("$marcas, $categoria");

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    //var_dump("entro en el if");
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $stock = $_POST['stock'];
    $id_marca = $_POST['id_marca'];
    $id_categoria = $_POST['id_categoria'];


    try {
        $stmt = $pdo->prepare("
        INSERT INTO PRODUCTOS(Nombre, Descripcion, Precio, Stock, id_marca, id_categoria)
        VALUES (?,?,?,?,?,?)
        ");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $id_marca, $id_categoria]);
        
    } catch (PDOException $e) {
        echo "<script>
    Swal.fire({
        title: 'PRODUCTO GUARDADO',
        text: 'Producto Registrado Correctamente',
        icon: 'success'
        confirmButtonText: 'Ok'
    }).then(()=> {
        window.location.href ='index.php';
    });
</script>";
    }
}
?>
<h2> Agregar nuevo producto 👍 </h2>
<form method="POST">
    <div class="mb-3">
        <label for="nombre"
            class="form-label">Nombre</label>
        <input type="text"
            class="form-control"
            id="nombre"
            name="nombre">
    </div>

    <div class="mb-3">
        <label for="descripcion"
            class="form-label">Descripcion</label>
        <input type="text"
            class="form-control"
            id="descripcion"
            name="descripcion">
    </div>

    <div class="mb-3">
        <label for="precio"
            class="form-label">Precio</label>
        <input type="text"
            class="form-control"
            id="precio"
            name="precio">
    </div>

    <div class="mb-3">
        <label for="stock"
            class="form-label">Stock</label>
        <input type="text"
            class="form-control"
            id="stock"
            name="stock">
    </div>
    <div class="mb-3">
        <label for="marcas">Marcas</label>
        <?php
$marcas = [
    ["id_marca" => 1, "nombre" => "HP"],
    ["id_marca" => 2, "nombre" => "Lenovo"],
    ["id_marca" => 3, "nombre" => "Dell"],
    ["id_marca" => 4, "nombre" => "Asus"],
    ["id_marca" => 5, "nombre" => "Apple"],
    ["id_marca" => 6, "nombre" => "Acer"]
];
?>
        <select name="id_marca" class="from-select">
  <option selected>Selecione una marca</option>
  <?php foreach($marcas as $item):?>
  <option value="<?= $item['id_marca'] ?>">
    <?= $item['nombre'] ?>
  </option>
  <?php endforeach ?>
</select>
    </div>

    <div class="mb-3">
        <label for="categorias">Categorias</label>
        <?php
$categorias = [
    ["id_categoria" => 1, "nombre" => "notebooks"],
    ["id_categoria" => 2, "nombre" => "ultrabook"],
    ["id_categoria" => 3, "nombre" => "laptops 2 en 1"],
    ["id_categoria" => 4, "nombre" => "laptops gamer"],
    ["id_categoria" => 5, "nombre" => "chromebooks"]
];
?>
        <select name="id_categoria" class="from-select">
  <option selected>Selecione una categoria</option>
  <?php foreach($categorias as $item):?>
  <option value="<?= $item['id_categoria'] ?>">
    <?= $item['nombre'] ?>
  </option>
  <?php endforeach ?>
</select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>

</form>
<?php
include 'includes/footer.php';
?>