# Sitio para Iglesia Peniel.org

Este sitio web está diseñado para proporcionar información y recursos para la comunidad de la Iglesia Peniel. Nuestra misión es apoyar y fortalecer la fe de nuestros miembros y visitantes, ofreciendo contenido valioso y actualizado sobre temas relacionados con la fe cristiana.

El plan de implementación detallado (tareas por grupo funcional, secuenciales) vive en `tareas.md`.

---

## Stack tecnológico

- **Framework:** Laravel 13
- **Vistas:** Blade
- **Estilos:** Tailwind CSS (build con Vite)
- **Base de datos:** MySQL (default de Laragon)
- **Autenticación:** Laravel Breeze (Blade)
- **Roles y permisos:** `spatie/laravel-permission`
- **Pagos:** Stripe vía `laravel/cashier-stripe`
- **APIs externas:** Google Maps API (mapas + geocoding), YouTube Data API (listado de videos)
- **Multimedia:** almacenamiento local (`storage:link`), subida de imágenes desde el dashboard
- **Idioma:** Español inicialmente; base de i18n preparada para inglés con un helper de traducción semiautomática (es → en)

## Archivos base de diseño

- `home.html` — referencia principal; ya tiene las secciones marcadas con comentarios `{{ }}`.
- `index.html`, `quienes-somos.html`, `ministerios.html`, `recursos.html`, `donaciones.html`, `contacto.html` — referencias de las páginas.
- `paleta.jpeg` — paleta de colores a mapear a tokens de Tailwind (navy, etc.).
- `logo.jpeg` — logotipo.

A partir de estos HTML se generan los layouts y componentes Blade necesarios.

---

## Usuarios, roles y dashboard

- **Roles:** `Admin`, `Editor`, `Servidor`. Un usuario puede tener más de un rol.
- **Registro:** cerrado. Solo el **Admin** crea usuarios y asigna roles.
- **Dashboard:** panel administrativo donde se configuran y crean los componentes del sitio (localidades, servicios, ministerios, credos, prédicas, pastores/servidores, ajustes, etc.).
- Acceso a cada módulo del dashboard controlado por rol/permiso mediante middleware.

## Ajustes del sitio (configuración global)

Sección de ajustes en el dashboard, almacenada en una tabla `settings` (clave/valor con tipo y grupo) y leída mediante un helper `setting()` con caché. Incluye:

- **Marca:** nombre del sitio, logo, favicon, redes sociales. El logo dinámico reemplaza al estático.
- **API keys:** Google Maps, YouTube Data API, Stripe.
- **Hero (home):** título, subtítulo, imagen de fondo, texto y enlace del botón CTA.
- **WhatsApp:** número limpio dinámicamente para enlaces `wa.me` correctos, incluyendo mensajes pre-rellenados ("Necesito hablar con un Pastor", "Quiero más información de [URL]").
- **En vivo:** video/canal de YouTube para la transmisión en vivo.

---

## Datos de la Iglesia para el sitio web

### 1. Localidades
Tenemos una o más localidades, configurables en la BD: dirección postal y coordenadas (lat/lng). Se usa la **API de Google Maps** para mostrar los mapas y para validar la dirección y las coordenadas, incluso para tomar o calcular las coordenadas a partir de la dirección (geocoding).

### 2. Servicios / Reuniones
Los servicios o reuniones se definen por uno o más días de la semana y una hora, por ejemplo "los domingos a las 10:00", asociados a una localidad. Esos horarios se usan para desplegar la **siguiente fecha y hora** del servicio.

> Ejemplo: si el horario es "martes y viernes de 10:00 a 12:00" y hoy es viernes 26-jun-2026 a las 20:00, la siguiente ocurrencia es el martes 30-jun-2026 (y luego el viernes 03-jul-2026).

Cada servicio tiene: nombre, descripción, imagen, localidad, horario y una **modalidad** (Presencial, Virtual o Híbrido). Los servicios virtuales e híbridos incluyen un **link de transmisión** (ej. YouTube Live o Zoom) para conectarse.

### 3. Tarjetas de Credos
Cada tarjeta de credo tiene: nombre, descripción corta, descripción larga, una imagen asociada y una lista de **versículos** que sustentan ese credo.

### 4. Ministerios
Cada ministerio tiene: nombre, descripción e imagen asociada. Tienen una localidad asociada (opcional) y un horario en formato muy flexible, por ejemplo "los martes de 10:00 a 12:00" o "martes y viernes de 10:00 a 12:00". Esos horarios se usan para desplegar la **siguiente fecha y hora** del ministerio.

