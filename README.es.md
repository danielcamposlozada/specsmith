<div align="center">
  <img src=".github/assets/icon.png" width="112" alt="Ícono de Specsmith">
  <h1>Specsmith</h1>
  <p><b>Escribe la ficha de cada producto de WooCommerce a partir del título. Con reglas, sin IA.</b></p>
  <p>
    <a href="https://github.com/danielcamposlozada/specsmith/releases/latest"><img src="https://img.shields.io/github/v/release/danielcamposlozada/specsmith?style=flat-square&color=1f3fe0" alt="Última versión"></a>
    <img src="https://img.shields.io/badge/WordPress-6.0%2B-000?style=flat-square" alt="WordPress 6.0+">
    <img src="https://img.shields.io/badge/WooCommerce-7.0%2B-000?style=flat-square" alt="WooCommerce 7.0+">
    <img src="https://img.shields.io/badge/PHP-7.4%2B-000?style=flat-square" alt="PHP 7.4+">
    <img src="https://img.shields.io/badge/IA-ninguna-1f3fe0?style=flat-square" alt="Sin IA">
    <a href="LICENSE"><img src="https://img.shields.io/github/license/danielcamposlozada/specsmith?style=flat-square" alt="Licencia MIT"></a>
  </p>
  <p><a href="README.md">English</a> · <b>Español</b></p>
  <img src=".github/assets/panel.png" width="900" alt="Panel de Specsmith en el administrador de WooCommerce: lista de productos con su tipo detectado y puntajes SEO, GEO y AEO">
</div>

**Specsmith es un plugin gratuito de WordPress que escribe la descripción, el resumen, los atributos, el título SEO, la meta descripción, el texto alternativo de la imagen y las preguntas frecuentes de cada producto de WooCommerce a partir de su título, con reglas y plantillas en lugar de IA.** No necesita clave de API, no envía datos a ningún lado, no cuesta nada por producto y da el mismo resultado cada vez. Puntúa cada ficha de 0 a 10 en **SEO**, **GEO** (buscadores con IA) y **AEO** (motores de respuesta y fragmentos destacados), para que veas qué falta antes de publicar.

## ¿Por qué Specsmith?

- **Sin IA, sin sorpresas.** Los generadores con IA inventan especificaciones, cambian el tono y cobran por llamada. Specsmith solo usa lo que está en el título y en tus ajustes: nunca inventa una garantía, un precio ni una característica.
- **Pensado para catálogos de cientos de productos.** Los seleccionás en la lista, elegís *Generar ficha Specsmith* y listo. Cada producto se deshace con un clic.
- **Escrito para que lo citen.** Cada ficha abre con una respuesta directa de 30 a 65 palabras, usa subtítulos en forma de pregunta, suma una tabla de datos y publica datos estructurados `FAQPage`: el formato que citan los buscadores y las IA.
- **Seguro por defecto.** *Solo completar lo vacío* nunca toca lo que escribiste. Los atributos existentes no se modifican. Se guarda una copia del estado original, así que *Deshacer* siempre vuelve a él.

## Funciones

### Lee el título
- Detecta el tipo de producto (memoria RAM, SSD, disco rígido, monitor, fuente, gabinete, placa madre, placa de video, procesador, PC armada, notebook, auriculares, mouse, teclado) por la primera palabra clave que aparece; el resto usa una plantilla genérica.
- Extrae marca, modelo, capacidad, velocidad, interfaz, tamaño, frecuencia, potencia y más con expresiones regulares.
- Limpia los títulos de proveedor: `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` pasa a *SSD M.2 1TB ADATA Legend 900 4x4 7000 MB/s*.

### Escribe la ficha
- Párrafo de definición, resumen corto, *para quién es*, ventajas, tabla técnica, respuestas de garantía y pago, y cierre con llamada a la acción.
- Título SEO (máx. 60 caracteres) y meta descripción (máx. 160), texto alternativo de imagen y atributos creados con las especificaciones encontradas.
- De 3 a 5 preguntas frecuentes por tipo, en texto visible y en JSON-LD `FAQPage`.

### La puntúa para buscadores e IA
- Listas de control separadas para SEO, GEO y AEO, en el editor del producto y en una columna de la lista.
- Funciona con **SiteSEO, SEOPress, Yoast SEO y Rank Math**; sin ninguno, Specsmith imprime su propio título y descripción.

### Queda en tus manos
- Vista previa de cualquier título en *Probar un título*, sin tocar productos.
- Plantillas editables por tipo, con `{variables}` y `[[bloques opcionales]]` que desaparecen si falta el dato.
- Acciones en lote, modos *completar* o *reemplazar* y *Deshacer* por producto.

## Galería

#### Probá cualquier título antes de tocar un producto
![Probar un título: tipo detectado, datos extraídos, título SEO, meta descripción, resumen y vista previa de la descripción](.github/assets/probar.png)

#### Lista de control SEO, GEO y AEO dentro del editor del producto
<img src=".github/assets/metabox.png" width="360" alt="Caja de Specsmith en el editor de producto de WooCommerce con puntaje 9, 10, 10, lista de control y botones Generar, Regenerar y Deshacer">

