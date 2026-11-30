<?php
// CONTROL DE ACCESO Y CARGA DE LISTAS DE BUSQUEDA
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$resTA = obtener_tipos_anuncios();
$resTV = obtener_tipos_viviendas();
$resPaises = obtener_paises();

$listaTiposAnuncios = $resTA['ok'] ? $resTA['datos'] : [];
$listaTiposViviendas = $resTV['ok'] ? $resTV['datos'] : [];
$listaPaises = $resPaises['ok'] ? $resPaises['datos'] : [];
$errorBd = (!$resTA['ok'] || !$resTV['ok'] || !$resPaises['ok']) ? mensaje_error_bd() : '';
$actionFormulario = 'listado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Buscador - PI Pisos e Inmuebles</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/busqueda.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <?php include(__DIR__ . '/inc/formularioBusqueda.inc.php'); ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
