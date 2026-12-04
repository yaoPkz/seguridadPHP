
<?php
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 18, 'max_range' => 99],
    ]);

    if ($nombre === null || trim($nombre) === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if ($email === null || $email === false) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }

    if ($edad === null || $edad === false) {
        $errores[] = 'Debe ser mayor o igual a 18 años y menor o igual a 99.';
    }
}
?>

<h1>Formulario de registro al boletín</h1>
<p>Solo para mayores de 18 años</p>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errores)): ?>

    <h2>Registro exitoso</h2>
    <ul>
        <li>Nombre: <?= $nombre ?></li>
        <li>Email: <?= $email ?></li>
        <li>Edad: <?= $edad ?></li>
    </ul>

    <a href="form-01.php">Volver al formulario</a>

<?php else: ?>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">

        <label>Nombre completo:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Dirección de correo electrónico:</label><br>
        <input type="email" name="email"><br><br>

        <label>Edad:</label><br>
        <input type="number" name="edad"><br><br>

        <button type="submit">Enviar</button>

    </form>

<?php endif; ?>

