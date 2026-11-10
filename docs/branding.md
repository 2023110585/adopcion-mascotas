# Branding · Paleta de colores (Hito 1)

Plataforma de Adopción de Mascotas. Solo colores (no se evalúan logotipos ni tipografías).
Los colores están definidos **una sola vez** como variables CSS en `public/css/app.css` (`:root`); las vistas no contienen códigos HEX.

| Rol | Variable CSS | HEX | Uso |
|---|---|---|---|
| Primario (verde azulado) | `--color-primario` | `#1F6F5C` | Encabezado/menú, botones, cifras |
| Primario oscuro (hover) | `--color-primario-oscuro` | `#17574A` | Hover de botones y menú |
| Secundario (azul) | `--color-secundario` | `#2B4C7E` | Títulos, enlaces, pie de página |
| Acento (naranja cálido) | `--color-acento` | `#F2A03D` | Insignia de rol, botón de acción destacada |
| Fondo | `--color-fondo` | `#FAF7F2` | Fondo de la página |
| Texto | `--color-texto` | `#1F2933` | Texto general |
| Superficie | `--color-superficie` | `#FFFFFF` | Tarjetas, tablas, campos |
| Cabecera de tabla | `--color-tabla-cabecera` | `#E3F0EC` | Encabezados de tablas |
| Error | `--color-error` | `#B3261E` | Mensajes de validación |

## Verificación de legibilidad (contraste WCAG)

Mínimo recomendado AA: 4.5:1 para texto normal.

| Texto | Fondo | Contraste | Resultado |
|---|---|---|---|
| Blanco `#FFFFFF` | Primario `#1F6F5C` | 6.02:1 | ✅ AA |
| Blanco `#FFFFFF` | Primario oscuro `#17574A` | 8.40:1 | ✅ AAA |
| Blanco `#FFFFFF` | Secundario `#2B4C7E` | 8.61:1 | ✅ AAA |
| Texto `#1F2933` | Acento `#F2A03D` | 6.94:1 | ✅ AA |
| Texto `#1F2933` | Fondo `#FAF7F2` | 13.81:1 | ✅ AAA |
| Texto `#1F2933` | Cabecera tabla `#E3F0EC` | 12.61:1 | ✅ AAA |
| Primario `#1F6F5C` | Fondo `#FAF7F2` | 5.64:1 | ✅ AA |
| Secundario `#2B4C7E` | Fondo `#FAF7F2` | 8.06:1 | ✅ AAA |

> Nota: el texto blanco sobre el acento naranja NO se usa (contraste insuficiente); sobre el acento se usa el color de texto oscuro.
