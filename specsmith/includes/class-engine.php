<?php
/**
 * Motor de plantillas: toma un producto y devuelve su ficha completa.
 * Todo por reglas. No hay llamadas externas ni IA.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Engine {

	const OPT = 'specsmith_opt';
	const TPL = 'specsmith_tpl';

	/** Ajustes iniciales de un sitio: wp-content/specsmith-config.json (fuera del plugin, no lo pisan las actualizaciones). */
	public static function preset() {
		static $cache = null;
		if ( null !== $cache ) {
			return $cache;
		}
		$cache = array();
		$file  = WP_CONTENT_DIR . '/specsmith-config.json';
		if ( is_readable( $file ) ) {
			$data = json_decode( (string) file_get_contents( $file ), true ); // Archivo local del propio sitio.
			if ( is_array( $data ) ) {
				foreach ( array( 'tienda', 'garantia_comp', 'garantia_pc', 'garantia_nb', 'factura', 'pagos', 'retiro', 'cta', 'seo_plugin', 'marcas_extra' ) as $k ) {
					if ( isset( $data[ $k ] ) && is_scalar( $data[ $k ] ) ) {
						$cache[ $k ] = sanitize_textarea_field( (string) $data[ $k ] );
					}
				}
			}
		}
		return $cache;
	}

	public static function defaults() {
		$d = array(
			'tienda'         => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'garantia_comp'  => '',
			'garantia_pc'    => '',
			'garantia_nb'    => '',
			'factura'        => '',
			'pagos'          => '',
			'retiro'         => '',
			'cta'            => '¿Dudas con la compatibilidad? Escribinos y te asesoramos sin compromiso.',
			'seo_plugin'     => 'auto',
			'faq_schema'     => 1,
			'solo_seo'       => 0,
			'marcas_extra'   => '',
			'check_updates'  => 1,
		);
		return apply_filters( 'specsmith_defaults', array_merge( $d, self::preset() ) );
	}

	public static function opt( $key = null ) {
		$o = wp_parse_args( (array) get_option( self::OPT, array() ), self::defaults() );
		return null === $key ? $o : ( isset( $o[ $key ] ) ? $o[ $key ] : '' );
	}

	/* ---------- plantillas ---------- */

	/** Convierte el texto de una plantilla en secciones. */
	public static function parse_template( $text ) {
		$sections = array();
		$cur      = null;
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			if ( preg_match( '/^\[([a-z_]+)\]\s*$/', trim( $line ), $m ) ) {
				$cur              = $m[1];
				$sections[ $cur ] = array();
				continue;
			}
			if ( null !== $cur && '' !== trim( $line ) ) {
				$sections[ $cur ][] = trim( $line );
			}
		}
		return $sections;
	}

	public static function template_text( $tipo ) {
		$custom = (array) get_option( self::TPL, array() );
		if ( ! empty( $custom[ $tipo ] ) ) {
			return $custom[ $tipo ];
		}
		$all = Specsmith_Defaults::all();
		if ( isset( $all[ $tipo ] ) ) {
			return $all[ $tipo ];
		}
		return $all['generico'];
	}

	public static function template( $tipo ) {
		$base = self::parse_template( self::template_text( '_base' ) );
		$type = self::parse_template( self::template_text( $tipo ) );
		$t    = array_merge( $base, $type );
		if ( isset( $base['faq'] ) && isset( $type['faq'] ) ) {
			$t['faq'] = array_merge( $type['faq'], $base['faq'] );
		}
		return $t;
	}

	/* ---------- render ---------- */

	/**
	 * Variaciones: {{opción A|opción B|opción C}}. Elige una opción de forma estable por producto
	 * (el mismo SKU siempre da el mismo texto) y de forma independiente en cada frase.
	 * Una opción puede llevar {variables} y [[bloques]], pero no otra variación adentro.
	 * Se descartan las opciones cuya {variable} (fuera de [[ ]]) esté vacía.
	 */
	public static function expand( $tpl, $v ) {
		if ( false === strpos( $tpl, '{{' ) ) {
			return $tpl;
		}
		$seed = isset( $v['_seed'] ) ? (string) $v['_seed'] : '';
		return preg_replace_callback(
			'/\{\{((?:[^{}]|\{\w+\})+?)\}\}/u',
			function ( $m ) use ( $seed, $v ) {
				$opts  = explode( '|', $m[1] );
				$valid = array();
				foreach ( $opts as $o ) {
					$plain = preg_replace( '/\[\[.*?\]\]/su', '', $o );
					$ok    = true;
					if ( preg_match_all( '/\{(\w+)\}/', $plain, $mm ) ) {
						foreach ( $mm[1] as $k ) {
							if ( ! isset( $v[ $k ] ) || '' === $v[ $k ] ) {
								$ok = false;
								break;
							}
						}
					}
					if ( $ok ) {
						$valid[] = trim( $o );
					}
				}
				if ( ! $valid ) {
					$valid = array_map( 'trim', $opts );
				}
				return $valid[ sprintf( '%u', crc32( $seed . '|' . $m[0] ) ) % count( $valid ) ];
			},
			$tpl
		);
	}

	/**
	 * @param string $tpl    Texto con {variables} y [[bloques]].
	 * @param array  $v      Variables.
	 * @param bool   $strict Si es true y falta una variable fuera de bloques, devuelve null.
	 */
	public static function render( $tpl, $v, $strict = false ) {
		$tpl = self::expand( $tpl, $v );
		$tpl = preg_replace_callback(
			'/\[\[(.*?)\]\]/su',
			function ( $m ) use ( $v ) {
				if ( preg_match_all( '/\{(\w+)\}/', $m[1], $mm ) ) {
					foreach ( $mm[1] as $k ) {
						if ( ! isset( $v[ $k ] ) || '' === $v[ $k ] ) {
							return '';
						}
					}
				}
				return $m[1];
			},
			$tpl
		);
		if ( $strict && preg_match_all( '/\{(\w+)\}/', $tpl, $mm ) ) {
			foreach ( $mm[1] as $k ) {
				if ( ! isset( $v[ $k ] ) || '' === $v[ $k ] ) {
					return null;
				}
			}
		}
		$tpl = preg_replace_callback(
			'/\{(\w+)\}/',
			function ( $m ) use ( $v ) {
				return isset( $v[ $m[1] ] ) ? $v[ $m[1] ] : '';
			},
			$tpl
		);
		return self::tidy( $tpl );
	}

	private static function tidy( $s ) {
		$s = preg_replace( '/[ \t]{2,}/', ' ', $s );
		$s = preg_replace( '/\bde el\b/u', 'del', $s );
		$s = preg_replace( '/\ba el\b/u', 'al', $s );
		$s = preg_replace( '/\s+([,.;:])/', '$1', $s );
		$s = preg_replace( '/([.,;:])\1+/', '$1', $s );
		$s = preg_replace( '/\.\s*\./', '.', $s );
		$s = preg_replace( '/,\s*\./', '.', $s );
		$s = preg_replace( '/\.\s+([a-záéíóúñ])/u', '. $1', $s );
		$s = preg_replace_callback(
			'/(^|[.!?¿¡]\s+)([a-záéíóúñ])/u',
			function ( $m ) {
				return $m[1] . mb_strtoupper( $m[2] );
			},
			$s
		);
		return trim( $s );
	}

	private static function lines( $t, $name, $v, $strip_dash = true ) {
		$out = array();
		if ( empty( $t[ $name ] ) ) {
			return $out;
		}
		foreach ( $t[ $name ] as $line ) {
			if ( $strip_dash ) {
				$line = preg_replace( '/^-\s*/', '', $line );
			}
			$r = self::render( $line, $v, true );
			if ( null !== $r && '' !== $r ) {
				$out[] = $r;
			}
		}
		return $out;
	}

	private static function one( $t, $name, $v ) {
		if ( empty( $t[ $name ] ) ) {
			return '';
		}
		return self::render( implode( ' ', $t[ $name ] ), $v );
	}

	/** Elige el mejor candidato que entre en el largo máximo. */
	private static function pick( $cands, $max ) {
		$best = '';
		foreach ( $cands as $c ) {
			$len = mb_strlen( $c );
			if ( $len <= $max && $len > mb_strlen( $best ) ) {
				$best = $c;
			}
		}
		if ( '' === $best && $cands ) {
			$last = end( $cands );
			$best = Specsmith_Parser::short( $last, $max ); // Sin «…»: en un título SEO se ve como texto cortado.
		}
		return $best;
	}

	/* ---------- construcción ---------- */

	public static function vars_for( $product, $parsed ) {
		$o    = self::opt();
		$v    = $parsed['v'];
		$tipo = $parsed['tipo'];

		$g = $o['garantia_comp'];
		if ( 'pc' === $tipo ) {
			$g = $o['garantia_pc'];
		} elseif ( 'notebook' === $tipo ) {
			$g = $o['garantia_nb'];
		}

		$name = isset( Specsmith_Parser::TIPOS[ $tipo ] ) ? Specsmith_Parser::TIPOS[ $tipo ][0] : 'producto';
		$v['tienda']    = $o['tienda'];
		$v['garantia']  = $g;
		$v['factura']   = $o['factura'];
		$v['pagos']     = $o['pagos'];
		$v['retiro']    = $o['retiro'];
		$v['cta']       = $o['cta'];
		$v['tipo']      = $name;
		$v['tipo_cap']  = mb_strtoupper( mb_substr( $name, 0, 1 ) ) . mb_substr( $name, 1 );
		$v['un_tipo']   = Specsmith_Parser::articulo( $tipo );
		$v['sku']       = $product ? $product->get_sku() : '';
		// Semilla de las variaciones: estable por producto (SKU, o el ID, o el título si es una prueba).
		$v['_seed']     = $product ? ( '' !== (string) $product->get_sku() ? (string) $product->get_sku() : (string) $product->get_id() ) : (string) $v['titulo'];
		// Placa de video sin la marca del chip, para títulos cortos: "RTX 5060 Ti", "RX 9060 XT".
		$v['gpu_corta']  = ( isset( $v['gpu'] ) && '' !== $v['gpu'] && false === strpos( $v['gpu'], 'integrada' ) ) ? trim( preg_replace( '/^(NVIDIA\s+)?(GeForce\s+)?(AMD\s+)?(Radeon\s+)?(Intel\s+)?/i', '', $v['gpu'] ) ) : '';
		$v['conexion_p'] = preg_replace( '/o$/u', 'os', (string) $v['conexion'] );
		$gen             = isset( Specsmith_Parser::TIPOS[ $tipo ] ) ? Specsmith_Parser::TIPOS[ $tipo ][1] : 'm';
		$art             = 'f' === $gen ? 'la' : ( 'p' === $gen ? 'los' : 'el' );
		$v['el_tipo']    = $art . ' ' . $name;
		$v['es']         = 'p' === $gen ? 'son' : 'es';
		$v['tiene']      = 'p' === $gen ? 'tienen' : 'tiene';
		// Nombre corto para encabezados y preguntas: "el disco SSD ADATA Legend 900 4x4".
		if ( in_array( $tipo, array( 'generico', 'pc' ), true ) || ( '' === $v['marca'] && '' === $v['modelo'] ) ) {
			$v['el_nombre'] = $v['titulo_h'];
		} else {
			$v['el_nombre'] = trim( $v['el_tipo'] . ' ' . $v['marca'] . ' ' . $v['modelo'] );
		}
		return $v;
	}

	/**
	 * Construye la ficha de un producto.
	 *
	 * @param WC_Product|null $product Producto (o null con $title para probar).
	 * @param string          $title   Título alternativo.
	 */
	public static function build( $product, $title = '' ) {
		$cats = array();
		if ( $product ) {
			$title = $product->get_name();
			$cats  = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
			if ( is_wp_error( $cats ) ) {
				$cats = array();
			}
		}
		$parsed = Specsmith_Parser::parse( $title, $cats );
		$v      = self::vars_for( $product, $parsed );
		if ( 'excluir' === $parsed['tipo'] ) {
			// Accesorios, repuestos y servicios: no reciben ficha.
			return array(
				'tipo'       => 'excluir',
				'v'          => $v,
				'definicion' => '',
				'excerpt'    => '',
				'html'       => '',
				'specs'      => array(),
				'faq'        => array(),
				'meta_title' => '',
				'meta_desc'  => '',
				'alt'        => '',
			);
		}
		$t      = self::template( $parsed['tipo'] );

		$definicion = self::one( $t, 'definicion', $v );
		$corta      = self::one( $t, 'corta', $v );
		$para       = self::lines( $t, 'para_quien', $v );
		$benef      = self::lines( $t, 'beneficios', $v );
		$cierre     = self::one( $t, 'cierre', $v );

		// Ficha técnica: "Etiqueta = {valor}".
		$specs = array();
		foreach ( isset( $t['specs'] ) ? $t['specs'] : array() as $line ) {
			$parts = explode( '=', $line, 2 );
			if ( 2 !== count( $parts ) ) {
				continue;
			}
			$val = self::render( trim( $parts[1] ), $v, true );
			if ( null !== $val && '' !== $val ) {
				$specs[ trim( $parts[0] ) ] = $val;
			}
		}

		// Preguntas frecuentes.
		$faq = array();
		$q   = null;
		foreach ( isset( $t['faq'] ) ? $t['faq'] : array() as $line ) {
			if ( 0 === strpos( $line, 'P:' ) ) {
				$q = self::render( trim( substr( $line, 2 ) ), $v, true );
			} elseif ( 0 === strpos( $line, 'R:' ) && null !== $q ) {
				$a = self::render( trim( substr( $line, 2 ) ), $v, true );
				if ( '' !== $q && null !== $a && '' !== $a ) {
					$faq[] = array( $q, $a );
				}
				$q = null;
			}
		}

		$titles = array();
		foreach ( isset( $t['meta_title'] ) ? $t['meta_title'] : array() as $c ) {
			$titles[] = self::render( $c, $v );
		}
		$descs = array();
		foreach ( isset( $t['meta_desc'] ) ? $t['meta_desc'] : array() as $c ) {
			$descs[] = self::render( $c, $v );
		}

		$h = array(
			'para' => self::one( $t, 'h_para', $v ),
			'ben'  => self::one( $t, 'h_beneficios', $v ),
			'spec' => self::one( $t, 'h_specs', $v ),
			'cier' => self::one( $t, 'h_cierre', $v ),
			'faq'  => self::one( $t, 'h_faq', $v ),
		);

		// HTML de la descripción larga: respuesta primero, después el detalle.
		$html = '<p>' . esc_html( $definicion ) . '</p>';
		if ( $para ) {
			$html .= '<h2>' . esc_html( $h['para'] ) . '</h2><ul>' . self::li( $para ) . '</ul>';
		}
		if ( $benef ) {
			$html .= '<h2>' . esc_html( $h['ben'] ) . '</h2><ul>' . self::li( $benef ) . '</ul>';
		}
		if ( $specs ) {
			$html .= '<h2>' . esc_html( $h['spec'] ) . '</h2><table class="specsmith-tabla"><tbody>';
			foreach ( $specs as $k => $val ) {
				$html .= '<tr><th scope="row">' . esc_html( $k ) . '</th><td>' . esc_html( $val ) . '</td></tr>';
			}
			$html .= '</tbody></table>';
		}
		if ( $cierre ) {
			$html .= '<h2>' . esc_html( $h['cier'] ) . '</h2><p>' . esc_html( $cierre ) . '</p>';
		}
		if ( $faq ) {
			$html .= '<h2>' . esc_html( $h['faq'] ) . '</h2>';
			foreach ( $faq as $qa ) {
				$html .= '<h3>' . esc_html( $qa[0] ) . '</h3><p>' . esc_html( $qa[1] ) . '</p>';
			}
		}
		if ( $product ) {
			$html .= self::category_link( $product );
		}

		return array(
			'tipo'       => $parsed['tipo'],
			'v'          => $v,
			'definicion' => $definicion,
			'excerpt'    => '<p>' . esc_html( $corta ) . '</p>',
			'html'       => $html,
			'specs'      => $specs,
			'faq'        => $faq,
			'meta_title' => self::pick( $titles, 60 ),
			'meta_desc'  => self::pick( $descs, 160 ),
			'alt'        => self::one( $t, 'alt', $v ),
		);
	}

	private static function li( $items ) {
		$o = '';
		foreach ( $items as $i ) {
			$o .= '<li>' . esc_html( $i ) . '</li>';
		}
		return $o;
	}

	private static function category_link( $product ) {
		$terms = wp_get_post_terms( $product->get_id(), 'product_cat' );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return '';
		}
		$best = null;
		foreach ( $terms as $t ) {
			if ( ! $best || $t->count < $best->count ) {
				$best = $t; // La categoría más específica (menos productos).
			}
		}
		$url = get_term_link( $best );
		if ( is_wp_error( $url ) ) {
			return '';
		}
		return '<p>Mirá más productos de <a href="' . esc_url( $url ) . '">' . esc_html( mb_strtolower( $best->name ) ) . '</a> en ' . esc_html( self::opt( 'tienda' ) ) . '.</p>';
	}
}
