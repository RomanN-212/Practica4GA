<?php
require_once __DIR__ . '/../../includes/databases/conexion.php';

header('Content-Type: application/json');

function actualizarProducto($conexion, $clave, $nombre, $precio, $descripcion) {
    $clave = mysqli_real_escape_string($conexion, $clave);
    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $descripcion = mysqli_real_escape_string($conexion, $descripcion);
    $precio = floatval($precio);
    
    $query = "UPDATE productos 
              SET nombreProducto = ?, 
                  precioProducto = ?, 
                  descripcion = ? 
              WHERE claveProducto = ?";
    
    $stmt = mysqli_prepare($conexion, $query);
    
    mysqli_stmt_bind_param($stmt, "sdss", $nombre, $precio, $descripcion, $clave);
    
    $resultado = mysqli_stmt_execute($stmt);
    
    if ($resultado) {
        return [
            'exito' => true,
            'mensaje' => "Producto $clave actualizado correctamente"
        ];
    } else {
        return [
            'exito' => false,
            'mensaje' => "Error al actualizar: " . mysqli_stmt_error($stmt)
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
    
    $resultado = actualizarProducto($conexion, $clave, $nombre, $precio, $descripcion);
    echo json_encode($resultado);
    exit;
}
?>