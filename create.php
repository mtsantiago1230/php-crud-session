<?php
session_start();

if (!isset($_POST['nombre']) || !isset($_POST['apellido'])) {
    header("Location: index.php");
    exit;
}

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$fecha = date("Y-m-d H:i:s");

$_SESSION['users'][] = [
    "nombre" => $nombre,
    "apellido" => $apellido,
    "fecha" => $fecha
];

header("Location: index.php");
exit;
?>
