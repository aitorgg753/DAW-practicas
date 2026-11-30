<?php
// FORMULARIO COMPARTIDO DE CREAR Y MODIFICAR ANUNCIO
require_once(__DIR__ . '/consultas.php');
require_once(__DIR__ . '/listasDesplegables.inc.php');

$resTA = obtener_tipos_anuncios();
$resTV = obtener_tipos_viviendas();
$resPaises = obtener_paises();

$listaTA = $resTA['ok'] ? $resTA['datos'] : [];
$listaTV = $resTV['ok'] ? $resTV['datos'] : [];
$listaPaises = $resPaises['ok'] ? $resPaises['datos'] : [];
$errorBdListas = (!$resTA['ok'] || !$resTV['ok'] || !$resPaises['ok']) ? mensaje_error_bd() : '';

$esModificarAnuncio = isset($modoAnuncio) && $modoAnuncio === 'modificar';
$actionAnuncio = $esModificarAnuncio ? 'respuesta-modificarAnuncio.php' : 'respuesta-crearAnuncio.php';
$textoBtnAnuncio = $esModificarAnuncio ? 'Guardar cambios' : 'Crear anuncio';
$idAnuncioEdit = isset($idAnuncioEditar) ? (int)$idAnuncioEditar : 0;
$datosAnu = isset($datos) && is_array($datos) ? $datos : [];
$erroresAnu = isset($errores) && is_array($errores) ? $errores : [];

$valTitulo = isset($datosAnu['titulo']) ? (string)$datosAnu['titulo'] : '';
$valTexto = isset($datosAnu['texto']) ? (string)$datosAnu['texto'] : '';
$valCiudad = isset($datosAnu['ciudad']) ? (string)$datosAnu['ciudad'] : '';
$valPais = isset($datosAnu['pais']) ? (string)$datosAnu['pais'] : '';
$valPrecio = isset($datosAnu['precio']) ? (string)$datosAnu['precio'] : '';
$valTA = isset($datosAnu['t_anuncio']) ? (string)$datosAnu['t_anuncio'] : '';
$valTV = isset($datosAnu['t_vivienda']) ? (string)$datosAnu['t_vivienda'] : '';
$valSup = isset($datosAnu['superficie']) ? (string)$datosAnu['superficie'] : '';
$valHab = isset($datosAnu['habitaciones']) ? (string)$datosAnu['habitaciones'] : '';
$valBan = isset($datosAnu['banos']) ? (string)$datosAnu['banos'] : '';
$valPlanta = isset($datosAnu['planta']) ? (string)$datosAnu['planta'] : '';
$valAnyo = isset($datosAnu['anyo']) ? (string)$datosAnu['anyo'] : '';
?>

<?php if ($errorBdListas !== ''): ?>
    <p style="color: red; font-weight: bold;"><?= e($errorBdListas) ?></p>
<?php endif; ?>

<?php if (!empty($erroresAnu)): ?>
    <div style="color: red; margin-bottom: 15px;">
        <p><strong>Se han encontrado errores:</strong></p>
        <ul>
            <?php foreach ($erroresAnu as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e($actionAnuncio) ?>" method="post" novalidate>
    <?php if ($esModificarAnuncio): ?>
        <input type="hidden" name="idAnuncio" value="<?= $idAnuncioEdit ?>">
    <?php endif; ?>

    <label for="t_anuncio">Tipo de anuncio:</label>
    <?php mostrar_select_tipos_anuncios($listaTA, $valTA, 't_anuncio', 't_anuncio', 'Selecciona un tipo'); ?>

    <label for="t_vivienda">Tipo de vivienda:</label>
    <?php mostrar_select_tipos_viviendas($listaTV, $valTV, 't_vivienda', 't_vivienda', 'Selecciona un tipo'); ?>

    <label for="titulo">Título (*):</label>
    <input type="text" id="titulo" name="titulo" placeholder="Ej. Piso en Alicante" value="<?= e($valTitulo) ?>">

    <label for="texto">Texto / Descripción (*):</label>
    <textarea id="texto" name="texto" rows="4" placeholder="Ej. Piso de 3 habitaciones, 2 baños, cocina equipada..."><?= e($valTexto) ?></textarea>

    <label for="ciudad">Ciudad:</label>
    <input type="text" id="ciudad" name="ciudad" placeholder="Ej. Alicante" value="<?= e($valCiudad) ?>">

    <label for="pais">País:</label>
    <?php mostrar_select_paises($listaPaises, $valPais, 'pais', 'pais', 'Selecciona un país'); ?>

    <label for="precio">Precio (€):</label>
    <input type="text" id="precio" name="precio" placeholder="Ej. 150000" value="<?= e($valPrecio) ?>">

    <label for="superficie">Superficie (m²):</label>
    <input type="text" id="superficie" name="superficie" placeholder="Ej. 90" value="<?= e($valSup) ?>">

    <label for="habitaciones">Número de habitaciones:</label>
    <input type="text" id="habitaciones" name="habitaciones" placeholder="Ej. 3" value="<?= e($valHab) ?>">

    <label for="banos">Número de baños:</label>
    <input type="text" id="banos" name="banos" placeholder="Ej. 2" value="<?= e($valBan) ?>">

    <label for="planta">Planta:</label>
    <input type="text" id="planta" name="planta" placeholder="Ej. 2" value="<?= e($valPlanta) ?>">

    <label for="anyo">Año de construcción:</label>
    <input type="text" id="anyo" name="anyo" placeholder="Ej. 2010" value="<?= e($valAnyo) ?>">

    <button type="submit"><?= e($textoBtnAnuncio) ?></button>
    <button type="reset">Borrar datos</button>
</form>
