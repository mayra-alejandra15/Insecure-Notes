<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Insecure Notes</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            max-width: 450px;
        }
        input, button { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0; 
        }
        button { 
            background:#28a745; 
            color:white; 
            border:none; 
            cursor:pointer; 
        }
    </style>
</head>
<body>
    <h2>Registro de Usuario</h2>
    <form method="POST">
        Nombre: <input type="text" name="nombre" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Contraseña: <input type="password" name="password" required><br><br>
        <button type="submit">Registrarse</button>
    </form>
    <a href="login.php">Ya tengo cuenta</a>

<?php
if ($_POST) {
    $nombre    = $_POST['nombre'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];
    
    // MD5 (Intencionalmente inseguro)
    $hash = md5($password);

    // SQL INJECTION VULNERABLE (como pide la tarea)
    $query = "INSERT INTO users (nombre, email, password) 
              VALUES ('$nombre', '$email', '$hash')";

    if (pg_query($conn, $query)) {
        echo "<p style='color:green'>✅ Registro exitoso!</p>";
    } else {
        echo "<p style='color:red'>❌ Error: El email ya está registrado o datos inválidos.</p>";
    }
}
?>
</body>
</html>