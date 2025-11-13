<?php
session_start();

$id = $_GET['id'];

if (isset($_SESSION['users'][$id])) {
    unset($_SESSION['users'][$id]);
}

header("Location: index.php");
exit;
?>
