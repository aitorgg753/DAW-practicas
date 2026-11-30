<?php
// RESPUESTA CONFIGURAR ESTILO (UPDATE EN BD Y APLICACION INMEDIATA)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('estilos.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    flash_guardar('error_estilo', 'No se ha podido identificar tu usuario.');
    redirigir('estilos.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

$idEstilo = filter_input(INPUT_POST, 'id_estilo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idEstilo === false || $idEstilo === null) {
    flash_guardar('error_estilo', 'Debes seleccionar un estilo válido.');
    redirigir('estilos.php');
    exit;
}

$estiloElegido = null;
try {
    $mysqli = abrir_conexion();

    $stmtSel = $mysqli->prepare('SELECT IdEstilo, Nombre, Descripcion, Fichero FROM estilos WHERE IdEstilo = ?');
    $stmtSel->bind_param('i', $idEstilo);
    $stmtSel->execute();
    $estiloElegido = $stmtSel->get_result()->fetch_assoc();
    $stmtSel->close();

    if (!$estiloElegido) {
        $mysqli->close();
        flash_guardar('error_estilo', 'El estilo seleccionado no existe.');
        redirigir('estilos.php');
        exit;
    }

    $stmtUpd = $mysqli->prepare('UPDATE usuarios SET Estilo = ? WHERE IdUsuario = ?');
    $stmtUpd->bind_param('ii', $idEstilo, $idUsuario);
    $stmtUpd->execute();
    $stmtUpd->close();
    $mysqli->close();

    // Aplicar el estilo en la sesion antes de pintar el HTML
    $_SESSION['estilo_css'] = $estiloElegido['Fichero'];
} catch (mysqli_sql_exception $e) {
    flash_guardar('error_estilo', 'Error al guardar el estilo en la base de datos.');
    redirigir('estilos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración modificada - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Configuración modificada</h2>
            <p>Tu nuevo estilo ha sido guardado en la base de datos y ya se está aplicando en esta página:</p>
            <ul>
                <li><strong>Estilo seleccionado:</strong> <?= e($estiloElegido['Nombre']) ?></li>
                <li><strong>Descripción:</strong> <?= e($estiloElegido['Descripcion']) ?></li>
            </ul>
            <p>
                <a href="estilos.php">Cambiar de estilo</a> |
                <a href="menu-usuario.php">Volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
