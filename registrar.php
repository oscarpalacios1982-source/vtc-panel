<?php
// registrar.php - Página para que los conductores se registren

// Incluimos la conexión a la base de datos
require_once 'conexion.php';

// Variable para mostrar mensajes al usuario
$mensaje = '';
$error = '';

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recoger los datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = '❌ Todos los campos son obligatorios';
    }
    // Validar que las contraseñas coincidan
    elseif ($password !== $confirmar_password) {
        $error = '❌ Las contraseñas no coinciden';
    }
    // Validar que la contraseña tenga al menos 4 caracteres
    elseif (strlen($password) < 4) {
        $error = '❌ La contraseña debe tener al menos 4 caracteres';
    }
    // Validar que el email sea válido
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ El email no es válido';
    }
    else {
        // Encriptar la contraseña (NUNCA guardes contraseñas en texto plano)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            // Verificar si el email ya existe
            $sql = "SELECT id FROM conductores WHERE email = :email";
            $stmt = $conexion->prepare($sql);
            $stmt->execute(['email' => $email]);
            
            if ($stmt->fetch()) {
                $error = '❌ Este email ya está registrado';
            } else {
                // Insertar el nuevo conductor
                $sql = "INSERT INTO conductores (nombre, email, password) 
                        VALUES (:nombre, :email, :password)";
                $stmt = $conexion->prepare($sql);
                $stmt->execute([
                    'nombre' => $nombre,
                    'email' => $email,
                    'password' => $password_hash
                ]);
                
                $mensaje = '✅ ¡Registro exitoso! Ya puedes <a href="login.php">iniciar sesión</a>';
            }
            
        } catch(PDOException $e) {
            $error = '❌ Error al registrar: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Mi VTC Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>📝 Registro de Conductor</h4>
                    <small>Únete a nuestra VTC</small>
                </div>
                <div class="card-body">
                    
                    <?php if($mensaje): ?>
                        <div class="alert alert-success"><?php echo $mensaje; ?></div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">👤 Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">📧 Correo electrónico</label>
                            <input type="email" name="email" class="form-control" required>
                            <small class="text-muted">Usarás este email para iniciar sesión</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">🔒 Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">🔒 Confirmar contraseña</label>
                            <input type="password" name="confirmar_password" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            📝 Registrarse
                        </button>
                    </form>
                    
                    <hr>
                    
                    <div class="text-center">
                        ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>