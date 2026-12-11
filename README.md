# PREVERIX — PMV · Grupo Office

**Equipo:** Grupo Office  
**Integrantes:**
- Gutierrez Arcibia Fabio
- Hernandez Roman Nestor
- Huaman Huari Jefry

**Docente:** Dra. Amanda Durán Carhuamaca  
**Curso:** Inteligencia Artificial · VI ciclo · 2026-II  
**Universidad:** Universidad Nacional de Cañete (UNDC)

---

## Descripción del PMV

PREVERIX es un motor de inteligencia comercial B2B que convierte dos datos de entrada —lo que el proveedor vende y el cliente al que quiere venderle— en un expediente vivo. Para el caso del reto, el proveedor ofrece productos de plástico reforzado con fibra de vidrio (FRP/PRFV: rejillas, plataformas y tuberías) y el cliente objetivo es Minera Las Bambas (Perú). El PMV cubre las rutas R00 (conocer la organización) y R01 (conseguir la primera cotización), con un modelo relacional de evidencias, un extractor con IA, un auditor de vacíos y un agente estratega.

---

## Documentos del repositorio

| Archivo | Descripción |
|---|---|
| [docs/D0.pdf](docs/D0.pdf) | Documento base D0 del Día 1 (versión corregida) |
| [docs/validacion.md](docs/validacion.md) | Trazabilidad D0→requisitos, invariantes y correcciones a Kiro |
| [docs/adr/ADR-001-fuente-afirmacion.md](docs/adr/ADR-001-fuente-afirmacion.md) | ADR sobre dónde se hace cumplir INV-1 |
| [docs/adr/ADR-002-historial-inmutable.md](docs/adr/ADR-002-historial-inmutable.md) | ADR sobre implementación del historial sin sobrescritura (INV-6) |
| [.kiro/steering/product.md](.kiro/steering/product.md) | Qué es PREVERIX, usuario, componentes y alcance |
| [.kiro/steering/tech.md](.kiro/steering/tech.md) | Stack tecnológico obligatorio |
| [.kiro/steering/structure.md](.kiro/steering/structure.md) | Estructura de carpetas y convenciones de nombres |
| [.kiro/steering/reglas-preverix.md](.kiro/steering/reglas-preverix.md) | Reglas no negociables e invariantes de diseño |
| [.kiro/specs/preverix-pmv/requirements.md](.kiro/specs/preverix-pmv/requirements.md) | Requisitos del PMV (≥ 12 requisitos) |
| [.kiro/specs/preverix-pmv/design.md](.kiro/specs/preverix-pmv/design.md) | Arquitectura C4, modelo ER, contratos IA y pantallas |
| [.kiro/specs/preverix-pmv/tasks.md](.kiro/specs/preverix-pmv/tasks.md) | Lista de tareas de implementación |
| [docs/bitacora-dia3.md](docs/bitacora-dia3.md) | Bitácora del Día 3: prompts, explicaciones, tareas y fuentes |
| [docs/seguridad.md](docs/seguridad.md) | Revisión S1–S6 del Día 6 |
| [docs/gobernanza.md](docs/gobernanza.md) | Finalidad, datos, uso responsable de IA y riesgos |
| [docs/despliegue.md](docs/despliegue.md) | Estado del despliegue y pendientes públicos |
| [docs/acta-aceptacion.md](docs/acta-aceptacion.md) | Acta de aceptación de la versión v1.0 |
| [docs/bitacora-dia6.md](docs/bitacora-dia6.md) | Decisiones, enmiendas y pruebas del Día 6 |

---

## Instalación (Día 3)

### Requisitos
- XAMPP con Apache y MySQL activos

### Pasos

1. **Copiar la carpeta del proyecto a htdocs:**
   ```
   Copia toda esta carpeta a: C:\xampp\htdocs\preverix\
   ```

2. **Crear la base de datos:** Abre `http://localhost/phpmyadmin`, crea una base llamada `preverix_db`.

3. **Importar el schema:** En phpMyAdmin, selecciona `preverix_db` → pestaña SQL → importa `database/schema.sql`. Los scripts usan la base seleccionada; créala antes de importar.

4. **Importar los datos semilla:** Repite con `database/seed.sql`.

5. **Aplicar la migración del Día 4:** Ejecuta `database/migration_dia4.sql` una sola vez en phpMyAdmin; agrega el tipo de fuente y la tabla de descartes que necesita el extractor.

6. **Aplicar la migración del Día 5:** Ejecuta `database/migration_dia5.sql` para crear la tabla de informes.

7. **Configurar la conexión:** Copia `app/config/config.example.php` como `app/config/config.php`. Si tu MySQL tiene contraseña, edítala ahí.

8. **Aplicar los datos oficiales de la matriz:** Ejecuta `database/migration_matriz_roles_oficiales.sql` después de la migración del Día 5. Agrega cuatro vacantes publicadas por MMG para Las Bambas, con sus fuentes y sin crear titulares ficticios.

9. **Abrir la aplicación:** `http://localhost/preverix/`

## Día 5 · Agentes y orquestación

1. Aplica `database/migration_dia5.sql` para crear la tabla `informes`.
2. Configura `GEMINI_API_KEY` en `.env` para el agente y el flujo n8n.
3. Configura el usuario de solo lectura `preverix_mcp` si usarás el servidor MCP.
4. Abre `mapa.php` para el auditor y `estratega.php` para el agente R01.
5. Importa `n8n/flujo_auditoria.json` en n8n y define `GEMINI_API_KEY` como variable de entorno.

Los documentos del Día 5 están en `docs/pruebas-dia5.md`, `docs/bitacora-dia5.md` y `docs/reporte-r01.pdf`.

## Día 6 · Calidad, seguridad y demostración

- Ejecutar `php phpunit.phar tests` para correr las 15 pruebas deterministas.
- Los textos adversarios están en `tests/ataques/`.
- Los documentos de cierre están en `docs/seguridad.md`, `docs/gobernanza.md`, `docs/despliegue.md`, `docs/acta-aceptacion.md` y `docs/bitacora-dia6.md`.
