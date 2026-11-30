<?php
// CONFIRMACION DE ELIMINAR ANUNCIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$anuncio = null;
$numFotos = 0;
$error = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu usuario.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idNum = isset($_GET['id']) ? validar_id_positivo($_GET['id']) : null;

    if ($idNum === null) {
        $error = 'Identificador de anuncio no válido.';
    } else {
        $resAnuncio = obtener_anuncio_propietario($idNum, $idUsuario);
        if (!$resAnuncio['ok']) {
            $error = $resAnuncio['error'];
        } elseif ($resAnuncio['datos'] === null) {
            $error = 'No tienes permiso para eliminar este anuncio o el anuncio no existe.';
        } else {
            $anuncio = $resAnuncio['datos'];
            $resFotos = obtener_fotos($idNum);
            if ($resFotos['ok']) {
                $numFotos = count($resFotos['datos']);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar anuncio - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Eliminar anuncio</h2>

            <?php if ($error !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($error) ?></p>
                <p><a href="misAnuncios.php">Volver a mis anuncios</a></p>
            <?php else: ?>
                <p>¿Estás seguro de que quieres eliminar este anuncio y todos sus datos asociados (fotos, mensajes y solicitudes)?</p>
                <ul>
                    <li><strong>Título:</strong> <?= e($anuncio['Titulo']) ?></li>
                    <li><strong>Ubicación:</strong> <?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['NomPais']) ?></li>
                    <li><strong>Precio:</strong> <?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></li>
                    <li><strong>Fotos adicionales asociadas:</strong> <?= $numFotos ?></li>
                </ul>

                <form action="respuesta-eliminarAnuncio.php" method="post" novalidate style="margin-top: 15px;">
                    <input type="hidden" name="idAnuncio" value="<?= (int)$anuncio['IdAnuncio'] ?>">
                    <button type="submit">Sí, eliminar anuncio</button>
                </form>

                <p style="margin-top: 15px;">
                    <a href="verAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Cancelar y volver al anuncio</a>
                </p>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
