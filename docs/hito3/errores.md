# Registro de errores corregidos (Hito 3)

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | `composer install` fallaba: "lock file does not contain a compatible set of packages" | Al clonar el repo en otra PC con PHP 8.3 | El `composer.lock` se generó con PHP 8.4 y fijó Symfony 8 (requiere PHP ≥ 8.4). Se ejecutó `composer update` para regenerarlo compatible con PHP 8.3 | `chore: actualiza composer.lock compatible con PHP 8.3` (hash: ) |
| 2 | Los commits aparecían a nombre de otra persona (RomelSalvador) | Al ver el último commit en GitHub | Git usaba la identidad global de la PC. Se configuró `user.name` y `user.email` en el proyecto y se reescribió el autor | (hash: ) |
| 3 | Composer no podía descomprimir Laravel ("zip extension missing") | Al ejecutar el script de instalación en Windows | El PHP de XAMPP no tenía `extension=zip`. Se habilitó la extensión / se usó la terminal de Laragon | n/a (configuración del entorno) |
| 4 | `php artisan migrate` avisaba que no existía `database.sqlite` | Al migrar en el clon nuevo | El archivo SQLite no se sube a GitHub. Se aceptó crearlo (`yes`) | n/a (configuración del entorno) |

Agrega aquí cualquier error nuevo que encuentres durante el Hito 3 (con su commit).
