"""
servidor.py — Servidor MCP de solo lectura para PREVERIX
Expone dos herramientas: buscar_cargos y ver_afirmaciones.
El usuario de base de datos solo tiene permiso SELECT.
"""

import json
import sys
import mysql.connector
from mysql.connector import Error

# ── Configuración de base de datos ──────────────────────────────────────────
DB_CONFIG = {
    "host":     "localhost",
    "database": "preverix_db",
    "user":     "preverix_mcp",   # usuario solo lectura
    "password": "preverix_readonly_2026",
    "charset":  "utf8mb4",
}


def get_connection():
    return mysql.connector.connect(**DB_CONFIG)


# ── Herramienta 1: buscar_cargos ────────────────────────────────────────────
def buscar_cargos(familia: str = "", nivel: str = "", solo_sin_titular: bool = False) -> list:
    """
    Recibe familia, nivel y la opción solo_sin_titular.
    Devuelve cargos con título original, traducción y estado.
    """
    conn   = get_connection()
    cursor = conn.cursor(dictionary=True)

    where  = ["1=1"]
    params = []

    if familia:
        where.append("c.familia_funcional = %s")
        params.append(familia)
    if nivel:
        where.append("c.nivel = %s")
        params.append(nivel)

    sql = f"""
        SELECT c.id, c.titulo_original, c.idioma_original, c.traduccion,
               c.familia_funcional, c.nivel,
               p.nombre_ficticio AS titular, p.codigo_persona
        FROM cargos c
        LEFT JOIN (
            SELECT cargo_id, persona_id FROM vinculos
            WHERE es_historico = 0
            GROUP BY cargo_id
        ) v ON v.cargo_id = c.id
        LEFT JOIN personas p ON p.id = v.persona_id
        WHERE {' AND '.join(where)}
        ORDER BY c.familia_funcional, c.nivel
    """

    cursor.execute(sql, params)
    resultados = cursor.fetchall()
    cursor.close()
    conn.close()

    if solo_sin_titular:
        resultados = [r for r in resultados if not r["titular"]]

    return resultados


# ── Herramienta 2: ver_afirmaciones ─────────────────────────────────────────
def ver_afirmaciones(codigo: str) -> list:
    """
    Recibe el código de un cargo (título) o de una persona (codigo_persona).
    Devuelve afirmaciones con estado, vigencia, fuente y fechas.
    """
    conn   = get_connection()
    cursor = conn.cursor(dictionary=True)

    sql = """
        SELECT a.id, a.sujeto, a.atributo, a.valor,
               a.estado_evidencia, a.estado_vigencia, a.version,
               f.enlace_o_documento, f.fecha_dato, f.fecha_consulta, f.tipo_fuente
        FROM afirmaciones a
        JOIN fuentes f ON f.id = a.fuente_id
        WHERE (a.sujeto = %s OR a.sujeto LIKE %s)
          AND a.es_historico = 0
        ORDER BY a.atributo
    """
    cursor.execute(sql, [codigo, f"%{codigo}%"])
    resultados = cursor.fetchall()
    cursor.close()
    conn.close()

    # Convertir fechas a string
    for r in resultados:
        for k in ["fecha_dato", "fecha_consulta"]:
            if r[k]:
                r[k] = str(r[k])

    return resultados


# ── Bucle principal MCP (protocolo stdio JSON-RPC) ──────────────────────────
def mcp_loop():
    for linea in sys.stdin:
        linea = linea.strip()
        if not linea:
            continue

        try:
            req = json.loads(linea)
        except json.JSONDecodeError:
            continue

        req_id  = req.get("id")
        method  = req.get("method", "")
        params  = req.get("params", {})

        # ── initialize ───────────────────────────────────────────────────────
        if method == "initialize":
            resp = {
                "jsonrpc": "2.0", "id": req_id,
                "result": {
                    "protocolVersion": "2024-11-05",
                    "capabilities": {"tools": {}},
                    "serverInfo": {"name": "preverix-mcp", "version": "1.0.0"},
                }
            }

        # ── tools/list ───────────────────────────────────────────────────────
        elif method == "tools/list":
            resp = {
                "jsonrpc": "2.0", "id": req_id,
                "result": {
                    "tools": [
                        {
                            "name": "buscar_cargos",
                            "description": "Busca cargos de Minera Las Bambas. Puede filtrar por familia funcional, nivel jerárquico y mostrar solo los cargos sin titular.",
                            "inputSchema": {
                                "type": "object",
                                "properties": {
                                    "familia":          {"type": "string", "description": "compras_bienes | contratos | usuario_tecnico"},
                                    "nivel":            {"type": "string", "description": "gerencia | jefatura | profesional"},
                                    "solo_sin_titular": {"type": "boolean", "description": "true para ver solo cargos vacantes"},
                                },
                            },
                        },
                        {
                            "name": "ver_afirmaciones",
                            "description": "Devuelve las afirmaciones vigentes de un cargo o persona por su código o título.",
                            "inputSchema": {
                                "type": "object",
                                "properties": {
                                    "codigo": {"type": "string", "description": "Título del cargo o codigo_persona (ej: DEMO-P-001)"},
                                },
                                "required": ["codigo"],
                            },
                        },
                    ]
                }
            }

        # ── tools/call ───────────────────────────────────────────────────────
        elif method == "tools/call":
            nombre    = params.get("name", "")
            argumentos = params.get("arguments", {})
            try:
                if nombre == "buscar_cargos":
                    data = buscar_cargos(
                        familia          = argumentos.get("familia", ""),
                        nivel            = argumentos.get("nivel", ""),
                        solo_sin_titular = argumentos.get("solo_sin_titular", False),
                    )
                elif nombre == "ver_afirmaciones":
                    data = ver_afirmaciones(argumentos.get("codigo", ""))
                else:
                    raise ValueError(f"Herramienta desconocida: {nombre}")

                resp = {
                    "jsonrpc": "2.0", "id": req_id,
                    "result": {
                        "content": [{"type": "text", "text": json.dumps(data, ensure_ascii=False, indent=2)}]
                    }
                }
            except Error as e:
                resp = {
                    "jsonrpc": "2.0", "id": req_id,
                    "error": {"code": -32603, "message": f"Error de base de datos: {e}"}
                }
            except Exception as e:
                resp = {
                    "jsonrpc": "2.0", "id": req_id,
                    "error": {"code": -32603, "message": str(e)}
                }

        # ── notifications/initialized (no responde) ──────────────────────────
        elif method == "notifications/initialized":
            continue

        else:
            resp = {
                "jsonrpc": "2.0", "id": req_id,
                "error": {"code": -32601, "message": f"Método no encontrado: {method}"}
            }

        print(json.dumps(resp, ensure_ascii=False), flush=True)


if __name__ == "__main__":
    mcp_loop()
