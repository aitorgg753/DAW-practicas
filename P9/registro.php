<?php
// FORMULARIO DE REGISTRO
require_once(__DIR__ . '/inc/inicio_sesion.php');

$errores = flash_leer('registro_errores');
$datos = flash_leer('registro_datos');
$mensajeExito = '';

if (!is_array($errores)) {
    $errores = [];
}
if (!is_array($datos)) {
    $datos = [];
}

$modoFormulario = 'registro';
$textoBoton = 'Enviar registro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de nuevo usuario - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/registro.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSinSes.inc.php"); ?>
    <main>
        <section>
            <h2>Formulario de registro</h2>
            <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>

            <?php include(__DIR__ . '/inc/formulario_usuario.inc.php'); ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
