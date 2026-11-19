# Matriz de navegación

| Ruta | Nombre | Invitado | Adoptante | Administrador | Controlador |
|---|---|:-:|:-:|:-:|---|
| `/` | welcome | ✅ | ✅ | ✅ | HomeController@welcome |
| `/register` | register | ✅ | ↪ panel | ↪ panel | Auth\RegisterController |
| `/login` | login | ✅ | ↪ panel | ↪ panel | Auth\LoginController |
| `/logout` (POST) | logout | ❌ → login | ✅ | ✅ | Auth\LoginController@destroy |
| `/dashboard` | dashboard | ❌ → login | ↪ /adoptante | ↪ /admin | HomeController@dashboard |
| `/admin` | admin.dashboard | ❌ → login | 🚫 403 | ✅ | Admin\DashboardController |
| `/admin/mascotas` (+ `/crear`, `/{id}/editar`) | admin.mascotas.* | ❌ → login | 🚫 403 | ✅ | Admin\MascotaController |
| `/admin/solicitudes` (+ `/{id}`, aceptar/rechazar) | admin.solicitudes.* | ❌ → login | 🚫 403 | ✅ | Admin\SolicitudController |
| `/admin/entrevistas` (+ `/programar`) | admin.entrevistas.* | ❌ → login | 🚫 403 | ✅ | Admin\EntrevistaController |
| `/adoptante` | adoptante.dashboard | ❌ → login | ✅ | 🚫 403 | Adoptante\DashboardController |
| `/adoptante/catalogo` (+ `/{mascota}` detalle) | adoptante.catalogo.* | ❌ → login | ✅ | 🚫 403 | Adoptante\CatalogoController |
| `/adoptante/solicitudes` (+ `/nueva`) | adoptante.solicitudes.* | ❌ → login | ✅ | 🚫 403 | Adoptante\SolicitudController |
| `/adoptante/perfil` | adoptante.perfil.* | ❌ → login | ✅ | 🚫 403 | Adoptante\PerfilController |

Protección real en `routes/web.php` con middleware `auth` + `role:admin` / `role:adoptante` (`app/Http/Middleware/CheckRole.php`); el menú (`@guest`, `@auth`, `isAdmin()`) solo oculta enlaces.

## Menú por tipo de usuario
- **Invitado:** Inicio · Iniciar sesión · Registrarse
- **Adoptante:** Mi panel · Catálogo · Mis solicitudes · Mi perfil · Cerrar sesión
- **Administrador:** Panel · Mascotas · Solicitudes · Entrevistas · Cerrar sesión
