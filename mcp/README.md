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
Agrega esto a tu archivo `.vscode/mcp.json` o al settings de VS Code:

```json
{
  "mcpServers": {
    "preverix": {
      "command": "python",
      "args": ["C:/Users/user/Desktop/IA-Dia2/preverix-equipoOffice/mcp/servidor.py"],
      "transport": "stdio"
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

## Seguridad
El servidor usa el usuario `preverix_mcp` que solo tiene permiso `SELECT`.
Intentar un `INSERT`, `UPDATE` o `DELETE` con ese usuario falla con error de permisos.
