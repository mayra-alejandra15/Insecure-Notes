<?php 
require_once 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Perfil</title></head>
<body>
    <h2>Perfil de Usuario</h2>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($_SESSION['nombre']) ?></p>
    <hr>
    <a href="notas/index.php">Mis Notas</a><br><br>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>