<?php
// RESPUESTA DARME DE BAJA (DELETE EN BD DE USUARIO Y TODOS SUS DATOS)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('darmeBaja.php');
    exit;
}

$pwdActual = isset($_POST['password_actual']) ? (string)$_POST['password_actual'] : '';
if ($pwdActual === '') {
    flash_guardar('error_baja', 'Debes introducir tu contraseña actual para confirmar la baja.');
    redirigir('darmeBaja.php');
    exit;
}

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    flash_guardar('error_baja', 'No se ha podido identificar tu usuario.');
    redirigir('darmeBaja.php');
    exit;
}
$idUsuario = (int)$resUsuario['datos']['IdUsuario'];

try {
    $mysqli = abrir_conexion();

    // Verificar contrasena actual
    $stmtClave = $mysqli->prepare('SELECT Clave FROM usuarios WHERE IdUsuario = ?');
    $stmtClave->bind_param('i', $idUsuario);
    $stmtClave->execute();
    $filaClave = $stmtClave->get_result()->fetch_assoc();
    $stmtClave->close();

    if (!$filaClave || !password_verify($pwdActual, $filaClave['Clave'])) {
        $mysqli->close();
        flash_guardar('error_baja', 'La contraseña actual es incorrecta.');
        redirigir('darmeBaja.php');
        exit;
    }

    // Borrar datos asociados respetando claves ajenas
    $mysqli->begin_transaction();

    $stmtMsg = $mysqli->prepare(
        'DELETE FROM mensajes
         WHERE UsuOrigen = ? OR UsuDestino = ?
            OR Anuncio IN (SELECT IdAnuncio FROM anuncios WHERE Usuario = ?)'
    );
    $stmtMsg->bind_param('iii', $idUsuario, $idUsuario, $idUsuario);
    $stmtMsg->execute();
    $stmtMsg->close();

    $stmtSol = $mysqli->prepare(
        'DELETE FROM solicitudes WHERE Anuncio IN (SELECT IdAnuncio FROM anuncios WHERE Usuario = ?)'
    );
    $stmtSol->bind_param('i', $idUsuario);
    $stmtSol->execute();
    $stmtSol->close();

    $stmtFot = $mysqli->prepare(
        'DELETE FROM fotos WHERE Anuncio IN (SELECT IdAnuncio FROM anuncios WHERE Usuario = ?)'
    );
    $stmtFot->bind_param('i', $idUsuario);
    $stmtFot->execute();
    $stmtFot->close();

    $stmtAnu = $mysqli->prepare('DELETE FROM anuncios WHERE Usuario = ?');
    $stmtAnu->bind_param('i', $idUsuario);
    $stmtAnu->execute();
    $stmtAnu->close();

    $stmtUsu = $mysqli->prepare('DELETE FROM usuarios WHERE IdUsuario = ?');
    $stmtUsu->bind_param('i', $idUsuario);
    $stmtUsu->execute();
    $stmtUsu->close();

    $mysqli->commit();
    $mysqli->close();

    // Cerrar sesion y borrar cookie recuerdame
    recordar_borrar();
    $_SESSION = [];
    session_destroy();
} catch (mysqli_sql_exception $e) {
    flash_guardar('error_baja', 'Error al eliminar la cuenta en la base de datos.');
    redirigir('darmeBaja.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baja completada - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/respuesta-folleto.css">
</head>
<body>
    <?php include_once("inc/headerSinSes.inc.php"); ?>
    <main>
        <section>
            <h2>Borrado realizado</h2>
            <p>Tu cuenta de usuario y todos los datos asociados han sido eliminados correctamente de la base de datos.</p>
            <p><a href="index.php">Volver a la página principal</a></p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
