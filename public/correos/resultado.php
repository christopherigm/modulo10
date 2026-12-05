<?php
session_start();

$resultado = $_SESSION['resultado'] ?? null;

if ($resultado === null) {
    header('Location: form.php');
    exit;
}

unset($_SESSION['resultado']);

$correo = strtolower($resultado['correo']);
$clave  = str_pad((string) $resultado['clave'], 6, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>

<body>
    <h1>Resultado</h1>
    <p>Correo electronico: <?= htmlspecialchars($correo) ?></p>
    <p>Clave numerica: <?= htmlspecialchars($clave) ?></p>
    <a href="form.php">regresar xd</a>
</body>

</html>