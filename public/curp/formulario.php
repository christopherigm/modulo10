<?php
session_start();

$errores = $_SESSION['errores'] ?? [];
$datos   = $_SESSION['datos'] ?? ['curp' => '', 'rfc' => ''];

unset($_SESSION['errores'], $_SESSION['datos']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>CURP y RFC</title>
</head>

<body>
    <h1>Formulario de registro</h1>

    <?php if (count($errores) > 0): ?>
        <div style="color: red;">
            <?php foreach ($errores as $error): ?>
                <span><?= $error ?></span></br>
            <?php endforeach; ?>
        </div>
        <br>
    <?php endif; ?>

    <form action="procesamiento.php" method="post">
        <label for="curp">CURP:</label><br>
        <input type="text" id="curp" name="curp" value="<?= htmlspecialchars($datos['curp']) ?>"><br><br>

        <label for="rfc">RFC:</label><br>
        <input type="text" id="rfc" name="rfc" value="<?= htmlspecialchars($datos['rfc']) ?>"><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>

</html>