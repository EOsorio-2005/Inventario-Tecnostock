<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'tecnostock';
$username = 'root'; // Usuario por defecto de XAMPP
$password = '';     // Contraseña por defecto de XAMPP (vacía)

try {
    // Crear la conexión usando PDO
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configurar PDO para que muestre los errores y excepciones
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Puedes descomentar la siguiente línea temporalmente para probar que funciona
    // echo "Conexión exitosa a la base de datos";
    
} catch (PDOException $e) {
    // Si hay un error, detiene la ejecución y muestra el mensaje
    die("Error de conexión: " . $e->getMessage());
}
?>