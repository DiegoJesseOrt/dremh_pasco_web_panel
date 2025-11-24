<?php
$contrasena_plana = "123456"; // <-- Cambia esto por la clave que quieras

$hash_generado = password_hash($contrasena_plana, PASSWORD_DEFAULT);

echo "La contraseña es: " . $contrasena_plana . "<br>";
echo "El hash es: " . $hash_generado;

// El hash que usé para 'admin123' es:
// $2y$10$T/uV.1tH.s4.B.R5q.y5q.V83.yC3uB.w6.P2D7.g9.O6./A.G.K2
?>