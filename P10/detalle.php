<?php
// CONTROL DE ACCESO Y CARGA DE ANUNCIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$anuncio = null;
$fotos = [];
$error = '';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    $error = 'No se ha indicado ningún identificador de anuncio.';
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
            $error = 'No se ha encontrado el anuncio solicitado.';
        } else {
            $anuncio = $resAnuncio['datos'];
            panel_anuncios_registrar_visita($idNum);

            $resFotos = obtener_fotos($idNum);
            if ($resFotos['ok']) {
                $fotos = $resFotos['datos'];
            }
        }
    }
}

$title = $anuncio !== null ? $anuncio['Titulo'] . ' - PI Pisos e Inmuebles' : 'Anuncio no encontrado';
$cssAdicional = 'anuncio.css';
$esPrivada = true;
$mostrarEnlacePerfil = true;

if (file_exists(__DIR__ . '/inc/cabecera.php')) {
    require_once(__DIR__ . '/inc/cabecera.php');
}
if (file_exists(__DIR__ . '/inc/inicio.php')) {
    require_once(__DIR__ . '/inc/inicio.php');
}
?>

<?php if ($error !== ''): ?>
    <section>
        <h2>Error al consultar el anuncio</h2>
        <p><?= e($error) ?></p>
        <p><a href="indexSesionIni.php">Volver a la página principal</a></p>
    </section>
<?php else: ?>
    <?php include(__DIR__ . '/inc/fichaAnuncio.inc.php'); ?>

    <a href="verFotos.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Ver fotos</a>
    <a href="mensaje.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Enviar un mensaje</a>
<?php endif; ?>

<?php
if (file_exists(__DIR__ . '/inc/pie.php')) {
    require_once(__DIR__ . '/inc/pie.php');
}
?>
