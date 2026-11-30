<?php
// CONTROL DE ACCESO Y FORMULARIO DE SOLICITUD DE FOLLETO
require_once(__DIR__ . '/inc/inicio_sesion.php');
comprobar_acceso();
require_once(__DIR__ . '/inc/consultas.php');

$erroresForm = flash_leer('folleto_errores');
$datosForm = flash_leer('folleto_datos');
if (!is_array($erroresForm)) {
    $erroresForm = [];
}
if (!is_array($datosForm)) {
    $datosForm = [];
}

$anunciosUsuario = [];
$errorBd = '';

$resUsuario = obtener_usuario_sesion_actual();
if (!$resUsuario['ok']) {
    $errorBd = $resUsuario['error'];
} elseif ($resUsuario['datos'] !== null) {
    $resAnuncios = obtener_anuncios_usuario((int)$resUsuario['datos']['IdUsuario']);
    if (!$resAnuncios['ok']) {
        $errorBd = $resAnuncios['error'];
    } else {
        $anunciosUsuario = $resAnuncios['datos'];
    }
}

$v = function ($clave, $defecto = '') use ($datosForm) {
    return isset($datosForm[$clave]) ? (string)$datosForm[$clave] : $defecto;
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar folleto publicitario - PI Pisos e Inmuebles</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/folleto.css">
    <?php include_once("inc/css.inc.php"); ?>
</head>

<body>
    <?php include_once("inc/headerSesIni.inc.php"); ?>
    <main>
        <section>
            <h2>Solicitud de impresión de folleto publicitario</h2>
            <p>Mediante esta opción puedes solicitar la impresión y el envío postal de uno de tus anuncios a todo color, toda resolución.</p>
            <p>Los campos marcados con un asterisco (<strong>*</strong>) son obligatorios.</p>

            <table>
                <caption>Tarifas de impresión del folleto publicitario</caption>
                <tr>
                    <th scope="col">Concepto</th>
                    <th scope="col">Tarifa</th>
                </tr>
                <tr>
                    <th scope="row">Coste procesamiento y envío</th>
                    <td>10 €</td>
                </tr>
                <tr>
                    <th scope="row">Menos de 5 páginas</th>
                    <td>2 € por página</td>
                </tr>
                <tr>
                    <th scope="row">Entre 5 y 10 páginas</th>
                    <td>1,8 € por página</td>
                </tr>
                <tr>
                    <th scope="row">Más de 10 páginas</th>
                    <td>1,6 € por página</td>
                </tr>
                <tr>
                    <th scope="row">Blanco y negro</th>
                    <td>0 €</td>
                </tr>
                <tr>
                    <th scope="row">Color</th>
                    <td>0,5 € por foto</td>
                </tr>
                <tr>
                    <th scope="row">Resolución &le; 300 dpi</th>
                    <td>0 € por foto</td>
                </tr>
                <tr>
                    <th scope="row">Resolución &gt; 300 dpi</th>
                    <td>0,2 € por foto</td>
                </tr>
            </table>

            <table>
                <thead>
                    <tr>
                        <th colspan="2"></th>
                        <th colspan="2">Blanco y negro</th>
                        <th colspan="2">Color</th>
                    </tr>
                    <tr>
                        <th>Número de páginas</th>
                        <th>Número de fotos</th>
                        <th>150-300 dpi</th>
                        <th>450-900 dpi</th>
                        <th>150-300 dpi</th>
                        <th>450-900 dpi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($pag = 1; $pag <= 15; $pag++) {
                        $fotos = $pag * 3;
                        $costeBasePaginas = 10;

                        for ($i = 1; $i <= $pag; $i++) {
                            if ($i < 5) {
                                $costeBasePaginas += 2.0;
                            } elseif ($i <= 10) {
                                $costeBasePaginas += 1.8;
                            } else {
                                $costeBasePaginas += 1.6;
                            }
                        }

                        $costeBN_Baja = $costeBasePaginas;
                        $costeBN_Alta = $costeBasePaginas + ($fotos * 0.2);
                        $costeColor_Baja = $costeBasePaginas + ($fotos * 0.5);
                        $costeColor_Alta = $costeBasePaginas + ($fotos * 0.5) + ($fotos * 0.2);
                        echo '<tr>';
                        echo '<td>' . $pag . '</td>';
                        echo '<td>' . $fotos . '</td>';
                        echo '<td>' . formatearEuro($costeBN_Baja) . '</td>';
                        echo '<td>' . formatearEuro($costeBN_Alta) . '</td>';
                        echo '<td>' . formatearEuro($costeColor_Baja) . '</td>';
                        echo '<td>' . formatearEuro($costeColor_Alta) . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>

            <h3>Formulario de solicitud</h3>
            <p>Rellena el siguiente formulario aportando todos los detalles para confeccionar tu folleto publicitario.</p>

            <?php if ($errorBd !== ''): ?>
                <p style="color: red; font-weight: bold;"><?= e($errorBd) ?></p>
            <?php endif; ?>

            <?php if (!empty($erroresForm)): ?>
                <div style="color: red; margin-bottom: 15px;">
                    <p><strong>Se han encontrado errores:</strong></p>
                    <ul>
                        <?php foreach ($erroresForm as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="respuesta-folleto.php" method="post" novalidate>
                <p>
                    <label for="texto_adicional">Texto adicional:</label><br>
                    <textarea id="texto_adicional" name="texto_adicional" rows="4" cols="50" placeholder="Información adicional a la que ya tiene el propio anuncio"><?= e($v('texto_adicional')) ?></textarea>
                </p>

                <p>
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej. David Garrido" value="<?= e($v('nombre')) ?>">
                    <span>(*)</span>
                </p>

                <p>
                    <label for="email">Correo electrónico:</label>
                    <input type="text" id="email" name="email" placeholder="tu e-mail" value="<?= e($v('email')) ?>">
                    <span>(*)</span>
                </p>

                <p>
                    <label for="calle">Dirección:</label>
                    <input type="text" id="calle" name="calle" placeholder="Calle" value="<?= e($v('calle')) ?>">
                    <input type="text" id="numero" name="numero" placeholder="Número" value="<?= e($v('numero')) ?>">
                    <input type="text" id="cp" name="cp" placeholder="CP" title="5 dígitos, por ejemplo 03001" value="<?= e($v('cp')) ?>">
                    <label for="localidad">
                        <select id="localidad" name="localidad">
                            <option value="">Localidad</option>
                            <?php foreach (['Alicante', 'Valencia', 'Madrid', 'Barcelona'] as $loc): ?>
                                <option value="<?= $loc ?>"<?= $v('localidad') === $loc ? ' selected' : '' ?>><?= $loc ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label for="provincia">
                        <select id="provincia" name="provincia">
                            <option value="">Provincia</option>
                            <?php foreach (['Alicante', 'Valencia', 'Madrid', 'Barcelona'] as $prov): ?>
                                <option value="<?= $prov ?>"<?= $v('provincia') === $prov ? ' selected' : '' ?>><?= $prov ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <span>(*)</span>
                </p>

                <p>
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" placeholder="### ## ## ##" value="<?= e($v('telefono')) ?>">
                </p>

                <p>
                    <label for="color_portada">Color de la portada:</label>
                    <input type="color" id="color_portada" name="color_portada" value="<?= e($v('color_portada', '#000000')) ?>">
                    <span>(*)</span> <br>
                </p>

                <p>
                    <label for="copias">Número de copias:</label>
                    <input type="text" id="copias" name="copias" value="<?= e($v('copias', '1')) ?>">
                    <span>(*)</span>
                </p>

                <p>
                    <label for="resolucion">Resolución de impresión (150 a 900 dpi):</label>
                    <input type="range" id="resolucion" name="resolucion" step="150" min="150" max="900" value="<?= e($v('resolucion', '150')) ?>">
                </p>

                <p>
                    <label for="anuncio">Anuncio:</label>
                    <select id="anuncio" name="anuncio">
                        <option value="">Selecciona uno de tus anuncios</option>
                        <?php foreach ($anunciosUsuario as $fila): ?>
                            <option value="<?= (int)$fila['IdAnuncio'] ?>"<?= $v('anuncio') === (string)$fila['IdAnuncio'] ? ' selected' : '' ?>><?= e($fila['Titulo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span>(*)</span>
                </p>

                <p>
                    <label for="fecha_recepcion">Fecha recepción:</label>
                    <input type="date" id="fecha_recepcion" name="fecha_recepcion" value="<?= e($v('fecha_recepcion')) ?>">
                    <small>Fecha aproximada de recepción, no se puede garantizar su cumplimiento.</small>
                </p>

                <fieldset>
                    <legend>¿Impresión a color?</legend>
                    <input type="radio" id="color_si" name="impresion_color" value="color"<?= $v('impresion_color', 'color') === 'color' ? ' checked' : '' ?>>
                    <label for="color_si">Color</label>
                    <input type="radio" id="color_no" name="impresion_color" value="bn"<?= $v('impresion_color') === 'bn' ? ' checked' : '' ?>>
                    <label for="color_no">Blanco y negro</label>
                </fieldset>

                <fieldset>
                    <legend>¿Impresión del precio?</legend>
                    <input type="radio" id="precio_si" name="impresion_precio" value="si"<?= $v('impresion_precio', 'si') === 'si' ? ' checked' : '' ?>>
                    <label for="precio_si">Sí</label>
                    <input type="radio" id="precio_no" name="impresion_precio" value="no"<?= $v('impresion_precio') === 'no' ? ' checked' : '' ?>>
                    <label for="precio_no">No</label>
                </fieldset>

                <p>
                    <button type="submit">¡Solicitar!</button>
                    <button type="reset">Borrar formulario</button>
                </p>
            </form>
        </section>
    </main>
    <?php include_once("inc/footer.inc.php"); ?>
</body>
</html>
