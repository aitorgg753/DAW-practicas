<?php
// CONTROL DE ACCESO Y REGISTRO
require_once(__DIR__ . '/inc/inicio_sesion.php');
require_once(__DIR__ . '/inc/consultas.php');

$redirigir = isset($_POST['redirigir']) && is_string($_POST['redirigir']) ? $_POST['redirigir'] : '';
if ($redirigir === 'registro' || $redirigir === 'modificar') {
    comprobarReg($redirigir);
} else {
    comprobarSes();
}

// COMPROBAR LOGIN DE USUARIO
function comprobarSes()
{
    $nomUsu = isset($_POST['nomUsu']) && is_string($_POST['nomUsu']) ? trim($_POST['nomUsu']) : '';
    $pwd = isset($_POST['pwd']) && is_string($_POST['pwd']) ? trim($_POST['pwd']) : '';

    if ($nomUsu === '' || $pwd === '') {
        flash_guardar('error_login', 'Debes rellenar todos los campos.');
        flash_guardar('nomUsu_previo', $nomUsu);
        redirigir('index.php');
        exit;
    }

    $resUsuario = obtener_usuario_login($nomUsu);
    if (!$resUsuario['ok']) {
        flash_guardar('error_login', $resUsuario['error']);
        flash_guardar('nomUsu_previo', $nomUsu);
        redirigir('index.php');
        exit;
    }

    $respuesta = $resUsuario['datos'];
    if (empty($respuesta) || !password_verify($pwd, $respuesta['Clave'])) {
        flash_guardar('error_login', 'El usuario o la contraseña son incorrectos.');
        flash_guardar('nomUsu_previo', $nomUsu);
        redirigir('index.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['usuario_logueado'] = $respuesta['NomUsuario'];
    $_SESSION['estilo_css'] = $respuesta['EstiloFichero'];
    $_SESSION['nombre'] = $respuesta['NomUsuario'];
    $_SESSION['idUsuario'] = (int)$respuesta['IdUsuario'];

    if (isset($_POST['recordarme']) && is_string($_POST['recordarme']) && ($_POST['recordarme'] === '1' || $_POST['recordarme'] === 'on')) {
        recordar_guardar_usuario($respuesta['NomUsuario']);
    }

    redirigir('menu-usuario.php');
}

// COMPROBAR FORMULARIO DE REGISTRO Y MODIFICACION
function comprobarReg($modo = 'registro')
{
    $nombre = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $pwd = isset($_POST['password']) && is_string($_POST['password']) ? trim($_POST['password']) : '';
    $rePwd = isset($_POST['repetir_password']) && is_string($_POST['repetir_password']) ? trim($_POST['repetir_password']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $sexo = isset($_POST['sexo']) && is_string($_POST['sexo']) ? trim($_POST['sexo']) : '';
    $fNac = isset($_POST['fecha_nacimiento']) && is_string($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
    $ciudad = isset($_POST['ciudad']) && is_string($_POST['ciudad']) ? trim($_POST['ciudad']) : '';
    $pais = isset($_POST['pais']) && is_string($_POST['pais']) ? trim($_POST['pais']) : '';

    $datos = [
        'nombre' => $nombre,
        'email' => $email,
        'sexo' => $sexo,
        'fecha_nacimiento' => $fNac,
        'ciudad' => $ciudad,
        'pais' => $pais
    ];

    $errores = [];

    if ($nombre === '') {
        $errores[] = 'El nombre de usuario no puede estar vacío.';
    }

    if ($modo !== 'modificar') {
        if ($pwd === '' || $rePwd === '') {
            $errores[] = 'Debes rellenar la contraseña y repetirla.';
        } elseif ($pwd !== $rePwd) {
            $errores[] = 'Las contraseñas no coinciden.';
        }
    }

    if ($email === '') {
        $errores[] = 'El email no puede estar vacío.';
    }

    if ($sexo === '') {
        $errores[] = 'Debes seleccionar un sexo.';
    }

    if ($fNac === '') {
        $errores[] = 'Debes indicar una fecha de nacimiento.';
    }

    if (!empty($errores)) {
        if ($modo === 'modificar') {
            flash_guardar('misdatos_errores', $errores);
            flash_guardar('misdatos_datos', $datos);
            redirigir('misDatos.php');
        } else {
            flash_guardar('registro_errores', $errores);
            flash_guardar('registro_datos', $datos);
            redirigir('registro.php');
        }
        exit;
    }

    if ($modo === 'modificar') {
        flash_guardar('misdatos_datos', $datos);
        flash_guardar('misdatos_ok', 'Datos validados correctamente (la modificación en BD se hará en la próxima práctica).');
        redirigir('misDatos.php');
    } else {
        flash_guardar('registro_datos', $datos);
        redirigir('respuesta-registro.php');
    }
}
