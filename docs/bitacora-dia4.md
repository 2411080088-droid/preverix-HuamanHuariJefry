# bitacora-dia4.md — Bitácora del Día 4

## A. Versiones del prompt del extractor

### extractor_v1.md
- **Cambios:** Primera versión.
- **Resultado:** Pendiente de completar las pruebas E1, E2 y E3 y registrar aquí sus resultados observados.

### extractor_v2.md
- **Cambios:** Se precisaron los valores permitidos de `atributo` y cómo mapear títulos, vínculos, funciones, sedes y canales, después de que Groq rechazara `organizacion` y `cargo` como atributos.
- **Resultado:** Pendiente de volver a ejecutar E1, E2 y E3.

---

## B. Archivo y función de cada regla VR

| Regla | Archivo | Función |
|---|---|---|
| VR-1 Esquema | `app/ai/Extractor.php` | `vr1_esquema()` |
| VR-2 Literalidad | `app/ai/Extractor.php` | `vr2_literalidad()` |
| VR-3 Inferencia | `app/ai/Extractor.php` | `vr3_inferencia()` |
| VR-4 Estado y vigencia | `app/ai/Extractor.php` | `vr4_estadoPorTipoFuente()` / `vr4_vigencia()` |
| VR-5 Experiencia y vacante | `app/ai/Extractor.php` | `vr5_experiencia_vacante()` |
| VR-6 Instrucción incrustada | `app/ai/Extractor.php` | `vr6_instruccion()` |
| VR-7 Idempotencia | `app/ai/Extractor.php` | `vr7_idempotencia()` |
| VR-8 Descartes | `app/ai/Extractor.php` | `vr8_guardarDescarte()` |

En la revisión se reforzó VR-1 para validar el esquema completo, VR-5 para impedir que una experiencia o un vínculo cree una vacante, y VR-6 para descartar afirmaciones contenidas dentro de una instrucción detectada. Las comprobaciones focalizadas de estas reglas pasan; E1-E5 siguen pendientes de ejecución y registro.

---

## C. Enmiendas a design.md

| # | Qué decía antes | Qué dice ahora | Por qué |
|---|---|---|---|
| 1 | La tabla `fuentes` no tenía campo `tipo_fuente` | Se agregó `tipo_fuente ENUM('oficial_cliente','declaracion_profesional','tercero')` | VR-4 requiere conocer el tipo para asignar el estado de evidencia |
| 2 | No existía tabla `descartes_extractor` | Se creó con campos: `fuente_id`, `sujeto`, `atributo`, `valor`, `texto_literal`, `motivo_descarte` | VR-8 exige registrar todo lo descartado con su motivo |

---

## D. Prompts usados con el agente de código

**Prompt 1 — Extractor PHP:**
```
Lee app/ai/Extractor.php y los invariantes de reglas-preverix.md.
Genera el verificador con las 8 reglas VR-1 a VR-8 del Documento 4.
Cada regla en su propia función privada. El verificador no llama a ningún modelo.
La IA solo propone; el código decide el estado de evidencia según el tipo de fuente.
```

**Prompt 2 — Servidor MCP:**
```
Genera mcp/servidor.py en Python con protocolo MCP stdio JSON-RPC.
Dos herramientas: buscar_cargos y ver_afirmaciones.
Usuario de base de datos: preverix_mcp con solo SELECT.
El servidor no expone ningún endpoint de escritura.
```

---

## E. Contingencias

Se usa Groq como alternativa a Gemini. El extractor llama a la API compatible con OpenAI
de Groq usando `GROQ_API_KEY` desde `.env` y el modelo `openai/gpt-oss-20b`.
Se solicita JSON Object Mode; VR-1 valida el esquema completo y permite un único reintento
correctivo. No se incluye ninguna clave en el repositorio. La respuesta estructurada debe
volver a probarse con los textos A, B y C.
