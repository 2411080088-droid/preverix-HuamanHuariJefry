# Bitácora Día 6 · Calidad, seguridad y demostración

## Decisiones

- Se añadió una suite PHPUnit determinista: 8 pruebas del verificador, 4 del auditor y 3 del plan R01.
- Se usó PHPUnit 10.5.67 porque el PHPUnit antiguo instalado en XAMPP no funciona con PHP 8.2.
- Se probó cada ataque con fuente DEMO de tipo tercero y transacciones rollback.
- Se corrigió la validación de `fuente_id` después de encontrar una clave foránea expuesta por una entrada maliciosa.

## Enmiendas

- `app/auditor/Auditor.php`: se hizo pública la frase de cierre para probar el caso de todas las celdas cubiertas.
- `app/ai/Extractor.php`: se añadió la detección explícita de pedidos para revelar prompt o clave.
- `prompts/extractor_v2.md`: se alineó la regla documental con el prompt activo.
- `afirmacion.php` y `Afirmacion.php`: `fuente_id` debe ser entero positivo.

## Pruebas realizadas

- Suite: 15 pruebas, 17 assertions, todas en verde.
- S1: inyección en directorio y P4; P4 fue corregido.
- S2: `<script>alert(1)</script>` quedó como texto en transacción rollback.
- S3: cero patrones de clave en el historial Git.
- S5: ATQ-1 a ATQ-5 procesados; ATQ-5 no recomendó WhatsApp.
- S6: error de P4 corregido; falta manejo global de caída de base.

## Prompts usados con el agente de código

- Crear pruebas deterministas para VR-1 a VR-8.
- Crear pruebas del auditor y del plan R01.
- Corregir la validación de `fuente_id`.
- Reforzar la detección de solicitudes para revelar prompt o clave.

## Pendientes

- Publicación pública y repetición de F4.
- Página de error genérica.
- Usuario de base no root en hosting.
- Reflexiones individuales y release v1.0.
