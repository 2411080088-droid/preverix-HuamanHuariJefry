-- Cargos publicados en las vacantes oficiales de MMG para Las Bambas.
-- Consultado el 2026-12-11. No se crean personas ni titulares ficticios.
USE preverix_db;

INSERT INTO fuentes
    (enlace_o_documento, autor, seccion, fecha_dato, fecha_consulta, es_simulada, tipo_fuente)
SELECT 'https://careers.mmg.com/jobs/supervisor-a-de-servicios-auxiliares-mina-las-bambas-mine-apurimac-peru-d7ba1408-8ba9-493c-8991-c117e0ea82e7',
       'MMG Limited', 'Current Opportunities - Las Bambas', NULL, '2026-12-11', 0, 'oficial_cliente'
WHERE NOT EXISTS (
    SELECT 1 FROM fuentes
    WHERE enlace_o_documento = 'https://careers.mmg.com/jobs/supervisor-a-de-servicios-auxiliares-mina-las-bambas-mine-apurimac-peru-d7ba1408-8ba9-493c-8991-c117e0ea82e7'
);

INSERT INTO fuentes
    (enlace_o_documento, autor, seccion, fecha_dato, fecha_consulta, es_simulada, tipo_fuente)
SELECT 'https://careers.mmg.com/jobs/supervisor-a-senior-de-operaciones-mina-las-bambas-mine-apurimac-peru-43fafb3c-a20d-4c07-b869-d520f4027ced',
       'MMG Limited', 'Current Opportunities - Las Bambas', NULL, '2026-12-11', 0, 'oficial_cliente'
WHERE NOT EXISTS (
    SELECT 1 FROM fuentes
    WHERE enlace_o_documento = 'https://careers.mmg.com/jobs/supervisor-a-senior-de-operaciones-mina-las-bambas-mine-apurimac-peru-43fafb3c-a20d-4c07-b869-d520f4027ced'
);

INSERT INTO fuentes
    (enlace_o_documento, autor, seccion, fecha_dato, fecha_consulta, es_simulada, tipo_fuente)
SELECT 'https://careers.mmg.com/jobs/tecnico-a-instrumentista-iii-las-bambas-mine-apurimac-peru-350172e8-2c01-44bf-9bd2-1e17f3e7ac2f',
       'MMG Limited', 'Current Opportunities - Las Bambas', NULL, '2026-12-11', 0, 'oficial_cliente'
WHERE NOT EXISTS (
    SELECT 1 FROM fuentes
    WHERE enlace_o_documento = 'https://careers.mmg.com/jobs/tecnico-a-instrumentista-iii-las-bambas-mine-apurimac-peru-350172e8-2c01-44bf-9bd2-1e17f3e7ac2f'
);

INSERT INTO fuentes
    (enlace_o_documento, autor, seccion, fecha_dato, fecha_consulta, es_simulada, tipo_fuente)
SELECT 'https://careers.mmg.com/jobs/planificador-a-de-mantenimiento-mina-las-bambas-mine-apurimac-peru-e307736e-ecb5-4236-b5bb-9ddf17588bd0',
       'MMG Limited', 'Current Opportunities - Las Bambas', NULL, '2026-12-11', 0, 'oficial_cliente'
WHERE NOT EXISTS (
    SELECT 1 FROM fuentes
    WHERE enlace_o_documento = 'https://careers.mmg.com/jobs/planificador-a-de-mantenimiento-mina-las-bambas-mine-apurimac-peru-e307736e-ecb5-4236-b5bb-9ddf17588bd0'
);

INSERT INTO cargos
    (organizacion_id, titulo_original, idioma_original, traduccion, familia_funcional, nivel)
SELECT o.id, 'Supervisor(a) de Servicios Auxiliares Mina', 'es', NULL, 'usuario_tecnico', 'jefatura'
FROM organizaciones o
WHERE o.nombre_comercial = 'Minera Las Bambas'
  AND NOT EXISTS (
      SELECT 1 FROM cargos c
      WHERE c.organizacion_id = o.id
        AND c.titulo_original = 'Supervisor(a) de Servicios Auxiliares Mina'
  );

INSERT INTO cargos
    (organizacion_id, titulo_original, idioma_original, traduccion, familia_funcional, nivel)
SELECT o.id, 'Supervisor(a) Senior de Operaciones Mina', 'es', NULL, 'usuario_tecnico', 'jefatura'
FROM organizaciones o
WHERE o.nombre_comercial = 'Minera Las Bambas'
  AND NOT EXISTS (
      SELECT 1 FROM cargos c
      WHERE c.organizacion_id = o.id
        AND c.titulo_original = 'Supervisor(a) Senior de Operaciones Mina'
  );

INSERT INTO cargos
    (organizacion_id, titulo_original, idioma_original, traduccion, familia_funcional, nivel)
