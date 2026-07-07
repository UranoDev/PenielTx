# Tareas — Sitio Web Iglesia Peniel

**Stack:** Laravel 13 · Blade · Tailwind CSS · MySQL · Vite
**Auth:** Laravel Breeze (Blade) + `spatie/laravel-permission` (roles `Admin`, `Editor`, `Servidor`; solo Admin crea usuarios, un user puede tener más de un rol)
**Pagos:** Stripe vía `laravel/cashier-stripe`
**Multimedia:** YouTube Data API · Google Maps API · almacenamiento local (`storage:link`)
**i18n:** Español ahora, base preparada para inglés (helper de traducción semiautomática)

## Convenciones

- **fecha solicitada:** `2026-06-30`
- **status:** `Pendiente` · `Terminada` · `Bloqueada`
- **costo:** en blanco — se calcula y llena durante el loop de implementación, junto con el cambio de status a `Terminada`.
- **id tarea:** `GG-NN` (GG = grupo, NN = secuencia dentro del grupo). Los grupos están ordenados secuencialmente por dependencias.
- **Seeders:** cada entidad crea su seeder de datos demo en el mismo momento de su migración (tarea dentro del grupo).
- **Validación:** cada CRUD/formulario incluye su Form Request de validación.

Assumptionss:
Cada tarea debe crear sus scripts de prueba.
Al final de cada tarea se debe verificar lint y tests.
Todos los nombres de variables, tablas, columnas, funciones, comentarios deben ser generados en inglés. Los textos mosrados n el sitio deben ser en Español.

---
## Funcionalidad

### Grupo 01 — Fundamentos y configuración del proyecto

| id tarea | tarea                                     | descripción corta                                                | fecha solicitada | status    | costo |
|----------|-------------------------------------------|------------------------------------------------------------------|------------------|-----------|-------|
| 01-01    | Crear proyecto Laravel 13                 | `composer create-project`, estructura base, repositorio git      | 2026-06-30       | Terminada | -     |
| 01-02    | Configurar MySQL                          | Crear BD, ajustar `.env`, probar conexión                        | 2026-06-30       | Terminada | -     |
| 01-03    | Instalar y configurar Tailwind CSS + Vite | `tailwind.config`, directivas, build en caliente                 | 2026-06-30       | Terminada | 1.2k  |
| 01-04    | Definir paleta de colores                 | Extraer de `paleta.jpeg`, mapear a tokens Tailwind (navy, etc.)  | 2026-06-30       | Terminada | 0.8k  |
| 01-05    | Configurar fuentes                        | Cargar `font-serif`/sans usadas en los HTML                      | 2026-06-30       | Terminada | 0.8k  |
| 01-06    | Configurar almacenamiento local           | `storage:link`, disco público para imágenes                      | 2026-06-30       | Terminada | 0.4k  |
| 01-07    | Layout base público (`app.blade.php`)     | Estructura HTML, `@yield`/`@stack`, meta SEO base                | 2026-06-30       | Terminada | 1.5k  |
| 01-08    | Componentes Blade compartidos             | Navbar, footer, botón CTA, card, sección — extraídos de los HTML | 2026-06-30       | Terminada | 2.5k  |
| 01-09    | Configurar correo (Mailer)                | SMTP en `.env`, plantilla base de email                          | 2026-06-30       | Terminada | 1.0k  |
| 01-10    | Documentación README                      | Instalación, comandos de importación, variables `.env`           | 2026-06-30       | Terminada | 1.2k  |

### Grupo 02 — Autenticación, roles y dashboard

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 02-01 | Instalar Laravel Breeze (Blade) | Scaffolding de login/perfil | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 02-02 | Deshabilitar registro público | Quitar rutas/vistas de registro abierto | 2026-06-30 | Terminada | 1.0k tokens / $0.003 |
| 02-03 | Instalar `spatie/laravel-permission` | Publicar migraciones, configurar trait en `User` | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 02-04 | Roles y permisos base | Roles `Admin`, `Editor` y `Servidor` (multi-rol), permisos por módulo | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 02-05 | Seeder de usuario Admin | Usuario administrador inicial | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 02-06 | Middleware de autorización | Proteger rutas del dashboard por rol/permiso | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 02-07 | Layout del dashboard | Sidebar, topbar, navegación de módulos (Tailwind) | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 02-08 | CRUD de usuarios (solo Admin) | Crear/editar/desactivar usuarios y asignar roles | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 02-09 | Página inicio del dashboard | Resumen/atajos a módulos | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 02-10 | Pruebas de auth y roles | Tests de login, permisos y multi-rol | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |

