<?php
// CONTROL DE ACCESO Y CARGA DE LISTAS DE CREAR ANUNCIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/listasDesplegables.inc.php');

$resTA = obtener_tipos_anuncios();
$resTV = obtener_tipos_viviendas();
$resPaises = obtener_paises();

$listaTA = $resTA['ok'] ? $resTA['datos'] : [];
$listaTV = $resTV['ok'] ? $resTV['datos'] : [];
$listaPaises = $resPaises['ok'] ? $resPaises['datos'] : [];
$errorBd = (!$resTA['ok'] || !$resTV['ok'] || !$resPaises['ok']) ? mensaje_error_bd() : '';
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

            <?php if ($errorBd !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorBd) ?></p>
            <?php endif; ?>

            <form action="" method="post">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Ej. Piso en Alicante">

                <label for="descripcion">Descripción:</label>
                <input type="text" id="descripcion" name="descripcion" placeholder="Ej. Piso de 3 habitaciones, 2 baños, cocina equipada...">

                <label for="ciudad">Ciudad:</label>
                <input type="text" id="ciudad" name="ciudad" placeholder="Ej. Alicante">

                <label for="pais">País:</label>
                <?php mostrar_select_paises($listaPaises, '', 'pais', 'pais', 'Selecciona un país'); ?>

                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" min="0" step="0.01" placeholder="Ej. 150000">

                <label for="t_anuncio">Tipo de anuncio:</label>
                <?php mostrar_select_tipos_anuncios($listaTA, '', 't_anuncio', 't_anuncio', 'Selecciona un tipo'); ?>

                <label for="t_vivienda">Tipo de vivienda:</label>
                <?php mostrar_select_tipos_viviendas($listaTV, '', 't_vivienda', 't_vivienda', 'Selecciona un tipo'); ?>

                <button type="submit">Crear anuncio</button>
                <button type="reset">Borrar datos</button>
            </form>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
