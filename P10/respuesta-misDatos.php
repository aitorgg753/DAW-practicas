<?php
// RESPUESTA DE MODIFICACION DE MIS DATOS (UPDATE EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/validar_usuario.inc.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('misDatos.php');
    exit;
}

$resActual = obtener_usuario_sesion_actual();
if (!$resActual['ok'] || $resActual['datos'] === null) {
    flash_guardar('misdatos_errores', ['No se ha podido cargar tu usuario actual.']);
    redirigir('misDatos.php');
    exit;
}

$idUsuario = (int)$resActual['datos']['IdUsuario'];
$fotoActual = (string)$resActual['datos']['Foto'];

$resultado = validar_datos_usuario($_POST, true);
$errores = $resultado['errores'];
$datos = $resultado['datos'];
$datos['foto'] = $fotoActual;

$pwdActual = isset($_POST['password_actual']) ? (string)$_POST['password_actual'] : '';
if ($pwdActual === '') {
    $errores[] = 'Debes introducir tu contraseña actual para confirmar los cambios.';
}

$nombrePais = '';
$cambioClave = ($datos['password'] !== '');

try {
    $mysqli = abrir_conexion();

    // Comprobar contrasena actual del usuario
    if ($pwdActual !== '') {
        $stmtClave = $mysqli->prepare('SELECT Clave FROM usuarios WHERE IdUsuario = ?');
        $stmtClave->bind_param('i', $idUsuario);
        $stmtClave->execute();
        $filaClave = $stmtClave->get_result()->fetch_assoc();
        $stmtClave->close();

        if (!$filaClave || !password_verify($pwdActual, $filaClave['Clave'])) {
            $errores[] = 'La contraseña actual no es correcta.';
        }
    }

    // Comprobar que el nombre de usuario no este ocupado por otro usuario
    if (empty($errores)) {
        $stmtCheck = $mysqli->prepare('SELECT IdUsuario FROM usuarios WHERE NomUsuario = ? AND IdUsuario != ?');
        $stmtCheck->bind_param('si', $datos['nombre'], $idUsuario);
        $stmtCheck->execute();
        $stmtCheck->store_result();
        if ($stmtCheck->num_rows > 0) {
            $errores[] = 'Ese nombre de usuario ya está en uso por otra cuenta.';
        }
        $stmtCheck->close();
    }

    // Comprobar que el pais existe
    if (empty($errores)) {
        $stmtPais = $mysqli->prepare('SELECT NomPais FROM paises WHERE IdPais = ?');
        $stmtPais->bind_param('i', $datos['id_pais']);
        $stmtPais->execute();
        $resPais = $stmtPais->get_result()->fetch_assoc();
        $stmtPais->close();

        if (!$resPais) {
            $errores[] = 'El país seleccionado no existe en la base de datos.';
        } else {
            $nombrePais = $resPais['NomPais'];
        }
    }

    // Actualizar datos del usuario
    if (empty($errores)) {
        if ($cambioClave) {
            $nuevaHash = password_hash($datos['password'], PASSWORD_DEFAULT);
            $stmtUpd = $mysqli->prepare(
                'UPDATE usuarios
                 SET NomUsuario = ?, Clave = ?, Email = ?, Sexo = ?, FNacimiento = ?, Ciudad = ?, Pais = ?
                 WHERE IdUsuario = ?'
            );
            $stmtUpd->bind_param(
                'sssissii',
                $datos['nombre'],
                $nuevaHash,
                $datos['email'],
                $datos['sexo_codigo'],
                $datos['fecha_sql'],
                $datos['ciudad'],
                $datos['id_pais'],
                $idUsuario
            );
        } else {
            $stmtUpd = $mysqli->prepare(
                'UPDATE usuarios
                 SET NomUsuario = ?, Email = ?, Sexo = ?, FNacimiento = ?, Ciudad = ?, Pais = ?
                 WHERE IdUsuario = ?'
            );
            $stmtUpd->bind_param(
                'ssissii',
                $datos['nombre'],
                $datos['email'],
                $datos['sexo_codigo'],
                $datos['fecha_sql'],
                $datos['ciudad'],
                $datos['id_pais'],
                $idUsuario
            );
        }

        $stmtUpd->execute();
        $stmtUpd->close();

        // Actualizar nombre en la sesion actual
        $_SESSION['usuario_logueado'] = $datos['nombre'];
        $_SESSION['nombre'] = $datos['nombre'];
    }

    $mysqli->close();
} catch (mysqli_sql_exception $e) {
    $errores[] = 'Error al actualizar tus datos en la base de datos.';
}

if (!empty($errores)) {
    flash_guardar('misdatos_errores', $errores);
    flash_guardar('misdatos_datos', $datos);
    redirigir('misDatos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos modificados - PI Pisos e Inmuebles</title>
    <link href="css/global.css" rel="stylesheet">
    <link href="css/respuesta-folleto.css" rel="stylesheet">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Modificación realizada</h2>
            <p>Tus datos actualizados son:</p>
            <ul>
                <li><strong>Nombre de usuario:</strong> <?= e($datos['nombre']) ?></li>
                <li><strong>Contraseña:</strong> <?= $cambioClave ? 'Actualizada correctamente' : 'Sin cambios' ?></li>
                <li><strong>Email:</strong> <?= e($datos['email']) ?></li>
                <li><strong>Sexo:</strong> <?= e($datos['sexo']) ?></li>
                <li><strong>Fecha de nacimiento:</strong> <?= e($datos['fecha_nacimiento']) ?></li>
                <li><strong>Ciudad:</strong> <?= e($datos['ciudad'] !== '' ? $datos['ciudad'] : 'No indicada') ?></li>
                <li><strong>País:</strong> <?= e($nombrePais) ?></li>
            </ul>
            <p>
                <a href="misDatos.php">Volver a Mis datos</a> |
                <a href="menu-usuario.php">Volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
