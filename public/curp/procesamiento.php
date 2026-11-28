<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulario.php');
    exit;
}

$datos = [
    'curp' => strtoupper(trim($_POST['curp'] ?? '')),
    'rfc'  => strtoupper(trim($_POST['rfc'] ?? '')),
];

$regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/i';
$regexRFC  = '/^[A-Z\x{D1}&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/iu';

$errores = [];

if (!preg_match($regexCURP, $datos['curp'])) {
    $errores[] = 'CURP no valida bro.';
}

if (!preg_match($regexRFC, $datos['rfc'])) {
    $errores[] = 'Tu RFC no es valido compa.';
}

$_SESSION['datos'] = $datos;

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    header('Location: formulario.php');
    exit;
}

header('Location: resultado.php');
exit;
