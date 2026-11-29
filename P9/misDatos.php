<?php
// CONTROL DE ACCESO Y CARGA DE DATOS DEL USUARIO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();

$errores = flash_leer('misdatos_errores');
$datos = flash_leer('misdatos_datos');
$mensajeExito = flash_leer('misdatos_ok');

if (!is_array($errores)) {
    $errores = [];
}

if (!is_array($datos) || empty($datos)) {
    $link = mysqli_connect('localhost', 'root', '', 'daw');
    $peticion = mysqli_query($link, "SELECT * FROM usuarios WHERE IdUsuario = '" . $_SESSION['idUsuario'] . "'");
    $usuario = mysqli_fetch_assoc($peticion);

    $mapaSexo = [
        0 => 'masculino',
        1 => 'femenino',
        2 => 'otro'
    ];

    $fechaFormateada = '';
    if (!empty($usuario['FNacimiento'])) {
        $fechaFormateada = date('d/m/Y', strtotime($usuario['FNacimiento']));
    }

    $datos = [
        'nombre' => $usuario['NomUsuario'],
        'email' => $usuario['Email'],
        'sexo' => isset($mapaSexo[$usuario['Sexo']]) ? $mapaSexo[$usuario['Sexo']] : '',
        'fecha_nacimiento' => $fechaFormateada,
        'ciudad' => $usuario['Ciudad'],
        'pais' => $usuario['Pais'],
        'foto' => $usuario['Foto']
    ];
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
            <p class="info-obligatorio">Los campos marcados con (*) son obligatorios.</p>

            <?php include("inc/formulario_usuario.inc.php"); ?>

            <p style="margin-top: 20px; text-align: center;">
                <a href="menu-usuario.php">Volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
