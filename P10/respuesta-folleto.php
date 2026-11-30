<?php
// RESPUESTA SOLICITAR FOLLETO (CALCULO REAL DE COSTE + INSERT EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

// Parametro facil de modificar: numero fijo de fotos por pagina
define('FOTOS_POR_PAGINA', 3);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('folleto.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    flash_guardar('folleto_errores', ['No se ha podido identificar tu usuario.']);
    redirigir('folleto.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

$textoAdicional = isset($_POST['texto_adicional']) ? trim((string)$_POST['texto_adicional']) : '';
$nombre = isset($_POST['nombre']) ? trim((string)$_POST['nombre']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$calle = isset($_POST['calle']) ? trim((string)$_POST['calle']) : '';
$numero = isset($_POST['numero']) ? trim((string)$_POST['numero']) : '';
$cp = isset($_POST['cp']) ? trim((string)$_POST['cp']) : '';
$localidad = isset($_POST['localidad']) ? trim((string)$_POST['localidad']) : '';
$provincia = isset($_POST['provincia']) ? trim((string)$_POST['provincia']) : '';
$tlf = isset($_POST['telefono']) ? trim((string)$_POST['telefono']) : '';
$color = isset($_POST['color_portada']) ? trim((string)$_POST['color_portada']) : '';
$copiasRaw = isset($_POST['copias']) ? trim((string)$_POST['copias']) : '';
$resolucionRaw = isset($_POST['resolucion']) ? trim((string)$_POST['resolucion']) : '';
$anuncioRaw = isset($_POST['anuncio']) ? trim((string)$_POST['anuncio']) : '';
$fechaRaw = isset($_POST['fecha_recepcion']) ? trim((string)$_POST['fecha_recepcion']) : '';
$impresionColor = isset($_POST['impresion_color']) ? trim((string)$_POST['impresion_color']) : '';
$impresionPrecio = isset($_POST['impresion_precio']) ? trim((string)$_POST['impresion_precio']) : '';

$errores = [];

if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 200) {
    $errores[] = 'El nombre es obligatorio (máximo 200 caracteres).';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    $errores[] = 'Debes introducir un correo electrónico válido.';
}

if ($calle === '' || $numero === '' || $cp === '' || $localidad === '' || $provincia === '') {
    $errores[] = 'Debes rellenar todos los campos de la dirección (calle, número, CP, localidad y provincia).';
}

if ($color === '' || mb_strlen($color, 'UTF-8') > 50) {
    $errores[] = 'Debes seleccionar un color de portada válido.';
}

$copias = filter_var($copiasRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
if ($copias === false) {
    $errores[] = 'El número de copias debe ser un entero entre 1 y 100.';
}

$resolucion = filter_var($resolucionRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 150, 'max_range' => 900]]);
if ($resolucion === false) {
    $errores[] = 'La resolución debe ser un entero entre 150 y 900 dpi.';
}

$idAnuncio = filter_var($anuncioRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$anuncioObj = null;
if ($idAnuncio === false) {
    $errores[] = 'Debes seleccionar uno de tus anuncios.';
} else {
    $resProp = obtener_anuncio_propietario((int)$idAnuncio, $idUsuario);
    if (!$resProp['ok'] || $resProp['datos'] === null) {
        $errores[] = 'El anuncio seleccionado no existe o no te pertenece.';
    } else {
        $anuncioObj = $resProp['datos'];
    }
}

$fechaSql = null;
if ($fechaRaw !== '') {
    $fechaSql = validar_fecha_iso($fechaRaw);
    if ($fechaSql === null) {
        $errores[] = 'La fecha de recepción no es válida.';
    }
}

if ($impresionColor !== 'color' && $impresionColor !== 'bn') {
    $errores[] = 'Debes elegir si la impresión es a color o en blanco y negro.';
}

if ($impresionPrecio !== 'si' && $impresionPrecio !== 'no') {
    $errores[] = 'Debes indicar si deseas imprimir el precio.';
}

if (mb_strlen($textoAdicional, 'UTF-8') > 4000) {
    $errores[] = 'El texto adicional no puede superar los 4000 caracteres.';
}

if (mb_strlen($tlf, 'UTF-8') > 20) {
    $errores[] = 'El teléfono no puede superar los 20 caracteres.';
}

$direccionCompleta = "$calle $numero, $cp, $localidad, $provincia";
$numFotos = 0;
$paginas = 1;
$coste = 0.0;

if (empty($errores)) {
    // Contar fotos reales del anuncio para calcular paginas y coste
    $resFotos = obtener_fotos((int)$idAnuncio);
    $numFotos = $resFotos['ok'] ? count($resFotos['datos']) : 0;
    if (!empty($anuncioObj['FPrincipal'])) {
        $numFotos++;
    }

    $paginas = max(1, (int)ceil($numFotos / FOTOS_POR_PAGINA));

    $coste = 10.0;
    for ($i = 1; $i <= $paginas; $i++) {
        if ($i < 5) {
            $coste += 2.0;
        } elseif ($i <= 10) {
            $coste += 1.8;
        } else {
            $coste += 1.6;
        }
    }

    if ($impresionColor === 'color') {
        $coste += $numFotos * 0.5;
    }

    if ($resolucion > 300) {
        $coste += $numFotos * 0.2;
    }

    $coste = round($coste * $copias, 2);

    $iColor = ($impresionColor === 'color') ? 1 : 0;
    $iPrecio = ($impresionPrecio === 'si') ? 1 : 0;

    try {
        $mysqli = abrir_conexion();
        $stmt = $mysqli->prepare(
            'INSERT INTO solicitudes
                (Anuncio, Texto, Nombre, Email, Direccion, Telefono, Color, Copias, Resolucion, Fecha, IColor, IPrecio, Coste)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'issssssiisiid',
            $idAnuncio,
            $textoAdicional,
            $nombre,
            $email,
            $direccionCompleta,
            $tlf,
            $color,
            $copias,
            $resolucion,
            $fechaSql,
            $iColor,
            $iPrecio,
            $coste
        );
        $stmt->execute();
        $stmt->close();
        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al registrar la solicitud en la base de datos.';
    }
}

if (!empty($errores)) {
    flash_guardar('folleto_errores', $errores);
    flash_guardar('folleto_datos', $_POST);
    redirigir('folleto.php');
    exit;
}

$costeFormateado = formatearEuro($coste);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud registrada - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Solicitud registrada con éxito</h2>
            <p>Hemos guardado tu solicitud de folleto publicitario en la base de datos:</p>
            <ul>
                <li><strong>Anuncio:</strong> <?= e($anuncioObj['Titulo']) ?></li>
                <li><strong>Fotos del anuncio:</strong> <?= $numFotos ?> (<?= $paginas ?> página(s), a <?= FOTOS_POR_PAGINA ?> fotos/página)</li>
                <li><strong>Texto adicional:</strong> <?= e($textoAdicional) ?></li>
                <li><strong>Nombre:</strong> <?= e($nombre) ?></li>
                <li><strong>Correo electrónico:</strong> <?= e($email) ?></li>
                <li><strong>Dirección:</strong> <?= e($direccionCompleta) ?></li>
                <li><strong>Teléfono:</strong> <?= e($tlf) ?></li>
                <li><strong>Color de la portada:</strong> <?= e($color) ?></li>
                <li><strong>Número de copias:</strong> <?= (int)$copias ?></li>
                <li><strong>Resolución de impresión:</strong> <?= (int)$resolucion ?> dpi</li>
                <li><strong>Fecha recepción:</strong> <?= e($fechaSql !== null ? formatear_fecha_es($fechaSql) : 'No indicada') ?></li>
                <li><strong>Impresión a color:</strong> <?= $impresionColor === 'color' ? 'Color' : 'Blanco y negro' ?></li>
                <li><strong>Impresión del precio:</strong> <?= $impresionPrecio === 'si' ? 'Sí' : 'No' ?></li>
            </ul>

            <p><strong>Coste total del folleto publicitario: <?= e($costeFormateado) ?></strong></p>
            <p><a href="menu-usuario.php">Volver al menú de usuario</a></p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
