"""
Servidor MCP de solo lectura para PREVERIX.
Expone buscar_cargos, ver_afirmaciones, ver_vacios y ver_expediente.
"""

import json
import os
import re
import sys
from datetime import date, datetime

import mysql.connector
from mysql.connector import Error


DB_CONFIG = {
    "host": os.getenv("PREVERIX_DB_HOST", "localhost"),
    "database": os.getenv("PREVERIX_DB_NAME", "preverix_db"),
    "user": os.getenv("PREVERIX_DB_USER", "preverix_mcp"),
    "password": os.getenv("PREVERIX_DB_PASSWORD", ""),
    "charset": "utf8mb4",
}


def get_connection():
    return mysql.connector.connect(**DB_CONFIG)


def serializar(valor):
    if isinstance(valor, (date, datetime)):
        return str(valor)
    if isinstance(valor, dict):
        return {k: serializar(v) for k, v in valor.items()}
    if isinstance(valor, list):
        return [serializar(v) for v in valor]
    return valor


def buscar_cargos(familia="", nivel="", solo_sin_titular=False):
    conn = get_connection()
    cursor = conn.cursor(dictionary=True)
    where = ["1=1"]
    params = []
    if familia:
        where.append("c.familia_funcional = %s")
        params.append(familia)
    if nivel:
        where.append("c.nivel = %s")
        params.append(nivel)

    cursor.execute(
        f"""
        SELECT c.id, c.titulo_original, c.idioma_original, c.traduccion,
               c.familia_funcional, c.nivel,
               p.nombre_ficticio AS titular, p.codigo_persona,
               p.es_simulada AS titular_simulado
        FROM cargos c
        LEFT JOIN (
            SELECT cargo_id, persona_id FROM vinculos
            WHERE es_historico = 0
            GROUP BY cargo_id
        ) v ON v.cargo_id = c.id
        LEFT JOIN personas p ON p.id = v.persona_id
        WHERE {' AND '.join(where)}
        ORDER BY c.familia_funcional, c.nivel, c.id
        """,
        params,
    )
    resultados = cursor.fetchall()
    cursor.close()
    conn.close()

    for resultado in resultados:
        resultado["codigo"] = f"CARGO-{resultado['id']}"
        resultado["estado"] = "con_titular" if resultado["titular"] else "sin_titular"
    if solo_sin_titular:
        resultados = [r for r in resultados if not r["titular"]]
    return serializar(resultados)


def ver_afirmaciones(codigo):
    conn = get_connection()
    cursor = conn.cursor(dictionary=True)
    sujetos = [codigo]

    match = re.fullmatch(r"CARGO-(\d+)", codigo)
    if match:
        cursor.execute(
            """
            SELECT c.titulo_original, p.codigo_persona
            FROM cargos c
            LEFT JOIN (
                SELECT cargo_id, persona_id FROM vinculos
                WHERE es_historico = 0
                GROUP BY cargo_id
            ) v ON v.cargo_id = c.id
            LEFT JOIN personas p ON p.id = v.persona_id
            WHERE c.id = %s
            """,
            [int(match.group(1))],
        )
        cargo = cursor.fetchone()
        if cargo:
            sujetos = [cargo["titulo_original"], cargo["codigo_persona"]]

    where = []
    params = []
    for sujeto in sujetos:
        if sujeto:
            where.append("(a.sujeto = %s OR a.sujeto LIKE %s)")
            params.extend([sujeto, f"%{sujeto}%"])

    if not where:
        cursor.close()
        conn.close()
        return []

    cursor.execute(
        f"""
        SELECT a.id, a.sujeto, a.atributo, a.valor,
               a.estado_evidencia, a.estado_vigencia, a.version,
               f.enlace_o_documento, f.fecha_dato, f.fecha_consulta,
               f.tipo_fuente, f.es_simulada AS fuente_simulada
        FROM afirmaciones a
        JOIN fuentes f ON f.id = a.fuente_id
        WHERE a.es_historico = 0
          AND ({' OR '.join(where)})
        ORDER BY a.atributo
        """,
        params,
    )
    resultados = cursor.fetchall()
    cursor.close()
    conn.close()

    for resultado in resultados:
        resultado["codigo"] = f"AF-{resultado['id']}"
    return serializar(resultados)


