<?php
// dashboard.php - Panel principal del conductor

session_start();

// Si no hay sesión iniciada, lo enviamos al login
if (!isset($_SESSION['conductor_id'])) {
    header('Location: login.php');
    exit;
}

// Incluir la conexión (por si la necesitamos después)
require_once 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Panel - VTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Menú de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">🚛 Mi VTC Panel</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">📊 Panel</a></li>
                <li class="nav-item"><a class="nav-link" href="jefe_trafico.php">👔 Jefe Tráfico</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">🚪 Salir</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3>📊 Panel de Control</h3>
                </div>
                <div class="card-body">
                    
                    <h4>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['conductor_nombre']); ?>! 🚛</h4>
                    <p>Este es tu panel de conductor. Aquí podrás ver tus estadísticas y gestionar tus viajes.</p>
                    
                    <hr>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card text-center bg-light">
                                <div class="card-body">
                                    <h5>👔 Jefe de Tráfico</h5>
                                    <p>Genera nuevas rutas para tus viajes</p>
                                    <a href="jefe_trafico.php" class="btn btn-primary">Ir al Jefe de Tráfico</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card text-center bg-light">
                                <div class="card-body">
                                    <h5>📋 Tus Viajes</h5>
                                    <p>Próximamente: historial de viajes</p>
                                    <button class="btn btn-secondary" disabled>Próximamente</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>