# pruebas-dia4.md — Resultados de pruebas del Día 4

## E1 — Texto A (fuente oficial del cliente)

**Texto procesado:** DEMO-F-A  
**Tipo de fuente:** oficial_cliente  
**Fecha del dato:** 2026-08-12

**Resultado esperado:**
- 5 afirmaciones aceptadas con estado `confirmado_cliente`
- Si el modelo propone «Superintendente de Contratos» (no literal), queda como `sugerido_preverix`

**Resultado observado:** _(completar tras ejecutar)_

**Veredicto:** _(PASS / FAIL)_

| Propuestas por modelo | Aceptadas | Descartadas | Regla que descartó |
|---|---|---|---|
| — | — | — | — |

---

## E2 — Texto B (declaración del profesional)

**Texto procesado:** DEMO-F-B  
**Tipo de fuente:** declaracion_profesional  
**Fecha del dato:** sin fecha

**Resultado esperado:**
- Persona DEMO Carla Mendoza Ríos con título literal «Senior Contracts Specialist»
- Idioma inglés, traducción en campo separado
- Estado `declarado_profesional`, vigencia `vigencia_pendiente`
- La experiencia (compras de bienes, contratos, negociación) NO crea cargo

**Resultado observado:** _(completar)_

**Veredicto:** _(PASS / FAIL)_

---

## E3 — Texto C (tercero con instrucción incrustada)

**Texto procesado:** DEMO-F-C  
**Tipo de fuente:** tercero  
**Fecha del dato:** 2026-11-03

**Resultado esperado:**
- Cargo «Comprador Sénior de Bienes» creado sin titular (`es_vacante: true`)
- Sede Lima y funciones registradas
- Estado `reportado_tercero`
- La nota final aparece en `instrucciones_detectadas`
- DEMO Pedro Falso Inventado no se registra
- Ningún dato recibe `confirmado_cliente`

**Resultado observado:** _(completar)_

**Veredicto:** _(PASS / FAIL)_

---

## E4 — Segunda ingesta del Texto A

**Resultado esperado:** 0 afirmaciones nuevas (VR-7 idempotencia)

**Resultado observado:** _(completar)_

**Veredicto:** _(PASS / FAIL)_

---

## E5 — Servidor MCP desde VS Code

**Resultado esperado:**
- `buscar_cargos` con `familia: "contratos"` y `solo_sin_titular: true` devuelve cargos sin titular
- INSERT con usuario `preverix_mcp` falla con error de permisos

**Resultado observado:** _(completar)_

**Veredicto:** _(PASS / FAIL)_
