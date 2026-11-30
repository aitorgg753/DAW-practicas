<?php
// RESPUESTA ANADIR FOTO A ANUNCIO (VALIDACION PHP + INSERT EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('anadirFoto.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    flash_guardar('anadir_foto_errores', ['No se ha podido identificar tu usuario.']);
    redirigir('anadirFoto.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

$anuncioRaw = isset($_POST['anuncio']) ? trim((string)$_POST['anuncio']) : '';
$desdeId = isset($_POST['desde_id']) ? validar_id_positivo($_POST['desde_id']) : null;
$fotoRaw = isset($_POST['foto']) ? trim((string)$_POST['foto']) : '';
$tituloFoto = isset($_POST['titulo_foto']) ? trim((string)$_POST['titulo_foto']) : '';
$textoAlt = isset($_POST['texto_alt']) ? trim((string)$_POST['texto_alt']) : '';

$errores = [];

// Validar anuncio y propiedad
$idAnuncio = filter_var($anuncioRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$anuncioObj = null;
if ($idAnuncio === false) {
    $errores[] = 'Debes seleccionar un anuncio válido.';
} else {
    $resProp = obtener_anuncio_propietario((int)$idAnuncio, $idUsuario);
    if (!$resProp['ok'] || $resProp['datos'] === null) {
        $errores[] = 'El anuncio seleccionado no existe o no te pertenece.';
    } else {
        $anuncioObj = $resProp['datos'];
    }
}

// Validar fichero de foto (sin subida real aun en P10)
$rutaFoto = '';
if ($fotoRaw === '') {
    $errores[] = 'Debes seleccionar un fichero de fotografía.';
} else {
    $nombreArchivo = basename($fotoRaw);
    $rutaFoto = 'img/' . $nombreArchivo;
}

// Titulo obligatorio
if ($tituloFoto === '') {
    $errores[] = 'El título de la foto es obligatorio.';
} elseif (mb_strlen($tituloFoto, 'UTF-8') > 255) {
    $errores[] = 'El título de la foto no puede superar los 255 caracteres.';
}

// Texto alternativo obligatorio, >= 10 caracteres y sin prefijos redundantes
if ($textoAlt === '') {
    $errores[] = 'El texto alternativo es obligatorio.';
} else {
    if (mb_strlen($textoAlt, 'UTF-8') < 10) {
        $errores[] = 'El texto alternativo debe tener una longitud mínima de 10 caracteres.';
    }
    if (mb_strlen($textoAlt, 'UTF-8') > 255) {
        $errores[] = 'El texto alternativo no puede superar los 255 caracteres.';
    }
    if (preg_match('/^(foto|imagen|texto|gr[aá]fico|dibujo|ilustraci[oó]n)\b/iu', $textoAlt)) {
        $errores[] = 'El texto alternativo no debe empezar por palabras redundantes como "foto", "imagen" o "texto".';
    }
}

if (empty($errores)) {
    try {
        $mysqli = abrir_conexion();

        $stmt = $mysqli->prepare('INSERT INTO fotos (Titulo, Foto, Alternativo, Anuncio) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sssi', $tituloFoto, $rutaFoto, $textoAlt, $idAnuncio);
        $stmt->execute();
        $stmt->close();

        // Si el anuncio recien creado no tenia foto principal todavia, asignarle esta
        if ($anuncioObj !== null && empty($anuncioObj['FPrincipal'])) {
            $stmtUpd = $mysqli->prepare('UPDATE anuncios SET FPrincipal = ?, Alternativo = ? WHERE IdAnuncio = ? AND Usuario = ?');
            $stmtUpd->bind_param('ssii', $rutaFoto, $textoAlt, $idAnuncio, $idUsuario);
            $stmtUpd->execute();
            $stmtUpd->close();
        }

        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al guardar la foto en la base de datos.';
    }
}

if (!empty($errores)) {
    flash_guardar('anadir_foto_errores', $errores);
    flash_guardar('anadir_foto_datos', [
        'anuncio' => $anuncioRaw,
        'titulo_foto' => $tituloFoto,
        'texto_alt' => $textoAlt
    ]);
    $destino = $desdeId !== null ? 'anadirFoto.php?id=' . $desdeId : 'anadirFoto.php';
    redirigir($destino);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foto añadida - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Inserción realizada, la nueva foto es:</h2>
            <ul>
                <li><strong>Anuncio:</strong> <?= e($anuncioObj['Titulo']) ?></li>
                <li><strong>Título:</strong> <?= e($tituloFoto) ?></li>
                <li><strong>Texto alternativo:</strong> <?= e($textoAlt) ?></li>
                <li><strong>Fichero:</strong> <?= e($rutaFoto) ?></li>
            </ul>
            <p style="margin-top: 15px;">
                <img src="<?= e($rutaFoto) ?>" alt="<?= e($textoAlt) ?>" style="max-width: 350px; border-radius: 8px;">
            </p>
            <p style="margin-top: 15px;">
                <a href="anadirFoto.php?id=<?= (int)$idAnuncio ?>">Añadir otra foto</a> |
                <a href="verFotosPrivada.php?id=<?= (int)$idAnuncio ?>">Ver fotos del anuncio</a> |
                <a href="verAnuncio.php?id=<?= (int)$idAnuncio ?>">Volver al anuncio</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
