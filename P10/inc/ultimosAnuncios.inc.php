<?php
// LISTADO DE ULTIMOS ANUNCIOS PUBLICADOS
$okUltimos = isset($resUltimos['ok']) ? (bool)$resUltimos['ok'] : false;
$errorUltimos = isset($resUltimos['error']) ? (string)$resUltimos['error'] : '';
$listaUltimos = isset($resUltimos['datos']) && is_array($resUltimos['datos']) ? $resUltimos['datos'] : [];
?>
<section id="anuncios">
    <h2>Últimos anuncios publicados</h2>

    <?php if (!$okUltimos): ?>
        <p><?= e($errorUltimos) ?></p>
    <?php elseif (empty($listaUltimos)): ?>
        <p>Todavía no hay anuncios publicados.</p>
    <?php else: ?>
        <?php foreach ($listaUltimos as $anuncio): ?>
            <a href="detalle.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">
                <article class="tarjeta">
                    <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>" style="width: 400px; height: 300px;">
                    <h3><?= e($anuncio['Titulo']) ?></h3>
                    <p><?= e(formatear_fecha_es($anuncio['FRegistro'])) ?></p>
                    <p><?= e($anuncio['Ciudad']) ?></p>
                    <p><?= e($anuncio['NomPais']) ?></p>
                    <p><?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></p>
                </article>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
