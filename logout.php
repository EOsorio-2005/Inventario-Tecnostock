<?php
session_start();
session_destroy(); // Borra todos los datos de la sesión
header("Location: login.php"); // Redirige al login
exit;
?>