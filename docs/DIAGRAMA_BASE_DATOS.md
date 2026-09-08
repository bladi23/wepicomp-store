# Diagrama de la base de datos

Este diagrama entidad-relación fue elaborado a partir de las migraciones y las claves foráneas reales de WepiComp Store. Representa las ocho tablas funcionales principales del sistema y sirve como evidencia de la estructura y las relaciones de la base de datos SQLite. Los nombres de tablas y columnas se conservan exactamente como aparecen en el código; sus descripciones están en español.

![Diagrama resumido de relaciones de WepiComp Store](diagramas/diagrama-relaciones-wepicomp.svg)

El diagrama anterior es la versión recomendada para una captura o una página de Word. La versión detallada contiene los campos funcionales más importantes:

![Diagrama entidad-relación detallado de WepiComp Store](diagramas/diagrama-er-wepicomp.svg)

## Relaciones principales

- Un usuario puede realizar varios pedidos.
- Un pedido contiene varios detalles o productos comprados.
- Un producto pertenece opcionalmente a una categoría y puede aparecer en varios detalles de pedidos.
- Un pedido puede recibir varios mensajes del personal administrativo.
- Un usuario puede enviar mensajes, registrar llaves de acceso y generar eventos de auditoría.
- `order_items` conserva una copia del SKU, nombre y precio. Por eso el historial del pedido permanece legible aunque el producto original sea eliminado.

## Simbología

- `PK`: clave primaria.
- `FK`: clave foránea.
- `UK`: valor único.
- `||`: exactamente uno.
- `o|`: cero o uno.
- `o{`: cero o muchos.

## Tablas técnicas no incluidas

Para que el anexo sea legible se excluyen las tablas internas de Laravel: `cache`, `cache_locks`, `failed_jobs`, `job_batches`, `jobs`, `migrations`, `password_reset_tokens` y `sessions`. Estas tablas apoyan al framework, pero no forman parte del modelo comercial de catálogo, pedidos y clientes.

## Archivos disponibles para anexos

- `diagramas/diagrama-relaciones-wepicomp.png`: versión resumida y recomendada para el anexo.
- `diagramas/diagrama-relaciones-wepicomp.svg`: versión resumida vectorial.
- `diagramas/diagrama-er-wepicomp.png`: recomendado para pegar en Word.
- `diagramas/diagrama-er-wepicomp.svg`: recomendado para ampliar sin perder calidad.
- `diagramas/diagrama-relaciones-wepicomp.mmd`: fuente Mermaid de la versión resumida.
- `diagramas/diagrama-er-wepicomp.mmd`: fuente editable en Mermaid.

La base utilizada por el proyecto se encuentra en `database/database.sqlite`. El diagrama se debe regenerar cuando una migración agregue, quite o modifique una relación.
