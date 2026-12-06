# structure.md — Estructura de carpetas y convenciones

## Árbol del repositorio

```
preverix-equipoOffice/
├─ README.md
├─ .gitignore
├─ .env.example                  ← plantilla de variables; sin valores reales
├─ .kiro/
│  ├─ steering/
│  │  ├─ product.md
│  │  ├─ tech.md
│  │  ├─ structure.md
│  │  └─ reglas-preverix.md
│  └─ specs/preverix-pmv/
│     ├─ requirements.md
│     ├─ design.md
│     └─ tasks.md
├─ docs/
│  ├─ D0.pdf
│  ├─ validacion.md
│  └─ adr/
│     ├─ ADR-001-fuente-afirmacion.md
│     └─ ADR-002-historial-inmutable.md
├─ src/
│  ├─ config/
│  │  └─ db.php                  ← conexión PDO
│  ├─ models/                    ← clases PHP por entidad
│  ├─ controllers/               ← lógica de negocio
│  ├─ views/                     ← plantillas HTML/PHP
│  ├─ api/                       ← endpoints JSON para el frontend
│  ├─ ai/
│  │  ├─ extractor.php           ← llama a Gemini y valida el JSON
│  │  └─ gemini_schema.json      ← esquema cerrado de salida
│  └─ mcp/
│     └─ server.py               ← servidor MCP de solo lectura
├─ n8n/
│  └─ flujo-agente-r01.json      ← exportación del flujo n8n
├─ sql/
│  ├─ schema.sql                 ← DDL completo
│  └─ seeds/
│     └─ demo_data.sql           ← datos DEMO- para pruebas
└─ tests/
   └─ ...
```

## Convenciones de nombres

### Archivos y carpetas
- Carpetas: `kebab-case` en minúsculas.
- Archivos PHP: `PascalCase` para clases (`Expediente.php`), `kebab-case` para vistas (`ficha-detalle.php`).
- Archivos JS/CSS: `kebab-case`.
- Archivos SQL: `snake_case`.

### Tablas MySQL
- Nombres en `snake_case` plural: `afirmaciones`, `cargos`, `fuentes`.
- Clave primaria: `id` (INT AUTO_INCREMENT).
- Claves foráneas: `{tabla_referenciada}_id` (ej. `fuente_id`).
- Fechas: tipo `DATE`; timestamps de auditoría: `DATETIME`.

### Campos importantes
| Campo | Tabla | Regla |
|---|---|---|
| `titulo_original` | `cargos` | Texto exacto de la fuente, sin modificar |
| `idioma_original` | `cargos` | Código ISO 639-1 (`es`, `en`) |
| `traduccion` | `cargos` | Puede ser NULL si el idioma original es español |
| `fecha_dato` | `fuentes` | Nullable — fecha que consta en el documento |
| `fecha_consulta` | `fuentes` | NOT NULL — fecha en que se accedió al documento |
| `estado_evidencia` | `afirmaciones` | ENUM de 7 valores (ver reglas-preverix.md) |
| `estado_vigencia` | `afirmaciones` | ENUM: `vigente_con_evidencia`, `vigencia_pendiente`, `historico` |
| `version` | `afirmaciones` | INT — se incrementa; el anterior pasa a `es_historico = 1` |
| `codigo_persona` | `personas` | Debe empezar por `DEMO-` si la persona es simulada |

### Identificadores de requisitos y tareas
- Requisitos: `R-NN` (ej. `R-01`).
- Tareas: `T-NN` (ej. `T-01`).
- ADR: `ADR-NNN-tema` (ej. `ADR-001-fuente-afirmacion`).
- Invariantes: `INV-N` (ej. `INV-1`).
