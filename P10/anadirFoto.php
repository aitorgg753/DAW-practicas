<?php
// CONTROL DE ACCESO Y CARGA DE ANUNCIOS DEL USUARIO PARA ANADIR FOTO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$erroresForm = flash_leer('anadir_foto_errores');
$datosForm = flash_leer('anadir_foto_datos');
if (!is_array($erroresForm)) {
    $erroresForm = [];
}
if (!is_array($datosForm)) {
    $datosForm = [];
}

$error = '';
$anunciosUsuario = [];
$anuncioPreseleccionado = null;
$bloqueado = false;

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $error = $resUsuario['error'];
} elseif ($resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu cuenta de usuario en la base de datos.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];

    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $idNum = validar_id_positivo($_GET['id']);
        if ($idNum === null) {
            $error = 'El identificador del anuncio debe ser un número entero positivo.';
        } else {
            $resProp = obtener_anuncio_propietario($idNum, $idUsuario);
            if (!$resProp['ok']) {
                $error = $resProp['error'];
            } elseif ($resProp['datos'] === null) {
                $error = 'No tienes permiso para añadir fotos a este anuncio o el anuncio no existe.';
            } else {
                $anuncioPreseleccionado = $resProp['datos'];
                $bloqueado = true;
            }
        }
    } else {
        $resAnuncios = obtener_anuncios_usuario($idUsuario);
        if (!$resAnuncios['ok']) {
            $error = $resAnuncios['error'];
        } else {
            $anunciosUsuario = $resAnuncios['datos'];
        }
    }
}

$valAnuncio = isset($datosForm['anuncio']) ? (string)$datosForm['anuncio'] : '';
$valTextoAlt = isset($datosForm['texto_alt']) ? (string)$datosForm['texto_alt'] : '';
$valTituloFoto = isset($datosForm['titulo_foto']) ? (string)$datosForm['titulo_foto'] : '';

$title = 'Añadir foto a anuncio - PI Pisos e Inmuebles';
$cssAdicional = 'registro.css';
$esPrivada = true;

if (file_exists(__DIR__ . '/inc/cabecera.php')) {
    require_once(__DIR__ . '/inc/cabecera.php');
}
if (file_exists(__DIR__ . '/inc/inicio.php')) {
    require_once(__DIR__ . '/inc/inicio.php');
}
?>

<section>
    <h2>Añadir foto a un anuncio</h2>

    <?php if ($error !== ''): ?>
        <p style="color: red; font-weight: bold;"><?= e($error) ?></p>
        <p style="margin-top: 20px; text-align: center;">
            <a href="misAnuncios.php">Volver a mis anuncios</a>
        </p>
    <?php elseif (!$bloqueado && empty($anunciosUsuario)): ?>
        <p>Todavía no tienes anuncios publicados. Crea un anuncio antes de añadir fotografías.</p>
        <p style="margin-top: 20px; text-align: center;">
            <a href="crearAnuncio.php">Crear anuncio</a> | <a href="menu-usuario.php">Volver al menú de usuario</a>
        </p>
    <?php else: ?>
        <p>Completa el formulario para asociar una nueva fotografía a tu anuncio.</p>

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

        <form action="respuesta-anadirFoto.php" method="post" novalidate>
            <?php if ($bloqueado && $anuncioPreseleccionado !== null): ?>
                <input type="hidden" name="desde_id" value="<?= (int)$anuncioPreseleccionado['IdAnuncio'] ?>">
            <?php endif; ?>

            <label for="anuncio">Anuncio al que se añade la foto (*):</label>
            <?php if ($bloqueado && $anuncioPreseleccionado !== null): ?>
                <select id="anuncio" name="anuncio_mostrar" disabled>
                    <option value="<?= (int)$anuncioPreseleccionado['IdAnuncio'] ?>" selected>
                        <?= e($anuncioPreseleccionado['Titulo']) ?> (<?= e($anuncioPreseleccionado['Ciudad']) ?> - <?= e(formatear_precio_anuncio($anuncioPreseleccionado['Precio'], $anuncioPreseleccionado['NomTAnuncio'])) ?>)
                    </option>
                </select>
                <input type="hidden" name="anuncio" value="<?= (int)$anuncioPreseleccionado['IdAnuncio'] ?>">
                <small style="color: var(--color-texto-suave);">Anuncio seleccionado automáticamente desde la ficha del anuncio.</small>
            <?php else: ?>
                <select id="anuncio" name="anuncio">
                    <option value="">-- Selecciona un anuncio --</option>
                    <?php foreach ($anunciosUsuario as $item): ?>
                        <option value="<?= (int)$item['IdAnuncio'] ?>"<?= ($valAnuncio === (string)$item['IdAnuncio']) ? ' selected' : '' ?>>
                            <?= e($item['Titulo']) ?> (<?= e($item['Ciudad']) ?> - <?= e(formatear_precio_anuncio($item['Precio'], $item['NomTAnuncio'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <label for="foto">Fotografía (*):</label>
            <small style="color: var(--color-texto-suave);">En esta práctica selecciona un fichero de imagen que exista en la carpeta <code>img/</code> del servidor.</small>
            <input type="file" id="foto" name="foto" accept="image/*">

            <label for="titulo_foto">Título de la foto (*):</label>
            <input type="text" id="titulo_foto" name="titulo_foto" placeholder="Ejemplo: Salón principal" value="<?= e($valTituloFoto) ?>">

            <label for="texto_alt">Texto alternativo (*):</label>
            <small style="color: var(--color-texto-suave);">Mínimo 10 caracteres. No puede empezar por palabras redundantes como "foto", "imagen" o "texto".</small>
            <input type="text" id="texto_alt" name="texto_alt" placeholder="Ejemplo: Vista panorámica del salón con ventanales" value="<?= e($valTextoAlt) ?>">

            <button type="submit">Guardar foto</button>
            <button type="reset">Borrar datos</button>
        </form>

        <p style="margin-top: 20px; text-align: center;">
            <a href="menu-usuario.php">Volver al menú de usuario</a>
        </p>
    <?php endif; ?>
</section>

<?php
if (file_exists(__DIR__ . '/inc/pie.php')) {
    require_once(__DIR__ . '/inc/pie.php');
}
?>
