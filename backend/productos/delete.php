<?php
require_once __DIR__ . '/../../includes/databases/conexion.php';

header('Content-Type: application/json');

function eliminarProducto($conexion, $clave) {
    $clave = mysqli_real_escape_string($conexion, $clave);
    
    $query = "DELETE FROM productos WHERE claveProducto = ?";
    
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "s", $clave);
    
    $resultado = mysqli_stmt_execute($stmt);
    
    if ($resultado && mysqli_affected_rows($conexion) > 0) {
        return [
            'exito' => true,
            'mensaje' => "Producto $clave eliminado correctamente"
        ];
    } else {
        return [
            'exito' => false,
            'mensaje' => "Error al eliminar: " . mysqli_stmt_error($stmt)
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = $_POST['clave'] ?? '';
    
    if (empty($clave)) {
        echo json_encode(['exito' => false, 'mensaje' => 'La clave del producto es obligatoria']);
        exit;
    }
    
    $resultado = eliminarProducto($conexion, $clave);
    echo json_encode($resultado);
    exit;
}
?>