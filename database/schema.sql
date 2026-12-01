-- =====================================================================
-- Sistema de gestión de solicitudes de encuesta — Santiago de Cali
-- Modelo de datos de la ENTREGA 1 (requisitos 1 a 4)
-- Motor: MySQL 8.4 LTS · InnoDB · utf8mb4
-- Las tablas de la entrega 2 (hojas de ruta) se agregan en el Sprint 2.
-- =====================================================================

-- Los archivos están en UTF-8: sin esta línea MySQL los lee como latin1
-- y guarda mal las tildes ("Víctor" quedaría "VÃ­ctor").
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS encuestas_cali
  CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE encuestas_cali;

-- ---------------------------------------------------------------------
-- perfiles: los 5 perfiles exigidos por R1
-- ---------------------------------------------------------------------
CREATE TABLE perfiles (
  id      TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre  VARCHAR(20)      NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_perfiles_nombre (nombre)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- comunas_corregimientos: división político-administrativa de Cali
-- tipo = 'comuna'        -> zona urbana (22 comunas)
-- tipo = 'corregimiento' -> zona rural  (15 corregimientos)
-- ---------------------------------------------------------------------
CREATE TABLE comunas_corregimientos (
  id      SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo    ENUM('comuna','corregimiento') NOT NULL,
  numero  TINYINT UNSIGNED NULL,          -- solo comunas (1..22)
  nombre  VARCHAR(60)       NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cc_tipo_nombre (tipo, nombre),
  CONSTRAINT ck_cc_numero CHECK (
    (tipo = 'comuna' AND numero BETWEEN 1 AND 22) OR
    (tipo = 'corregimiento' AND numero IS NULL)
  )
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- barrios: barrio, urbanización o sector (en comunas) o vereda
-- (en corregimientos). Cada uno pertenece a UNA comuna o corregimiento,
-- lo que impide registrar un barrio en la comuna equivocada.
-- Se carga desde el dataset oficial "Código único de identificación a
-- nivel de barrio" de datos.cali.gov.co.
-- ---------------------------------------------------------------------
CREATE TABLE barrios (
  id                       SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  codigo                   VARCHAR(10)       NULL,   -- código oficial
  nombre                   VARCHAR(100)      NOT NULL,
  comuna_corregimiento_id  SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_barrios_nombre_cc (nombre, comuna_corregimiento_id),
  KEY ix_barrios_cc (comuna_corregimiento_id),
  CONSTRAINT fk_barrios_cc FOREIGN KEY (comuna_corregimiento_id)
    REFERENCES comunas_corregimientos (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- puntos_atencion: los 8 puntos de R5 (comunas 1, 6, 7, 13, 14, 20, 21
-- y 17 = oficina principal). Se necesitan desde la entrega 1 porque
-- cada ventanilla pertenece a un punto (R4 y R7).
-- Sprint 2 (R5): cada punto tiene una ubicación fija que se muestra en
-- todos los mapas. Las coordenadas son aproximadas (zona central de cada
-- comuna) y se ajustan aquí si la empresa entrega las direcciones exactas.
-- ---------------------------------------------------------------------
CREATE TABLE puntos_atencion (
  id                    TINYINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nombre                VARCHAR(80)       NOT NULL,
  comuna_id             SMALLINT UNSIGNED NOT NULL,
  direccion             VARCHAR(150)      NULL,
  latitud               DECIMAL(9,6)      NULL,
  longitud              DECIMAL(9,6)      NULL,
  es_oficina_principal  BOOLEAN           NOT NULL DEFAULT FALSE,
  PRIMARY KEY (id),
  UNIQUE KEY uq_puntos_comuna (comuna_id),
  CONSTRAINT fk_puntos_comuna FOREIGN KEY (comuna_id)
    REFERENCES comunas_corregimientos (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- usuarios: cuentas del sistema (R1)
-- punto_atencion_id es obligatorio para el perfil ventanilla; la regla
-- se valida en la aplicación (un CHECK no puede consultar otra tabla).
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
  id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  documento          VARCHAR(15)      NOT NULL,
  nombres            VARCHAR(80)      NOT NULL,
  apellidos          VARCHAR(80)      NOT NULL,
  correo             VARCHAR(120)     NOT NULL,
  password_hash      VARCHAR(255)     NOT NULL,  -- password_hash() de PHP
  perfil_id          TINYINT UNSIGNED NOT NULL,
  punto_atencion_id  TINYINT UNSIGNED NULL,
  activo             BOOLEAN          NOT NULL DEFAULT TRUE,
  creado_en          DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_documento (documento),
  UNIQUE KEY uq_usuarios_correo (correo),
  KEY ix_usuarios_perfil (perfil_id),
  CONSTRAINT fk_usuarios_perfil FOREIGN KEY (perfil_id)
    REFERENCES perfiles (id),
  CONSTRAINT fk_usuarios_punto FOREIGN KEY (punto_atencion_id)
    REFERENCES puntos_atencion (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- solicitudes: solicitud de encuesta radicada por ventanilla (R2, R3)
-- * Solo se guarda barrio_id: la comuna o corregimiento se obtiene del
--   barrio, así no pueden quedar inconsistentes (3FN).
-- * fecha_limite es una columna generada (radicación + 15 días
--   calendario): no se puede editar a mano.
-- * latitud/longitud en NULL = "sin georreferenciar".
-- * Rango de coordenadas: caja aproximada del municipio de Cali
--   (zona urbana y rural); la aplicación usa los mismos límites.
-- * documento identifica al solicitante; la aplicación limita las
--   solicitudes activas por documento (ver SolicitudValidator).
-- * estado: toda solicitud nace 'pendiente'; el enrutador la revisa en la
--   bitácora y la marca 'lista' (puede ir a una hoja de ruta) o
--   'rechazada' (con motivo obligatorio).
-- ---------------------------------------------------------------------
CREATE TABLE solicitudes (
  id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  nombres            VARCHAR(80)      NOT NULL,
  apellidos          VARCHAR(80)      NOT NULL,
  documento          VARCHAR(15)      NOT NULL,  -- documento del solicitante
  celular            CHAR(10)         NOT NULL,
  direccion          VARCHAR(150)     NOT NULL,
  barrio_id          SMALLINT UNSIGNED NOT NULL,
  latitud            DECIMAL(9,6)     NULL,
  longitud           DECIMAL(9,6)     NULL,
  punto_atencion_id  TINYINT UNSIGNED NOT NULL,
  usuario_id         INT UNSIGNED     NOT NULL,  -- ventanilla que radicó
  fecha_radicacion   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_limite       DATE AS (DATE(fecha_radicacion + INTERVAL 15 DAY)) STORED,
  estado             ENUM('pendiente','lista','rechazada') NOT NULL DEFAULT 'pendiente',
  motivo_rechazo     VARCHAR(255)     NULL,
  revisado_por       INT UNSIGNED     NULL,      -- enrutador que cambió el estado
  revisado_en        DATETIME         NULL,
  PRIMARY KEY (id),
  KEY ix_solicitudes_documento (documento),
  KEY ix_solicitudes_estado (estado),
  KEY ix_solicitudes_fecha (fecha_radicacion),
  KEY ix_solicitudes_punto (punto_atencion_id),
  KEY ix_solicitudes_barrio (barrio_id),
  CONSTRAINT fk_solicitudes_barrio  FOREIGN KEY (barrio_id)
    REFERENCES barrios (id),
  CONSTRAINT fk_solicitudes_punto   FOREIGN KEY (punto_atencion_id)
    REFERENCES puntos_atencion (id),
  CONSTRAINT fk_solicitudes_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id),
  CONSTRAINT fk_solicitudes_revisor FOREIGN KEY (revisado_por)
    REFERENCES usuarios (id),
  CONSTRAINT ck_solicitudes_documento CHECK (documento REGEXP '^[0-9]{5,15}$'),
  CONSTRAINT ck_solicitudes_motivo CHECK ((estado = 'rechazada') = (motivo_rechazo IS NOT NULL)),
  CONSTRAINT ck_solicitudes_celular CHECK (celular REGEXP '^3[0-9]{9}$'),
  CONSTRAINT ck_solicitudes_coords_par CHECK ((latitud IS NULL) = (longitud IS NULL)),
  CONSTRAINT ck_solicitudes_lat CHECK (latitud  IS NULL OR latitud  BETWEEN 3.28 AND 3.53),
  CONSTRAINT ck_solicitudes_lon CHECK (longitud IS NULL OR longitud BETWEEN -76.75 AND -76.44)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- hojas_ruta (Sprint 2, R6 y R7): carga de trabajo de un encuestador.
-- * La genera el enrutador con hasta 20 solicitudes "listas".
-- * zona: una hoja es solo urbana o solo rural (capacidad diaria 10 o 5).
-- * fecha_entrega: por defecto la mañana siguiente; ese día la ventanilla
--   del punto_entrega se la entrega al encuestador (estado 'entregada').
-- * Un encuestador tiene como máximo una hoja por fecha de entrega.
-- ---------------------------------------------------------------------
CREATE TABLE hojas_ruta (
  id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  codigo             VARCHAR(20)      NOT NULL,   -- HR-20261202-01
  encuestador_id     INT UNSIGNED     NOT NULL,
  enrutador_id       INT UNSIGNED     NOT NULL,
  punto_entrega_id   TINYINT UNSIGNED NOT NULL,
  zona               ENUM('urbana','rural') NOT NULL,
  fecha_generacion   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_entrega      DATE             NOT NULL,
  estado             ENUM('generada','entregada') NOT NULL DEFAULT 'generada',
  entregada_por      INT UNSIGNED     NULL,      -- ventanilla que la entregó
  entregada_en       DATETIME         NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_hojas_codigo (codigo),
  UNIQUE KEY uq_hojas_encuestador_fecha (encuestador_id, fecha_entrega),
  KEY ix_hojas_punto_fecha (punto_entrega_id, fecha_entrega),
  CONSTRAINT fk_hojas_encuestador FOREIGN KEY (encuestador_id) REFERENCES usuarios (id),
  CONSTRAINT fk_hojas_enrutador   FOREIGN KEY (enrutador_id)   REFERENCES usuarios (id),
  CONSTRAINT fk_hojas_punto       FOREIGN KEY (punto_entrega_id) REFERENCES puntos_atencion (id),
  CONSTRAINT fk_hojas_entregada   FOREIGN KEY (entregada_por)  REFERENCES usuarios (id),
  CONSTRAINT ck_hojas_entrega CHECK ((estado = 'entregada') = (entregada_por IS NOT NULL))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- hoja_ruta_solicitudes: las solicitudes de cada hoja, en orden de visita.
-- Una solicitud solo puede estar en una hoja (uq_hrs_solicitud) y cada
-- hoja tiene como máximo 20 (orden de 1 a 20).
-- ---------------------------------------------------------------------
CREATE TABLE hoja_ruta_solicitudes (
  hoja_ruta_id  INT UNSIGNED     NOT NULL,
  solicitud_id  INT UNSIGNED     NOT NULL,
  orden         TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (hoja_ruta_id, solicitud_id),
  UNIQUE KEY uq_hrs_solicitud (solicitud_id),
  UNIQUE KEY uq_hrs_orden (hoja_ruta_id, orden),
  CONSTRAINT fk_hrs_hoja      FOREIGN KEY (hoja_ruta_id) REFERENCES hojas_ruta (id),
  CONSTRAINT fk_hrs_solicitud FOREIGN KEY (solicitud_id) REFERENCES solicitudes (id),
  CONSTRAINT ck_hrs_orden CHECK (orden BETWEEN 1 AND 20)
) ENGINE=InnoDB;

-- =====================================================================
-- DATOS SEMILLA
-- =====================================================================

INSERT INTO perfiles (nombre) VALUES
  ('administrador'), ('ventanilla'), ('encuestador'), ('calidad'), ('enrutador');

-- 22 comunas
INSERT INTO comunas_corregimientos (tipo, numero, nombre)
WITH RECURSIVE n AS (SELECT 1 AS k UNION ALL SELECT k + 1 FROM n WHERE k < 22)
SELECT 'comuna', k, CONCAT('Comuna ', k) FROM n;

-- 15 corregimientos
INSERT INTO comunas_corregimientos (tipo, numero, nombre) VALUES
  ('corregimiento', NULL, 'Navarro'),
  ('corregimiento', NULL, 'El Hormiguero'),
  ('corregimiento', NULL, 'Pance'),
  ('corregimiento', NULL, 'La Buitrera'),
  ('corregimiento', NULL, 'Villacarmelo'),
  ('corregimiento', NULL, 'Los Andes'),
  ('corregimiento', NULL, 'Pichindé'),
  ('corregimiento', NULL, 'La Leonera'),
  ('corregimiento', NULL, 'Felidia'),
  ('corregimiento', NULL, 'El Saladito'),
  ('corregimiento', NULL, 'La Elvira'),
  ('corregimiento', NULL, 'La Castilla'),
  ('corregimiento', NULL, 'La Paz'),
  ('corregimiento', NULL, 'Montebello'),
  ('corregimiento', NULL, 'Golondrinas');

-- 8 puntos de atención de R5, con ubicación fija (aproximada)
INSERT INTO puntos_atencion (nombre, comuna_id, es_oficina_principal, latitud, longitud)
SELECT IF(c.numero = 17, 'Oficina principal (Comuna 17)', CONCAT('Punto de atención Comuna ', c.numero)),
       c.id,
       c.numero = 17,
       u.latitud,
       u.longitud
FROM comunas_corregimientos c
JOIN (
            SELECT  1 AS numero, 3.460000 AS latitud, -76.564000 AS longitud
  UNION ALL SELECT  6, 3.488000, -76.505000
  UNION ALL SELECT  7, 3.472000, -76.487000
  UNION ALL SELECT 13, 3.429000, -76.492000
  UNION ALL SELECT 14, 3.422000, -76.476000
  UNION ALL SELECT 17, 3.385000, -76.531000
  UNION ALL SELECT 20, 3.428000, -76.556000
  UNION ALL SELECT 21, 3.408000, -76.471000
) u ON u.numero = c.numero
WHERE c.tipo = 'comuna'
ORDER BY c.numero;
