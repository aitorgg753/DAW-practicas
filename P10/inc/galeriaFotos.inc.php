<?php
// GALERIA DE FOTOS COMPARTIDA
$tituloGaleria = isset($tituloSeccion) ? (string)$tituloSeccion : 'Galería de fotos';
$errorGaleria = isset($error) ? (string)$error : '';
$listaFotos = isset($fotos) && is_array($fotos) ? $fotos : [];
$volverUrl = isset($enlaceVolver) ? (string)$enlaceVolver : 'indexSesionIni.php';
$volverTexto = isset($textoVolver) ? (string)$textoVolver : 'Volver';

$totalFotos = count($listaFotos);
if (isset($anuncio) && is_array($anuncio) && !empty($anuncio['FPrincipal'])) {
    $totalFotos++;
}
?>
<?php if ($errorGaleria !== ''): ?>
    <section>
        <h2>Error al cargar las fotos</h2>
        <p><?= e($errorGaleria) ?></p>
        <p><a href="<?= e($volverUrl) ?>"><?= e($volverTexto) ?></a></p>
    </section>
<?php else: ?>
    <section>
        <h2><?= e($anuncio['Titulo']) ?></h2>

        <p><strong>Tipo de anuncio:</strong> <?= e($anuncio['NomTAnuncio']) ?></p>
        <p><strong>Tipo de vivienda:</strong> <?= e($anuncio['NomTVivienda']) ?></p>
        <p><strong>Ubicación:</strong> <?= e($anuncio['Ciudad']) ?>, <?= e($anuncio['NomPais']) ?></p>
        <p><strong>Precio:</strong> <?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></p>
        <p><strong>Publicado por:</strong> <a href="perfilUsuario.php?id=<?= (int)$anuncio['Usuario'] ?>"><?= e($anuncio['NomUsuario']) ?></a></p>
        <p><strong>Total de fotos:</strong> <?= $totalFotos ?></p>

        <h3><?= e($tituloGaleria) ?></h3>
        <?php if ($totalFotos === 0): ?>
            <p>Este anuncio no tiene fotos todavía.</p>
        <?php else: ?>
            <?php if (!empty($anuncio['FPrincipal'])): ?>
                <figure>
                    <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>">
                    <figcaption>Foto principal — <?= e($anuncio['Alternativo']) ?></figcaption>
                </figure>
            <?php endif; ?>

            <?php foreach ($listaFotos as $foto): ?>
                <figure>
                    <img src="<?= e($foto['Foto']) ?>" alt="<?= e($foto['Alternativo']) ?>">
                    <figcaption>
                        <?php if (!empty($foto['Titulo'])): ?>
                            <strong><?= e($foto['Titulo']) ?></strong> —
                        <?php endif; ?>
                        <?= e($foto['Alternativo']) ?>
                        <?php if (!empty($permitirEliminarFotos)): ?>
                            <br><a href="eliminarFoto.php?id=<?= (int)$foto['IdFoto'] ?>">Eliminar foto</a>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <p style="text-align: center; margin-top: 15px;">
        <a href="<?= e($volverUrl) ?>"><?= e($volverTexto) ?></a>
    </p>
<?php endif; ?>