### Grupo 03 — Ajustes del sitio (configuración global)

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 03-01 | Migración tabla `settings` | Almacén clave/valor (con tipo y grupo) | 2026-06-30 | Terminada | 0.8k tokens / $0.0024 |
| 03-02 | Modelo `Setting` + helper `setting()` | Lectura/escritura con caché | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 03-03 | Seeder de ajustes base | Valores iniciales de `settings` | 2026-06-30 | Terminada | 0.8k tokens / $0.0024 |
| 03-04 | UI de ajustes en dashboard | Pantalla agrupada (general, redes, API keys, hero) | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 03-05 | Ajustes de marca | Nombre, logo (upload), favicon, redes sociales | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 03-06 | Ajustes de API keys | Google Maps, YouTube Data API, Stripe | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 03-07 | Ajustes de textos del Hero | Título, subtítulo, imagen de fondo, texto CTA y enlace | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 03-08 | Inyectar ajustes en layout | Navbar/footer/SEO leen desde `settings` | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |

### Grupo 04 — Biblia y versículos (base para Credos)

| id tarea | tarea                           | descripción corta                                                    | fecha solicitada | status    | costo |
|----------|---------------------------------|----------------------------------------------------------------------|------------------|-----------|-------|
| 04-01    | Migraciones de Biblia           | Tablas: versiones, libros, capítulos, versículos                     | 2026-06-30       | Terminada | 0.8k tokens / $0.0024 |
| 04-02    | Modelos Eloquent de Biblia      | `Version`, `Libro`, `Versiculo` con relaciones                       | 2026-06-30       | Terminada | 0.8k tokens / $0.0024 |
| 04-02.5  | Usar Bible API                  | Usar API de https://api.bible/api-reference#description/introduction | 2026-06-30       | Terminada | 1.0k tokens / $0.0030 |
| 04-03    | Importador RV60                 | Comando artisan para cargar Reina Valera 1960                        | 2026-06-30       | Terminada | 1.2k tokens / $0.0036 |
| 04-04    | Importador NTV                  | Comando artisan para cargar Nueva Traducción Viviente                | 2026-06-30       | Terminada | 1.0k tokens / $0.0030 |
| 04-05    | Parser de referencias           | Resolver "Juan 3:16" / rangos a registros de versículos              | 2026-06-30       | Terminada | 1.0k tokens / $0.0030 |
| 04-06    | Componente tooltip de versículo | Link que al hover muestra el texto del versículo                     | 2026-06-30       | Terminada | 1.0k tokens / $0.0030 |

### Grupo 05 — Localidades (base para Servicios y Ministerios)

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 05-01 | Migración `localidades` | Nombre, dirección postal, lat/lng | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 05-02 | Modelo `Localidad` | Relaciones con servicios/ministerios | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 05-03 | Seeder de localidades (demo) | Datos de ejemplo de localidades | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 05-04 | Integración Google Maps (geocoding) | Validar dirección y obtener/calcular coordenadas | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 05-05 | CRUD de localidades en dashboard | Alta/edición con mapa de validación | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 05-06 | Componente mapa embebido | Mostrar localidad(es) con Google Maps en frontend | 2026-06-30 | Terminada | 1.8k tokens / $0.0054 |

### Grupo 06 — Servicios / Reuniones

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 06-01 | Migración `servicios` | Nombre, descripción, imagen, localidad, horario | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 06-02 | Modelo `Servicio` | Relación con `Localidad`, atributos de horario | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 06-03 | Seeder de servicios (demo) | Datos de ejemplo de servicios | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 06-04 | Cálculo de próxima fecha/hora | Siguiente ocurrencia en los próximos 7 días | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 06-05 | Pruebas de cálculo de horarios (servicios) | Tests del cálculo de próxima ocurrencia | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 06-06 | CRUD de servicios en dashboard | Alta/edición con upload de imagen y horario | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |

