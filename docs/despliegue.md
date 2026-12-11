# Despliegue · Día 6

## Estado actual

- Opción usada: XAMPP local.
- Dirección local: `http://localhost/preverix/`.
- Base: `preverix_db` con datos DEMO.
- Servidor MCP: local, usuario `preverix_mcp` con `SELECT`.
- n8n: local; el flujo puede quedar fuera de la dirección pública.

## Pasos realizados

1. Copiar el proyecto a `C:\xampp\htdocs\preverix\`.
2. Activar Apache y MySQL.
3. Importar `database/schema.sql`, `database/seed.sql` y las migraciones Día 4/Día 5.
4. Configurar `app/config/config.php` desde `config.example.php`.
5. Configurar claves en `.env`, fuera del repositorio.
6. Verificar las ocho páginas por HTTP y el recorrido P1–P7.

## Problemas encontrados

- No hay dirección pública configurada en este entorno.
- `ngrok` no está instalado.
- La aplicación local usa `root`; solo es válido para desarrollo.

## Requisitos para publicación

- Crear usuario de MySQL de aplicación con permisos mínimos.
- Configurar una dirección pública mediante hosting PHP/MySQL o ngrok.
- Repetir F4 desde incógnito y verificar datos DEMO.
- Confirmar que ninguna clave está en el repositorio.

## Evidencia

- `README.md`: instalación local.
- `mcp/crear_usuario_mcp.sql`: usuario MCP solo lectura.
- `app/config/config.example.php`: configuración sin secretos reales.
- `docs/seguridad.md`: revisión S4.
