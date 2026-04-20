<?php
require_once '../config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validar que llega el ID
if (!isset($_POST['id']) || $_POST['id'] === '') {
    die("No se recibió ID");
}

$id = $_POST['id'];


// Query (vulnerable a propósito)
$query = "DELETE FROM notas WHERE id = $id";

if (pg_query($conn, $query)) {
    header("Location: index.php");
    var_dump($_POST);
    exit;
} else {
    echo "Error al eliminar";
}