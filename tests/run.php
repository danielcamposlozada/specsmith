<?php
/**
 * Pruebas de Specsmith sin necesidad de WooCommerce.
 *
 * Se corren con WP-CLI, sin cargar plugins, desde cualquier instalación de WordPress:
 *   wp --skip-plugins eval-file tests/run.php /ruta/a/specsmith
 * (el argumento es la carpeta del plugin, la que tiene specsmith.php).
 */

$dir = isset( $args[0] ) ? rtrim( $args[0], '/' ) . '/' : dirname( __DIR__ ) . '/specsmith/';
if ( ! defined( 'SPECSMITH_DIR' ) ) {
	define( 'SPECSMITH_DIR', $dir );
}
foreach ( array( 'parser', 'defaults', 'engine' ) as $f ) {
	require_once $dir . "includes/class-$f.php";
}

$GLOBALS['ss_ok']   = 0;
$GLOBALS['ss_fail'] = 0;
function check( $cond, $msg ) {
	if ( $cond ) {
		++$GLOBALS['ss_ok'];
	} else {
		++$GLOBALS['ss_fail'];
		echo 'FALLA: ' . $msg . "\n";
	}
}

/* ---------- 1. Tipo y marca ---------- */
$casos = array(
	// título => array( tipo esperado, marca esperada o null )
	'MEMORIA 8GB DDR4 3200 KINGSTON VALUE RAM KVR'          => array( 'ram', 'Kingston' ),
	'DISCO SOLIDO SSD KINGSTON NV3 500GB M.2'               => array( 'ssd', 'Kingston' ),
	'DISCO RIGIDO 1TB SEAGATE BARRACUDA'                    => array( 'hdd', 'Seagate' ),
	'MSI GT 710 2GB DDR3 GEFORCE PLACA DE VIDEO'            => array( 'gpu', 'MSI' ),
	'PLACA DE VIDEO ARKTEK RADEON R5 230 2GB DDR3'          => array( 'gpu', 'Arktek' ),
	'MICROSD KINGSTON 64GB CLASE 10 C/ADAPTADOR'            => array( 'flash', 'Kingston' ),
	'PENDRIVE LEXAR JUMPDRIVE V40 32GB'                     => array( 'flash', 'Lexar' ),
	'TARJETA DE MEMORIA SANDISK 128GB MICROSDXC'            => array( 'flash', 'SanDisk' ),
	'MOUSE PAD AULA MP-W SMALL SPEED NEGRO/ROJO'            => array( 'mousepad', 'Aula' ),
	'PADMOUSE RAPTOR XL GAMER'                              => array( 'mousepad', null ),
	'VOLANTE LOGITECH G29 PS4/PS5/PC'                       => array( 'joystick', 'Logitech' ),
	'JOYSTICK ALLEYG OMEGA GAMING INALAMBRICO'              => array( 'joystick', 'Alley-G' ),
	'COOLER FAN GAMDIAS AEOLUS M2-1201 ARGB 120MM'          => array( 'cooler', 'Gamdias' ),
	'AURICULARES INTCO ULTRAPODS MAX 6 RDH-206'             => array( 'auricular', 'Intco' ),
	'MICROFONO INALAMBRICO NATEC HOPPER LAVALIER TIE'       => array( 'microfono', 'Natec' ),
	'WEBCAM GENIUS FACECAM 2010 HD'                         => array( 'webcam', 'Genius' ),
	'ROUTER TP-LINK ARCHER C6 AC1200 4 ANTENAS'             => array( 'router', 'TP-Link' ),
	'PC GAMER AMD RYZEN 5 5600 16GB 1TB SSD'                => array( 'pc', null ),
	'GABINETE FURY SHOBO SH4'                               => array( 'gabinete', null ),
	'MEMORIA RAM 16GB DDR5 5600 KINGSTON FURY BEAST'        => array( 'ram', 'Kingston' ),
	// Accesorios y servicios: no reciben ficha.
	'ARMADO Y CONFIGURACION DE PC BASICO'                   => array( 'excluir', null ),
	'REVISION Y DIAGNOSTICO DE ESTADO BASICO DE GPU/CPU/RAM' => array( 'excluir', null ),
	'CABLE HDMI 2MTS 4K'                                    => array( 'excluir', null ),
	'ADAPTADOR DIVISOR PLUG 3.5 A 2 JACK STEREO'            => array( 'excluir', null ),
	'CARGADOR NOTEBOOK SAMSUNG 14V 2.1A'                    => array( 'excluir', null ),
	'ESPUMA LIMPIA GABINETE'                                => array( 'excluir', null ),
	'SOPORTE PARA MICROFONO DE MESA'                        => array( 'excluir', null ),
	'GRIP JOYSTICK TRUST X4 GXT 267'                        => array( 'excluir', null ),
	// Que NO se excluyan.
	'AURICULARES NOGA C/CABLE 1.2MTS NEGRO'                 => array( 'auricular', 'Noga' ),
	'ADAPTADOR WIFI USB TP-LINK TL-WN725N'                  => array( 'router', 'TP-Link' ),
	'KIT X 3 COOLER GABINETE SENTEY F70 ARGB 120MM'         => array( 'cooler', 'Sentey' ),
	'FUENTE COOLER MASTER 600W 80 PLUS BRONZE'              => array( 'fuente', 'Cooler Master' ),
);
foreach ( $casos as $titulo => $esp ) {
	$p = Specsmith_Parser::parse( $titulo );
	check( $p['tipo'] === $esp[0], "tipo de «{$titulo}»: esperaba {$esp[0]}, salió {$p['tipo']}" );
	if ( null !== $esp[1] ) {
		check( $p['v']['marca'] === $esp[1], "marca de «{$titulo}»: esperaba {$esp[1]}, salió «{$p['v']['marca']}»" );
	}
}

