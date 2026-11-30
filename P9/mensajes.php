<?php
// CONTROL DE ACCESO Y CARGA DE MIS MENSAJES
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$error = '';
$enviados = [];
$recibidos = [];

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $error = $resUsuario['error'];
} elseif ($resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu cuenta de usuario en la base de datos.';
} else {
    $resMsg = obtener_mensajes_usuario((int)$resUsuario['datos']['IdUsuario']);
    if (!$resMsg['ok']) {
        $error = $resMsg['error'];
    } else {
        $enviados = $resMsg['datos']['enviados'];
        $recibidos = $resMsg['datos']['recibidos'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Mis mensajes - PI Pisos e Inmuebles</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/global.css" rel="stylesheet">
    <link href="css/mensajes.css" rel="stylesheet">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>

    <main>
        <h2>Mis mensajes</h2>

        <?php if ($error !== ''): ?>
            <section>
                <p style="text-align: center; color: red; font-weight: bold;"><?= e($error) ?></p>
            </section>
        <?php else: ?>
            <section>
                <h3>Mensajes enviados</h3>
                <p style="text-align: center;"><strong>Total de mensajes enviados:</strong> <?= count($enviados) ?></p>

                <?php if (empty($enviados)): ?>
                    <p style="text-align: center;">No has enviado ningún mensaje todavía.</p>
                <?php else: ?>
                    <?php $cont = 0; ?>
                    <?php foreach ($enviados as $fila): ?>
                        <?php $cont++; ?>
                        <article class="tarjeta">
                            <h4>Mensaje <?= $cont ?></h4>
                            <p><strong>Tipo:</strong> <?= e($fila['NomTMensaje']) ?></p>
                            <p><strong>Texto:</strong> <?= e($fila['Texto']) ?></p>
                            <p><strong>Fecha:</strong> <?= e(formatear_fecha_es($fila['FRegistro'], true)) ?></p>
                            <p><strong>Destinatario:</strong> <a href="perfilUsuario.php?id=<?= (int)$fila['IdOtroUsuario'] ?>"><?= e($fila['OtroUsuario']) ?></a></p>
                            <p><strong>Anuncio:</strong> <a href="detalle.php?id=<?= (int)$fila['Anuncio'] ?>"><?= e($fila['TituloAnuncio']) ?></a></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <section>
                <h3>Mensajes recibidos</h3>
                <p style="text-align: center;"><strong>Total de mensajes recibidos:</strong> <?= count($recibidos) ?></p>

                <?php if (empty($recibidos)): ?>
                    <p style="text-align: center;">No has recibido ningún mensaje todavía.</p>
                <?php else: ?>
                    <?php $cont = 0; ?>
                    <?php foreach ($recibidos as $fila): ?>
                        <?php $cont++; ?>
                        <article class="tarjeta">
                            <h4>Mensaje <?= $cont ?></h4>
                            <p><strong>Tipo:</strong> <?= e($fila['NomTMensaje']) ?></p>
                            <p><strong>Texto:</strong> <?= e($fila['Texto']) ?></p>
                            <p><strong>Fecha:</strong> <?= e(formatear_fecha_es($fila['FRegistro'], true)) ?></p>
                            <p><strong>Remitente:</strong> <a href="perfilUsuario.php?id=<?= (int)$fila['IdOtroUsuario'] ?>"><?= e($fila['OtroUsuario']) ?></a></p>
                            <p><strong>Anuncio:</strong> <a href="detalle.php?id=<?= (int)$fila['Anuncio'] ?>"><?= e($fila['TituloAnuncio']) ?></a></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
