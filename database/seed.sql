-- =============================================================
-- PREVERIX — seed.sql  |  Datos semilla mínimos (Documento 3)
-- Regla: organización y fuentes oficiales son reales.
-- Todo lo demás lleva prefijo DEMO-.
-- =============================================================
USE preverix_db;

-- 1. ORGANIZACIÓN REAL
INSERT INTO organizaciones (razon_social, nombre_comercial, alias_es, alias_en, dominio_oficial) VALUES
('MMG Las Bambas S.A.', 'Minera Las Bambas', 'Las Bambas', 'Las Bambas Mine', 'www.lasbambas.com');

-- 2. FUENTES (6): 3 reales + 3 simuladas
INSERT INTO fuentes (enlace_o_documento, autor, seccion, fecha_dato, fecha_consulta, es_simulada) VALUES
('https://www.lasbambas.com/menu-principal-innovacion-programa-de-transformacion-digital-en-mineria', 'MMG Las Bambas S.A.', 'Programa de Transformacion Digital DMX', NULL, '2026-12-06', 0),
('https://www.lasbambas.com/seccion-sostenibilidad-gestion-ambiental',                               'MMG Las Bambas S.A.', 'Gestion Ambiental e Hidrica',           NULL, '2026-12-06', 0),
('https://www.lasbambas.com/seccion-trabaja-con-nosotros-descubre',                                  'MMG Las Bambas S.A.', 'Programa DESCUBRE - Atraccion de Talento', NULL, '2026-12-06', 0),
('DEMO-DOC-001: Directorio interno simulado',               'DEMO-Autor-01',       'Seccion Compras',              NULL,         '2026-12-06', 1),
('DEMO-DOC-002: Informe de categorias simulado',            'DEMO-Autor-02',       'Categorias FRP',               '2025-03-15', '2026-12-06', 1),
('DEMO-DOC-003: Acta de homologacion simulada',             'DEMO-Autor-03',       'Proceso de Homologacion',      NULL,         '2026-12-06', 1);

-- 3. CARGOS (10): 3 familias x 3 niveles; 2 con titulo en ingles; 2 sin titular
INSERT INTO cargos (organizacion_id, titulo_original, idioma_original, traduccion, familia_funcional, nivel) VALUES
(1, 'Gerente de Abastecimiento y Contratos',   'es', NULL,                               'compras_bienes',  'gerencia'),
(1, 'Procurement Superintendent',              'en', 'Superintendente de Adquisiciones', 'compras_bienes',  'jefatura'),
(1, 'Analista de Compras',                     'es', NULL,                               'compras_bienes',  'profesional'),
(1, 'Gerente de Contratos',                    'es', NULL,                               'contratos',       'gerencia'),
(1, 'Jefe de Habilitacion de Proveedores',     'es', NULL,                               'contratos',       'jefatura'),
(1, 'Contracts Specialist',                    'en', 'Especialista en Contratos',        'contratos',       'profesional'),
(1, 'Gerente de Operaciones',                  'es', NULL,                               'usuario_tecnico', 'gerencia'),
(1, 'Superintendente de Mantenimiento',        'es', NULL,                               'usuario_tecnico', 'jefatura'),
(1, 'Tecnico de Mantenimiento de Planta',      'es', NULL,                               'usuario_tecnico', 'profesional'),
(1, 'Especialista de Materiales y Almacenes',  'es', NULL,                               'compras_bienes',  'profesional');

-- 4. PERSONAS (8): todas DEMO-; 2 sin cargo
INSERT INTO personas (codigo_persona, nombre_ficticio, es_simulada) VALUES
('DEMO-P-001', 'DEMO-Ana Flores Torres',       1),
('DEMO-P-002', 'DEMO-Carlos Quispe Mamani',    1),
('DEMO-P-003', 'DEMO-Rosa Ccapa Huanca',       1),
('DEMO-P-004', 'DEMO-Miguel Condori Rios',     1),
('DEMO-P-005', 'DEMO-Elena Vargas Pumayalli',  1),
('DEMO-P-006', 'DEMO-Jorge Huallpa Cusi',      1),
('DEMO-P-007', 'DEMO-Patricia Llave Chura',    1),
('DEMO-P-008', 'DEMO-Roberto Apaza Vilca',     1);

-- 5. VINCULOS (8): 6 con cargo + 2 sin cargo
INSERT INTO vinculos (persona_id, organizacion_id, cargo_id, fecha_inicio, fecha_fin, version, es_historico) VALUES
(1, 1, 1, '2022-01-01', NULL, 1, 0),
(2, 1, 2, '2021-06-01', NULL, 1, 0),
(3, 1, 3, '2023-03-01', NULL, 1, 0),
(4, 1, 5, '2020-09-01', NULL, 1, 0),
(5, 1, 6, '2022-11-01', NULL, 1, 0),
(6, 1, 8, '2019-04-01', NULL, 1, 0),
(7, 1, NULL, '2024-01-01', NULL, 1, 0),
(8, 1, NULL, '2024-02-01', NULL, 1, 0);

