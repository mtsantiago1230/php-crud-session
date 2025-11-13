<?php
session_start();

$id = $_POST['id'];

if (!isset($_SESSION['users'][$id])) {
    header("Location: index.php");
    exit;
}

$_SESSION['users'][$id]['nombre'] = $_POST['nombre'];
$_SESSION['users'][$id]['apellido'] = $_POST['apellido'];

header("Location: index.php");
exit;
?>
