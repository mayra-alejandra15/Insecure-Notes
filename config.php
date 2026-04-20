<?php
// config.php (antes de session_start) 
ini_set('session.cookie_httponly', 0);  // JS puede leer la cookie 
ini_set('session.cookie_samesite', '');  // Sin restricción de origen 
ini_set('session.cookie_secure', 0);     // Funciona sin HTTPS 
ini_set('session.use_strict_mode', 0);   // Acepta IDs arbitrarios 
 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// VULNERABILIDAD: credenciales hardcodeadas
$db_host = 'localhost';
$db_name = 'insecure_notes';
$db_user = 'postgres';
$db_pass = 'admin';

$conn = pg_connect("host=$db_host dbname=$db_name user=$db_user password=$db_pass");

if (!$conn) {
    die("Error de conexion: " . pg_last_error());
}
?>