def ver_vacios():
    conn = get_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT id FROM expedientes ORDER BY id LIMIT 1")
    expediente = cursor.fetchone()
    if not expediente:
        cursor.close()
        conn.close()
        return {"expediente_id": None, "cobertura_total": False, "vacios": []}

    expediente_id = expediente["id"]
    cursor.execute(
        """
        SELECT familia_funcional, nivel, aplica, consulta_es, consulta_en
        FROM celdas_matriz
        WHERE expediente_id = %s
        ORDER BY FIELD(familia_funcional, 'compras_bienes', 'contratos', 'usuario_tecnico'),
                 FIELD(nivel, 'gerencia', 'jefatura', 'profesional')
        """,
        [expediente_id],
    )
    matriz = cursor.fetchall()
    celdas = []
    vacios = []

    for celda in matriz:
        familia = celda["familia_funcional"]
        nivel = celda["nivel"]
        if not celda["aplica"]:
            estado = "no_aplica"
            motivo = "No aplica"
        else:
            cursor.execute(
                """
                SELECT a.id, a.estado_evidencia, a.estado_vigencia
                FROM afirmaciones a
                JOIN fuentes f ON f.id = a.fuente_id
                WHERE a.es_historico = 0
                  AND a.estado_vigencia <> 'historico'
                  AND EXISTS (
                      SELECT 1 FROM cargos c
                      LEFT JOIN (
                          SELECT cargo_id, persona_id FROM vinculos
                          WHERE es_historico = 0
                          GROUP BY cargo_id
                      ) v ON v.cargo_id = c.id
                      LEFT JOIN personas p ON p.id = v.persona_id
                      WHERE c.familia_funcional = %s
                        AND c.nivel = %s
                        AND (
                            a.sujeto = c.titulo_original
                            OR a.sujeto = p.codigo_persona
                            OR a.sujeto LIKE CONCAT('%', c.titulo_original, '%')
                        )
                  )
                """,
                [familia, nivel],
            )
            afirmaciones = cursor.fetchall()
            if not afirmaciones:
                estado = "sin_evidencia"
                motivo = "Sin evidencia"
            elif all(
                a["estado_evidencia"] in ("sugerido_preverix", "pendiente_conflicto")
                for a in afirmaciones
            ):
                estado = "solo_sugerida"
                motivo = "Solo sugerida"
            elif any(
                a["estado_evidencia"] in ("confirmado_cliente", "corroborado_independiente")
                and a["estado_vigencia"] == "vigente_con_evidencia"
                for a in afirmaciones
            ):
                estado = "con_evidencia_cliente"
                motivo = "Con evidencia del cliente"
            else:
                estado = "evidencia_parcial"
                motivo = "Evidencia parcial"

        resultado = {
            "celda": f"{familia} / {nivel}",
            "familia": familia,
            "nivel": nivel,
            "estado": estado,
            "motivo": motivo,
        }
        if estado in ("sin_evidencia", "solo_sugerida", "evidencia_parcial"):
            consultas = [celda["consulta_es"], celda["consulta_en"]]
            consultas = [consulta for consulta in consultas if consulta]
            tarea = (
                "Investigar con las consultas previstas en la matriz: "
                + " | ".join(consultas)
                + ". Confirmar el canal oficial en el portal de proveedores."
                if consultas
                else "Buscar evidencia oficial y confirmar el canal oficial."
            )
            resultado["tarea_correctiva"] = tarea
            vacios.append(resultado.copy())
        celdas.append(resultado)

    cursor.close()
    conn.close()
    sin_vacios = not vacios
    return serializar({
        "expediente_id": expediente_id,
        "cobertura_total": False,
        "celdas": celdas,
        "vacios": vacios,
        "sin_vacios": sin_vacios,
        "mensaje_cierre": (
            "Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos"
            if sin_vacios else None
        ),
    })


