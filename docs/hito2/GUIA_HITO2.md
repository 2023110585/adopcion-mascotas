# Guía Hito 2 (presentación jueves 12/11/2026)

## 1. Aplicar los archivos del Hito 2 al proyecto
Con el proyecto Hito 1 funcionando, desde la terminal de Laragon (ajusta las rutas):
```
cd C:\laragon\www\hito1-adopcion-mascotas\hito1\adopcion-mascotas
git switch develop
git switch -c feature/modulo-cliente
xcopy "C:\RUTA\hito2\overlay\*" . /E /Y /I
php artisan migrate
php artisan db:seed
php artisan test
php artisan serve
```
`migrate` crea las tablas `mascotas` y `solicitudes`; `db:seed` carga mascotas de prueba (no borra usuarios).

## 2. Commits (mínimo 6, en DISTINTOS DÍAS)
Haz commit por partes, a medida que revisas cada una (hoy, mañana y el día de la entrega):
```
git add database/migrations app/Models
git commit -m "feat: agrega modelos y migraciones de mascotas y solicitudes"
git add database/seeders
git commit -m "feat: agrega seeder de mascotas de prueba"
git add app/Http/Controllers/Adoptante routes
git commit -m "feat: conecta catálogo y solicitudes del adoptante a la base de datos"
git add resources/views
git commit -m "feat: vistas de catálogo, detalle y solicitud con datos reales"
git add tests
git commit -m "test: agrega pruebas del módulo del adoptante"
git add docs
git commit -m "docs: agrega evidencias, avance y casos de prueba del hito 2"
git push -u origin feature/modulo-cliente
```
Cuando agregues capturas, video o correcciones, haz más commits (fix:, docs:).

## 3. Pull request a main
En GitHub: Compare & pull request → base `main` ← `feature/modulo-cliente` → Merge. (Si prefieres pasar por `develop`, haz primero PR a `develop` y luego de `develop` a `main`.)

## 4. Evidencias
- Capturas: guárdalas en `docs/hito2/capturas/` (numeradas, ver `informe-evidencias.docx`).
- Completa `docs/hito2/pruebas.docx` (resultado obtenido y estado), `docs/hito2/avance.docx` (commit/PR) y añade filas a `docs/bitacora.docx` con **Tiempo** (plantilla en `bitacora-plantilla.docx`).
- Dato en la base de datos: ábrelo con HeidiSQL (Laragon → Database) o DB Browser for SQLite, archivo `database/database.sqlite`, tabla `solicitudes`.
- Video 1–2 min: graba la pantalla (Win+G o OBS), recorre ingresar → catálogo → detalle → solicitar → mis solicitudes. Súbelo a YouTube (no listado) o Drive y pon el enlace en el informe y en el Classroom.
- Guarda el informe final (Word/PDF) en `docs/hito2/`.

## 5. Antes de entregar
Clona el repo en una carpeta nueva, ejecuta `composer install`, `.env`, `php artisan key:generate`, `php artisan migrate --seed` y comprueba que corre. Confirma que `omar.sulca@udh.edu.pe` es colaborador.
