<?php
// FORMULARIO DE BUSQUEDA COMPARTIDO
require_once(__DIR__ . '/listasDesplegables.inc.php');

$destinoBusqueda = isset($actionFormulario) ? (string)$actionFormulario : 'listadoSinSes.php';
$tiposAnunciosBusq = isset($listaTiposAnuncios) && is_array($listaTiposAnuncios) ? $listaTiposAnuncios : [];
$tiposViviendasBusq = isset($listaTiposViviendas) && is_array($listaTiposViviendas) ? $listaTiposViviendas : [];
$paisesBusq = isset($listaPaises) && is_array($listaPaises) ? $listaPaises : [];
$errorBdBusq = isset($errorBd) ? (string)$errorBd : '';
?>
<form action="<?= e($destinoBusqueda) ?>" class="tarjeta" id="formBusqueda" method="get">
    <h2>Buscar vivienda</h2>

    <?php if ($errorBdBusq !== ''): ?>
        <p style="color: red; font-weight: bold;"><?= e($errorBdBusq) ?></p>
    <?php endif; ?>

    <label for="anuncio">Tipo de anuncio</label>
    <?php mostrar_select_tipos_anuncios($tiposAnunciosBusq, '', 'anuncio', 'anuncio', 'Todos los tipos', 'borde'); ?>

    <label for="vivienda">Tipo de vivienda</label>
    <?php mostrar_select_tipos_viviendas($tiposViviendasBusq, '', 'vivienda', 'vivienda', 'Todos los tipos', 'borde'); ?>

    <label for="ciudad">Ciudad</label>
    <input type="text" id="ciudad" placeholder="Alicante" class="borde" name="ciudad" maxlength="150">

    <label for="pais">País</label>
    <?php mostrar_select_paises($paisesBusq, '', 'pais', 'pais', 'Todos los países', 'borde'); ?>

    <label for="fecha_desde">Fecha de publicación desde</label>
    <input type="date" id="fecha_desde" class="borde" name="fecha_desde">

    <label for="fecha_hasta">Fecha de publicación hasta</label>
    <input type="date" id="fecha_hasta" class="borde" name="fecha_hasta">

    <label>Precio (€)</label>
    <div id="filtroPrecio">
        <label for="desde">Desde</label>
        <input type="number" id="desde" class="borde" name="desde" min="0" step="0.01">
        <label for="hasta">hasta</label>
        <input type="number" id="hasta" class="borde" name="hasta" min="0" step="0.01">
    </div>

    <button type="submit">Buscar</button>
</form>
