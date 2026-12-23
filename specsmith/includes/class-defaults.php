<?php
/**
 * Plantillas por defecto. Cada tipo de producto tiene un texto con secciones [nombre].
 *
 * Reglas del lenguaje de plantillas:
 *  - {variable}           se reemplaza por el dato extraído del título o de Ajustes.
 *  - [[ ... {variable} ]] el bloque entero desaparece si alguna variable de adentro está vacía.
 *  - En beneficios, para quién, ficha técnica y preguntas: si a una línea le falta una variable, no se muestra.
 *  - Ficha técnica: "Etiqueta = {variable}". Preguntas: "P: ..." y "R: ...".
 *
 * Guía de redacción (copywriting + UX writing):
 *  - Voz argentina (vos), directa, sin exclamaciones ni palabras vacías ("innovador", "óptimo").
 *  - Primero lo que el producto le resuelve al cliente, después el dato técnico.
 *  - Mismos términos en todo el sitio: "garantía", "servicio técnico propio", "escribinos por WhatsApp".
 *  - Solo afirmaciones verdaderas y verificables: nada inventado sobre el producto.
 *  - Encabezados con la pregunta real que se hace el cliente (sirve para AEO).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Defaults {

	public static function all() {
		$d          = array();
		$d['_base'] = <<<'TPL'
[h_para]
¿Para quién {es} {el_nombre}?
[h_beneficios]
¿Qué ventajas {tiene} {el_nombre}?
[h_specs]
Ficha técnica de {el_nombre}
[h_cierre]
¿Qué garantía tenés y cómo comprás en {tienda}?
[h_faq]
Preguntas frecuentes sobre {el_nombre}
[cierre]
[[{tiene} {garantia} de garantía y servicio técnico propio en el local de {tienda}: si algo falla, lo resolvés con nosotros y no con el fabricante. ]][[{factura}. ]][[{pagos}. ]][[{retiro}. ]][[{cta}]]
[faq]
P: ¿Qué garantía {tiene} {el_nombre}?
R: {garantia} de garantía, con servicio técnico propio en el local. Guardá la caja y la factura: son parte de la garantía.
P: ¿Hacen factura A?
R: {factura}.
P: ¿Cómo puedo pagar?
R: {pagos}.
[meta_title]
Comprar {titulo} | {tienda}
{titulo} | {tienda}
{titulo}
[meta_desc]
{titulo}:[[ {garantia} de garantía,]] servicio técnico propio[[ y {factura}]]. Compralo en {tienda}.[[ {cta}]]
{titulo}:[[ {garantia} de garantía,]] servicio técnico propio y atención por WhatsApp. Compralo en {tienda}.
{titulo} en {tienda}.[[ {garantia} de garantía.]] Servicio técnico propio.
[alt]
{titulo} - {tienda}
TPL;

		$d['generico'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de la marca {marca}]][[ modelo {modelo}]] que podés comprar en {tienda}[[ con {garantia} de garantía y]] servicio técnico propio en el local. Si algo falla, sabés a quién acudir.
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]].[[ {garantia} de garantía.]] Servicio técnico propio en el local.
[para_quien]
- Si buscás {un_tipo}[[ de {marca}]] con respaldo local
- Si preferís comprar donde después te atienden si algo falla
[beneficios]
- Marca {marca}
- Modelo {modelo}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Color = {color}
Conexión = {conexion}
Iluminación = {rgb}
[faq]
P: ¿{el_nombre} es compatible con mi equipo?
R: Revisá la conexión y las medidas de la ficha técnica. Si no estás seguro, escribinos por WhatsApp con el modelo de tu equipo y lo confirmamos antes de que compres.
TPL;

		$d['ram'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {ddr}]][[ de {capacidad}]][[ a {mhz}]][[ de la marca {marca}]]. {{Sirve para que tu PC trabaje con más programas abiertos a la vez, juegue con más fluidez y edite sin tirones.|Es la memoria con la que tu PC maneja lo que tenés abierto: con más, trabaja con más programas a la vez y rinde mejor al jugar o editar.|Ayuda a que tu PC abra más programas a la vez sin trabarse y a que los juegos y la edición corran con menos tirones.|Le da a tu PC lugar para tener muchos programas abiertos, jugar con fluidez y editar sin tirones.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {ddr}]][[ de {capacidad}]][[ a {mhz}]][[ {marca}]]. Más margen para que tu PC rinda.[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si tu PC se traba al abrir varios programas o muchas pestañas|Si tu PC se pone lenta cuando abrís varios programas a la vez|Si tu PC va justa cuando tenés muchos programas y pestañas abiertos|Si notás tirones cuando trabajás con varias aplicaciones abiertas}}
- {{Si querés mejorar tu equipo sin cambiarlo entero|Si preferís renovar tu PC sin armar una nueva|Si buscás ampliar tu equipo actual en lugar de reemplazarlo|Si querés darle más margen a tu PC sin tocar otros componentes}}
- {{Si jugás o editás y la memoria se te queda corta|Si editás o jugás y sentís que te falta memoria|Si trabajás con juegos o edición y la memoria no te alcanza|Si tus juegos o proyectos de edición piden más memoria de la que tenés}}
[beneficios]
- {capacidad} de capacidad: {{más programas y pestañas abiertas sin que la PC se trabe|lugar para más programas y pestañas abiertas a la vez, con menos trabas|menos esperas cuando tenés muchos programas y pestañas abiertos}}
- Es {ddr}: {{solo entra en placas madre {ddr}, por eso conviene confirmar la tuya antes de comprar|únicamente funciona en placas madre {ddr}, así que conviene confirmar la tuya antes de comprar|va solo en placas madre {ddr}: antes de comprar, confirmá el tipo de memoria de la tuya}}
- {mhz} de velocidad {{para una respuesta más ágil al jugar y editar|que ayuda a una respuesta más ágil al jugar y editar|para que el equipo responda con más agilidad al jugar y editar}}
- Iluminación {rgb} {{para darle estilo a tu equipo|que suma estilo a tu equipo|para personalizar el aspecto de tu equipo}}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo de memoria = {ddr}
Capacidad = {capacidad}
Velocidad = {mhz}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿Esta memoria sirve para mi PC?
R: Depende de tu placa madre: {el_nombre} es {ddr} y solo funciona en placas {ddr}. {{Si no sabés cuál tenés, escribinos por WhatsApp con el modelo de tu placa y te confirmamos antes de que compres.|Si no tenés a mano ese dato, escribinos por WhatsApp con el modelo de tu placa y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu placa madre y te confirmamos la compatibilidad antes de que compres.}}
P: ¿Cuánta memoria RAM necesito?
R: Para oficina y estudio alcanzan 8 GB. Para jugar, editar o trabajar con muchos programas conviene 16 GB o más.{{[[ Este módulo es de {capacidad}.]]|[[ Este es un módulo de {capacidad}.]]|[[ El módulo de esta publicación es de {capacidad}.]]}}
TPL;

		$d['ssd'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {interfaz}]][[ de {capacidad}]][[ de la marca {marca}]][[ con velocidades de hasta {velocidad}]]. {{Sirve para que tu equipo arranque, abra programas y cargue juegos mucho más rápido que con un disco mecánico.|Hace que tu equipo arranque, abra programas y cargue juegos mucho más rápido que con un disco mecánico.|Con él, tu equipo arranca y carga programas y juegos bastante más rápido que con un disco mecánico.|Es una forma directa de que tu equipo arranque y abra programas y juegos más rápido que con un disco mecánico.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {interfaz}]][[ de {capacidad}]][[ {marca}]].[[ Hasta {velocidad}.]][[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si tu PC o notebook tarda en arrancar y querés renovarla sin cambiarla entera|Si tu PC o notebook tarda en arrancar y querés darle una segunda vida|Si tu equipo tarda en iniciar y preferís renovarlo en vez de reemplazarlo|Si el arranque de tu PC o notebook se hizo lento y no querés cambiar todo el equipo}}
- {{Si jugás y no querés esperar las pantallas de carga|Si jugás y te cansaron los tiempos de carga|Si pasás mucho tiempo esperando que carguen tus juegos|Si querés que tus juegos carguen sin tanta espera}}
- {{Si editás fotos o video y movés archivos pesados todos los días|Si trabajás con fotos o video y copiás archivos pesados seguido|Si editás material pesado y necesitás abrirlo y guardarlo sin demoras|Si tus proyectos de foto o video tienen archivos grandes que movés a diario}}
[beneficios]
- {capacidad} de espacio para {{el sistema, los programas y los juegos|guardar el sistema, los programas y los juegos|instalar el sistema, tus programas y tus juegos}}
- Velocidad de hasta {velocidad}: {{el equipo arranca y carga mucho más rápido|el equipo arranca y carga programas y juegos mucho más rápido|arranque y carga bastante más rápidos}}
- Interfaz {interfaz}: {{confirmá que tu equipo tenga la conexión compatible|chequeá que tu equipo acepte esta conexión|antes de comprar, verificá que tu equipo tenga la conexión compatible}}
- {{Sin partes móviles: silencioso y más resistente a golpes que un disco mecánico|No tiene partes móviles: es silencioso y resiste mejor los golpes que un disco mecánico|Al no tener partes móviles, es silencioso y aguanta mejor los golpes que un disco mecánico}}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo = SSD
Capacidad = {capacidad}
Interfaz = {interfaz}
Velocidad máxima = {velocidad}
[faq]
P: ¿En qué se diferencia un SSD de un disco rígido?
R: Un SSD guarda los datos en memoria flash, sin partes móviles. {{Por eso es más rápido, silencioso y resistente a golpes que un disco rígido mecánico.|Eso lo hace más rápido, silencioso y resistente a golpes que un disco rígido mecánico.|La consecuencia es que resulta más rápido, silencioso y resistente a golpes que un disco rígido mecánico.}}
P: ¿Mi equipo es compatible con {el_nombre}?
R: Depende de la conexión: este modelo usa {interfaz}. {{Si no estás seguro de qué acepta tu equipo, escribinos por WhatsApp con su modelo y lo confirmamos antes de que compres.|Si no sabés qué conexión acepta tu equipo, mandanos su modelo por WhatsApp y lo confirmamos antes de que compres.|Si tenés dudas con tu equipo, escribinos por WhatsApp con el modelo y te confirmamos antes de que compres.}}
TPL;

		$d['hdd'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de {capacidad}]][[ de la marca {marca}]][[ con conexión {interfaz}]]. Sirve para guardar fotos, videos, documentos y copias de seguridad a un costo por gigabyte menor que el de un SSD.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ de {capacidad}]][[ {marca}]]. Espacio de sobra para tus archivos.[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si se te llenó el almacenamiento y necesitás más lugar
- Si querés hacer copias de seguridad de tus archivos
- Si guardás muchas fotos, videos o juegos
[beneficios]
- {capacidad} de espacio para fotos, videos y copias de seguridad
- Conexión {interfaz}
- Más gigabytes por peso que un SSD
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo = Disco rígido
Capacidad = {capacidad}
Interfaz = {interfaz}
[faq]
P: ¿Conviene un disco rígido o un SSD?
R: El disco rígido da más espacio por menos plata y sirve para archivos y copias de seguridad. El SSD es mucho más rápido y conviene para el sistema y los programas.
TPL;

		$d['monitor'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de {pulgadas}]][[ {resolucion}]][[ con tasa de refresco de {hz}]][[ y panel {panel}]][[ de la marca {marca}]]. Sirve para trabajar, estudiar o jugar con una imagen nítida y fluida.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ de {pulgadas}]][[ {resolucion}]][[ a {hz}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si trabajás o estudiás muchas horas frente a la pantalla
- Si jugás y querés una imagen fluida
- Si necesitás más espacio de trabajo que el de tu notebook
[beneficios]
- Pantalla de {pulgadas}: más espacio para tener varias ventanas a la vista
- Resolución {resolucion}
- {hz} de tasa de refresco: los movimientos se ven más fluidos
- Panel {panel}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tamaño de pantalla = {pulgadas}
Resolución = {resolucion}
Tasa de refresco = {hz}
Tipo de panel = {panel}
Color = {color}
[faq]
P: ¿Qué cable necesito para conectar {el_nombre}?
R: Revisá las entradas del monitor (HDMI, DisplayPort o VGA) y las salidas de tu PC o de tu placa de video: tienen que coincidir. Si tenés dudas, escribinos por WhatsApp con el modelo de tu equipo.
P: ¿Cuántos Hz necesito?
R: Para oficina y estudio alcanzan 60 Hz. Para jugar conviene 100 Hz o más.[[ Este monitor trabaja a {hz}.]]
TPL;

		$d['fuente'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de {potencia}]][[ con certificación {certificacion}]][[ de la marca {marca}]]. Sirve para alimentar de forma estable los componentes de tu PC y dejar margen para ampliarla más adelante.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ de {potencia}]][[ {certificacion}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si estás armando una PC y necesitás una fuente que alcance
- Si vas a sumar una placa de video más potente
- Si tu fuente actual se quedó corta o falló
[beneficios]
- Potencia de {potencia}: el margen que tu equipo necesita para trabajar sin esfuerzo
- Certificación {certificacion}: aprovecha mejor la energía que consume
- Cableado {modular}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Potencia = {potencia}
Certificación = {certificacion}
Cableado = {modular}
[faq]
P: ¿Cuántos watts necesito?
R: Depende de tu procesador y de tu placa de video: sumá el consumo de cada componente y dejá un margen del 20 al 30 %.[[ Esta fuente es de {potencia}.]]
P: ¿Qué significa la certificación 80 Plus?
R: Indica la eficiencia de la fuente: cuanto más alto el nivel (Bronze, Silver, Gold, Platinum), menos energía se pierde en forma de calor.[[ Esta es {certificacion}.]]
TPL;

		$d['gabinete'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de la marca {marca}]][[ con {vidrio}]][[ para placas {formato}]]. {{Sirve para alojar y refrigerar los componentes de tu PC, con lugar para ordenar los cables y ampliarla después.|Aloja y refrigera los componentes de tu PC, y deja lugar para ordenar los cables y ampliarla más adelante.|Es donde van los componentes de tu PC: los aloja, los refrigera y deja espacio para ordenar los cables y sumar piezas después.|Cumple la función de alojar y refrigerar tus componentes, con espacio para el cableado y para ampliaciones futuras.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ para placas {formato}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si estás armando una PC desde cero|Si vas a armar una PC nueva|Si estás por armarte una PC y necesitás dónde alojarla|Si querés armar tu PC pieza por pieza}}
- {{Si querés mostrar tus componentes|Si te gusta ver los componentes de tu PC|Si preferís que tu equipo se vea por dentro|Si querés lucir lo que armaste}}
- {{Si tu gabinete actual se queda chico para ampliar|Si necesitás más lugar para ampliar tu PC|Si tu gabinete actual ya no tiene espacio para sumar componentes|Si buscás reemplazar un gabinete que ya te quedó chico}}
[beneficios]
- Formato {formato}: {{confirmá que coincida con el de tu placa madre|chequeá que sea el mismo que el de tu placa madre|verificá que tu placa madre use el mismo formato}}
- {vidrio} {{para ver el interior|que deja ver el interior|que te permite ver lo que hay adentro}}
- Iluminación {rgb}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Formato de placa = {formato}
Panel lateral = {vidrio}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿Qué placas madre entran en {el_nombre}?
R: Revisá el formato que admite el gabinete (ATX, Micro ATX o Mini ITX) y compará con el de tu placa madre. {{Si tenés dudas, escribinos por WhatsApp con el modelo y lo confirmamos.|Si no estás seguro, mandanos por WhatsApp el modelo de tu placa y te lo confirmamos.|Ante la duda, escribinos por WhatsApp con el modelo y lo vemos juntos.}}
TPL;

		$d['mother'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de la marca {marca}]][[ con socket {socket}]][[ y chipset {chipset}]][[ en formato {formato}]]. Es la base de tu PC: conecta el procesador, la memoria, el almacenamiento y la placa de video.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {marca}]][[ socket {socket}]][[ chipset {chipset}]][[ {formato}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si estás armando una PC desde cero
- Si querés renovar el procesador y la memoria de tu equipo
- Si tu placa actual falló
[beneficios]
- Socket {socket}: define qué procesadores podés instalar
- Chipset {chipset}
- Memoria {ddr}
- Formato {formato}: confirmá que entre en tu gabinete
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Socket = {socket}
Chipset = {chipset}
Tipo de memoria = {ddr}
Formato = {formato}
[faq]
P: ¿Qué procesadores y memorias admite {el_nombre}?
R: Usa socket {socket}[[ y memoria {ddr}]]. Solo es compatible con procesadores de ese socket. Escribinos por WhatsApp con el modelo que querés combinar y lo confirmamos antes de que compres.
TPL;

		$d['gpu'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {gpu}]][[ con {vram} de memoria]][[ de la marca {marca}]]. Sirve para jugar, editar video y renderizar con mucha más potencia que el video integrado del procesador.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {gpu}]][[ de {vram}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si jugás y querés más cuadros por segundo
- Si editás video o trabajás con 3D
- Si tu PC usa video integrado y se queda corta
[beneficios]
- Procesador gráfico {gpu}
- {vram} de memoria de video para texturas y proyectos pesados
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Procesador gráfico = {gpu}
Memoria de video = {vram}
Color = {color}
Iluminación = {rgb}
[faq]
P: ¿Qué fuente necesito para {el_nombre}?
R: Revisá el consumo recomendado por el fabricante para este modelo y que tu fuente tenga los conectores de energía que pide la placa. Si tenés dudas, escribinos por WhatsApp y lo calculamos juntos.
TPL;

		$d['cpu'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {cpu}]][[ de la marca {marca}]][[ para socket {socket}]]. Es el componente que ejecuta los programas de tu PC: de él depende qué tan rápido abre aplicaciones, juega y procesa tareas pesadas.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {cpu}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si querés renovar tu PC cambiando solo el procesador
- Si estás armando una PC nueva
- Si tu equipo se queda corto con programas pesados
[beneficios]
- Modelo {cpu}
- Socket {socket}: confirmá que coincida con tu placa madre
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {cpu}
Socket = {socket}
[faq]
P: ¿Con qué placa madre es compatible {el_nombre}?
R: Tiene que coincidir el socket[[ ({socket})]] y el chipset de la placa. Escribinos por WhatsApp con el modelo de tu placa y confirmamos la compatibilidad, incluida la versión de BIOS.
TPL;

		$d['pc'] = <<<'TPL'
[definicion]
{titulo_h} es una PC armada y probada en {tienda}[[ con procesador {cpu}]][[, {ram} de memoria RAM]][[, {almacenamiento} de almacenamiento]][[ y placa de video {gpu}]]. Llega lista para enchufar y usar.[[ Tiene {garantia} de garantía sobre todo el equipo.]]
[corta]
PC armada[[ con {cpu}]][[, {ram}]][[, {almacenamiento}]][[ y {gpu}]].[[ {garantia} de garantía sobre todo el equipo.]] Armada y probada en el local.
[para_quien]
- Si querés una PC lista para usar, sin armarla ni pelearte con la compatibilidad
- Si preferís un solo lugar al que acudir si algo falla
- Si necesitás cambiarle algún componente: se puede
[beneficios]
- Procesador {cpu}
- {ram} de memoria RAM: para trabajar con varios programas a la vez
- {almacenamiento} de almacenamiento
- Placa de video {gpu}
- Monitor de {pulgadas}
- Armada y probada en el local, con {garantia} de garantía sobre todo el equipo
[specs]
Procesador = {cpu}
Memoria RAM = {ram}
Almacenamiento = {almacenamiento}
Placa de video = {gpu}
Pantalla = {pulgadas}
Tasa de refresco = {hz}
[faq]
P: ¿La PC viene armada y lista para usar?
R: Sí. La armamos y la probamos en el local antes de entregártela, y te avisamos cuando está lista.
P: ¿Puedo cambiarle componentes?
R: Sí: podés elegir otro modelo base o pedirnos cambios. Sumar memoria o un disco no anula la garantía; si vas a cambiar otra cosa, consultanos antes y te decimos cómo hacerlo.
[meta_title]
PC armada[[ {cpu}]][[ + {gpu_corta}]][[ {ram}]] | {tienda}
PC armada[[ {cpu}]][[ + {gpu_corta}]] | {tienda}
PC[[ {cpu}]][[ + {gpu_corta}]] | {tienda}
PC[[ {cpu}]][[ + {gpu_corta}]]
[meta_desc]
PC armada[[ con {cpu}]][[, video {gpu}]][[, {ram} de RAM]][[ y {almacenamiento}]]. Probada en el local, lista para enchufar[[, con {garantia} de garantía]]. En {tienda}.
PC armada[[ con {cpu}]][[, video {gpu}]][[, {ram} de RAM]][[ y {almacenamiento}]]. Probada y lista para enchufar en {tienda}.
PC armada[[ con {cpu}]][[, video {gpu}]][[ y {ram} de RAM]]. Probada y lista para enchufar en {tienda}.
TPL;

		$d['notebook'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ con procesador {cpu}]][[, {ram} de memoria RAM]][[ y {almacenamiento} de almacenamiento]][[ de la marca {marca}]]. Sirve para estudiar, trabajar y entretenerte en cualquier lugar, con servicio técnico propio en el local.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {marca}]][[ con {cpu}]][[, {ram}]][[, {almacenamiento}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si estudiás o trabajás y necesitás moverte con tu equipo
- Si querés una notebook con respaldo local
- Si buscás cambiar una notebook que se quedó lenta
[beneficios]
- Procesador {cpu}
- {ram} de memoria RAM
- {almacenamiento} de almacenamiento
- Pantalla de {pulgadas}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Procesador = {cpu}
Memoria RAM = {ram}
Almacenamiento = {almacenamiento}
Pantalla = {pulgadas}
Color = {color}
[faq]
P: ¿Se le puede ampliar la memoria o el disco?
R: Depende del modelo: algunas notebooks permiten sumar memoria o cambiar el disco y otras traen los componentes soldados. Escribinos por WhatsApp con el modelo y te confirmamos qué admite.
TPL;

		$d['auricular'] = <<<'TPL'
[definicion]
{titulo} son auriculares[[ {conexion_p}]][[ de la marca {marca}]][[ con iluminación {rgb}]]. Sirven para escuchar música, jugar y hacer videollamadas con comodidad desde tu PC o tu consola.[[ Tienen {garantia} de garantía.]]
[corta]
Auriculares[[ {conexion_p}]][[ {marca}]][[ {modelo}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si jugás y querés escuchar bien a tu equipo
- Si hacés videollamadas o clases todos los días
- Si necesitás escuchar sin molestar a los demás
[beneficios]
- Conexión {conexion}
- Iluminación {rgb}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si fallan, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Conexión = {conexion}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿Sirven para la PC y para la consola?
R: Depende de la conexión: los de ficha de 3,5 mm funcionan en casi todos los equipos, y los USB o inalámbricos necesitan un puerto o adaptador compatible. Escribinos por WhatsApp con tu equipo y te confirmamos.
TPL;

		$d['mouse'] = <<<'TPL'
[definicion]
{titulo} es un mouse[[ {conexion}]][[ de la marca {marca}]][[ con sensor de hasta {dpi}]][[ e iluminación {rgb}]]. Sirve para trabajar, estudiar o jugar con un puntero preciso y cómodo.[[ Tiene {garantia} de garantía.]]
[corta]
Mouse[[ {conexion}]][[ {marca}]][[ {modelo}]].[[ Hasta {dpi}.]][[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si trabajás o estudiás y usás la PC muchas horas
- Si jugás y querés más precisión
- Si el mouse que tenés ya falló o se quedó corto
[beneficios]
- Sensor de hasta {dpi}: el puntero responde con precisión
- Conexión {conexion}
- Iluminación {rgb}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Sensibilidad = {dpi}
Conexión = {conexion}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿Qué son los DPI de un mouse?
R: Los DPI indican la sensibilidad del sensor: a más DPI, más rápido se mueve el puntero con el mismo movimiento de la mano. Para oficina alcanzan entre 800 y 1600; para jugar se ajusta según tu gusto.
TPL;

		$d['teclado'] = <<<'TPL'
[definicion]
{titulo} es un teclado[[ {conexion}]][[ de la marca {marca}]][[ con iluminación {rgb}]]. Sirve para escribir, trabajar y jugar con comodidad desde tu PC.[[ Tiene {garantia} de garantía.]]
[corta]
Teclado[[ {conexion}]][[ {marca}]][[ {modelo}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si escribís muchas horas por día
- Si jugás y querés un teclado dedicado
- Si el que tenés ya falló o tiene teclas gastadas
[beneficios]
- Conexión {conexion}
- Iluminación {rgb}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Conexión = {conexion}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿El teclado tiene la letra Ñ?
R: Revisá en la ficha o en las fotos si la distribución es en español. Si no lo ves claro, escribinos por WhatsApp con el modelo y te lo confirmamos.
TPL;

		$d['cooler'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de {medida}]][[ de la marca {marca}]][[ para socket {socket}]][[ con TDP de {tdp}]]. {{Sirve para mantener la temperatura de tu PC bajo control: mueve aire o disipa el calor de los componentes para que trabajen más frescos.|Ayuda a controlar la temperatura de tu equipo, porque renueva el aire o disipa el calor de los componentes.|Su función es bajar el calor de tu equipo, moviendo aire o disipando la temperatura de los componentes.|Se usa para refrigerar tu PC y evitar que los componentes trabajen más calientes de lo necesario.}}{{[[ Tiene iluminación {rgb}.]]|[[ Incluye iluminación {rgb}.]]|[[ Suma iluminación {rgb}.]]}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ de {medida}]][[ para socket {socket}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si querés bajar las temperaturas de tu PC|Si tu PC se calienta y querés mejorar la refrigeración|Si buscás mantener tus componentes a menor temperatura|Si notás que tu equipo levanta temperatura cuando lo exigís}}
- {{Si estás armando una PC y necesitás resolver la refrigeración|Si estás armando tu equipo y te falta la refrigeración|Si vas a armar una PC y querés sumar ventilación|Si armás una PC y querés dejar la refrigeración resuelta}}
- {{Si necesitás reemplazar un cooler o ventilador que falló|Si el que tenés dejó de funcionar y necesitás cambiarlo|Si tu cooler actual falló o te quedó corto|Si querés cambiar el cooler o el ventilador de tu equipo}}
[beneficios]
- Tamaño {medida}: {{confirmá que haya lugar en tu gabinete|chequeá que entre en tu gabinete|verificá el espacio que tiene tu gabinete antes de comprar}}
- Socket {socket}: {{confirmá que coincida con el de tu procesador y tu placa madre|chequeá que sea el mismo que el de tu procesador y tu placa madre|verificá que tu procesador y tu placa madre usen el mismo socket}}
- TDP de {tdp}: {{compará con el TDP de tu procesador|revisá que sea acorde al TDP de tu procesador|tené en cuenta el TDP de tu procesador al elegir}}
- Iluminación {rgb}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo = {cooler_tipo}
Tamaño = {medida}
Socket = {socket}
TDP = {tdp}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿{el_nombre} es compatible con mi equipo?
R: Depende del tipo: un ventilador necesita lugar en el gabinete y una conexión libre en la placa madre; un cooler para CPU tiene que ser compatible con el socket de tu procesador.[[ Este modelo indica socket {socket}.]] {{Si no estás seguro, escribinos por WhatsApp con el modelo de tu equipo y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu procesador o de tu gabinete y te lo confirmamos antes de que compres.|Ante la duda, escribinos por WhatsApp con tu modelo y lo vemos juntos.}}
P: ¿Qué es el TDP?
R: Es la potencia térmica de referencia, medida en watts. En un cooler para CPU, conviene que su TDP sea igual o mayor al de tu procesador.[[ Este modelo indica {tdp}.]]
TPL;

		$d['mousepad'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ talle {talle}]][[ de {medida}]][[ de la marca {marca}]]. {{Sirve para darle al mouse una superficie pareja donde deslice con comodidad y para cuidar el escritorio.|Es la superficie sobre la que se mueve tu mouse: pareja, cómoda y pensada para cuidar el escritorio.|Le da a tu mouse un lugar liso donde deslizar y protege la superficie del escritorio.|Ofrece una superficie uniforme para mover el mouse con comodidad y evita el roce directo con el escritorio.}}{{[[ Tiene iluminación {rgb}.]]|[[ Incluye iluminación {rgb}.]]|[[ Suma iluminación {rgb}.]]}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ talle {talle}]][[ de {medida}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si jugás y necesitás espacio para mover el mouse|Si jugás y querés más lugar para los movimientos amplios del mouse|Si necesitás una superficie amplia para jugar|Si en tus partidas el mouse se queda sin espacio}}
- {{Si trabajás muchas horas con la PC y querés una superficie cómoda|Si pasás el día frente a la PC y querés mover el mouse con comodidad|Si usás el mouse todo el día y querés una superficie pareja|Si querés proteger el escritorio del roce del mouse}}
- {{Si el que tenés está gastado y querés cambiarlo|Si tu mousepad actual ya se gastó|Si necesitás reemplazar un mousepad que quedó viejo|Si querés renovar la superficie de tu escritorio}}
[beneficios]
- Talle {talle}: {{elegí el que entre en tu escritorio con el teclado y el mouse|chequeá que entre en tu escritorio junto con el teclado|verificá el espacio de tu escritorio antes de comprar}}
- Medidas: {medida}
- Iluminación {rgb}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Talle = {talle}
Medidas = {medida}
Iluminación = {rgb}
Color = {color}
[faq]
P: ¿Qué talle de mousepad me conviene?
R: Depende de tu escritorio y de cómo usás el mouse: los talles chicos alcanzan para oficina y los grandes sirven para jugar con movimientos amplios o para apoyar también el teclado.[[ Este es talle {talle}.]]
P: ¿Cómo lo mido en mi escritorio?
R: {{Revisá las medidas de la ficha técnica y compará con el espacio libre que tenés.|Compará las medidas de la ficha técnica con el lugar libre que tenés en tu escritorio.|Mirá las medidas de la ficha y fijate que entren en tu escritorio con el teclado.}}[[ Este modelo mide {medida}.]]
TPL;

		$d['impresora'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de la marca {marca}]][[ modelo {modelo}]][[ con conexión {conexion}]]. {{Sirve para imprimir documentos, trabajos y tareas en tu casa o tu oficina sin depender de un local.|Te permite imprimir en tu casa u oficina lo que necesitás, sin tener que ir a un local.|Es para imprimir en el momento los documentos, tareas y trabajos que necesitás en tu casa o tu oficina.|Resuelve las impresiones del día a día, en tu casa u oficina, sin salir a buscar dónde imprimir.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ con conexión {conexion}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si imprimís documentos del trabajo, la facultad o el hogar|Si necesitás imprimir tareas, trámites o documentos seguido|Si usás la impresora para el trabajo o el estudio|Si tenés que imprimir en casa en lugar de ir a un local}}
- {{Si tu impresora actual falló y necesitás reemplazarla|Si la que tenés dejó de funcionar y querés cambiarla|Si tu impresora quedó vieja y querés renovarla|Si buscás una impresora nueva para tu casa u oficina}}
- {{Si preferís una impresora con respaldo local|Si querés comprar donde después te atienden si algo falla|Si te importa tener servicio técnico a mano|Si buscás una impresora con garantía y atención en el local}}
[beneficios]
- Conexión {conexion}
- Color {color}
- Marca {marca}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo = {tipo}
Conexión = {conexion}
Color = {color}
[faq]
P: ¿Qué tinta o cartuchos usa {el_nombre}?
R: Cada modelo usa sus propios cartuchos o botellas de tinta. {{Revisá la referencia exacta en la ficha del fabricante antes de comprar los insumos.|Antes de comprar los insumos, fijate la referencia exacta en la ficha del fabricante.|Confirmá la referencia en la ficha del fabricante antes de comprar los insumos.}} Si no la encontrás, escribinos por WhatsApp con el modelo y te ayudamos.
P: ¿Se conecta a mi equipo?
R: Depende de la conexión del modelo.[[ Esta impresora tiene conexión {conexion}.]] {{Si no estás seguro de qué acepta tu equipo, escribinos por WhatsApp con su modelo y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu equipo y te confirmamos antes de que compres.|Ante la duda, escribinos por WhatsApp con el modelo y lo vemos juntos.}}
TPL;

		$d['webcam'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ de {resolucion}]][[ a {fps}]][[ de la marca {marca}]]. {{Sirve para hacer videollamadas, clases y reuniones desde tu PC, y también para transmitir o grabarte.|Te permite hacer videollamadas, clases y reuniones desde tu PC, y también transmitir o grabarte.|Se usa para videollamadas, clases y reuniones desde tu PC, y para transmitir o grabar video.|Es para que te vean en videollamadas, clases y reuniones, o para transmitir y grabarte desde tu PC.}}{{[[ Viene {microfono_int}.]]|[[ Se entrega {microfono_int}.]]|[[ Es una cámara {microfono_int}.]]}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ de {resolucion}]][[ a {fps}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si trabajás o estudiás a distancia y hacés videollamadas todos los días|Si tenés clases o reuniones por video seguido|Si hacés videollamadas a diario y querés que te vean mejor|Si tu notebook o monitor no trae cámara}}
- {{Si transmitís o grabás contenido desde tu PC|Si streameás o grabás video desde tu escritorio|Si querés sumar cámara a tus transmisiones|Si grabás videos o clases desde tu PC}}
- {{Si la cámara de tu notebook quedó corta o falló|Si querés mejorar la cámara que ya tenés|Si la que tenés dejó de funcionar y necesitás cambiarla|Si buscás reemplazar una webcam que ya no te sirve}}
[beneficios]
- Resolución {resolucion}
- {fps}: {{cuanto más alto, más fluido se ve el movimiento|más fluidez en el movimiento al hacer videollamadas|el movimiento se ve más fluido mientras más cuadros por segundo tenga}}
- Cámara {microfono_int}: podés hablar sin conectar otro micrófono
- Cámara {privacidad}: la tapa te permite cubrir el lente cuando no la usás
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Resolución = {resolucion}
Cuadros por segundo = {fps}
Micrófono = {microfono_int}
Privacidad = {privacidad}
Conexión = {conexion}
Color = {color}
[faq]
P: ¿{el_nombre} funciona con mi equipo?
R: Revisá la conexión de la ficha técnica y que tu equipo tenga el puerto compatible.[[ Este modelo tiene conexión {conexion}.]] {{Si no estás seguro, escribinos por WhatsApp con el modelo de tu equipo y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu equipo y te confirmamos antes de que compres.|Ante la duda, escribinos por WhatsApp con tu modelo y lo vemos juntos.}}
P: ¿Qué significan la resolución y los cuadros por segundo?
R: La resolución indica cuánto detalle tiene la imagen y los cuadros por segundo (fps) indican qué tan fluido se ve el movimiento.[[ Esta webcam es de {resolucion}.]][[ Graba a {fps}.]]
TPL;

		$d['microfono'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {tipo_mic}]][[ {conexion}]][[ de la marca {marca}]]. {{Sirve para grabar o transmitir tu voz en videollamadas, entrevistas o contenido, sin depender del micrófono del equipo.|Te permite grabar o transmitir tu voz en videollamadas, entrevistas o contenido, con un micrófono dedicado.|Se usa para captar tu voz al grabar, transmitir, hacer videollamadas o armar contenido.|Es para que tu voz se escuche mejor en videollamadas, entrevistas, grabaciones y transmisiones.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {tipo_mic}]][[ {conexion}]][[ {marca}]][[ {modelo}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si grabás videos, podcasts o contenido y querés que tu voz se escuche mejor|Si creás contenido y querés mejorar el audio|Si grabás o transmitís y querés una voz más clara|Si hacés videos o podcasts y el audio del equipo se queda corto}}
- {{Si das clases, hacés entrevistas o videollamadas seguido|Si trabajás a distancia y hablás por video todos los días|Si tenés clases o reuniones online y querés que te escuchen bien|Si necesitás que te entiendan mejor en reuniones y entrevistas}}
- {{Si buscás un micrófono para karaoke, eventos o presentaciones|Si necesitás un micrófono para cantar, presentar o animar|Si querés un micrófono para usar en reuniones o encuentros|Si necesitás reemplazar un micrófono que falló}}
[beneficios]
- Tipo {tipo_mic}
- Conexión {conexion}
- Marca {marca}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Tipo = {tipo_mic}
Conexión = {conexion}
Color = {color}
[faq]
P: ¿Cómo se conecta {el_nombre} a mi equipo?
R: Depende del modelo: los inalámbricos usan un receptor o Bluetooth, los USB o USB-C se enchufan directo y los de ficha de 3,5 mm necesitan una entrada de micrófono compatible.[[ Este modelo tiene conexión {conexion}.]] {{Si no estás seguro de qué acepta tu equipo, escribinos por WhatsApp con su modelo y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu equipo y te confirmamos antes de que compres.|Ante la duda, escribinos por WhatsApp con tu modelo y lo vemos juntos.}}
P: ¿Qué diferencia hay entre los tipos de micrófono?
R: El corbatero o lavalier se prende a la ropa y deja las manos libres, el de mesa queda apoyado frente a vos y el de karaoke se usa en la mano.[[ Este es de tipo {tipo_mic}.]]
TPL;

		$d['joystick'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {conexion}]][[ para {plataforma}]][[ {vibracion}]][[ de la marca {marca}]]. {{Sirve para jugar con la comodidad de un control en la mano, en lugar del teclado y el mouse.|Te permite jugar con un control en la mano, con la comodidad de los botones y las palancas.|Es para jugar con un control tradicional, más cómodo que el teclado en muchos juegos.|Se usa para jugar con la comodidad de un control en lugar del teclado y el mouse.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {conexion}]][[ para {plataforma}]][[ {vibracion}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si jugás en la PC o la consola y querés un control cómodo|Si preferís jugar con un control antes que con teclado y mouse|Si jugás sentado en el sillón y querés un control en la mano|Si querés jugar con un joystick en tu equipo}}
- {{Si el control que tenés falló o se gastó|Si necesitás un control de repuesto|Si querés sumar un segundo control para jugar acompañado|Si tu joystick actual ya no responde bien}}
- {{Si buscás un joystick con respaldo local|Si querés comprar donde después te atienden si algo falla|Si te importa tener servicio técnico a mano|Si preferís un joystick con garantía y atención en el local}}
[beneficios]
- Plataforma {plataforma}: {{confirmá que coincida con tu consola o tu PC|chequeá que sea compatible con tu equipo|verificá la compatibilidad antes de comprar}}
- Conexión {conexion}
- Control {vibracion}
- Marca {marca}
- Color {color}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Plataforma = {plataforma}
Conexión = {conexion}
Vibración = {vibracion}
Color = {color}
[faq]
P: ¿{el_nombre} funciona en mi consola o PC?
R: Depende de la plataforma: cada joystick está pensado para una o más.[[ Este modelo indica {plataforma}.]] {{Si no estás seguro de que funcione en tu equipo, escribinos por WhatsApp con el modelo y lo confirmamos antes de que compres.|Si tenés dudas, mandanos por WhatsApp el modelo de tu consola o tu PC y te confirmamos antes de que compres.|Ante la duda, escribinos por WhatsApp con tu equipo y lo vemos juntos.}}
P: ¿Es inalámbrico o con cable?
R: Depende del modelo: los inalámbricos funcionan con batería o pilas y los de cable van conectados al equipo.[[ Este modelo tiene conexión {conexion}.]]
TPL;

		$d['router'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {wifi}]][[ de {velocidad_red}]][[ con {antenas}]][[ de la marca {marca}]]. {{Sirve para armar la red de tu casa o tu oficina y conectar tus dispositivos por Wi-Fi o por cable.|Te permite armar la red de tu casa u oficina y conectar tus dispositivos por Wi-Fi o por cable.|Es el equipo que reparte internet en tu casa u oficina, para que tus dispositivos se conecten por Wi-Fi o por cable.|Se usa para crear la red de tu casa o tu oficina y conectar celulares, PCs y otros equipos.}}{{[[ Tiene {garantia} de garantía.]]|[[ Incluye {garantia} de garantía.]]|[[ Viene con {garantia} de garantía.]]}}
[corta]
{tipo_cap}[[ {wifi}]][[ de {velocidad_red}]][[ con {antenas}]][[ {marca}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si tu Wi-Fi no llega bien a todos los ambientes y querés mejorar la red|Si querés mejorar la cobertura del Wi-Fi en tu casa u oficina|Si en algunas habitaciones la señal llega floja|Si necesitás repartir mejor internet en tu casa u oficina}}
- {{Si sumaste dispositivos y la red se te quedó corta|Si tenés muchos equipos conectados y querés una red más cómoda|Si conectás varios celulares, PCs y TVs a la misma red|Si querés una red que aguante más dispositivos conectados}}
- {{Si tu router actual falló o quedó viejo|Si el que tenés dejó de funcionar y necesitás cambiarlo|Si querés renovar tu router con respaldo local|Si preferís comprar donde después te atienden si algo falla}}
[beneficios]
- Estándar {wifi}: {{define con qué tecnología se conectan tus dispositivos al router|es la tecnología de Wi-Fi con la que trabaja este equipo|marca la generación de Wi-Fi que usa el router}}
- Velocidad de {velocidad_red}: {{es la velocidad máxima teórica de la red Wi-Fi del router|es un valor máximo teórico: la velocidad real depende también de tu servicio de internet|es el máximo teórico de la red Wi-Fi; en la práctica depende de tu servicio de internet}}
- {antenas}: {{ayudan a repartir la señal por tu casa u oficina|sirven para repartir la señal Wi-Fi en tu casa u oficina|se encargan de transmitir la señal Wi-Fi}}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Wi-Fi = {wifi}
Velocidad = {velocidad_red}
Antenas = {antenas}
Color = {color}
[faq]
P: ¿Qué significan los Mbps de {el_nombre}?
R: Es la velocidad máxima teórica de la red Wi-Fi del router. La velocidad real también depende de tu servicio de internet, de la distancia y de los obstáculos.[[ Este modelo indica {velocidad_red}.]]
P: ¿Sirve con mi servicio de internet?
R: Revisá con tu proveedor si tu conexión admite un router propio y qué configuración pide. {{Si no estás seguro, escribinos por WhatsApp con el modelo y lo vemos antes de que compres.|Si tenés dudas, mandanos por WhatsApp los datos de tu servicio y te orientamos antes de que compres.|Ante la duda, escribinos por WhatsApp y lo revisamos juntos.}}
P: ¿Funciona con dispositivos más viejos?
R: Los routers con estándares nuevos de Wi-Fi siguen funcionando con equipos más viejos, pero la mejora solo se nota si tus dispositivos también son compatibles.[[ Este modelo es {wifi}.]]
TPL;

		$d['flash'] = <<<'TPL'
[definicion]
{titulo} {{es|se trata de|funciona como}} {un_tipo}[[ de {capacidad}]][[ de la marca {marca}]][[ con velocidades de hasta {velocidad}]]. {{Sirve para llevar fotos, videos y documentos de un equipo a otro.|Es una forma simple de guardar y mover archivos entre tu PC, tu celular o tu cámara.|Sirve para ampliar el espacio de un dispositivo o para transportar archivos sin depender de la nube.}}[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ de {capacidad}]][[ {marca}]].[[ Hasta {velocidad}.]][[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- {{Si necesitás llevar archivos de un equipo a otro|Si movés documentos o trabajos entre la casa y la oficina|Si querés una copia rápida de tus archivos importantes}}
- {{Si tu cámara, tu celular o tu consola se queda sin espacio|Si querés ampliar la memoria de tu cámara o tu celular|Si necesitás espacio extra para fotos y videos}}
[beneficios]
- {capacidad} de espacio para fotos, videos y documentos
- Velocidad de hasta {velocidad} para copiar archivos
- Marca {marca}
- {garantia} de garantía y servicio técnico propio: si falla, lo resolvés con nosotros
[specs]
Marca = {marca}
Modelo = {modelo}
Capacidad = {capacidad}
Velocidad = {velocidad}
Color = {color}
[faq]
P: ¿Qué diferencia hay entre una memoria flash y un SSD?
R: Una memoria flash (pendrive o tarjeta microSD) sirve para transportar archivos o ampliar el espacio de un dispositivo. Un SSD es el almacenamiento principal de un equipo y es mucho más rápido.
P: ¿Es compatible con mi dispositivo?
R: Revisá qué formato usa tu equipo, si es una tarjeta microSD o un pendrive con conector USB. Si no estás seguro, escribinos por WhatsApp con el modelo y lo confirmamos antes de que compres.
TPL;

		return $d;
	}
}
