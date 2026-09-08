# Registro de cambios

Este archivo resume los cambios relevantes siguiendo versionado semántico.

## [1.0.1-academico] - 2026-09-08

### Corregido

- El directorio de personal muestra únicamente cuentas administradoras y empleadas.
- Las cuentas cliente ya no se etiquetan visualmente como empleados.
- Las acciones administrativas de personal rechazan cuentas con rol cliente.

### Añadido

- Diagramas resumido y detallado de las relaciones de la base de datos para anexos.
- Pruebas de regresión para la separación entre clientes y personal interno.

## [1.0.0-academico] - 2026-09-07

### Añadido

- Autenticación, verificación de correo, recuperación de contraseña y roles.
- Catálogo administrable, productos por categoría, imágenes, marcas y promociones.
- Configurador **Arma tu PC** con validaciones de compatibilidad y cantidades.
- Carrito, checkout, métodos de pago demostrativos y envío mediante Tramaco Express.
- Carga privada y notificación del comprobante de transferencia.
- Gestión de pedidos, mensajes al cliente, aprobación y número de guía.
- Página corporativa, sucursales, garantías y recursos de presentación.
- Matriz de trazabilidad, auditoría de GitHub y guía de evidencias.

### Seguridad y calidad

- Validación de solicitudes, protección CSRF, contraseñas cifradas y autorización por rol.
- Pruebas automáticas, comprobación de estilo y compilación en GitHub Actions.
- Compatibilidad comprobada con PHP 8.4 y PHP 8.5.

### Alcance

Versión académica local. Los pagos son demostrativos y la integración con PERCEO queda planificada para una evolución posterior.
