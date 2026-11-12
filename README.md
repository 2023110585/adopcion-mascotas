# 🐾 Plataforma de Adopción de Mascotas · Hito 1

Lenguaje de Programación III · UDH · Docente: Mg. Omar Sulca Correa

**Integrantes:** Sangama Dávalos, Jheison · _(agrega aquí al resto del equipo)_

Proyecto Laravel (MVC) con autenticación integrada, vistas Blade sin consultas a BD, navegación por tipo de usuario y paleta de colores.

## Requisitos
PHP ≥ 8.2, Composer, (opcional) Node. Base de datos por defecto: SQLite (no requiere instalar nada). Para MySQL, ajusta `.env`.

## Instalación
```bash
composer install
cp .env.example .env        # (en Windows: copy .env.example .env)
php artisan key:generate
php artisan migrate --seed
php artisan serve           # http://127.0.0.1:8000
```
Idioma: en `.env` pon `APP_LOCALE=es`.

## Credenciales de PRUEBA (solo datos de prueba)
| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | admin@adopcion.test | Admin12345 |
| Adoptante | adoptante@adopcion.test | Adoptante12345 |

El registro público (`/register`) crea siempre usuarios **adoptante**.

## Qué incluye
- Registro, login y logout (`app/Http/Controllers/Auth`), páginas de bienvenida y dashboards por rol.
- Roles `admin` y `adoptante` + invitado; middleware `role` (`CheckRole`) → invitado va a login, otro tipo recibe **403**.
- Vistas por módulo: `resources/views/admin/`, `resources/views/adoptante/`, layout común en `layouts/app.blade.php`.
- Tablas con datos de ejemplo (arreglos en los controladores); formularios con `@csrf` y errores de validación (aún no guardan).
- Paleta en variables CSS (`public/css/app.css`), documentada en `docs/branding.md`.
- Matriz de navegación: `docs/matriz-navegacion.md`. Diagramas UML: `docs/diagramas/`.
- Pruebas: `php artisan test`.

## Hito 2 · Módulo del adoptante con datos reales
Modelos `Mascota` y `Solicitud` (+ migraciones y `MascotaSeeder`). El catálogo (con filtros), el detalle, el envío de solicitudes, *Mis solicitudes* y el perfil leen y guardan en la base de datos. Ver `docs/hito2/`.
Tras clonar: `php artisan migrate --seed`.

## Estructura MVC
Ruta (`routes/web.php`) → Controlador → Vista Blade (la vista solo presenta datos).
