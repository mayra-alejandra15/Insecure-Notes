<?php
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Nota</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }
    </style>
</head>

<body>
    <h2>Crear Nueva Nota</h2>
    <form method="POST" action="guardar.php">
        <!-- Sin token CSRF -->
        <input name="titulo" placeholder="Título">
        <textarea name="contenido"></textarea>
        <button type="submit">Guardar</button>
    <a href="index.php">Cancelar</a>
    </form>
</body>

</html>