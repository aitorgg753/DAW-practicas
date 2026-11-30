-- CREAR BASE DE DATOS DAW
CREATE DATABASE IF NOT EXISTS `daw`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `daw`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ELIMINAR TABLAS PREVIAS EN ORDEN SEGURO
DROP TABLE IF EXISTS `mensajes`;
DROP TABLE IF EXISTS `solicitudes`;
DROP TABLE IF EXISTS `fotos`;
DROP TABLE IF EXISTS `anuncios`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `tiposviviendas`;
DROP TABLE IF EXISTS `tiposmensajes`;
DROP TABLE IF EXISTS `tiposanuncios`;
DROP TABLE IF EXISTS `estilos`;
DROP TABLE IF EXISTS `paises`;

-- TABLA PAISES
CREATE TABLE `paises` (
    `IdPais` INT(11) NOT NULL AUTO_INCREMENT,
    `NomPais` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`IdPais`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA ESTILOS
CREATE TABLE `estilos` (
    `IdEstilo` INT(11) NOT NULL AUTO_INCREMENT,
    `Nombre` VARCHAR(100) NOT NULL,
    `Descripcion` TEXT NOT NULL,
    `Fichero` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`IdEstilo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA TIPOS DE ANUNCIOS
CREATE TABLE `tiposanuncios` (
    `IdTAnuncio` TINYINT(4) NOT NULL AUTO_INCREMENT,
    `NomTAnuncio` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`IdTAnuncio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA TIPOS DE VIVIENDAS
CREATE TABLE `tiposviviendas` (
    `IdTVivienda` TINYINT(4) NOT NULL AUTO_INCREMENT,
    `NomTVivienda` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`IdTVivienda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA TIPOS DE MENSAJES
CREATE TABLE `tiposmensajes` (
    `IdTMensaje` TINYINT(4) NOT NULL AUTO_INCREMENT,
    `NomTMensaje` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`IdTMensaje`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA USUARIOS
CREATE TABLE `usuarios` (
    `IdUsuario` INT(11) NOT NULL AUTO_INCREMENT,
    `NomUsuario` VARCHAR(15) NOT NULL,
    `Clave` VARCHAR(255) NOT NULL,
    `Email` VARCHAR(254) NOT NULL,
    `Sexo` TINYINT(4) NOT NULL,
    `FNacimiento` DATE NOT NULL,
    `Ciudad` VARCHAR(150) NOT NULL DEFAULT '',
    `Pais` INT(11) NOT NULL,
    `Foto` VARCHAR(255) NOT NULL DEFAULT '',
    `FRegistro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `Estilo` INT(11) NOT NULL,
    PRIMARY KEY (`IdUsuario`),
    UNIQUE KEY `NomUsuario` (`NomUsuario`),
    KEY `Pais` (`Pais`),
    KEY `Estilo` (`Estilo`),
    CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`Pais`) REFERENCES `paises` (`IdPais`),
    CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`Estilo`) REFERENCES `estilos` (`IdEstilo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA ANUNCIOS
CREATE TABLE `anuncios` (
    `IdAnuncio` INT(11) NOT NULL AUTO_INCREMENT,
    `TAnuncio` TINYINT(4) NOT NULL,
    `TVivienda` TINYINT(4) NOT NULL,
    `FPrincipal` VARCHAR(255) NOT NULL,
    `Alternativo` VARCHAR(255) NOT NULL,
    `Titulo` VARCHAR(255) NOT NULL,
    `Precio` DECIMAL(12, 2) NOT NULL,
    `Texto` TEXT NOT NULL,
    `Ciudad` VARCHAR(150) NOT NULL,
    `Pais` INT(11) NOT NULL,
    `Superficie` DECIMAL(10, 2) NOT NULL,
    `NHabitaciones` INT(11) NOT NULL,
    `NBanyos` INT(11) NOT NULL,
    `Planta` INT(11) NOT NULL,
    `Anyo` INT(11) NOT NULL,
    `FRegistro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `Usuario` INT(11) NOT NULL,
    PRIMARY KEY (`IdAnuncio`),
    KEY `TAnuncio` (`TAnuncio`),
    KEY `TVivienda` (`TVivienda`),
    KEY `Pais` (`Pais`),
    KEY `Usuario` (`Usuario`),
    CONSTRAINT `chk_anuncios_alternativo` CHECK (CHAR_LENGTH(`Alternativo`) >= 10),
    CONSTRAINT `anuncios_ibfk_1` FOREIGN KEY (`TAnuncio`) REFERENCES `tiposanuncios` (`IdTAnuncio`),
    CONSTRAINT `anuncios_ibfk_2` FOREIGN KEY (`TVivienda`) REFERENCES `tiposviviendas` (`IdTVivienda`),
    CONSTRAINT `anuncios_ibfk_3` FOREIGN KEY (`Pais`) REFERENCES `paises` (`IdPais`),
    CONSTRAINT `anuncios_ibfk_4` FOREIGN KEY (`Usuario`) REFERENCES `usuarios` (`IdUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA FOTOS
CREATE TABLE `fotos` (
    `IdFoto` INT(11) NOT NULL AUTO_INCREMENT,
    `Titulo` VARCHAR(255) NOT NULL,
    `Foto` VARCHAR(255) NOT NULL,
    `Alternativo` VARCHAR(255) NOT NULL,
    `Anuncio` INT(11) NOT NULL,
    PRIMARY KEY (`IdFoto`),
    KEY `Anuncio` (`Anuncio`),
    CONSTRAINT `chk_fotos_alternativo` CHECK (CHAR_LENGTH(`Alternativo`) >= 10),
    CONSTRAINT `fotos_ibfk_1` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA SOLICITUDES
CREATE TABLE `solicitudes` (
    `IdSolicitud` INT(11) NOT NULL AUTO_INCREMENT,
    `Anuncio` INT(11) NOT NULL,
    `Texto` VARCHAR(4000) NOT NULL DEFAULT '',
    `Nombre` VARCHAR(200) NOT NULL,
    `Email` VARCHAR(254) NOT NULL,
    `Direccion` TEXT NOT NULL,
    `Telefono` VARCHAR(20) NOT NULL DEFAULT '',
    `Color` VARCHAR(50) NOT NULL,
    `Copias` INT(11) NOT NULL,
    `Resolucion` INT(11) NOT NULL,
    `Fecha` DATE NULL,
    `IColor` TINYINT(1) NOT NULL DEFAULT 0,
    `IPrecio` TINYINT(1) NOT NULL DEFAULT 0,
    `FRegistro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `Coste` DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (`IdSolicitud`),
    KEY `Anuncio` (`Anuncio`),
    CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA MENSAJES
CREATE TABLE `mensajes` (
    `IdMensaje` INT(11) NOT NULL AUTO_INCREMENT,
    `TMensaje` TINYINT(4) NOT NULL,
    `Texto` VARCHAR(4000) NOT NULL,
    `Anuncio` INT(11) NOT NULL,
    `UsuOrigen` INT(11) NOT NULL,
    `UsuDestino` INT(11) NOT NULL,
    `FRegistro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`IdMensaje`),
    KEY `TMensaje` (`TMensaje`),
    KEY `Anuncio` (`Anuncio`),
    KEY `UsuOrigen` (`UsuOrigen`),
    KEY `UsuDestino` (`UsuDestino`),
    CONSTRAINT `mensajes_ibfk_1` FOREIGN KEY (`TMensaje`) REFERENCES `tiposmensajes` (`IdTMensaje`),
    CONSTRAINT `mensajes_ibfk_2` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`),
    CONSTRAINT `mensajes_ibfk_3` FOREIGN KEY (`UsuOrigen`) REFERENCES `usuarios` (`IdUsuario`),
    CONSTRAINT `mensajes_ibfk_4` FOREIGN KEY (`UsuDestino`) REFERENCES `usuarios` (`IdUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DATOS DE PAISES
INSERT INTO `paises` (`IdPais`, `NomPais`) VALUES
(1, 'España'),
(2, 'Mongolia'),
(3, 'Francia'),
(4, 'Alemania'),
(5, 'Italia'),
(6, 'Portugal'),
(7, 'Países Bajos'),
(8, 'México');

-- DATOS DE ESTILOS
INSERT INTO `estilos` (`IdEstilo`, `Nombre`, `Descripcion`, `Fichero`) VALUES
(1, 'Modo oscuro', 'Colores oscuros y reducción de brillo', './css/noche.css'),
(2, 'Por defecto', 'Modo por defecto de la página', './css/global.css'),
(3, 'Texto grande', 'El texto de la página es más grande', './css/grande.css'),
(4, 'Alto contraste', 'Colores que contrastan entre ellos para facilitar la correcta visualización de la página', './css/contraste.css'),
(5, 'Contraste grande', 'Combinación de los Estilos "Alto contraste" y "Grande"', './css/contrasteGrande.css');

-- DATOS DE TIPOS DE ANUNCIOS
INSERT INTO `tiposanuncios` (`IdTAnuncio`, `NomTAnuncio`) VALUES
(1, 'Venta'),
(2, 'Alquiler');

-- DATOS DE TIPOS DE VIVIENDAS
INSERT INTO `tiposviviendas` (`IdTVivienda`, `NomTVivienda`) VALUES
(1, 'Piso'),
(2, 'Apartamento'),
(3, 'Bungalow'),
(4, 'Obra nueva'),
(5, 'Vivienda'),
(6, 'Oficina'),
(7, 'Local'),
(8, 'Garaje');

-- DATOS DE TIPOS DE MENSAJES
INSERT INTO `tiposmensajes` (`IdTMensaje`, `NomTMensaje`) VALUES
(1, 'Más información'),
(2, 'Solicitar una cita'),
(3, 'Comunicar una oferta'),
(4, 'Dudas'),
(5, 'Negociación de precio');

-- DATOS DE USUARIOS
INSERT INTO `usuarios` (`IdUsuario`, `NomUsuario`, `Clave`, `Email`, `Sexo`, `FNacimiento`, `Ciudad`, `Pais`, `Foto`, `FRegistro`, `Estilo`) VALUES
(1, 'elena', '$2y$10$VUWD2hU/fBwDGqprLvk/1OKYRnCfzq7d7hVELWp4Ol6poQTAMK/KG', 'elena@gmail.com', 1, '1999-11-03', 'Madrid', 1, '', '2026-11-20 16:45:00', 3),
(2, 'david', '$2y$10$.kUACryKFcm9aa4ZCdbC5uRLOxj/LD5fJZwk/qSqxsT2ws0Ve9rV2', 'david@gmail.com', 0, '1998-07-19', 'Valencia', 1, 'img/foto3.jpg', '2026-11-22 18:20:00', 4),
(3, 'aitor', '$2y$10$mx/QZRIajg1YfpHTD8XghOiMYgFunGo2FdZ3f8XbgjaCn73AyJh5C', 'aitor@gmail.com', 0, '2006-09-08', 'Alicante', 1, 'img/foto1.jpg', '2026-11-24 14:18:33', 5),
(4, 'carlos', '$2y$10$bcU3a4dEyyxmAsmKOogs3.wMmpXeYuzVbbCEco/7r9ABhNOcAIYgW', 'carlos@gmail.com', 0, '2006-07-26', 'Ulán Bator', 2, 'img/foto2.jpg', '2026-11-28 15:33:19', 1),
(5, 'marta', '$2y$10$zIVPHXDgaHFTp.kq6JUCa.8EulWdgNe4u/u5HdEJ8njmwbiSBx6eG', 'marta@gmail.com', 1, '2000-02-27', 'Málaga', 1, '', '2026-11-29 12:00:00', 2);

-- DATOS DE ANUNCIOS
INSERT INTO `anuncios` (`IdAnuncio`, `TAnuncio`, `TVivienda`, `FPrincipal`, `Alternativo`, `Titulo`, `Precio`, `Texto`, `Ciudad`, `Pais`, `Superficie`, `NHabitaciones`, `NBanyos`, `Planta`, `Anyo`, `FRegistro`, `Usuario`) VALUES
(1, 1, 1, 'img/foto1.jpg', 'Piso luminoso en Alicante', 'Piso en Alicante', 225000.00, 'Amplio piso en Alicante con buena iluminación natural, terraza y todos los servicios cercanos.', 'Alicante', 1, 95.00, 3, 2, 3, 2008, '2026-10-15 18:53:06', 3),
(2, 2, 2, 'img/foto2.jpg', 'Apartamento en Valladolid', 'Apartamento en Valladolid', 600.00, 'Acogedor apartamento en Valladolid totalmente amueblado y equipado, cercano a transporte público.', 'Valladolid', 1, 60.00, 2, 1, 2, 2011, '2026-10-20 16:13:19', 4),
(3, 2, 7, 'img/foto3.jpg', 'Escaparate amplio de local comercial en Alicante', 'Local comercial en avenida principal de Alicante', 1450.00, 'Local a pie de calle con gran escaparate, salida de humos y zona de almacén en avenida céntrica.', 'Alicante', 1, 120.00, 0, 1, 0, 2015, '2026-10-25 09:00:00', 4),
(4, 2, 8, 'img/foto4.jpg', 'Plaza de garaje cubierta con fácil acceso en Alicante', 'Plaza de garaje amplia en Alicante', 95.00, 'Plaza de garaje para coche grande y moto con puerta automática y vigilancia nocturna.', 'Alicante', 1, 15.00, 0, 0, -1, 2019, '2026-11-01 11:20:00', 3),
(5, 2, 5, 'img/pisoSanvi.jpg', 'Vivienda amueblada en alquiler en San Vicente', 'Vivienda amueblada en San Vicente', 750.00, 'Acogedora vivienda amueblada cerca de la universidad y el tranvía, con cocina equipada.', 'San Vicente', 1, 68.00, 2, 1, 2, 2012, '2026-11-05 14:30:00', 3),
(6, 1, 6, 'img/foto5.jpg', 'Espacio diáfano de oficina moderna en Madrid', 'Oficina diáfana en zona financiera de Madrid', 340000.00, 'Oficina exterior recién reformada con sala de reuniones, fibra óptica y conserjería 24 horas.', 'Madrid', 1, 140.00, 4, 2, 5, 2018, '2026-11-10 16:45:00', 1),
(7, 1, 4, 'img/bungalowAlicante.jpg', 'Fachada de promoción de obra nueva en Alicante', 'Bungalow de obra nueva con piscina en Alicante', 385000.00, 'Promoción de obra nueva con eficiencia energética A, jardín privado y piscina comunitaria.', 'Alicante', 1, 150.00, 4, 3, 0, 2026, '2026-11-14 12:00:00', 2),
(8, 2, 6, 'img/pisoAlcorcon.webp', 'Despacho luminoso de oficina en alquiler en París', 'Oficina céntrica cerca de transporte en París', 2200.00, 'Espacio de trabajo luminoso en edificio representativo con climatización y metro cercano.', 'París', 3, 90.00, 3, 1, 4, 2016, '2026-11-18 08:30:00', 1),
(9, 2, 7, 'img/foto6.jpg', 'Interior diáfano de local en esquina en Málaga', 'Local reformado a pie de calle en Málaga', 1100.00, 'Local en esquina muy luminoso con licencia de comercio, aseo adaptado y gran visibilidad.', 'Málaga', 1, 85.00, 0, 1, 0, 2010, '2026-11-22 19:05:00', 3),
(10, 1, 4, 'img/salon.jpg', 'Salón de vivienda de obra nueva en Lisboa', 'Ático de obra nueva con vistas al río en Lisboa', 460000.00, 'Ático exclusivo de obra nueva con terraza panorámica, domótica y dos plazas de garaje.', 'Lisboa', 6, 132.00, 3, 2, 6, 2026, '2026-11-26 10:40:00', 2);

-- DATOS DE FOTOS
INSERT INTO `fotos` (`IdFoto`, `Titulo`, `Foto`, `Alternativo`, `Anuncio`) VALUES
(1, 'Salón', 'img/salon.jpg', 'Salón con vistas a la urbanización', 1),
(2, 'Cocina', 'img/cocina.jpg', 'Cocina estilo moderno totalmente equipada', 1),
(3, 'Zona de estar', 'img/salon.jpg', 'Zona de estar amueblada en Valladolid', 2),
(4, 'Cocina independiente', 'img/cocina.jpg', 'Cocina equipada del apartamento en Valladolid', 2),
(5, 'Zona comercial', 'img/foto3.jpg', 'Interior amplio del local comercial en Alicante', 3),
(6, 'Almacén interior', 'img/foto5.jpg', 'Zona trasera acondicionada dentro del local comercial', 3),
(7, 'Acceso al garaje', 'img/foto4.jpg', 'Rampa cubierta de acceso a la plaza de garaje', 4),
(8, 'Pasillo de sótano', 'img/foto6.jpg', 'Pasillo amplio de maniobra en el garaje comunitario', 4),
(9, 'Salón luminoso', 'img/salon.jpg', 'Salón luminoso de la vivienda en San Vicente', 5),
(10, 'Cocina renovada', 'img/cocina.jpg', 'Cocina renovada con electrodomésticos en San Vicente', 5),
(11, 'Sala de juntas', 'img/salon.jpg', 'Sala de reuniones luminosa de la oficina en Madrid', 6),
(12, 'Zona de descanso', 'img/cocina.jpg', 'Zona de descanso y office para empleados en Madrid', 6),
(13, 'Terraza y piscina', 'img/bungalowAlicante.jpg', 'Exterior soleado con piscina del bungalow en Alicante', 7),
(14, 'Salón comedor nuevo', 'img/salon.jpg', 'Salón comedor a estrenar con grandes ventanales', 7),
(15, 'Cocina de diseño', 'img/cocina.jpg', 'Cocina de diseño contemporáneo en obra nueva', 7),
(16, 'Despacho principal', 'img/pisoAlcorcon.webp', 'Despacho principal con vistas en oficina de París', 8),
(17, 'Área colaborativa', 'img/foto5.jpg', 'Espacio colaborativo luminoso en la oficina de París', 8),
(18, 'Espacio diáfano', 'img/foto6.jpg', 'Espacio principal del local comercial en Málaga', 9),
(19, 'Escaparate exterior', 'img/foto3.jpg', 'Vista del escaparate principal del local en Málaga', 9),
(20, 'Salón panorámico', 'img/salon.jpg', 'Salón principal con vistas despejadas en ático de Lisboa', 10),
(21, 'Cocina abierta', 'img/cocina.jpg', 'Cocina abierta integrada al salón en el ático de Lisboa', 10);

-- DATOS DE MENSAJES
INSERT INTO `mensajes` (`IdMensaje`, `TMensaje`, `Texto`, `Anuncio`, `UsuOrigen`, `UsuDestino`, `FRegistro`) VALUES
(1, 4, '¿Qué tal está la iluminación por la tarde?', 1, 4, 3, '2026-11-20 15:35:22'),
(2, 5, 'Te propongo una contraoferta por la vivienda de Alicante.', 1, 4, 3, '2026-11-21 15:40:00'),
(3, 1, 'Buenas, ¿qué tal son los vecinos en el apartamento de Valladolid?', 2, 3, 4, '2026-11-22 16:14:54'),
(4, 3, 'Quisiera proponer un contrato de tres años por el local comercial de Alicante.', 3, 1, 4, '2026-11-23 17:45:00'),
(5, 1, '¿Podrías confirmarme las medidas exactas de la plaza de garaje en Alicante?', 4, 2, 3, '2026-11-24 09:20:00'),
(6, 2, 'Me gustaría concertar una visita esta semana para ver la vivienda en San Vicente.', 5, 4, 3, '2026-11-25 12:30:00'),
(7, 2, 'Hola Elena, querríamos visitar la oficina de Madrid el próximo jueves.', 6, 4, 1, '2026-11-26 11:05:00'),
(8, 1, '¿Cuándo está prevista la entrega de llaves del bungalow de obra nueva?', 7, 3, 2, '2026-11-27 16:40:00'),
(9, 3, 'Ofrecemos 2100 euros mensuales por el alquiler de la oficina en París.', 8, 2, 1, '2026-11-28 13:10:00'),
(10, 3, 'Te presento una oferta en firme de 445000 euros por el ático de Lisboa.', 10, 1, 2, '2026-11-29 15:15:00');

-- DATOS DE SOLICITUDES
INSERT INTO `solicitudes` (`IdSolicitud`, `Anuncio`, `Texto`, `Nombre`, `Email`, `Direccion`, `Telefono`, `Color`, `Copias`, `Resolucion`, `Fecha`, `IColor`, `IPrecio`, `FRegistro`, `Coste`) VALUES
(1, 1, 'Folleto promocional para entrega en mano a clientes interesados.', 'Aitor García Gómez', 'aitor@gmail.com', 'Calle Mayor 45, 03002, Alicante, Alicante', '611223344', '#1a365d', 2, 300, '2026-12-10', 1, 1, '2026-11-25 11:00:00', 78.00),
(2, 2, 'Impresión económica en blanco y negro.', 'Carlos Bravo Jiménez', 'carlos@gmail.com', 'Avenida de la Universidad 12, 03690, San Vicente, Alicante', '600112233', '#222222', 1, 150, '2026-12-15', 0, 1, '2026-11-26 16:20:00', 29.00);

COMMIT;
