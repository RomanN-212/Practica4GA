<?php
require_once __DIR__ . '/../../includes/databases/conexion.php';

header('Content-Type: application/json');

function insertarProducto($conexion, $clave, $nombre, $precio, $descripcion) {
    $clave = mysqli_real_escape_string($conexion, trim($clave));
    $nombre = mysqli_real_escape_string($conexion, trim($nombre));
    $precio = floatval($precio);
    $descripcion = mysqli_real_escape_string($conexion, trim($descripcion));
    
    $query = "INSERT INTO productos (claveProducto, nombreProducto, precioProducto, descripcion) 
              VALUES (?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "ssds", $clave, $nombre, $precio, $descripcion);
    
    $resultado = mysqli_stmt_execute($stmt);
    
    if ($resultado) {
        return [
            'exito' => true,
            'mensaje' => "Producto $clave insertado correctamente"
        ];
    } else {
        return [
            'exito' => false,
            'mensaje' => 'Error al insertar: ' . mysqli_stmt_error($stmt)
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = $_POST['clave'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $descripcion = $_POST['descripcion'] ?? '';
    
    if (empty($clave)) {
        echo json_encode(['exito' => false, 'mensaje' => 'La clave del producto es obligatoria']);
        exit;
    }
    
    if (empty($nombre)) {
        echo json_encode(['exito' => false, 'mensaje' => 'El nombre del producto es obligatorio']);
        exit;
    }
    
    if ($precio <= 0) {
        echo json_encode(['exito' => false, 'mensaje' => 'El precio debe ser mayor a 0']);
        exit;
    }
    
    $resultado = insertarProducto($conexion, $clave, $nombre, $precio, $descripcion);
    echo json_encode($resultado);
    exit;
}
?>