### Grupo 07 — Ministerios

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 07-01 | Migración `ministerios` | Nombre, descripción, imagen, localidad (opcional), horario texto | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 07-02 | Modelo `Ministerio` | Relación opcional con `Localidad` | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 07-03 | Seeder de ministerios (demo) | Datos de ejemplo de ministerios | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 07-04 | Parser de horario flexible | Interpretar "martes y viernes de 10:00 a 12:00" | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 07-05 | Cálculo de próxima fecha/hora | Siguiente ocurrencia (mismo día si aplica) | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 07-06 | Pruebas de parser y cálculo (ministerios) | Tests del parser de horario y próxima ocurrencia | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 07-07 | CRUD de ministerios en dashboard | Alta/edición con upload de imagen y horario | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 07-08 | Página pública de Ministerios | Listado basado en `ministerios.html` | 2026-06-30 | Terminada | 2.0k tokens / $0.0060 |

### Grupo 08 — Credos

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 08-01 | Migración `credos` | Nombre, desc. corta, desc. larga, imagen | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 08-02 | Migración pivote `credo_versiculo` | Lista de versículos que sustentan el credo | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 08-03 | Modelo `Credo` | Relación con versículos de Biblia | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 08-04 | Seeder de credos (demo) | Datos de ejemplo de credos con versículos | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 08-05 | CRUD de credos en dashboard | Alta/edición + selector de versículos | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 08-06 | Página detalle de credo | Imagen, descripciones y versículos con hover | 2026-06-30 | Terminada | 2.0k tokens / $0.0060 |

### Grupo 09 — Pastores y servidores

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 09-01 | Migración `miembros_equipo` | Nombre, cargo, foto, biografía, orden | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 09-02 | Modelo `MiembroEquipo` | Atributos y scope de ordenamiento | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 09-03 | Seeder de miembros (demo) | Datos de ejemplo de pastores y servidores | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 09-04 | CRUD en dashboard | Alta/edición con upload de foto | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |

### Grupo 10 — Prédicas y recursos

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 10-01 | Migración `predicas` | Título, descripción, link/ID YouTube, fecha | 2026-06-30 | Terminada | $0.05 / 2K tkn |
| 10-02 | Modelo `Predica` | Orden por más recientes | 2026-06-30 | Terminada | $0.05 / 2K tkn |
| 10-03 | Seeder de prédicas (demo) | Datos de ejemplo de prédicas | 2026-06-30 | Terminada | $0.05 / 2K tkn |
| 10-04 | CRUD de prédicas en dashboard | Alta/edición de prédicas | 2026-06-30 | Terminada | $0.15 / 6K tkn |
| 10-05 | Integración YouTube Data API | Listar videos del canal ordenados por más recientes | 2026-06-30 | Terminada | $0.10 / 4K tkn |
| 10-06 | Selector de prédicas (`<select>`) | Dropdown con videos recientes del canal | 2026-06-30 | Terminada | $0.05 / 2K tkn |
| 10-07 | Bloque "En vivo" configurable | Embed de YouTube en vivo desde ajustes | 2026-06-30 | Terminada | $0.10 / 4K tkn |
| 10-08 | Página pública de Recursos | En vivo + prédicas + próximos eventos (reusa Servicios) | 2026-06-30 | Terminada | $0.15 / 6K tkn |

### Grupo 11 — Donaciones (Stripe)

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 11-01 | Instalar `laravel/cashier-stripe` | Configuración y migraciones de Cashier | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 11-02 | Configurar claves Stripe | Leer keys desde ajustes/`.env`, modo test | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 11-03 | Migración `donaciones` | Registro de donaciones (monto, estado, referencia) | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 11-04 | Flujo de donación (Checkout) | Montos sugeridos/personalizado → Stripe Checkout | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 11-05 | Webhook de Stripe | Confirmar pago y actualizar registro | 2026-06-30 | Terminada | 2.0k tokens / $0.0060 |
| 11-06 | Página pública de Donaciones | Basada en `donaciones.html` + CTA de pago | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 11-07 | Página de agradecimiento | Confirmación post-donación | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 11-08 | Listado de donaciones en dashboard | Consulta/exportación para Admin | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |

