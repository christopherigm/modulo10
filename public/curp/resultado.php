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
    <title>Registro completo</title>
</head>

<body>
    <h1>Registro de CURP y RFC completo!</h1>

    <ul>
        <li><strong>CURP:</strong> <?= htmlspecialchars($datos['curp']) ?></li>
        <li><strong>RFC:</strong> <?= htmlspecialchars($datos['rfc']) ?></li>
    </ul>

    <a href="formulario.php">Volver al formulario</a>
</body>

</html>