/* ---------- 2. Datos nuevos ---------- */
$datos = array(
	array( 'COOLER FAN DEEPCOOL XFAN-80 80MM', 'medida', '80 mm' ),
	array( 'COOLER FAN DEEPCOOL XFAN-80 80MM', 'cooler_tipo', 'ventilador' ),
	array( 'CPU COOLER ID-COOLING DK-01T 90MM TDP 95W', 'cooler_tipo', 'cooler para CPU' ),
	array( 'CPU COOLER ID-COOLING DK-01T 90MM TDP 95W', 'tdp', '95 W' ),
	array( 'MOUSE PAD GAMER 260X210 MM TALLE S', 'talle', 'S' ),
	array( 'MOUSE PAD GAMER 260X210 MM TALLE S', 'medida', '260 x 210 mm' ),
	array( 'JOYSTICK DOUBLESHOCK 3 PARA PS3 NEGRO', 'plataforma', 'PS3' ),
	array( 'JOYSTICK DOUBLESHOCK 3 PARA PS3 NEGRO', 'vibracion', 'con vibración' ),
	array( 'JOYSTICK GAMER USB PARA PC / PS3', 'plataforma', 'PC, PS3' ),
	array( 'WEBCAM KELYX 1080P FULL HD C/MICROFONO', 'microfono_int', 'con micrófono integrado' ),
	array( 'WEBCAM SEIS USB HD 720P 30 FPS TAPA DE PRIVACIDAD', 'fps', '30 fps' ),
	array( 'WEBCAM SEIS USB HD 720P 30 FPS TAPA DE PRIVACIDAD', 'privacidad', 'con tapa de privacidad' ),
	array( 'WEBCAM SEIS USB HD 720P 30 FPS TAPA DE PRIVACIDAD', 'resolucion', 'HD (1280 x 720)' ),
	array( 'ROUTER CUDY WR300 300MBPS 3 ANTENAS WIFI 6', 'velocidad_red', '300 Mbps' ),
	array( 'ROUTER CUDY WR300 300MBPS 3 ANTENAS WIFI 6', 'antenas', '3 antenas' ),
	array( 'ROUTER CUDY WR300 300MBPS 3 ANTENAS WIFI 6', 'wifi', 'Wi-Fi 6' ),
	array( 'MICROFONO CORBATERO INALAMBRICO USB-C', 'tipo_mic', 'corbatero' ),
	// 1.5.1: capacidades en títulos de PC desordenados (estilo Mercado Libre).
	array( 'Pc Gamer Amd Ryzen Vega 8 Computadora Completa Rgb Wifi+ 240Gb 8Gb Radeon Rx', 'ram', '8 GB' ),
	array( 'Pc Gamer Amd Ryzen Vega 8 Computadora Completa Rgb Wifi+ 240Gb 8Gb Radeon Rx', 'almacenamiento', '240 GB' ),
	array( 'Pc Intel Core I5 12400 Armada Oficina Gestión Empresas Wifi 500Gb 16Gb Uhd Graphics 730', 'ram', '16 GB' ),
	array( 'Pc Intel Core I5 12400 Armada Oficina Gestión Empresas Wifi 500Gb 16Gb Uhd Graphics 730', 'almacenamiento', '500 GB' ),
	array( 'Pc Gamer Armada Amd Ryzen 7 5700g Rtx 4060 32gb Ssd 1tb Wifi Nvidia 5060 8gb Gddr7', 'ram', '32 GB' ),
	array( 'Pc Gamer Armada Amd Ryzen 7 5700g Rtx 4060 32gb Ssd 1tb Wifi Nvidia 5060 8gb Gddr7', 'almacenamiento', '1 TB' ),
	array( 'Pc Gamer Armada Amd Ryzen 7 5700g Rtx 4060 32gb Ssd 1tb Wifi Nvidia 5060 8gb Gddr7', 'vram', '8 GB' ),
	array( 'PC Gamer Ryzen 7 5700G 16GB 480GB + Monitor 24', 'ram', '16 GB' ),
	array( 'PC Gamer Ryzen 7 5700G 16GB 480GB + Monitor 24', 'almacenamiento', '480 GB' ),
	array( 'Computadora Completa Ryzen 7 5700g 32gb Vega 8 960gb Wifi', 'almacenamiento', '960 GB' ),
	array( 'SSD KINGSTON A400 240GB SATA', 'capacidad', '240 GB' ),
	array( 'DISCO RIGIDO WD 2.5TB', 'capacidad', '2.5 TB' ),
);
foreach ( $datos as $d ) {
	$p = Specsmith_Parser::parse( $d[0] );
	check( $p['v'][ $d[1] ] === $d[2], "dato {$d[1]} de «{$d[0]}»: esperaba «{$d[2]}», salió «{$p['v'][ $d[1] ]}»" );
}

