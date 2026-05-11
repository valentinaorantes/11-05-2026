<?php
session_start();
include ("php/conexion.php"); 

$sql = "SELECT * FROM sucursales";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sucursales - Don Toño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Ferretería Don Toño</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="productos.php">Productos</a></li>
                    <li class="nav-item"><a class="nav-link active" href="sucursales.php">Sucursales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center mb-5 fw-bold">Encuéntranos en nuestras sucursales</h2>
        <div class="row">
            <?php while ($suc = $resultado->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow border-0">
                        <img src="img/sucursales/<?php echo $suc['imagen1']; ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary"><?php echo $suc['nombre']; ?></h5>
                            <p class="mb-2"><i class="fa-solid fa-location-dot text-danger me-2"></i><?php echo $suc['ubicacion']; ?></p>
                            <p class="card-text text-muted"><?php echo $suc['descripcion']; ?></p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="#" class="btn btn-outline-primary w-100">Ver mapa interactivo</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>