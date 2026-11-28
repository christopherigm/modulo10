<?php
session_start();

$datos = $_SESSION['datos'] ?? null;

if ($datos === null) {
    header('Location: formulario.php');
    exit;
}

unset($_SESSION['datos']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>

<body>
    <h1>Registro exitoso</h1>

    <ul>
        <li><strong>Email:</strong> <?= htmlspecialchars($datos['email']) ?></li>
        <li><strong>Edad:</strong> <?= htmlspecialchars($datos['edad']) ?></li>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($datos['nombre']) ?></li>
    </ul>

    <a href="formulario.php">Volver al formulario</a>
</body>

</html>