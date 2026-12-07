# bitacora-dia3.md — Bitácora del Día 3

## A. Prompts principales

**Herramienta:** Kiro (agente de código en el IDE)

**Prompt 1 — Schema:**
```
Lee .kiro/specs/preverix-pmv/design.md y .kiro/steering/reglas-preverix.md.
Genera database/schema.sql para MySQL sobre XAMPP con las nueve entidades del diseño.
Haz cumplir en la base, con restricciones, los invariantes INV-1 a INV-6 e INV-8:
- INV-1: fuente_id NOT NULL + FK en afirmaciones
- INV-2: tres campos separados en cargos (titulo_original, idioma_original, traduccion)
- INV-3: tablas separadas para cargo, persona y vinculo; cargo_id nullable en vinculos; sin campo cargo en personas
- INV-4: fecha_consulta NOT NULL, fecha_dato nullable en fuentes
- INV-5: estado_evidencia ENUM(7 valores) y estado_vigencia ENUM(3 valores) en afirmaciones
- INV-6: campos version e es_historico en afirmaciones y vinculos
- INV-8: CHECK codigo_persona LIKE 'DEMO-%' cuando es_simulada=1; sin columnas correo ni telefono
No agregues tablas ni campos que no estén en el diseño.
```

**Prompt 2 — Seed:**
```
Genera database/seed.sql con los mínimos del Documento 3 sección 3.2:
1 organización real (Minera Las Bambas), 6 fuentes (3 reales con enlace oficial + 3 DEMO-),
10 cargos (3 familias x 3 niveles, 2 con título en inglés, 2 sin titular),
8 personas DEMO- (2 sin cargo), 8 vínculos (6 con cargo + 2 con cargo NULL),
1 expediente, 9 celdas de matriz, 25 afirmaciones cubriendo los 7 estados de evidencia
y los 3 de vigencia (1 afirmación con 2 versiones para prueba V4), 6 acciones en pendiente.
```

**Prompt 3 — Aplicación:**
```
Genera las 4 pantallas PHP (index.php, directorio.php, evidencia.php, afirmacion.php)
usando PDO con sentencias preparadas, sin frameworks, credenciales en config.php.
P1: ficha expediente con validación de campos obligatorios.
P2: directorio con filtros por familia y nivel; mostrar cargos sin titular y personas sin cargo.
P3: detalle con afirmaciones vigentes, título original e idioma separados, historial de versiones.
P4: registrar nueva afirmación (INV-1: rechazar sin fuente_id) y corregir existente (INV-6: nueva versión).
```

---

## B. Tres explicaciones de código

### Fragmento 1 — INV-1 en la base de datos (schema.sql)
```sql
fuente_id INT NOT NULL,
FOREIGN KEY (fuente_id) REFERENCES fuentes(id)
```
**Qué hace:** La columna `fuente_id` en `afirmaciones` tiene la restricción `NOT NULL` y una clave foránea hacia `fuentes(id)`. Esto significa que MySQL rechazará cualquier INSERT en `afirmaciones` que no incluya un `fuente_id` válido, independientemente de si la aplicación lo valida o no. Cumple **INV-1**: una afirmación sin fuente no se puede guardar ni desde PHP ni desde phpMyAdmin.

### Fragmento 2 — INV-6 en el modelo PHP (Afirmacion.php)
```php
$this->db->prepare('UPDATE afirmaciones SET es_historico=1 WHERE id=?')->execute([$id]);
// ... luego INSERT con version = version_anterior + 1
```
**Qué hace:** El método `corregir()` nunca hace UPDATE sobre el valor de una afirmación. Primero marca la fila existente como histórica (`es_historico=1`) y luego inserta una fila nueva con `version` incrementado. Ambas operaciones van dentro de una transacción para garantizar atomicidad. Cumple **INV-6**: una corrección no sobrescribe, crea una nueva versión.

### Fragmento 3 — INV-8 en la base de datos (schema.sql)
```sql
CONSTRAINT chk_demo_prefix
    CHECK (es_simulada = 0 OR codigo_persona LIKE 'DEMO-%')
```
**Qué hace:** Esta restricción CHECK a nivel de base de datos garantiza que toda persona marcada como simulada (`es_simulada=1`) tenga un `codigo_persona` que empiece por `DEMO-`. Si se intenta insertar una persona simulada con otro prefijo, MySQL rechaza el INSERT con error. Además, la tabla `personas` no tiene columnas `correo` ni `telefono`. Cumple **INV-8**.

---

## C. Estado de tareas

| Tarea | Estado | Nota |
|---|---|---|
| T-01 · Schema con 9 entidades | ✅ Completada | `database/schema.sql` |
| T-02 · Configuración PDO | ✅ Completada | `app/config/config.php` + `config.example.php` |
| T-03 · Datos semilla | ✅ Completada | `database/seed.sql` |
| T-04 · Modelo Expediente | ✅ Completada | `app/models/Expediente.php` |
| T-05 · Vista ficha expediente (P1) | ✅ Completada | `index.php` |
| T-06 · Modelos Cargo, Persona, Vínculo | ✅ Completada | `app/models/Cargo.php` |
| T-07 · Modelos Fuente y Afirmación | ✅ Completada | `app/models/Afirmacion.php` |
| T-08 · Endpoint validación | ✅ Completada | Integrado en `afirmacion.php` |
| T-09 · Vista directorio (P2) | ✅ Completada | `directorio.php` |
| T-10 · Integración Gemini | ⏳ Día 4 | Pendiente según roadmap |
| T-11 · Manejo fallos API | ⏳ Día 4 | Pendiente según roadmap |
| T-12 · Vista extractor | ⏳ Día 4 | Pendiente según roadmap |
| T-13 · Lógica auditor | ⏳ Día 5 | Pendiente según roadmap |
| T-14 · Vista auditor | ⏳ Día 5 | Pendiente según roadmap |
| T-15 · Servidor MCP | ⏳ Día 5 | Pendiente según roadmap |
| T-16 · Flujo n8n | ⏳ Día 5 | Pendiente según roadmap |
| T-17 · Vista plan R01 | ⏳ Día 5 | Pendiente según roadmap |

---

## D. Enmiendas al diseño

| # | Qué decía design.md | Qué dice ahora | Por qué |
|---|---|---|---|
| 1 | La tabla `personas` incluía campo `cargo` como texto | Se eliminó; el cargo se gestiona únicamente a través de la tabla `vinculos` | Cumplir INV-3: cargo y persona son entidades separadas |
| 2 | `celdas_matriz` no tenía campo `aplica` como TINYINT | Se agregó `aplica TINYINT(1)` | La matriz del D0 marca "No aplica" para usuario_tecnico × gerencia; necesitábamos modelarlo explícitamente |

---

## E. Fuentes oficiales usadas

| # | Enlace | Fecha de consulta | Dato tomado |
|---|---|---|---|
| 1 | https://www.lasbambas.com/menu-principal-innovacion-programa-de-transformacion-digital-en-mineria | 2026-12-06 | Existencia del Programa de Transformación Digital (DMX) — confirma estructura de gestión corporativa activa en Las Bambas |
| 2 | https://www.lasbambas.com/seccion-sostenibilidad-gestion-ambiental | 2026-12-06 | Gestión ambiental e hídrica — confirma operaciones activas en región Apurímac con estándares ICMM y casa matriz MMG |
| 3 | https://www.lasbambas.com/seccion-trabaja-con-nosotros-descubre | 2026-12-06 | Programa DESCUBRE de atracción de talento — confirma que Las Bambas recluta profesionales activamente con cinco rasgos culturales declarados |
