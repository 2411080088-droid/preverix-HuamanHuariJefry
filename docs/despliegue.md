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

## Despliegue en Render

El Blueprint está en `render.yaml` y usa `Dockerfile` para publicar la aplicación PHP.

1. En Render, crea un Blueprint desde el repositorio y deja `render.yaml` como **Render Blueprint Path**.
2. Proporciona las variables `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` de una base de datos MySQL externa. Render no crea una base MySQL con este Blueprint.
3. Usa `DB_PORT` si tu proveedor no usa el puerto `3306`. Si no tienes un usuario de solo lectura, `DB_READ_USER` y `DB_READ_PASS` pueden quedar vacíos y se usarán las credenciales principales.
4. Importa en esa base `database/schema.sql`, `database/seed.sql`, `database/migration_dia4.sql` y `database/migration_dia5.sql`, en ese orden.
5. Define `GEMINI_API_KEY` si vas a usar las funciones de IA.

La configuración local `app/config/config.php` se excluye de la imagen; el contenedor genera su configuración a partir de las variables de entorno y mantiene los valores locales como fallback.

## Evidencia

- `README.md`: instalación local.
- `mcp/crear_usuario_mcp.sql`: usuario MCP solo lectura.
- `app/config/config.example.php`: configuración sin secretos reales.
- `docs/seguridad.md`: revisión S4.
