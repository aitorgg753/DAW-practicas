<?php
// CONFIRMACION DE ELIMINAR FOTO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$foto = null;
$error = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu usuario.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idFoto = isset($_GET['id']) ? validar_id_positivo($_GET['id']) : null;

    if ($idFoto === null) {
        $error = 'Identificador de foto no válido.';
    } else {
        try {
            $mysqli = abrir_conexion();
            $sql = 'SELECT f.IdFoto, f.Titulo, f.Foto, f.Alternativo, f.Anuncio, a.Titulo AS TituloAnuncio
                    FROM fotos f
                    INNER JOIN anuncios a ON f.Anuncio = a.IdAnuncio
                    WHERE f.IdFoto = ? AND a.Usuario = ?';
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ii', $idFoto, $idUsuario);
            $stmt->execute();
            $foto = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            $mysqli->close();

            if (!$foto) {
                $error = 'No tienes permiso para eliminar esta foto o la foto no existe.';
            }
        } catch (mysqli_sql_exception $e) {
            $error = mensaje_error_bd();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar foto - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Eliminar foto</h2>

            <?php if ($error !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($error) ?></p>
                <p><a href="misAnuncios.php">Volver a mis anuncios</a></p>
            <?php else: ?>
                <p>¿Estás seguro de que quieres eliminar esta foto de la base de datos?</p>
                <ul>
                    <li><strong>Anuncio:</strong> <?= e($foto['TituloAnuncio']) ?></li>
                    <li><strong>Título:</strong> <?= e($foto['Titulo']) ?></li>
                    <li><strong>Texto alternativo:</strong> <?= e($foto['Alternativo']) ?></li>
                </ul>
                <p>
                    <img src="<?= e($foto['Foto']) ?>" alt="<?= e($foto['Alternativo']) ?>" style="max-width: 300px; border-radius: 8px;">
                </p>

                <form action="respuesta-eliminarFoto.php" method="post" novalidate style="margin-top: 15px;">
                    <input type="hidden" name="idFoto" value="<?= (int)$foto['IdFoto'] ?>">
                    <button type="submit">Sí, eliminar foto</button>
                </form>

                <p style="margin-top: 15px;">
                    <a href="verFotosPrivada.php?id=<?= (int)$foto['Anuncio'] ?>">Cancelar y volver a las fotos</a>
                </p>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
