# ADR-001 — Dónde se hace cumplir INV-1: afirmación sin fuente no se guarda

**Fecha:** 2026-12-05  
**Estado:** Aceptado  
**Autor:** Grupo Office

---

## Contexto

INV-1 establece que una afirmación sin fuente no se guarda. Esta regla puede hacerse cumplir en tres lugares distintos: en la base de datos (restricción NOT NULL a nivel de DDL), en la capa de aplicación (validación en PHP antes de ejecutar el INSERT), o en ambas. La decisión afecta la robustez, la claridad de los mensajes de error y la facilidad de mantenimiento.

El reto opera sobre XAMPP con MySQL y PHP; no hay un ORM intermedio que abstraiga las restricciones.

---

## Decisión

**Se hace cumplir INV-1 en ambas capas: base de datos y aplicación.**

- **Base de datos (MySQL):** la columna `fuente_id` en la tabla `afirmaciones` es `INT NOT NULL` y tiene una restricción de clave foránea hacia `fuentes(id)`. Cualquier INSERT sin `fuente_id` válido falla a nivel de motor.
- **Aplicación (PHP):** `Afirmacion::crear()` valida la presencia y existencia de `fuente_id` antes de ejecutar la consulta SQL. Si falta, retorna HTTP 400 con el mensaje «Afirmación rechazada: fuente_id ausente» y registra el evento en `bitacora_errores`.

---

## Alternativas descartadas

| Alternativa | Razón del descarte |
|---|---|
| **Solo en la base de datos** | MySQL retorna un mensaje de error técnico poco legible para el usuario. No permite registrar el motivo del rechazo en `bitacora_errores` ni retornar HTTP 400 desde la API. |
| **Solo en la aplicación** | Si alguien accede directamente a MySQL (por ejemplo desde phpMyAdmin durante el desarrollo), puede insertar afirmaciones sin fuente sin que INV-1 lo impida. La capa de datos quedaría desprotegida. |

---

## Consecuencias

- **Positivas:** doble barrera garantiza que INV-1 se cumpla independientemente de la capa desde la que se opere. Los mensajes de error son comprensibles para el usuario.
- **Negativas:** la validación se escribe dos veces (PHP + DDL); si se cambia el nombre de la columna, hay que actualizar ambos lugares. Riesgo bajo dado el tamaño del proyecto.
- **Impacto en requisitos:** R-01 y R-09 dependen directamente de esta decisión.
