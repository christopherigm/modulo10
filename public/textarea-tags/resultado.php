<?php
session_start();

$comentario = $_SESSION['resultado'] ?? null;

if ($comentario === null) {
    header('Location: form.php');
    exit;
}

unset($_SESSION['resultado']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gracias</title>
</head>

<body>
    <h1>Gracias por tu comment bro</h1>
    <div><?= $comentario ?></div>
    <br>
    <a href="form.php">Regresar xd</a>
</body>

</html>