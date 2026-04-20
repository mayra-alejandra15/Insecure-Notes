<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login - Insecure Notes</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px auto;
            max-width: 450px;
        }

        input,
        button {
            padding: 10px;
            margin: 8px 0;
            width: 100%;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        Email: <input type="email" name="email" required><br><br>
        Contraseña: <input type="password" name="password" required><br><br>
        <button type="submit">Entrar</button>
    </form>
    <a href="registro.php">Crear cuenta nueva</a>

    <?php
    if ($_POST) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $query = "SELECT * FROM users WHERE email = '$email'AND password = '" . md5($password) . "'";
        $result = pg_query($conn, $query);
        // SQL INJECTION VULNERABLE (Guía 1 + Guía 2)

        if ($result && pg_num_rows($result) > 0) {
            $user = pg_fetch_assoc($result);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];

            header("Location: notas/index.php");
            exit();
        } else {
            echo "<p style='color:red'>❌ Credenciales incorrectas</p>";
        }
    }
    ?>
</body>

</html>