-- 6. EXPEDIENTE (1)
INSERT INTO expedientes (organizacion_id, oferta_proveedor, ruta_activa, hito_exito, profundidad, modo_operacion, formato_reporte) VALUES
(1, 'Productos de plastico reforzado con fibra de vidrio (FRP/PRFV): rejillas, plataformas y tuberias',
   'R00',
   'R00: cargo o canal pertinente identificado. R01: primera RFQ recibida por via oficial.',
   'estandar', 'desde_cero', 'pdf_json');

-- 7. CELDAS DE MATRIZ (9)
INSERT INTO celdas_matriz (expediente_id, familia_funcional, nivel, aplica, prioridad, estado_investigacion, consulta_es, consulta_en) VALUES
(1,'compras_bienes','gerencia',   1,'alta',    'con_evidencia',  '"Minera Las Bambas" gerente abastecimiento compras',          '"Minera Las Bambas" supply chain procurement manager'),
(1,'compras_bienes','jefatura',   1,'alta',    'sin_iniciar',    '"Minera Las Bambas" superintendente compras proveedores',     '"Minera Las Bambas" purchasing superintendent suppliers'),
(1,'compras_bienes','profesional',1,'media',   'sin_iniciar',    '"Minera Las Bambas" analista compras cotizacion',             '"Minera Las Bambas" procurement analyst buyer'),
(1,'contratos',     'gerencia',   1,'media',   'sin_iniciar',    '"Minera Las Bambas" gerente contratos suministro',            '"Minera Las Bambas" contracts manager supply'),
(1,'contratos',     'jefatura',   1,'alta',    'con_evidencia',  '"Minera Las Bambas" jefe contratos homologacion proveedores', '"Minera Las Bambas" contracts head vendor qualification'),
(1,'contratos',     'profesional',1,'baja',    'sin_iniciar',    '"Minera Las Bambas" especialista contratos documentacion',    '"Minera Las Bambas" contracts specialist documentation'),
(1,'usuario_tecnico','gerencia',  0,'no_aplica','vacio_confirmado',NULL,NULL),
(1,'usuario_tecnico','jefatura',  1,'media',   'sin_iniciar',    '"Minera Las Bambas" superintendente mantenimiento PRFV',      '"Minera Las Bambas" maintenance superintendent FRP'),
(1,'usuario_tecnico','profesional',1,'baja',   'sin_iniciar',    '"Minera Las Bambas" tecnico mantenimiento planta',            '"Minera Las Bambas" plant maintenance technician');

