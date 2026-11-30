<?php
// VALIDACION Y FILTRADO COMPARTIDO DE USUARIOS (REGISTRO Y MIS DATOS)

function validar_email_usuario($email)
{
    if ($email === '' || strlen($email) > 254) {
        return false;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    if (substr_count($email, '@') !== 1) {
        return false;
    }

    list($parteLocal, $dominio) = explode('@', $email);

    if (strlen($parteLocal) < 1 || strlen($parteLocal) > 64) {
        return false;
    }
    if (strlen($dominio) < 1 || strlen($dominio) > 255) {
        return false;
    }
    if ($parteLocal[0] === '.' || $parteLocal[strlen($parteLocal) - 1] === '.' || strpos($parteLocal, '..') !== false) {
        return false;
    }
    if (!preg_match('/^[a-zA-Z0-9!#$%&\'*+\-\/=?^_`{|}~.]+$/', $parteLocal)) {
        return false;
    }

    $subdominios = explode('.', $dominio);
    foreach ($subdominios as $sub) {
        if (strlen($sub) < 1 || strlen($sub) > 63) {
            return false;
        }
        if (!preg_match('/^[a-zA-Z0-9]([a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?$/', $sub)) {
            return false;
        }
    }

    return true;
}

function validar_fecha_nacimiento($fecha)
{
    $fecha = trim($fecha);
    if ($fecha === '') {
        return ['ok' => false, 'sql' => null, 'error' => 'La fecha de nacimiento es obligatoria.'];
    }

    if (preg_match('/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})$/', $fecha, $m)) {
        $dia = (int)$m[1];
        $mes = (int)$m[2];
        $anyo = (int)$m[3];
    } elseif (preg_match('/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})$/', $fecha, $m)) {
        $anyo = (int)$m[1];
        $mes = (int)$m[2];
        $dia = (int)$m[3];
    } else {
        return ['ok' => false, 'sql' => null, 'error' => 'La fecha de nacimiento debe tener formato DD/MM/AAAA.'];
    }

    if (!checkdate($mes, $dia, $anyo)) {
        return ['ok' => false, 'sql' => null, 'error' => 'La fecha de nacimiento no es una fecha válida.'];
    }

    $hoyAnyo = (int)date('Y');
    $hoyMes = (int)date('n');
    $hoyDia = (int)date('j');

    $edad = $hoyAnyo - $anyo;
    if ($hoyMes < $mes || ($hoyMes === $mes && $hoyDia < $dia)) {
        $edad--;
    }

    if ($edad < 18) {
        return ['ok' => false, 'sql' => null, 'error' => 'Debes tener al menos 18 años cumplidos.'];
    }

    return [
        'ok' => true,
        'sql' => sprintf('%04d-%02d-%02d', $anyo, $mes, $dia),
        'error' => ''
    ];
}

function validar_datos_usuario($post, $esModificar = false)
{
    $nombre = isset($post['nombre']) ? trim((string)$post['nombre']) : '';
    $password = isset($post['password']) ? (string)$post['password'] : '';
    $repetir = isset($post['repetir_password']) ? (string)$post['repetir_password'] : '';
    $email = isset($post['email']) ? trim((string)$post['email']) : '';
    $sexo = isset($post['sexo']) ? trim((string)$post['sexo']) : '';
    $fechaNac = isset($post['fecha_nacimiento']) ? trim((string)$post['fecha_nacimiento']) : '';
    $ciudad = isset($post['ciudad']) ? trim((string)$post['ciudad']) : '';
    $pais = isset($post['pais']) ? trim((string)$post['pais']) : '';

    $errores = [];

    // Nombre de usuario (expresion regular)
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9]{2,14}$/', $nombre)) {
        $errores[] = 'El nombre de usuario debe tener entre 3 y 15 caracteres (solo letras inglesas y números) y no empezar por número.';
    }

    // Contrasena (expresion regular + coincidencia)
    $validarClave = (!$esModificar) || ($password !== '' || $repetir !== '');
    if ($validarClave) {
        if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)[a-zA-Z0-9_-]{6,15}$/', $password)) {
            $errores[] = 'La contraseña debe tener entre 6 y 15 caracteres, al menos una mayúscula, una minúscula y un número (letras inglesas, números, - y _).';
        }
        if ($password !== $repetir) {
            $errores[] = 'Las contraseñas no coinciden.';
        }
    }

    // Email (filter_var + patron del enunciado)
    if (!validar_email_usuario($email)) {
        $errores[] = 'La dirección de correo electrónico no es válida.';
    }

    // Sexo
    $mapaSexo = [
        'masculino' => 0,
        'femenino' => 1,
        'otro' => 2
    ];
    if (!isset($mapaSexo[$sexo])) {
        $errores[] = 'Debes seleccionar un valor válido para el sexo.';
    }

    // Fecha de nacimiento (validacion propia + checkdate + >= 18 anos)
    $resFecha = validar_fecha_nacimiento($fechaNac);
    if (!$resFecha['ok']) {
        $errores[] = $resFecha['error'];
    }

    // Ciudad (opcional)
    if (mb_strlen($ciudad, 'UTF-8') > 150) {
        $errores[] = 'La ciudad no puede superar los 150 caracteres.';
    }

    // Pais (opcional; si se indica debe ser un entero valido)
    $idPais = 1;
    if ($pais !== '') {
        $paisValido = filter_var($pais, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($paisValido === false) {
            $errores[] = 'El país seleccionado no es válido.';
        } else {
            $idPais = (int)$paisValido;
        }
    }

    return [
        'errores' => $errores,
        'datos' => [
            'nombre' => $nombre,
            'password' => $password,
            'email' => $email,
            'sexo' => $sexo,
            'sexo_codigo' => isset($mapaSexo[$sexo]) ? $mapaSexo[$sexo] : 0,
            'fecha_nacimiento' => $fechaNac,
            'fecha_sql' => $resFecha['sql'],
            'ciudad' => $ciudad,
            'pais' => $pais,
            'id_pais' => $idPais
        ]
    ];
}
