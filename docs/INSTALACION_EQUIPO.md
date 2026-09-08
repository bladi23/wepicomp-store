# Instalación de WEPI COMP Store para el equipo

Esta guía prepara en Windows una copia local de la rama `develop`, que contiene la versión académica completa para las pruebas del equipo.

## 1. Programas necesarios

Instala antes de descargar el proyecto:

- Git.
- PHP 8.4. Se recomienda Laravel Herd en Windows.
- Composer.
- Node.js 22 o superior, con npm.

Comprueba las instalaciones desde PowerShell:

```powershell
git --version
php --version
composer --version
node --version
npm --version
```

## 2. Descargar la rama correcta

Para una instalación nueva:

```powershell
git clone --branch develop --single-branch https://github.com/bladi23/wepicomp-store.git
cd wepicomp-store
```

Si ya existe una copia del repositorio:

```powershell
git switch develop
git pull origin develop
```

Antes de `git pull`, cada integrante debe guardar o confirmar sus propios cambios para evitar conflictos.

## 3. Instalar paquetes y preparar el proyecto

Ejecuta:

```powershell
composer run setup
```

El comando `composer run setup` realiza estas tareas:

1. Instala las dependencias PHP.
2. Crea `.env` desde `.env.example` si todavía no existe.
3. Crea `database/database.sqlite`.
4. Genera la clave de Laravel.
5. Ejecuta migraciones y carga el catálogo inicial.
6. Crea el enlace de almacenamiento público.
7. Instala los paquetes de Node.js.
8. Compila los estilos y scripts del frontend.

Si el comando automático presenta algún inconveniente, ejecuta manualmente:

```powershell
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

## 4. Permitir comprobantes de pago

El checkout acepta comprobantes JPG, PNG o PDF de máximo 5 MB. PHP debe permitir al menos 6 MB:

```powershell
php -r "echo ini_get('upload_max_filesize');"
```

Si el resultado es `2M`, abre el archivo `php.ini` utilizado por PHP, cambia esta línea y reinicia el servidor:

```ini
upload_max_filesize = 6M
post_max_size = 8M
```

Para conocer la ubicación del archivo activo:

```powershell
php --ini
```

En Laravel Herd normalmente se encuentra dentro de `%USERPROFILE%\.config\herd\bin\php84\php.ini`.

## 5. Verificación de correo para las pruebas

Cada integrante puede elegir uno de estos modos.

### Modo local sin enviar correos reales

En `.env` configura:

```dotenv
MAIL_MAILER=log
```

Después ejecuta:

```powershell
php artisan config:clear
```

Al registrar un cliente, Laravel escribirá el mensaje en `storage/logs/laravel.log`. Busca `Verify Email Address`, copia la dirección `http://127.0.0.1:8000/email/verify/...` y ábrela en el mismo navegador.

### Envío real mediante Gmail

Configura en `.env` una cuenta de Gmail con verificación en dos pasos y contraseña de aplicación:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=correo@gmail.com
MAIL_PASSWORD=contraseña_de_aplicacion
MAIL_FROM_ADDRESS=correo@gmail.com
MAIL_FROM_NAME="WepiComp Store"
```

No compartas el archivo `.env` ni subas contraseñas a GitHub. Después de modificarlo, ejecuta `php artisan config:clear`.

## 6. Crear una cuenta administradora

```powershell
php artisan wepicomp:create-admin
```

El comando solicita nombre, correo y contraseña sin guardar la contraseña en el historial. Desde el panel administrador se pueden crear cuentas de empleados. Los clientes se registran desde `/register`.

## 7. Iniciar el proyecto

Opción completa, recomendada para desarrollar:

```powershell
composer run dev
```

En Windows este comando inicia el servidor Laravel, la cola de trabajos y Vite.
Los registros pueden consultarse en `storage/logs/laravel.log`; Laravel Pail se
reserva para Linux o macOS mediante `composer run dev:with-logs` porque requiere
la extensión `pcntl`.

Opción sencilla para la demostración, usando los archivos ya compilados:

```powershell
php artisan serve
```

Abre [http://127.0.0.1:8000](http://127.0.0.1:8000). Si el puerto está ocupado:

```powershell
php artisan serve --port=8001
```

## 8. Recorrido de prueba recomendado

1. Revisar portada, marcas aliadas y ofertas.
2. Abrir el catálogo y agregar un producto.
3. Completar los pasos de **Arma tu PC**.
4. Revisar el resumen final y agregar la configuración al carrito.
5. Registrar o iniciar sesión como cliente.
6. Confirmar la dirección para Tramaco Express.
7. Probar transferencia con un comprobante menor de 5 MB.
8. Probar **Tarjeta (pago demo)**, que no procesa dinero real.
9. Ingresar como empleado o administrador y revisar el pedido.
10. Actualizar el pago, agregar una guía y enviar un mensaje al cliente.

## 9. Comprobar que la instalación funciona

```powershell
php artisan migrate:status
php artisan test
vendor\bin\pint --test
npm run build
```

El estado esperado de esta versión es de 96 pruebas aprobadas y 556 verificaciones.

## 10. Problemas frecuentes

- **`No application encryption key has been specified`:** ejecuta `php artisan key:generate`.
- **`Database file does not exist`:** crea `database/database.sqlite` y ejecuta `php artisan migrate --seed`.
- **No aparecen imágenes públicas:** ejecuta `php artisan storage:link`.
- **El comprobante no llega completo en Windows:** ejecuta `php --ini`, abre el `php.ini` indicado y configura `upload_tmp_dir` con una carpeta temporal existente y escribible (por ejemplo, `C:\Users\TU_USUARIO\AppData\Local\Temp`). Reinicia `composer run dev`.
- **El archivo supera el límite:** configura `upload_max_filesize=6M`, `post_max_size=8M`, reinicia el servidor y utiliza un comprobante menor de 5 MB.
- **No llega el correo:** utiliza `MAIL_MAILER=log` o revisa la contraseña de aplicación de Gmail.
- **Los cambios de `.env` no se reflejan:** ejecuta `php artisan config:clear`.
- **No se ven los estilos:** ejecuta `npm install` y `npm run build`.

## 11. Actualizarse sin perder trabajo

```powershell
git status
git pull origin develop
composer install
npm install
php artisan migrate
npm run build
```

La rama `develop` es la rama compartida de pruebas. `main` se utilizará cuando el equipo apruebe una versión estable.
