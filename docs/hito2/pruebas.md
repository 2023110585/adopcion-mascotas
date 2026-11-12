# Casos de prueba manuales

Completa *Resultado obtenido* y *Estado* tras ejecutar cada caso.

| N.º | Caso | Pasos | Esperado | Obtenido | Estado |
|---|---|---|---|---|---|
| 1 | Registrar solicitud válida | Iniciar sesión como adoptante → Catálogo → Ver detalles → Solicitar adopción → llenar todos los campos → Enviar | Redirige a Mis solicitudes con mensaje de éxito y la solicitud aparece como Pendiente |   |   |
| 2 | Registrar solicitud con campo vacío | Abrir Nueva solicitud, dejar la dirección vacía y enviar | Muestra error de validación y no guarda |   |   |
| 3 | Teléfono inválido | Escribir 123 en teléfono y enviar | Error: el teléfono debe tener 9 dígitos |   |   |
| 4 | Solicitud duplicada | Enviar otra solicitud para la misma mascota | Error: Ya enviaste una solicitud para esta mascota |   |   |
| 5 | Filtrar catálogo por especie | En Catálogo elegir Gato y filtrar | Solo se listan gatos disponibles |   |   |
| 6 | Mascota adoptada no aparece | Revisar el catálogo | No aparece Luna (estado Adoptada) |   |   |
| 7 | Actualizar perfil | Mi perfil → cambiar teléfono → Actualizar | Mensaje de éxito; al recargar el dato permanece |   |   |
| 8 | Acceso de administrador al módulo cliente | Iniciar como admin y abrir /adoptante/catalogo | Error 403 |   |   |
