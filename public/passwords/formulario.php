<?php
session_start();

$errores = $_SESSION['errores'] ?? [];

unset($_SESSION['errores']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Contrasenas</title>
</head>

<body>
    <h1>Formulario pa crear passwords</h1>

    <?php if (count($errores) > 0): ?>
        <div style="color: red;">
            <?php foreach ($errores as $error): ?>
                <span><?= $error ?></span></br>
            <?php endforeach; ?>
        </div>
        <br>
    <?php endif; ?>

    <form action="procesamiento.php" method="post">
        <label for="password">Crea tu contrasena:</label><br>
        <input type="password" id="password" name="password"><br><br>

        <label for="confirmar">confirma tu contrasena:</label><br>
        <input type="password" id="confirmar" name="confirmar"><br><br>

        <p>la contrasena debe contener:</p>
        <ul>
            <li>Al menos una letra minuscula</li>
            <li>Al menos una letra mayuscula</li>
            <li>Al menos un numero</li>
            <li>Al menos un caracter especial</li>
            <li>No puede contener espacios en blanco ni saltos de linea</li>
            <li>Debe tener una longitud minima de 8 y 24 caracteres como maximo.</li>
        </ul>
        <br>

        <button type="submit">Enviar</button>
    </form>
</body>

</html>