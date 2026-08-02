# Landing Calabaza DiverLuz

Landing comercial estática para la campaña de Halloween. No utiliza WordPress, Elementor, fuentes externas ni plugins.

## Estructura

- `index.html`: contenido, SEO, Schema.org y estructura de la página.
- `assets/css/styles.css`: estilos responsive.
- `assets/js/main.js`: año del footer y mensajes de envío.
- `assets/images/`: imágenes utilizadas en la landing.
- `assets/documents/`: ficha técnica descargable.
- `contact.php`: recepción del formulario en `info@diverluz.com`.
- `seo/politica-privacidad.html`: política de privacidad.

## Cambiar fotografías

Sustituye el archivo de `assets/images/` conservando su nombre. Si cambias la imagen principal, actualiza también la etiqueta `og:image` y el campo `image` de Schema.org en `index.html`. Mantén imágenes comprimidas y con proporción equivalente para no afectar al encuadre.

## Cambiar textos, precio o producto

Todo el contenido está en `index.html`. Revisa título, descripción, precio, especificaciones, Schema.org, SEO y textos ALT en el mismo cambio. Para añadir un producto nuevo, duplica esta landing en una carpeta propia y cambia los datos de producto, imágenes, PDF y URL canónica; no mezcles referencias técnicas de productos distintos.

## Formulario

El formulario envía a `info@diverluz.com` mediante `contact.php`. Antes de publicar, realizar una prueba real en Hostinger. Si el servidor no permite `mail()`, configurar el envío SMTP del hosting o sustituir el endpoint; no usar servicios externos sin actualizar la política de privacidad.

## Publicación en Hostinger

1. Completa razón social, NIF/CIF y domicilio en `seo/politica-privacidad.html`.
2. Prueba el formulario en un entorno de prueba y confirma la recepción en `info@diverluz.com`.
3. Sube el contenido de la carpeta `landing` a la carpeta `public_html` del dominio en hPanel, conservando las subcarpetas `assets` y `seo`.
4. Comprueba en producción botones, WhatsApp, descarga de PDF, formulario y versión móvil.
5. Cuando existan URLs reales, añade LinkedIn, Instagram y Facebook al footer. No uses enlaces vacíos.
