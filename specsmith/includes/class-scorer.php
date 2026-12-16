<?php
/**
 * Medidor de SEO, GEO y AEO por producto (0 a 10 cada uno).
 * Aplica a una ficha de producto las señales clásicas de una auditoría SEO, GEO y AEO.
 * Todo se calcula con reglas sobre el contenido guardado, sin servicios externos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Scorer {

	private static function words( $html ) {
		$t = trim( wp_strip_all_tags( $html ) );
		return '' === $t ? 0 : count( preg_split( '/\s+/u', $t ) );
	}

	/** Lee el título y la descripción SEO del plugin de SEO que use el sitio. */
	public static function seo_keys() {
		$sel = Specsmith_Engine::opt( 'seo_plugin' );
		if ( 'auto' === $sel ) {
			$sel   = 'none';
			$active = (array) get_option( 'active_plugins', array() );
			foreach ( $active as $p ) {
				if ( false !== stripos( $p, 'siteseo' ) ) {
					$sel = 'siteseo';
					break;
				}
				if ( false !== stripos( $p, 'seopress' ) ) {
					$sel = 'seopress';
					break;
				}
				if ( false !== stripos( $p, 'wordpress-seo' ) ) {
					$sel = 'yoast';
					break;
				}
				if ( false !== stripos( $p, 'seo-by-rank-math' ) ) {
					$sel = 'rankmath';
					break;
				}
			}
		}
		$map = array(
			'siteseo'  => array( '_siteseo_titles_title', '_siteseo_titles_desc' ),
			'seopress' => array( '_seopress_titles_title', '_seopress_titles_desc' ),
			'yoast'    => array( '_yoast_wpseo_title', '_yoast_wpseo_metadesc' ),
			'rankmath' => array( 'rank_math_title', 'rank_math_description' ),
		);
		return isset( $map[ $sel ] ) ? $map[ $sel ] : array( '_specsmith_meta_title', '_specsmith_meta_desc' );
	}

	public static function score( $product ) {
		$id      = $product->get_id();
		$post    = get_post( $id );
		$content = $post ? $post->post_content : '';
		$keys    = self::seo_keys();
		$mt      = (string) get_post_meta( $id, $keys[0], true );
		$md      = (string) get_post_meta( $id, $keys[1], true );
		$thumb   = $product->get_image_id();
		$alt     = $thumb ? (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) : '';
		$attrs   = count( $product->get_attributes() );
		$faq     = get_post_meta( $id, '_specsmith_faq', true );
		$faq_n   = is_array( $faq ) ? count( $faq ) : 0;
		$text    = wp_strip_all_tags( $content );
		$words   = self::words( $content );

		// Primer párrafo: la respuesta directa.
		$first = '';
		if ( preg_match( '/<p>(.*?)<\/p>/su', $content, $m ) ) {
			$first = $m[1];
		}
		$fw = self::words( $first );

		preg_match_all( '/<h2[^>]*>/i', $content, $h2 );
		preg_match_all( '/<h[23][^>]*>\s*¿/iu', $content, $qh );
		$has_list  = (bool) preg_match( '/<ul[^>]*>.*?<li/is', $content );
		$has_table = (bool) preg_match( '/<table/i', $content );
		preg_match_all( '/<tr/i', $content, $rows );
		$has_link  = (bool) preg_match( '/<a\s[^>]*href=/i', $content );
		$nums      = preg_match_all( '/\d+/', $text );
		$mlen      = mb_strlen( $mt );
		$dlen      = mb_strlen( $md );
		$trust     = (bool) preg_match( '/garant/iu', $text );
		$service   = (bool) preg_match( '/servicio t[eé]cnico|factura/iu', $text );
		$brand_ok  = false;
		foreach ( $product->get_attributes() as $a ) {
			if ( false !== stripos( wc_attribute_label( $a->get_name() ), 'marca' ) ) {
				$brand_ok = true;
			}
		}
		$title = $product->get_name();

		$c = array();
		$add = function ( $dim, $label, $ok, $pts, $tip ) use ( &$c ) {
			$c[] = array( 'dim' => $dim, 'label' => $label, 'ok' => (bool) $ok, 'pts' => $pts, 'tip' => $tip );
		};

		// SEO.
		$add( 'seo', 'Título SEO cargado', $mlen > 0, 1, 'Cargá un título SEO (se genera con la ficha).' );
		$add( 'seo', 'Título SEO de 40 a 60 caracteres', $mlen >= 40 && $mlen <= 60, 1, 'Que entre completo en Google: entre 40 y 60 caracteres.' );
		$add( 'seo', 'Descripción SEO cargada', $dlen > 0, 1, 'Cargá una descripción SEO.' );
		$add( 'seo', 'Descripción SEO de 120 a 160 caracteres', $dlen >= 120 && $dlen <= 160, 1, 'Entre 120 y 160 caracteres, con una invitación a actuar.' );
		$add( 'seo', 'Descripción con al menos 150 palabras', $words >= 150, 1, 'Una descripción más completa le da a Google más para entender el producto.' );
		$add( 'seo', 'Descripción con al menos 300 palabras', $words >= 300, 1, 'Sumá detalle útil: ventajas, ficha técnica y preguntas.' );
		$add( 'seo', 'Al menos 2 subtítulos (H2)', count( $h2[0] ) >= 2, 1, 'Ordená el texto con subtítulos.' );
		$add( 'seo', 'Imagen destacada con texto alternativo', '' !== trim( $alt ), 1, 'Cargá el texto alternativo de la imagen destacada.' );
		$add( 'seo', 'Enlace interno a la categoría', $has_link, 1, 'Enlazá a la categoría del producto.' );
		$add( 'seo', 'Título del producto descriptivo (25 caracteres o más)', mb_strlen( $title ) >= 25, 1, 'Un título más descriptivo ayuda a que lo encuentren.' );

		// GEO: lo que necesitan los buscadores con IA para citar la página.
		$add( 'geo', 'Respuesta directa al inicio (25 a 70 palabras)', $fw >= 25 && $fw <= 70, 2, 'El primer párrafo tiene que decir qué es el producto y para qué sirve.' );
		$add( 'geo', 'Datos concretos (8 o más cifras)', $nums >= 8, 2, 'Sumá capacidades, medidas y plazos que se puedan citar.' );
		$add( 'geo', 'Ficha técnica con 4 filas o más', $has_table && count( $rows[0] ) >= 4, 2, 'Una tabla con datos técnicos que se puedan citar.' );
		$add( 'geo', 'Marca declarada como atributo', $brand_ok, 1, 'Cargá la marca como atributo de WooCommerce.' );
		$add( 'geo', 'Garantía mencionada', $trust, 1, 'Mencioná la garantía: es una señal de confianza.' );
		$add( 'geo', 'Servicio técnico o factura mencionados', $service, 1, 'Mostrá quién respalda la compra.' );
		$add( 'geo', '4 atributos o más cargados', $attrs >= 4, 1, 'Sumá atributos de WooCommerce.' );

		// AEO: lo que necesitan los fragmentos destacados y la búsqueda por voz.
		$add( 'aeo', 'Al menos 3 preguntas frecuentes', $faq_n >= 3, 3, 'Sumá preguntas y respuestas reales.' );
		$add( 'aeo', 'Datos estructurados de preguntas activados', $faq_n >= 1 && (int) Specsmith_Engine::opt( 'faq_schema' ) === 1, 2, 'Activá el marcado de preguntas en Ajustes y generá la ficha.' );
		$add( 'aeo', 'Subtítulos en forma de pregunta (2 o más)', count( $qh[0] ) >= 2, 2, 'Usá subtítulos como "¿Qué garantía tiene?".' );
		$add( 'aeo', 'Respuesta corta al inicio (30 a 65 palabras)', $fw >= 30 && $fw <= 65, 1, 'Una respuesta de 40 a 60 palabras puede salir como fragmento destacado.' );
		$add( 'aeo', 'Lista de ventajas', $has_list, 1, 'Las listas se muestran como fragmentos.' );
		$add( 'aeo', 'Tabla de datos', $has_table, 1, 'Las tablas también se muestran como fragmentos.' );

		$tot = array( 'seo' => 0, 'geo' => 0, 'aeo' => 0 );
		$got = array( 'seo' => 0, 'geo' => 0, 'aeo' => 0 );
		foreach ( $c as $x ) {
			$tot[ $x['dim'] ] += $x['pts'];
			if ( $x['ok'] ) {
				$got[ $x['dim'] ] += $x['pts'];
			}
		}
		$out = array( 'checks' => $c );
		foreach ( $tot as $k => $t ) {
			$out[ $k ] = $t ? (int) round( 10 * $got[ $k ] / $t ) : 0;
		}
		$out['total'] = (int) round( ( $out['seo'] + $out['geo'] + $out['aeo'] ) / 3 );
		return $out;
	}

	public static function band( $n ) {
		if ( $n >= 8 ) {
			return 'ok';
		}
		return $n >= 5 ? 'mid' : 'low';
	}
}
