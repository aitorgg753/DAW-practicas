<?php
// CONTROL DE ACCESO Y ULTIMOS ANUNCIOS
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$resUltimos = obtener_ultimos_anuncios(obtener_limite_portada());
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PI - Pisos &amp; Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/index.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <h2 id="subBusqueda">Buscar vivienda</h2>
        <form action="listado.php" id="formBusqueda" method="get">
            <input type="text" placeholder="Ej: local alquiler alicante" class="borde" name="filtroBusqueda" maxlength="200">
            <button type="submit">Buscar</button>
        </form>

        <?php include(__DIR__ . '/inc/ultimosAnuncios.inc.php'); ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
