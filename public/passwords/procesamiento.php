<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

$newPassword = $_POST['password'] ?? '';
$confirmar   = $_POST['confirmar'] ?? '';

$regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/D';

$errores = [];

if (empty($newPassword)) {
    $errores[] = 'La nueva contrasena es obligatoria, no escribiste nada bro!';
} elseif (preg_match($regexNewPassword, $newPassword) !== 1) {
    $errores[] = 'Tu contrasena fea no cumple con las reglas compa.';
}

if ($newPassword !== $confirmar) {
    $errores[] = 'Las contrasenas no coinciden bro.';
}

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    header('Location: formulario.php');
    exit;
}

$_SESSION['password_ok'] = 'ei';

header('Location: resultado.php');
exit;
