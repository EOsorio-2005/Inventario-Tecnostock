<?php
session_start();
require 'conexion.php';

// Si no hay sesión, lo mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Verificamos si recibimos el ID del producto por la URL
if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];

    try {
        // REGLA DE NEGOCIO: Solo cambiamos el estado a 0 (inactivo), no lo borramos de la base de datos
        $sql = "UPDATE Producto SET estado = 0 WHERE id_producto = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id_producto);
        $stmt->execute();

        // Volvemos al catálogo
        header("Location: productos.php");
        exit;

    } catch (PDOException $e) {
        echo "Error al desactivar: " . $e->getMessage();
    }
} else {
    // Si entran sin un ID, los devolvemos al inicio
    header("Location: productos.php");
    exit;
}
?>