<?php
// CONFIRMACION DE DARME DE BAJA CON RESUMEN DE ANUNCIOS Y FOTOS
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$errorBaja = flash_leer('error_baja');
if (!is_string($errorBaja)) {
    $errorBaja = '';
}

$anunciosResumen = [];
$totalAnuncios = 0;
$totalFotos = 0;
$errorBd = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok'] || $resUsuario['datos'] === null) {
    $errorBd = 'No se ha podido cargar la información de tu cuenta.';
} else {
    $idUsuario = (int)$resUsuario['datos']['IdUsuario'];
    try {
        $mysqli = abrir_conexion();
        $sql = 'SELECT a.IdAnuncio, a.Titulo, a.FPrincipal, COUNT(f.IdFoto) AS NumFotosTabla
                FROM anuncios a
                LEFT JOIN fotos f ON f.Anuncio = a.IdAnuncio
                WHERE a.Usuario = ?
                GROUP BY a.IdAnuncio, a.Titulo, a.FPrincipal
                ORDER BY a.FRegistro DESC';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idUsuario);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($fila = $res->fetch_assoc()) {
            $fotosAnuncio = (int)$fila['NumFotosTabla'];
            if (!empty($fila['FPrincipal'])) {
                $fotosAnuncio++;
            }
            $fila['TotalFotosAnuncio'] = $fotosAnuncio;
            $anunciosResumen[] = $fila;
            $totalFotos += $fotosAnuncio;
        }

        $totalAnuncios = count($anunciosResumen);
        $stmt->close();
        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        $errorBd = mensaje_error_bd();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darme de baja - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/registro.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>
<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Darme de baja</h2>
            <p style="color: red; font-weight: bold;">Atención: esta acción eliminará tu cuenta, tus anuncios, tus fotos, tus mensajes y tus solicitudes de forma permanente.</p>

            <?php if ($errorBd !== ''): ?>
                <p style="color: red;"><?= e($errorBd) ?></p>
            <?php else: ?>
                <h3>Resumen de tus datos almacenados</h3>
                <p><strong>Total de anuncios:</strong> <?= $totalAnuncios ?></p>
                <p><strong>Total de fotos:</strong> <?= $totalFotos ?></p>

                <?php if (empty($anunciosResumen)): ?>
                    <p>No tienes anuncios publicados actualmente.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($anunciosResumen as $anuncio): ?>
                            <li>
                                <strong><?= e($anuncio['Titulo']) ?></strong> —
                                <?= (int)$anuncio['TotalFotosAnuncio'] ?> foto(s)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($errorBaja !== ''): ?>
                    <p style="color: red; font-weight: bold;"><?= e($errorBaja) ?></p>
                <?php endif; ?>

                <form action="respuesta-darmeBaja.php" method="post" novalidate>
                    <label for="password_actual">Introduce tu contraseña actual para confirmar la baja (*):</label>
                    <input type="password" id="password_actual" name="password_actual">

                    <button type="submit">Confirmar baja definitiva</button>
                </form>
            <?php endif; ?>

            <p style="margin-top: 20px; text-align: center;">
                <a href="menu-usuario.php">Cancelar y volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
