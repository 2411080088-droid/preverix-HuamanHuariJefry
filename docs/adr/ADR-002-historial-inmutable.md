# ADR-002 — Implementación del historial sin sobrescritura (INV-6)

**Fecha:** 2026-12-05  
**Estado:** Aceptado  
**Autor:** Grupo Office

---

## Contexto

INV-6 establece que una corrección no sobrescribe el dato anterior: crea una nueva versión y la anterior pasa a histórico. Esto aplica principalmente a la tabla `afirmaciones` y a la tabla `vinculos`. Existen varias estrategias para implementar este patrón dentro de MySQL sin usar un motor externo.

El reto no permite frameworks de ORM ni librerías de versionado; la lógica debe estar en PHP puro sobre PDO.

---

## Decisión

**Se usa el patrón de filas versionadas en la misma tabla con los campos `version` (INT) y `es_historico` (TINYINT / BOOLEAN).**

- Cuando se crea una afirmación, se inserta con `version = 1` y `es_historico = 0`.
- Cuando se corrige una afirmación existente, el método `Afirmacion::corregir()` ejecuta dos operaciones en una misma transacción:
  1. `UPDATE afirmaciones SET es_historico = 1 WHERE id = ?` (marca la fila actual como histórico).
  2. `INSERT INTO afirmaciones (..., version, es_historico) VALUES (..., version_anterior + 1, 0)` (crea la nueva versión).
- Las consultas del directorio y del agente filtran siempre con `WHERE es_historico = 0` para ver solo la versión vigente.
- Para auditoría, se puede consultar `WHERE es_historico = 1` y ordenar por `version` para ver el historial completo.

La misma lógica aplica a `vinculos`.

---

## Alternativas descartadas

| Alternativa | Razón del descarte |
|---|---|
| **Tabla separada `afirmaciones_historial`** | Duplica la estructura de la tabla principal. Requiere mantener dos DDL sincronizados. No aporta ventaja real frente al flag `es_historico` para un PMV de esta escala. |
| **Sobrescritura con campo `fecha_modificacion`** | Viola directamente INV-6: el dato original se pierde. Descartado sin análisis adicional. |
| **Sistema de eventos / event sourcing** | Apropiado para sistemas distribuidos a gran escala. Excede ampliamente la complejidad justificada para un PMV en PHP + MySQL sin frameworks. |

---

## Consecuencias

- **Positivas:** toda la historia de un dato queda en la misma tabla, fácil de consultar con SQL estándar. La lógica de versión es explícita y auditable sin herramientas externas.
- **Negativas:** la tabla `afirmaciones` crece con el tiempo porque las filas históricas no se eliminan. Para el volumen del PMV (cientos de filas, no millones) esto no representa un problema de rendimiento.
- **Impacto en requisitos:** R-15 depende directamente de esta decisión. R-16 se beneficia porque las afirmaciones con `vigencia_pendiente` también quedan versionadas.
- **Impacto en el directorio:** todos los SELECT del directorio deben incluir `WHERE es_historico = 0`; si se omite, aparecerán filas duplicadas. Se debe documentar como convención en `structure.md`.
