<?php
// CREAR ANUNCIO (USA FORMULARIO COMPARTIDO)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();

$errores = flash_leer('crear_anuncio_errores');
$datos = flash_leer('crear_anuncio_datos');
if (!is_array($errores)) {
    $errores = [];
}
if (!is_array($datos)) {
    $datos = [];
}

$modoAnuncio = 'crear';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear anuncio - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/registro.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2 style="text-align: center; margin-bottom: 20px;">Crear anuncio</h2>
            <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>

            <?php include(__DIR__ . '/inc/formulario_anuncio.inc.php'); ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