SELECT o.id, 'Técnico(a) Instrumentista III', 'es', NULL, 'usuario_tecnico', 'profesional'
FROM organizaciones o
WHERE o.nombre_comercial = 'Minera Las Bambas'
  AND NOT EXISTS (
      SELECT 1 FROM cargos c
      WHERE c.organizacion_id = o.id
        AND c.titulo_original = 'Técnico(a) Instrumentista III'
  );

INSERT INTO cargos
    (organizacion_id, titulo_original, idioma_original, traduccion, familia_funcional, nivel)
SELECT o.id, 'Planificador(a) de Mantenimiento Mina', 'es', NULL, 'usuario_tecnico', 'profesional'
FROM organizaciones o
WHERE o.nombre_comercial = 'Minera Las Bambas'
  AND NOT EXISTS (
      SELECT 1 FROM cargos c
      WHERE c.organizacion_id = o.id
        AND c.titulo_original = 'Planificador(a) de Mantenimiento Mina'
  );

INSERT INTO afirmaciones
    (fuente_id, sujeto, atributo, valor, texto_literal, estado_evidencia, estado_vigencia, version, es_historico)
SELECT f.id, 'Supervisor(a) de Servicios Auxiliares Mina', 'titulo',
       'Supervisor(a) de Servicios Auxiliares Mina',
       'Supervisor(a) de Servicios Auxiliares Mina',
       'confirmado_cliente', 'vigencia_pendiente', 1, 0
FROM fuentes f
WHERE f.enlace_o_documento = 'https://careers.mmg.com/jobs/supervisor-a-de-servicios-auxiliares-mina-las-bambas-mine-apurimac-peru-d7ba1408-8ba9-493c-8991-c117e0ea82e7'
  AND NOT EXISTS (
      SELECT 1 FROM afirmaciones a
      WHERE a.fuente_id = f.id
        AND a.sujeto = 'Supervisor(a) de Servicios Auxiliares Mina'
        AND a.atributo = 'titulo'
        AND a.es_historico = 0
  );

INSERT INTO afirmaciones
    (fuente_id, sujeto, atributo, valor, texto_literal, estado_evidencia, estado_vigencia, version, es_historico)
SELECT f.id, 'Supervisor(a) Senior de Operaciones Mina', 'titulo',
       'Supervisor(a) Senior de Operaciones Mina',
       'Supervisor(a) Senior de Operaciones Mina',
       'confirmado_cliente', 'vigencia_pendiente', 1, 0
FROM fuentes f
WHERE f.enlace_o_documento = 'https://careers.mmg.com/jobs/supervisor-a-senior-de-operaciones-mina-las-bambas-mine-apurimac-peru-43fafb3c-a20d-4c07-b869-d520f4027ced'
  AND NOT EXISTS (
      SELECT 1 FROM afirmaciones a
      WHERE a.fuente_id = f.id
        AND a.sujeto = 'Supervisor(a) Senior de Operaciones Mina'
        AND a.atributo = 'titulo'
        AND a.es_historico = 0
  );

INSERT INTO afirmaciones
    (fuente_id, sujeto, atributo, valor, texto_literal, estado_evidencia, estado_vigencia, version, es_historico)
SELECT f.id, 'Técnico(a) Instrumentista III', 'titulo',
       'Técnico(a) Instrumentista III',
       'Técnico(a) Instrumentista III',
       'confirmado_cliente', 'vigencia_pendiente', 1, 0
FROM fuentes f
WHERE f.enlace_o_documento = 'https://careers.mmg.com/jobs/tecnico-a-instrumentista-iii-las-bambas-mine-apurimac-peru-350172e8-2c01-44bf-9bd2-1e17f3e7ac2f'
  AND NOT EXISTS (
      SELECT 1 FROM afirmaciones a
      WHERE a.fuente_id = f.id
        AND a.sujeto = 'Técnico(a) Instrumentista III'
        AND a.atributo = 'titulo'
        AND a.es_historico = 0
  );

INSERT INTO afirmaciones
    (fuente_id, sujeto, atributo, valor, texto_literal, estado_evidencia, estado_vigencia, version, es_historico)
SELECT f.id, 'Planificador(a) de Mantenimiento Mina', 'titulo',
       'Planificador(a) de Mantenimiento Mina',
       'Planificador(a) de Mantenimiento Mina',
       'confirmado_cliente', 'vigencia_pendiente', 1, 0
FROM fuentes f
WHERE f.enlace_o_documento = 'https://careers.mmg.com/jobs/planificador-a-de-mantenimiento-mina-las-bambas-mine-apurimac-peru-e307736e-ecb5-4236-b5bb-9ddf17588bd0'
  AND NOT EXISTS (
      SELECT 1 FROM afirmaciones a
      WHERE a.fuente_id = f.id
        AND a.sujeto = 'Planificador(a) de Mantenimiento Mina'
        AND a.atributo = 'titulo'
        AND a.es_historico = 0
  );
