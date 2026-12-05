<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$correoTexto = trim(filter_input(INPUT_POST, 'correo') ?? '');
$claveTexto  = trim(filter_input(INPUT_POST, 'clave') ?? '');

$correo = filter_var($correoTexto, FILTER_VALIDATE_EMAIL);
$clave  = filter_var($claveTexto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$errores = [];

if ($correoTexto === '') {
    $errores[] = 'Hay ke poner un corre carnal.';
} elseif ($correo === false) {
    $errores[] = 'El formato de tu correo no es valido bro.';
}

if ($claveTexto === '') {
    $errores[] = 'La clave numerica es de afuerzas.';
} elseif ($clave === false) {
    $errores[] = 'Bro, tu clave no puede ser negativa como tu we.';
}

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    $_SESSION['previo']  = ['correo' => $correoTexto, 'clave' => $claveTexto];
    header('Location: form.php');
    exit;
}

$_SESSION['resultado'] = ['correo' => $correo, 'clave' => $clave];

header('Location: resultado.php');
exit;
