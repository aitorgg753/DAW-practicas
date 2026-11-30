<?php
// CONTROL DE ACCESO Y CARGA DE DATOS DEL USUARIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$errores = flash_leer('misdatos_errores');
$datos = flash_leer('misdatos_datos');
$mensajeExito = flash_leer('misdatos_ok');
$errorCarga = '';

if (!is_array($errores)) {
    $errores = [];
}
if (!is_string($mensajeExito)) {
    $mensajeExito = '';
}

if (!is_array($datos) || empty($datos)) {
    $resUsuario = obtener_usuario_sesion_actual();
    if (!$resUsuario['ok']) {
        $errorCarga = $resUsuario['error'];
        $datos = [];
    } elseif ($resUsuario['datos'] === null) {
        $errorCarga = 'No se han encontrado los datos de tu usuario en la base de datos.';
        $datos = [];
    } else {
        $usuario = $resUsuario['datos'];
        $mapaSexo = [
            0 => 'masculino',
            1 => 'femenino',
            2 => 'otro'
        ];
        $codigoSexo = (int)$usuario['Sexo'];

        $datos = [
            'nombre' => (string)$usuario['NomUsuario'],
            'email' => (string)$usuario['Email'],
            'sexo' => isset($mapaSexo[$codigoSexo]) ? $mapaSexo[$codigoSexo] : '',
            'fecha_nacimiento' => formatear_fecha_es($usuario['FNacimiento']),
            'ciudad' => (string)$usuario['Ciudad'],
            'pais' => (string)$usuario['Pais'],
            'foto' => (string)$usuario['Foto']
        ];
    }
}

$modoFormulario = 'modificar';
$textoBoton = 'Guardar cambios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis datos - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/registro.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Mis datos</h2>

            <?php if ($errorCarga !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorCarga) ?></p>
            <?php else: ?>
                <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>
                <?php include(__DIR__ . '/inc/formulario_usuario.inc.php'); ?>
            <?php endif; ?>

            <p style="margin-top: 20px; text-align: center;">
                <a href="menu-usuario.php">Volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
