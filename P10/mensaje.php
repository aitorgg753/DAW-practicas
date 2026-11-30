<?php
// CONTROL DE ACCESO Y FORMULARIO ENVIAR MENSAJE
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/listasDesplegables.inc.php');

$resTipos = obtener_tipos_mensajes();
$listaTipos = $resTipos['ok'] ? $resTipos['datos'] : [];
$errorBd = $resTipos['ok'] ? '' : $resTipos['error'];

$anuncioDestino = null;
if (isset($_GET['id']) && is_string($_GET['id'])) {
    $idAnuncio = validar_id_positivo($_GET['id']);
    if ($idAnuncio !== null) {
        $resAnuncio = obtener_anuncio($idAnuncio);
        if ($resAnuncio['ok'] && $resAnuncio['datos'] !== null) {
            $anuncioDestino = $resAnuncio['datos'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Enviar mensaje - PI Pisos e Inmuebles</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/global.css" rel="stylesheet">
    <link href="css/mensaje.css" rel="stylesheet">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <form action="mensajeRes.php" class="tarjeta" method="post" novalidate>
            <h2>Enviar un mensaje</h2>

            <?php if ($anuncioDestino !== null): ?>
                <p><strong>Anuncio:</strong> <?= e($anuncioDestino['Titulo']) ?></p>
                <p><strong>Para:</strong> <?= e($anuncioDestino['NomUsuario']) ?></p>
                <input type="hidden" name="idAnuncio" value="<?= (int)$anuncioDestino['IdAnuncio'] ?>">
            <?php else: ?>
                <p style="color: red;">No se ha seleccionado un anuncio válido al que enviar el mensaje.</p>
            <?php endif; ?>

            <?php if ($errorBd !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorBd) ?></p>
            <?php endif; ?>

            <label for="tipoMensaje">Tipo de mensaje</label>
            <?php mostrar_select_tipos_mensajes($listaTipos, '', 'tipoMensaje', 'tipoMensaje', 'borde'); ?>

            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" class="borde" name="mensaje"></textarea>
            <button type="submit">Enviar mensaje</button>
        </form>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