$p = Specsmith_Parser::parse( 'COOLER FAN GAMDIAS AEOLUS 120MM' );
check( 0 === strpos( $p['v']['titulo'], 'Cooler Fan ' ), 'FAN debería escribirse Fan: ' . $p['v']['titulo'] );

/* ---------- 3. Variaciones ---------- */
$v = array( '_seed' => 'SKU-1', 'ddr' => 'DDR4', 'vacia' => '' );
$a = Specsmith_Engine::render( '{{uno|dos|tres|cuatro}} {{rojo|azul}}', $v );
$b = Specsmith_Engine::render( '{{uno|dos|tres|cuatro}} {{rojo|azul}}', $v );
check( $a === $b, 'las variaciones no son estables para el mismo SKU' );
check( false === strpos( $a, '{' ), 'quedaron llaves sin resolver: ' . $a );
$set = array();
for ( $i = 0; $i < 200; $i++ ) {
	$v['_seed'] = 'SKU-' . $i;
	$set[ Specsmith_Engine::render( '{{uno|dos|tres|cuatro}}', $v ) ] = true;
}
check( 4 === count( $set ), 'con 200 SKUs deberían salir las 4 opciones, salieron ' . count( $set ) );
$v['_seed'] = 'X';
check( 'DDR4' === Specsmith_Engine::render( '{{{vacia} x|{ddr}}}', $v ), 'una opción con variable vacía debería descartarse' );
check( 'Hola' === Specsmith_Engine::render( 'Hola', $v ), 'un texto sin variaciones debe quedar igual' );

