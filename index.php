<?php
require_once 'includes/databases/conexion.php';
require_once 'backend/productos/select.php';

$productos = obtenerProductos($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica CRUD</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/modal.css">
    <link rel="stylesheet" href="assets/css/offcanvas.css">
    <link rel="stylesheet" href="assets/css/style.css">
    

</head>
<body>

<div class="container">
    <div class="header">
        <h1 class="my-4">CRUD PRODUCTOS</h1>
    </div>

    <header class="mt-0">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container-fluid">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav w-100 justify-content-between">
                        <li class="nav-item">
                            <a class="nav-link active"><i class="bi bi-house me-2"></i>Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-trophy me-2"></i>Top Ventas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-tag me-2"></i>Ofertas</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <br>

    <button type="button" class="btn btn-primary mb-3" onclick="abrirModalRegistrar()">
        <i class="fas fa-plus"></i> Nuevo Producto
    </button>

    <div class="text-center" >
        <table class="table table-dark table-hover" id="tablaProductos" >
            <thead class="text-center">
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody >
                <?php foreach ($productos as $producto): ?>
                <tr onclick='mostrarDetallesProducto(
                    "<?php echo $producto['claveProducto']; ?>",
                    "<?php echo htmlspecialchars($producto['nombreProducto'], ENT_QUOTES); ?>",
                    "<?php echo $producto['precioProducto']; ?>",
                    "<?php echo htmlspecialchars($producto['descripcion'] ?? '', ENT_QUOTES); ?>"
                )' style="cursor: pointer;">
                    <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                    <td>$<?php echo number_format($producto['precioProducto'], 2); ?></td>
                    <td><?php echo htmlspecialchars(substr($producto['descripcion'] ?? '', 0, 50)) . (strlen($producto['descripcion'] ?? '') > 50 ? '...' : ''); ?></td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="3" class="text-center py-4">No hay productos registrados</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<br>

    <?php require_once 'includes/templates/footer.php'; ?>

    <?php include 'includes/modals/modal-producto.php'; ?>

    <?php include 'includes/modals/modal-editar-producto.php'; ?>

    <?php include 'includes/modals/offcanvas-producto.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>

