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
{titulo} es {un_tipo}[[ {ddr}]][[ de {capacidad}]][[ a {mhz}]][[ de la marca {marca}]]. Sirve para que tu PC trabaje con más programas abiertos a la vez, juegue con más fluidez y edite sin tirones.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {ddr}]][[ de {capacidad}]][[ a {mhz}]][[ {marca}]]. Más margen para que tu PC rinda.[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si tu PC se traba al abrir varios programas o muchas pestañas
- Si querés mejorar tu equipo sin cambiarlo entero
- Si jugás o editás y la memoria se te queda corta
[beneficios]
- {capacidad} de capacidad: más programas y pestañas abiertas sin que la PC se trabe
- Es {ddr}: solo entra en placas madre {ddr}, por eso conviene confirmar la tuya antes de comprar
- {mhz} de velocidad para una respuesta más ágil al jugar y editar
- Iluminación {rgb} para darle estilo a tu equipo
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
R: Depende de tu placa madre: {el_nombre} es {ddr} y solo funciona en placas {ddr}. Si no sabés cuál tenés, escribinos por WhatsApp con el modelo de tu placa y te confirmamos antes de que compres.
P: ¿Cuánta memoria RAM necesito?
R: Para oficina y estudio alcanzan 8 GB. Para jugar, editar o trabajar con muchos programas conviene 16 GB o más.[[ Este módulo es de {capacidad}.]]
TPL;

		$d['ssd'] = <<<'TPL'
[definicion]
{titulo} es {un_tipo}[[ {interfaz}]][[ de {capacidad}]][[ de la marca {marca}]][[ con velocidades de hasta {velocidad}]]. Sirve para que tu equipo arranque, abra programas y cargue juegos mucho más rápido que con un disco mecánico.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {interfaz}]][[ de {capacidad}]][[ {marca}]].[[ Hasta {velocidad}.]][[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si tu PC o notebook tarda en arrancar y querés renovarla sin cambiarla entera
- Si jugás y no querés esperar las pantallas de carga
- Si editás fotos o video y movés archivos pesados todos los días
[beneficios]
- {capacidad} de espacio para el sistema, los programas y los juegos
- Velocidad de hasta {velocidad}: el equipo arranca y carga mucho más rápido
- Interfaz {interfaz}: confirmá que tu equipo tenga la conexión compatible
- Sin partes móviles: silencioso y más resistente a golpes que un disco mecánico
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
R: Un SSD guarda los datos en memoria flash, sin partes móviles. Por eso es más rápido, silencioso y resistente a golpes que un disco rígido mecánico.
P: ¿Mi equipo es compatible con {el_nombre}?
R: Depende de la conexión: este modelo usa {interfaz}. Si no estás seguro de qué acepta tu equipo, escribinos por WhatsApp con su modelo y lo confirmamos antes de que compres.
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
{titulo} es {un_tipo}[[ de la marca {marca}]][[ con {vidrio}]][[ para placas {formato}]]. Sirve para alojar y refrigerar los componentes de tu PC, con lugar para ordenar los cables y ampliarla después.[[ Tiene {garantia} de garantía.]]
[corta]
{tipo_cap}[[ {marca}]][[ {modelo}]][[ para placas {formato}]].[[ {garantia} de garantía.]] Servicio técnico propio.
[para_quien]
- Si estás armando una PC desde cero
- Si querés mostrar tus componentes
- Si tu gabinete actual se queda chico para ampliar
[beneficios]
- Formato {formato}: confirmá que coincida con el de tu placa madre
- {vidrio} para ver el interior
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
R: Revisá el formato que admite el gabinete (ATX, Micro ATX o Mini ITX) y compará con el de tu placa madre. Si tenés dudas, escribinos por WhatsApp con el modelo y lo confirmamos.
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

		return $d;
	}
}