def ver_expediente():
    conn = get_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute(
        """
        SELECT e.id, e.oferta_proveedor, e.ruta_activa, e.hito_exito,
               e.profundidad, e.modo_operacion, e.formato_reporte,
               o.nombre_comercial, o.dominio_oficial
        FROM expedientes e
        JOIN organizaciones o ON o.id = e.organizacion_id
        ORDER BY e.id LIMIT 1
        """
    )
    expediente = cursor.fetchone()
    if not expediente:
        cursor.close()
        conn.close()
        return {"error": "No existe expediente"}

    cursor.execute(
        """
        SELECT id, descripcion, canal, responsable, fecha_prevista, estado
        FROM acciones
        WHERE expediente_id = %s
        ORDER BY id LIMIT 6
        """,
        [expediente["id"]],
    )
    expediente["acciones_r01"] = cursor.fetchall()
    cursor.close()
    conn.close()
    return serializar(expediente)


def declaraciones_herramientas():
    return [
        {
            "name": "buscar_cargos",
            "description": "Busca cargos por familia, nivel y titularidad.",
            "inputSchema": {
                "type": "object",
                "properties": {
                    "familia": {"type": "string"},
                    "nivel": {"type": "string"},
                    "solo_sin_titular": {"type": "boolean"},
                },
            },
        },
        {
            "name": "ver_afirmaciones",
            "description": "Devuelve afirmaciones vigentes de un cargo o persona.",
            "inputSchema": {
                "type": "object",
                "properties": {"codigo": {"type": "string"}},
                "required": ["codigo"],
            },
        },
        {
            "name": "ver_vacios",
            "description": "Devuelve el resultado del auditor de vacíos.",
            "inputSchema": {"type": "object", "properties": {}},
        },
        {
            "name": "ver_expediente",
            "description": "Devuelve la ficha del caso y las seis acciones R01.",
            "inputSchema": {"type": "object", "properties": {}},
        },
    ]


def mcp_loop():
    for linea in sys.stdin:
        linea = linea.strip()
        if not linea:
            continue
        try:
            req = json.loads(linea)
        except json.JSONDecodeError:
            continue

        req_id = req.get("id")
        method = req.get("method", "")
        params = req.get("params", {})

        if method == "initialize":
            resp = {
                "jsonrpc": "2.0",
                "id": req_id,
                "result": {
                    "protocolVersion": "2024-11-05",
                    "capabilities": {"tools": {}},
                    "serverInfo": {"name": "preverix-mcp", "version": "2.0.0"},
                },
            }
        elif method == "ping":
            resp = {"jsonrpc": "2.0", "id": req_id, "result": {}}
        elif method == "tools/list":
            resp = {
                "jsonrpc": "2.0",
                "id": req_id,
                "result": {"tools": declaraciones_herramientas()},
            }
        elif method == "tools/call":
            nombre = params.get("name", "")
            argumentos = params.get("arguments", {})
            try:
                if nombre == "buscar_cargos":
                    data = buscar_cargos(
                        argumentos.get("familia", ""),
                        argumentos.get("nivel", ""),
                        argumentos.get("solo_sin_titular", False),
                    )
                elif nombre == "ver_afirmaciones":
                    data = ver_afirmaciones(argumentos.get("codigo", ""))
                elif nombre == "ver_vacios":
                    data = ver_vacios()
                elif nombre == "ver_expediente":
                    data = ver_expediente()
                else:
                    raise ValueError("Herramienta desconocida")
                resp = {
                    "jsonrpc": "2.0",
                    "id": req_id,
                    "result": {
                        "content": [
                            {
                                "type": "text",
                                "text": json.dumps(data, ensure_ascii=False, indent=2),
                            }
                        ]
                    },
                }
            except Error as e:
                resp = {
                    "jsonrpc": "2.0",
                    "id": req_id,
                    "error": {"code": -32603, "message": f"Error de base de datos: {e}"},
                }
            except Exception as e:
                resp = {
                    "jsonrpc": "2.0",
                    "id": req_id,
                    "error": {"code": -32603, "message": str(e)},
                }
        elif method == "notifications/initialized":
            continue
        else:
            resp = {
                "jsonrpc": "2.0",
                "id": req_id,
                "error": {"code": -32601, "message": "Método no encontrado"},
            }
        print(json.dumps(resp, ensure_ascii=True), flush=True)


if __name__ == "__main__":
    mcp_loop()