> Ejemplo: si el horario es "martes y viernes de 10:00 a 12:00" y hoy es viernes 26-jun-2026 a las 10:00, la siguiente ocurrencia incluye el mismo viernes y el martes 30-jun-2026.

### 5. Versículos / Biblia
Los versículos se extraen de **tablas locales en la base de datos**. Se importan dos versiones: **Reina Valera 1960 (RV60)** y **Nueva Traducción Viviente (NTV)**, mediante un comando de importación de Artisan. El usuario podrá elegir la versión a mostrar. Un parser de referencias resuelve cadenas como "Juan 3:16" (y rangos) a los registros correspondientes.

### 6. Pastores y servidores
Entidad configurable desde el dashboard: nombre, cargo, foto, biografía y orden de despliegue.

### 7. Prédicas y recursos
Las prédicas son configurables (CRUD en dashboard) con enlace/ID de YouTube y fecha. Además se integra la **YouTube Data API** para listar los videos del canal indicado ordenados por más recientes y presentarlos en un `<select>`. La transmisión **en vivo** es un video de YouTube configurable desde ajustes.

---

## Páginas del sitio

### Home Page (`index.html`)
1. **Hero:** imagen de fondo, título, subtexto y botón CTA (configurables desde ajustes).
2. **Bienvenida:** título, texto e imagen.
3. **Horarios y Ubicación:** título, subtítulo y texto.
4. Dentro de Horarios se despliegan **servicios y ministerios** como tarjetas, cada una con la fecha y hora calculada de la próxima ocurrencia, considerando los siguientes 7 días.
5. **Qué puedes esperar:** título, subtítulo y texto; en tarjetas se despliegan los **credos** (nombre + descripción corta + link). El link lleva a una página de detalle del credo con la imagen, las descripciones corta y larga, y la lista de versículos que lo sustentan. Cada versículo se muestra como un link y al hacer **hover** se despliega el texto del versículo.
6. **Mapa de ubicación:** Google Maps con la(s) localidad(es).

### ¿Quiénes Somos? (`quienes-somos.html`)
- Historia / cómo Dios ha guiado el camino (**texto fijo** en Blade).
- Declaración de fe.
- Pastores y servidores (configurables).

### Ministerios (`ministerios.html`)
- Listado de ministerios con su próxima fecha/hora calculada.

### Recursos y Prédicas (`recursos.html`)
- Transmisión en vivo (YouTube configurable).
- Prédicas anteriores (selector con videos recientes del canal).
- Próximos eventos: **se reutilizan los Servicios**.

### Donaciones y Ofrendas (`donaciones.html`)
- Información de administración fiel/transparente.
- Donación en línea mediante **Stripe Checkout** (montos sugeridos o personalizado), con registro de donaciones en BD, webhook de confirmación y página de agradecimiento.

### Contacto y Consejería (`contacto.html`)
- **Formulario de contacto:** guarda el mensaje en BD y envía notificación por email; bandeja de mensajes en el dashboard.
- **Agenda de consejería pastoral:** sistema de reservas con franjas de disponibilidad configurables, confirmación por email (al solicitante y al pastor) y gestión de reservas en el dashboard.
- Datos de contacto y mapa.

---

## Notas de implementación

- **Cálculo de próximas fechas:** lógica compartida que interpreta horarios flexibles (servicios y ministerios) y calcula las ocurrencias dentro de los próximos 7 días.
- **Imágenes:** subida desde el dashboard al disco público (`storage:link`).
- **i18n:** los textos se extraen a archivos `lang/es`; se prepara un proceso/helper para generar borradores en inglés y un selector de idioma (middleware de locale).
- **Frontend:** se construyen layouts y componentes Blade reutilizables (navbar, footer, CTA, cards, secciones) a partir de los HTML de referencia, respetando la paleta de `paleta.jpeg`.
- **Backend:** se construyen controladores y modelos para las entidades principales (Servicio, Ministerio, Evento, Reserva, Mensaje, etc.).
- **Despliegue (Plesk/Nginx):** Si el document root es `public`, se requiere una regla adicional en Nginx (`rewrite ^.*$ /index.php last;`) cuando se usa "FPM application served by nginx".
- **Migración de Datos:** Se utilizan seeders dedicados (`SettingsImportSeeder`, `InitialDataImportSeeder`) para trasladar la configuración y el contenido inicial (usuarios, localidades, servicios, ministerios, equipo) desde el entorno local hacia producción.
