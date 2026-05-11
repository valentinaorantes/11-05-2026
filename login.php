<?php
session_start();
include ("conexion.php"); // Al estar en la misma carpeta 'php', solo pones el nombre

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, password, rol FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verificar la contraseña con el hash de la base de datos
        if (password_verify($password, $usuario['password'])) {
            // Guardamos los datos en la sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            // REDIRECCIÓN SEGÚN EL ROL
            if ($usuario['rol'] == 'admin') {
                // Si es admin, lo mandamos a la carpeta admin
                header("Location: ../admin/dashboard.php");
            } else {
                // Si es usuario normal, lo mandamos al inicio
                header("Location: ../index.php");
            }
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location.href='../login.html';</script>";
        }
    } else {
        echo "<script>alert('El correo no está registrado'); window.location.href='../login.html';</script>";
    }
}
?>