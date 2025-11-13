<?php
session_start();

// Inicializar el arreglo si no existe
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP con Sesiones</title>
</head>
<body>
<h2>Agregar Usuario</h2>

<form method="POST" action="create.php">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br><br>

    <label>Apellido:</label>
    <input type="text" name="apellido" required><br><br>

    <button type="submit">Guardar</button>
</form>

<hr>

<h2>Lista de Usuarios</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($_SESSION['users'] as $id => $user): ?>
        <tr>
            <td><?= $user['nombre'] ?></td>
            <td><?= $user['apellido'] ?></td>
            <td><?= $user['fecha'] ?></td>
            <td>
                <a href="edit.php?id=<?= $id ?>">Editar</a>
                |
                <a href="delete.php?id=<?= $id ?>" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
