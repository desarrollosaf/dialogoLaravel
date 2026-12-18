# Diálogo: Nacionalidad única

Página estática de Diálogo, el blog del Congreso del Estado de México. HTML, CSS y JS sin dependencias ni compilación: abrir `index.html` o servir la carpeta con `python3 -m http.server`.

## Estructura
- `index.html`: contenido completo. Los ajustes propios de cada bloque van en `style`.
- `css/styles.css`: estilos compartidos. `.in` contenedor de 1100px, `.t` párrafo, `.bar` franja de título, `.k` tarjeta de punto clave, `.a` argumento, `.two` rejilla de dos columnas, `.px` marco de parallax: la `img[data-parallax]` interior mide 150 % de alto (vertical) o 125 % de ancho con `data-parallax="x"` (lateral). Corte móvil: 760px.
- `js/main.js`: animación de entrada de `[data-reveal]`, revelado del hero con `[data-open]` y parallax de `[data-parallax]`; todo respeta `prefers-reduced-motion`.
- `assets/`: ilustraciones del PDF original, textura y logotipos.

## Diseño
- Tipografías: Anton (títulos) y Jost (texto), desde Google Fonts.
- Colores: azul `#4b6183`, fondo `#b1e7ed`, tarjeta clara `#eefafb`, texto `#10151d`.

## Contenido
El texto es institucional y viene del PDF «Blog Nacionalidad única» (texto: Jenny Sadot García Jaramillo; diseño: Erwin Ritschl Galeazzi). No reescribirlo sin autorización.

Erratas ya corregidas respecto al PDF: «con el país», «sean en beneficio de», «por qué».

Por validar con la autora:
- «gobernatura» en la entrada; el resto del texto usa «gubernatura».
- Punto y coma en «La renuncia a otra nacionalidad antes del registro de una candidatura; se extiende…».
