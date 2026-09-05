# Guía de demostración de WEPI COMP Store

Esta guía propone un recorrido de 10 a 15 minutos para presentar las funciones sin confundir la versión académica con las integraciones futuras.

## Preparación

1. Ejecutar `composer run dev`.
2. Confirmar que `http://127.0.0.1:8000` abre correctamente.
3. Tener preparadas una cuenta administradora, una de empleado y una de cliente.
4. Verificar que existan productos con stock.
5. Mantener otra terminal disponible para ejecutar `php artisan test`.

## Recorrido recomendado

### 1. Presentación de la empresa

- Abrir la portada.
- Mostrar la identidad visual, el eslogan y las tres ubicaciones.
- Explicar que el encabezado y el pie de página se reutilizan en la tienda.

### 2. Catálogo público

- Buscar un producto por nombre o SKU.
- Filtrar por categoría.
- Cambiar el orden por precio.
- Abrir la ficha individual y señalar precio, stock y características.

### 3. Arma tu PC

- Seleccionar un procesador.
- Mostrar que la placa madre se filtra por socket.
- Continuar con RAM, almacenamiento, tarjeta gráfica, gabinete, fuente y refrigeración.
- Si el procesador incluye cooler, mostrar la opción para utilizarlo sin agregar otro producto.
- Filtrar la refrigeración por aire o líquida y señalar los sockets compatibles.
- Explicar las validaciones de tipo de RAM, formato y potencia.
- Mostrar los precios para efectivo y tarjeta, dejar el monitor como opcional y enviar la configuración al carrito.

### 4. Autenticación y cliente

- Registrar o iniciar sesión como cliente.
- Completar identificación, contacto y dirección para Tramaco Express.
- Mostrar la tarifa de $15, la tarifa de $20 con monitor y el cupón `ENVIOGRATIS`.
- Elegir depósito o transferencia, enseñar las cuentas ficticias y subir un comprobante de prueba.
- Abrir **Mis pedidos** y mostrar el estado y las notificaciones.
- Aclarar que las cuentas, tarjeta y comprobante son demostrativos; PayPal Sandbox aún requiere credenciales.

### 5. Empleado

- Iniciar sesión como empleado.
- Mostrar productos, categorías, stock y pedidos.
- Cambiar el estado de un pedido.
- Descargar el comprobante privado, aprobarlo y enviar un mensaje al cliente.
- Abrir el enlace de WhatsApp con el texto del pedido preparado.
- Abrir el módulo de garantías y explicar la publicación del PDF.

### 6. Administrador

- Iniciar sesión como administrador.
- Mostrar la creación y desactivación de empleados.
- Enseñar los registros de inicio, cierre e intentos fallidos.
- Explicar la separación de permisos mediante middleware.

### 7. Calidad técnica

Ejecutar:

```bash
php artisan test
```

Explicar que las pruebas verifican autenticación, permisos, catálogo, compatibilidad, carrito, pedidos, inventario y garantías.

## Qué pertenece al futuro

Presentar como evolución, no como una función ya terminada:

- API de PERCEO.
- Facturación electrónica real.
- Pagos con tarjeta en producción.
- Sincronización automática con inventario externo.
- Despliegue público y endurecimiento de producción.

## Cierre sugerido

“WEPI COMP Store demuestra un flujo completo desde la consulta del producto hasta la administración del pedido. La arquitectura actual permite integrar posteriormente PERCEO y una pasarela de pago sin confundir esas mejoras futuras con el alcance funcional que presentamos hoy.”
