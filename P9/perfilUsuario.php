<?php
// CARGA DE PERFIL PUBLICO DE USUARIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
require_once(__DIR__ . '/inc/consultas.php');

$estaIdentificado = isset($_SESSION['usuario_logueado']);
$usuario = null;
$anunciosUsuario = [];
$error = '';
$errorAnuncios = '';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    $error = 'No se ha indicado ningún identificador de usuario.';
} elseif (!is_string($_GET['id'])) {
    $error = 'El identificador de usuario no tiene un formato válido.';
} else {
    $idUsuario = validar_id_positivo($_GET['id']);
    if ($idUsuario === null) {
        $error = 'El identificador de usuario debe ser un número entero positivo.';
    } else {
        $resUsuario = obtener_usuario_por_id($idUsuario);
        if (!$resUsuario['ok']) {
            $error = $resUsuario['error'];
        } elseif ($resUsuario['datos'] === null) {
            $error = 'No se ha encontrado el usuario solicitado.';
        } else {
            $usuario = $resUsuario['datos'];
            $resAnuncios = obtener_anuncios_usuario($idUsuario);
            if (!$resAnuncios['ok']) {
                $errorAnuncios = $resAnuncios['error'];
            } else {
                $anunciosUsuario = $resAnuncios['datos'];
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
    <title><?= $usuario !== null ? 'Perfil de ' . e($usuario['NomUsuario']) . ' - PI Pisos e Inmuebles' : 'Perfil de usuario - PI Pisos e Inmuebles' ?></title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/listado.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php
    if ($estaIdentificado) {
        include_once("inc/headerSesIni.inc.php");
    } else {
        include_once("inc/headerSinSes.inc.php");
    }
    ?>
    <main>
        <section>
            <?php if ($error !== ''): ?>
                <h2>Perfil de usuario</h2>
                <p style="text-align: center;"><?= e($error) ?></p>
                <p style="text-align: center;"><a href="<?= $estaIdentificado ? 'indexSesionIni.php' : 'index.php' ?>">Volver al inicio</a></p>
            <?php else: ?>
                <h2>Perfil de <?= e($usuario['NomUsuario']) ?></h2>

                <article class="tarjeta" style="padding: 20px; margin-bottom: 25px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
                    <?php if ($usuario['Foto'] !== ''): ?>
                        <img src="<?= e($usuario['Foto']) ?>" alt="Foto de perfil de <?= e($usuario['NomUsuario']) ?>" style="width: 140px; height: 140px; object-fit: cover; border-radius: 8px;">
                    <?php else: ?>
                        <p>Este usuario no tiene foto de perfil.</p>
                    <?php endif; ?>
                    <div>
                        <p><strong>Nombre de usuario:</strong> <?= e($usuario['NomUsuario']) ?></p>
                        <p><strong>Fecha de incorporación:</strong> <?= e(formatear_fecha_es($usuario['FRegistro'])) ?></p>
                        <p><strong>Total de anuncios publicados:</strong> <?= count($anunciosUsuario) ?></p>
                    </div>
                </article>

                <h3>Anuncios publicados por <?= e($usuario['NomUsuario']) ?></h3>

                <?php if ($errorAnuncios !== ''): ?>
                    <p><?= e($errorAnuncios) ?></p>
                <?php elseif (empty($anunciosUsuario)): ?>
                    <p>Este usuario todavía no ha publicado ningún anuncio.</p>
                <?php else: ?>
                    <?php foreach ($anunciosUsuario as $anuncio): ?>
                        <article class="tarjeta" style="display: flex; flex-direction: row; align-items: center; gap: 20px; padding: 16px; margin-bottom: 16px; flex-wrap: wrap;">
                            <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>" style="width: 160px; height: 120px; object-fit: cover; border-radius: 8px;">
                            <div>
                                <h4><?= e($anuncio['Titulo']) ?></h4>
                                <p><?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['NomPais']) ?></p>
                                <p><strong><?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></strong></p>
                                <p>
                                    <a href="detalle.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Ver detalle</a> |
                                    <a href="verFotos.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Ver fotos</a>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
