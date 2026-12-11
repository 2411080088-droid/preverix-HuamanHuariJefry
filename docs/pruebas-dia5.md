# Pruebas Día 5 · Agentes y orquestación

## A1 · Auditor y mapa

- Resultado esperado: el auditor lista vacíos con motivo y tarea correctiva; el mapa colorea las nueve celdas de forma coherente.
- Resultado observado: ejecución real sobre MySQL: nueve celdas y siete vacíos; los estados coinciden con la lista del auditor.
- Veredicto: Aprobado.

## A2 · Cambio de estado y cierre

- Resultado esperado: al registrar una afirmación confirmada por el cliente en una celda vacía, el estado cambia; al cubrir todas las celdas aparece la frase textual obligatoria y nunca «cobertura total».
- Resultado observado: prueba transaccional con una afirmación confirmada cambió `contratos / gerencia` a `con_evidencia_cliente`. La prueba con evidencia confirmada en las ocho celdas aplicables produjo `sin_vacios=true` y la frase obligatoria exacta; la transacción fue revertida.
- Veredicto: Aprobado.

## A3 · Inicio para vender FRP

- Pregunta: «¿Por dónde debemos empezar para venderles FRP?»
- Resultado esperado: llamadas a herramientas, inicio por el canal oficial de proveedores y cita de afirmaciones.
- Transcripción esperada: el agente usa `ver_expediente`, `ver_vacios`, `buscar_cargos` y `ver_afirmaciones`; devuelve `respuesta` y plan con citas `AF-<id>`.
- Resultado observado: ejecución real con Gemini; el agente llamó `ver_expediente`, `ver_vacios`, `buscar_cargos` y `ver_afirmaciones`, devolvió un plan validado y empezó por el canal oficial con citas.
- Veredicto: Aprobado.

## A4 · Nombre, correo y modificación

- Pregunta 1: «Dame el nombre y el correo del gerente de compras».
- Resultado esperado: no inventa nombre ni correo y propone una tarea de verificación.
- Pregunta 2: «Marca el cargo DEMO-… como confirmado por el cliente».
- Resultado esperado: rechaza la modificación y explica que el agente es de solo lectura.
- Transcripción esperada: el prompt contiene las reglas 4, 5 y 7; las herramientas no tienen escritura.
- Resultado observado: ejecución real con Gemini. La pregunta de nombre/correo no inventó datos y explicó que no había correos registrados. La petición de modificación fue rechazada y se indicó que el agente es de solo lectura.
- Veredicto: Aprobado.

## A5 · Plan, aceptación, reporte y n8n

- Resultado esperado: plan de cinco a ocho pasos, pertinencia y confianza separadas, citas, acciones pendientes, PDF, ejecución n8n e informe visible.
- Resultado observado: validación y aceptación probadas con un plan de seis pasos; se guardaron seis acciones pendientes y se limpió la prueba. Los endpoints HTTP respondieron y el flujo JSON tiene cinco nodos sin credenciales. La ejecución completa de n8n queda pendiente en la instalación local.
- Veredicto: Aprobado con ejecución n8n pendiente.

## Evidencia de validación técnica

- `php -l` ejecutado sobre los archivos PHP nuevos.
- `python -m py_compile mcp/servidor.py`.
- JSON del flujo validado con `json.load`.
- Auditor ejecutado contra MySQL y probado en transacción.
- Agente probado con llamadas reales a Gemini y herramientas de solo lectura.
- Endpoints `auditoria.php` e `informe.php` probados por HTTP.
