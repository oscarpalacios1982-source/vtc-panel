<?php
// conexion.php - Conexión a Neon

// TUS DATOS REALES
$host = 'ep-plain-bar-abibmynj-pooler.eu-west-2.aws.neon.tech';
$port = '5432';
$dbname = 'neondb';
$user = 'neondb_owner';
$password = 'npg_KzoWgC5d3rTt';

try {
    // Conectamos con SSL (obligatorio en Neon)
    $conexion = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require",
        $user,
        $password
    );
    
    // Configuramos para que muestre errores
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conexión exitosa a Neon (base de datos: $dbname)";
    
} catch(PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}
?>