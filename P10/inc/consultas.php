<?php
// CARGAR CONEXION A BASE DE DATOS
require_once(__DIR__ . '/conexion.php');

// MENSAJE GENERICO DE ERROR DE BASE DE DATOS
function mensaje_error_bd()
{
    return 'No se han podido obtener los datos en este momento. Inténtalo de nuevo más tarde.';
}

// VALIDAR IDENTIFICADOR ENTERO POSITIVO
function validar_id_positivo($valor)
{
    if (is_int($valor)) {
        return ($valor > 0 && $valor <= 2147483647) ? $valor : null;
    }
    if (!is_string($valor)) {
        return null;
    }
    $limpio = trim($valor);
    if ($limpio === '' || !ctype_digit($limpio) || strlen($limpio) > 10) {
        return null;
    }
    $numero = (int)$limpio;
    if ($numero <= 0 || $numero > 2147483647) {
        return null;
    }
    return $numero;
}

// VALIDAR FECHA EN FORMATO AAAA-MM-DD
function validar_fecha_iso($valor)
{
    if (!is_string($valor)) {
        return null;
    }
    $limpio = trim($valor);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $limpio, $partes)) {
        return null;
    }
    $anyo = (int)$partes[1];
    $mes = (int)$partes[2];
    $dia = (int)$partes[3];
    if (!checkdate($mes, $dia, $anyo)) {
        return null;
    }
    return $limpio;
}

// VALIDAR PRECIO NUMERICO NO NEGATIVO
function validar_precio($valor)
{
    if (!is_string($valor) && !is_int($valor) && !is_float($valor)) {
        return null;
    }
    $limpio = trim((string)$valor);
    if ($limpio === '' || !is_numeric($limpio)) {
        return null;
    }
    $numero = (float)$limpio;
    if (!is_finite($numero) || $numero < 0 || $numero > 999999999.99) {
        return null;
    }
    return $numero;
}

// FORMATEAR FECHA SQL A FORMATO ESPANOL
function formatear_fecha_es($fechaSql, $conHora = false)
{
    if (!is_string($fechaSql) || trim($fechaSql) === '') {
        return '';
    }
    $marca = strtotime($fechaSql);
    if ($marca === false) {
        return $fechaSql;
    }
    return $conHora ? date('d/m/Y H:i', $marca) : date('d/m/Y', $marca);
}

// FORMATEAR PRECIO DE ANUNCIO
function formatear_precio_anuncio($precio, $tipoAnuncio = '')
{
    $texto = number_format((float)$precio, 2, ',', '.') . ' €';
    if (mb_strtolower(trim((string)$tipoAnuncio), 'UTF-8') === 'alquiler') {
        $texto .= ' / mes';
    }
    return $texto;
}

// BUSCAR NOMBRE POR ID EN LISTA MAESTRA
function buscar_nombre_por_id($lista, $campoId, $campoNombre, $idBuscado)
{
    foreach ($lista as $fila) {
        if (isset($fila[$campoId]) && (int)$fila[$campoId] === (int)$idBuscado) {
            return isset($fila[$campoNombre]) ? (string)$fila[$campoNombre] : '';
        }
    }
    return null;
}

// OBTENER LIMITE DE PORTADA DESDE CONFIGURACION
function obtener_limite_portada()
{
    $config = obtener_configuracion();
    if (is_array($config) && isset($config['APP']['AnunciosPortada'])) {
        $limite = validar_id_positivo((string)$config['APP']['AnunciosPortada']);
        if ($limite !== null) {
            return $limite;
        }
    }
    return 5;
}

