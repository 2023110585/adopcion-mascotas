# Casos de prueba manuales (Hito 3)

Ejecuta cada caso en el sistema y completa *Obtenido* y *Estado* (Aprobado / Fallido).

| N.º | Caso | Pasos | Esperado | Obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Registrar mascota válida | Admin → Mascotas → Registrar; llenar todo; Guardar | Mensaje de éxito; aparece en la tabla | | |
| 2 | Registrar mascota con nombre vacío | Dejar nombre vacío y Guardar | Error de validación; no se guarda | | |
| 3 | Editar estado de mascota | Editar una mascota → estado "Adoptada" → Guardar | Estado actualizado en la tabla | | |
| 4 | Eliminar mascota con solicitudes | Eliminar una mascota que tiene solicitudes | Error: no se puede eliminar | | |
| 5 | Enviar solicitud (adoptante) | Catálogo → Ver detalles → Solicitar; llenar y enviar | Éxito; aparece como Pendiente | | |
| 6 | Aceptar solicitud | Admin → Solicitudes → Revisar → Aceptar | Solicitud Aceptada y mascota "En proceso" | | |
| 7 | Rechazar solicitud | Admin → revisar otra solicitud → Rechazar | Solicitud Rechazada | | |
| 8 | Evaluar solicitud ya evaluada | Intentar aceptar una solicitud rechazada | No permite; muestra error | | |
| 9 | Programar entrevista | Solicitud aceptada → Programar entrevista; llenar | Éxito; aparece en Entrevistas | | |
| 10 | Entrevista con fecha pasada | Programar con fecha de ayer | Error de validación | | |
| 11 | Adoptante ve su entrevista | Iniciar como adoptante → Mis solicitudes | Se ve fecha, hora y tipo | | |
| 12 | Acceso cruzado | Adoptante abre /admin/mascotas | Error 403 | | |
