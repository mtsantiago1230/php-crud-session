<?php
session_start();

$id = $_GET['id'];

if (!isset($_SESSION['users'][$id])) {
    echo "Usuario no encontrado";
    exit;
}

$user = $_SESSION['users'][$id];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
</head>
<body>

<h2>Editar Usuario</h2>

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $user['nombre'] ?>" required><br><br>

    <label>Apellido:</label>
    <input type="text" name="apellido" value="<?= $user['apellido'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>
