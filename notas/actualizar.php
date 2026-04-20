<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) die("Acceso denegado");

if ($_POST) {
    $id        = $_POST['id'];
    $titulo    = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    // SQL INJECTION VULNERABLE
    $query = "UPDATE notas SET titulo = '$titulo', contenido = '$contenido' 
              WHERE id = $id AND user_id = " . $_SESSION['user_id'];

    pg_query($conn, $query);

    header("Location: index.php");
    exit();
}
?>