# Music Premium PRO 2.0

## Archivos
- `index.html`: reproductor elegante, adaptable a móvil/PC.
- `Music/`: coloca aquí tus archivos MP3.
- `generate_catalog.py`: genera automáticamente `music.json`.
- `.github/workflows/pages.yml`: genera catálogo y publica GitHub Pages en cada push a `main`.
- `assets/default-cover.svg`: portada de reserva.

## Instalación en GitHub Pages
1. Sube estos archivos a un repositorio GitHub, manteniendo la estructura.
2. Copia tus MP3 dentro de `Music/`.
3. En GitHub, entra a Settings → Pages y selecciona **GitHub Actions** como fuente.
4. Haz commit y push a la rama `main`. El workflow crea `music.json` y publica el sitio.
5. Para añadir música más adelante, añade los MP3 a `Music/` y haz commit/push. El catálogo se actualizará solo; no edites el HTML.

## Portadas
El reproductor lee la imagen incrustada en los metadatos ID3 del MP3 usando jsmediatags en el navegador. No todos los MP3 tienen portada interna; en esos casos se muestra la portada de reserva.

## Nota
GitHub Pages es estático: el catálogo se actualiza al publicar un cambio en el repositorio, no al copiar archivos a un servidor en vivo. La música debe ser tuya o contar con los derechos correspondientes.
