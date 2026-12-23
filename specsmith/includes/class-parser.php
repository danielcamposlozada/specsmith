<?php
/**
 * Lee el título (y las categorías) de un producto y extrae sus datos técnicos con reglas.
 * No usa IA: expresiones regulares, listas de marcas y un diccionario de tipos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Parser {

	/** Tipo => [nombre, género: m, f o p (plural)] */
	const TIPOS = array(
		'pc'        => array( 'PC armada', 'f' ),
		'notebook'  => array( 'notebook', 'f' ),
		'monitor'   => array( 'monitor', 'm' ),
		'mother'    => array( 'placa madre', 'f' ),
		'gpu'       => array( 'placa de video', 'f' ),
		'cpu'       => array( 'procesador', 'm' ),
		'ram'       => array( 'memoria RAM', 'f' ),
		'ssd'       => array( 'disco SSD', 'm' ),
		'flash'     => array( 'memoria flash', 'f' ),
		'hdd'       => array( 'disco rígido', 'm' ),
		'fuente'    => array( 'fuente de alimentación', 'f' ),
		'gabinete'  => array( 'gabinete', 'm' ),
		'cooler'    => array( 'sistema de refrigeración', 'm' ),
		'auricular' => array( 'auriculares', 'p' ),
		'mouse'     => array( 'mouse', 'm' ),
		'mousepad'  => array( 'mousepad', 'm' ),
		'teclado'   => array( 'teclado', 'm' ),
		'impresora' => array( 'impresora', 'f' ),
		'webcam'    => array( 'cámara web', 'f' ),
		'microfono' => array( 'micrófono', 'm' ),
		'joystick'  => array( 'joystick', 'm' ),
		'router'    => array( 'equipo de red', 'm' ),
		'generico'  => array( 'producto', 'm' ),
		'excluir'   => array( 'accesorio o servicio (sin ficha)', 'm' ),
	);

	/** Variables que las plantillas pueden usar. */
	const VARS = array(
		'titulo', 'titulo_h', 'marca', 'modelo', 'capacidad', 'ddr', 'mhz', 'interfaz', 'velocidad',
		'pulgadas', 'hz', 'resolucion', 'panel', 'potencia', 'certificacion', 'modular', 'socket',
		'chipset', 'formato', 'cpu', 'gpu', 'vram', 'ram', 'almacenamiento', 'color', 'rgb',
		'conexion', 'dpi', 'vidrio', 'medida', 'talle', 'plataforma', 'antenas', 'fps', 'tipo_mic', 'cooler_tipo',
		'tdp', 'velocidad_red', 'vibracion', 'privacidad', 'microfono_int', 'wifi',
	);

	/**
	 * Títulos que no son un producto con ficha: accesorios, repuestos, limpieza y servicios.
	 * Se evalúa antes que el tipo y se ancla al inicio para no descartar "Auriculares con cable".
	 */
	const EXCLUIR_RX = '/^(ACCESORIOS?|CABLES?|ADAPTADOR(?! (WIFI|WI-FI|USB WIFI|BLUETOOTH|DE RED))|CARGADOR|CONVERSOR|BRAZO|SOPORTE|FILTRO|ESTUCHE|GRIP|ESPUMA|SOPLADOR|AIRE COMPRIMIDO|ARMADO|REVISION|DIAGNOSTICO|SERVICIO|INSTALACION|ACTUALIZACION|PASTA TERMICA|HONGOS?|FUNDA|BOLSO|MOCHILA|LIMPIA\w*|KIT DE LIMPIEZA)\b|\b(PARA|P)\/? LIMPIEZA\b|\bARMADO Y CONFIGURACION\b|\bDIAGNOSTICO DE\b|\bSPLITTER\b/';

	private static function type_rx() {
		return array(
			'pc'        => '/^PC\b|\b(COMPUTADORA|ALL IN ONE|IDEAL PARA)\b/',
			'notebook'  => '/\b(NOTEBOOK|LAPTOP)\b/',
			'monitor'   => '/\bMONITOR(ES)?\b/',
			'mother'    => '/\b(MOTHERBOARD|MOTHER|PLACA MADRE)\b/',
			'gpu'       => '/\b(PLACA DE VIDEO|PLACA VIDEO|GEFORCE|RADEON|RTX|GTX|GT ?\d{3,4}|RX ?\d{3,4})\b/',
			'cpu'       => '/\b(PROCESADOR|MICROPROCESADOR|MICRO|RYZEN|CORE I[3579]|CORE ULTRA)\b/',
			'flash'     => '/\b(PEN ?DRIVE|MICRO ?SD\w*|TARJETA DE MEMORIA|MEMORIA (FLASH|SD|MICRO ?SD\w*|USB)|SD CARD)\b/',
			'ram'       => '/\b(MEMORIA(S)?|RAM|D[DR]R[2345])\b/',
			'ssd'       => '/\b(SSD|NVME|M\.2|DISCO SOLIDO)\b/',
			'hdd'       => '/\b(HDD|DISCO(?! SOLIDO))\b/',
			'fuente'    => '/\b(FUENTE|PSU)\b/',
			'gabinete'  => '/\b(GABINETE(S)?|CASE)\b/',
			'cooler'    => '/\b(COOLER|WATERCOOLING|WATER COOLING|REFRIGERACION|DISIPADOR|VENTILADOR|FAN)\b/',
			'auricular' => '/\b(AURICULAR(ES)?|HEADSET|HEADPHONES?|AUDIFONOS?)\b/',
			'mousepad'  => '/\b(MOUSEPAD|MOUSE PAD|PADMOUSE|PAD)\b/',
			'mouse'     => '/\bMOUSE\b/',
			'teclado'   => '/\b(TECLADO|KEYBOARD)\b/',
			'impresora' => '/\b(IMPRESORA|MULTIFUNCION|CARTUCHO|TINTA|TONER)\b/',
			'webcam'    => '/\b(WEBCAM|CAMARA WEB|CAMARAS WEB)\b/',
			'microfono' => '/\bMICROFONO(S)?\b/',
			'joystick'  => '/\b(JOYSTICK|GAMEPAD|VOLANTE)\b/',
			'router'    => '/\b(ROUTER|ACCESS POINT|SWITCH|ADAPTADOR WIFI|PLACA DE RED)\b/',
		);
	}

	/** Marcas conocidas (forma canónica). Se pueden sumar más desde Ajustes. */
	/**
	 * Marcas conocidas: coincidencia (nombre o alias) => nombre canónico.
	 * Sale de assets/data/brands.json, más las marcas extra del ajuste.
	 * Las más largas primero, para que "Western Digital" gane a "WD".
	 *
	 * @return array<string,string>
	 */
	public static function brand_map() {
		static $base = null;
		if ( null === $base ) {
			$base = array();
			$file = SPECSMITH_DIR . 'assets/data/brands.json';
			$json = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( is_array( $json ) && ! empty( $json['brands'] ) ) {
				foreach ( $json['brands'] as $b ) {
					$base[ $b['name'] ] = $b['name'];
					foreach ( (array) ( $b['aliases'] ?? array() ) as $al ) {
						$base[ $al ] = $b['name'];
					}
				}
			} else {
				foreach ( self::legacy_brands() as $b ) {
					$base[ $b ] = $b;
				}
			}
		}
		$map   = $base;
		$extra = Specsmith_Engine::opt( 'marcas_extra' );
		if ( $extra ) {
			foreach ( preg_split( '/[,\n]+/', $extra ) as $m ) {
				$m = trim( $m );
				if ( '' !== $m ) {
					$map[ $m ] = $m;
				}
			}
		}
		uksort(
			$map,
			function ( $x, $y ) {
				return strlen( $y ) - strlen( $x );
			}
		);
		return $map;
	}

	/** @return array<string,string> línea de producto => marca (del archivo de datos). */
	private static function product_lines() {
		static $lines = null;
		if ( null === $lines ) {
			$lines = array();
			$file  = SPECSMITH_DIR . 'assets/data/brands.json';
			$json  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( (array) ( $json['lines'] ?? array() ) as $l ) {
				$lines[ $l['match'] ] = $l['brand'];
			}
		}
		return $lines;
	}

	/** @return string[] Nombres canónicos (para dar formato a los títulos). */
	public static function brands() {
		return array_values( array_unique( array_values( self::brand_map() ) ) );
	}

	private static function legacy_brands() {
		$base = 'ADATA,AMD,Intel,NVIDIA,Kingston,Corsair,ASUS,MSI,Gigabyte,Logitech,Redragon,HyperX,Seagate,Western Digital,Samsung,LG,AOC,HP,Epson,Canon,Brother,Lenovo,Acer,Dell,Galax,Zotac,PNY,Crucial,Team Group,XPG,Thermaltake,Cooler Master,NZXT,EVGA,Sentey,Aerocool,TGT,Noga,Netmak,TP-Link,D-Link,Xiaomi,Genius,Trust,Havit,Glorious,Razer,SteelSeries,JBL,Sony,Philips,ViewSonic,BenQ,Gamemax,Antec,Seasonic,ASRock,Biostar,Patriot,Lexar,SanDisk,Toshiba,Hikvision,Tenda,Mercusys,Sapphire,PowerColor,XFX,Palit,Gainward,Asrock,Be Quiet,Deepcool,Cougar,Mars Gaming,Level Up,Vorago,Verbatim,Elgato,Ubiquiti,Huawei,Motorola';
		$list = array_map( 'trim', explode( ',', $base ) );
		$extra = Specsmith_Engine::opt( 'marcas_extra' );
		if ( $extra ) {
			foreach ( preg_split( '/[,\n]+/', $extra ) as $m ) {
				$m = trim( $m );
				if ( '' !== $m ) {
					$list[] = $m;
				}
			}
		}
		usort(
			$list,
			function ( $a, $b ) {
				return strlen( $b ) - strlen( $a );
			}
		);
		return array_values( array_unique( $list ) );
	}

	private static function acronyms() {
		return array(
			'PC', 'AMD', 'RGB', 'ARGB', 'SSD', 'HDD', 'RAM', 'USB', 'LED', 'LCD', 'IPS', 'VA', 'TN', 'OLED', 'HDMI',
			'DDR', 'ATX', 'GPU', 'CPU', 'RTX', 'GTX', 'UHD', 'FHD', 'QHD', 'HD', 'GB', 'TB', 'MB', 'RX', 'XT', 'TI',
			'DPI', 'AIO', 'PSU', 'VGA', 'SATA', 'DDR', 'IA', 'ARGB', 'NVME' => 'NVMe', 'PCIE' => 'PCIe', 'WIFI' => 'WiFi', 'MHZ' => 'MHz', 'HZ' => 'Hz',
		);
	}

	/** Pasa un título de proveedor (MAYÚSCULAS, mezclado) a un título legible. */
	public static function nice_title( $raw ) {
		$brands = array();
		foreach ( self::brand_map() as $b => $canon ) {
			$brands[ strtoupper( $b ) ] = $canon;
		}
		$ac = array();
		foreach ( self::acronyms() as $k => $val ) {
			if ( is_int( $k ) ) {
				$ac[ $val ] = $val;
			} else {
				$ac[ $k ] = $val;
			}
		}
		// Errores comunes de carga y unidades.
		$raw = preg_replace( '/\bDRR([2-5])\b/i', 'DDR$1', $raw );
		$raw = preg_replace_callback(
			'/(\d)\s?(gb|tb|mb)\b/i',
			function ( $m ) {
				return $m[1] . strtoupper( $m[2] );
			},
			$raw
		);
		$raw = preg_replace( '/(\d)\s?MBP?S\b/i', '$1 MB/s', $raw );
		$raw = preg_replace( '/(\d)\s?x\s?(\d)/i', '$1x$2', $raw );

		$conn  = array( 'de', 'del', 'para', 'con', 'y', 'o', 'la', 'el', 'en', 'sin', 'por' );
		$words = explode( ' ', $raw );
		$out   = array();
		foreach ( $words as $i => $w ) {
			if ( '' === $w ) {
				continue;
			}
			$up = strtoupper( $w );
			if ( $i > 0 && in_array( strtolower( $w ), $conn, true ) ) {
				$out[] = strtolower( $w );
			} elseif ( isset( $brands[ $up ] ) ) {
				$out[] = $brands[ $up ];
			} elseif ( isset( $ac[ $up ] ) ) {
				$out[] = $ac[ $up ];
			} elseif ( in_array( $up, array( 'PAD', 'FAN', 'KIT', 'MIC', 'SET', 'TIE' ), true ) ) {
				$out[] = ucfirst( strtolower( $w ) ); // Palabras cortas comunes: no son siglas.
			} elseif ( preg_match( '/\d/', $w ) ) {
				if ( preg_match( '/^\d+x\d+$/i', $w ) ) {
					$out[] = strtolower( $w );
				} elseif ( $w === strtolower( $w ) || preg_match( '/^[A-Z][a-z]{1,3}\d+[A-Za-z]?$/', $w ) ) {
					$out[] = strtoupper( $w );
				} else {
					$out[] = $w;
				}
			} elseif ( $w === $up && strlen( $w ) >= 4 ) {
				$out[] = mb_convert_case( $w, MB_CASE_TITLE, 'UTF-8' );
			} elseif ( $w === strtolower( $w ) ) {
				$out[] = ucfirst( $w );
			} else {
				$out[] = $w;
			}
		}
		return trim( implode( ' ', $out ) );
	}

	private static function detect( $u, $cats ) {
		if ( preg_match( self::EXCLUIR_RX, $u ) ) {
			return 'excluir';
		}
		$best = '';
		$pos  = PHP_INT_MAX;
		foreach ( self::type_rx() as $tipo => $rx ) {
			if ( preg_match( $rx, $u, $m, PREG_OFFSET_CAPTURE ) && $m[0][1] < $pos ) {
				$pos  = $m[0][1];
				$best = $tipo;
			}
		}
		if ( '' !== $best ) {
			return $best;
		}
		$catu = strtoupper( remove_accents( implode( ' | ', (array) $cats ) ) );
		foreach ( self::type_rx() as $tipo => $rx ) {
			if ( preg_match( $rx, $catu ) ) {
				return $tipo;
			}
		}
		return 'generico';
	}

	private static function fmt_cap( $num, $unit ) {
		$num = str_replace( ',', '.', $num );
		if ( false !== strpos( $num, '.' ) ) { // Solo se limpian ceros decimales: 240 sigue siendo 240.
			$num = rtrim( rtrim( $num, '0' ), '.' );
		}
		return $num . ' ' . $unit;
	}

	private static function cpu_nice( $s ) {
		$s = strtolower( trim( $s ) );
		$s = preg_replace( '/\s+/', ' ', $s );
		$s = ucwords( $s );
		$s = preg_replace_callback(
			'/\b(\d{3,5})([a-z][a-z0-9]{0,2})\b/i',
			function ( $m ) {
				return $m[1] . strtoupper( $m[2] );
			},
			$s
		);
		$s = preg_replace( '/\bI([3579])\b/', 'i$1', $s );
		$s = preg_replace( '/\bI([3579])-/', 'i$1-', $s );
		if ( preg_match( '/^i[3579]/', $s ) ) {
			$s = 'Intel Core ' . $s;
		}
		return $s;
	}

	/**
	 * @return array{tipo:string,v:array<string,string>}
	 */
	public static function parse( $title, $cats = array() ) {
		$raw = html_entity_decode( wp_strip_all_tags( (string) $title ), ENT_QUOTES, 'UTF-8' );
		$raw = str_replace( array( '×', '✕' ), 'x', $raw );
		$raw = trim( preg_replace( '/\s+/u', ' ', $raw ) );
		$r   = remove_accents( $raw );
		$u   = strtoupper( $r );

		$tipo = self::detect( $u, $cats );
		$v    = array_fill_keys( self::VARS, '' );

		$v['titulo']   = self::nice_title( $raw );
		$v['titulo_h'] = self::short( $v['titulo'], 52 );

		// Marca.
		$brand_pos = null;
		foreach ( self::brand_map() as $b => $canon ) {
			if ( preg_match( '/(?<![A-Z0-9])' . preg_quote( strtoupper( $b ), '/' ) . '(?![A-Z0-9])/', $u, $m, PREG_OFFSET_CAPTURE ) ) {
				$v['marca'] = $canon;
				$brand_pos  = array( $m[0][1], strlen( $m[0][0] ) );
				break;
			}
		}

		// Respaldo: si el título no nombra la marca, a veces la delata la línea de producto.
		if ( '' === $v['marca'] ) {
			foreach ( self::product_lines() as $line => $canon ) {
				if ( preg_match( '/(?<![A-Z0-9])' . preg_quote( strtoupper( $line ), '/' ) . '(?![A-Z0-9])/', $u ) ) {
					$v['marca'] = $canon;
					break;
				}
			}
		}

		// Memoria y tipo.
		if ( preg_match( '/\bD[DR]R([2-5])\b/', $u, $m ) ) {
			$v['ddr'] = 'DDR' . $m[1];
		}
		if ( preg_match( '/\b(\d{3,5})\s?(MHZ|MT\/S)\b/', $u, $m ) ) {
			$v['mhz'] = $m[1] . ' MHz';
		}
		if ( preg_match( '/\b(\d{3,5})\s?(MB\/?S|MBPS)\b/', $u, $m ) ) {
			$v['velocidad'] = $m[1] . ' MB/s';
		}
		if ( preg_match( '/\bNVME\b/', $u ) ) {
			$v['interfaz'] = 'M.2 NVMe';
		} elseif ( preg_match( '/\bM\.2\b/', $u ) ) {
			$v['interfaz'] = 'M.2';
		} elseif ( preg_match( '/\bSATA\b/', $u ) ) {
			$v['interfaz'] = 'SATA';
		}
		if ( $v['interfaz'] && preg_match( '/PCIE?\s?(?:GEN)?\s?([3-5])(?:\.0)?/', $u, $m ) ) {
			$v['interfaz'] .= ' PCIe ' . $m[1] . '.0';
		}

		// Capacidades: se clasifican por la palabra de al lado.
		$cap = array( 'ram' => array(), 'sto' => array(), 'vram' => array(), 'otro' => array() );
		if ( preg_match_all( '/(?<![\w.,])(\d+(?:[.,]\d+)?)\s?(TB|GB)\b(?:\s+(G?D[DR]R\d|SSD|NVME|M\.2|HDD|SATA|RAM))?/', $u, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			foreach ( $mm as $m ) {
				$label  = self::fmt_cap( $m[1][0], $m[2][0] );
				$tag    = isset( $m[3] ) ? $m[3][0] : '';
				$off    = $m[0][1];
				$before = substr( $u, max( 0, $off - 14 ), min( 14, $off ) );
				if ( 0 === strpos( $tag, 'G' ) ) {
					$cap['vram'][] = $label; // 8GB GDDR6/GDDR7: memoria de video.
				} elseif ( preg_match( '/D[DR]R|RAM/', $tag ) || preg_match( '/(MEMORIA|RAM)\s*$/', $before ) ) {
					$cap['ram'][] = $label;
				} elseif ( preg_match( '/SSD|NVME|M\.2|HDD|SATA/', $tag ) || preg_match( '/(SSD|NVME|M\.2|HDD|DISCO)\s*$/', $before ) ) {
					$cap['sto'][] = $label;
				} elseif ( preg_match( '/(RTX|GTX|RX|ARC|RADEON|GEFORCE)[\s\w]{0,12}$/', $before ) ) {
					$cap['vram'][] = $label;
				} elseif ( 'TB' === $m[2][0] ) {
					$cap['sto'][] = $label;
				} else {
					$cap['otro'][] = $label;
				}
			}
		}
		$kit = '';
		if ( preg_match( '/\b(\d)\s?X\s?(\d+)\s?GB\b/', $u, $m ) ) {
			$kit = ( (int) $m[1] * (int) $m[2] ) . ' GB (' . $m[1] . ' x ' . $m[2] . ' GB)';
		}
		$first_gb = function ( $list, $max = 64 ) {
			foreach ( $list as $l ) {
				if ( (int) $l <= $max && false !== strpos( $l, 'GB' ) ) {
					return $l;
				}
			}
			return '';
		};
		$big_gb = function ( $list ) {
			foreach ( $list as $l ) {
				if ( (int) $l >= 128 && false !== strpos( $l, 'GB' ) ) {
					return $l;
				}
			}
			return '';
		};

		if ( in_array( $tipo, array( 'ram' ), true ) ) {
			$v['capacidad'] = $kit ? $kit : ( $cap['ram'] ? $cap['ram'][0] : ( $cap['otro'] ? $cap['otro'][0] : '' ) );
		} elseif ( in_array( $tipo, array( 'ssd', 'hdd' ), true ) ) {
			$v['capacidad'] = $cap['sto'] ? $cap['sto'][0] : ( $cap['otro'] ? $cap['otro'][0] : '' );
		} elseif ( 'gpu' === $tipo ) {
			$v['vram']      = $cap['vram'] ? $cap['vram'][0] : ( $cap['otro'] ? $cap['otro'][0] : '' );
			$v['capacidad'] = $v['vram'];
		} elseif ( in_array( $tipo, array( 'pc', 'notebook' ), true ) ) {
			// En títulos desordenados ("32GB SSD 1TB") un GB chico marcado como disco es en realidad la RAM.
			$sto_big = array();
			$sto_low = array();
			foreach ( $cap['sto'] as $l ) {
				if ( false !== strpos( $l, 'TB' ) || (int) $l >= 120 ) {
					$sto_big[] = $l;
				} else {
					$sto_low[] = $l;
				}
			}
			$ram = $cap['ram'] ? $cap['ram'][0] : $first_gb( $cap['otro'] );
			// "RX 7600 16GB 500GB": sin otra cifra de RAM ni GDDR, los GB que siguen a la placa son la RAM del equipo.
			if ( '' === $ram && ! $sto_low && 1 === count( $cap['vram'] ) && ! preg_match( '/G?DDR[5-7]X?\b.*(RTX|GTX|RX|ARC)|(RTX|GTX|RX|ARC)[^|]*\bG?DDR[5-7]|VRAM/', $u ) && ( $cap['sto'] || $big_gb( $cap['otro'] ) ) ) {
				$ram          = $cap['vram'][0];
				$cap['vram']  = array();
			}
			if ( '' === $ram && $sto_low && ( $sto_big || $big_gb( $cap['otro'] ) ) ) {
				$ram = $sto_low[0];
			}
			$v['ram']       = trim( $ram . ( $ram && $v['ddr'] ? ' ' . $v['ddr'] : '' ) );
			$v['almacenamiento'] = $sto_big ? $sto_big[0] : ( $big_gb( $cap['otro'] ) ? $big_gb( $cap['otro'] ) : ( $sto_low && $sto_low[0] !== $ram ? $sto_low[0] : '' ) );
			$v['vram']      = $cap['vram'] ? $cap['vram'][0] : '';
		} else {
			$any            = array_merge( $cap['sto'], $cap['ram'], $cap['otro'] );
			$v['capacidad'] = $any ? $any[0] : '';
		}

		// Procesador y placa de video.
		if ( preg_match( '/\bI([3579])\s?(\d{1,2})\s?(?:TH|VA|MA|GEN)\b/', $u, $m ) ) {
			$v['cpu'] = 'Intel Core i' . $m[1] . ' de ' . $m[2] . '.ª gen';
		} elseif ( preg_match( '/\b(?:CORE\s?)?ULTRA\s?([579])\s?(\d{3})([A-Z]{0,2})\b/', $u, $m ) ) {
			$v['cpu'] = 'Intel Core Ultra ' . $m[1] . ' ' . $m[2] . $m[3];
		} elseif ( preg_match( '/\bAMD\s([3579])\s(\d{4})(X?)\s?(3D)?\b/', $u, $m ) ) {
			$v['cpu'] = 'Ryzen ' . $m[1] . ' ' . $m[2] . $m[3] . ( empty( $m[4] ) ? '' : '3D' );
		} elseif ( preg_match( '/\b(RYZEN\s?[3579]\s?\d{4,5}[A-Z0-9]{0,3}|CORE\s?(?:ULTRA\s?)?[3579][\s-]?\d{3,5}[A-Z]{0,2}|I[3579][\s-]?\d{4,5}[A-Z]{0,2}|PENTIUM\s?\w*\s?G?\d{3,4}|CELERON\s?\w*\s?G?\d{3,4}|ATHLON\s?\w*\s?\d{3,4}[A-Z]*)\b/', $u, $m ) ) {
			$v['cpu'] = self::cpu_nice( $m[1] );
		}
		if ( preg_match( '/\b(RTX|GTX|RX)\s?(\d{3,4})((?:\s?(?:TI|SUPER|XT|XTX|GRE))*)\b/', $u, $m ) ) {
			$tail = trim( preg_replace( '/\s+/', ' ', $m[3] ) );
			$tail = $tail ? ' ' . ucwords( strtolower( $tail ) ) : '';
			$tail = str_replace( array( 'Xt', 'Xtx', 'Gre' ), array( 'XT', 'XTX', 'GRE' ), $tail );
			$pre  = ( 'RX' === $m[1] ) ? 'AMD Radeon RX ' : 'NVIDIA GeForce ' . $m[1] . ' ';
			$v['gpu'] = $pre . $m[2] . $tail;
		} elseif ( preg_match( '/\bARC\s?([AB]\d{3})\b/', $u, $m ) ) {
			$v['gpu'] = 'Intel Arc ' . $m[1];
		} elseif ( preg_match( '/\bRADEON\s?(\d{3}M)\b/', $u, $m ) ) {
			$v['gpu'] = 'AMD Radeon ' . $m[1] . ' (integrada)';
		}

		// Pantalla.
		if ( preg_match( '/(\d{2}(?:[.,]\d)?)\s?(?:"|”|\'\'|PULG(?:ADAS)?\b|IN\b)/', $r, $m ) ) {
			$v['pulgadas'] = str_replace( '.', ',', $m[1] ) . '"';
		} elseif ( in_array( $tipo, array( 'monitor', 'pc', 'notebook' ), true ) && preg_match( '/\b(?:LED|LCD|MONITOR)\s?(\d{2}(?:[.,]\d)?)\b(?!\s?(?:GB|TB|W\b))/', $u, $m ) ) {
			$v['pulgadas'] = str_replace( '.', ',', $m[1] ) . '"';
		}
		if ( preg_match( '/\b(\d{2,3})\s?HZ\b/', $u, $m ) ) {
			$v['hz'] = $m[1] . ' Hz';
		}
		if ( preg_match( '/\b(4K|UHD|2160P)\b/', $u ) ) {
			$v['resolucion'] = '4K UHD (3840 x 2160)';
		} elseif ( preg_match( '/\b(QHD|2K|1440P)\b/', $u ) ) {
			$v['resolucion'] = 'QHD (2560 x 1440)';
		} elseif ( preg_match( '/\b(FULL ?HD|FHD|1080P)\b/', $u ) ) {
			$v['resolucion'] = 'Full HD (1920 x 1080)';
		}
		if ( preg_match( '/\b(IPS|OLED|VA|TN)\b/', $u, $m ) ) {
			$v['panel'] = $m[1];
		}

		// Fuente.
		if ( 'fuente' === $tipo && preg_match( '/\b(\d{3,4})\s?W\b/', $u, $m ) ) {
			$v['potencia'] = $m[1] . ' W';
		}
		if ( preg_match( '/80\s?\+?\s?(?:PLUS)?\s?(WHITE|BRONZE|SILVER|GOLD|PLATINUM|TITANIUM)?/', $u, $m ) && 'fuente' === $tipo ) {
			$v['certificacion'] = '80 Plus' . ( ! empty( $m[1] ) ? ' ' . ucfirst( strtolower( $m[1] ) ) : '' );
		}
		if ( preg_match( '/\b(FULL MODULAR|SEMI MODULAR|MODULAR)\b/', $u, $m ) ) {
			$v['modular'] = ucfirst( strtolower( $m[1] ) );
		}

		// Placa madre y gabinete.
		if ( preg_match( '/\b(AM[345]|LGA\s?\d{3,4})\b/', $u, $m ) ) {
			$v['socket'] = str_replace( ' ', '', $m[1] );
		}
		if ( preg_match( '/\b([ABHXZQ]\d{3}[EM]?)\b/', $u, $m ) && in_array( $tipo, array( 'mother', 'pc' ), true ) ) {
			$v['chipset'] = $m[1];
		}
		if ( preg_match( '/\b(MICRO[\s-]?ATX|M-?ATX|MINI[\s-]?ITX|E-?ATX|ATX)\b/', $u, $m ) ) {
			$f = strtoupper( $m[1] );
			$v['formato'] = preg_match( '/MICRO|M-?ATX/', $f ) ? 'Micro ATX' : ( preg_match( '/ITX/', $f ) ? 'Mini ITX' : ( preg_match( '/^E/', $f ) ? 'E-ATX' : 'ATX' ) );
		}
		if ( preg_match( '/\b(VIDRIO TEMPLADO|TEMPERED GLASS|GLASS)\b/', $u ) ) {
			$v['vidrio'] = 'Vidrio templado';
		}

		// Periféricos.
		if ( preg_match( '/\b(ARGB|RGB)\b/', $u, $m ) ) {
			$v['rgb'] = $m[1];
		}
		if ( preg_match( '/\b(WIRELESS|INALAMBRIC[OA]S?|2\.4G)\b/', $u ) ) {
			$v['conexion'] = 'inalámbrico';
		} elseif ( preg_match( '/\bBLUETOOTH\b/', $u ) ) {
			$v['conexion'] = 'Bluetooth';
		} elseif ( preg_match( '/\bUSB\b/', $u ) ) {
			$v['conexion'] = 'USB';
		} elseif ( preg_match( '/\b(3\.5\s?MM|JACK)\b/', $u ) ) {
			$v['conexion'] = 'con ficha de 3,5 mm';
		}
		if ( preg_match( '/\b(\d{3,6})\s?DPI\b/', $u, $m ) ) {
			$v['dpi'] = $m[1] . ' DPI';
		}
		$colors = array( 'BLACK' => 'Negro', 'NEGRO' => 'Negro', 'WHITE' => 'Blanco', 'BLANCO' => 'Blanco', 'PINK' => 'Rosa', 'ROSA' => 'Rosa', 'BLUE' => 'Azul', 'AZUL' => 'Azul', 'RED' => 'Rojo', 'ROJO' => 'Rojo', 'GRAY' => 'Gris', 'GREY' => 'Gris', 'GRIS' => 'Gris', 'SILVER' => 'Plateado', 'PURPLE' => 'Violeta', 'VIOLETA' => 'Violeta' );
		foreach ( $colors as $k => $name ) {
			if ( preg_match( '/\b' . $k . '\b/', $u ) ) {
				$v['color'] = $name;
				break;
			}
		}

		// Datos de periféricos y redes (solo specs que el título dice de forma explícita).
		if ( preg_match( '/\b(\d{2,3})\s?X\s?(\d{2,3})\s?(MM|CM)\b/', $u, $m ) ) {
			$v['medida'] = $m[1] . ' x ' . $m[2] . ' ' . strtolower( $m[3] );
		} elseif ( preg_match( '/\b(\d{2,3})\s?MM\b/', $u, $m ) ) {
			$v['medida'] = $m[1] . ' mm';
		}
		if ( 'mousepad' === $tipo && preg_match( '/\b(XXL|XL|SMALL|MEDIUM|LARGE)\b|\b(?:TALLE|SIZE)\s?(S|M|L)\b|\s(S|M|L)$/', $u, $m ) ) {
			$sizes      = array( 'SMALL' => 'S', 'MEDIUM' => 'M', 'LARGE' => 'L' );
			$raw_size   = '' !== $m[1] ? $m[1] : ( ! empty( $m[2] ) ? $m[2] : ( isset( $m[3] ) ? $m[3] : '' ) );
			$v['talle'] = isset( $sizes[ $raw_size ] ) ? $sizes[ $raw_size ] : $raw_size;
		}
		if ( 'joystick' === $tipo && preg_match_all( '/\b(PS[345]|XBOX(?: ONE| SERIES [XS])?|SWITCH|ANDROID|PC)\b/', $u, $mm ) ) {
			$plat = array();
			foreach ( $mm[1] as $pl ) {
				$pl = 'SWITCH' === $pl ? 'Nintendo Switch' : ( 0 === strpos( $pl, 'XBOX' ) ? ucwords( strtolower( $pl ) ) : ( 'ANDROID' === $pl ? 'Android' : $pl ) );
				$plat[ $pl ] = $pl;
			}
			$v['plataforma'] = implode( ', ', array_values( $plat ) );
		}
		if ( preg_match( '/\b(\d)\s?ANTENAS?\b/', $u, $m ) ) {
			$v['antenas'] = $m[1] . ' antenas';
		}
		if ( 'router' === $tipo ) {
			if ( preg_match( '/\b(\d{2,4})\s?MBPS\b/', $u, $m ) ) {
				$v['velocidad_red'] = $m[1] . ' Mbps';
			} elseif ( preg_match( '/\b(\d)\s?GBPS\b/', $u, $m ) ) {
				$v['velocidad_red'] = $m[1] . ' Gbps';
			} elseif ( preg_match( '/\b(?:N|AC|AX)(\d{3,4})\b/', $u, $m ) ) {
				$v['velocidad_red'] = $m[1] . ' Mbps';
			}
		}
		if ( preg_match( '/\bWI-?FI ?([456]E?)\b/', $u, $m ) ) {
			$v['wifi'] = 'Wi-Fi ' . $m[1];
		}
		if ( preg_match( '/\b(\d{2,3})\s?FPS\b/', $u, $m ) ) {
			$v['fps'] = $m[1] . ' fps';
		}
		if ( 'microfono' === $tipo ) {
			$mic = array( 'CORBATERO' => 'corbatero', 'LAVALIER' => 'lavalier', 'SOLAPA' => 'de solapa', 'KARAOKE' => 'karaoke', 'CONDENSADOR' => 'condensador', 'CONDENSER' => 'condensador' );
			foreach ( $mic as $k => $name ) {
				if ( preg_match( '/\b' . $k . '\b/', $u ) ) {
					$v['tipo_mic'] = $name;
					break;
				}
			}
		}
		if ( 'cooler' === $tipo ) {
			if ( preg_match( '/\b(FAN|VENTILADOR(ES)?)\b/', $u ) ) {
				$v['cooler_tipo'] = 'ventilador';
			} elseif ( preg_match( '/\b(CPU|DISIPADOR|AIO|LIQUID\w*|WATER ?COOLING)\b/', $u ) ) {
				$v['cooler_tipo'] = 'cooler para CPU';
			}
			if ( preg_match( '/\bTDP\s?:?\s?(\d{2,3})\s?W\b/', $u, $m ) ) {
				$v['tdp'] = $m[1] . ' W';
			}
		}
		if ( preg_match( '/\b(VIBRACION|DOUBLE ?SHOCK|DUAL ?SHOCK|RUMBLE)\b/', $u ) ) {
			$v['vibracion'] = 'con vibración';
		}
		if ( 'webcam' === $tipo ) {
			if ( preg_match( '/\b(TAPA|PRIVACY|PRIVACIDAD)\b/', $u ) ) {
				$v['privacidad'] = 'con tapa de privacidad';
			}
			if ( preg_match( '/\b(MICROFONO|MIC)\b/', $u ) ) {
				$v['microfono_int'] = 'con micrófono integrado';
			}
			if ( '' === $v['resolucion'] ) {
				if ( preg_match( '/\b(HD|720P)\b/', $u ) ) {
					$v['resolucion'] = 'HD (1280 x 720)';
				} elseif ( preg_match( '/\b480P\b/', $u ) ) {
					$v['resolucion'] = '480p (640 x 480)';
				}
			}
		}

		// En una PC armada la "marca" que aparece es la del procesador o la placa: no es la de la PC.
		if ( 'pc' === $tipo ) {
			$v['marca'] = '';
			$brand_pos  = null;
		}

		// Modelo: lo que queda después de la marca, sin los datos ya extraídos.
		if ( $brand_pos ) {
			$rest = trim( substr( $r, $brand_pos[0] + $brand_pos[1] ) );
			$strip = array(
				'/(?<![\w.,])\d+(?:[.,]\d+)?\s?(TB|GB|MHZ|HZ|W|DPI)\b/i',
				'/\b\d{3,5}\s?(MB\/?S|MBPS)\b/i',
				'/\b\d{2}(?:[.,]\d)?\s?("|\'\'|PULG(?:ADAS)?)/i',
				'/\b(RTX|GTX|RX)\s?\d{3,4}(\s?(TI|SUPER|XT|XTX|GRE))*\b/i',
				'/\b80\s?\+?\s?(PLUS)?\s?(WHITE|BRONZE|SILVER|GOLD|PLATINUM|TITANIUM)?\b/i',
				'/\b(AM[345]|LGA\s?\d{3,4}|MICRO[\s-]?ATX|MINI[\s-]?ITX|E-?ATX|ATX)\b/i',
				'/\b(D[DR]R[2-5]|NVME|SATA|SSD|HDD|M\.2|A?RGB|IPS|OLED|FULL ?HD|FHD|QHD|UHD|4K|GAMER|GAMING)\b/i',
				'/\b(BLACK|WHITE|NEGRO|BLANCO|PINK|ROSA|BLUE|AZUL|RED|ROJO|GRAY|GREY|GRIS|SILVER|PURPLE|VIOLETA)\b/i',
			);
			$rest = preg_replace( $strip, ' ', $rest );
			$rest = trim( preg_replace( '/\s+/', ' ', $rest ), " -|,/+" );
			$words = array_slice( explode( ' ', $rest ), 0, 6 );
			$v['modelo'] = $rest ? self::nice_title( implode( ' ', $words ) ) : '';
		}

		return array( 'tipo' => $tipo, 'v' => $v );
	}

	public static function short( $s, $max ) {
		if ( mb_strlen( $s ) <= $max ) {
			return $s;
		}
		$cut = mb_substr( $s, 0, $max );
		$sp  = mb_strrpos( $cut, ' ' );
		$cut = rtrim( $sp ? mb_substr( $cut, 0, $sp ) : $cut, ' ,-|+' );
		return rtrim( preg_replace( '/\s+(de|del|con|y|para|\+|-)$/iu', '', $cut ), ' ,-|+' );
	}

	/** Artículo + nombre del tipo: "una memoria RAM", "unos auriculares". */
	public static function articulo( $tipo ) {
		$t = isset( self::TIPOS[ $tipo ] ) ? self::TIPOS[ $tipo ] : self::TIPOS['generico'];
		switch ( $t[1] ) {
			case 'f':
				return 'una ' . $t[0];
			case 'p':
				return 'unos ' . $t[0];
			default:
				return 'un ' . $t[0];
		}
	}
}
