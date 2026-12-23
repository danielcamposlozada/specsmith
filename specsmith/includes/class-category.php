<?php
/**
 * SEO de categorías de producto: título y descripción SEO (y palabra clave en Rank Math).
 * Solo completa lo vacío, guarda una copia y se puede deshacer. No toca la descripción de la categoría.
 * Sin precios ni stock: los textos no envejecen con la inflación.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Category {

	const BACKUP = '_specsmith_backup';

	/**
	 * Claves de metadatos del término según el plugin de SEO. Yoast guarda los términos en una opción aparte: no se soporta.
	 *
	 * @return array|null
	 */
	public static function keys() {
		$k = Specsmith_Scorer::seo_keys();
		if ( '_yoast_wpseo_title' === $k[0] ) {
			return null;
		}
		return $k;
	}

	/** Nombre presentable: sin emojis, sin lo que sigue a «|» y sin mayúsculas sostenidas. */
	public static function nice_name( $name ) {
		$name = wp_specialchars_decode( (string) $name, ENT_QUOTES );
		$name = preg_replace( '/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', '', $name );
		$name = trim( preg_replace( '/\s*\|.*$/u', '', $name ) );
		if ( '' !== $name && mb_strtoupper( $name ) === $name && preg_match( '/\p{L}{4,}/u', $name ) ) {
			$name = Specsmith_Parser::nice_title( $name );
		}
		// Tildes que suelen faltar en nombres cargados en mayúsculas.
		$tildes = array( 'perifericos' => 'periféricos', 'diseno' => 'diseño', 'electronica' => 'electrónica', 'camaras' => 'cámaras', 'graficas' => 'gráficas', 'energia' => 'energía', 'computacion' => 'computación', 'impresion' => 'impresión', 'refrigeracion' => 'refrigeración', 'tecnologia' => 'tecnología', 'telefonia' => 'telefonía', 'iluminacion' => 'iluminación', 'fotografia' => 'fotografía', 'informatica' => 'informática', 'gestion' => 'gestión', 'programacion' => 'programación' );
		$name   = preg_replace_callback(
			'/\p{L}+/u',
			function ( $m ) use ( $tildes ) {
				$k = mb_strtolower( $m[0] );
				if ( ! isset( $tildes[ $k ] ) ) {
					return $m[0];
				}
				$r = $tildes[ $k ];
				return mb_strtoupper( mb_substr( $m[0], 0, 1 ) ) === mb_substr( $m[0], 0, 1 ) ? mb_strtoupper( mb_substr( $r, 0, 1 ) ) . mb_substr( $r, 1 ) : $r;
			},
			$name
		);
		return trim( preg_replace( '/\s+/u', ' ', $name ) );
	}

	private static function pick( $cands, $max ) {
		$best = '';
		foreach ( $cands as $c ) {
			$c   = trim( preg_replace( '/\s+/u', ' ', $c ) );
			$len = mb_strlen( $c );
			if ( $len <= $max && $len > mb_strlen( $best ) ) {
				$best = $c;
			}
		}
		return $best;
	}

	private static function lista( $items ) {
		$items = array_values( array_filter( $items ) );
		if ( count( $items ) < 2 ) {
			return implode( '', $items );
		}
		$last = array_pop( $items );
		return implode( ', ', $items ) . ' y ' . $last;
	}

	/** Lo más repetido de una lista de valores, en orden. */
	private static function top( $values, $n ) {
		$c = array_count_values( array_filter( $values ) );
		arsort( $c );
		return array_slice( array_keys( $c ), 0, $n );
	}

	/**
	 * Arma título y descripción SEO a partir del nombre de la categoría y de lo que tiene adentro.
	 *
	 * @param WP_Term $term Categoría.
	 * @return array meta_title, meta_desc, tipo, destacados.
	 */
	public static function build( $term ) {
		$tienda = Specsmith_Engine::opt( 'tienda' );
		$name   = self::nice_name( $term->name );
		$ids    = get_posts(
			array(
				'post_type'   => 'product',
				'post_status' => 'publish',
				'numberposts' => 80,
				'fields'      => 'ids',
				'orderby'     => 'date',
				'order'       => 'DESC',
				'tax_query'   => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $term->term_id, 'include_children' => true ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			)
		);
		$tipos  = array();
		$marcas = array();
		$cpus   = array();
		$gpus   = array();
		foreach ( $ids as $id ) {
			$p = Specsmith_Parser::parse( get_the_title( $id ), array() );
			if ( 'excluir' === $p['tipo'] ) {
				continue;
			}
			$tipos[]  = $p['tipo'];
			$marcas[] = $p['v']['marca'];
			if ( ! empty( $p['v']['cpu'] ) ) {
				$cpus[] = $p['v']['cpu'];
			}
			if ( ! empty( $p['v']['gpu'] ) && false === strpos( $p['v']['gpu'], 'integrada' ) ) {
				$gpus[] = $p['v']['gpu'];
			}
		}
		$tipo = self::top( $tipos, 1 );
		$tipo = $tipo ? $tipo[0] : 'generico';

		if ( 'pc' === $tipo ) {
			$dest = array_merge( self::top( $cpus, 2 ), self::top( $gpus, 1 ) );
			$fem  = 'la tuya';
			$que  = 'configuraciones con';
		} else {
			$dest = self::top( $marcas, 3 );
			$fem  = 'el tuyo';
			$que  = 'modelos de';
		}
		$titles = array( $name, $name . ' | ' . $tienda );
		$descs  = array(
			$name . ' en ' . $tienda . '. Compará especificaciones y elegí ' . $fem . '.',
		);
		for ( $n = count( $dest ); $n >= 1; $n-- ) {
			$l        = self::lista( array_slice( $dest, 0, $n ) );
			$titles[] = $name . ': ' . $l . ' | ' . $tienda;
			$descs[]  = $name . ' en ' . $tienda . ': ' . $que . ' ' . $l . '. Compará especificaciones y elegí ' . $fem . '.';
		}
		return array(
			'nombre'     => $name,
			'tipo'       => $tipo,
			'destacados' => $dest,
			'meta_title' => self::pick( $titles, 60 ),
			'meta_desc'  => self::pick( $descs, 160 ),
		);
	}

	/**
	 * Completa lo vacío de una categoría.
	 *
	 * @param int   $term_id Categoría.
	 * @param array $opts    kw: palabra clave (solo Rank Math).
	 * @return array|false Lo que se completó.
	 */
	public static function apply( $term_id, $opts = array() ) {
		$term = get_term( $term_id, 'product_cat' );
		$keys = self::keys();
		if ( ! $term || is_wp_error( $term ) || ! $keys || ! current_user_can( 'manage_product_terms' ) ) {
			return false;
		}
		$f      = self::build( $term );
		$done   = array();
		$backup = array(
			'time' => time(),
			'mt'   => get_term_meta( $term_id, $keys[0], true ),
			'md'   => get_term_meta( $term_id, $keys[1], true ),
			'kw'   => get_term_meta( $term_id, 'rank_math_focus_keyword', true ),
			'set'  => array(),
		);
		if ( $f['meta_title'] && '' === trim( (string) $backup['mt'] ) ) {
			update_term_meta( $term_id, $keys[0], $f['meta_title'] );
			$backup['set'][] = $keys[0];
			$done[]          = 'título SEO';
		}
		if ( $f['meta_desc'] && '' === trim( (string) $backup['md'] ) ) {
			update_term_meta( $term_id, $keys[1], $f['meta_desc'] );
			$backup['set'][] = $keys[1];
			$done[]          = 'descripción SEO';
		}
		if ( 'rank_math_title' === $keys[0] && ! empty( $opts['kw'] ) && '' === trim( (string) $backup['kw'] ) ) {
			update_term_meta( $term_id, 'rank_math_focus_keyword', sanitize_text_field( $opts['kw'] ) );
			$backup['set'][] = 'rank_math_focus_keyword';
			$done[]          = 'palabra clave';
		}
		if ( $done ) {
			$prev = get_term_meta( $term_id, self::BACKUP, true );
			if ( is_array( $prev ) ) {
				$prev['set'] = array_values( array_unique( array_merge( (array) $prev['set'], $backup['set'] ) ) );
				$backup      = $prev;
			}
			update_term_meta( $term_id, self::BACKUP, $backup );
		}
		return $done;
	}

	/** Borra solo lo que Specsmith completó. */
	public static function undo( $term_id ) {
		$b = get_term_meta( $term_id, self::BACKUP, true );
		if ( ! is_array( $b ) || ! current_user_can( 'manage_product_terms' ) ) {
			return false;
		}
		foreach ( (array) $b['set'] as $k ) {
			delete_term_meta( $term_id, $k );
		}
		delete_term_meta( $term_id, self::BACKUP );
		return true;
	}
}
