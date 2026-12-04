<?php

$planetas = [
    [
        'nombre' => 'Mercurio',
        'descripcion' => 'El planeta más cercano al Sol y el más pequeño del sistema solar.',
    ],
    [
        'nombre' => 'Venus',
        'descripcion' => 'Similar a la Tierra en tamaño y estructura, pero con una atmósfera muy densa y caliente.',
    ],
    [
        'nombre' => 'Tierra',
        'descripcion' => 'Nuestro planeta, el único conocido hasta ahora que alberga vida y agua líquida en superficie.',
    ],
    [
        'nombre' => 'Marte',
        'descripcion' => 'Conocido como el planeta rojo por el óxido de hierro en su superficie.',
    ],
    [
        'nombre' => 'Júpiter',
        'descripcion' => 'El planeta más grande del sistema solar, un gigante gaseoso con una gran mancha roja.',
    ],
    [
        'nombre' => 'Saturno',
        'descripcion' => 'Famoso por su extenso y brillante sistema de anillos compuestos de hielo y roca.',
    ],
    [
        'nombre' => 'Urano',
        'descripcion' => 'Un gigante de hielo que rota de lado, con un eje de inclinación muy pronunciado.',
    ],
    [
        'nombre' => 'Neptuno',
        'descripcion' => 'El planeta más lejano al Sol, caracterizado por sus fuertes vientos y tono azul profundo.',
    ],
];

$planetaElegido = $_GET['planeta'] ?? null;
$esValido = !is_null($planetaElegido) && array_key_exists($planetaElegido, $planetas);

if ($esValido) {
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>
    <?php if ($esValido): ?>
        <h2><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>
