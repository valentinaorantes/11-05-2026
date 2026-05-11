<?php
include ("conexion.php"); // Al estar en la misma carpeta 'php'

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // HASH DE CONTRASEÑA para mayor seguridad
    $password_encriptada = password_hash($password, PASSWORD_DEFAULT);

    // El rol se asigna como 'usuario' por defecto
    $sql = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?, ?, ?, 'usuario')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $correo, $password_encriptada);

    if ($stmt->execute()) {
        // Mensaje de éxito y redirección al login
        echo "<script>
                alert('¡Usuario registrado correctamente! Ahora puedes iniciar sesión.');
                window.location.href='../login.html';
              </script>";
    } else {
        // Manejo de error (por ejemplo, si el correo ya existe)
        echo "<script>
                alert('Error al registrar: El correo ya podría estar en uso.');
                window.history.back();
              </script>";
    }
}
?>