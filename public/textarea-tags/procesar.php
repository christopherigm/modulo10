<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$comentario = trim(filter_input(INPUT_POST, 'comentario') ?? '');

$sinPermitidas = preg_replace('#</?(b|i|p|br|ul|ol|li)\s*/?>#i', '', $comentario);

$error = '';

if ($comentario === '') {
    $error = 'El comentario es obligatorio carnal';
} elseif ($sinPermitidas !== strip_tags($sinPermitidas)) {
    $error = 'Solo se permiten las etiquetas en la lista, amigo';
}

if ($error !== '') {
    $_SESSION['error']  = $error;
    $_SESSION['previo'] = $comentario;
    header('Location: form.php');
    exit;
}

$_SESSION['resultado'] = $comentario;

header('Location: resultado.php');
exit;
