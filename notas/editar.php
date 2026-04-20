<?php 
require_once '../config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM notas WHERE id = $id AND user_id = " . $_SESSION['user_id'];
$result = pg_query($conn, $query);
$nota = pg_fetch_assoc($result);

if (!$nota) die("Nota no encontrada");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Nota</title>
    <style>body{font-family:Arial;margin:40px;}</style>
</head>
<body>
    <h2>Editar Nota</h2>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $nota['id'] ?>">
        Título:<br>
        <input type="text" name="titulo" value="<?= $nota['titulo'] ?>" style="width:100%;padding:10px;" required><br><br>
        Contenido:<br>
        <textarea name="contenido" rows="12" style="width:100%;" required><?= $nota['contenido'] ?></textarea><br><br>
        <button type="submit">Actualizar Nota</button>
    </form>
</body>
</html>