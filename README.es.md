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

**Specsmith es un plugin gratuito y de código abierto (MIT) para WordPress que escribe la ficha de cada producto de WooCommerce a partir de su título, con reglas y plantillas en lugar de IA.** Completa la descripción, el resumen, los atributos, el título SEO, la meta descripción, el texto alternativo de las imágenes y las preguntas frecuentes. No necesita clave de API y ningún dato de tu tienda sale de tu sitio.

Casi todos los catálogos empiezan igual: unos cientos de productos con un título como `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` y nada más. Sin descripción, sin título SEO, sin texto alternativo. Escribir eso a mano lleva semanas. Un generador con IA es rápido, pero inventa datos y te cobra por cada llamada.

Specsmith toma un tercer camino. Lee el título, deduce qué producto es y escribe la ficha con plantillas que puedes editar. El mismo título con los mismos ajustes da siempre el mismo texto. Lo hice para el catálogo real de una tienda y ahora está abierto para quien lo quiera usar.

> El texto que escribe está en español neutro, con voseo donde corresponde. El motor no depende del idioma: cada frase vive en una plantilla que puedes reescribir en **Specsmith → Plantillas**.

## Por qué usarlo

- **No inventa nada.** Solo usa lo que está en el título y en tus ajustes, así que no se saca de la manga una garantía, un precio ni una característica.
- **Aguanta un catálogo entero.** Marca los productos en la lista, elige *Generar ficha Specsmith* y listo. Cualquier producto se puede deshacer con un clic.
- **Escribe fichas que se pueden citar.** Cada una abre con una respuesta directa de 30 a 65 palabras, usa subtítulos en forma de pregunta, agrega una tabla de datos y publica datos estructurados `FAQPage`. Es el formato que buscadores y asistentes de IA suelen citar.
- **No pisa tu trabajo.** *Solo completar lo vacío* respeta lo que ya escribiste, los atributos existentes nunca se modifican y se guarda una copia del estado original para que *Deshacer* siempre vuelva a él.

## Qué hace

### Lee el título
- Reconoce el tipo de producto (memoria RAM, SSD, disco rígido, pendrive o microSD, monitor, fuente, gabinete, placa madre, placa de video, procesador, PC armada, notebook, auriculares, mouse, mousepad, teclado, cooler o ventilador, webcam, micrófono, joystick, router, impresora) por la primera palabra clave que encuentra. Los cables, adaptadores, productos de limpieza y servicios («armado y configuración de PC») se reconocen como accesorios y no reciben ficha. Todo lo demás usa una plantilla genérica.
- Extrae marca, modelo, capacidad, velocidad, interfaz, tamaño, frecuencia, potencia y más.
- Conoce 190 marcas de hardware, periféricos, impresión, redes y cámaras (con alias como WD → Western Digital) y reconoce líneas como MasterLiquid o SkyHawk. Podés sumar las tuyas en Ajustes.
- Encuentra productos rápido: pestañas Sin descripción, Sin ficha y Con ficha, y búsqueda por nombre o SKU, categoría, tipo detectado, estado e imagen, con columna de precio y orden por precio. Genera la ficha de todo lo que devuelve un filtro, no solo de la página que ves.
- Limpia los títulos de proveedor: `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` pasa a *SSD M.2 1TB ADATA Legend 900 4x4 7000 MB/s*.

### Escribe la ficha
- Un párrafo de definición, un resumen corto, una lista de *para quién es*, beneficios, una tabla técnica, respuestas sobre garantía y pagos, y un cierre con llamada a la acción.
- El título SEO (hasta 60 caracteres), la meta descripción (hasta 160), el texto alternativo de la imagen y los atributos creados con los datos que encontró.
- De tres a cinco preguntas frecuentes por tipo de producto, visibles en la página y como JSON-LD `FAQPage`.

### Puntúa cada producto para buscadores y para IA
- Listas separadas de SEO, GEO y AEO, que se ven en el editor del producto y en una columna de la lista.
- Funciona con **SiteSEO, SEOPress, Yoast SEO y Rank Math**. Sin ninguno de ellos, Specsmith imprime su propio título y su propia descripción.

### Tú mantienes el control
- *Probar un título* muestra la ficha de cualquier título sin tocar un producto.
- Plantillas editables por tipo de producto, con `{variables}` y `[[bloques opcionales]]` que desaparecen si falta el dato.
- Acciones masivas, modo *completar* o *reemplazar*, y *Deshacer* por producto.
- Modo *Solo SEO*: completa título y descripción SEO, texto alternativo de la imagen y atributos que falten, y nunca toca la descripción ni el resumen.
- Pestaña *Categorías*: completa el título y la descripción SEO vacíos de las categorías a partir de lo que tienen adentro (marcas, procesadores, placas de video). Sin precios ni stock, y se puede deshacer.

## Galería

#### Prueba cualquier título antes de tocar un producto
![Pantalla Probar un título: el tipo de producto detectado, los datos extraídos, el título SEO y la meta descripción, el resumen y la vista previa de la descripción completa](.github/assets/probar.png)

#### La lista SEO, GEO y AEO dentro del editor del producto
<img src=".github/assets/metabox.png" width="360" alt="Caja de Specsmith en el editor de producto de WooCommerce con puntaje 9, 10, 10, una lista de chequeo y los botones Generar, Regenerar y Deshacer">