/* ---------- 4. Reglas del dueño: nada de precios ni stock en los textos ---------- */
$prohibido = '/\$|\bARS\b|oferta|descuento|% ?OFF|\bstock\b|disponib|env[ií]o gratis|cuotas/iu';
$muestras  = array( 'ram' => 'MEMORIA 8GB DDR4 3200 KINGSTON VALUE RAM', 'ssd' => 'SSD M.2 1TB ADATA LEGEND 900', 'gabinete' => 'GABINETE SENTEY F70 ARGB', 'cooler' => 'COOLER FAN DEEPCOOL 120MM ARGB', 'mousepad' => 'MOUSE PAD AULA SMALL', 'impresora' => 'IMPRESORA EPSON L3250 WIFI', 'webcam' => 'WEBCAM GENIUS 1080P', 'microfono' => 'MICROFONO NATEC LAVALIER', 'joystick' => 'JOYSTICK GAMER PS4', 'router' => 'ROUTER TP-LINK 300MBPS', 'flash' => 'PENDRIVE LEXAR 32GB', 'monitor' => 'MONITOR SAMSUNG 24 75HZ', 'mouse' => 'MOUSE LOGITECH G203', 'teclado' => 'TECLADO REDRAGON KUMARA', 'generico' => 'ALGO RARO XYZ' );
foreach ( $muestras as $tipo => $titulo ) {
	for ( $i = 0; $i < 30; $i++ ) {
		// Se prueba con semillas distintas para recorrer las variantes.
		$tpl  = Specsmith_Engine::template( $tipo );
		$text = '';
		foreach ( $tpl as $sec ) {
			$text .= ' ' . implode( ' ', $sec );
		}
		$v       = Specsmith_Engine::vars_for( null, Specsmith_Parser::parse( $titulo ) );
		$v['_seed'] = 'S' . $i;
		$out     = Specsmith_Engine::render( $text, $v );
		if ( preg_match( $prohibido, $out, $m ) ) {
			check( false, "el tipo $tipo menciona «{$m[0]}» (precio, oferta o stock)" );
			break;
		}
	}
	$parsed = Specsmith_Parser::parse( $titulo );
	check( $parsed['tipo'] === $tipo, "la muestra de $tipo se detectó como {$parsed['tipo']}" );
}
// Y también las plantillas crudas, sin renderizar (cubre todas las variantes de golpe).
foreach ( Specsmith_Defaults::all() as $tipo => $texto ) {
	check( ! preg_match( $prohibido, $texto, $m ), "plantilla $tipo: contiene «" . ( isset( $m[0] ) ? $m[0] : '' ) . '»' );
	check( substr_count( $texto, '{{' ) === substr_count( $texto, '}}' ), "plantilla $tipo: llaves {{ }} sin balancear" );
}
foreach ( array_keys( Specsmith_Parser::TIPOS ) as $tipo ) {
	if ( 'excluir' !== $tipo ) {
		check( isset( Specsmith_Defaults::all()[ $tipo ] ) || 'flash' === $tipo, "el tipo $tipo no tiene plantilla propia" );
	}
}

/* ---------- 5. Largo de SEO con todas las variantes ---------- */
foreach ( $muestras as $tipo => $titulo ) {
	for ( $i = 0; $i < 40; $i++ ) {
		$parsed = Specsmith_Parser::parse( $titulo );
		$v      = Specsmith_Engine::vars_for( null, $parsed );
		$v['_seed'] = 'L' . $i;
		$t      = Specsmith_Engine::template( $parsed['tipo'] );
		foreach ( array( 'meta_title' => 60, 'meta_desc' => 160 ) as $sec => $max ) {
			if ( empty( $t[ $sec ] ) ) {
				continue;
			}
			$cands = array();
			foreach ( $t[ $sec ] as $c ) {
				$cands[] = Specsmith_Engine::render( $c, $v );
			}
			$fits = false;
			foreach ( $cands as $c ) {
				if ( mb_strlen( $c ) <= $max ) {
					$fits = true;
				}
			}
			check( $fits, "$tipo: ningún candidato de $sec entra en $max caracteres (semilla L$i)" );
		}
	}
}

