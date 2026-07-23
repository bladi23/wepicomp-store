# 💻 WepiComp Store - E-Commerce de Ensambles PC

Plataforma de comercio electrónico para componentes de tecnología y ensambles "Pro" de PC Gamer. Construido con Laravel 11 y Blade.

## 🛠️ Stack Tecnológico
* **Backend:** PHP / Laravel 11
* **Frontend:** Blade / TailwindCSS / Vite
* **Base de Datos:** SQLite (Desarrollo Local)

## 🚀 Instalación Local (Para Nuevos Desarrolladores)

Sigue estos pasos para levantar el entorno en tu máquina:

1. **Clonar el repositorio:**
   `git clone https://github.com/bladi23/wepicomp-store.git`
2. **Entrar a la carpeta:**
   `cd wepicomp-store`
3. **Instalar dependencias de PHP:**
   `composer install`
4. **Instalar dependencias de Node/Frontend:**
   `npm install`
5. **Configurar el entorno:**
   * Duplica el archivo `.env.example` y renómbralo a `.env`.
   * Genera la llave de la aplicación: `php artisan key:generate`
6. **Migrar y poblar la base de datos local:**
   `php artisan migrate:fresh --seed`
7. **Encender los servidores (Abre dos terminales):**
   * Terminal 1 (Frontend): `npm run dev`
   * Terminal 2 (Backend): `php artisan serve`

## 🌿 Reglas de GitFlow y Control de Versiones

* **NUNCA** se hace un commit directo a `main` o `develop`.
* Cada nueva tarea debe tener su propia rama creada a partir de `develop` (Ej: `feature/carrito-compras`).
* Al terminar una tarea, se debe abrir un **Pull Request (PR)** hacia `develop` para revisión de código.