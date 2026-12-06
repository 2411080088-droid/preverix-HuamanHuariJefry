# validacion.md — Trazabilidad y validación crítica

---

## A. Del D0 a la especificación

Tabla de trazabilidad entre los ocho requisitos del D0 (Día 1) y los identificadores en `requirements.md`.

| ID en D0 | Enunciado resumido del D0 | ID en requirements.md | Cambios al incorporar |
|---|---|---|---|
| REQ-01 | Afirmación sin fuente → rechazo con motivo | **R-01** | Se agregó el criterio de registro en `bitacora_errores`. |
| REQ-02 | Texto fuente con instrucciones → extractor las ignora | **R-09** | Se especificó el mecanismo de delimitadores `<source_text>`. |
| REQ-03 | Fallo de API → resultado parcial con causa | **R-10** | Se agregó el criterio de registro en `bitacora_errores` con timestamp. |
| REQ-04 | Dos fuentes del mismo dominio → impide estado «corroborado» | **R-05** | Se precisó el criterio de «mismo dominio raíz». |
| REQ-05 | Recomendaciones del agente → etiqueta «Sugerido por PREVERIX» | **R-07** | Se agregó criterio de estilo visual diferenciado en el directorio. |
| REQ-06 | Fuente guardada → dos fechas independientes | **R-02** | Se precisó que `fecha_dato` es nullable y `fecha_consulta` es NOT NULL. |
| REQ-07 | Persona simulada → prefijo DEMO- obligatorio | **R-04** | Se precisó que la validación ocurre en la capa de aplicación (PHP). |
| REQ-08 | Auditor ejecutado → 9 celdas comparadas, vacíos listados | **R-11** | Se mantiene el criterio comprobable (3 cubiertas → 6 vacíos). |

---

## B. Trazabilidad de invariantes

Tabla de los ocho invariantes con el requisito que los cubre y el elemento de `design.md` que los hace cumplir.

| Invariante | Requisito que lo cubre | Elemento en design.md |
|---|---|---|
| **INV-1** Una afirmación sin fuente no se guarda. | R-01 | Tabla AFIRMACION: `fuente_id NOT NULL`; restricción documentada en «Restricciones obligatorias por entidad». |
| **INV-2** Título del cargo tal como aparece en la fuente; idioma y traducción en campos separados. | R-08 | Tabla CARGO: campos `titulo_original`, `idioma_original`, `traduccion` separados en el ER. |
| **INV-3** Cargo, persona y vínculo son entidades distintas. | R-06 | Entidades CARGO, PERSONA y VINCULO definidas por separado en el ER; `cargo_id` nullable en VINCULO. |
| **INV-4** Fuente con `fecha_consulta` obligatoria y `fecha_dato` opcional. | R-02 | Tabla FUENTE: `fecha_dato` nullable, `fecha_consulta NOT NULL` en el ER y en restricciones. |
| **INV-5** Toda afirmación lleva estado de evidencia y de vigencia; «Sugerido por PREVERIX» se muestra distinto. | R-07 | Tabla AFIRMACION: campos `estado_evidencia` (ENUM 7 valores) y `estado_vigencia` (ENUM 3 valores). Pantalla 2 y Pantalla 6 con estilo diferenciado. |
| **INV-6** Corrección crea nueva versión; la anterior pasa a histórico. | R-15 | Tabla AFIRMACION: campos `version` y `es_historico`. Lógica documentada en ADR-002. |
| **INV-7** Texto de una fuente se trata como dato; instrucciones no se obedecen. | R-09 | Contrato del Extractor: nota sobre delimitadores `<source_text>` y omisión de instrucciones. |
| **INV-8** Persona simulada con identificador `DEMO-`; sin campos correo ni teléfono. | R-04 | Tabla PERSONA: campo `codigo_persona`, restricción CHECK, ausencia de `correo` y `telefono` documentada en restricciones. |

---

## C. Cinco correcciones aplicadas durante la especificación

| # | Qué generó la herramienta | Por qué era incorrecto o insuficiente | Cómo quedó |
|---|---|---|---|
| 1 | El primer borrador de `design.md` incluía una entidad «Contacto» con campos `correo` y `telefono`. | Viola INV-8 y la regla de datos del reto (sección 2.8): no se registran correos ni teléfonos personales. | Se eliminó la entidad «Contacto». Los datos de persona se limitan a `codigo_persona`, `nombre_ficticio` y `es_simulada`. |
| 2 | `requirements.md` inicial incluía un requisito sobre notificaciones por correo al ejecutivo cuando hay nuevas evidencias. | Está fuera del alcance del PMV (sección C del D0 excluye envío automático de mensajes). | Se eliminó el requisito y se documentó la exclusión. |
| 3 | El modelo ER inicial fusionaba `Cargo` y `Vínculo` en una sola tabla `cargo_persona` con columna de texto para el nombre. | Viola INV-3: cargo y persona deben ser entidades separadas. Una tabla fusionada impide cargos sin titular. | Se separaron en tres entidades: CARGO, PERSONA y VINCULO, con `cargo_id` nullable en VINCULO. |
| 4 | El diagrama C4 de contenedores inicial no incluía el servidor MCP como contenedor independiente; lo mostraba como una función interna de n8n. | El Documento 2 (sección 3.1) exige el servidor MCP como contenedor explícito en Python, separado de n8n. | Se agregó el contenedor MCP con su relación de solo lectura hacia la base de datos. |
| 5 | `tasks.md` inicial no incluía la validación de `codigo_persona` con prefijo `DEMO-` en el modelo PHP. | Sin esa tarea, INV-8 solo quedaría en el DDL pero no en la capa de aplicación, dejando un punto de fallo. | Se agregó explícitamente en T-06: «El modelo de Persona debe validar el prefijo DEMO- antes de guardar». |

---

## D. Registro de uso de IA

### Herramienta: Kiro (agente de código en el IDE)

**Prompt principal para abrir la especificación:**

```
Crea la especificación «preverix-pmv» siguiendo los archivos de steering.
El producto es PREVERIX, un motor de inteligencia comercial B2B que convierte
la oferta de un proveedor de FRP/PRFV y el cliente objetivo (Minera Las Bambas)
en un expediente vivo con cargos verificados, rutas R00 y R01, y un plan de
primera cotización.

Alcance: únicamente estos seis componentes: ficha de expediente, base de
evidencias, directorio y mapa, extractor con IA, auditor de vacíos, agente
estratega.

Fuera de alcance: búsqueda masiva en internet, extracción de redes sociales,
generación y envío de correos, gestión multi-cliente, pagos.

Requisitos de partida (conservar con su identificador):
REQ-01 a REQ-08 del D0 (ver docs/D0.pdf).

Los ocho invariantes de reglas-preverix.md son obligatorios: cada uno debe
quedar cubierto por al menos un criterio de aceptación.

Redacta en español. No propongas tecnologías distintas de las de tech.md.
```

**Prompts secundarios utilizados:**

- «Revisa que el modelo ER tenga las nueve entidades exigidas por el Documento 2 sección 5.2 y que ninguna fusione cargo con persona.»
- «Verifica que los contratos JSON del Extractor, Auditor y Agente estratega cumplan los campos mínimos de la tabla de la sección 5.3 del Documento 2.»
- «Genera dos ADR sobre: (1) dónde se hace cumplir INV-1 y (2) cómo se implementa el historial sin sobrescritura de INV-6. Incluye alternativas descartadas.»
