# Servidor MCP PREVERIX — Solo lectura

## Requisitos
- Python 3.8+
- `mysql-connector-python`

## Instalación
```bash
pip install mysql-connector-python
```

## Crear usuario de solo lectura en MySQL
Ejecuta `mcp/crear_usuario_mcp.sql` en phpMyAdmin antes de iniciar el servidor.

## Configuración en VS Code
Agrega la configuración siguiente a `.vscode/mcp.json`. Reemplaza las rutas de Python y del repositorio por las de tu equipo:

```json
{
  "servers": {
    "preverix": {
      "type": "stdio",
      "command": "C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python311\\python.exe",
      "args": ["C:\\Users\\user\\Desktop\\IA-Dia2\\preverix-equipoOffice\\mcp\\servidor.py"],
      "cwd": "C:\\Users\\user\\Desktop\\IA-Dia2\\preverix-equipoOffice"
    }
  }
}
```

## Herramientas disponibles

### `buscar_cargos`
Busca cargos con filtros opcionales.
- `familia`: `compras_bienes | contratos | usuario_tecnico`
- `nivel`: `gerencia | jefatura | profesional`
- `solo_sin_titular`: `true` para ver solo vacantes

### `ver_afirmaciones`
Devuelve afirmaciones vigentes de un cargo o persona.
- `codigo`: título del cargo o `codigo_persona` (ej: `DEMO-P-001`)

### `ver_vacios`
Devuelve el resultado del auditor de vacíos, con celdas, estado, motivo y tarea correctiva.

### `ver_expediente`
Devuelve la ficha del caso y las seis acciones R01 con su estado.

## Variables de entorno

- `PREVERIX_DB_HOST`
- `PREVERIX_DB_NAME`
- `PREVERIX_DB_USER`
- `PREVERIX_DB_PASSWORD`

El servidor usa el usuario de solo lectura `preverix_mcp`.

## Seguridad
El servidor usa el usuario `preverix_mcp` que solo tiene permiso `SELECT`.
Intentar un `INSERT`, `UPDATE` o `DELETE` con ese usuario falla con error de permisos.
