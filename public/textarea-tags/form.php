<?php
session_start();

$error  = $_SESSION['error'] ?? '';
$previo = $_SESSION['previo'] ?? '';

unset($_SESSION['error'], $_SESSION['previo']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Comentarios</title>
</head>

<body>
    <h1>Comentarios xd</h1>

    <form action="procesar.php" method="post">
        <label for="comentario">Pon tu comentario:</label><br><br>
        <textarea id="comentario" name="comentario" rows="6" cols="80"><?= htmlspecialchars($previo) ?></textarea><br>

        <?php if ($error !== ''): ?>
            <span style="color: red;"><?= htmlspecialchars($error) ?></span><br>
        <?php else: ?>
            <br>
        <?php endif; ?>

        <i>Se permiten las siguientes etiquetas:&lt;b&gt;&lt;i&gt;&lt;p&gt;&lt;br&gt;&lt;ul&gt;&lt;ol&gt;&lt;li&gt;</i><br><br>

        <button type="submit">mandr</button>
    </form>
</body>

</html>