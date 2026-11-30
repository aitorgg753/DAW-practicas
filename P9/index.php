<?php
// INICIO DE PAGINA PRINCIPAL
require_once(__DIR__ . '/inc/inicio_sesion.php');
require_once(__DIR__ . '/inc/consultas.php');

$mensajeError = flash_leer('error_login');
$mensajeAcceso = flash_leer('error_acceso');
$usuPrevio = flash_leer('nomUsu_previo');

$estaIdentificado = isset($_SESSION['usuario_logueado']);
$estaRecordado = esta_recordado();
$mensajeUltimaVisita = ($estaRecordado && !empty($_SESSION['ultima_visita'])) ? obtener_mensaje_ultima_visita() : '';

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
    <?php
    if ($estaIdentificado || $estaRecordado) {
        include_once("inc/headerSesIni.inc.php");
    } else {
        include_once("inc/headerSinSes.inc.php");
    }
    ?>
    <main>
        <h2 class="subtitulo" id="subBusqueda">Buscar vivienda</h2>

        <form id="formBusqueda" action="<?= ($estaIdentificado || $estaRecordado) ? 'listado.php' : 'listadoSinSes.php' ?>" method="get">
            <input type="text" placeholder="Ej: local alquiler alicante" class="borde" name="filtroBusqueda" maxlength="200">
            <button type="submit">Buscar</button>
        </form>

        <?php if ($estaRecordado): ?>
            <div id="iniSes" class="tarjeta" style="margin: 20px 0; padding: 20px; border: 1px solid var(--color-borde, #ccc);">
                <h2 class="subtitulo">Sesión recordada</h2>
                <p><strong><?= e($mensajeUltimaVisita) ?></strong></p>
                <p style="margin-top: 15px;">
                    <a href="menu-usuario.php" class="boton" style="display:inline-block; padding:8px 16px; background-color:var(--color-primario, #0066cc); color:#fff; text-decoration:none; margin-right:10px; border-radius:4px;">Acceder</a>
                    <a href="logout.php" class="boton" style="display:inline-block; padding:8px 16px; background-color:#666; color:#fff; text-decoration:none; border-radius:4px;">Salir</a>
                </p>
            </div>
        <?php else: ?>
            <form id="iniSes" action="control_acceso.php" method="post" novalidate>
                <input type="hidden" name="redirigir" value="index">
                <h2 class="subtitulo">Iniciar sesión</h2>
                <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>

                <?php if (!empty($mensajeError)): ?>
                    <p style="color: red; font-weight: bold;"><?= e($mensajeError) ?></p>
                <?php endif; ?>

                <?php if (!empty($mensajeAcceso)): ?>
                    <p style="color: #b35900; font-weight: bold; background-color: #fff3cd; padding: 8px; border: 1px solid #ffeeba; border-radius: 4px;"><?= e($mensajeAcceso) ?></p>
                <?php endif; ?>

                <label for="nomUsu">Nombre de usuario (*)</label>
                <small class="texto-ayuda">Introduce tu nombre de usuario.</small>
                <input type="text" id="nomUsu" name="nomUsu" value="<?= e($usuPrevio) ?>">

                <label for="pwd">Contraseña (*)</label>
                <small class="texto-ayuda">Introduce tu contraseña.</small>
                <input type="password" id="pwd" name="pwd">

                <p style="margin-top: 10px;">
                    <input type="checkbox" id="recordarme" name="recordarme" value="1">
                    <label for="recordarme">Recordarme en este equipo</label>
                </p>

                <button type="submit" id="btnEntrar">Entrar</button>
            </form>
        <?php endif; ?>

        <?php include(__DIR__ . '/inc/ultimosAnuncios.inc.php'); ?>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
