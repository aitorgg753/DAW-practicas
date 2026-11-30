<?php
// CONTROL DE ACCESO Y SELECCION DE ESTILO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$errorEstilo = flash_leer('error_estilo');
if (!is_string($errorEstilo)) {
    $errorEstilo = '';
}

$errorBd = '';
$listaEstilos = [];
$idEstiloActual = 0;

$resEstilos = obtener_estilos();
$resUsuario = obtener_usuario_sesion_actual();

if (!$resEstilos['ok'] || !$resUsuario['ok']) {
    $errorBd = mensaje_error_bd();
} else {
    $listaEstilos = $resEstilos['datos'];
    if ($resUsuario['datos'] !== null) {
        $idEstiloActual = (int)$resUsuario['datos']['Estilo'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar estilo - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/menu-usuario.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Configurar estilo</h2>
            <p>Selecciona el estilo visual que deseas guardar para tus visitas al sitio web.</p>

            <?php if ($errorEstilo !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorEstilo) ?></p>
            <?php endif; ?>

            <?php if ($errorBd !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorBd) ?></p>
            <?php elseif (empty($listaEstilos)): ?>
                <p>No hay estilos registrados en la base de datos.</p>
            <?php else: ?>
                <form action="respuesta-estilos.php" method="post" novalidate>
                    <ul>
                        <?php foreach ($listaEstilos as $fila): ?>
                            <?php $esActual = ((int)$fila['IdEstilo'] === $idEstiloActual); ?>
                            <li style="padding: 12px; border: 1px solid var(--color-borde); border-radius: var(--radio); background-color: var(--color-fondo); margin-bottom: 10px;">
                                <label style="cursor: pointer; display: block;">
                                    <input type="radio" name="id_estilo" value="<?= (int)$fila['IdEstilo'] ?>"<?= $esActual ? ' checked' : '' ?>>
                                    <strong><?= e($fila['Nombre']) ?></strong>
                                    <?php if ($esActual): ?>
                                        <span> (Estilo actual)</span>
                                    <?php endif; ?>
                                </label>
                                <p style="margin: 6px 0 4px 0;"><?= e($fila['Descripcion']) ?></p>
                                <small>Hoja de estilo: <?= e($fila['Fichero']) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p style="text-align: center; margin-top: 15px;">
                        <button type="submit">Guardar configuración</button>
                    </p>
                </form>
            <?php endif; ?>

            <p style="margin-top: 20px; text-align: center;">
                <a href="menu-usuario.php">Volver a mi perfil</a>
            </p>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
