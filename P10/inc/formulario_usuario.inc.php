<?php
// FORMULARIO COMPARTIDO DE REGISTRO Y MIS DATOS
require_once(__DIR__ . '/consultas.php');
require_once(__DIR__ . '/listasDesplegables.inc.php');

$resPaisesForm = obtener_paises();
$listaPaisesForm = $resPaisesForm['ok'] ? $resPaisesForm['datos'] : [];
$errorBdPaises = $resPaisesForm['ok'] ? '' : $resPaisesForm['error'];

$modoForm = isset($modoFormulario) ? (string)$modoFormulario : 'registro';
$esModificar = ($modoForm === 'modificar');
$actionForm = $esModificar ? 'respuesta-misDatos.php' : 'respuesta-registro.php';
$textoBtn = isset($textoBoton) ? (string)$textoBoton : ($esModificar ? 'Guardar cambios' : 'Enviar registro');
$datosForm = isset($datos) && is_array($datos) ? $datos : [];
$erroresForm = isset($errores) && is_array($errores) ? $errores : [];
$exitoForm = isset($mensajeExito) ? (string)$mensajeExito : '';

$valorNombre = isset($datosForm['nombre']) ? (string)$datosForm['nombre'] : '';
$valorEmail = isset($datosForm['email']) ? (string)$datosForm['email'] : '';
$valorSexo = isset($datosForm['sexo']) ? (string)$datosForm['sexo'] : '';
$valorFecha = isset($datosForm['fecha_nacimiento']) ? (string)$datosForm['fecha_nacimiento'] : '';
$valorCiudad = isset($datosForm['ciudad']) ? (string)$datosForm['ciudad'] : '';
$valorPais = isset($datosForm['pais']) ? (string)$datosForm['pais'] : '';
$valorFoto = isset($datosForm['foto']) ? (string)$datosForm['foto'] : '';
?>

<?php if ($errorBdPaises !== ''): ?>
    <p style="color: red; font-weight: bold;"><?= e($errorBdPaises) ?></p>
<?php endif; ?>

<?php if (!empty($erroresForm)): ?>
    <div style="color: red; margin-bottom: 15px;">
        <p><strong>Se han encontrado errores:</strong></p>
        <ul>
            <?php foreach ($erroresForm as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($exitoForm !== ''): ?>
    <div style="color: green; margin-bottom: 15px;">
        <p><strong><?= e($exitoForm) ?></strong></p>
    </div>
<?php endif; ?>

<form id="formRegistro" action="<?= e($actionForm) ?>" method="post" novalidate>
    <label for="nombre">Nombre de usuario (*):</label>
    <small class="texto-ayuda">Entre 3 y 15 caracteres. Solo letras inglesas y números. No puede empezar por número.</small>
    <input type="text" id="nombre" name="nombre" value="<?= e($valorNombre) ?>">

    <?php if ($esModificar): ?>
        <label for="password">Nueva contraseña (opcional):</label>
        <small class="texto-ayuda">Déjala vacía si no deseas cambiarla. Entre 6 y 15 caracteres con mayúscula, minúscula y número.</small>
        <input type="password" id="password" name="password">

        <label for="repetir_password">Repetir nueva contraseña:</label>
        <small class="texto-ayuda">Debe coincidir con la nueva contraseña.</small>
        <input type="password" id="repetir_password" name="repetir_password">
    <?php else: ?>
        <label for="password">Contraseña (*):</label>
        <small class="texto-ayuda">Entre 6 y 15 caracteres. Al menos una mayúscula, una minúscula y un número. Letras inglesas, números, guion (-) y guion bajo (_).</small>
        <input type="password" id="password" name="password">

        <label for="repetir_password">Repetir contraseña (*):</label>
        <small class="texto-ayuda">Debe coincidir con la contraseña anterior.</small>
        <input type="password" id="repetir_password" name="repetir_password">
    <?php endif; ?>

    <label for="email">Dirección de email (*):</label>
    <small class="texto-ayuda">Formato usuario@dominio (máximo 254 caracteres). Ej: usuario@ejemplo.com</small>
    <input type="text" id="email" name="email" value="<?= e($valorEmail) ?>">

    <label for="sexo">Sexo (*):</label>
    <small class="texto-ayuda">Selecciona una opción de la lista.</small>
    <select id="sexo" name="sexo">
        <option value="">Selecciona una opción</option>
        <option value="femenino"<?= $valorSexo === 'femenino' ? ' selected' : '' ?>>Femenino</option>
        <option value="masculino"<?= $valorSexo === 'masculino' ? ' selected' : '' ?>>Masculino</option>
        <option value="otro"<?= $valorSexo === 'otro' ? ' selected' : '' ?>>Otro</option>
    </select>

    <label for="fecha_nacimiento">Fecha de nacimiento (*):</label>
    <small class="texto-ayuda">Formato DD/MM/AAAA. Debes tener al menos 18 años cumplidos a fecha de hoy.</small>
    <input type="text" id="fecha_nacimiento" name="fecha_nacimiento" placeholder="DD/MM/AAAA" value="<?= e($valorFecha) ?>">

    <label for="ciudad">Ciudad de residencia (opcional):</label>
    <input type="text" id="ciudad" name="ciudad" value="<?= e($valorCiudad) ?>">

    <label for="pais">País de residencia (opcional):</label>
    <?php mostrar_select_paises($listaPaisesForm, $valorPais, 'pais', 'pais', 'Selecciona un país'); ?>

    <label for="foto">Foto de perfil (opcional):</label>
    <?php if ($esModificar): ?>
        <?php if ($valorFoto !== ''): ?>
            <img src="<?= e($valorFoto) ?>" alt="Foto de perfil de <?= e($valorNombre) ?>" style="max-width: 150px; display: block; margin-bottom: 10px; border-radius: 8px;">
        <?php else: ?>
            <p>No tienes ninguna foto de perfil asignada.</p>
        <?php endif; ?>
    <?php endif; ?>
    <input type="file" id="foto" name="foto" accept="image/*">

    <?php if ($esModificar): ?>
        <label for="password_actual">Contraseña actual (*):</label>
        <small class="texto-ayuda">Obligatoria para confirmar la modificación de tus datos.</small>
        <input type="password" id="password_actual" name="password_actual">
    <?php endif; ?>

    <button type="submit"><?= e($textoBtn) ?></button>
    <button type="reset">Borrar formulario</button>
</form>
