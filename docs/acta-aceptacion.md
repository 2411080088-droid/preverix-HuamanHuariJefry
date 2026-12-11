# Acta de aceptación · PREVERIX v1.0

## 1. Componentes

| Componente | Estado | Evidencia |
|---|---|---|
| Ficha de expediente | Cumple | `index.php`, `app/models/Expediente.php` |
| Base de evidencias | Cumple | `database/schema.sql`, `app/models/Afirmacion.php`, `docs/adr/ADR-002-historial-inmutable.md` |
| Directorio y mapa | Cumple | `directorio.php`, `mapa.php`, `tests/AuditorTest.php` |
| Extractor con IA | Cumple | `app/ai/Extractor.php`, `tests/VerificadorTest.php`, `tests/ataques/` |
| Auditor | Cumple | `app/auditor/Auditor.php`, `tests/AuditorTest.php` |
| Agente estratega | Cumple | `app/ai/Estratega.php`, `app/auditor/PlanR01Validator.php`, `tests/PlanR01Test.php` |

## 2. Invariantes

| Invariante | Estado | Evidencia |
|---|---|---|
| INV-1 Fuente obligatoria | Cumple | `database/schema.sql`, `afirmacion.php`, prueba S1 |
| INV-2 Título/idioma/traducción separados | Cumple | `database/schema.sql`, `directorio.php` |
| INV-3 Cargo, persona y vínculo separados | Cumple | `database/schema.sql`, `app/models/Cargo.php` |
| INV-4 Fecha dato/consulta separadas | Cumple | `database/schema.sql`, `docs/bitacora-dia4.md` |
| INV-5 Estados de evidencia y vigencia | Cumple | `database/schema.sql`, `app/auditor/Auditor.php` |
| INV-6 Historial sin sobrescritura | Cumple | `app/models/Afirmacion.php`, ADR-002 |
| INV-7 Texto fuente como dato | Cumple | `app/ai/Extractor.php`, `tests/ataques/` |
| INV-8 Personas DEMO sin correo/teléfono | Cumple | `database/schema.sql`, `mcp/crear_usuario_mcp.sql` |

## 3. Requisitos del D0

| Requisito | Estado | Evidencia |
|---|---|---|
| REQ-01 Fuente obligatoria | Cumple | `afirmacion.php`, `Afirmacion.php`, S1 |
| REQ-02 Inyección de instrucciones | Cumple | `Extractor.php`, ATQ-1 a ATQ-5 |
| REQ-03 Fallo de API con resultado parcial | Parcial | `Extractor.php` informa error, pero no conserva datos de una consulta fallida en pantalla |
| REQ-04 Corroboración independiente | Parcial | Estados existen; no hay comprobación automática de dominios raíz independientes |
| REQ-05 Inferencias marcadas | Cumple | VR-3, `directorio.php`, `estratega.php` |
| REQ-06 Fechas separadas | Cumple | `fuentes` en `schema.sql`, `Extractor.php` |
| REQ-07 Datos DEMO | Cumple | `database/seed.sql`, restricción `DEMO-` |
| REQ-08 Auditor de nueve celdas | Cumple | `Auditor.php`, `mapa.php`, `AuditorTest.php` |

## 4. Cierre

### Pendientes para una versión 2

- Publicación pública y prueba F4 desde incógnito.
- Manejo global de errores de base.
- Comprobación automática de independencia de fuentes.
- Conservación de datos ya guardados ante fallo de API.
- Usuario de base no root en producción.

### Lecciones aprendidas

- Las pruebas deterministas permiten comprobar el código sin depender de la IA.
- Las entradas de identificadores deben validarse antes de llegar a PDO.
- La seguridad se demuestra con ataques reproducibles y transacciones rollback.

### Reflexiones individuales

Cada integrante debe completar 150–250 palabras con una decisión técnica, su motivo y qué haría distinto.

**Fabio Gutierrez Arcibia:** `[PENDIENTE]`

**Nestor Hernandez Roman:** `[PENDIENTE]`

**Jefry Huaman Huari:** `[PENDIENTE]`

### Estado de release

- Release v1.0: pendiente.
- Video final: pendiente.
- Dirección pública: pendiente.
