<?php
// MODIFICAR ANUNCIO (USA FORMULARIO COMPARTIDO)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$errorCarga = '';
$idAnuncioEditar = 0;

$errores = flash_leer('modificar_anuncio_errores');
$datos = flash_leer('modificar_anuncio_datos');
if (!is_array($errores)) {
    $errores = [];
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $errorCarga = 'No se ha podido identificar tu cuenta de usuario.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    $idNum = isset($_GET['id']) ? validar_id_positivo($_GET['id']) : null;

    if ($idNum === null) {
        $errorCarga = 'Identificador de anuncio no válido.';
    } else {
        $resAnuncio = obtener_anuncio_propietario($idNum, $idUsuario);
        if (!$resAnuncio['ok']) {
            $errorCarga = $resAnuncio['error'];
        } elseif ($resAnuncio['datos'] === null) {
            $errorCarga = 'No tienes permiso para modificar este anuncio o el anuncio no existe.';
        } else {
            $idAnuncioEditar = $idNum;
            if (!is_array($datos) || empty($datos)) {
                $a = $resAnuncio['datos'];
                $datos = [
                    'titulo' => (string)$a['Titulo'],
                    'texto' => (string)$a['Texto'],
                    'ciudad' => (string)$a['Ciudad'],
                    'pais' => (string)$a['Pais'],
                    'precio' => (string)$a['Precio'],
                    't_anuncio' => (string)$a['TAnuncio'],
                    't_vivienda' => (string)$a['TVivienda'],
                    'superficie' => (string)$a['Superficie'],
                    'habitaciones' => (string)$a['NHabitaciones'],
                    'banos' => (string)$a['NBanyos'],
                    'planta' => (string)$a['Planta'],
                    'anyo' => (string)$a['Anyo']
                ];
            }
        }
    }
}

$modoAnuncio = 'modificar';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar anuncio - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/registro.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2 style="text-align: center; margin-bottom: 20px;">Modificar anuncio</h2>

            <?php if ($errorCarga !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorCarga) ?></p>
                <p style="text-align: center;"><a href="misAnuncios.php">Volver a mis anuncios</a></p>
            <?php else: ?>
                <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>
                <?php include(__DIR__ . '/inc/formulario_anuncio.inc.php'); ?>

                <p style="margin-top: 20px; text-align: center;">
                    <a href="verAnuncio.php?id=<?= $idAnuncioEditar ?>">Volver al anuncio</a>
                </p>
            <?php endif; ?>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