// OBTENER ULTIMOS ANUNCIOS PUBLICADOS
function obtener_ultimos_anuncios($limite = 5)
{
    $mysqli = null;
    $stmt = null;
    $limiteValido = validar_id_positivo($limite);
    if ($limiteValido === null) {
        $limiteValido = 5;
    }

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad, a.FRegistro,
                       p.NomPais, ta.NomTAnuncio
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                ORDER BY a.FRegistro DESC
                LIMIT ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $limiteValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anuncios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $anuncios[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $anuncios, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_ultimos_anuncios: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER LISTADO DE PAISES
function obtener_paises()
{
    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdPais, NomPais FROM paises ORDER BY NomPais ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $paises = [];
        while ($fila = $resultado->fetch_assoc()) {
            $paises[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $paises, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_paises: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER TIPOS DE ANUNCIOS
function obtener_tipos_anuncios()
{
    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdTAnuncio, NomTAnuncio FROM tiposanuncios ORDER BY IdTAnuncio ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $tipos[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $tipos, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_tipos_anuncios: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER TIPOS DE VIVIENDAS
function obtener_tipos_viviendas()
{
    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdTVivienda, NomTVivienda FROM tiposviviendas ORDER BY IdTVivienda ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $tipos[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $tipos, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_tipos_viviendas: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER TIPOS DE MENSAJES
function obtener_tipos_mensajes()
{
    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdTMensaje, NomTMensaje FROM tiposmensajes ORDER BY IdTMensaje ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $tipos[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $tipos, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_tipos_mensajes: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER ESTILOS ALTERNATIVOS
function obtener_estilos()
{
    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdEstilo, Nombre, Descripcion, Fichero FROM estilos ORDER BY IdEstilo ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $estilos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $estilos[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $estilos, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_estilos: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER ANUNCIO POR IDENTIFICADOR
function obtener_anuncio($idAnuncio)
{
    $idValido = validar_id_positivo($idAnuncio);
    if ($idValido === null) {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.TAnuncio, a.TVivienda, a.FPrincipal, a.Alternativo, a.Titulo,
                       a.Precio, a.Texto, a.Ciudad, a.Pais, a.Superficie, a.NHabitaciones,
                       a.NBanyos, a.Planta, a.Anyo, a.FRegistro, a.Usuario,
                       p.NomPais, ta.NomTAnuncio, tv.NomTVivienda, u.NomUsuario
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                INNER JOIN tiposviviendas tv ON a.TVivienda = tv.IdTVivienda
                INNER JOIN usuarios u ON a.Usuario = u.IdUsuario
                WHERE a.IdAnuncio = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anuncio = $resultado->fetch_assoc();
        $resultado->close();

        return ['ok' => true, 'datos' => $anuncio ? $anuncio : null, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_anuncio: ' . $e->getMessage());
        return ['ok' => false, 'datos' => null, 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER ANUNCIO COMPROBANDO PROPIETARIO
function obtener_anuncio_propietario($idAnuncio, $idUsuario)
{
    $idAnuncioValido = validar_id_positivo($idAnuncio);
    $idUsuarioValido = validar_id_positivo($idUsuario);
    if ($idAnuncioValido === null || $idUsuarioValido === null) {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.TAnuncio, a.TVivienda, a.FPrincipal, a.Alternativo, a.Titulo,
                       a.Precio, a.Texto, a.Ciudad, a.Pais, a.Superficie, a.NHabitaciones,
                       a.NBanyos, a.Planta, a.Anyo, a.FRegistro, a.Usuario,
                       p.NomPais, ta.NomTAnuncio, tv.NomTVivienda, u.NomUsuario
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                INNER JOIN tiposviviendas tv ON a.TVivienda = tv.IdTVivienda
                INNER JOIN usuarios u ON a.Usuario = u.IdUsuario
                WHERE a.IdAnuncio = ? AND a.Usuario = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ii', $idAnuncioValido, $idUsuarioValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anuncio = $resultado->fetch_assoc();
        $resultado->close();

        return ['ok' => true, 'datos' => $anuncio ? $anuncio : null, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_anuncio_propietario: ' . $e->getMessage());
        return ['ok' => false, 'datos' => null, 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER FOTOS DE UN ANUNCIO
function obtener_fotos($idAnuncio)
{
    $idValido = validar_id_positivo($idAnuncio);
    if ($idValido === null) {
        return ['ok' => true, 'datos' => [], 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT IdFoto, Titulo, Foto, Alternativo, Anuncio
                FROM fotos
                WHERE Anuncio = ?
                ORDER BY IdFoto ASC';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fotos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $fotos[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $fotos, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_fotos: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER VARIOS ANUNCIOS POR LISTA DE IDS
function obtener_anuncios_por_ids($ids)
{
    if (!is_array($ids) || empty($ids)) {
        return ['ok' => true, 'datos' => [], 'error' => ''];
    }

    $idsValidos = [];
    foreach ($ids as $id) {
        $num = validar_id_positivo($id);
        if ($num !== null && !in_array($num, $idsValidos, true)) {
            $idsValidos[] = $num;
        }
    }
    if (empty($idsValidos)) {
        return ['ok' => true, 'datos' => [], 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $marcadores = implode(', ', array_fill(0, count($idsValidos), '?'));
        $tipos = str_repeat('i', count($idsValidos));
        $sql = 'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad,
                       p.NomPais, ta.NomTAnuncio
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                WHERE a.IdAnuncio IN (' . $marcadores . ')';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param($tipos, ...$idsValidos);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anunciosPorId = [];
        while ($fila = $resultado->fetch_assoc()) {
            $anunciosPorId[(int)$fila['IdAnuncio']] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $anunciosPorId, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_anuncios_por_ids: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER ANUNCIOS DE UN USUARIO
function obtener_anuncios_usuario($idUsuario)
{
    $idValido = validar_id_positivo($idUsuario);
    if ($idValido === null) {
        return ['ok' => true, 'datos' => [], 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad, a.FRegistro,
                       p.NomPais, ta.NomTAnuncio
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                WHERE a.Usuario = ?
                ORDER BY a.FRegistro DESC';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anuncios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $anuncios[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $anuncios, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_anuncios_usuario: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER USUARIO POR IDENTIFICADOR SIN CLAVE
function obtener_usuario_por_id($idUsuario)
{
    $idValido = validar_id_positivo($idUsuario);
    if ($idValido === null) {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT u.IdUsuario, u.NomUsuario, u.Email, u.Sexo, u.FNacimiento,
                       u.Ciudad, u.Pais, u.Foto, u.FRegistro, u.Estilo,
                       p.NomPais, e.Nombre AS NombreEstilo, e.Fichero AS EstiloFichero
                FROM usuarios u
                LEFT JOIN paises p ON u.Pais = p.IdPais
                LEFT JOIN estilos e ON u.Estilo = e.IdEstilo
                WHERE u.IdUsuario = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $resultado->close();

        return ['ok' => true, 'datos' => $usuario ? $usuario : null, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_usuario_por_id: ' . $e->getMessage());
        return ['ok' => false, 'datos' => null, 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER USUARIO POR NOMBRE SIN CLAVE
function obtener_usuario_por_nombre($nomUsuario)
{
    if (!is_string($nomUsuario) || trim($nomUsuario) === '') {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }
    $nombre = trim($nomUsuario);
    if (mb_strlen($nombre, 'UTF-8') > 15) {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT u.IdUsuario, u.NomUsuario, u.Email, u.Sexo, u.FNacimiento,
                       u.Ciudad, u.Pais, u.Foto, u.FRegistro, u.Estilo,
                       p.NomPais, e.Nombre AS NombreEstilo, e.Fichero AS EstiloFichero
                FROM usuarios u
                LEFT JOIN paises p ON u.Pais = p.IdPais
                LEFT JOIN estilos e ON u.Estilo = e.IdEstilo
                WHERE u.NomUsuario = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $resultado->close();

        return ['ok' => true, 'datos' => $usuario ? $usuario : null, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_usuario_por_nombre: ' . $e->getMessage());
        return ['ok' => false, 'datos' => null, 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER DATOS DE ACCESO DE USUARIO PARA LOGIN
function obtener_usuario_login($nomUsuario)
{
    if (!is_string($nomUsuario) || trim($nomUsuario) === '') {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }
    $nombre = trim($nomUsuario);
    if (mb_strlen($nombre, 'UTF-8') > 15) {
        return ['ok' => true, 'datos' => null, 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT u.IdUsuario, u.NomUsuario, u.Clave, u.Estilo, e.Fichero AS EstiloFichero
                FROM usuarios u
                LEFT JOIN estilos e ON u.Estilo = e.IdEstilo
                WHERE u.NomUsuario = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $resultado->close();

        return ['ok' => true, 'datos' => $usuario ? $usuario : null, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_usuario_login: ' . $e->getMessage());
        return ['ok' => false, 'datos' => null, 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// OBTENER USUARIO ACTUAL DESDE LA SESION
function obtener_usuario_sesion_actual()
{
    if (isset($_SESSION['usuario_logueado']) && is_string($_SESSION['usuario_logueado']) && trim($_SESSION['usuario_logueado']) !== '') {
        return obtener_usuario_por_nombre($_SESSION['usuario_logueado']);
    }
    if (isset($_SESSION['idUsuario'])) {
        return obtener_usuario_por_id($_SESSION['idUsuario']);
    }
    return ['ok' => true, 'datos' => null, 'error' => ''];
}

// OBTENER MENSAJES ENVIADOS Y RECIBIDOS DEL USUARIO
function obtener_mensajes_usuario($idUsuario)
{
    $idValido = validar_id_positivo($idUsuario);
    if ($idValido === null) {
        return ['ok' => true, 'datos' => ['enviados' => [], 'recibidos' => []], 'error' => ''];
    }

    $mysqli = null;
    $stmtEnv = null;
    $stmtRec = null;

    try {
        $mysqli = abrir_conexion();

        $sqlEnv = 'SELECT m.IdMensaje, m.Texto, m.FRegistro, m.Anuncio, tm.NomTMensaje,
                          u.IdUsuario AS IdOtroUsuario, u.NomUsuario AS OtroUsuario,
                          a.Titulo AS TituloAnuncio
                   FROM mensajes m
                   INNER JOIN tiposmensajes tm ON m.TMensaje = tm.IdTMensaje
                   INNER JOIN usuarios u ON m.UsuDestino = u.IdUsuario
                   INNER JOIN anuncios a ON m.Anuncio = a.IdAnuncio
                   WHERE m.UsuOrigen = ?
                   ORDER BY m.FRegistro DESC';
        $stmtEnv = $mysqli->prepare($sqlEnv);
        $stmtEnv->bind_param('i', $idValido);
        $stmtEnv->execute();
        $resEnv = $stmtEnv->get_result();
        $enviados = [];
        while ($fila = $resEnv->fetch_assoc()) {
            $enviados[] = $fila;
        }
        $resEnv->close();
        $stmtEnv->close();
        $stmtEnv = null;

        $sqlRec = 'SELECT m.IdMensaje, m.Texto, m.FRegistro, m.Anuncio, tm.NomTMensaje,
                          u.IdUsuario AS IdOtroUsuario, u.NomUsuario AS OtroUsuario,
                          a.Titulo AS TituloAnuncio
                   FROM mensajes m
                   INNER JOIN tiposmensajes tm ON m.TMensaje = tm.IdTMensaje
                   INNER JOIN usuarios u ON m.UsuOrigen = u.IdUsuario
                   INNER JOIN anuncios a ON m.Anuncio = a.IdAnuncio
                   WHERE m.UsuDestino = ?
                   ORDER BY m.FRegistro DESC';
        $stmtRec = $mysqli->prepare($sqlRec);
        $stmtRec->bind_param('i', $idValido);
        $stmtRec->execute();
        $resRec = $stmtRec->get_result();
        $recibidos = [];
        while ($fila = $resRec->fetch_assoc()) {
            $recibidos[] = $fila;
        }
        $resRec->close();

        return [
            'ok' => true,
            'datos' => ['enviados' => $enviados, 'recibidos' => $recibidos],
            'error' => ''
        ];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_mensajes_usuario: ' . $e->getMessage());
        return ['ok' => false, 'datos' => ['enviados' => [], 'recibidos' => []], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmtEnv, null);
        cerrar_recursos($stmtRec, $mysqli);
    }
}

// OBTENER MENSAJES RECIBIDOS DE UN ANUNCIO DEL USUARIO
function obtener_mensajes_anuncio($idAnuncio, $idUsuario)
{
    $idAnuncioValido = validar_id_positivo($idAnuncio);
    $idUsuarioValido = validar_id_positivo($idUsuario);
    if ($idAnuncioValido === null || $idUsuarioValido === null) {
        return ['ok' => true, 'datos' => [], 'error' => ''];
    }

    $mysqli = null;
    $stmt = null;

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT m.IdMensaje, m.Texto, m.FRegistro, tm.NomTMensaje,
                       u.IdUsuario AS IdUsuOrigen, u.NomUsuario AS UsuOrigenNombre
                FROM mensajes m
                INNER JOIN tiposmensajes tm ON m.TMensaje = tm.IdTMensaje
                INNER JOIN usuarios u ON m.UsuOrigen = u.IdUsuario
                INNER JOIN anuncios a ON m.Anuncio = a.IdAnuncio
                WHERE m.Anuncio = ? AND a.Usuario = ?
                ORDER BY m.FRegistro DESC';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ii', $idAnuncioValido, $idUsuarioValido);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $mensajes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $mensajes[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $mensajes, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en obtener_mensajes_anuncio: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// BUSCAR ANUNCIOS POR FORMULARIO
function buscar_anuncios($filtros)
{
    $mysqli = null;
    $stmt = null;

    $condiciones = [];
    $tipos = '';
    $parametros = [];

    if (isset($filtros['t_anuncio']) && $filtros['t_anuncio'] !== null) {
        $condiciones[] = 'a.TAnuncio = ?';
        $tipos .= 'i';
        $parametros[] = (int)$filtros['t_anuncio'];
    }
    if (isset($filtros['t_vivienda']) && $filtros['t_vivienda'] !== null) {
        $condiciones[] = 'a.TVivienda = ?';
        $tipos .= 'i';
        $parametros[] = (int)$filtros['t_vivienda'];
    }
    if (isset($filtros['ciudad']) && $filtros['ciudad'] !== '') {
        if (!empty($filtros['ciudad_exacta'])) {
            $condiciones[] = 'a.Ciudad = ?';
        } else {
            $condiciones[] = "a.Ciudad LIKE CONCAT('%', ?, '%')";
        }
        $tipos .= 's';
        $parametros[] = (string)$filtros['ciudad'];
    }
    if (isset($filtros['pais']) && $filtros['pais'] !== null) {
        $condiciones[] = 'a.Pais = ?';
        $tipos .= 'i';
        $parametros[] = (int)$filtros['pais'];
    }
    if (isset($filtros['precio_min']) && $filtros['precio_min'] !== null) {
        $condiciones[] = 'a.Precio >= ?';
        $tipos .= 'd';
        $parametros[] = (float)$filtros['precio_min'];
    }
    if (isset($filtros['precio_max']) && $filtros['precio_max'] !== null) {
        $condiciones[] = 'a.Precio <= ?';
        $tipos .= 'd';
        $parametros[] = (float)$filtros['precio_max'];
    }
    if (isset($filtros['fecha_desde']) && $filtros['fecha_desde'] !== null) {
        $condiciones[] = 'DATE(a.FRegistro) >= ?';
        $tipos .= 's';
        $parametros[] = (string)$filtros['fecha_desde'];
    }
    if (isset($filtros['fecha_hasta']) && $filtros['fecha_hasta'] !== null) {
        $condiciones[] = 'DATE(a.FRegistro) <= ?';
        $tipos .= 's';
        $parametros[] = (string)$filtros['fecha_hasta'];
    }

    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, a.Alternativo, a.Precio, a.Ciudad, a.FRegistro,
                       p.NomPais, ta.NomTAnuncio, tv.NomTVivienda
                FROM anuncios a
                INNER JOIN paises p ON a.Pais = p.IdPais
                INNER JOIN tiposanuncios ta ON a.TAnuncio = ta.IdTAnuncio
                INNER JOIN tiposviviendas tv ON a.TVivienda = tv.IdTVivienda';
        if (!empty($condiciones)) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }
        $sql .= ' ORDER BY a.FRegistro DESC';

        $stmt = $mysqli->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$parametros);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        $anuncios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $anuncios[] = $fila;
        }
        $resultado->close();

        return ['ok' => true, 'datos' => $anuncios, 'error' => ''];
    } catch (mysqli_sql_exception $e) {
        error_log('Error en buscar_anuncios: ' . $e->getMessage());
        return ['ok' => false, 'datos' => [], 'error' => mensaje_error_bd()];
    } finally {
        cerrar_recursos($stmt, $mysqli);
    }
}

// BUSCAR ANUNCIOS POR BUSQUEDA RAPIDA
function buscar_anuncios_rapida($texto)
{
    if (!is_string($texto)) {
        return [
            'ok' => true,
            'datos' => [],
            'error' => '',
            'aviso' => 'El texto de búsqueda tiene un formato no válido.',
            'criterios' => []
        ];
    }

    $limpio = trim($texto);
    if ($limpio === '') {
        return [
            'ok' => true,
            'datos' => [],
            'error' => '',
            'aviso' => 'Debes escribir algún término para realizar la búsqueda rápida.',
            'criterios' => []
        ];
    }

    if (mb_strlen($limpio, 'UTF-8') > 200) {
        return [
            'ok' => true,
            'datos' => [],
            'error' => '',
            'aviso' => 'El texto de búsqueda es demasiado largo (máximo 200 caracteres).',
            'criterios' => []
        ];
    }

    $palabrasBrutas = preg_split('/\s+/u', $limpio);
    $ignoradas = ['un', 'una', 'en', 'de'];
    $palabras = [];
    foreach ($palabrasBrutas as $palabra) {
        $minus = mb_strtolower($palabra, 'UTF-8');
        if ($minus !== '' && !in_array($minus, $ignoradas, true)) {
            $palabras[] = $palabra;
        }
    }

    if (empty($palabras)) {
        return [
            'ok' => true,
            'datos' => [],
            'error' => '',
            'aviso' => 'La búsqueda solo contiene palabras ignoradas (un, una, en, de). Añade un tipo de vivienda, tipo de anuncio o ciudad.',
            'criterios' => []
        ];
    }

    $resViviendas = obtener_tipos_viviendas();
    $resAnuncios = obtener_tipos_anuncios();
    if (!$resViviendas['ok'] || !$resAnuncios['ok']) {
        return [
            'ok' => false,
            'datos' => [],
            'error' => mensaje_error_bd(),
            'aviso' => '',
            'criterios' => []
        ];
    }

    $mapaViviendas = [];
    foreach ($resViviendas['datos'] as $tv) {
        $clave = mb_strtolower($tv['NomTVivienda'], 'UTF-8');
        $mapaViviendas[$clave] = [
            'id' => (int)$tv['IdTVivienda'],
            'nombre' => $tv['NomTVivienda']
        ];
    }

    $mapaAnuncios = [];
    foreach ($resAnuncios['datos'] as $ta) {
        $clave = mb_strtolower($ta['NomTAnuncio'], 'UTF-8');
        $mapaAnuncios[$clave] = [
            'id' => (int)$ta['IdTAnuncio'],
            'nombre' => $ta['NomTAnuncio']
        ];
    }

    $filtros = [];
    $criterios = [];
    $indice = 0;
    $totalPalabras = count($palabras);

    if ($totalPalabras >= 2) {
        $dosPalabras = mb_strtolower($palabras[0] . ' ' . $palabras[1], 'UTF-8');
        if (isset($mapaViviendas[$dosPalabras])) {
            $filtros['t_vivienda'] = $mapaViviendas[$dosPalabras]['id'];
            $criterios[] = 'Tipo de vivienda: ' . $mapaViviendas[$dosPalabras]['nombre'];
            $indice = 2;
        }
    }

    if ($indice === 0) {
        $primera = mb_strtolower($palabras[0], 'UTF-8');
        if (isset($mapaViviendas[$primera])) {
            $filtros['t_vivienda'] = $mapaViviendas[$primera]['id'];
            $criterios[] = 'Tipo de vivienda: ' . $mapaViviendas[$primera]['nombre'];
            $indice = 1;
        }
    }

    if ($indice > 0) {
        if ($indice < $totalPalabras) {
            $siguiente = mb_strtolower($palabras[$indice], 'UTF-8');
            if (isset($mapaAnuncios[$siguiente])) {
                $filtros['t_anuncio'] = $mapaAnuncios[$siguiente]['id'];
                $criterios[] = 'Tipo de anuncio: ' . $mapaAnuncios[$siguiente]['nombre'];
                $indice++;
            }
        }

        if ($indice < $totalPalabras) {
            $ciudad = implode(' ', array_slice($palabras, $indice));
            $filtros['ciudad'] = $ciudad;
            if (!isset($filtros['t_anuncio'])) {
                $filtros['ciudad_exacta'] = true;
            }
            $criterios[] = 'Ciudad: ' . $ciudad;
        }

        $resBusqueda = buscar_anuncios($filtros);
        return [
            'ok' => $resBusqueda['ok'],
            'datos' => $resBusqueda['datos'],
            'error' => $resBusqueda['error'],
            'aviso' => '',
            'criterios' => $criterios
        ];
    }

    $ciudadCompleta = implode(' ', $palabras);
    $resCiudad = buscar_anuncios([
        'ciudad' => $ciudadCompleta,
        'ciudad_exacta' => true
    ]);

    if (!$resCiudad['ok']) {
        return [
            'ok' => false,
            'datos' => [],
            'error' => $resCiudad['error'],
            'aviso' => '',
            'criterios' => []
        ];
    }

    if (empty($resCiudad['datos'])) {
        return [
            'ok' => true,
            'datos' => [],
            'error' => '',
            'aviso' => 'No se han reconocido términos válidos de búsqueda. Prueba con el orden: tipo de vivienda, tipo de anuncio y ciudad (por ejemplo: "local alquiler alicante").',
            'criterios' => []
        ];
    }

    return [
        'ok' => true,
        'datos' => $resCiudad['datos'],
        'error' => '',
        'aviso' => '',
        'criterios' => ['Ciudad: ' . $ciudadCompleta]
    ];
}