-- 8. AFIRMACIONES (25): 7 estados de evidencia, 3 de vigencia, 1 con 2 versiones
INSERT INTO afirmaciones (fuente_id, sujeto, atributo, valor, texto_literal, estado_evidencia, estado_vigencia, version, es_historico) VALUES
(1,'Minera Las Bambas','programa_transformacion_digital','Programa DMX (Digital Mining Transformation)','Minera Las Bambas ha puesto en marcha su Programa de Transformacion Digital en Mineria (DMX)','confirmado_cliente','vigente_con_evidencia',1,0),
(2,'Minera Las Bambas','casa_matriz_estandares',        'MMG Limited - estandares ICMM',              'Las Bambas opera con estandares de casa matriz MMG y lineamientos ambientales del ICMM','confirmado_cliente','vigente_con_evidencia',1,0),
(3,'Minera Las Bambas','programa_talento',              'Programa DESCUBRE de atraccion de talento',  'Las Bambas recluta profesionales con cinco rasgos culturales: sostenibilidad, eficiencia, transformacion digital, diversidad e inclusion y seguridad','confirmado_cliente','vigente_con_evidencia',1,0),
(4,'DEMO-P-001','cargo_actual','Gerente de Abastecimiento y Contratos','DEMO: ocupa el cargo de gerente de abastecimiento','declarado_profesional','vigente_con_evidencia',1,0),
(4,'DEMO-P-002','cargo_actual','Procurement Superintendent',           'DEMO: superintendente de adquisiciones',           'reportado_tercero','vigente_con_evidencia',1,0),
(5,'DEMO-P-003','cargo_actual','Analista de Compras',                  'DEMO: analista en compras',                        'corroborado_independiente','vigente_con_evidencia',1,0),
(5,'DEMO-P-004','cargo_actual','Jefe de Habilitacion de Proveedores',  'DEMO: jefe de habilitacion',                       'declarado_profesional','vigente_con_evidencia',1,0),
(6,'DEMO-P-005','cargo_actual','Contracts Specialist',                 'DEMO: especialista en contratos',                  'reportado_tercero','vigencia_pendiente',1,0),
(6,'DEMO-P-006','cargo_actual','Superintendente de Mantenimiento',     'DEMO: superintendente de mantenimiento',           'pendiente_conflicto','vigencia_pendiente',1,0),
(1,'Minera Las Bambas','canal_recomendado','Portal de proveedores como primer contacto','PREVERIX sugiere iniciar por el portal oficial','sugerido_preverix','vigente_con_evidencia',1,0),
(2,'Minera Las Bambas','idioma_negociacion','Espanol','Confirmado por el usuario del sistema','validado_usuario','vigente_con_evidencia',1,0),
(4,'DEMO-P-001','sede_asignada','Lima - Oficinas Corporativas','DEMO: sede anterior Lima','declarado_profesional','historico',1,0),
(1,'Minera Las Bambas','ubicacion_operaciones','Apurimac, Peru','Las operaciones se ubican en la region Apurimac','confirmado_cliente','vigente_con_evidencia',1,0),
(2,'Minera Las Bambas','propietario','MMG Limited (Australia)','MMG Limited es la empresa matriz','confirmado_cliente','vigente_con_evidencia',1,0),
(3,'Minera Las Bambas','proceso_homologacion','Evaluacion tecnica y legal de proveedores','El proceso incluye evaluacion tecnica, legal y de seguridad','confirmado_cliente','vigente_con_evidencia',1,0),
(5,'DEMO-P-007','area_trabajo','Area no identificada','DEMO: persona sin cargo documentado','pendiente_conflicto','vigencia_pendiente',1,0),
(6,'DEMO-P-008','area_trabajo','Area no identificada','DEMO: persona sin cargo documentado','pendiente_conflicto','vigencia_pendiente',1,0),
(4,'Minera Las Bambas','categoria_materiales','Materiales industriales y PRFV','DEMO: categoria relevante para FRP','sugerido_preverix','vigencia_pendiente',1,0),
(5,'Minera Las Bambas','requisito_registro','RUC activo y ficha RUC SUNAT','DEMO: requisito de registro identificado','reportado_tercero','vigente_con_evidencia',1,0),
(6,'DEMO-P-002','nivel_cargo','Jefatura / Superintendencia','DEMO: nivel en la jerarquia','declarado_profesional','vigencia_pendiente',1,0),
(1,'Minera Las Bambas','tipo_contrato','Orden de compra y contrato marco','DEMO: tipos de contrato mas frecuentes','sugerido_preverix','vigencia_pendiente',1,0),
(2,'Minera Las Bambas','norma_seguridad','ISO 45001 y estandares MMG','DEMO: normas exigidas a proveedores','reportado_tercero','vigente_con_evidencia',1,0),
(3,'Minera Las Bambas','idiomas_documentacion','Espanol e ingles','La documentacion oficial se emite en espanol e ingles','confirmado_cliente','vigente_con_evidencia',1,0),
-- Version 1 historica (prueba V4)
(4,'DEMO-P-004','estado_habilitacion','En evaluacion','DEMO: estado anterior','pendiente_conflicto','historico',1,1),
-- Version 2 vigente (prueba V4)
(4,'DEMO-P-004','estado_habilitacion','Habilitado','DEMO: estado actualizado tras evaluacion','declarado_profesional','vigente_con_evidencia',2,0);

-- 9. ACCIONES (6)
INSERT INTO acciones (expediente_id, cargo_id, descripcion, canal, responsable, estado) VALUES
(1,NULL,'Registrarse en el portal oficial de proveedores de Las Bambas','Portal web: lasbambas.com/proveedores','Ejecutivo comercial','pendiente'),
(1,NULL,'Completar categoria de materiales industriales (FRP/PRFV)','Portal web: formulario de categorias','Ejecutivo comercial','pendiente'),
(1,5,  'Identificar interlocutor clave en Jefatura de Contratos','Portal de proveedores / referencia','Analista B2B','pendiente'),
(1,1,  'Enviar presentacion comercial al Gerente de Abastecimiento','Canal formal post-registro','Ejecutivo comercial','pendiente'),
(1,5,  'Someterse a evaluacion tecnica y legal de habilitacion','Proceso interno Las Bambas','Ejecutivo comercial','pendiente'),
(1,2,  'Recibir primera RFQ por via oficial','Portal de proveedores / correo oficial','Ejecutivo comercial','pendiente');