#### El resultado en la página del producto
![Página de producto de WooCommerce con la descripción generada, subtítulos en forma de pregunta y tabla técnica](.github/assets/product-page.png)

#### Plantillas y ajustes editables
![Pestaña Plantillas con el editor de la plantilla de SSD](.github/assets/templates.png)
![Pestaña Ajustes con nombre de la tienda, garantía, factura, pagos y retiro](.github/assets/settings.png)

## Instalación

1. Descargá `specsmith-1.1.0.zip` desde la [última versión](https://github.com/danielcamposlozada/specsmith/releases/latest).
2. En WordPress andá a **Plugins → Añadir nuevo → Subir plugin**, elegí el zip y activalo.
3. Abrí **WooCommerce → Specsmith**.

## Uso

1. **Ajustes:** cargá solo datos ciertos (nombre de la tienda, garantía, factura, pagos, retiro). Se publican en cada producto.
2. **Probar un título:** pegá el título de un producto y revisá la ficha que saldría.
3. **Panel:** tildá los productos sin descripción, elegí *Solo completar lo vacío* o *Reemplazar* y tocá **Generar**. También sirve la acción en lote de **Productos**.
4. **Revisión:** abrí un producto y mirá su puntaje SEO, GEO y AEO. Con una imagen destacada con texto alternativo llegás a 10/10/10.
5. **Deshacer:** el enlace *Deshacer la ficha* del editor devuelve el estado original.

## Actualizaciones

Specsmith muestra el aviso habitual de *actualización disponible* en **Plugins** cuando aparece un [release](https://github.com/danielcamposlozada/specsmith/releases) nuevo, y funciona con las actualizaciones automáticas de WordPress. Se apaga en **Specsmith → Ajustes**.

## Ajustes precargados en muchos sitios

Las agencias pueden dejar los datos de cada tienda (garantía, factura, pagos, retiro) sin tipearlos sitio por sitio. Se pone un `specsmith-config.json` en `wp-content/`, fuera de la carpeta del plugin para que las actualizaciones no lo toquen:

```json
{ "tienda": "Mi tienda", "garantia_comp": "6 meses", "garantia_pc": "12 meses",
  "factura": "Hacemos factura A y B", "pagos": "…", "retiro": "…" }
```

Lo que se guarda a mano en **Ajustes** tiene prioridad sobre el archivo. También sirve el filtro `specsmith_defaults`.

## Requisitos

WordPress 6.0+, WooCommerce 7.0+ y PHP 7.4+. Sin servicios externos y sin cookies. El único pedido de red es una consulta opcional de actualizaciones a la API pública de GitHub (mirá *Actualizaciones*).

## Preguntas frecuentes

**¿Specsmith usa IA?**
No. Es un lector de títulos más un motor de plantillas. El mismo título y los mismos ajustes dan siempre el mismo texto.

**¿Pisa mis descripciones?**
No en el modo por defecto, que solo completa lo vacío. En modo *Reemplazar* sobrescribe descripción, resumen y campos SEO, y *Deshacer* trae de vuelta tu original.

**¿En qué idiomas escribe?**
Las plantillas incluidas están en español rioplatense. Cada frase es una plantilla editable en **Specsmith → Plantillas**.

**¿Manda mis datos a algún lado?**
No sale ningún dato de tu tienda. El único pedido es la consulta de actualizaciones a la API pública de GitHub, cada 12 horas, que podés apagar en **Ajustes**. Los enlaces de las pantallas solo se abren si hacés clic.

**¿Genera las imágenes?**
Todavía no. Completa el texto alternativo a partir del título; el manejo de imágenes está en la hoja de ruta.

## Contribuir

Se aceptan issues y pull requests; mirá [CONTRIBUTING.md](CONTRIBUTING.md). ¿Un título con tipo o dato mal detectado? [Abrí un issue](https://github.com/danielcamposlozada/specsmith/issues/new/choose) con el título y el resultado.

## Créditos

Diseñado y desarrollado por **[Daniel Campos Lozada](https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith)** en el [Laboratorio de Noamdan](https://noamdan.com/laboratorio?utm_source=github&utm_medium=readme&utm_campaign=specsmith). Nació de trabajo real con catálogos en **[Abrandados | Brand Growth Company](https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith)**, la agencia que lo usa en sus tiendas WooCommerce. *Creamos marcas que se instalan y crecen.*

<p align="center">
  <a href="https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/noamdan-logo-light.svg"><img src=".github/assets/noamdan-logo.svg" height="46" alt="Noamdan"></picture></a>
  &nbsp;&nbsp;&nbsp;&nbsp;
  <a href="https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/abrandados-logo-light.svg"><img src=".github/assets/abrandados-logo.svg" height="46" alt="Abrandados | Brand Growth Company"></picture></a>
</p>

## Licencia

[MIT](LICENSE) © 2026 Daniel Campos Lozada (Noamdan).
