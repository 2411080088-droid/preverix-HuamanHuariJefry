# tech.md — Stack tecnológico obligatorio

Este stack es fijo para todos los equipos. No se acepta ninguna tecnología alternativa sin una ADR que la justifique y apruebe la docente.

## Stack obligatorio

| Capa | Tecnología |
|---|---|
| **Aplicación web** | PHP y MySQL sobre XAMPP · HTML, CSS y JavaScript sin frameworks |
| **Inteligencia artificial** | API de Gemini con salida estructurada en JSON |
| **Acceso del agente a los datos** | Servidor MCP en Python, de **solo lectura** |
| **Orquestación** | n8n |
| **Versiones y diagramas** | GitHub · Diagramas en Mermaid dentro de archivos `.md` |

## Notas de implementación

- **PHP:** versión ≥ 8.1; usar PDO con sentencias preparadas para todas las consultas a MySQL.
- **MySQL:** versión incluida en XAMPP; usar `utf8mb4` como juego de caracteres por defecto.
- **Gemini:** usar la API REST con `response_mime_type: "application/json"` y un esquema JSON cerrado (`additionalProperties: false`).
- **MCP:** el servidor expone herramientas de lectura únicamente (`SELECT`); no expone ningún endpoint de escritura.
- **n8n:** instancia local; los flujos se versionan exportando el JSON del flujo al repositorio.
- **JavaScript:** solo Vanilla JS para interactividad del frontend; sin React, Vue ni Angular.
- **CSS:** sin Tailwind ni Bootstrap; estilos propios en archivos `.css` separados.
- **Diagramas:** todos los diagramas C4 y ER van en Mermaid dentro de los archivos `.md`; no se aceptan imágenes externas.
- **Claves de API:** solo en el archivo `.env`, nunca en el código ni en el repositorio (`.gitignore` cubre `.env`).
