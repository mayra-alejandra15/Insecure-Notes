<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) die("Acceso denegado");

if ($_POST) {
    $titulo    = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $user_id   = $_SESSION['user_id'];

    // SQL INJECTION VULNERABLE
    $query = "INSERT INTO notas (titulo, contenido, user_id) 
              VALUES ('$titulo', '$contenido', $user_id)";

    pg_query($conn, $query) or die("Error: " . pg_last_error());

    header("Location: index.php");
    exit();
}
?>