<?php
session_start();

$errores = $_SESSION['errores'] ?? [];
$previo  = $_SESSION['previo'] ?? [];

unset($_SESSION['errores'], $_SESSION['previo']);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Formulario</title>
</head>

<body>
    <h1>Formulario</h1>

    <?php if (count($errores) > 0): ?>
        <div style="color: red;">
            <?php foreach ($errores as $error): ?>
                <span><?= htmlspecialchars($error) ?></span><br>
            <?php endforeach; ?>
        </div>
        <br>
    <?php endif; ?>

    <form action="procesar.php" method="post">
        <label for="correo">Correo electroniko</label><br>
        <input type="text" id="correo" name="correo" value="<?= htmlspecialchars($previo['correo'] ?? '') ?>"><br><br>

        <label for="clave">Clave numerika</label><br>
        <input type="text" id="clave" name="clave" value="<?= htmlspecialchars($previo['clave'] ?? '') ?>"><br><br>

        <button type="submit">mandar</button>
    </form>
</body>

</html>