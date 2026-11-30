<?php
// CONTROL DE ACCESO Y CARGA DE ANUNCIO PRIVADO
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
            $error = 'No tienes permiso para ver este anuncio o el anuncio no existe.';
        } else {
            $anuncio = $resAnuncio['datos'];
            $resFotos = obtener_fotos($idNum);
            if ($resFotos['ok']) {
                $fotos = $resFotos['datos'];
            }
        }
    }
}

$title = $anuncio !== null ? 'Ver anuncio: ' . $anuncio['Titulo'] : 'Anuncio no encontrado';
$cssAdicional = 'anuncio.css';
$esPrivada = true;
$mostrarEnlacePerfil = false;

if (file_exists(__DIR__ . '/inc/cabecera.php')) {
    require_once(__DIR__ . '/inc/cabecera.php');
}
if (file_exists(__DIR__ . '/inc/inicio.php')) {
    require_once(__DIR__ . '/inc/inicio.php');
}
?>

<?php if ($error !== ''): ?>
    <section>
        <h2>Error al cargar el anuncio</h2>
        <p><?= e($error) ?></p>
        <p><a href="misAnuncios.php">Volver a Mis anuncios</a></p>
    </section>
<?php else: ?>
    <?php include(__DIR__ . '/inc/fichaAnuncio.inc.php'); ?>

    <p style="text-align: center; margin-top: 15px;">
        <a href="anadirFoto.php?id=<?= (int)$anuncio['IdAnuncio'] ?>" style="display: inline-block; background-color: var(--color-btn-bg); color: var(--color-btn-text); padding: 10px 20px; border-radius: var(--radio); text-decoration: none; font-weight: bold;">Añadir foto a este anuncio</a>
    </p>

    <p style="text-align: center; margin-top: 10px;">
        <a href="modificarAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Modificar anuncio</a> |
        <a href="eliminarAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Eliminar anuncio</a> |
        <a href="verFotosPrivada.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Ver todas las fotos</a> |
        <a href="mensajesAnuncio.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">Mensajes de este anuncio</a> |
        <a href="misAnuncios.php">Volver a mis anuncios</a>
    </p>
<?php endif; ?>

<?php
if (file_exists(__DIR__ . '/inc/pie.php')) {
    require_once(__DIR__ . '/inc/pie.php');
}
?>
