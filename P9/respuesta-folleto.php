<?php
// CONTROL DE ACCESO Y CALCULO DE SOLICITUD DE FOLLETO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$textoAdicional = isset($_POST['texto_adicional']) && is_string($_POST['texto_adicional']) ? trim($_POST['texto_adicional']) : '';
$nombre = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$calle = isset($_POST['calle']) && is_string($_POST['calle']) ? trim($_POST['calle']) : '';
$numero = isset($_POST['numero']) && is_string($_POST['numero']) ? trim($_POST['numero']) : '';
$cp = isset($_POST['cp']) && is_string($_POST['cp']) ? trim($_POST['cp']) : '';
$localidad = isset($_POST['localidad']) && is_string($_POST['localidad']) ? trim($_POST['localidad']) : '';
$provincia = isset($_POST['provincia']) && is_string($_POST['provincia']) ? trim($_POST['provincia']) : '';
$tlf = isset($_POST['telefono']) && is_string($_POST['telefono']) ? trim($_POST['telefono']) : '';
$color = isset($_POST['color_portada']) && is_string($_POST['color_portada']) ? trim($_POST['color_portada']) : '';
$copias = isset($_POST['copias']) && is_numeric($_POST['copias']) ? max(1, (int)$_POST['copias']) : 1;
$resolucion = isset($_POST['resolucion']) && is_numeric($_POST['resolucion']) ? (int)$_POST['resolucion'] : 150;
$anuncio = isset($_POST['anuncio']) && is_string($_POST['anuncio']) ? trim($_POST['anuncio']) : '';
$f_recepcion = isset($_POST['fecha_recepcion']) && is_string($_POST['fecha_recepcion']) ? trim($_POST['fecha_recepcion']) : '';
$impresion_c = isset($_POST['impresion_color']) && is_string($_POST['impresion_color']) ? trim($_POST['impresion_color']) : 'color';
$impresion_p = isset($_POST['impresion_precio']) && is_string($_POST['impresion_precio']) ? trim($_POST['impresion_precio']) : 'si';

$anuncioMostrar = $anuncio;
$idAnuncio = validar_id_positivo($anuncio);
if ($idAnuncio !== null) {
    $resAnuncio = obtener_anuncio($idAnuncio);
    if ($resAnuncio['ok'] && $resAnuncio['datos'] !== null) {
        $anuncioMostrar = $resAnuncio['datos']['Titulo'];
    }
}

$paginas = 10;
$fotos = 20;
$coste = 10;

for ($i = 1; $i <= $paginas; $i++) {
    if ($i < 5) {
        $coste += 2;
    } elseif ($i <= 10) {
        $coste += 1.8;
    } else {
        $coste += 1.6;
    }
}

if ($impresion_c === 'color') {
    $coste += $fotos * 0.5;
}

if ($resolucion > 300) {
    $coste += $fotos * 0.2;
}

$coste *= $copias;
$costeFormateado = formatearEuro($coste);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud registrada - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Solicitud registrada con éxito</h2>
            <p>Hemos registrado tu solicitud de folleto publicitario con los siguientes datos:</p>
            <ul>
                <li>Texto adicional: <?= e($textoAdicional) ?></li>
                <li>Nombre: <?= e($nombre) ?></li>
                <li>Correo electrónico: <?= e($email) ?></li>
                <li>Dirección: <?= e($calle) ?>, <?= e($numero) ?>, <?= e($cp) ?>, <?= e($localidad) ?>, <?= e($provincia) ?></li>
                <li>Teléfono: <?= e($tlf) ?></li>
                <li>Color de la portada: <?= e($color) ?></li>
                <li>Número de copias: <?= e($copias) ?></li>
                <li>Resolución de impresión: <?= e($resolucion) ?> dpi</li>
                <li>Anuncio: <?= e($anuncioMostrar) ?></li>
                <li>Fecha recepción: <?= e($f_recepcion) ?></li>
                <li>Impresión a color: <?= e($impresion_c) ?></li>
                <li>Impresión del precio: <?= e($impresion_p) ?></li>
            </ul>

            <p><strong>Coste total del folleto publicitario: <?= e($costeFormateado) ?></strong></p>
            <p><a href="menu-usuario.php">Volver al menú de usuario</a></p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
