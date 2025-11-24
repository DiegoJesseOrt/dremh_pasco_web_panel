<?php
// --- CONFIGURACIÓN CENTRAL DE LA BASE DE DATOS ---
// Este archivo se incluirá en todos los scripts que necesiten
// conectarse a la base de datos.

$servidor = "localhost";
$usuario = "root";     // Usuario por defecto de XAMPP
$contrasena = "jesse7";     // Contraseña por defecto de XAMPP
$basedatos = "dremh_db"; // El nombre de la BD que creamos

// Crear la conexión usando la API "mysqli" (mejorada)
$conn = new mysqli($servidor, $usuario, $contrasena, $basedatos);

// Verificar si la conexión falló
if ($conn->connect_error) {
    // "die()" detiene la ejecución del script y muestra un error
    die("Error de Conexión a la Base de Datos: " . $conn->connect_error);
}

// ¡MUY IMPORTANTE!
// Establecer el charset a UTF-8 para que maneje tildes y
// caracteres especiales (como en "Minería" o "Descripción").
$conn->set_charset("utf8");

?>