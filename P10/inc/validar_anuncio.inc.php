<?php
// VALIDACION Y FILTRADO COMPARTIDO DE ANUNCIOS (CREAR Y MODIFICAR)

function validar_datos_anuncio($post)
{
    $titulo = isset($post['titulo']) ? trim((string)$post['titulo']) : '';
    $texto = isset($post['texto']) ? trim((string)$post['texto']) : '';
    $ciudad = isset($post['ciudad']) ? trim((string)$post['ciudad']) : '';
    $tAnuncioRaw = isset($post['t_anuncio']) ? trim((string)$post['t_anuncio']) : '';
    $tViviendaRaw = isset($post['t_vivienda']) ? trim((string)$post['t_vivienda']) : '';
    $paisRaw = isset($post['pais']) ? trim((string)$post['pais']) : '';
    $precioRaw = isset($post['precio']) ? trim((string)$post['precio']) : '';
    $superficieRaw = isset($post['superficie']) ? trim((string)$post['superficie']) : '';
    $habitacionesRaw = isset($post['habitaciones']) ? trim((string)$post['habitaciones']) : '';
    $banosRaw = isset($post['banos']) ? trim((string)$post['banos']) : '';
    $plantaRaw = isset($post['planta']) ? trim((string)$post['planta']) : '';
    $anyoRaw = isset($post['anyo']) ? trim((string)$post['anyo']) : '';

    $errores = [];

    // Obligatorios: titulo y texto
    if ($titulo === '') {
        $errores[] = 'El título del anuncio es obligatorio.';
    } elseif (mb_strlen($titulo, 'UTF-8') > 255) {
        $errores[] = 'El título no puede superar los 255 caracteres.';
    }

    if ($texto === '') {
        $errores[] = 'El texto / descripción del anuncio es obligatorio.';
    }

    if (mb_strlen($ciudad, 'UTF-8') > 150) {
        $errores[] = 'La ciudad no puede superar los 150 caracteres.';
    }

    // Desplegables (si se dejan vacios se asigna un valor valido por defecto para la FK)
    $tAnuncio = 1;
    if ($tAnuncioRaw !== '') {
        $val = filter_var($tAnuncioRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($val === false) {
            $errores[] = 'El tipo de anuncio seleccionado no es válido.';
        } else {
            $tAnuncio = (int)$val;
        }
    }

    $tVivienda = 1;
    if ($tViviendaRaw !== '') {
        $val = filter_var($tViviendaRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($val === false) {
            $errores[] = 'El tipo de vivienda seleccionado no es válido.';
        } else {
            $tVivienda = (int)$val;
        }
    }

    $pais = 1;
    if ($paisRaw !== '') {
        $val = filter_var($paisRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($val === false) {
            $errores[] = 'El país seleccionado no es válido.';
        } else {
            $pais = (int)$val;
        }
    }

    // Campos numericos (evitar errores de PHP/MySQL si meten texto)
    $precio = 0.0;
    if ($precioRaw !== '') {
        $val = filter_var(str_replace(',', '.', $precioRaw), FILTER_VALIDATE_FLOAT);
        if ($val === false || $val < 0) {
            $errores[] = 'El precio debe ser un número mayor o igual que 0.';
        } else {
            $precio = (float)$val;
        }
    }

    $superficie = 0.0;
    if ($superficieRaw !== '') {
        $val = filter_var(str_replace(',', '.', $superficieRaw), FILTER_VALIDATE_FLOAT);
        if ($val === false || $val < 0) {
            $errores[] = 'La superficie debe ser un número mayor o igual que 0.';
        } else {
            $superficie = (float)$val;
        }
    }

    $habitaciones = 0;
    if ($habitacionesRaw !== '') {
        $val = filter_var($habitacionesRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($val === false) {
            $errores[] = 'El número de habitaciones debe ser un entero mayor o igual que 0.';
        } else {
            $habitaciones = (int)$val;
        }
    }

    $banos = 0;
    if ($banosRaw !== '') {
        $val = filter_var($banosRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($val === false) {
            $errores[] = 'El número de baños debe ser un entero mayor o igual que 0.';
        } else {
            $banos = (int)$val;
        }
    }

    $planta = 0;
    if ($plantaRaw !== '') {
        $val = filter_var($plantaRaw, FILTER_VALIDATE_INT);
        if ($val === false) {
            $errores[] = 'La planta debe ser un número entero.';
        } else {
            $planta = (int)$val;
        }
    }

    $anyo = 0;
    if ($anyoRaw !== '') {
        $val = filter_var($anyoRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2100]]);
        if ($val === false) {
            $errores[] = 'El año de construcción debe ser un entero válido.';
        } else {
            $anyo = (int)$val;
        }
    }

    return [
        'errores' => $errores,
        'datos' => [
            'titulo' => $titulo,
            'texto' => $texto,
            'ciudad' => $ciudad,
            't_anuncio' => $tAnuncioRaw,
            't_vivienda' => $tViviendaRaw,
            'pais' => $paisRaw,
            'precio' => $precioRaw,
            'superficie' => $superficieRaw,
            'habitaciones' => $habitacionesRaw,
            'banos' => $banosRaw,
            'planta' => $plantaRaw,
            'anyo' => $anyoRaw,
            'id_t_anuncio' => $tAnuncio,
            'id_t_vivienda' => $tVivienda,
            'id_pais' => $pais,
            'precio_num' => $precio,
            'superficie_num' => $superficie,
            'habitaciones_num' => $habitaciones,
            'banos_num' => $banos,
            'planta_num' => $planta,
            'anyo_num' => $anyo
        ]
    ];
}
