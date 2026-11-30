<?php
// RESPUESTA CREAR ANUNCIO (INSERT EN BD + INVITACION A SUBIR PRIMERA FOTO)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/validar_anuncio.inc.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('crearAnuncio.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    flash_guardar('crear_anuncio_errores', ['No se ha podido identificar tu usuario.']);
    redirigir('crearAnuncio.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

$validacion = validar_datos_anuncio($_POST);
$errores = $validacion['errores'];
$datos = $validacion['datos'];

$nuevoId = 0;

if (empty($errores)) {
    try {
        $mysqli = abrir_conexion();

        $fPrincipal = '';
        $alternativoDefecto = 'Sin foto principal';

        $stmt = $mysqli->prepare(
            'INSERT INTO anuncios
                (TAnuncio, TVivienda, FPrincipal, Alternativo, Titulo, Precio, Texto, Ciudad, Pais, Superficie, NHabitaciones, NBanyos, Planta, Anyo, Usuario)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'iisssdssidiiiii',
            $datos['id_t_anuncio'],
            $datos['id_t_vivienda'],
            $fPrincipal,
            $alternativoDefecto,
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
            $idUsuario
        );
        $stmt->execute();
        $nuevoId = (int)$mysqli->insert_id;
        $stmt->close();
        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al guardar el anuncio en la base de datos. Comprueba que los datos seleccionados sean válidos.';
    }
}

if (!empty($errores)) {
    flash_guardar('crear_anuncio_errores', $errores);
    flash_guardar('crear_anuncio_datos', $datos);
    redirigir('crearAnuncio.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncio creado - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Inserción realizada, el nuevo anuncio es:</h2>
            <ul>
                <li><strong>Título:</strong> <?= e($datos['titulo']) ?></li>
                <li><strong>Texto:</strong> <?= e($datos['texto']) ?></li>
                <li><strong>Ciudad:</strong> <?= e($datos['ciudad'] !== '' ? $datos['ciudad'] : 'No indicada') ?></li>
                <li><strong>Precio:</strong> <?= e(formatearEuro($datos['precio_num'])) ?></li>
            </ul>

            <p style="margin-top: 20px;">
                <strong>¿Quieres añadir ahora la primera fotografía a este anuncio?</strong>
            </p>
            <p style="margin-top: 10px;">
                <a href="anadirFoto.php?id=<?= $nuevoId ?>" style="display: inline-block; background-color: var(--color-btn-bg); color: var(--color-btn-text); padding: 10px 20px; border-radius: var(--radio); text-decoration: none; font-weight: bold;">Añadir primera foto al anuncio</a>
            </p>
            <p style="margin-top: 15px;">
                <a href="verAnuncio.php?id=<?= $nuevoId ?>">Ver anuncio</a> |
                <a href="misAnuncios.php">Volver a mis anuncios</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
