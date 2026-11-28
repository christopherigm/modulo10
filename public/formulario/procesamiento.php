<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

$datos = [
    'nombre' => trim($_POST['nombre'] ?? ''),
    'email'  => trim($_POST['email'] ?? ''),
    'edad'   => trim($_POST['edad'] ?? ''),
];

$errores = [];

if (filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errores[] = 'La direccion de correo electronico no es valida.';
}

$edad = filter_var($datos['edad'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 18, 'max_range' => 99],
]);

if ($edad === false) {
    $errores[] = 'Debe ser mayor a 18 anios compa xd.';
}

if ($datos['nombre'] === '') {
    $errores[] = 'El nombre es obligatorio.';
}

$_SESSION['datos'] = $datos;

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    header('Location: formulario.php');
    exit;
}

header('Location: resultado.php');
exit;
