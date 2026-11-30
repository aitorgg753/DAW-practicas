<?php
// CONTROL DE ACCESO Y CARGA DE MENSAJES DEL ANUNCIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$anuncio = null;
$mensajes = [];
$error = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $error = $resUsuario['error'];
} elseif ($resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu cuenta de usuario en la base de datos.';
} elseif (!isset($_GET['id']) || $_GET['id'] === '') {
    $error = 'No se ha indicado ningún identificador de anuncio.';
} elseif (!is_string($_GET['id'])) {
    $error = 'El identificador de anuncio no tiene un formato válido.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idNum = validar_id_positivo($_GET['id']);
    if ($idNum === null) {
        $error = 'El identificador de anuncio debe ser un número entero positivo.';
    } else {
        $resAnuncio = obtener_anuncio_propietario($idNum, $idUsuario);
        if (!$resAnuncio['ok']) {
            $error = $resAnuncio['error'];
        } elseif ($resAnuncio['datos'] === null) {
            $error = 'No tienes permiso para ver los mensajes de este anuncio o el anuncio no existe.';
        } else {
            $anuncio = $resAnuncio['datos'];
            $resMensajes = obtener_mensajes_anuncio($idNum, $idUsuario);
            if (!$resMensajes['ok']) {
                $error = $resMensajes['error'];
            } else {
                $mensajes = $resMensajes['datos'];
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
    <title><?= $anuncio !== null ? 'Mensajes de ' . e($anuncio['Titulo']) . ' - PI Pisos e Inmuebles' : 'Mensajes del anuncio - PI Pisos e Inmuebles' ?></title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/mensajes.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <?php if ($error !== ''): ?>
            <section>
                <h2>Mensajes del anuncio</h2>
                <p style="text-align: center;"><?= e($error) ?></p>
                <p style="text-align: center;"><a href="misAnuncios.php">Volver a mis anuncios</a></p>
            </section>
        <?php else: ?>
            <h2>Mensajes recibidos en el anuncio</h2>

            <section>
                <article class="tarjeta" style="padding: 15px;">
                    <h3><?= e($anuncio['Titulo']) ?></h3>
                    <p><strong>Ubicación:</strong> <?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['NomPais']) ?></p>
                    <p><strong>Precio:</strong> <?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></p>
                    <p><strong>Total de mensajes recibidos:</strong> <?= count($mensajes) ?></p>
                </article>

                <?php if (empty($mensajes)): ?>
                    <p style="text-align: center;">Este anuncio todavía no ha recibido ningún mensaje.</p>
                <?php else: ?>
                    <?php $cont = 0; ?>
                    <?php foreach ($mensajes as $msg): ?>
                        <?php $cont++; ?>
                        <article class="tarjeta">
                            <h4>Mensaje <?= $cont ?></h4>
                            <p><strong>Tipo:</strong> <?= e($msg['NomTMensaje']) ?></p>
                            <p><strong>Texto:</strong> <?= e($msg['Texto']) ?></p>
                            <p><strong>Fecha:</strong> <?= e(formatear_fecha_es($msg['FRegistro'], true)) ?></p>
                            <p><strong>Remitente:</strong> <a href="perfilUsuario.php?id=<?= (int)$msg['IdUsuOrigen'] ?>"><?= e($msg['UsuOrigenNombre']) ?></a></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>

                <p style="text-align: center; margin-top: 15px;">
                    <a href="verAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Volver a ver anuncio</a> |
                    <a href="misAnuncios.php">Volver a mis anuncios</a>
                </p>
            </section>
        <?php endif; ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
