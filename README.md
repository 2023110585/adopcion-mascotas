# 🐾 Plataforma de Adopción de Mascotas

Lenguaje de Programación III · UDH · Docente: Mg. Omar Sulca Correa

**Integrante:** Sangama Dávalos, Jheison

<<<<<<< HEAD
Aplicación web en Laravel (patrón MVC) que conecta refugios con personas que quieren adoptar una mascota.

## Requisitos
PHP ≥ 8.3, Composer, (opcional) Node. Base de datos por defecto: SQLite (no requiere instalar nada). Para MySQL, ajusta `.env` y puedes usar `database/script.sql` cuando esté disponible.

## Instalación
```bash
composer install            # si falla por versiones de PHP, usa: composer update
cp .env.example .env        # (en Windows: copy .env.example .env)
php artisan key:generate
php artisan migrate --seed  # si pregunta por crear database.sqlite, responde yes
php artisan serve           # http://127.0.0.1:8000
```
Idioma: en `.env` pon `APP_LOCALE=es`. Pruebas: `php artisan test`.

=======
Proyecto Laravel (MVC) con autenticación integrada, vistas Blade sin consultas a BD, navegación por tipo de usuario y paleta de colores.
>>>>>>> origin/main
## Credenciales de PRUEBA (solo datos de prueba)
| Tipo | Correo | Contraseña |
|---|---|---|
| Administrador | admin@adopcion.test | Admin12345 |
| Adoptante | adoptante@adopcion.test | Adoptante12345 |

El registro público (`/register`) crea siempre usuarios **adoptante**.

## Avance por hito

### Hito 1 · Base del sistema
- Registro, inicio y cierre de sesión; páginas de bienvenida y dashboards por rol.
- Roles `admin` y `adoptante` + invitado; middleware `role` (`CheckRole`): el invitado va al login y otro tipo de usuario recibe **403**.
- Layout común, vistas por módulo (`resources/views/admin/`, `resources/views/adoptante/`), paleta en variables CSS (`public/css/app.css`, ver `docs/branding.md`).
- Matriz de navegación: `docs/matriz-navegacion.md`. Diagramas UML: `docs/diagramas/`.

### Hito 2 · Módulo del adoptante con datos reales
- Modelos `Mascota` y `Solicitud`, migraciones y `MascotaSeeder`.
- El catálogo (con filtros), el detalle, el envío de solicitudes, *Mis solicitudes* y el perfil leen y guardan en la base de datos. Ver `docs/hito2/`.

### Hito 3 · Módulo del administrador (en progreso)
- ✅ **Gestión de mascotas** (`Admin\MascotaController`): registrar, editar, cambiar estado y eliminar, con validación. No se elimina una mascota que tenga solicitudes.
- ✅ **Panel del administrador** con cifras reales de la base de datos.
- ⏳ Pendiente: gestión de solicitudes (aceptar/rechazar), coordinación de entrevistas, notificaciones, fotografías e historial de adopciones.

## Estructura MVC
Ruta (`routes/web.php`) → Controlador → Modelo (acceso a datos) → Vista Blade (solo presenta datos).