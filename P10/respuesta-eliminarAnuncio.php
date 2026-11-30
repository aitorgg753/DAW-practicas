<?php
// RESPUESTA ELIMINAR ANUNCIO (DELETE EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('misAnuncios.php');
    exit;
}

$error = '';
$tituloBorrado = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu usuario.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idAnuncio = isset($_POST['idAnuncio']) ? validar_id_positivo($_POST['idAnuncio']) : null;

    if ($idAnuncio === null) {
        $error = 'Identificador de anuncio no válido.';
    } else {
        $resProp = obtener_anuncio_propietario($idAnuncio, $idUsuario);
        if (!$resProp['ok'] || $resProp['datos'] === null) {
            $error = 'No tienes permiso para eliminar este anuncio o ya no existe.';
        } else {
            $tituloBorrado = $resProp['datos']['Titulo'];
            try {
                $mysqli = abrir_conexion();
                $mysqli->begin_transaction();

                $stmtMsg = $mysqli->prepare('DELETE FROM mensajes WHERE Anuncio = ?');
                $stmtMsg->bind_param('i', $idAnuncio);
                $stmtMsg->execute();
                $stmtMsg->close();

                $stmtSol = $mysqli->prepare('DELETE FROM solicitudes WHERE Anuncio = ?');
                $stmtSol->bind_param('i', $idAnuncio);
                $stmtSol->execute();
                $stmtSol->close();

                $stmtFot = $mysqli->prepare('DELETE FROM fotos WHERE Anuncio = ?');
                $stmtFot->bind_param('i', $idAnuncio);
                $stmtFot->execute();
                $stmtFot->close();

                $stmtAnu = $mysqli->prepare('DELETE FROM anuncios WHERE IdAnuncio = ? AND Usuario = ?');
                $stmtAnu->bind_param('ii', $idAnuncio, $idUsuario);
                $stmtAnu->execute();
                $stmtAnu->close();

                $mysqli->commit();
                $mysqli->close();
            } catch (mysqli_sql_exception $e) {
                $error = 'Error al eliminar el anuncio de la base de datos.';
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
    <title>Anuncio eliminado - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <?php if ($error !== ''): ?>
                <h2>Error al eliminar</h2>
                <p style="color: red; font-weight: bold;"><?= e($error) ?></p>
            <?php else: ?>
                <h2>Borrado realizado</h2>
                <p>El anuncio <strong><?= e($tituloBorrado) ?></strong> y todos sus datos asociados han sido eliminados correctamente.</p>
            <?php endif; ?>
            <p><a href="misAnuncios.php">Volver a mis anuncios</a></p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
