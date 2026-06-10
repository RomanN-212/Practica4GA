<?php
require_once __DIR__ . '/../../includes/databases/conexion.php';

function obtenerProductos($conexion) {
    $query = "SELECT claveProducto, nombreProducto, precioProducto, descripcion
              FROM productos
              ORDER BY nombreProducto ASC";
   
    $resultado = mysqli_query($conexion, $query);
    $productos = [];
   
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $productos[] = $fila;
    }
   
    return $productos;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    $productos = obtenerProductos($conexion);
    echo json_encode($productos);
    exit;
}
?>