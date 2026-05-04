<?php
// index.php - Página principal de la VTC

session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi VTC Panel - Euro Truck Simulator 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🚛 Mi VTC Panel</a>
        
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                
                <?php if(isset($_SESSION['conductor_id'])): ?>
                    <!-- Si ha iniciado sesión -->
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">📊 Mi Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="jefe_trafico.php">👔 Jefe Tráfico</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">🚪 Salir</a></li>
                    
                <?php else: ?>
                    <!-- Si NO ha iniciado sesión -->
                    <li class="nav-item"><a class="nav-link" href="login.php">🔐 Iniciar Sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="registrar.php">📝 Registrarse</a></li>
                    
                <?php endif; ?>
                
            </ul>
        </div>
    </div>
</nav>

<!-- Sección principal con fondo -->
<div class="bg-primary text-white text-center py-5">
    <div class="container">
        <h1 class="display-4">🚛 Bienvenido a tu VTC Panel</h1>
        <p class="lead">Gestiona tu empresa de transporte en Euro Truck Simulator 2</p>
        
        <?php if(!isset($_SESSION['conductor_id'])): ?>
            <a href="registrar.php" class="btn btn-light btn-lg mx-2">📝 Registrarme</a>
            <a href="login.php" class="btn btn-outline-light btn-lg mx-2">🔐 Iniciar Sesión</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-light btn-lg">🚛 Ir a mi Panel</a>
        <?php endif; ?>
        
    </div>
</div>

<!-- Tarjetas con las funciones -->
<div class="container my-5">
    <div class="row text-center">
        
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h2>👔</h2>
                    <h5>Jefe de Tráfico</h5>
                    <p>Genera rutas automáticas según los DLCs que tengas</p>
                    <?php if(isset($_SESSION['conductor_id'])): ?>
                        <a href="jefe_trafico.php" class="btn btn-primary">Probar</a>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>Inicia sesión</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h2>📊</h2>
                    <h5>Estadísticas</h5>
                    <p>Controla tus viajes, kilómetros y ganancias</p>
                    <?php if(isset($_SESSION['conductor_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary">Ver</a>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>Inicia sesión</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h2>🏆</h2>
                    <h5>Ranking</h5>
                    <p>Compite con otros conductores de la VTC</p>
                    <?php if(isset($_SESSION['conductor_id'])): ?>
                        <button class="btn btn-secondary" disabled>Próximamente</button>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>Inicia sesión</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </div>
</div>

<!-- Pie de página -->
<footer class="bg-dark text-white text-center py-3">
    <div class="container">
        <small>Mi VTC Panel - Para Euro Truck Simulator 2</small>
    </div>
</footer>

</body>
</html>