<?php
session_start();
include ("php/conexion.php"); 

// Consulta para herramientas
$sql = "SELECT * FROM productos"; 
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Herramientas - Don Toño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">Ferretería Don Toño</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link active" href="productos.php">Herramientas</a></li>
                    <li class="nav-item"><a class="nav-link" href="sucursales.php">Sucursales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Nuestras Herramientas</h2>
        <div class="row">
            <?php while ($prod = $resultado->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="img/herramientas/<?php echo $prod['imagen']; ?>" class="card-img-top" style="height: 200px; object-fit: contain; padding: 15px;">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold"><?php echo $prod['nombre']; ?></h5>
                            <p class="text-primary fs-5 fw-bold">$<?php echo number_format($prod['precio'], 2); ?></p>
                            <p class="card-text small text-muted"><?php echo $prod['descripcion']; ?></p>
                            <button class="btn btn-primary w-100 mt-2">Agregar al carrito</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>