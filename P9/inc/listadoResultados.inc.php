<?php
// PROCESAR BUSQUEDA Y MOSTRAR RESULTADOS
require_once(__DIR__ . '/consultas.php');

$esBusquedaRapida = array_key_exists('filtroBusqueda', $_GET);
$erroresValidacion = [];
$avisoBusqueda = '';
$errorBd = '';
$criteriosMostrados = [];
$resultados = [];

if ($esBusquedaRapida) {
    $resRapida = buscar_anuncios_rapida($_GET['filtroBusqueda']);
    if (!$resRapida['ok']) {
        $errorBd = $resRapida['error'];
    } else {
        $resultados = $resRapida['datos'];
        $avisoBusqueda = $resRapida['aviso'];
        $criteriosMostrados = $resRapida['criterios'];
    }
} else {
    $resTA = obtener_tipos_anuncios();
    $resTV = obtener_tipos_viviendas();
    $resPaises = obtener_paises();

    if (!$resTA['ok'] || !$resTV['ok'] || !$resPaises['ok']) {
        $errorBd = mensaje_error_bd();
    } else {
        $filtros = [];

        if (isset($_GET['anuncio']) && $_GET['anuncio'] !== '') {
            if (is_array($_GET['anuncio'])) {
                $erroresValidacion[] = 'El tipo de anuncio no tiene un formato válido.';
            } else {
                $idTA = validar_id_positivo($_GET['anuncio']);
                if ($idTA === null) {
                    $erroresValidacion[] = 'El identificador del tipo de anuncio debe ser un entero positivo.';
                } else {
                    $nomTA = buscar_nombre_por_id($resTA['datos'], 'IdTAnuncio', 'NomTAnuncio', $idTA);
                    if ($nomTA === null) {
                        $erroresValidacion[] = 'El tipo de anuncio seleccionado no existe.';
                    } else {
                        $filtros['t_anuncio'] = $idTA;
                        $criteriosMostrados[] = 'Tipo de anuncio: ' . $nomTA;
                    }
                }
            }
        }

        if (isset($_GET['vivienda']) && $_GET['vivienda'] !== '') {
            if (is_array($_GET['vivienda'])) {
                $erroresValidacion[] = 'El tipo de vivienda no tiene un formato válido.';
            } else {
                $idTV = validar_id_positivo($_GET['vivienda']);
                if ($idTV === null) {
                    $erroresValidacion[] = 'El identificador del tipo de vivienda debe ser un entero positivo.';
                } else {
                    $nomTV = buscar_nombre_por_id($resTV['datos'], 'IdTVivienda', 'NomTVivienda', $idTV);
                    if ($nomTV === null) {
                        $erroresValidacion[] = 'El tipo de vivienda seleccionado no existe.';
                    } else {
                        $filtros['t_vivienda'] = $idTV;
                        $criteriosMostrados[] = 'Tipo de vivienda: ' . $nomTV;
                    }
                }
            }
        }

        if (isset($_GET['ciudad']) && $_GET['ciudad'] !== '') {
            if (!is_string($_GET['ciudad'])) {
                $erroresValidacion[] = 'La ciudad no tiene un formato válido.';
            } else {
                $ciudadLimpia = trim($_GET['ciudad']);
                if ($ciudadLimpia !== '') {
                    if (mb_strlen($ciudadLimpia, 'UTF-8') > 150) {
                        $erroresValidacion[] = 'El nombre de la ciudad es demasiado largo.';
                    } else {
                        $filtros['ciudad'] = $ciudadLimpia;
                        $criteriosMostrados[] = 'Ciudad: ' . $ciudadLimpia;
                    }
                }
            }
        }

        if (isset($_GET['pais']) && $_GET['pais'] !== '') {
            if (is_array($_GET['pais'])) {
                $erroresValidacion[] = 'El país no tiene un formato válido.';
            } else {
                $idPais = validar_id_positivo($_GET['pais']);
                if ($idPais === null) {
                    $erroresValidacion[] = 'El identificador del país debe ser un entero positivo.';
                } else {
                    $nomPais = buscar_nombre_por_id($resPaises['datos'], 'IdPais', 'NomPais', $idPais);
                    if ($nomPais === null) {
                        $erroresValidacion[] = 'El país seleccionado no existe.';
                    } else {
                        $filtros['pais'] = $idPais;
                        $criteriosMostrados[] = 'País: ' . $nomPais;
                    }
                }
            }
        }

        $precioMin = null;
        if (isset($_GET['desde']) && $_GET['desde'] !== '') {
            if (is_array($_GET['desde'])) {
                $erroresValidacion[] = 'El precio mínimo no tiene un formato válido.';
            } else {
                $precioMin = validar_precio($_GET['desde']);
                if ($precioMin === null) {
                    $erroresValidacion[] = 'El precio mínimo debe ser un número válido y no negativo.';
                } else {
                    $filtros['precio_min'] = $precioMin;
                    $criteriosMostrados[] = 'Precio desde: ' . number_format($precioMin, 2, ',', '.') . ' €';
                }
            }
        }

        $precioMax = null;
        if (isset($_GET['hasta']) && $_GET['hasta'] !== '') {
            if (is_array($_GET['hasta'])) {
                $erroresValidacion[] = 'El precio máximo no tiene un formato válido.';
            } else {
                $precioMax = validar_precio($_GET['hasta']);
                if ($precioMax === null) {
                    $erroresValidacion[] = 'El precio máximo debe ser un número válido y no negativo.';
                } else {
                    $filtros['precio_max'] = $precioMax;
                    $criteriosMostrados[] = 'Precio hasta: ' . number_format($precioMax, 2, ',', '.') . ' €';
                }
            }
        }

        if ($precioMin !== null && $precioMax !== null && $precioMin > $precioMax) {
            $erroresValidacion[] = 'El precio mínimo no puede ser mayor que el precio máximo.';
        }

        $fechaDesde = null;
        if (isset($_GET['fecha_desde']) && $_GET['fecha_desde'] !== '') {
            if (is_array($_GET['fecha_desde'])) {
                $erroresValidacion[] = 'La fecha inicial no tiene un formato válido.';
            } else {
                $fechaDesde = validar_fecha_iso($_GET['fecha_desde']);
                if ($fechaDesde === null) {
                    $erroresValidacion[] = 'La fecha inicial no es una fecha válida (AAAA-MM-DD).';
                } else {
                    $filtros['fecha_desde'] = $fechaDesde;
                    $criteriosMostrados[] = 'Desde fecha: ' . formatear_fecha_es($fechaDesde);
                }
            }
        }

        $fechaHasta = null;
        if (isset($_GET['fecha_hasta']) && $_GET['fecha_hasta'] !== '') {
            if (is_array($_GET['fecha_hasta'])) {
                $erroresValidacion[] = 'La fecha final no tiene un formato válido.';
            } else {
                $fechaHasta = validar_fecha_iso($_GET['fecha_hasta']);
                if ($fechaHasta === null) {
                    $erroresValidacion[] = 'La fecha final no es una fecha válida (AAAA-MM-DD).';
                } else {
                    $filtros['fecha_hasta'] = $fechaHasta;
                    $criteriosMostrados[] = 'Hasta fecha: ' . formatear_fecha_es($fechaHasta);
                }
            }
        }

        if ($fechaDesde !== null && $fechaHasta !== null && $fechaDesde > $fechaHasta) {
            $erroresValidacion[] = 'La fecha inicial no puede ser posterior a la fecha final.';
        }

        if (empty($erroresValidacion)) {
            $resForm = buscar_anuncios($filtros);
            if (!$resForm['ok']) {
                $errorBd = $resForm['error'];
            } else {
                $resultados = $resForm['datos'];
            }
        }
    }
}
?>
<section id="resBusqueda">
    <h2>Resultados de búsqueda</h2>

    <?php if (!empty($criteriosMostrados)): ?>
        <p style="text-align: center;"><strong>Criterios aplicados:</strong> <?= e(implode(' | ', $criteriosMostrados)) ?></p>
    <?php endif; ?>

    <?php if ($errorBd !== ''): ?>
        <p style="text-align: center; color: red; font-weight: bold;"><?= e($errorBd) ?></p>
    <?php elseif (!empty($erroresValidacion)): ?>
        <div style="color: red; margin-bottom: 15px;">
            <p><strong>No se ha podido realizar la búsqueda por los siguientes motivos:</strong></p>
            <ul>
                <?php foreach ($erroresValidacion as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif ($avisoBusqueda !== ''): ?>
        <p style="text-align: center;"><?= e($avisoBusqueda) ?></p>
        <p style="text-align: center;"><strong>Total de resultados:</strong> 0</p>
    <?php else: ?>
        <p style="text-align: center;"><strong>Total de resultados:</strong> <?= count($resultados) ?></p>

        <?php if (empty($resultados)): ?>
            <p style="text-align: center;">No se han encontrado anuncios que coincidan con los criterios de búsqueda.</p>
        <?php else: ?>
            <?php foreach ($resultados as $anuncio): ?>
                <a href="detalle.php?id=<?= (int)$anuncio['IdAnuncio'] ?>">
                    <article>
                        <img src="<?= e($anuncio['FPrincipal']) ?>" alt="<?= e($anuncio['Alternativo']) ?>" width="400" height="300">
                        <div>
                            <h3><?= e($anuncio['Titulo']) ?></h3>
                            <p><?= e(formatear_fecha_es($anuncio['FRegistro'])) ?></p>
                            <p><?= e($anuncio['Ciudad']) ?></p>
                            <p><?= e($anuncio['NomPais']) ?></p>
                            <p><?= e(formatear_precio_anuncio($anuncio['Precio'], $anuncio['NomTAnuncio'])) ?></p>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</section>
