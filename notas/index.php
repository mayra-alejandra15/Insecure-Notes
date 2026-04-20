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
    <title>Mis Notas - Insecure Notes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f4f4; }
        .nota { 
            border: 1px solid #ddd; 
            padding: 15px; 
            margin: 15px 0; 
            border-radius: 5px; 
            background: white;
        }
    </style>
</head>
<body>
    <h2>Mis Notas - <?= $_SESSION['nombre'] ?? 'Usuario' ?></h2>
    <a href="crear.php">+ Nueva Nota</a> | 
    <a href="../perfil.php">Perfil</a> | 
    <a href="../logout.php">Cerrar Sesión</a>
    <hr>

<?php
// SQL Injection Vulnerable
$query = "SELECT * FROM notas WHERE user_id = " . $_SESSION['user_id'] . " ORDER BY created_at DESC";
$result = pg_query($conn, $query);

if (!$result || pg_num_rows($result) == 0) {
    echo "<p>No tienes notas todavía.</p>";
} else {
    // Convertimos el resultado a array para usar foreach
    $notas = [];
    while ($row = pg_fetch_assoc($result)) {
        $notas[] = $row;
    }
?>

    <!-- === VULNERABILIDAD XSS (como pediste) === -->
    <?php foreach ($notas as $nota): ?> 
        <div class="nota">
            <h3><?php echo $nota['titulo']; ?></h3> 
            <p><?php echo $nota['contenido']; ?></p> 
            <small>Fecha: <?= $nota['created_at'] ?></small><br>
            <a href="editar.php?id=<?= $nota['id'] ?>">Editar</a> | 
            <a href="eliminar.php?id=<?= $nota['id'] ?>" 
               onclick="return confirm('¿Eliminar esta nota?')">Eliminar</a>
        </div>
    <?php endforeach; ?>

<?php } ?>
</body>
</html>