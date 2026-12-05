<?php
$cerrar_sesion_url = "cerrar-sesion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>
        <a href="<?php echo htmlspecialchars($cerrar_sesion_url) ?>">
            Cerrar sesión
        </a>
    </p>
</body>
</html>
