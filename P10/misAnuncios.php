<?php
// CONTROL DE ACCESO Y CARGA DE MIS ANUNCIOS
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$error = '';
$listaAnuncios = [];

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $error = $resUsuario['error'];
} elseif ($resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu cuenta de usuario en la base de datos.';
} else {
    $resAnuncios = obtener_anuncios_usuario((int)$resUsuario['datos']['IdUsuario']);
    if (!$resAnuncios['ok']) {
        $error = $resAnuncios['error'];
    } else {
        $listaAnuncios = $resAnuncios['datos'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Mis anuncios - PI Pisos e Inmuebles</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/global.css" rel="stylesheet">
    <link href="css/listado.css" rel="stylesheet">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section id="resBusqueda">
            <h2>Mis anuncios</h2>
            <?php if ($error !== ''): ?>
                <p style="text-align: center; color: red; font-weight: bold;"><?= e($error) ?></p>
            <?php else: ?>
                <p style="text-align: center;"><strong>Total de anuncios:</strong> <?= count($listaAnuncios) ?></p>

                <?php if (empty($listaAnuncios)): ?>
                    <p style="text-align: center;">Todavía no has publicado ningún anuncio.</p>
                <?php else: ?>
                    <?php foreach ($listaAnuncios as $fila): ?>
                        <a href="verAnuncio.php?id=<?= (int)$fila['IdAnuncio'] ?>">
                            <article>
                                <?php if (!empty($fila['FPrincipal'])): ?>
                                    <img src="<?= e($fila['FPrincipal']) ?>" alt="<?= e($fila['Alternativo']) ?>" width="400" height="300">
                                <?php endif; ?>
                                <div>
                                    <h3><?= e($fila['Titulo']) ?></h3>
                                    <p><?= e($fila['Ciudad']) ?></p>
                                    <p><?= e($fila['NomPais']) ?></p>
                                    <p><?= e(formatear_precio_anuncio($fila['Precio'], $fila['NomTAnuncio'])) ?></p>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
