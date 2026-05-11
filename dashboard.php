<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Don Toño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">Admin - Don Toño</a>
        <div class="ms-auto">
            <a class="btn btn-danger" href="../php/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Panel de Administración</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="fa-solid fa-box fa-3x mb-3 text-primary"></i>
                    <h5 class="card-title">Ver Productos</h5>
                    <a href="../productos.php" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <i class="fa-solid fa-shop fa-3x mb-3 text-warning"></i>
                    <h5 class="card-title">Sucursales</h5>
                    <a href="../sucursales.php" class="btn btn-warning text-white">Gestionar</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>