# tasks.md — Tareas de implementación del PMV PREVERIX

> Este archivo es el insumo del Día 3. Las tareas se ejecutan en orden. Ninguna tarea de un grupo puede iniciarse antes de que se complete el grupo anterior.

---

## Grupo 1 — Infraestructura base

### T-01 · Crear el esquema de base de datos
- Crear el archivo `sql/schema.sql` con el DDL completo de las nueve entidades definidas en `design.md`.
- Incluir restricciones: `fecha_consulta NOT NULL` en `fuentes`; `fuente_id NOT NULL` en `afirmaciones`; `estado_evidencia` y `estado_vigencia` como ENUM; `codigo_persona` con CHECK que valide prefijo `DEMO-` para simuladas.
- Ejecutar el script sobre XAMPP y verificar que no haya errores.
- **Requisitos cubiertos:** R-02, R-04, R-05, R-15.

### T-02 · Configurar la conexión PDO
- Crear `src/config/db.php` con la conexión PDO usando variables del archivo `.env`.
- Crear `.env.example` con las variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` sin valores reales.
- Verificar que `.env` está en `.gitignore`.
- **Requisitos cubiertos:** seguridad de credenciales.

### T-03 · Cargar datos de semilla DEMO-
- Crear `sql/seeds/demo_data.sql` con al menos:
  - 1 organización (Minera Las Bambas)
  - 3 cargos con títulos originales y traducciones
  - 3 personas simuladas con prefijo `DEMO-`
  - 2 vínculos
  - 2 fuentes (una con `fecha_dato` NULL)
  - 3 afirmaciones con distintos estados de evidencia y vigencia
- **Requisitos cubiertos:** R-04, R-16.

---

## Grupo 2 — Componente 1: Ficha de expediente

### T-04 · Modelo y controlador de Expediente
- Crear `src/models/Expediente.php` con métodos: `crear()`, `obtener()`, `actualizar()`.
- Crear `src/controllers/ExpedienteController.php`.
- **Requisitos cubiertos:** R-03.

### T-05 · Vista de ficha de expediente
- Crear `src/views/ficha-expediente.php` que muestre los nueve campos del expediente.
- Si no existe ficha, mostrar el formulario de creación.
- **Requisitos cubiertos:** R-03.

---

## Grupo 3 — Componente 2: Base de evidencias

### T-06 · Modelos de Cargo, Persona y Vínculo
- Crear `src/models/Cargo.php`, `src/models/Persona.php`, `src/models/Vinculo.php`.
- El modelo de Persona debe validar el prefijo `DEMO-` antes de guardar.
- El modelo de Vínculo debe implementar la lógica de versión + histórico antes de actualizar.
- **Requisitos cubiertos:** R-04, R-06.

### T-07 · Modelos de Fuente y Afirmación
- Crear `src/models/Fuente.php` y `src/models/Afirmacion.php`.
- `Fuente::crear()` debe rechazar registros sin `fecha_consulta`.
- `Afirmacion::crear()` debe rechazar registros sin `fuente_id`.
- `Afirmacion::corregir()` debe crear nueva versión y marcar la anterior como histórico.
- **Requisitos cubiertos:** R-01, R-02, R-15, R-16.

### T-08 · Endpoint de validación de afirmación
- Crear `src/api/afirmaciones.php` que exponga `POST /api/afirmaciones`.
- Validar que `fuente_id` y `fecha_consulta` existan; retornar HTTP 400 con mensaje si faltan.
- Validar que no se asigne `corroborado_independiente` a afirmaciones con fuentes del mismo dominio.
- **Requisitos cubiertos:** R-01, R-05.

---

## Grupo 4 — Componente 3: Directorio y mapa

### T-09 · Vista del directorio de cargos
- Crear `src/views/directorio.php` con tabla filtrable por familia funcional, nivel, estado de evidencia y estado de vigencia.
- Mostrar `titulo_original`, `idioma_original` y `traduccion` en columnas separadas.
- Resaltar visualmente las afirmaciones con estado `sugerido_preverix` y `vigencia_pendiente`.
- **Requisitos cubiertos:** R-07, R-08, R-16.

---

## Grupo 5 — Componente 4: Extractor con IA

### T-10 · Integración con la API de Gemini
- Crear `src/ai/extractor.php` que:
  1. Envuelva el texto fuente en delimitadores `<source_text>…</source_text>` antes de enviarlo.
  2. Llame a la API de Gemini con `response_mime_type: "application/json"` y el esquema cerrado definido en `src/ai/gemini_schema.json`.
  3. Valide la respuesta contra el esquema antes de procesarla.
- **Requisitos cubiertos:** R-09.

### T-11 · Manejo de fallos de la API
- Implementar bloque try/catch en `extractor.php` que:
  - En caso de fallo, registre el evento en `bitacora_errores` con timestamp y causa.
  - Retorne los datos ya guardados junto con el mensaje «Extractor no disponible: [causa]».
- **Requisitos cubiertos:** R-10.

### T-12 · Vista del extractor
- Crear `src/views/extractor.php` con formulario para seleccionar fuente existente y pegar texto.
- Mostrar las afirmaciones propuestas para revisión antes de guardar.
- **Requisitos cubiertos:** R-09, R-10.

---

## Grupo 6 — Componente 5: Auditor

### T-13 · Lógica del auditor
- Crear `src/controllers/AuditorController.php` que compare las 9 celdas de `celda_matriz` con las afirmaciones vigentes (`es_historico = 0` y `estado_vigencia = 'vigente_con_evidencia'`).
- Generar la lista de vacíos con motivo y tarea correctiva.
- Nunca incluir la frase «investigación completa» en la salida.
- **Requisitos cubiertos:** R-11, R-12.

### T-14 · Vista del auditor
- Crear `src/views/auditor.php` con la matriz 3×3 en colores y la lista de vacíos debajo.
- **Requisitos cubiertos:** R-11, R-12.

---

## Grupo 7 — Componente 6: Agente estratega

### T-15 · Servidor MCP de solo lectura
- Crear `src/mcp/server.py` que exponga las herramientas:
  - `obtener_expediente(expediente_id)` → datos de la ficha.
  - `listar_afirmaciones_vigentes(expediente_id)` → afirmaciones con `es_historico = 0`.
  - `listar_cargos(organizacion_id)` → cargos con estado de evidencia.
- Verificar que no exista ningún endpoint de escritura.
- **Requisitos cubiertos:** R-13, R-14.

### T-16 · Flujo n8n del agente estratega
- Crear el flujo `n8n/flujo-agente-r01.json` que:
  1. Se active por webhook.
  2. Consulte el servidor MCP para obtener expediente y afirmaciones vigentes.
  3. Llame a Gemini con el prompt del agente estratega.
  4. Valide que toda recomendación tenga `estado_sugerido: "sugerido_preverix"`.
  5. Guarde el plan R01 en la tabla `acciones`.
- **Requisitos cubiertos:** R-13, R-14.

### T-17 · Vista del plan R01
- Crear `src/views/plan-r01.php` que muestre los pasos con cargo, canal, pertinencia y confianza.
- Incluir botón de exportar a PDF y a JSON.
- Todas las recomendaciones deben mostrar la etiqueta «Sugerido por PREVERIX».
- **Requisitos cubiertos:** R-07, R-13, R-14.
