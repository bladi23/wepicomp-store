# Matriz de trazabilidad

Versión objetivo: `v1.0.0-academico`  
Fuente verificable: [`docs/trazabilidad.json`](trazabilidad.json)  
Solicitud de cierre: [issue #3](https://github.com/bladi23/wepicomp-store/issues/3)

## Propósito

La trazabilidad permite seguir cada necesidad desde su definición hasta la evidencia de que fue implementada y probada. En este proyecto el recorrido es:

```text
Requisito → caso de uso → código/migración → prueba → GitHub Actions → pull request → versión
```

Los identificadores `RF` corresponden a requisitos funcionales y los identificadores `RNF` a requisitos no funcionales. El archivo JSON es comprobado automáticamente; el workflow falla si se elimina un archivo vinculado o se duplica un identificador.

## Requisitos funcionales

| ID | Necesidad / caso de uso | Implementación principal | Prueba y evidencia |
|---|---|---|---|
| RF-001 | Visitante consulta identidad, contacto y sucursales | `ProductController`, `home.blade.php`, componentes corporativos | `ProductCatalogManagementTest` |
| RF-002 | Cliente se registra, verifica correo e inicia/cierra sesión | Fortify, `CreateNewUser`, vistas de autenticación | Pruebas `Auth/*` |
| RF-003 | Administrador gestiona empleados y se registran accesos | `EmployeeController`, middlewares, `AccessLog` | `EmployeeAccessControlTest` |
| RF-004 | Personal administra inventario; visitante filtra catálogo | Controladores, modelos y solicitudes de productos/categorías | `ProductCatalogManagementTest`, `ProductSeederTest` |
| RF-005 | Personal registra solo especificaciones pertinentes por categoría | Formulario dinámico, validación y migración de especificaciones | `ProductCatalogManagementTest` |
| RF-006 | Cliente arma una PC respetando compatibilidad y cantidades | `PcBuilder`, controlador y vista del configurador | `PcBuilderTest` |
| RF-007 | Visitante administra carrito sin superar el stock | `Cart`, `CartController` | `CartAndOrderFlowTest` |
| RF-008 | Cliente completa datos, envío y forma de pago | `CheckoutController`, `StoreOrderRequest`, `Order` | `CartAndOrderFlowTest` |
| RF-009 | Cliente adjunta comprobante privado y se notifica a la empresa | `BankTransferReceiptMail`, almacenamiento local privado | `CartAndOrderFlowTest` |
| RF-010 | Personal revisa pago, guía y mensajes; cliente recibe el seguimiento | Controladores y modelo de mensajes de pedido | `CartAndOrderFlowTest` |
| RF-011 | Visitante consulta marcas y promociones vigentes | Modelo `Product`, carrusel y ofertas mensuales | `ProductCatalogManagementTest` |
| RF-012 | Personal publica el PDF de garantía y el público lo consulta | `WarrantyController` y vistas | `WarrantyDocumentTest` |
| RF-013 | Cliente consulta resumen e historial de pedidos | `DashboardController`, `CustomerOrderController` | `DashboardTest`, `CartAndOrderFlowTest` |

## Requisitos no funcionales

| ID | Criterio | Mecanismo | Evidencia |
|---|---|---|---|
| RNF-001 | Seguridad | Hash de contraseñas, CSRF, sesión regenerada, validación y middlewares por rol | Pruebas de autenticación, roles y seguridad |
| RNF-002 | Calidad | PHPUnit, Pint, auditoría de dependencias, compilación Vite y matriz PHP 8.4/8.5 | Workflows `tests` y `linter` |
| RNF-003 | Mantenibilidad | Capas Laravel, convenciones de commits y guías de instalación/arquitectura | `README`, `CONTRIBUTING`, `ARQUITECTURA` |
| RNF-004 | Trazabilidad | IDs estables, issue, rama, commit, PR, Actions y etiqueta de versión | Issue #3, esta matriz y prueba automática |

## Historial de cambios vinculados

| Cambio | Evidencia Git | Requisitos relacionados |
|---|---|---|
| Catálogo y arquitectura base | Commit `208f788` | RF-004, RNF-003 |
| Constructor, checkout y seguimiento | Commits `d9d46b5`, `0454012`, `e8a47b0` | RF-006 a RF-010 |
| Marcas y promociones | Commit `1e43648` | RF-011 |
| Mensajería y comprobantes | Commits `5c22ba2`, `00019c6` | RF-009, RF-010 |
| Especificaciones por categoría | Commit `a89370b` | RF-005, RF-006 |
| Integración continua auditable | [PR #2](https://github.com/bladi23/wepicomp-store/pull/2), commit `37df2eb` | RNF-002, RNF-004 |
| Cierre de trazabilidad | [Issue #3](https://github.com/bladi23/wepicomp-store/issues/3) | RNF-004 |

## Responsabilidad y control

- El autor implementa y prueba el cambio en una rama aislada.
- Otro integrante revisa el pull request cuando sea posible.
- GitHub Actions genera evidencia independiente y repetible.
- `develop` integra el trabajo aprobado.
- `main` conserva exclusivamente versiones estables.
- Una etiqueta fija el commit exacto presentado, evitando confundirlo con cambios posteriores.
