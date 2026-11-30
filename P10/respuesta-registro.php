<?php
// RESPUESTA DE REGISTRO DE NUEVO USUARIO (INSERT EN BD)
require_once(__DIR__ . '/inc/inicio_sesion.php');
require_once(__DIR__ . '/inc/consultas.php');
require_once(__DIR__ . '/inc/validar_usuario.inc.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('registro.php');
    exit;
}

$resultado = validar_datos_usuario($_POST, false);
$errores = $resultado['errores'];
$datos = $resultado['datos'];

$mysqli = null;
$nombrePais = '';

if (empty($errores)) {
    try {
        $mysqli = abrir_conexion();

        // Comprobar si el nombre de usuario ya existe
        $stmtCheck = $mysqli->prepare('SELECT IdUsuario FROM usuarios WHERE NomUsuario = ?');
        $stmtCheck->bind_param('s', $datos['nombre']);
        $stmtCheck->execute();
        $stmtCheck->store_result();
        if ($stmtCheck->num_rows > 0) {
            $errores[] = 'Ese nombre de usuario ya está registrado.';
        }
        $stmtCheck->close();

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

        // Insertar nuevo usuario
        if (empty($errores)) {
            $claveHash = password_hash($datos['password'], PASSWORD_DEFAULT);
            $fotoVacia = '';
            $estiloPorDefecto = 2;

            $stmtIns = $mysqli->prepare(
                'INSERT INTO usuarios (NomUsuario, Clave, Email, Sexo, FNacimiento, Ciudad, Pais, Foto, Estilo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmtIns->bind_param(
                'sssissisi',
                $datos['nombre'],
                $claveHash,
                $datos['email'],
                $datos['sexo_codigo'],
                $datos['fecha_sql'],
                $datos['ciudad'],
                $datos['id_pais'],
                $fotoVacia,
                $estiloPorDefecto
            );
            $stmtIns->execute();
            $stmtIns->close();
        }

        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errores[] = 'Error al registrar el usuario en la base de datos.';
    }
}

if (!empty($errores)) {
    flash_guardar('registro_errores', $errores);
    flash_guardar('registro_datos', $datos);
    redirigir('registro.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro completado - PI Pisos e Inmuebles</title>
    <link href="css/global.css" rel="stylesheet">
    <link href="css/respuesta-folleto.css" rel="stylesheet">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSinSes.inc.php"); ?>
    <main>
        <section>
            <h2>Inserción realizada, registro completado con éxito</h2>
            <p>Tus datos registrados son:</p>
            <ul>
                <li><strong>Nombre de usuario:</strong> <?= e($datos['nombre']) ?></li>
                <li><strong>Email:</strong> <?= e($datos['email']) ?></li>
                <li><strong>Sexo:</strong> <?= e($datos['sexo']) ?></li>
                <li><strong>Fecha de nacimiento:</strong> <?= e($datos['fecha_nacimiento']) ?></li>
                <li><strong>Ciudad:</strong> <?= e($datos['ciudad'] !== '' ? $datos['ciudad'] : 'No indicada') ?></li>
                <li><strong>País:</strong> <?= e($nombrePais) ?></li>
            </ul>
            <p><a href="index.php">Ir al inicio para iniciar sesión</a></p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
