<?php
// CARGAR CONFIGURACION DESDE FICHERO INI
function obtener_configuracion()
{
    $rutaIni = __DIR__ . '/../config/configuracion.ini';
    if (!file_exists($rutaIni) || !is_readable($rutaIni)) {
        error_log('Error de configuracion: no se puede leer ' . $rutaIni);
        return null;
    }

    $config = parse_ini_file($rutaIni, true);
    if (!is_array($config) || !isset($config['DB']) || !is_array($config['DB'])) {
        error_log('Error de configuracion: formato invalido en ' . $rutaIni);
        return null;
    }

    return $config;
}

// ABRIR CONEXION MYSQLI CON UTF8MB4
function abrir_conexion()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $config = obtener_configuracion();
    if ($config === null) {
        throw new mysqli_sql_exception('No se pudo cargar la configuracion de la base de datos.');
    }

    $db = $config['DB'];
    $servidor = isset($db['Server']) ? (string)$db['Server'] : '';
    $usuario = isset($db['User']) ? (string)$db['User'] : '';
    $clave = isset($db['Password']) ? (string)$db['Password'] : '';
    $baseDatos = isset($db['Database']) ? (string)$db['Database'] : '';
    $charset = isset($db['Charset']) && $db['Charset'] !== '' ? (string)$db['Charset'] : 'utf8mb4';
    $puerto = isset($db['Port']) && is_numeric($db['Port']) ? (int)$db['Port'] : 3306;

    $mysqli = new mysqli($servidor, $usuario, $clave, $baseDatos, $puerto);
    $mysqli->set_charset($charset);

    return $mysqli;
}

// CERRAR SENTENCIA Y CONEXION
function cerrar_recursos($stmt, $mysqli)
{
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($mysqli instanceof mysqli) {
        $mysqli->close();
    }
}
