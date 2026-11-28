<?php
$planetas = [
    [
        'nombre'      => 'Mercurio',
        'descripcion' => 'El planeta mas cercano al Sol.',
    ],
    [
        'nombre'      => 'Venus',
        'descripcion' => 'Similar a la Tierra en tamano.',
    ],
    [
        'nombre'      => 'Tierra',
        'descripcion' => 'El unico planeta conocido con vida xd.',
    ],
    [
        'nombre'      => 'Marte',
        'descripcion' => 'Conocido como el planeta rojo.',
    ],
    [
        'nombre'      => 'Jupiter',
        'descripcion' => 'El planeta mas grande del sistema solar.',
    ],
    [
        'nombre'      => 'Saturno',
        'descripcion' => 'Famoso por sus anillos.',
    ],
    [
        'nombre'      => 'Urano',
        'descripcion' => 'Gira acostado sobre su eje.',
    ],
    [
        'nombre'      => 'Neptuno',
        'descripcion' => 'El planeta mas lejano del Sol.',
    ],
];

$indice = filter_input(INPUT_GET, 'planeta', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => count($planetas) - 1],
]);

$planeta = is_int($indice) ? $planetas[$indice] : null;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Planetas</title>
</head>

<body>
    <h1>Planetas</h1>

    <?php if ($planeta !== null): ?>
        <h2><?= $planeta['nombre'] ?></h2>
        <p><?= $planeta['descripcion'] ?></p>
    <?php else: ?>
        <p>Indique un numero valido de planeta (0 al <?= count($planetas) - 1 ?>) para conocer su descripcion.</p>
    <?php endif; ?>
</body>

</html>