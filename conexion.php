<?php
// Usamos $conn para que coincida con tus otros archivos
$conn = mysqli_connect("localhost", "root", "", "db_dontono");

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Esto ayuda a que las tildes y la ñ se vean bien
mysqli_set_charset($conn, "utf8mb4");
?>