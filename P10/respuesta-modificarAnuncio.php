<?php
// RESPUESTA MODIFICAR ANUNCIO (UPDATE EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/validar_anuncio.inc.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('misAnuncios.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    redirigir('misAnuncios.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

$idAnuncio = isset($_POST['idAnuncio']) ? validar_id_positivo($_POST['idAnuncio']) : null;
if ($idAnuncio === null) {
    redirigir('misAnuncios.php');
    exit;
}

$resProp = obtener_anuncio_propietario($idAnuncio, $idUsuario);
if (!$resProp['ok'] || $resProp['datos'] === null) {
    redirigir('misAnuncios.php');
    exit;
}

$validacion = validar_datos_anuncio($_POST);
$errores = $validacion['errores'];
$datos = $validacion['datos'];

if (empty($errores)) {
    try {
        $mysqli = abrir_conexion();
        $stmt = $mysqli->prepare(
            'UPDATE anuncios
             SET TAnuncio = ?, TVivienda = ?, Titulo = ?, Precio = ?, Texto = ?, Ciudad = ?, Pais = ?,
                 Superficie = ?, NHabitaciones = ?, NBanyos = ?, Planta = ?, Anyo = ?
             WHERE IdAnuncio = ? AND Usuario = ?'
        );
        $stmt->bind_param(
            'iisdssidiiiiii',
            $datos['id_t_anuncio'],
            $datos['id_t_vivienda'],
            $datos['titulo'],
            $datos['precio_num'],
            $datos['texto'],
            $datos['ciudad'],
            $datos['id_pais'],
            $datos['superficie_num'],
            $datos['habitaciones_num'],
            $datos['banos_num'],
            $datos['planta_num'],
            $datos['anyo_num'],
            $idAnuncio,
            $idUsuario
        );
        $stmt->execute();
        $stmt->close();
        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al modificar el anuncio en la base de datos.';
    }
}

if (!empty($errores)) {
    flash_guardar('modificar_anuncio_errores', $errores);
    flash_guardar('modificar_anuncio_datos', $datos);
    redirigir('modificarAnuncio.php?id=' . $idAnuncio);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncio modificado - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Modificación realizada, tu anuncio es:</h2>
            <ul>
                <li><strong>Título:</strong> <?= e($datos['titulo']) ?></li>
                <li><strong>Texto:</strong> <?= e($datos['texto']) ?></li>
                <li><strong>Ciudad:</strong> <?= e($datos['ciudad'] !== '' ? $datos['ciudad'] : 'No indicada') ?></li>
                <li><strong>Precio:</strong> <?= e(formatearEuro($datos['precio_num'])) ?></li>
            </ul>
            <p>
                <a href="verAnuncio.php?id=<?= $idAnuncio ?>">Ver anuncio</a> |
                <a href="misAnuncios.php">Volver a mis anuncios</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
