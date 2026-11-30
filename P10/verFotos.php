<?php
// CONTROL DE ACCESO Y CARGA DE FOTOS PUBLICA RESTRINGIDA
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$anuncio = null;
$fotos = [];
$error = '';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    $error = 'No se ha proporcionado un identificador de anuncio.';
} elseif (!is_string($_GET['id'])) {
    $error = 'El identificador de anuncio no tiene un formato válido.';
} else {
    $idNum = validar_id_positivo($_GET['id']);
    if ($idNum === null) {
        $error = 'El identificador de anuncio debe ser un número entero positivo.';
    } else {
        $resAnuncio = obtener_anuncio($idNum);
        if (!$resAnuncio['ok']) {
            $error = $resAnuncio['error'];
        } elseif ($resAnuncio['datos'] === null) {
            $error = 'El anuncio solicitado no existe en el sistema.';
        } else {
            $anuncio = $resAnuncio['datos'];
            $resFotos = obtener_fotos($idNum);
            if (!$resFotos['ok']) {
                $error = $resFotos['error'];
            } else {
                $fotos = $resFotos['datos'];
            }
        }
    }
}

$title = $anuncio !== null ? 'Fotos de: ' . $anuncio['Titulo'] : 'Anuncio no encontrado';
$cssAdicional = 'anuncio.css';
$esPrivada = true;
$tituloSeccion = 'Galería de fotos';
$enlaceVolver = $anuncio !== null ? 'detalle.php?id=' . (int)$anuncio['IdAnuncio'] : 'indexSesionIni.php';
$textoVolver = $anuncio !== null ? 'Volver al detalle del anuncio' : 'Volver al inicio';

if (file_exists(__DIR__ . '/inc/cabecera.php')) {
    require_once(__DIR__ . '/inc/cabecera.php');
}
if (file_exists(__DIR__ . '/inc/inicio.php')) {
    require_once(__DIR__ . '/inc/inicio.php');
}
?>

<?php include(__DIR__ . '/inc/galeriaFotos.inc.php'); ?>

<?php
if (file_exists(__DIR__ . '/inc/pie.php')) {
    require_once(__DIR__ . '/inc/pie.php');
}
?>
