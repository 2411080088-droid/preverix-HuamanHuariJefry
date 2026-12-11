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

## Despliegue en InfinityFree

La aplicación web usa PHP y MySQL, por lo que puede alojarse en InfinityFree. El agente estratega llama a Gemini y el extractor llama a Groq desde PHP por HTTPS; InfinityFree permite conexiones salientes por el puerto 443. Esto es distinto del servidor MCP externo: InfinityFree Free bloquea el acceso automatizado entrante a la web y no ejecuta el servidor MCP de Python.

1. Crea una cuenta de hosting y una base MySQL en el panel de InfinityFree. Copia el host, nombre de base, usuario y contraseña que muestra el panel.
2. Sube los archivos de la aplicación a `htdocs` usando File Manager o FTP. No subas `.git`, `Dockerfile` ni necesitas `render.yaml`.
3. En el servidor, copia `app/config/config.example.php` como `app/config/config.php` y reemplaza los valores de `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` por los del panel. Usa el puerto que indique el proveedor; normalmente es `3306`. Este archivo está excluido de Git, así que hay que crearlo también en el hosting.
4. En phpMyAdmin, selecciona la base de datos que creaste en el panel y luego importa `database/schema.sql`, `database/seed.sql`, `database/migration_dia4.sql`, `database/migration_dia5.sql` y `database/migration_matriz_roles_oficiales.sql`, en ese orden. Los scripts usan la base seleccionada, incluso si InfinityFree le agrega un prefijo al nombre.
5. Sube `.env` a la raíz de la aplicación con `GROQ_API_KEY` y `GEMINI_API_KEY` si vas a usar esas funciones. El `.htaccess` de la raíz bloquea el acceso web directo a ese archivo.
6. Prueba las funciones desde la página en un navegador normal. El agente estratega de la app es PHP y no depende del servidor MCP de Python.

El servidor `mcp/servidor.py` usa MCP por `stdio` y está pensado para ejecutarse localmente desde VS Code; no hace falta subirlo para que funcione el agente de la página. El acceso externo automatizado a la web (por ejemplo, un cliente MCP o un webhook) no está disponible en el plan gratuito de InfinityFree.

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
