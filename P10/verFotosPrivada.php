<?php
// CONTROL DE ACCESO Y CARGA DE FOTOS PRIVADA
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$anuncio = null;
$fotos = [];
$error = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $error = $resUsuario['error'];
} elseif ($resUsuario['datos'] === null) {
    $error = 'No se ha podido identificar tu cuenta de usuario en la base de datos.';
} elseif (!isset($_GET['id']) || $_GET['id'] === '') {
    $error = 'No se ha proporcionado un identificador de anuncio.';
} elseif (!is_string($_GET['id'])) {
    $error = 'El identificador de anuncio no tiene un formato válido.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idNum = validar_id_positivo($_GET['id']);
    if ($idNum === null) {
        $error = 'El identificador de anuncio debe ser un número entero positivo.';
    } else {
        $resAnuncio = obtener_anuncio_propietario($idNum, $idUsuario);
        if (!$resAnuncio['ok']) {
            $error = $resAnuncio['error'];
        } elseif ($resAnuncio['datos'] === null) {
            $error = 'No tienes permiso para ver las fotos privadas de este anuncio o el anuncio no existe.';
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

$title = $anuncio !== null ? 'Fotos de mi anuncio: ' . $anuncio['Titulo'] : 'Ver fotos (privada)';
$cssAdicional = 'anuncio.css';
$esPrivada = true;
$tituloSeccion = 'Galería de fotos de mi anuncio';
$permitirEliminarFotos = true;
$enlaceVolver = $anuncio !== null ? 'verAnuncio.php?id=' . (int)$anuncio['IdAnuncio'] : 'misAnuncios.php';
$textoVolver = $anuncio !== null ? 'Volver a ver anuncio' : 'Volver a mis anuncios';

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
