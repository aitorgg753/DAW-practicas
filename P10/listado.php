<?php
// CONTROL DE ACCESO PARA RESULTADOS DE BUSQUEDA
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de búsqueda - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/listado.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <?php include(__DIR__ . '/inc/listadoResultados.inc.php'); ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
