
<?php
$errores = [];
$correcto = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // Validar que la contraseña no esté vacía
    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria.";
    } else {

        // Validar letra minúscula
        if (!preg_match('/[a-z]/', $password)) {
            $errores[] = "Falta al menos una letra minúscula.";
        }

        // Validar letra mayúscula
        if (!preg_match('/[A-Z]/', $password)) {
            $errores[] = "Falta al menos una letra mayúscula.";
        }

        // Validar número
        if (!preg_match('/[0-9]/', $password)) {
            $errores[] = "Falta al menos un número.";
        }

        // Validar carácter especial
        if (!preg_match('/[^a-zA-Z0-9\s]/', $password)) {
            $errores[] = "Falta al menos un carácter especial.";
        }

        // Validar espacios en blanco
        if (preg_match('/\s/', $password)) {
            $errores[] = "La contraseña no puede contener espacios ni saltos de línea.";
        }

        // Validar longitud
        $longitud = strlen($password);

        if ($longitud < 8 || $longitud > 24) {
            $errores[] = "La contraseña debe tener entre 8 y 24 caracteres.";
        }
    }

    // Validar confirmación
    if (empty($confirmar)) {
        $errores[] = "Debes confirmar la contraseña.";
    } elseif ($password !== $confirmar) {
        $errores[] = "La confirmación de contraseña no coincide.";
    }

    // Comprobar si no existen errores
    if (empty($errores)) {
        $correcto = true;
    }
}
?>

<h1>Formulario para crear contraseñas</h1>

<?php if ($correcto): ?>

    <h2 style="color: green;">¡Contraseña creada correctamente!</h2>

<?php else: ?>

    <?php if (!empty($errores)): ?>
        <h3 style="color: red;">Se encontraron los siguientes errores:</h3>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">

        <label>Crea tu contraseña:</label><br>
        <input type="password" name="password"><br><br>

        <label>Confirma tu contraseña:</label><br>
        <input type="password" name="confirmar"><br><br>

        <p>Ayuda: La contraseña debe contener:</p>

        <ul>
            <li>Al menos una letra minúscula.</li>
            <li>Al menos una letra mayúscula.</li>
            <li>Al menos un número.</li>
            <li>Al menos un carácter especial.</li>
            <li>No puede contener espacios en blanco ni saltos de línea.</li>
            <li>Debe tener una longitud mínima de 8 y 24 caracteres como máximo.</li>
        </ul>

        <button type="submit">Crear contraseña</button>

    </form>

<?php endif; ?>

