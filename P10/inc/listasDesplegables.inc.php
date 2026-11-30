<?php
// DESPLEGABLE DE PAISES
function mostrar_select_paises($paises, $seleccionado = '', $id = 'pais', $nombre = 'pais', $textoVacio = 'Selecciona un país', $clase = '', $deshabilitado = false, $usarNombreComoValor = false)
{
    $attrClase = $clase !== '' ? ' class="' . e($clase) . '"' : '';
    $attrDisabled = $deshabilitado ? ' disabled' : '';

    echo '<select id="' . e($id) . '" name="' . e($nombre) . '"' . $attrClase . $attrDisabled . '>';
    if ($textoVacio !== '') {
        echo '<option value="">' . e($textoVacio) . '</option>';
    }
    foreach ($paises as $pais) {
        $valor = $usarNombreComoValor ? (string)$pais['NomPais'] : (string)$pais['IdPais'];
        $marca = ((string)$seleccionado !== '' && (string)$seleccionado === $valor) ? ' selected' : '';
        echo '<option value="' . e($valor) . '"' . $marca . '>' . e($pais['NomPais']) . '</option>';
    }
    echo '</select>';
}

// DESPLEGABLE DE TIPOS DE ANUNCIOS
function mostrar_select_tipos_anuncios($tipos, $seleccionado = '', $id = 'anuncio', $nombre = 'anuncio', $textoVacio = 'Todos los tipos', $clase = '')
{
    $attrClase = $clase !== '' ? ' class="' . e($clase) . '"' : '';

    echo '<select id="' . e($id) . '" name="' . e($nombre) . '"' . $attrClase . '>';
    if ($textoVacio !== '') {
        echo '<option value="">' . e($textoVacio) . '</option>';
    }
    foreach ($tipos as $tipo) {
        $valor = (string)$tipo['IdTAnuncio'];
        $marca = ((string)$seleccionado !== '' && (string)$seleccionado === $valor) ? ' selected' : '';
        echo '<option value="' . e($valor) . '"' . $marca . '>' . e($tipo['NomTAnuncio']) . '</option>';
    }
    echo '</select>';
}

// DESPLEGABLE DE TIPOS DE VIVIENDAS
function mostrar_select_tipos_viviendas($tipos, $seleccionado = '', $id = 'vivienda', $nombre = 'vivienda', $textoVacio = 'Todos los tipos', $clase = '')
{
    $attrClase = $clase !== '' ? ' class="' . e($clase) . '"' : '';

    echo '<select id="' . e($id) . '" name="' . e($nombre) . '"' . $attrClase . '>';
    if ($textoVacio !== '') {
        echo '<option value="">' . e($textoVacio) . '</option>';
    }
    foreach ($tipos as $tipo) {
        $valor = (string)$tipo['IdTVivienda'];
        $marca = ((string)$seleccionado !== '' && (string)$seleccionado === $valor) ? ' selected' : '';
        echo '<option value="' . e($valor) . '"' . $marca . '>' . e($tipo['NomTVivienda']) . '</option>';
    }
    echo '</select>';
}

// DESPLEGABLE DE TIPOS DE MENSAJES
function mostrar_select_tipos_mensajes($tipos, $seleccionado = '', $id = 'tipoMensaje', $nombre = 'tipoMensaje', $clase = 'borde')
{
    $attrClase = $clase !== '' ? ' class="' . e($clase) . '"' : '';

    echo '<select id="' . e($id) . '" name="' . e($nombre) . '"' . $attrClase . '>';
    echo '<option value="">Selecciona un tipo de mensaje</option>';
    foreach ($tipos as $tipo) {
        $valor = (string)$tipo['IdTMensaje'];
        $marca = ((string)$seleccionado !== '' && (string)$seleccionado === $valor) ? ' selected' : '';
        echo '<option value="' . e($valor) . '"' . $marca . '>' . e($tipo['NomTMensaje']) . '</option>';
    }
    echo '</select>';
}
