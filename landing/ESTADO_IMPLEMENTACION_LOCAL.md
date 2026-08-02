# Estado de la implementación local de DiverLuz

**Fecha de congelación:** 23 de julio de 2026  
**Rama de trabajo:** `codex/diverluz-fase1`  
**Estado:** implementación local autónoma, no publicada y pendiente de identificar el sistema utilizado en producción.

## 1. Archivos modificados

- `index.html`
- `assets/css/overrides.css`
- `assets/js/main.js`
- `contact.php`
- `seo/politica-privacidad.html`
- `ESTADO_IMPLEMENTACION_LOCAL.md` (documento de estado)

No se ha modificado el Excel ni se ha publicado contenido en Hostinger.

## 2. Cambios contenidos en la versión local

- Separación de tres recorridos comerciales:
  - Compra particular.
  - Compra profesional.
  - Alquiler para campañas.
- Creación de tarjetas diferenciadas para cada modalidad.
- Actualización de los CTAs para dirigir al recorrido correspondiente.
- Configuración de enlaces de WhatsApp con mensajes específicos para compra particular, compra profesional y alquiler.
- Ampliación del formulario con:
  - Modalidad solicitada.
  - Unidades aproximadas.
  - Localidad o código postal.
- Adaptación de `contact.php` para validar la modalidad e incluir los nuevos campos en el correo.
- Incorporación de información RGPD por capas y marcadores para los datos legales pendientes.
- Creación del bloque «¿Por qué elegir DiverLuz?».
- Ajustes responsive para evitar solapamientos y desbordamientos en el hero, los CTAs y las tarjetas.

## 3. Aspectos que todavía requieren corrección

- **El precio final del Pack de 3 debe ser 69,90 €, no 74,70 €.** La versión local congelada todavía muestra 74,70 € y 24,90 € por unidad. Debe corregirse únicamente cuando se autorice reanudar los cambios.
- Confirmar cómo debe comunicarse el precio de 69,90 €: precio total, precio unitario equivalente, IVA, vigencia de lanzamiento y PVP de referencia.
- Los metadatos y el Schema mantienen información comercial anterior porque SEO y Schema quedaron fuera de la Fase 1.
- Validar las condiciones de transporte para particulares.
- Definir tarifas, cantidades mínimas y condiciones para compra profesional.
- Definir zona de servicio, cantidades mínimas, disponibilidad y condiciones del alquiler.
- Validar legalmente los textos de privacidad antes de publicar.
- Probar el procesamiento real del formulario en un servidor PHP.

## 4. Datos legales pendientes

- Razón social o nombre legal del responsable del tratamiento.
- NIF/CIF.
- Domicilio legal completo.
- Identificación de encargados de tratamiento, si existen.
- Existencia o inexistencia de transferencias internacionales.
- Plazo definitivo de conservación de los contactos.
- Validación profesional de la política de privacidad y del consentimiento del formulario.

Los marcadores pendientes están visibles en el formulario y en `seo/politica-privacidad.html`.

## 5. Pruebas locales realizadas

- Renderizado visual mediante Chrome en modo headless.
- Revisión visual completa en resoluciones de escritorio y móvil.
- Revisión de hero, rutas comerciales, galerías, producto, bloque diferencial, formulario y footer.
- Validación sintáctica de `assets/js/main.js` con Node.js.
- Comprobación de identificadores únicos y anclas internas.
- Comprobación de enlaces y archivos locales referenciados.
- Decodificación y revisión de los cinco enlaces de WhatsApp.
- Verificación del número de WhatsApp: `+34 660 740 794`.
- Comprobación de correspondencia entre los campos del formulario y su tratamiento en `contact.php`.
- Búsqueda de CTAs antiguos, referencias visibles al Pack de 2 y precios comerciales desactualizados en el contenido principal.
- Corrección de un solapamiento del título con la navegación en escritorio.
- Corrección del riesgo de desbordamiento horizontal del hero y sus CTAs en móvil.

## 6. Pruebas no realizadas

- No se ha podido ejecutar `php -l` porque PHP no está instalado en el entorno local.
- No se ha probado el envío real mediante `mail()`.
- No se ha confirmado la recepción de formularios en `info@diverluz.com`.
- No se ha probado la landing en un servidor de preproducción.
- No se ha realizado validación en navegadores y dispositivos físicos.
- No se ha realizado auditoría SEO, Schema, robots, sitemap, Analytics, Search Console, Lighthouse, Cloudflare ni rendimiento.
- No se ha accedido a Hostinger ni se ha comparado la implementación local con producción.

## 7. Relación con la web publicada

No existe confirmación de que `DIVERLUZ/landing` sea una copia, exportación o versión equivalente de la landing actualmente publicada. Es una implementación local autónoma preparada con HTML, CSS, JavaScript y PHP.

Antes de plantear cualquier publicación debe identificarse cuál de estos escenarios utiliza el dominio:

### A. Hostinger Website Builder

La versión publicada se administra mediante el constructor visual de Hostinger. En este escenario, los archivos locales no forman parte del proyecto del constructor y no deben subirse como sustitución directa. Los cambios tendrían que reproducirse en el constructor o abordarse como una migración completa y expresamente aprobada.

### B. Alojamiento HTML/PHP tradicional

La web publicada se sirve desde archivos alojados directamente en el hosting, previsiblemente dentro de `public_html` o de otra raíz documental. En este escenario, los archivos locales podrían servir como base, pero solo después de descargar, respaldar y comparar la versión real del servidor.

## 8. Riesgos de sustituir producción sin verificar el sistema

- Sobrescritura o pérdida de contenido que solo exista en producción.
- Pérdida de formularios, integraciones, configuración de dominio o ajustes administrados por Website Builder.
- Incompatibilidad entre publicaciones del constructor y archivos subidos manualmente.
- Reaparición de la versión anterior si Website Builder vuelve a publicar.
- Rutas rotas de imágenes, documentos, enlaces o páginas legales.
- Fallo del formulario por incompatibilidad de `mail()` o falta de configuración SMTP.
- Publicación de precios o condiciones comerciales todavía pendientes de corrección.
- Publicación de textos legales incompletos.
- Falta de una vía rápida de restauración.

## 9. Procedimiento recomendado

1. Identificar si producción utiliza Website Builder o alojamiento HTML/PHP.
2. No modificar producción durante la identificación.
3. Crear una copia de seguridad completa:
   - Proyecto del Website Builder, si el sistema lo permite.
   - Archivos y bases de datos del alojamiento.
   - Configuración relevante del dominio y del correo.
4. Descargar la versión publicada y compararla con `DIVERLUZ/landing`.
5. Inventariar contenido, integraciones y configuraciones que deban conservarse.
6. Crear un subdominio o directorio de preproducción aislado.
7. Corregir allí el precio del Pack de 3 a 69,90 € y completar los datos comerciales y legales autorizados.
8. Probar navegación, responsive, enlaces, WhatsApp, documentos y formulario con recepción real.
9. Obtener aprobación explícita de la versión de preproducción.
10. Preparar una publicación reversible, conservando intacta la copia anterior.
11. Publicar dentro de una ventana controlada.
12. Ejecutar comprobaciones posteriores y restaurar la copia si aparece una incidencia crítica.

## 10. Decisión pendiente

El proyecto queda detenido en esta rama, sin commit, sin fusión y sin despliegue, hasta recibir confirmación sobre el sistema utilizado por Hostinger y una autorización expresa para continuar.
