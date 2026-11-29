<?php
// CONTROL DE ACCESO Y CARGA DE FOTOS DEL ANUNCIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();

$idParam = isset($_GET['id']) ? trim($_GET['id']) : '';
$link = mysqli_connect('localhost', 'root', '', 'daw');

$anuncio = null;
$fotos = [];
$error = '';

if ($idParam === '') {
    $error = 'No se ha proporcionado un identificador de anuncio.';
} else {
    $peticion = mysqli_query($link, "SELECT a.*, u.NomUsuario AS Usuario, p.NomPais AS Pais, tv.NomTVivienda AS tipo_vivienda, ta.NomTAnuncio AS tipo_anuncio
    FROM anuncios a
    LEFT JOIN tiposviviendas tv ON a.TVivienda = tv.IdTVivienda
    LEFT JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
    LEFT JOIN usuarios u ON a.Usuario = u.IdUsuario
    LEFT JOIN paises p ON a.Pais = p.IdPais
    WHERE a.IdAnuncio = '" . $idParam . "'");

    $anuncio = mysqli_fetch_assoc($peticion);

    if ($anuncio === null) {
        $error = 'El anuncio solicitado no existe en el sistema.';
    } else {
        $peticionFotos = mysqli_query($link, "SELECT * FROM fotos WHERE Anuncio = '" . $idParam . "'");
        while ($filaFoto = mysqli_fetch_assoc($peticionFotos)) {
            $fotos[] = $filaFoto;
        }
    }
}

$totalFotos = count($fotos);
if ($anuncio !== null && !empty($anuncio['FPrincipal'])) {
    $totalFotos++;
}

$title = $anuncio !== null ? 'Fotos de: ' . $anuncio['Titulo'] : 'Anuncio no encontrado';
$cssAdicional = 'anuncio.css';
$esPrivada = true;

if (file_exists('inc/cabecera.php')) {
    require_once('inc/cabecera.php');
}
if (file_exists('inc/inicio.php')) {
    require_once('inc/inicio.php');
}
?>

<?php if ($error !== ''): ?>
    <section>
        <h2>Error al cargar las fotos</h2>
        <p><?= e($error) ?></p>
        <p><a href="indexSesionIni.php">Volver al inicio</a></p>
    </section>
<?php else: ?>
    <section>
        <h2><?= e($anuncio['Titulo']) ?></h2>

        <p><strong>Tipo de anuncio:</strong> <?= e($anuncio['tipo_anuncio']) ?></p>
        <p><strong>Tipo de vivienda:</strong> <?= e($anuncio['tipo_vivienda']) ?></p>
        <p><strong>Ubicación:</strong> <?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['Pais']) ?></p>
        <p><strong>Precio:</strong> <?= e($anuncio['Precio']) ?> €</p>
        <p><strong>Publicado por:</strong> <?= e($anuncio['Usuario']) ?></p>
        <p><strong>Total de fotos:</strong> <?= $totalFotos ?></p>

        <h3>Galería de fotos</h3>
        <?php if ($totalFotos === 0): ?>
            <p>Este anuncio no tiene fotos todavía.</p>
        <?php else: ?>
            <?php if (!empty($anuncio['FPrincipal'])): ?>
                <figure>
                    <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>">
                    <figcaption>Foto principal</figcaption>
                </figure>
            <?php endif; ?>

            <?php foreach ($fotos as $foto): ?>
                <figure>
                    <img src="<?= e($foto['Foto']) ?>" alt="<?= e($foto['Alternativo']) ?>">
                    <?php if (!empty($foto['Titulo'])): ?>
                        <figcaption><?= e($foto['Titulo']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <p style="text-align: center; margin-top: 15px;">
        <a href="verAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Volver al anuncio</a>
    </p>
<?php endif; ?>

<?php
if (file_exists('inc/pie.php')) {
    require_once('inc/pie.php');
}
?>
