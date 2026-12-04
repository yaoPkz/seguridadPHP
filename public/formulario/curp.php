
<?php
$errores = [];
$curp = '';
$rfc = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $curp = strtoupper(trim($_POST['curp'] ?? ''));
    $rfc = strtoupper(trim($_POST['rfc'] ?? ''));

    // Expresión regular para validar CURP
    $regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/';

    // Expresión regular para validar RFC con o sin homoclave
    $regexRFC = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/';

    // Validar CURP
    if (empty($curp)) {
        $errores[] = "La CURP es obligatoria.";
    } elseif (!preg_match($regexCURP, $curp)) {
        $errores[] = "La CURP no tiene un formato válido.";
    }

    // Validar RFC
    if (empty($rfc)) {
        $errores[] = "El RFC es obligatorio.";
    } elseif (!preg_match($regexRFC, $rfc)) {
        $errores[] = "El RFC no tiene un formato válido.";
    }

}
?>

<h1>Formulario de registro con CURP y RFC</h1>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errores)): ?>

    <h2>Registro de CURP y RFC exitoso</h2>

    <ul>
        <li>CURP: <?= htmlspecialchars($curp) ?></li>
        <li>RFC: <?= htmlspecialchars($rfc) ?></li>
    </ul>

    <a href="form.php">Volver al formulario de captura</a>

<?php else: ?>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form method="POST">

        <label>CURP:</label><br>
        <input type="text" name="curp" maxlength="18"
               value="<?= htmlspecialchars($curp) ?>"><br><br>

        <label>RFC:</label><br>
        <input type="text" name="rfc" maxlength="13"
               value="<?= htmlspecialchars($rfc) ?>"><br><br>

        <button type="submit">Enviar</button>

    </form>

<?php endif; ?>

