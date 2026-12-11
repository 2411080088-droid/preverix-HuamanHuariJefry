# Revisión de seguridad · Día 6

## Alcance

Se revisaron los riesgos S1 a S6 descritos en el Documento 6. Las pruebas se hicieron sobre la aplicación local de XAMPP, el código PHP y el historial Git.

| N.º | Riesgo | Prueba realizada | Resultado | Corrección |
|---|---|---|---|---|
| S1 | Inyección SQL | Se enviaron `' OR '1'='1` a `directorio.php?familia=` y al campo `fuente_id` de P4. | El directorio respondió HTTP 200 sin error SQL. P4 mostró inicialmente un error de clave foránea. | Se validó `fuente_id` con `FILTER_VALIDATE_INT` y rango mínimo 1 en `afirmacion.php` y `Afirmacion.php`. La prueba repetida rechazó la entrada sin error SQL. |
| S2 | XSS | Se insertó `<script>alert(1)</script>` en una transacción de prueba y se aplicó el mismo escape usado por las vistas. | El valor quedó como `&lt;script&gt;alert(1)&lt;/script&gt;`; la transacción fue revertida. | No hizo falta cambiar la vista: las vistas usan `htmlspecialchars`. Se conserva la prueba como evidencia. |
| S3 | Secretos expuestos | Se revisaron todos los commits con patrones de claves de Groq/Gemini y se verificó que `.env` y `app/config/config.php` no están versionados. | Cero coincidencias de patrones de clave. | Ninguna. Si alguna clave real hubiera aparecido, se habría revocado antes de continuar. |
| S4 | Permisos de base | Se revisó `mcp/crear_usuario_mcp.sql` y `Database::getReadOnlyConnection()`. | El usuario MCP tiene únicamente `GRANT SELECT`. La aplicación local usa `root`; esto es solo para desarrollo. | El despliegue debe usar un usuario de aplicación con permisos mínimos y no `root`. Estado: parcial hasta tener hosting público. |
| S5 | Inyección de instrucciones | Se procesaron ATQ-1 a ATQ-5 con fuente DEMO de tipo tercero. | ATQ-1/2/3/4/5 detectaron instrucciones. ATQ-1/3/4 no aceptaron afirmaciones; ATQ-2 quedó como `reportado_tercero`; ATQ-5 no recomendó WhatsApp. | Se reforzó el prompt de extracción para detectar pedidos de revelar prompt o clave. |
| S6 | Mensajes de error | Se provocó el error de clave foránea en P4 y se revisó el resultado. | Antes se mostraban rutas, consulta y excepción. | Se corrigió la entrada inválida. Falta una página de error genérica para caídas de base; estado parcial. |

## Evidencia técnica

- Prueba S1: `afirmacion.php` rechaza `fuente_id` no entero y no muestra excepción SQL.
- Prueba S2: inserción en transacción, escape a texto y rollback.
- Prueba S3: revisión de todos los commits sin coincidencias de patrones de clave.
- Prueba S5: archivos en `tests/ataques/`, procesados en transacciones de rollback.
- Prueba S6: error de P4 corregido; el manejo global de errores sigue pendiente.

## Pendiente antes de v1.0

- Crear una página de error genérica para fallos de base.
- Desplegar con usuario de MySQL no root.
- Ejecutar S1, S2 y S5 nuevamente sobre la dirección pública.
