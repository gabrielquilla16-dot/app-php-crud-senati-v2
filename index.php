<?php
require 'config/db.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM productos ORDER BY FECHA_CREACION DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
//var_dump($productos);

?>
<h2> Gestion de productos </h2>
<a href="create.php" type="button" class="btn btn-outline-success"> 😁NUEVO PRODUCTO</a>

<table class="table table-hover ">
    <thead>
        <tr>
            <td scope="col">#</td>
            <td scope="col">Nombre</td>
            <td scope="col">Descripcion</td>
            <td scope="col">Precio</td>
            <td scope="col">Stock</td>
            <td scope="col">Opciones</td>

            <div class="display: flex;">
                <a href="update.php" type="button" class="btn btn-outline-info">😁 Editar</a>
                <a href="delete.php?prueba=123456&nombre=Gaby" type="button" class="btn btn-outline-danger">😒 Eliminar</a>
            </div>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($productos as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['id_producto']); ?></td>
            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
            <td><?php echo htmlspecialchars($item['descripcion']); ?></td>
            <td><?php echo htmlspecialchars($item['precio']); ?></td>
            <td><?php echo htmlspecialchars($item['stock']); ?></td>
            <td></td>
            <td>
                <a href="editar.php?id_producto=<?php echo $item['id_producto']; ?>" class="btn btn-info">😁 Editar</a>
                <a href="delete.php?id_producto=<?php echo $item['id_producto']; ?>" class="btn btn-danger">😒 Eliminar</a>
            </td>
        </tr>
        


        <?php endforeach; ?>
    </tbody>
</table>
<!-- <script>
Swal.fire({
  title: "Gaby!",
  text: "tu madre tiene una!",
  icon: "success"
});
</script> -->
<?php
include 'includes/footer.php'; 
?>