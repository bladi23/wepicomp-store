# Arquitectura resumida

## Capas

| Capa | Responsabilidad | Ejemplos |
|---|---|---|
| Rutas | Define URL, método HTTP y middleware | `routes/web.php` |
| Controladores | Coordina solicitudes y respuestas | `ProductController`, `CheckoutController` |
| Soporte | Encapsula reglas reutilizables | `Cart`, `PcBuilder` |
| Modelos | Representa datos y relaciones | `User`, `Product`, `Category`, `Order` |
| Vistas | Presenta la interfaz Blade | `resources/views` |
| Middleware | Protege rutas según sesión y rol | `auth`, `active`, `staff`, `admin`, `customer` |
| Pruebas | Comprueba los flujos críticos | `tests/Feature` |

## Relaciones principales

```text
Category 1 ─── N Product
User     1 ─── N Order
Order    1 ─── N OrderItem
Product  1 ─── N OrderItem
User     1 ─── N AccessLog
```

## Flujo de pedido

```text
Catálogo / Arma tu PC
        ↓
Carrito en sesión
        ↓
Autenticación de cliente
        ↓
Validación de stock
        ↓
Order + OrderItem
        ↓
Descuento de inventario
        ↓
Gestión de estado por el personal
```

La creación del pedido y el descuento de stock se realizan como una operación controlada. Si el pedido se cancela, el inventario se restaura una sola vez.

## Seguridad aplicada

- Contraseñas almacenadas mediante hash.
- Regeneración de sesión en la autenticación.
- Protección CSRF en formularios.
- Validación con Form Requests y reglas del controlador.
- Autorización mediante middleware por rol.
- Cookies y sesiones administradas por Laravel.
- Productos ocultos y categorías inactivas excluidos de la tienda pública.
- Validación del tipo y tamaño de imágenes y PDF.

