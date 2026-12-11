# Bitácora Día 5 · Agentes y orquestación

## Ruta elegida

- Ruta: A · Agente dentro de la aplicación.
- Motivo: el Día 4 ya tenía una llamada a IA estable en PHP y esta ruta permite mostrar las llamadas a herramientas, validar el JSON en código y aceptar el plan desde la aplicación.

## Versiones del prompt

- `prompts/estratega_v1.md`: propósito, versión, herramientas, salida, siete reglas y cambios.
- Cambio principal: obliga a citar `AF-<id>`, separa pertinencia de confianza y rechaza pedidos de escritura.
- Recuperación: `app/ai/Estratega.php` y `n8n/flujo_auditoria.json` se reconstruyeron después de que el corte de luz dejó ambos archivos con bytes NUL.
- Modelo activo: `gemini-3.5-flash-lite`, configurable con `GEMINI_MODEL`.

## Auditor y validación

- Archivo: `app/auditor/Auditor.php`.
- Función principal: `Auditor::auditar()`.
- Estados: `no_aplica`, `sin_evidencia`, `solo_sugerida`, `evidencia_parcial`, `con_evidencia_cliente`.
- Archivo: `app/auditor/PlanR01Validator.php`.
- Función principal: `PlanR01Validator::validar()`.
- Reglas: 5–8 pasos, citas existentes, confianza igual al estado de evidencia, seis hitos R01 y advertencia textual.
- La validación normaliza `es_verificacion` desde `confianza` antes de comprobar el plan.

## Enmiendas a design.md

- Se agrega el contrato de salida del auditor con `cobertura_total=false`.
- Se agrega el plan R01 con citas y separación pertinencia/confianza.
- Se agrega el endpoint de informes y la tabla `informes`.

## n8n

- Decisión: instalación local de n8n para alcanzar XAMPP sin ngrok.
- Archivo: `n8n/flujo_auditoria.json`.
- Endpoints: `app/api/auditoria.php` y `app/api/informe.php`.
- Credenciales: no se exportan; `GEMINI_API_KEY` se lee de la variable de entorno de n8n.

## Prompts usados con el agente de código

- Implementar auditor determinista de nueve celdas.
- Conectar Gemini con llamada a funciones y herramientas de solo lectura.
- Validar plan R01 antes de mostrarlo y guardar acciones solo al aceptar.
- Crear flujo n8n de cinco nodos sin credenciales.

## Archivos principales

- `mapa.php`
- `estratega.php`
- `reporte-r01.php`
- `app/api/auditoria.php`
- `app/api/informe.php`
- `mcp/servidor.py`
- `database/migration_dia5.sql`
- Validación técnica realizada: lint PHP, JSON del flujo, conexión MySQL, auditor sobre datos reales, pruebas transaccionales del cierre y aceptación, llamadas reales a Gemini y endpoints HTTP.