#### El resultado en la página del producto
![Página de producto de WooCommerce con la descripción generada, subtítulos en forma de pregunta y la tabla de ficha técnica](.github/assets/product-page.png)

#### Plantillas y ajustes editables
![Pestaña Plantillas con el editor del tipo de producto SSD](.github/assets/templates.png)
![Pestaña Ajustes con el nombre de la tienda y los textos de garantía, factura, pagos y retiro](.github/assets/settings.png)

## Instalación

1. Descarga el zip desde la [última versión](https://github.com/danielcamposlozada/specsmith/releases/latest).
2. En WordPress ve a **Plugins → Añadir nuevo → Subir plugin**, elige el zip y actívalo.
3. Abre **WooCommerce → Specsmith**.

## Cómo se usa

1. **Ajustes.** Escribe solo datos verdaderos: nombre de la tienda, garantía, factura, pagos y retiro. Terminan en cada producto, así que sé exacto.
2. **Probar un título.** Pega el título de un producto y lee la ficha que produciría.
3. **Panel.** Marca los productos sin descripción, elige *Solo completar lo vacío* o *Reemplazar* y pulsa **Generar**. También puedes usar la acción masiva en **Productos**.
4. **Revisión.** Abre un producto y mira su puntaje SEO, GEO y AEO. Agrega una imagen destacada con texto alternativo y llegas a 10/10/10.
5. **Deshacer.** El enlace *Deshacer ficha* en el editor del producto devuelve el original.

## Actualizaciones

Cuando aparece una nueva [versión](https://github.com/danielcamposlozada/specsmith/releases), Specsmith muestra el aviso habitual de *actualización disponible* en **Plugins** y funciona con las actualizaciones automáticas de WordPress. Puedes desactivar la comprobación en **Specsmith → Ajustes**.

## Cargar los ajustes en muchos sitios

Si administras varias tiendas, no tienes que escribir los ajustes en cada una. Pon un `specsmith-config.json` en `wp-content/`, fuera de la carpeta del plugin para que las actualizaciones nunca lo toquen:

```json
{ "tienda": "Mi Tienda", "garantia_comp": "6 meses", "garantia_pc": "12 meses",
  "factura": "Hacemos factura A y B", "pagos": "…", "retiro": "…" }
```

Lo que guardes a mano en **Ajustes** tiene prioridad sobre el archivo. También puedes usar el filtro `specsmith_defaults`.

## Requisitos

WordPress 6.0+, WooCommerce 7.0+ y PHP 7.4+. Sin servicios externos y sin cookies. La única conexión de red es una comprobación de actualizaciones opcional contra la API pública de GitHub (mira *Actualizaciones*).

## Preguntas frecuentes

**¿Specsmith usa IA?**
No. Es un lector de títulos más un motor de plantillas. El mismo título y los mismos ajustes dan siempre el mismo texto.

**¿Cómo escribo descripciones de productos de WooCommerce en masa sin IA?**
Instala Specsmith, marca los productos en la lista y elige *Generar ficha Specsmith*. Escribe cada descripción, resumen, título SEO, meta descripción, texto alternativo y preguntas frecuentes a partir del título.

**¿Va a sobrescribir mis descripciones?**
No por defecto. El modo normal solo completa los campos vacíos. En modo *Reemplazar* sobrescribe la descripción, el resumen y los campos SEO, y *Deshacer* devuelve tu original.

**¿En qué idiomas escribe?**
Las plantillas incluidas están en español. Cada frase es una plantilla editable, así que puedes traducirlas en **Specsmith → Plantillas**.

**¿Funciona con constructores de páginas y plugins de caché?**
Escribe campos estándar de WooCommerce, así que sí. Vacía la caché después de una tanda masiva.

**¿Envía mis datos a algún lado?**
Ningún dato de tu tienda sale de tu sitio. La única conexión es la comprobación de actualizaciones contra la API pública de GitHub, cada 12 horas, y puedes desactivarla en **Ajustes**. Los enlaces de las pantallas del administrador solo se abren si haces clic.

**¿Puede escribir las imágenes de los productos?**
Todavía no. Pone el texto alternativo de la imagen a partir del título. El manejo de imágenes está en la hoja de ruta.

## Contribuir

Se aceptan issues y pull requests; mira [CONTRIBUTING.md](CONTRIBUTING.md). ¿Un título con el tipo o un dato mal detectado? [Abre un issue](https://github.com/danielcamposlozada/specsmith/issues/new/choose) con el título y el resultado.

## Créditos

Diseñado y desarrollado por **[Daniel Campos Lozada](https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith)** en el [Laboratorio de Noamdan](https://noamdan.com/laboratorio?utm_source=github&utm_medium=readme&utm_campaign=specsmith). Nació de trabajo real con catálogos en **[Abrandados | Brand Growth Company](https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith)**, la agencia que lo usa en sus tiendas WooCommerce. *Creamos marcas que se instalan y crecen.*

<p align="center">
  <a href="https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/noamdan-logo-light.svg"><img src=".github/assets/noamdan-logo.svg" height="46" alt="Noamdan"></picture></a>
  &nbsp;&nbsp;&nbsp;&nbsp;
  <a href="https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/abrandados-logo-light.svg"><img src=".github/assets/abrandados-logo.svg" height="46" alt="Abrandados | Brand Growth Company"></picture></a>
</p>

## Licencia

[MIT](LICENSE) © 2026 Daniel Campos Lozada (Noamdan).
