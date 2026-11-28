# Marichan's Maid Café - versión para GitHub Pages

## Qué contiene
- `docs/index.html`: menú convertido a HTML estático (sin Blade ni PHP).
- `docs/css/menu.css`: estilos del menú.
- `docs/js/menu.js`: carrito y cálculo de descuento.
- `docs/images/`: ubicación para el logo.

## Antes de publicar
1. Copiá el logo de tu proyecto Laravel desde `public/images/logo.png`.
2. Pegalo en `docs/images/` y verificá que se llame `logo.png`.
3. En la raíz del repositorio, conservá la carpeta `docs`.

## Publicar con GitHub Pages
1. Subí los cambios a GitHub.
2. En GitHub abrí Settings > Pages.
3. En Build and deployment elegí Deploy from a branch.
4. Seleccioná la rama `master` y la carpeta `/docs`.
5. Guardá. GitHub te mostrará la URL pública cuando termine de publicar.

La versión pública usa Bootstrap y Bootstrap Icons desde CDN, y las fuentes desde Google Fonts.
El carrito es solo una calculadora en el navegador: no guarda pedidos ni los envía.
