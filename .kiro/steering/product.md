# product.md — Qué es PREVERIX

## Definición del producto

PREVERIX es un motor de inteligencia comercial B2B que ayuda a una empresa proveedora a entender a un cliente corporativo y a conseguir su primera solicitud de cotización (RFQ). Convierte dos datos de entrada —lo que el proveedor vende y el cliente al que quiere venderle— en un expediente vivo: un mapa de cargos y funciones respaldado por evidencia, una ruta de ingreso y acciones concretas. Su lema es **«Mejor prever que corregir»**.

## Usuario del sistema

El usuario es el **ejecutivo comercial o analista B2B** de la empresa proveedora. Es quien ingresa textos fuente, revisa el directorio de cargos, ejecuta el auditor y consulta al agente estratega para planificar la ruta R01.

## Escenario del reto

| Campo | Valor |
|---|---|
| Proveedor | Empresa de productos FRP/PRFV (rejillas, plataformas, tuberías) |
| Cliente objetivo | Minera Las Bambas (Perú), corporativo y operaciones |
| Relación actual | Nunca le ha vendido |
| Rutas | R00: conocer la organización · R01: conseguir la primera cotización |

## Seis componentes del PMV

| # | Componente | Versión mínima comprometida |
|---|---|---|
| 1 | **Ficha de expediente** | Formulario y vista de detalle para registrar cliente, oferta FRP/PRFV, ruta (R00/R01), hitos y decisiones del caso en MySQL. |
| 2 | **Base de evidencias** | Modelo relacional que separa empresa, sede, cargo, persona (prefijo DEMO-), vínculo, afirmación y fuente con doble fecha. |
| 3 | **Directorio y mapa** | Tabla y vista jerárquica de cargos y canales mostrando estado de evidencia (7 estados) y estado de vigencia (3 estados). |
| 4 | **Extractor con IA** | Módulo con API de Gemini que recibe texto fuente manual y devuelve afirmaciones atómicas en JSON validado por esquema. |
| 5 | **Auditor** | Proceso que compara las 9 celdas de la matriz de investigación con las evidencias guardadas y lista los vacíos sin cubrir. |
| 6 | **Agente estratega** | Agente con servidor MCP de solo lectura y flujo n8n que genera el plan de acción R01 y exporta el reporte final. |

## Lo que queda fuera del PMV

| Excluido | Razón |
|---|---|
| Gestión multi-cliente o carteras simultáneas | El reto evalúa un único escenario; el tiempo disponible es seis días. |
| Extracción de perfiles de redes sociales o datos personales | Prohibido por la Ley N.° 29733 y la regla de minimización del reto. |
| Organigrama gráfico interactivo complejo | Una vista tabular estructurada garantiza claridad y auditoría directa dentro del plazo del PMV. |
| Rastreo web automatizado (scraping masivo) | Excluido explícitamente por las reglas del caso y el control de presupuesto de tokens. |
| Búsqueda automática correctiva de vacíos en tiempo real | El motor debe declarar hallazgos parciales sin inventar ni forzar resultados. |
| Redacción y envío automático de correos o mensajes | Prohibido por las reglas éticas del caso y fuera del alcance funcional. |
| Búsqueda masiva en internet | Fuera del alcance del PMV según el Documento 1, sección 2.7. |
| Cuentas de varios clientes | Fuera del alcance del PMV. |
| Pagos | Fuera del alcance del PMV. |
