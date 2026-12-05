<?php
$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,',
];

$procesados = [];
foreach ($correos as $correo) {
    $revisado = [
        'original' => $correo,
        'limpio'   => null,
        'valido'   => null,
        'estatus'  => null,
        'mensaje'  => null,
    ];

    $limpio = filter_var($correo, FILTER_SANITIZE_EMAIL);
    $revisado['limpio'] = $limpio;

    $validado = filter_var($correo, FILTER_VALIDATE_EMAIL);
    $revisado['valido'] = $validado;

    if ($validado !== false) {
        $revisado['estatus'] = 'OK';
        $revisado['mensaje'] = 'Todo bien con este, carnal!';
    } elseif (filter_var($limpio, FILTER_VALIDATE_EMAIL) !== false) {
        $revisado['estatus'] = 'REVISAR';
        $revisado['mensaje'] = 'Revisar este correo bro';
    } else {
        $revisado['estatus'] = 'INVALIDO';
        $revisado['mensaje'] = 'Esto ni siquiera es un correo xd';
    }

    $procesados[] = $revisado;
}

$estilos = [
    'OK'       => 'background-color: green; color: white;',
    'REVISAR'  => 'background-color: orange; color: white;',
    'INVALIDO' => 'color: red;',
];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Limpiar Korreos</title>
</head>

<body>
    <h1>Limpiar Korreos xd</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Original</th>
                <th>Limpio</th>
                <th>Validado</th>
                <th>Estatus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($procesados as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['original']) ?></td>
                    <td><?= htmlspecialchars($r['limpio'] ?? '') ?></td>
                    <td><?= $r['valido'] !== false ? htmlspecialchars($r['valido'] ?? '') : '&nbsp;' ?></td>
                    <td style="font-weight: bold; <?= $estilos[$r['estatus']] ?? '' ?>"><?= $r['mensaje'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>