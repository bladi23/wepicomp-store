# WEPI COMP Store

[![Pruebas](https://github.com/bladi23/wepicomp-store/actions/workflows/tests.yml/badge.svg?branch=develop)](https://github.com/bladi23/wepicomp-store/actions/workflows/tests.yml)
[![Estilo PHP](https://github.com/bladi23/wepicomp-store/actions/workflows/lint.yml/badge.svg?branch=develop)](https://github.com/bladi23/wepicomp-store/actions/workflows/lint.yml)

**Versión académica:** `1.0.0-academico`

Aplicación web de comercio electrónico para consultar componentes tecnológicos, armar computadoras compatibles y registrar pedidos locales. El proyecto utiliza la identidad y la información comercial de WEPI COMP, empresa ubicada en Santo Domingo de los Tsáchilas, Ecuador.

> **Alcance actual:** versión académica local. Registra pedidos y simula el proceso comercial, pero no cobra tarjetas, no emite comprobantes tributarios y todavía no se integra con PERCEO.

## Funciones principales

- Registro, inicio y cierre de sesión seguros.
- Verificación de correo, recuperación de contraseña, sesiones y cookies.
- Roles de administrador, empleado y cliente.
- Gestión de empleados y registro de accesos.
- CRUD de categorías y productos con imágenes, SKU, precio y stock.
- Formulario de producto dinámico: solicita y valida únicamente las especificaciones correspondientes a su categoría.
- Catálogo público con búsqueda, filtros, ordenamiento y paginación.
- Ficha individual de producto.
- Constructor **Arma tu PC** con reglas de compatibilidad.
- Navegación Atrás/Siguiente y resumen final de la configuración antes de enviarla al carrito.
- Carrito basado en sesión.
- Confirmación de pedidos con descuento de inventario.
- Historial de pedidos para clientes y gestión de estados para el personal.
- Restauración de stock al cancelar un pedido.
- Página corporativa, sucursales, contacto, horarios y redes sociales.
- Publicación administrativa de un PDF de garantías y postventa.

## Tecnologías

- PHP 8.4
- Laravel 13
- Livewire 4 y Flux 2
- Blade y Tailwind CSS 4
- Vite 8
- SQLite para desarrollo local
- PHPUnit 12

## Requisitos

- PHP 8.4 con las extensiones requeridas por Laravel.
- `upload_max_filesize` de PHP configurado en 6 MB o más para admitir comprobantes de hasta 5 MB.
- Composer.
- Node.js y npm.
- Git.

## Instalación local

La guía detallada para los integrantes del equipo está en [docs/INSTALACION_EQUIPO.md](docs/INSTALACION_EQUIPO.md). Para descargar directamente la rama que contiene el proyecto completo:

```bash
git clone --branch develop --single-branch https://github.com/bladi23/wepicomp-store.git
cd wepicomp-store
composer install
```

Crea el archivo de entorno y la base SQLite:

```bash
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Como alternativa, después de instalar Composer y Node.js, se puede ejecutar la preparación automática:

```bash
composer run setup
```

Para iniciar todos los servicios de desarrollo:

```bash
composer run dev
```

Este comando es compatible con Windows e inicia Laravel, la cola y Vite. El visor
Laravel Pail no se incluye porque requiere la extensión `pcntl`, no disponible en
Windows. En Linux o macOS puede usarse `composer run dev:with-logs`.

También se pueden iniciar por separado:

```bash
php artisan serve
npm run dev
```

La aplicación estará disponible normalmente en `http://127.0.0.1:8000`.

## Crear la primera cuenta administradora

Ejecuta el comando interactivo para no guardar contraseñas en el historial del terminal:

```bash
php artisan wepicomp:create-admin
```

El administrador puede crear empleados desde el panel. Los clientes se registran desde la página pública.

### Verificación de correo

El registro requiere que el cliente abra el correo recibido y use el enlace firmado de verificación. Para la demostración local, el archivo `.env.example` incluye la configuración SMTP de Gmail. La cuenta remitente debe tener activada la verificación en dos pasos y utilizar una **contraseña de aplicación** de Google en `MAIL_PASSWORD`; nunca se debe usar la contraseña normal de Gmail.

El correo de Gmail se coloca en `MAIL_USERNAME` y `MAIL_FROM_ADDRESS`. La contraseña de aplicación solo pertenece a `MAIL_PASSWORD` dentro del archivo `.env` local y nunca debe incluirse en Git. Para producción se recomienda reemplazar este mecanismo de demostración por un proveedor transaccional o una cuenta del dominio empresarial con SPF, DKIM y DMARC configurados.

Después de modificar el archivo `.env`, ejecutar `php artisan config:clear`. El botón **Reenviar correo de verificación** permite generar un enlace nuevo; cada enlace caduca en 60 minutos.

## Roles y permisos

| Rol | Acceso principal |
|---|---|
| Administrador | Empleados, inventario, pedidos, accesos y garantías |
| Empleado | Inventario, pedidos y documento de garantías |
| Cliente | Catálogo, carrito, checkout, comprobantes e historial de mensajes |
| Visitante | Portada, catálogo, Arma tu PC, carrito e información pública |

## Rutas para la demostración

- `/` — portada comercial.
- `/catalogo` — catálogo con filtros.
- `/arma-tu-pc` — configurador de componentes.
- `/carrito` — carrito de compras.
- `/garantias` — información y PDF de garantías.
- `/login` y `/register` — autenticación.
- `/dashboard` — panel según el rol autenticado.

Consulta el recorrido recomendado en [docs/GUIA_DEMOSTRACION.md](docs/GUIA_DEMOSTRACION.md).

## Publicar el PDF de garantías

1. Inicia sesión como administrador o empleado.
2. Abre **Garantías** en el menú lateral.
3. Selecciona un archivo PDF de hasta 10 MB.
4. Presiona **Publicar PDF**.

El documento se guarda en el disco público con un nombre estable y reemplaza la versión anterior.

## Imágenes de productos

Consulta los criterios y el procedimiento de entrega en [docs/GUIA_IMAGENES_PRODUCTOS.md](docs/GUIA_IMAGENES_PRODUCTOS.md). La lista exacta de los 38 productos seleccionados está en [docs/LISTA_IMAGENES_PRODUCTOS.md](docs/LISTA_IMAGENES_PRODUCTOS.md).

## Especificaciones técnicas por categoría

Al crear o editar un producto, el formulario oculta los datos que no corresponden y exige únicamente los necesarios para informar al cliente o comprobar compatibilidad en **Arma tu PC**. Por ejemplo, una fuente solicita potencia, certificación 80 PLUS y modularidad; una placa madre solicita socket, DDR, cantidad de slots, RAM máxima y formato. El campo **Detalles adicionales** queda disponible para características comerciales que no intervienen en la compatibilidad.

## Precios, envíos y pagos de demostración

- `precio` representa el valor para efectivo, depósito o transferencia.
- Tarjeta y PayPal aplican un incremento configurable del 17 %.
- Tramaco Express cuesta $15 o $20 cuando el pedido incluye monitor.
- El cupón académico `ENVIOGRATIS` elimina el costo de transporte.
- `WEPI_FREE_SHIPPING=true` activa una promoción global y muestra el aviso en la tienda.
- Los números bancarios incluidos son ficticios y están identificados como demostrativos.
- Los comprobantes se guardan en almacenamiento privado y solo el personal puede descargarlos.
- Si se modifica `php.ini`, se debe reiniciar `php artisan serve` para aplicar el nuevo límite de carga.
- La opción **Tarjeta (pago demo)** simula una aprobación y no procesa dinero real.
- PayPal Sandbox permanece deshabilitado hasta configurar credenciales y captura del lado del servidor.

## Calidad y pruebas

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

## Flujo de Git

El desarrollo se integra en `develop`. Para nuevas tareas se recomienda crear una rama `feature/...`, abrir un pull request hacia `develop` y, después de validar una versión estable, fusionarla en `main`.

Las reglas de colaboración, revisión y convención de commits están en [CONTRIBUTING.md](CONTRIBUTING.md).

La evidencia de requisitos y control de cambios está en la [matriz de trazabilidad](docs/MATRIZ_TRAZABILIDAD.md), la [auditoría de GitHub](docs/AUDITORIA_GITHUB.md) y la [guía de capturas](docs/EVIDENCIAS_GITHUB.md).

La relación verificable entre requisitos, implementación y pruebas está en la [matriz de trazabilidad](docs/MATRIZ_TRAZABILIDAD.md). Para preparar el informe, consulta también la [auditoría de GitHub](docs/AUDITORIA_GITHUB.md) y la [guía de evidencias](docs/EVIDENCIAS_GITHUB.md).

## Evolución futura

- Integración con la API de PERCEO para inventario y facturación.
- Pasarela de pago real.
- Tarifas y seguimiento de envíos.
- Políticas legales definitivas.
- Despliegue seguro en producción.
