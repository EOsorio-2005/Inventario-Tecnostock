<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_producto = $_POST['id_producto'];
    $tipo = $_POST['tipo']; // 'Entrada' o 'Salida'
    $cantidad = (int)$_POST['cantidad'];
    $observacion = trim($_POST['observacion']);
    $id_usuario = $_SESSION['id_usuario']; // Quién hace el movimiento

    if ($cantidad <= 0) {
        echo "<script>alert('La cantidad debe ser mayor a 0.'); window.history.back();</script>";
        exit;
    }

    try {
        // Iniciamos la transacción
        $conexion->beginTransaction();

        // 1. Consultar el stock actual del producto
        $stmtStock = $conexion->prepare("SELECT stock_actual FROM Producto WHERE id_producto = :id");
        $stmtStock->bindParam(':id', $id_producto);
        $stmtStock->execute();
        $producto = $stmtStock->fetch(PDO::FETCH_ASSOC);

        $stock_actual = $producto['stock_actual'];

        // 2. Validar regla de negocio: Una salida no puede dejar el stock bajo cero
        if ($tipo == 'Salida' && $cantidad > $stock_actual) {
            // Cancelamos la transacción
            $conexion->rollBack();
            echo "<script>
                    alert('Error: No puedes retirar $cantidad unidades. El stock actual es de solo $stock_actual.');
                    window.history.back();
                  </script>";
            exit;
        }

        // 3. Registrar el movimiento
        $sqlMov = "INSERT INTO Movimiento (tipo, cantidad, observacion, id_producto, id_usuario) 
                   VALUES (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)";
        $stmtMov = $conexion->prepare($sqlMov);
        $stmtMov->bindParam(':tipo', $tipo);
        $stmtMov->bindParam(':cantidad', $cantidad);
        $stmtMov->bindParam(':observacion', $observacion);
        $stmtMov->bindParam(':id_producto', $id_producto);
        $stmtMov->bindParam(':id_usuario', $id_usuario);
        $stmtMov->execute();

        // 4. Actualizar el stock en la tabla Producto
        if ($tipo == 'Entrada') {
            $nuevo_stock = $stock_actual + $cantidad;
        } else {
            $nuevo_stock = $stock_actual - $cantidad;
        }

        $sqlUpdate = "UPDATE Producto SET stock_actual = :nuevo_stock WHERE id_producto = :id_producto";
        $stmtUpdate = $conexion->prepare($sqlUpdate);
        $stmtUpdate->bindParam(':nuevo_stock', $nuevo_stock);
        $stmtUpdate->bindParam(':id_producto', $id_producto);
        $stmtUpdate->execute();

        // Confirmamos todos los cambios en la base de datos
        $conexion->commit();

        // Volvemos a la pantalla de movimientos
        header("Location: movimientos.php");
        exit;

    } catch (PDOException $e) {
        // Si algo falla, deshacemos cualquier cambio a medias
        $conexion->rollBack();
        echo "Error al procesar el movimiento: " . $e->getMessage();
    }
} else {
    header("Location: movimientos.php");
    exit;
}
?>