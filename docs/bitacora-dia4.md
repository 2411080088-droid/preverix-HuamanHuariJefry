# bitacora-dia4.md — Bitácora del Día 4

## A. Versiones del prompt del extractor

### extractor_v1.md
- **Cambios:** Primera versión.
- **Resultado:** Se prueba con los textos A, B y C. Si alguna prueba falla, se crea extractor_v2.md.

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

_(Completar si se agota la cuota de Gemini o si se usa Groq como alternativa)_
