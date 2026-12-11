# Gobernanza y datos · PREVERIX

## A. Finalidad y usuarios

PREVERIX ayuda a un ejecutivo comercial o analista B2B a organizar evidencias sobre Minera Las Bambas, identificar cargos y canales, detectar vacíos y proponer un plan R01. Apoya decisiones de investigación; no garantiza ventas, no contacta a personas y no sustituye la validación humana.

## B. Datos personales

La versión DEMO guarda códigos ficticios con prefijo `DEMO-`, nombres ficticios y vínculos simulados. No guarda correo ni teléfono. Los datos reales exigirían definir finalidad, base legal o consentimiento según la Ley N.° 29733, minimizar campos, proteger accesos, establecer retención y atender derechos del titular.

## C. Uso responsable de la IA

Groq se usa en el extractor y Gemini en el agente. La IA propone afirmaciones o pasos; el código valida esquema, literalidad, estados, citas y reglas. La persona revisa el resultado antes de aceptar el plan. El resumen n8n también usa IA, pero el guardado se realiza por endpoints controlados.

## D. Matriz de riesgos

| Riesgo | Probabilidad | Impacto | Control |
|---|---|---|---|
| Alucinación | Media | Alto | Esquema VR-1, literalidad VR-2 y revisión humana. |
| Dato desactualizado | Media | Medio | Fecha de dato/consulta separadas y vigencia pendiente. |
| Inyección de instrucciones | Media | Alto | Texto delimitado, reporte de instrucciones y batería ATQ. |
| Sesgo por presencia pública | Media | Medio | Sugerido por PREVERIX, evidencia y vacíos visibles. |
| Dependencia de proveedor de IA | Media | Medio | Resultados locales y mensajes de error; el código sigue disponible. |

## E. Límites conocidos

El PMV usa datos DEMO, no verifica personas reales, no garantiza una RFQ y no tiene publicación pública vigente. El auditor no demuestra ausencia de otros cargos: solo informa las fuentes registradas. El extractor depende de API externa y el flujo n8n puede quedar local.
