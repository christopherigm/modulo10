<?php
session_start();

$passwordOk = $_SESSION['password_ok'] === 'ei' ?? false;

if (!$passwordOk) {
    header('Location: formulario.php');
    exit;
}

unset($_SESSION['password_ok']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>password creada</title>
</head>

<body>
    <h1>password creada correctamente!</h1>

    <a href="formulario.php">Crear otra xd</a>
</body>

</html>