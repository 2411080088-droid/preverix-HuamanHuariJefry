-- =============================================================
-- PREVERIX — schema.sql
-- Base de datos: preverix_db  |  MySQL sobre XAMPP
-- INV-1 a INV-6 e INV-8 se hacen cumplir con restricciones
-- =============================================================

CREATE DATABASE IF NOT EXISTS preverix_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE preverix_db;

-- 1. ORGANIZACIONES
CREATE TABLE organizaciones (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    razon_social     VARCHAR(200) NOT NULL,
    nombre_comercial VARCHAR(200) NOT NULL,
    alias_es         VARCHAR(100),
    alias_en         VARCHAR(100),
    dominio_oficial  VARCHAR(200),
    creado_en        DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. CARGOS — INV-2: titulo_original, idioma_original y traduccion separados
CREATE TABLE cargos (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    organizacion_id   INT          NOT NULL,
    titulo_original   VARCHAR(200) NOT NULL,
    idioma_original   CHAR(2)      NOT NULL DEFAULT 'es',
    traduccion        VARCHAR(200)          DEFAULT NULL,
    familia_funcional VARCHAR(100) NOT NULL,
    nivel             ENUM('gerencia','jefatura','profesional') NOT NULL,
    creado_en         DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id)
) ENGINE=InnoDB;

-- 3. PERSONAS — INV-3: sin campo cargo; INV-8: sin correo/telefono, prefijo DEMO-
CREATE TABLE personas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    codigo_persona  VARCHAR(50)  NOT NULL UNIQUE,
    nombre_ficticio VARCHAR(200) NOT NULL,
    es_simulada     TINYINT(1)   NOT NULL DEFAULT 1,
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_demo_prefix
        CHECK (es_simulada = 0 OR codigo_persona LIKE 'DEMO-%')
) ENGINE=InnoDB;

-- 4. VINCULOS — INV-3: cargo_id nullable; INV-6: version + es_historico
CREATE TABLE vinculos (
    id              INT        AUTO_INCREMENT PRIMARY KEY,
    persona_id      INT        NOT NULL,
    organizacion_id INT        NOT NULL,
    cargo_id        INT                 DEFAULT NULL,
    fecha_inicio    DATE                DEFAULT NULL,
    fecha_fin       DATE                DEFAULT NULL,
    version         INT        NOT NULL DEFAULT 1,
    es_historico    TINYINT(1) NOT NULL DEFAULT 0,
    creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (persona_id)      REFERENCES personas(id),
    FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id),
    FOREIGN KEY (cargo_id)        REFERENCES cargos(id)
) ENGINE=InnoDB;

-- 5. FUENTES — INV-4: fecha_consulta NOT NULL, fecha_dato nullable
CREATE TABLE fuentes (
    id                 INT          AUTO_INCREMENT PRIMARY KEY,
    enlace_o_documento VARCHAR(500) NOT NULL,
    autor              VARCHAR(200)          DEFAULT NULL,
    seccion            VARCHAR(200)          DEFAULT NULL,
    fecha_dato         DATE                  DEFAULT NULL,
    fecha_consulta     DATE         NOT NULL,
    es_simulada        TINYINT(1)   NOT NULL DEFAULT 0,
    creado_en          DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. AFIRMACIONES — INV-1: fuente_id NOT NULL+FK; INV-5: ENUMs; INV-6: version+historico
CREATE TABLE afirmaciones (
    id               INT        AUTO_INCREMENT PRIMARY KEY,
    fuente_id        INT        NOT NULL,
    sujeto           VARCHAR(200) NOT NULL,
    atributo         VARCHAR(200) NOT NULL,
    valor            TEXT         NOT NULL,
    texto_literal    TEXT                  DEFAULT NULL,
    estado_evidencia ENUM(
        'confirmado_cliente','declarado_profesional',
        'corroborado_independiente','reportado_tercero',
        'sugerido_preverix','pendiente_conflicto','validado_usuario'
    ) NOT NULL DEFAULT 'pendiente_conflicto',
    estado_vigencia  ENUM(
        'vigente_con_evidencia','vigencia_pendiente','historico'
    ) NOT NULL DEFAULT 'vigencia_pendiente',
    version          INT        NOT NULL DEFAULT 1,
    es_historico     TINYINT(1) NOT NULL DEFAULT 0,
    creado_en        DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fuente_id) REFERENCES fuentes(id)
) ENGINE=InnoDB;

-- 7. EXPEDIENTES
CREATE TABLE expedientes (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    organizacion_id  INT          NOT NULL,
    oferta_proveedor VARCHAR(300) NOT NULL,
    ruta_activa      ENUM('R00','R01') NOT NULL DEFAULT 'R00',
    hito_exito       TEXT,
    profundidad      ENUM('estandar','ampliada')        NOT NULL DEFAULT 'estandar',
    modo_operacion   ENUM('desde_cero','continuidad')   NOT NULL DEFAULT 'desde_cero',
    formato_reporte  ENUM('pdf_json','pdf','json')       NOT NULL DEFAULT 'pdf_json',
    creado_en        DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizacion_id) REFERENCES organizaciones(id)
) ENGINE=InnoDB;

-- 8. CELDAS_MATRIZ
CREATE TABLE celdas_matriz (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    expediente_id        INT          NOT NULL,
    familia_funcional    VARCHAR(100) NOT NULL,
    nivel                ENUM('gerencia','jefatura','profesional') NOT NULL,
    aplica               TINYINT(1)   NOT NULL DEFAULT 1,
    prioridad            ENUM('alta','media','baja','no_aplica')   NOT NULL DEFAULT 'media',
    estado_investigacion ENUM('sin_iniciar','en_curso','con_evidencia','vacio_confirmado')
                         NOT NULL DEFAULT 'sin_iniciar',
    consulta_es          VARCHAR(300) DEFAULT NULL,
    consulta_en          VARCHAR(300) DEFAULT NULL,
    FOREIGN KEY (expediente_id) REFERENCES expedientes(id)
) ENGINE=InnoDB;

-- 9. ACCIONES
CREATE TABLE acciones (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    expediente_id  INT  NOT NULL,
    cargo_id       INT           DEFAULT NULL,
    descripcion    TEXT NOT NULL,
    canal          VARCHAR(200)  DEFAULT NULL,
    responsable    VARCHAR(200)  DEFAULT NULL,
    fecha_prevista DATE          DEFAULT NULL,
    estado         ENUM('pendiente','en_gestion','completado','bloqueado','no_requerido')
                   NOT NULL DEFAULT 'pendiente',
    creado_en      DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (expediente_id) REFERENCES expedientes(id),
    FOREIGN KEY (cargo_id)      REFERENCES cargos(id)
) ENGINE=InnoDB;

-- 10. BITACORA_ERRORES
CREATE TABLE bitacora_errores (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    tipo      VARCHAR(100) NOT NULL,
    mensaje   TEXT         NOT NULL,
    contexto  TEXT                  DEFAULT NULL,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
