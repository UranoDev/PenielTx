# Sitio Web - Iglesia Cristiana Peniel Tequisquiapan

Este es el repositorio oficial del sitio web y panel de administración de la **Iglesia Cristiana Peniel** en Tequisquiapan, Querétaro, México. Diseñado para ofrecer información pública, recursos multimedia (prédicas), internacionalización (español/inglés), pasarela de donaciones seguras (Stripe) y una agenda de consejería pastoral.

---

## Stack Tecnológico

- **Backend:** Laravel 13 (PHP 8.2+)
- **Frontend / Vistas:** Blade Template Engine
- **Estilos:** Tailwind CSS v4 (Compilación optimizada mediante Vite)
- **Base de Datos:** MySQL
- **Autenticación:** Laravel Breeze (Vistas Blade)
- **Seguridad / Roles:** `spatie/laravel-permission`
- **Pasarela de Pagos:** Stripe vía `laravel/cashier-stripe`
- **Librería de Iconos:** Font Awesome v6 (vía CDN)
- **Multimedia:** Integración nativa con YouTube Data API y Google Maps API

---

## Requisitos Previos

Asegúrate de tener instalados los siguientes componentes en tu máquina local:
- **PHP** >= 8.2 (Con extensiones de base de datos MySQL, GD y curl activas)
- **Composer** (Manejador de dependencias de PHP)
- **Node.js** >= 18.x & **NPM** >= 9.x
- **MySQL** o entorno local todo en uno como **Laragon** (recomendado para Windows), XAMPP, o Docker (Laravel Sail).

---

## Guía de Instalación Rápida

Sigue estos pasos para instalar y ejecutar el proyecto en tu entorno local:

### 1. Clonar o abrir el proyecto
Abre una terminal en la carpeta raíz del proyecto (`C:\laragon\www\penieltx`).

### 2. Instalar dependencias de PHP (Composer)
```bash
composer install
```

### 3. Instalar dependencias de Frontend (NPM)
```bash
npm install
```

### 4. Configurar el archivo de entorno `.env`
Copia el archivo de ejemplo para crear tu archivo `.env` local:
```bash
cp .env.example .env
```
Abre el archivo `.env` y configura tus credenciales de base de datos MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penieltx
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generar la clave de la aplicación
```bash
php artisan key:generate
```

### 6. Ejecutar migraciones y semilla de base de datos
Este comando creará todas las tablas del sistema, incluyendo roles (`Admin`, `Editor`, `Servidor`), el usuario administrador de prueba y las configuraciones de ajustes base:
```bash
php artisan migrate --seed
```

### 7. Crear el enlace simbólico de almacenamiento público
Necesario para que las imágenes subidas desde el dashboard de administración se muestren correctamente en el sitio público:
```bash
php artisan storage:link
```

### 8. Compilar los assets frontend (Tailwind CSS v4 + Vite)
Para compilar y minificar los assets para producción:
```bash
npm run build
```
Para iniciar el servidor de desarrollo con recarga en caliente (Hot Reloading):
```bash
npm run dev
```

---

## Variables del Entorno `.env` Requeridas

Ajusta las siguientes variables según el módulo en el que estés trabajando:

### Configuración de Correo (Log local en desarrollo)
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="no-reply@penieltequis.org"
MAIL_FROM_NAME="Iglesia Peniel"
```

### Pasarela de Pagos Stripe
```env
STRIPE_KEY=tu_public_key_de_prueba
STRIPE_SECRET=tu_secret_key_de_prueba
STRIPE_WEBHOOK_SECRET=tu_webhook_secret_de_prueba
```

---

## Suite de Pruebas Automatizadas

El proyecto utiliza **PHPUnit** para garantizar la integridad del código. Puedes ejecutar las pruebas en cualquier momento usando:

```bash
php artisan test
```

---

## Estructura de Diseño y Layouts Públicos

El proyecto cuenta con un sistema de maquetación altamente modular:
- **Layout Base Público:** `resources/views/layouts/app.blade.php` (Gestiona SEO, Open Graph, CSRF, fuentes y carga de scripts).
- **Componentes de Layout Partials:**
  - `resources/views/layouts/partials/navbar.blade.php` (Menú de navegación interactivo y adaptativo).
  - `resources/views/layouts/partials/footer.blade.php` (Pie de página con información institucional e integración de WhatsApp).
- **Componentes Blade Reutilizables:**
  - `<x-cta>`: Botones uniformes y dinámicos para llamadas a la acción.
  - `<x-card>`: Tarjetas para eventos, credos, ministerios y recursos.
  - `<x-section>`: Estructuras de secciones de contenido adaptativas con fondos personalizables.
- **Plantilla Base de Correo Electrónico:** `resources/views/emails/layout.blade.php` (Plantilla HTML responsiva para correos).
