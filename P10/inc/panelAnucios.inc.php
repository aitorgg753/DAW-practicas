<?php
// CARGAR ULTIMOS ANUNCIOS VISITADOS DESDE BASE DE DATOS
require_once(__DIR__ . '/consultas.php');

$cookieValida = true;
if (isset($_COOKIE['ultimos_anuncios']) && !is_string($_COOKIE['ultimos_anuncios'])) {
    $cookieValida = false;
}
if (isset($_COOKIE['historial_anuncios']) && !is_string($_COOKIE['historial_anuncios'])) {
    $cookieValida = false;
}

$idsUltimos = $cookieValida ? panel_anuncios_obtener_ids() : [];
$anunciosVisibles = [];
$errorPanel = '';

if (!empty($idsUltimos)) {
    $resPanel = obtener_anuncios_por_ids($idsUltimos);
    if (!$resPanel['ok']) {
        $errorPanel = $resPanel['error'];
    } else {
        foreach ($idsUltimos as $idAn) {
            if (isset($resPanel['datos'][$idAn])) {
                $anunciosVisibles[] = $resPanel['datos'][$idAn];
            }
        }
    }
}

echo '<section id="ultimos-visitados" style="margin-top: 40px; border-top: 2px solid var(--color-borde, #ccc); padding: 20px;">';
echo '<h2>Últimos anuncios visitados</h2>';

if ($errorPanel !== '') {
    echo '<p>' . e($errorPanel) . '</p>';
} elseif (empty($anunciosVisibles)) {
    echo '<p>Todavía no has visitado ningún anuncio.</p>';
} else {
    echo '<div style="display: flex; gap: 20px; flex-wrap: wrap;">';
    foreach ($anunciosVisibles as $an) {
        $idEsc = (int)$an['IdAnuncio'];
        $fotoEsc = e($an['FPrincipal']);
        $altEsc = e($an['Alternativo']);
        $tituloEsc = e($an['Titulo']);
        $ciudadEsc = e($an['Ciudad']);
        $paisEsc = e($an['NomPais']);
        $precioEsc = e(formatear_precio_anuncio($an['Precio'], $an['NomTAnuncio']));

        echo '<a href="detalle.php?id=' . $idEsc . '" style="text-decoration: none; color: inherit;">';
        echo '  <article class="tarjeta" style="width: 250px; border: 1px solid var(--color-borde, #ddd); background-color: var(--color-superficie, transparent); color: var(--color-texto, inherit); padding: 10px;">';
        echo '      <img src="' . $fotoEsc . '" alt="' . $altEsc . '" style="width: 100%; height: 150px; object-fit: cover;">';
        echo '      <h3 style="font-size: 1.1em; margin: 10px 0;">' . $tituloEsc . '</h3>';
        echo '      <p style="margin: 2px 0;">' . $ciudadEsc . ', ' . $paisEsc . '</p>';
        echo '      <p style="font-weight: bold;">' . $precioEsc . '</p>';
        echo '  </article>';
        echo '</a>';
    }
    echo '</div>';
}
echo '</section>';
?>
