<?php
/**
 * Aplica la ficha a un producto y permite deshacerlo.
 * Por defecto solo completa lo que está vacío. Con "pisar" reemplaza descripción, resumen y SEO.
 * En modo "solo SEO" (ajuste o $opts['solo_seo']) no toca la descripción ni el resumen.
 * Nunca toca atributos que ya existen. Guarda una copia para deshacer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Apply {

	const BACKUP = '_specsmith_backup';

	public static function find_taxonomy( $label ) {
		if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return '';
		}
		foreach ( wc_get_attribute_taxonomies() as $t ) {
			if ( 0 === strcasecmp( $t->attribute_label, $label ) ) {
				return wc_attribute_taxonomy_name( $t->attribute_name );
			}
		}
		return '';
	}

	/**
	 * @param int   $product_id Producto.
	 * @param bool  $overwrite  Reemplazar lo que ya hay.
	 * @param array $opts       solo_seo: no tocar descripción ni resumen. kw: palabra clave (solo Rank Math, si está vacía).
	 * @return array|false Resumen de lo que cambió.
	 */
	public static function apply( $product_id, $overwrite = false, $opts = array() ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! current_user_can( 'edit_post', $product_id ) ) {
			return false;
		}
		$post = get_post( $product_id );
		$f    = Specsmith_Engine::build( $product );
		if ( 'excluir' === $f['tipo'] ) {
			return false; // Accesorio o servicio: sin ficha.
		}
		$keys = Specsmith_Scorer::seo_keys();
		$done = array();
		$solo = ! empty( $opts['solo_seo'] ) || (int) Specsmith_Engine::opt( 'solo_seo' );

		$backup = array(
			'time'     => time(),
			'content'  => $post->post_content,
			'excerpt'  => $post->post_excerpt,
			'mt'       => get_post_meta( $product_id, $keys[0], true ),
			'md'       => get_post_meta( $product_id, $keys[1], true ),
			'had_mt'   => metadata_exists( 'post', $product_id, $keys[0] ),
			'had_md'   => metadata_exists( 'post', $product_id, $keys[1] ),
			'faq'      => get_post_meta( $product_id, '_specsmith_faq', true ),
			'had_faq'  => metadata_exists( 'post', $product_id, '_specsmith_faq' ),
			'alt'      => null,
			'attrs'    => array(),
			'kw'       => get_post_meta( $product_id, 'rank_math_focus_keyword', true ),
			'had_kw'   => metadata_exists( 'post', $product_id, 'rank_math_focus_keyword' ),
		);

		// Descripción y resumen.
		$upd = array( 'ID' => $product_id );
		$wrote_content = false;
		if ( ! $solo && ( $overwrite || '' === trim( wp_strip_all_tags( $post->post_content ) ) ) ) {
			$upd['post_content'] = wp_kses_post( $f['html'] );
			$wrote_content       = true;
			$done[]              = 'descripción';
		}
		if ( ! $solo && ( $overwrite || '' === trim( $post->post_excerpt ) ) ) {
			$upd['post_excerpt'] = wp_kses_post( $f['excerpt'] );
			$done[]              = 'resumen';
		}
		if ( count( $upd ) > 1 ) {
			wp_update_post( wp_slash( $upd ) );
		}

		// Preguntas frecuentes (solo si la descripción nueva las trae a la vista).
		if ( $wrote_content ) {
			update_post_meta( $product_id, '_specsmith_faq', $f['faq'] );
		}

		// SEO.
		if ( $f['meta_title'] && ( $overwrite || '' === trim( (string) $backup['mt'] ) ) ) {
			update_post_meta( $product_id, $keys[0], $f['meta_title'] );
			$done[] = 'título SEO';
		}
		if ( $f['meta_desc'] && ( $overwrite || '' === trim( (string) $backup['md'] ) ) ) {
			update_post_meta( $product_id, $keys[1], $f['meta_desc'] );
			$done[] = 'descripción SEO';
		}

		// Palabra clave de Rank Math: solo si se indica y está vacía.
		if ( 'rank_math_title' === $keys[0] && ! empty( $opts['kw'] ) && '' === trim( (string) $backup['kw'] ) ) {
			update_post_meta( $product_id, 'rank_math_focus_keyword', sanitize_text_field( $opts['kw'] ) );
			$done[] = 'palabra clave';
		}

		// Texto alternativo de la imagen destacada.
		$thumb = $product->get_image_id();
		if ( $thumb && $f['alt'] ) {
			$cur = (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true );
			if ( $overwrite || '' === trim( $cur ) ) {
				$backup['alt'] = array( 'id' => $thumb, 'value' => $cur );
				update_post_meta( $thumb, '_wp_attachment_image_alt', sanitize_text_field( $f['alt'] ) );
				$done[] = 'texto alternativo';
			}
		}

		// Atributos: solo suma los que faltan.
		$attrs    = $product->get_attributes();
		$existing = array();
		foreach ( $attrs as $a ) {
			$existing[] = strtolower( wc_attribute_label( $a->get_name() ) );
		}
		$added = 0;
		$pos   = count( $attrs );
		foreach ( $f['specs'] as $label => $value ) {
			if ( in_array( strtolower( $label ), $existing, true ) ) {
				continue;
			}
			$attr = new WC_Product_Attribute();
			$tax  = self::find_taxonomy( $label );
			if ( $tax && taxonomy_exists( $tax ) ) {
				$term = get_term_by( 'name', $value, $tax );
				if ( ! $term ) {
					$ins  = wp_insert_term( $value, $tax );
					$term = is_wp_error( $ins ) ? null : get_term( $ins['term_id'], $tax );
				}
				if ( ! $term ) {
					continue;
				}
				$attr->set_id( wc_attribute_taxonomy_id_by_name( $tax ) );
				$attr->set_name( $tax );
				$attr->set_options( array( $term->term_id ) );
				$key = $tax;
			} else {
				$attr->set_id( 0 );
				$attr->set_name( $label );
				$attr->set_options( array( $value ) );
				$key = sanitize_title( $label );
			}
			$attr->set_position( $pos++ );
			$attr->set_visible( true );
			$attr->set_variation( false );
			$attrs[ $key ]       = $attr;
			$backup['attrs'][]   = $key;
			++$added;
		}
		if ( $added ) {
			$product->set_attributes( $attrs );
			$product->save();
			$done[] = $added . ' atributos';
		}

		// Se conserva siempre la copia del estado original: deshacer vuelve a como estaba antes de la primera ficha.
		$prev = get_post_meta( $product_id, self::BACKUP, true );
		if ( is_array( $prev ) ) {
			$prev['attrs'] = array_values( array_unique( array_merge( (array) $prev['attrs'], $backup['attrs'] ) ) );
			if ( empty( $prev['alt'] ) && ! empty( $backup['alt'] ) ) {
				$prev['alt'] = $backup['alt'];
			}
			$backup = $prev;
		}
		if ( $done ) {
			update_post_meta( $product_id, self::BACKUP, $backup );
			update_post_meta( $product_id, '_specsmith_fecha', time() );
		}
		return $done;
	}

	public static function undo( $product_id ) {
		$b = get_post_meta( $product_id, self::BACKUP, true );
		if ( ! is_array( $b ) || ! current_user_can( 'edit_post', $product_id ) ) {
			return false;
		}
		wp_update_post( wp_slash( array( 'ID' => $product_id, 'post_content' => $b['content'], 'post_excerpt' => $b['excerpt'] ) ) );
		$keys = Specsmith_Scorer::seo_keys();
		foreach ( array( array( 0, 'mt', 'had_mt' ), array( 1, 'md', 'had_md' ) ) as $x ) {
			if ( $b[ $x[2] ] ) {
				update_post_meta( $product_id, $keys[ $x[0] ], $b[ $x[1] ] );
			} else {
				delete_post_meta( $product_id, $keys[ $x[0] ] );
			}
		}
		if ( $b['had_faq'] ) {
			update_post_meta( $product_id, '_specsmith_faq', $b['faq'] );
		} else {
			delete_post_meta( $product_id, '_specsmith_faq' );
		}
		if ( array_key_exists( 'had_kw', $b ) ) {
			if ( $b['had_kw'] ) {
				update_post_meta( $product_id, 'rank_math_focus_keyword', $b['kw'] );
			} else {
				delete_post_meta( $product_id, 'rank_math_focus_keyword' );
			}
		}
		if ( is_array( $b['alt'] ) ) {
			update_post_meta( $b['alt']['id'], '_wp_attachment_image_alt', $b['alt']['value'] );
		}
		$product = wc_get_product( $product_id );
		if ( $product && ! empty( $b['attrs'] ) ) {
			$attrs = $product->get_attributes();
			foreach ( $b['attrs'] as $k ) {
				unset( $attrs[ $k ] );
			}
			$product->set_attributes( $attrs );
			$product->save();
		}
		delete_post_meta( $product_id, self::BACKUP );
		delete_post_meta( $product_id, '_specsmith_fecha' );
		return true;
	}
}
