<?php 
session_start(); 
include("php/conexion.php"); 


if (!isset($_SESSION['usuario_id'])) { 
    header("Location: login.html"); 
    exit(); 
} 


$id = $_SESSION['usuario_id']; 

$sql = "SELECT nombre, correo, rol FROM usuarios WHERE usuarioID = ?"; 
$stmt = $conn->prepare($sql); 
$stmt->bind_param("i", $id); 
$stmt->execute(); 
$resultado = $stmt->get_result(); 

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc(); 
} else {
  
    header("Location: php/logout.php");
    exit();
}
$stmt->close(); 
?> 

<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Ferretería Don Toño</title> 
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head> 
<body class="bg-light"> 

<div class="container mt-5"> 
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0"> 
                <div class="card-header bg-primary text-white p-3 text-center">
                    <i class="fa-solid fa-circle-user fa-3x mb-2"></i>
                    <h3 class="mb-0">Perfil del Usuario</h3> 
                </div>
                <div class="card-body p-4"> 
                    <p class="mb-3">
                        <strong><i class="fa-solid fa-user me-2 text-secondary"></i> Nombre:</strong> 
                        <span class="text-muted"><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                    </p> 
                    <p class="mb-3">
                        <strong><i class="fa-solid fa-envelope me-2 text-secondary"></i> Correo:</strong> 
                        <span class="text-muted"><?php echo htmlspecialchars($usuario['correo']); ?></span>
                    </p> 
                    <p class="mb-4">
                        <strong><i class="fa-solid fa-shield-halved me-2 text-secondary"></i> Rol:</strong> 
                        <span class="badge bg-info text-dark"><?php echo htmlspecialchars($usuario['rol']); ?></span>
                    </p> 
                
                    <div class="d-grid gap-2">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Inicio
                        </a> 
                    </div>
                </div> 
            </div> 
        </div>
    </div>
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>