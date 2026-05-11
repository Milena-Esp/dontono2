<?php
session_start();
include("../php/conexion.php");
 
// 🔐 SOLO ADMIN
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver productos Admin - Don Toño</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
 
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fa-solid fa-screwdriver-wrench"></i> Admin - Ver productos
            </a>
           
            <div class="ms-auto">
                <span class="text-white me-3">Bienvenido, <?= htmlspecialchars($_SESSION['rol']); ?></span>
                <a class="btn btn-outline-danger btn-sm" href="../php/logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                </a>
            </div>
        </div>
    </nav>
 
    <!-- CONTENIDO -->
<div class="container mt-5">
 
    <h2 class="mb-4">Lista de Productos</h2>
 
    <table class="table table-bordered table-hover align-middle">
 
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
 
        <tbody>
 
            <?php while($producto = $resultado->fetch_assoc()): ?>
 
                <tr>
 
                    <th scope="row">
                        <?php echo $producto['id']; ?>
                    </th>
 
                    <td>
                        <img
                            src="../img/productos/<?php echo $producto['imagen']; ?>"
                            width="60"
                        >
                    </td>
 
                    <td>
                        <?php echo $producto['nombre']; ?>
                    </td>
 
                    <td>
                        $<?php echo $producto['precio']; ?>
                    </td>
 
                    <td>
                        <?php echo $producto['stock']; ?>
                    </td>
 
                    <td>
 
                        <!-- EDITAR -->
                        <a
                            href="editar_producto.php?id=<?php echo $producto['id']; ?>"
                            class="btn btn-warning btn-sm"
                        >
                            <i class="fa-solid fa-pen"></i>
                        </a>
 
                        <!-- ELIMINAR -->
                        <a
                            href="eliminar_producto.php?id=<?php echo $producto['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Seguro que deseas eliminar este producto?');"
                        >
                            <i class="fa-solid fa-trash"></i>
                        </a>
 
                    </td>
 
                </tr>
 
            <?php endwhile; ?>
 
        </tbody>
 
    </table>
 
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>
 
 
 