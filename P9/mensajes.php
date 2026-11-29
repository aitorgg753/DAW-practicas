<?php
// CONTROL DE ACCESO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
$link = mysqli_connect('localhost', 'root', '', 'daw');
$peticion_mEnviados = mysqli_query($link, "SELECT m.*, tm.NomTMensaje AS TMensaje, u.NomUsuario
FROM mensajes m
LEFT JOIN tiposmensajes tm ON IdTMensaje = TMensaje
LEFT JOIN usuarios u ON u.IdUsuario = m.UsuDestino
WHERE UsuOrigen = '" . $_SESSION['idUsuario'] . "'");

$peticion_mRecibidos = mysqli_query($link, "SELECT m.*, tm.NomTMensaje AS TMensaje, u.NomUsuario
FROM mensajes m
LEFT JOIN tiposmensajes tm ON IdTMensaje = TMensaje
LEFT JOIN usuarios u ON u.IdUsuario = m.UsuDestino
WHERE UsuDestino = '" . $_SESSION['idUsuario'] . "'");
?>
<!DOCTYPE html>
<html lang = "es">
    <head>
        <title>Mis mensajes</title>
        <meta charset="utf-8">
        <link href="css/global.css" rel="stylesheet">
        <link href="css/mensajes.css" rel="stylesheet">
        <?php include_once("inc/css.inc.php"); ?>
    </head>
    <body>
       <?php include_once("inc/headerSesIni.inc.php"); ?>

        <main>
            <h2>Mis mensajes</h2>
            <section>
                <h3>Mensajes enviados</h3>
                <?php
                    if (mysqli_num_rows($peticion_mEnviados) == 1) {
                        echo '<p style = "text-align: center">' . mysqli_num_rows($peticion_mEnviados) . " mensaje: </p>";
                    }
                    else {
                        echo '<p style = "text-align: center">' . mysqli_num_rows($peticion_mEnviados) . " mensajes: </p>";
                    }
                    $cont = 0;
                    while ($fila = mysqli_fetch_assoc($peticion_mEnviados)):
                        $cont++;
                ?>
                <article class="tarjeta">
                    <h4>Mensaje <?= $cont ?></h4>
                    <p><b>Tipo: </b><?= $fila['TMensaje'] ?></p>
                    <p><b>Texto: </b><?= $fila['Texto'] ?></p>
                    <p><b>Receptor: </b><?= $fila['NomUsuario'] ?></p>
                </article>
                <?php endwhile; ?>
            </section>

            <section>
                <h3>Mensajes recibidos</h3>
                <?php
                    if (mysqli_num_rows($peticion_mRecibidos) == 1) {
                        echo '<p style = "text-align: center">' . mysqli_num_rows($peticion_mRecibidos) . " mensaje: </p>";
                    }
                    else {
                        echo '<p style = "text-align: center">' . mysqli_num_rows($peticion_mRecibidos) . " mensajes: </p>";
                    }

                    $cont = 0;
                    while ($fila = mysqli_fetch_assoc($peticion_mRecibidos)):
                        $cont++;
                ?>
                <article class="tarjeta">
                    <h4>Mensaje <?= $cont ?></h4>
                    <p><b>Tipo: </b><?= $fila['TMensaje'] ?></p>
                    <p><b>Texto: </b><?= $fila['Texto'] ?></p>
                    <p><b>Receptor: </b><?= $fila['NomUsuario'] ?></p>
                </article>
                <?php endwhile; ?>
            </section>
        </main>
        <?php include_once("inc/footer.inc.php"); ?>
    </body>
</html>
