<?php
// FICHA COMPLETA DE ANUNCIO COMPARTIDA
$mostrarEnlacePerfil = isset($mostrarEnlacePerfil) ? (bool)$mostrarEnlacePerfil : true;
$fotosAnuncio = isset($fotos) && is_array($fotos) ? $fotos : [];
?>
<section id="anuncioPlaceholder">
    <h2><?= e($anuncio['Titulo']) ?></h2>

    <p><strong>Tipo de anuncio:</strong> <?= e($anuncio['NomTAnuncio']) ?></p>
    <p><strong>Tipo de vivienda:</strong> <?= e($anuncio['NomTVivienda']) ?></p>

    <?php if (!empty($anuncio['FPrincipal'])): ?>
        <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>" style="width: 400px; height: 300px;">
    <?php else: ?>
        <p><em>Este anuncio todavía no tiene foto principal.</em></p>
    <?php endif; ?>

    <p><?= e($anuncio['Texto']) ?></p>
    <p><strong>Fecha de publicación:</strong> <?= e(formatear_fecha_es($anuncio['FRegistro'])) ?></p>
    <p><strong>Ciudad:</strong> <?= e($anuncio['Ciudad']) ?></p>
    <p><strong>País:</strong> <?= e($anuncio['NomPais']) ?></p>
    <p><strong>Precio:</strong> <?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></p>
    <p>
        <strong>Anunciante:</strong>
        <?php if ($mostrarEnlacePerfil): ?>
            <a href="perfilUsuario.php?id=<?= (int)$anuncio['Usuario'] ?>"><?= e($anuncio['NomUsuario']) ?></a>
        <?php else: ?>
            <?= e($anuncio['NomUsuario']) ?>
        <?php endif; ?>
    </p>

    <h3>Características</h3>
    <ul>
        <li><strong>Superficie:</strong> <?= e(number_format((float)$anuncio['Superficie'], 2, ',', '.')) ?> m²</li>
        <li><strong>Habitaciones:</strong> <?= (int)$anuncio['NHabitaciones'] ?></li>
        <li><strong>Baños:</strong> <?= (int)$anuncio['NBanyos'] ?></li>
        <li><strong>Planta:</strong> <?= (int)$anuncio['Planta'] ?></li>
        <li><strong>Año de construcción:</strong> <?= (int)$anuncio['Anyo'] ?></li>
    </ul>

    <h3>Miniaturas de fotos</h3>
    <?php if (empty($fotosAnuncio)): ?>
        <p>Este anuncio no tiene fotografías adicionales.</p>
    <?php else: ?>
        <div>
            <?php foreach ($fotosAnuncio as $foto): ?>
                <img src="<?= e($foto['Foto']) ?>" alt="<?= e($foto['Alternativo']) ?>" title="<?= e($foto['Titulo']) ?>" style="width: 200px; height: 150px; display: inline-block; margin-right: 10px;">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
