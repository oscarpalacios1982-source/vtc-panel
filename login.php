<?php
// login.php - Página para iniciar sesión

// Iniciamos la sesión para guardar los datos del conductor
session_start();

// Si ya está logeado, lo enviamos al panel directamente
if (isset($_SESSION['conductor_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Incluimos la conexión a la base de datos
require_once 'conexion.php';

// Variable para mostrar mensajes de error
$error = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validar que los campos no estén vacíos
    if (empty($email) || empty($password)) {
        $error = '❌ Por favor, completa todos los campos';
    } else {
        
        try {
            // Buscar el conductor por email
            $sql = "SELECT id, nombre, email, password, rol FROM conductores WHERE email = :email";
            $stmt = $conexion->prepare($sql);
            $stmt->execute(['email' => $email]);
            $conductor = $stmt->fetch();
            
            // Verificar si existe y si la contraseña es correcta
            if ($conductor && password_verify($password, $conductor['password'])) {
                
                // Guardar los datos del conductor en la sesión
                $_SESSION['conductor_id'] = $conductor['id'];
                $_SESSION['conductor_nombre'] = $conductor['nombre'];
                $_SESSION['conductor_email'] = $conductor['email'];
                $_SESSION['conductor_rol'] = $conductor['rol'];
                
                // Redirigir según el rol
                if ($conductor['rol'] == 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit;
                
            } else {
                $error = '❌ Email o contraseña incorrectos';
            }
            
        } catch(PDOException $e) {
            $error = '❌ Error al iniciar sesión: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Mi VTC Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h4>🔐 Iniciar Sesión</h4>
                    <small>Bienvenido de vuelta, camionero</small>
                </div>
                <div class="card-body">
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">📧 Correo electrónico</label>
                            <input type="email" name="email" class="form-control" placeholder="tu@email.com" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">🔒 Contraseña</label>
                            <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">
                            🚛 Iniciar Sesión
                        </button>
                    </form>
                    
                    <hr>
                    
                    <div class="text-center">
                        ¿No tienes cuenta? <a href="registrar.php">Regístrate aquí</a>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>