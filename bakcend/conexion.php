<?php
// 1. Datos de configuración específicos para tu AppServ
$host     = 'localhost';      
$db       = 'proyecto_pw';    // Tu base de datos
$user     = 'admin';          // El usuario administrador que creaste
$password = 'admin';  // !!! REEMPLAZA ESTO con la contraseña real de tu cuenta admin
$charset  = 'utf8';        

// 2. Configuración de la cadena de conexión (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 3. Opciones avanzadas de seguridad y rendimiento
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza errores si las consultas fallan
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los datos en arrays asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación para protección nativa contra SQL Injection
];

try {
    // 4. Establecer la conexión formal
    $pdo = new PDO($dsn, $user, $password, $options);
    
    // !!! QUÍTALE LAS DOS DIAGONALES A ESTA LÍNEA PARA QUE SE EJECUTE:
    //echo "¡Conexión exitosa a la base de datos!";
    
} catch (\PDOException $e) {
    // Si algo sale mal, detiene el script y muestra el error
    die("Error crítico de conexión: " . $e->getMessage());
}
?>