### Grupo 12 — Contacto

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 12-01 | Migración `mensajes_contacto` | Nombre, email, asunto, mensaje, fecha | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 12-02 | Formulario de contacto + validación | Form request y guardado en BD | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 12-03 | Notificación por email | Mailable al recibir un mensaje | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 12-04 | Bandeja de mensajes en dashboard | Listado y lectura de mensajes | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 12-05 | Página pública de Contacto | Basada en `contacto.html` + datos y mapa | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 12-06 | Pruebas de formularios (contacto) | Tests de validación y guardado/email | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |

### Grupo 13 — Consejería pastoral (reservas)

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 13-01 | Migración disponibilidad/horarios | Franjas disponibles para consejería | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 13-02 | Migración `reservas` | Datos del solicitante, franja, estado | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 13-03 | Modelos de reservas | `Disponibilidad`, `Reserva` con validación de cupo | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 13-04 | Flujo público de reserva | Selección de franja libre + confirmación | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 13-05 | Emails de confirmación | Aviso al solicitante y al pastor | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 13-06 | Gestión de reservas en dashboard | Aprobar/cancelar y administrar disponibilidad | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |

### Grupo 14 — Páginas públicas, SEO y cierre

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 14-01 | Home — Hero | Imagen de fondo, título, subtexto, CTA (desde ajustes) | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 14-02 | Home — Bienvenida | Título, texto e imagen | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 14-03 | Home — Horarios y Ubicación | Título/subtítulo/texto + tarjetas de servicios y ministerios con próxima fecha | 2026-06-30 | Terminada | 1.8k tokens / $0.0054 |
| 14-04 | Home — Qué puedes esperar | Tarjetas de credos (nombre + desc. corta + link) | 2026-06-30 | Terminada | 1.8k tokens / $0.0054 |
| 14-05 | Home — Mapa de ubicación | Google Maps con localidad(es) | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 14-06 | Página ¿Quiénes Somos? | Historia (texto fijo), declaración de fe, pastores | 2026-06-30 | Terminada | 2.5k tokens / $0.0075 |
| 14-07 | Navbar y footer dinámicos | Menú/redes/datos desde ajustes | 2026-06-30 | Terminada | 1.2k tokens / $0.0036 |
| 14-08 | Responsive y QA visual | Ajuste contra los HTML de referencia en móvil/desktop | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 14-09 | SEO y metadatos | Títulos, descripciones, Open Graph por página | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |
| 14-10 | Optimización y caché | Caché de config/rutas/vistas, build de producción | 2026-06-30 | Terminada | 1.0k tokens / $0.0030 |

### Grupo 15 — Internacionalización (i18n)

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 15-01 | Estructura de archivos `lang` | Extraer textos a `lang/es`, claves de traducción | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |
| 15-02 | Helper de traducción semiautomática | Proceso para generar borrador `en` desde `es` | 2026-06-30 | Terminada | 1.8k tokens / $0.0054 |
| 15-03 | Selector de idioma | Middleware de locale + switch (preparado para inglés) | 2026-06-30 | Terminada | 1.5k tokens / $0.0045 |

### Grupo 16 — Mantenimiento post-despliegue

| id tarea | tarea | descripción corta | fecha solicitada | status | costo |
|---|---|---|---|---|---|
| 16-01 | Corrección enlaces WhatsApp | Formatear número (regex) y añadir texto pre-rellenado | 2026-07-02 | Terminada | - |
| 16-02 | Corrección logo dinámico | Reemplazar logo hardcodeado por setting `site_logo` | 2026-07-02 | Terminada | - |
| 16-03 | Seeders de exportación a PROD | Crear `SettingsImportSeeder` e `InitialDataImportSeeder` | 2026-07-02 | Terminada | - |
| 16-04 | Soporte Plesk / Nginx | Resolver error 404 mediante reglas Nginx directas | 2026-07-02 | Terminada | - |