/* ---------- PC: RAM tras la placa, Intel por generación, Arc ---------- */
foreach ( array(
	'PC GAMER AMD RYZEN 5 5500 RX 7600 16GB 500GB SSD'        => array( 'Ryzen 5 5500', 'AMD Radeon RX 7600', '16 GB', '' ),
	'PC GAMER AMD RYZEN 7 5700 ARC B580 16GB 500GB SSD'       => array( 'Ryzen 7 5700', 'Intel Arc B580', '16 GB', '' ),
	'PC GAMER INTEL I3 12TH RTX 5050 16GB 500GB SSD'          => array( 'Intel Core i3 de 12.ª gen', 'NVIDIA GeForce RTX 5050', '16 GB', '' ),
	'PC GAMER AMD RYZEN 9 9950X3D RTX 5070TI 32GB 1TB SSD'    => array( 'Ryzen 9 9950X3D', 'NVIDIA GeForce RTX 5070 Ti', '32 GB', '' ),
	'Pc Gamer Ultra 9 285 32gb Ram 1tb M2 Rtx 5070 12gb Gddr7'  => array( 'Intel Core Ultra 9 285', 'NVIDIA GeForce RTX 5070', '32 GB', '12 GB' ),
	'PC Amd 9 9950X 3D Ram 32gb 1TB M.2 RTX 5080 16GB'         => array( 'Ryzen 9 9950X3D', 'NVIDIA GeForce RTX 5080', '32 GB', '16 GB' ),
	'Pc Intel I7 12700F Ram 32gb 1tb M.2 Rtx 5070 12GB'         => array( 'Intel Core i7 12700F', 'NVIDIA GeForce RTX 5070', '32 GB', '12 GB' ),
	'PC RYZEN 5 3500X 16GB 1TB RTX 3050 6GB'                  => array( 'Ryzen 5 3500X', 'NVIDIA GeForce RTX 3050', '16 GB', '6 GB' ),
) as $t => $w ) {
	$p = Specsmith_Parser::parse( $t, array() );
	check( $w[0] === $p['v']['cpu'], "cpu de «{$t}»: «{$p['v']['cpu']}»" );
	check( $w[1] === $p['v']['gpu'], "gpu de «{$t}»: «{$p['v']['gpu']}»" );
	check( 0 === strpos( $p['v']['ram'], $w[2] ), "ram de «{$t}»: «{$p['v']['ram']}»" );
	check( $w[3] === $p['v']['vram'], "vram de «{$t}»: «{$p['v']['vram']}»" );
}

/* ---------- Categorías: nombre presentable ---------- */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/' );
}
require_once $dir . 'includes/class-category.php';
foreach ( array(
	'PC GAMER'                                          => 'PC Gamer',
	'PC para Inteligencia Artificial | Moster IA 🔥'    => 'PC para Inteligencia Artificial',
	'Placas de Video'                                   => 'Placas de Video',
	'NOTEBOOKS'                                         => 'Notebooks',
	'Monitores 🔥'                                      => 'Monitores',
	'PERIFERICOS'                                       => 'Periféricos',
	'PC Diseno'                                         => 'PC Diseño',
) as $in => $want ) {
	$got = Specsmith_Category::nice_name( $in );
	check( $got === $want, "categoría «$in»: esperaba «$want», salió «$got»" );
}

echo "\nListo: {$GLOBALS['ss_ok']} comprobaciones bien, {$GLOBALS['ss_fail']} con falla.\n";
if ( $GLOBALS['ss_fail'] ) {
	WP_CLI::halt( 1 );
}
