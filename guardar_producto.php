<?php
session_start();
require 'conexion.php';

// Verificamos si el usuario llegó aquí enviando el formulario por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los datos
    $id_producto = $_POST['id_producto']; // Si está vacío, es un producto nuevo
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock_actual = $_POST['stock_actual'];
    $stock_minimo = $_POST['stock_minimo'];
    $id_categoria = $_POST['id_categoria'];

    try {
        if (empty($id_producto)) {
            // 1. REGLA: Es un producto nuevo, preparamos un INSERT
            $sql = "INSERT INTO Producto (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria) 
                    VALUES (:codigo, :nombre, :descripcion, :precio, :stock_actual, :stock_minimo, :id_categoria)";
            $stmt = $conexion->prepare($sql);
        } else {
            // 2. REGLA: Tiene ID, preparamos un UPDATE para editarlo
            $sql = "UPDATE Producto SET codigo = :codigo, nombre = :nombre, descripcion = :descripcion, 
                    precio = :precio, stock_actual = :stock_actual, stock_minimo = :stock_minimo, id_categoria = :id_categoria 
                    WHERE id_producto = :id_producto";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':id_producto', $id_producto);
        }

        // Vinculamos los parámetros para evitar inyecciones SQL
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock_actual', $stock_actual);
        $stmt->bindParam(':stock_minimo', $stock_minimo);
        $stmt->bindParam(':id_categoria', $id_categoria);

        // Ejecutamos la consulta
        $stmt->execute();
        
        // Si todo sale bien, lo devolvemos al catálogo
        header("Location: productos.php");
        exit;

    } catch (PDOException $e) {
        // REGLA DE NEGOCIO: El código no puede repetirse. 
        // El error 23000 (o 1062 en MySQL) significa violación de restricción UNIQUE
        if ($e->getCode() == 23000) {
            echo "<script>
                    alert('Error: El código de producto ($codigo) ya existe en el sistema.');
                    window.history.back();
                  </script>";
        } else {
            // Otro tipo de error de base de datos
            echo "Error de base de datos: " . $e->getMessage();
        }
    }
} else {
    // Si alguien intenta entrar a guardar_producto.php directamente por la URL, lo echamos
    header("Location: productos.php");
    exit;
}
?>