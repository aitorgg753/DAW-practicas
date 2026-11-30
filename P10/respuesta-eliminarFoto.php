<?php
// RESPUESTA ELIMINAR FOTO (DELETE EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('misAnuncios.php');
    exit;
}

$error = '';
$idAnuncio = 0;
$tituloFoto = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu usuario.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idFoto = isset($_POST['idFoto']) ? validar_id_positivo($_POST['idFoto']) : null;

    if ($idFoto === null) {
        $error = 'Identificador de foto no válido.';
    } else {
        try {
            $mysqli = abrir_conexion();

            // Comprobar que la foto pertenece a un anuncio del usuario
            $stmtSel = $mysqli->prepare(
                'SELECT f.IdFoto, f.Titulo, f.Anuncio
                 FROM fotos f
                 INNER JOIN anuncios a ON f.Anuncio = a.IdAnuncio
                 WHERE f.IdFoto = ? AND a.Usuario = ?'
            );
            $stmtSel->bind_param('ii', $idFoto, $idUsuario);
            $stmtSel->execute();
            $fila = $stmtSel->get_result()->fetch_assoc();
            $stmtSel->close();

            if (!$fila) {
                $error = 'No tienes permiso para eliminar esta foto o ya no existe.';
            } else {
                $idAnuncio = (int)$fila['Anuncio'];
                $tituloFoto = $fila['Titulo'];

                $stmtDel = $mysqli->prepare('DELETE FROM fotos WHERE IdFoto = ?');
                $stmtDel->bind_param('i', $idFoto);
                $stmtDel->execute();
                $stmtDel->close();
            }

            $mysqli->close();
        } catch (mysqli_sql_exception $e) {
            $error = 'Error al eliminar la foto de la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foto eliminada - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <?php if ($error !== ''): ?>
                <h2>Error al eliminar la foto</h2>
                <p style="color: red; font-weight: bold;"><?= e($error) ?></p>
                <p><a href="misAnuncios.php">Volver a mis anuncios</a></p>
            <?php else: ?>
                <h2>Borrado realizado</h2>
                <p>La foto <strong><?= e($tituloFoto) ?></strong> ha sido eliminada correctamente de la base de datos.</p>
                <p>
                    <a href="verFotosPrivada.php?id=<?= $idAnuncio ?>">Volver a las fotos del anuncio</a> |
                    <a href="verAnuncio.php?id=<?= $idAnuncio ?>">Volver al anuncio</a>
                </p>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
