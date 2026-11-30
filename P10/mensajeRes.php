<?php
// RESPUESTA ENVIAR MENSAJE (VALIDACION PHP + INSERT EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('indexSesionIni.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    redirigir('indexSesionIni.php');
    exit;
}
$idUsuOrigen = (int)$resUsuario['datos']['IdUsuario'];

$idAnuncioRaw = isset($_POST['idAnuncio']) ? trim((string)$_POST['idAnuncio']) : '';
$tipoRaw = isset($_POST['tipoMensaje']) ? trim((string)$_POST['tipoMensaje']) : '';
$textoMensaje = isset($_POST['mensaje']) ? trim((string)$_POST['mensaje']) : '';

$errores = [];

$idAnuncio = filter_var($idAnuncioRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$anuncioObj = null;
if ($idAnuncio === false) {
    $errores[] = 'El anuncio de destino no es válido.';
} else {
    $resAnuncio = obtener_anuncio((int)$idAnuncio);
    if (!$resAnuncio['ok'] || $resAnuncio['datos'] === null) {
        $errores[] = 'El anuncio seleccionado no existe en la base de datos.';
    } else {
        $anuncioObj = $resAnuncio['datos'];
    }
}

$idTipo = filter_var($tipoRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$nombreTipo = '';
if ($idTipo === false) {
    $errores[] = 'Tienes que seleccionar un tipo de mensaje válido.';
}

if ($textoMensaje === '') {
    $errores[] = 'Tienes que escribir un mensaje.';
} elseif (mb_strlen($textoMensaje, 'UTF-8') > 4000) {
    $errores[] = 'El mensaje no puede superar los 4000 caracteres.';
}

if (empty($errores)) {
    try {
        $mysqli = abrir_conexion();

        // Comprobar que el tipo de mensaje existe
        $stmtTipo = $mysqli->prepare('SELECT NomTMensaje FROM tiposmensajes WHERE IdTMensaje = ?');
        $stmtTipo->bind_param('i', $idTipo);
        $stmtTipo->execute();
        $filaTipo = $stmtTipo->get_result()->fetch_assoc();
        $stmtTipo->close();

        if (!$filaTipo) {
            $errores[] = 'El tipo de mensaje seleccionado no existe.';
        } else {
            $nombreTipo = $filaTipo['NomTMensaje'];
            $idUsuDestino = (int)$anuncioObj['Usuario'];

            $stmtIns = $mysqli->prepare(
                'INSERT INTO mensajes (TMensaje, Texto, Anuncio, UsuOrigen, UsuDestino)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmtIns->bind_param('isiii', $idTipo, $textoMensaje, $idAnuncio, $idUsuOrigen, $idUsuDestino);
            $stmtIns->execute();
            $stmtIns->close();
        }

        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al guardar el mensaje en la base de datos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title><?= empty($errores) ? 'Mensaje enviado' : 'Errores en el formulario' ?> - PI Pisos e Inmuebles</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <?php if (!empty($errores)): ?>
                <h2>Errores en el formulario</h2>
                <p>Hemos encontrado los siguientes errores:</p>
                <ul>
                    <?php foreach ($errores as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>
                    <a href="<?= $idAnuncio !== false ? 'mensaje.php?id=' . (int)$idAnuncio : 'indexSesionIni.php' ?>">Volver a enviar mensaje</a>
                </p>
            <?php else: ?>
                <h2>¡Mensaje enviado con éxito!</h2>
                <p>Tu mensaje se ha guardado en la base de datos:</p>
                <ul>
                    <li><strong>Anuncio:</strong> <?= e($anuncioObj['Titulo']) ?></li>
                    <li><strong>Destinatario:</strong> <?= e($anuncioObj['NomUsuario']) ?></li>
                    <li><strong>Tipo de mensaje:</strong> <?= e($nombreTipo) ?></li>
                    <li><strong>Mensaje enviado:</strong> "<?= e($textoMensaje) ?>"</li>
                </ul>
                <p>
                    <a href="detalle.php?id=<?= (int)$idAnuncio ?>">Volver al anuncio</a> |
                    <a href="mensajes.php">Ver mis mensajes</a> |
                    <a href="indexSesionIni.php">Volver al inicio</a>
                </p>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
