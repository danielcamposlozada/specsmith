<?php
/**
 * Parte pública: datos estructurados de preguntas (FAQPage) y estilo mínimo de la ficha técnica.
 * Las preguntas del marcado son las mismas que se ven en la página.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Output {

	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'head' ), 30 );
		// Si el sitio no tiene plugin de SEO, el título y la descripción generados se publican desde acá.
		$keys = Specsmith_Scorer::seo_keys();
		if ( '_specsmith_meta_title' === $keys[0] ) {
			add_filter( 'pre_get_document_title', array( __CLASS__, 'own_title' ), 20 );
			add_action( 'wp_head', array( __CLASS__, 'own_desc' ), 1 );
		}
	}

	public static function own_title( $title ) {
		if ( is_singular( 'product' ) ) {
			$t = get_post_meta( get_queried_object_id(), '_specsmith_meta_title', true );
			if ( $t ) {
				return $t;
			}
		}
		return $title;
	}

	public static function own_desc() {
		if ( is_singular( 'product' ) ) {
			$d = get_post_meta( get_queried_object_id(), '_specsmith_meta_desc', true );
			if ( $d ) {
				echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
			}
		}
	}

	public static function head() {
		if ( ! is_singular( 'product' ) ) {
			return;
		}
		$id   = get_queried_object_id();
		$post = get_post( $id );
		if ( $post && false !== strpos( $post->post_content, 'specsmith-tabla' ) ) {
			echo '<style id="specsmith-css">.specsmith-tabla{width:100%;border-collapse:collapse;margin:0 0 1.2em}.specsmith-tabla th,.specsmith-tabla td{padding:.55em .8em;border-bottom:1px solid rgba(0,0,0,.1);text-align:left;vertical-align:top}.specsmith-tabla th{width:38%;font-weight:600}</style>' . "\n";
		}
		if ( ! (int) Specsmith_Engine::opt( 'faq_schema' ) ) {
			return;
		}
		$faq = get_post_meta( $id, '_specsmith_faq', true );
		if ( ! is_array( $faq ) || ! $faq ) {
			return;
		}
		$main = array();
		foreach ( $faq as $qa ) {
			if ( empty( $qa[0] ) || empty( $qa[1] ) ) {
				continue;
			}
			$main[] = array(
				'@type'          => 'Question',
				'name'           => $qa[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $qa[1],
				),
			);
		}
		if ( ! $main ) {
			return;
		}
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $main,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n";
	}
}
