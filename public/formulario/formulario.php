<?php
session_start();

$errores = $_SESSION['errores'] ?? [];
$datos   = $_SESSION['datos'] ?? ['nombre' => '', 'email' => '', 'edad' => ''];

unset($_SESSION['errores'], $_SESSION['datos']);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Formulario</title>
</head>

<body>
    <h1>Formulario de registro</h1>
    <p>Solo para mayores de 18 anios xd</p>

    <?php if (count($errores) > 0): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <br>
    <?php endif; ?>

    <form action="procesamiento.php" method="post">
        <label for="nombre">Nombre completo:</label><br>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>"><br><br>

        <label for="email">Direccion de correo electronico</label><br>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($datos['email']) ?>"><br><br>

        <label for="edad">Edad:</label><br>
        <input type="text" id="edad" name="edad" value="<?= htmlspecialchars($datos['edad']) ?>"><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>

</html>