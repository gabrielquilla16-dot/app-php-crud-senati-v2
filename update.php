<?php
require 'config/db.php';
require 'includes/funciones.php';
include 'includes/header.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET['id_producto'])) {
    echo "No se recibió el ID del producto";
    exit;
}

$id_producto = $_GET['id_producto'];

// Obtener producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
$stmt->execute([$id_producto]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    echo "Producto no encontrado";
    exit;
}

// Obtener marcas y categorías
$marcas = obtenerMarcas($pdo);
$categorias = obtenerCategorias($pdo);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_marca = $_POST['id_marca'];
    $id_categoria = $_POST['id_categoria'];

    $stmt = $pdo->prepare("
        UPDATE productos 
        SET nombre=?, descripcion=?, precio=?, stock=?, id_marca=?, id_categoria=? 
        WHERE id_producto=?
    ");
    $stmt->execute([$nombre, $descripcion, $precio, $stock, $id_marca, $id_categoria, $id_producto]);

    // Redirigir al index para ver los cambios
    header("Location: index.php");
    exit;
}
?>

<h2>Actualizar Producto</h2>

<form method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']); ?>" required><br>

    <label>Descripción</label>
    <input type="text" name="descripcion" value="<?= htmlspecialchars($producto['descripcion']); ?>" required><br>

    <label>Precio</label>
    <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($producto['precio']); ?>" required><br>

    <label>Stock</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($producto['stock']); ?>" required><br>

    <label>Marca</label>
    <select name="id_marca" required>
        <?php foreach($marcas as $marca): ?>
            <option value="<?= $marca['id_marca']; ?>" <?= $marca['id_marca'] == $producto['id_marca'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($marca['nombre']); ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Categoría</label>
    <select name="id_categoria" required>
        <?php foreach($categorias as $cat): ?>
            <option value="<?= $cat['id_categoria']; ?>" <?= $cat['id_categoria'] == $producto['id_categoria'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($cat['nombre']); ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Actualizar</button>
</form>

<?php include 'includes/footer.php'; ?>
