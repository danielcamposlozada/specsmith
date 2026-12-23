<?php
/**
 * Pantallas del backoffice: panel, probador de títulos, plantillas y ajustes.
 * Vive dentro del menú WooCommerce.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Admin {

	const SLUG = 'specsmith';
	const MAX_LOTE = 150;

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 99 );
		add_action( 'admin_post_specsmith_one', array( __CLASS__, 'handle_one' ) );
		add_action( 'admin_post_specsmith_bulk', array( __CLASS__, 'handle_bulk' ) );
		add_action( 'admin_post_specsmith_save_opt', array( __CLASS__, 'save_opt' ) );
		add_action( 'admin_post_specsmith_save_tpl', array( __CLASS__, 'save_tpl' ) );
		add_action( 'admin_post_specsmith_cats', array( __CLASS__, 'handle_cats' ) );
		add_filter( 'bulk_actions-edit-product', array( __CLASS__, 'bulk_actions' ) );
		add_filter( 'handle_bulk_actions-edit-product', array( __CLASS__, 'handle_bulk_list' ), 10, 3 );
		add_filter( 'manage_edit-product_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_product_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_action( 'add_meta_boxes', array( __CLASS__, 'metabox' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notices' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/* ---------- menú ---------- */

	public static function menu() {
		add_submenu_page( 'woocommerce', 'Specsmith', 'Specsmith', 'manage_woocommerce', self::SLUG, array( __CLASS__, 'page' ) );
	}

	private static function url( $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => self::SLUG ), $args ), admin_url( 'admin.php' ) );
	}

	/* ---------- estilos y avisos ---------- */

	public static function assets() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && in_array( $screen->id, array( 'woocommerce_page_' . self::SLUG, 'edit-product', 'product' ), true ) ) {
			wp_enqueue_style( 'specsmith-admin', SPECSMITH_URL . 'assets/admin.css', array(), SPECSMITH_VERSION );
		}
	}

	/** Enlace a los sitios del autor con etiquetas UTM, para saber de dónde viene la visita. */
	public static function link( $url, $campaign ) {
		return add_query_arg(
			array(
				'utm_source'   => 'specsmith',
				'utm_medium'   => 'plugin',
				'utm_campaign' => $campaign,
			),
			$url
		);
	}

	/** SVG del plugin, en línea, para que tome el color del texto. */
	public static function svg( $file ) {
		$path = SPECSMITH_DIR . 'assets/img/' . $file;
		return is_readable( $path ) ? file_get_contents( $path ) : ''; // Archivo propio del plugin.
	}

	private static function foot() {
		echo '<div class="ssm-foot"><span>Specsmith v' . esc_html( SPECSMITH_VERSION ) . '</span><span>·</span><span>por <a href="' . esc_url( self::link( 'https://noamdan.com', 'pie' ) ) . '" target="_blank" rel="noopener">Noamdan</a></span><span>·</span><span>nació en <a href="' . esc_url( self::link( 'https://abrandados.com', 'pie' ) ) . '" target="_blank" rel="noopener">Abrandados</a></span><span>·</span><a href="' . esc_url( SPECSMITH_REPO ) . '" target="_blank" rel="noopener">GitHub</a><span>·</span><span>Licencia MIT</span></div>';
	}

	public static function notices() {
		$key = 'specsmith_msg_' . get_current_user_id();
		$msg = get_transient( $key );
		if ( $msg ) {
			delete_transient( $key );
			echo '<div class="notice notice-success is-dismissible"><p>' . wp_kses_post( $msg ) . '</p></div>';
		}
	}

	private static function flash( $msg ) {
		set_transient( 'specsmith_msg_' . get_current_user_id(), $msg, 120 );
	}

	private static function badge( $n ) {
		return '<span class="ssm-b ' . esc_attr( Specsmith_Scorer::band( $n ) ) . '">' . (int) $n . '</span>';
	}

	/** Medidor 0-10: número, barra y estado en texto (no depende solo del color). */
	private static function meter( $label, $n ) {
		$band = Specsmith_Scorer::band( $n );
		$txt  = array( 'ok' => 'bien', 'mid' => 'mejorable', 'low' => 'falta' );
		return '<span class="ssm-m ' . esc_attr( $band ) . '" title="' . esc_attr( $label . ' ' . (int) $n . '/10: ' . $txt[ $band ] ) . '"><span class="ssm-m-l">' . esc_html( $label ) . '</span><span class="ssm-m-n">' . (int) $n . '</span><span class="ssm-m-bar" aria-hidden="true"><i style="width:' . ( (int) $n * 10 ) . '%"></i></span></span>';
	}

	private static function badges( $s ) {
		return '<span class="ssm-ms">' . self::meter( 'SEO', $s['seo'] ) . self::meter( 'GEO', $s['geo'] ) . self::meter( 'AEO', $s['aeo'] ) . '</span>';
	}

	/* ---------- lista de productos ---------- */

	public static function columns( $cols ) {
		$cols['specsmith'] = 'SEO · GEO · AEO';
		return $cols;
	}

	public static function column( $col, $post_id ) {
		if ( 'specsmith' !== $col ) {
			return;
		}
		$p = wc_get_product( $post_id );
		if ( $p ) {
			echo wp_kses_post( self::badges( Specsmith_Scorer::score( $p ) ) );
		}
	}

	public static function bulk_actions( $a ) {
		$a['specsmith_fill'] = 'Generar ficha (solo lo vacío)';
		$a['specsmith_over'] = 'Regenerar ficha (reemplaza texto y SEO)';
		return $a;
	}

	public static function handle_bulk_list( $redirect, $action, $ids ) {
		if ( ! in_array( $action, array( 'specsmith_fill', 'specsmith_over' ), true ) ) {
			return $redirect;
		}
		$n = self::run_many( $ids, 'specsmith_over' === $action );
		self::flash( 'Ficha generada en <strong>' . (int) $n . '</strong> productos. Podés deshacerla producto por producto desde su pantalla de edición.' );
		return $redirect;
	}

	private static function run_many( $ids, $over ) {
		$n = 0;
		foreach ( (array) $ids as $id ) {
			if ( false !== Specsmith_Apply::apply( (int) $id, $over ) ) {
				++$n;
			}
		}
		return $n;
	}

	/* ---------- acciones ---------- */

	public static function handle_one() {
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'specsmith_one_' . $id );
		if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( 'No tenés permiso para editar este producto.' );
		}
		$mode = isset( $_GET['mode'] ) ? sanitize_key( $_GET['mode'] ) : 'fill';
		if ( 'undo' === $mode ) {
			self::flash( Specsmith_Apply::undo( $id ) ? 'Ficha deshecha: el producto volvió a como estaba.' : 'No hay una ficha para deshacer en este producto.' );
		} else {
			$r = Specsmith_Apply::apply( $id, 'over' === $mode );
			if ( false === $r ) {
				$pr = wc_get_product( $id );
				self::flash( $pr && 'excluir' === Specsmith_Parser::parse( $pr->get_name() )['tipo'] ? 'Este producto parece un accesorio, un repuesto o un servicio: Specsmith no le genera ficha.' : 'No se pudo generar la ficha.' );
			} else {
				self::flash( $r ? 'Ficha generada: ' . esc_html( implode( ', ', $r ) ) . '.' : 'No había nada para completar: todo ya estaba cargado.' );
			}
		}
		wp_safe_redirect( get_edit_post_link( $id, 'raw' ) );
		exit;
	}

	public static function handle_bulk() {
		check_admin_referer( 'specsmith_bulk' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Sin permiso.' );
		}
		$over = isset( $_POST['mode'] ) && 'over' === $_POST['mode'];
		$flt  = array();
		if ( isset( $_POST['flt'] ) && is_array( $_POST['flt'] ) ) {
			foreach ( wp_unslash( $_POST['flt'] ) as $k => $v ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$flt[ sanitize_key( $k ) ] = sanitize_text_field( $v );
			}
		}
		if ( ! empty( $_POST['all'] ) ) {
			// Todos los resultados del filtro (no solo la página), con tope por vez.
			$_GET = array_merge( $_GET, $flt ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$f    = self::filtros();
			$r    = self::buscar( $f, 0, self::MAX_LOTE );
			$ids  = $r['ids'];
			$n    = self::run_many( $ids, $over );
			$msg  = 'Ficha generada en <strong>' . (int) $n . '</strong> productos del filtro.';
			if ( $r['total'] > self::MAX_LOTE ) {
				$msg .= ' Quedan más productos en el filtro: volvé a pulsar para seguir.';
			}
			self::flash( $msg );
		} else {
			$ids = isset( $_POST['ids'] ) ? array_map( 'absint', (array) $_POST['ids'] ) : array();
			$n   = self::run_many( $ids, $over );
			self::flash( 'Ficha generada en <strong>' . (int) $n . '</strong> productos.' );
		}
		wp_safe_redirect( self::url( $flt ) );
		exit;
	}

	public static function save_opt() {
		check_admin_referer( 'specsmith_opt' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Sin permiso.' );
		}
		$in  = isset( $_POST['o'] ) ? (array) wp_unslash( $_POST['o'] ) : array();
		$old = Specsmith_Engine::defaults();
		$new = array();
		foreach ( $old as $k => $def ) {
			if ( 'faq_schema' === $k || 'check_updates' === $k || 'solo_seo' === $k ) {
				$new[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
			} elseif ( 'marcas_extra' === $k ) {
				$new[ $k ] = sanitize_textarea_field( isset( $in[ $k ] ) ? $in[ $k ] : '' );
			} else {
				$new[ $k ] = sanitize_text_field( isset( $in[ $k ] ) ? $in[ $k ] : '' );
			}
		}
		update_option( Specsmith_Engine::OPT, $new );
		self::flash( 'Ajustes guardados.' );
		wp_safe_redirect( self::url( array( 'tab' => 'ajustes' ) ) );
		exit;
	}

	public static function save_tpl() {
		check_admin_referer( 'specsmith_tpl' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Sin permiso.' );
		}
		$tipo = isset( $_POST['tipo'] ) ? sanitize_key( $_POST['tipo'] ) : '';
		$all  = Specsmith_Defaults::all();
		if ( ! isset( $all[ $tipo ] ) ) {
			wp_die( 'Tipo desconocido.' );
		}
		$cur = (array) get_option( Specsmith_Engine::TPL, array() );
		if ( ! empty( $_POST['restore'] ) ) {
			unset( $cur[ $tipo ] );
			self::flash( 'Plantilla restaurada a la versión original.' );
		} else {
			$cur[ $tipo ] = sanitize_textarea_field( wp_unslash( isset( $_POST['text'] ) ? $_POST['text'] : '' ) );
			self::flash( 'Plantilla guardada.' );
		}
		update_option( Specsmith_Engine::TPL, $cur );
		wp_safe_redirect( self::url( array( 'tab' => 'plantillas', 'tipo' => $tipo ) ) );
		exit;
	}

	/* ---------- ficha dentro del producto ---------- */

	public static function metabox() {
		add_meta_box( 'specsmith_box', 'Specsmith', array( __CLASS__, 'metabox_html' ), 'product', 'side', 'default' );
	}

	public static function metabox_html( $post ) {
		$p = wc_get_product( $post->ID );
		if ( ! $p ) {
			return;
		}
		$s    = Specsmith_Scorer::score( $p );
		$link = function ( $mode ) use ( $post ) {
			return wp_nonce_url( admin_url( 'admin-post.php?action=specsmith_one&id=' . $post->ID . '&mode=' . $mode ), 'specsmith_one_' . $post->ID );
		};
		$bad = array();
		$ok  = array();
		foreach ( $s['checks'] as $c ) {
			if ( $c['ok'] ) {
				$ok[] = $c;
			} else {
				$bad[] = $c;
			}
		}
		echo '<div class="ssm-box">' . wp_kses_post( self::badges( $s ) );
		if ( $bad ) {
			echo '<p class="ssm-box-h">Por mejorar <b>' . count( $bad ) . '</b></p><ul class="ssm-checks ssm-todo">';
			foreach ( $bad as $c ) {
				echo '<li class="n"><span>' . esc_html( $c['label'] ) . '</span><em>' . esc_html( $c['tip'] ) . '</em></li>';
			}
			echo '</ul>';
		} else {
			echo '<p class="ssm-box-h ssm-all">Todo en orden <b>✔</b></p>';
		}
		echo '<details class="ssm-done"><summary>Cumplido <b>' . count( $ok ) . '</b></summary><ul class="ssm-checks">';
		foreach ( $ok as $c ) {
			echo '<li class="y">' . esc_html( $c['label'] ) . '</li>';
		}
		echo '</ul></details>';
		echo '<div class="ssm-actions"><a class="button button-primary" href="' . esc_url( $link( 'fill' ) ) . '">Generar (solo lo vacío)</a>';
		echo '<a class="button" href="' . esc_url( $link( 'over' ) ) . '" onclick="return confirm(\'Esto reemplaza la descripción, el resumen y el SEO actuales. Podés deshacerlo después. ¿Seguimos?\')">Regenerar (reemplaza)</a></div>';
		if ( get_post_meta( $post->ID, Specsmith_Apply::BACKUP, true ) ) {
			echo '<p><a class="button-link-delete" href="' . esc_url( $link( 'undo' ) ) . '">Deshacer la ficha (vuelve al estado original)</a></p>';
		}
		echo '</div>';
		echo '<p class="description">Si guardás cambios a mano después de generar, volvé a revisar el puntaje.</p>';
		echo '<p class="ssm-box-foot">Specsmith por <a href="' . esc_url( self::link( 'https://noamdan.com/specsmith', 'metabox' ) ) . '" target="_blank" rel="noopener">Noamdan</a> · <a href="' . esc_url( self::url( array( 'tab' => 'acerca' ) ) ) . '">Acerca de</a></p>';
	}

	/* ---------- páginas ---------- */

	public static function page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Sin permiso.' );
		}
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'panel';
		$tabs = array( 'panel' => 'Panel', 'probar' => 'Probar un título', 'plantillas' => 'Plantillas', 'categorias' => 'Categorías', 'ajustes' => 'Ajustes', 'acerca' => 'Acerca de' );
		echo '<div class="wrap ssm-wrap"><header class="ssm-head"><div class="ssm-brand">' . self::svg( 'specsmith-icon.svg' ) . '<div><h1>Specsmith</h1><small>v' . esc_html( SPECSMITH_VERSION ) . ' · fichas por reglas, sin IA</small></div></div>';
		echo '<div class="ssm-by"><span>por</span><a class="nd" href="' . esc_url( self::link( 'https://noamdan.com', 'cabecera' ) ) . '" target="_blank" rel="noopener" aria-label="Noamdan, Daniel Campos Lozada">' . self::svg( 'noamdan-logo.svg' ) . '</a></div></header>';
		echo '<nav class="ssm-tabs" aria-label="Secciones de Specsmith">';
		foreach ( $tabs as $k => $label ) {
			echo '<a class="' . ( $tab === $k ? 'on' : '' ) . '" href="' . esc_url( self::url( array( 'tab' => $k ) ) ) . '"' . ( $tab === $k ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
		}
		echo '</nav><hr class="wp-header-end" style="display:none">';
		switch ( $tab ) {
			case 'probar':
				self::tab_probar();
				break;
			case 'plantillas':
				self::tab_plantillas();
				break;
			case 'categorias':
				self::tab_categorias();
				break;
			case 'ajustes':
				self::tab_ajustes();
				break;
			case 'acerca':
				self::tab_acerca();
				break;
			default:
				self::tab_panel();
		}
		self::foot();
		echo '</div>';
	}

	/** Filtros del Panel, leídos de la URL y saneados. */
	private static function filtros() {
		$g     = function ( $k ) {
			return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : '';
		};
		$f     = $g( 'f' );
		$tipo  = sanitize_key( $g( 'tipo' ) );
		$est   = $g( 'est' );
		$img   = $g( 'img' );
		$orden = $g( 'orden' );
		$pp    = absint( $g( 'pp' ) );
		return array(
			'f'     => in_array( $f, array( 'vacios', 'sin', 'con', 'todos' ), true ) ? $f : 'vacios',
			'q'     => $g( 'q' ),
			'cat'   => absint( $g( 'cat' ) ),
			'tipo'  => isset( Specsmith_Parser::TIPOS[ $tipo ] ) ? $tipo : '',
			'est'   => in_array( $est, array( 'publish', 'draft', 'private' ), true ) ? $est : '',
			'img'   => in_array( $img, array( 'con', 'sin' ), true ) ? $img : '',
			'orden' => in_array( $orden, array( 'nuevos', 'nombre', 'editados', 'precio_asc', 'precio_desc' ), true ) ? $orden : 'nuevos',
			'pp'    => in_array( $pp, array( 25, 50, 100 ), true ) ? $pp : 25,
		);
	}

	/** Argumentos de URL de los filtros activos (sin los vacíos ni los de fábrica). */
	private static function filtros_url( $f, $extra = array() ) {
		$out = array();
		foreach ( array( 'f', 'q', 'cat', 'tipo', 'est', 'img', 'orden', 'pp' ) as $k ) {
			if ( '' !== $f[ $k ] && 0 !== $f[ $k ] ) {
				$out[ $k ] = $f[ $k ];
			}
		}
		return array_merge( $out, $extra );
	}

	/** Cuántos filtros (sin contar la pestaña ni el orden) están activos. */
	private static function filtros_activos( $f ) {
		$n = 0;
		foreach ( array( 'q', 'cat', 'tipo', 'est', 'img' ) as $k ) {
			if ( '' !== $f[ $k ] && 0 !== $f[ $k ] ) {
				++$n;
			}
		}
		return $n;
	}

	/**
	 * Ejecuta la búsqueda del Panel.
	 *
	 * @param array $f     Filtros (ver filtros()).
	 * @param int   $paged Página; 0 = todos los resultados, hasta $max.
	 * @param int   $max   Tope de resultados cuando $paged es 0.
	 * @return array{ids:int[],total:int,pages:int}
	 */
	private static function buscar( $f, $paged, $max = 0 ) {
		global $wpdb;
		$where = function ( $w ) use ( $f, $wpdb ) {
			if ( 'vacios' === $f['f'] ) {
				$w .= " AND TRIM({$wpdb->posts}.post_content) = ''";
			}
			if ( '' !== $f['q'] ) {
				foreach ( preg_split( '/\s+/', trim( $f['q'] ) ) as $word ) {
					if ( '' === $word ) {
						continue;
					}
					$like = '%' . $wpdb->esc_like( $word ) . '%';
					$w   .= $wpdb->prepare( " AND ({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.ID IN (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_sku' AND meta_value LIKE %s))", $like, $like ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				}
			}
			return $w;
		};
		$args = array(
			'post_type'              => 'product',
			'post_status'            => '' !== $f['est'] ? $f['est'] : array( 'publish', 'draft', 'private' ),
			'fields'                 => 'ids',
			'no_found_rows'          => false,
			'update_post_term_cache' => false,
			'meta_query'             => array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		);
		if ( 'con' === $f['f'] ) {
			$args['meta_query'][] = array( 'key' => '_specsmith_fecha', 'compare' => 'EXISTS' );
		} elseif ( 'sin' === $f['f'] ) {
			$args['meta_query'][] = array( 'key' => '_specsmith_fecha', 'compare' => 'NOT EXISTS' );
		}
		if ( 'con' === $f['img'] ) {
			$args['meta_query'][] = array( 'key' => '_thumbnail_id', 'value' => '0', 'compare' => '>', 'type' => 'NUMERIC' );
		} elseif ( 'sin' === $f['img'] ) {
			$args['meta_query'][] = array(
				'relation' => 'OR',
				array( 'key' => '_thumbnail_id', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_thumbnail_id', 'value' => '0', 'compare' => '=' ),
			);
		}
		if ( $f['cat'] ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $f['cat'], 'include_children' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}
		$ord = array(
			'nuevos'   => array( 'date', 'DESC' ),
			'nombre'   => array( 'title', 'ASC' ),
			'editados' => array( 'modified', 'DESC' ),
		);
		// Por precio: los productos sin precio van siempre al final.
		$precio = function ( $c ) use ( $f, $wpdb ) {
			$dir          = 'precio_asc' === $f['orden'] ? 'ASC' : 'DESC';
			$c['join']   .= " LEFT JOIN {$wpdb->postmeta} ssm_pr ON ssm_pr.post_id = {$wpdb->posts}.ID AND ssm_pr.meta_key = '_price'";
			$c['orderby'] = "(ssm_pr.meta_value IS NULL OR ssm_pr.meta_value = '') ASC, CAST(ssm_pr.meta_value AS DECIMAL(20,4)) {$dir}, {$wpdb->posts}.ID DESC";
			return $c;
		};
		$por_precio = in_array( $f['orden'], array( 'precio_asc', 'precio_desc' ), true );
		if ( $por_precio ) {
			add_filter( 'posts_clauses', $precio );
			$f['orden'] = 'nuevos'; // Para los argumentos de WP_Query; el orden real lo pone el filtro.
		}
		$args['orderby'] = $ord[ $f['orden'] ][0];
		$args['order']   = $ord[ $f['orden'] ][1];

		add_filter( 'posts_where', $where );
		if ( '' !== $f['tipo'] ) {
			// El tipo se deduce del título: se filtra en PHP sobre todos los resultados.
			$args['nopaging'] = true;
			$q                = new WP_Query( $args );
			$ids              = array();
			foreach ( $q->posts as $id ) {
				$parsed = Specsmith_Parser::parse( get_the_title( $id ) );
				if ( $parsed['tipo'] === $f['tipo'] ) {
					$ids[] = (int) $id;
				}
			}
			remove_filter( 'posts_where', $where );
			remove_filter( 'posts_clauses', $precio );
			$total = count( $ids );
			if ( $paged > 0 ) {
				$ids = array_slice( $ids, ( $paged - 1 ) * $f['pp'], $f['pp'] );
			} elseif ( $max > 0 ) {
				$ids = array_slice( $ids, 0, $max );
			}
			return array( 'ids' => $ids, 'total' => $total, 'pages' => (int) ceil( $total / $f['pp'] ) );
		}
		if ( $paged > 0 ) {
			$args['posts_per_page'] = $f['pp'];
			$args['paged']          = $paged;
		} else {
			$args['posts_per_page'] = $max > 0 ? $max : -1;
		}
		$q = new WP_Query( $args );
		remove_filter( 'posts_where', $where );
		remove_filter( 'posts_clauses', $precio );
		return array( 'ids' => array_map( 'intval', $q->posts ), 'total' => (int) $q->found_posts, 'pages' => (int) $q->max_num_pages );
	}

	/** Encabezado de la columna Precio: enlace que alterna el orden. */
	private static function th_precio( $f ) {
		$sig = 'precio_asc' === $f['orden'] ? 'precio_desc' : 'precio_asc';
		$cur = 'precio_asc' === $f['orden'] ? ' ↑' : ( 'precio_desc' === $f['orden'] ? ' ↓' : '' );
		return '<a class="ssm-sort" href="' . esc_url( self::url( self::filtros_url( array_merge( $f, array( 'orden' => $sig ) ) ) ) ) . '" title="Ordenar por precio">Precio' . $cur . '</a>';
	}

	private static function tab_panel() {
		global $wpdb;
		$f      = self::filtros();
		$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
		$st     = "post_type='product' AND post_status IN ('publish','draft','private')";
		$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE {$st}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$vacios = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE {$st} AND TRIM(post_content)=''" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$hechos = (int) $wpdb->get_var( "SELECT COUNT(DISTINCT m.post_id) FROM {$wpdb->postmeta} m INNER JOIN {$wpdb->posts} p ON p.ID=m.post_id WHERE m.meta_key='_specsmith_fecha' AND p.post_type='product' AND p.post_status IN ('publish','draft','private')" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$sin    = max( 0, $total - $hechos );
		$cob    = $total > 0 ? (int) round( ( $total - $vacios ) * 100 / $total ) : 0;
		echo '<div class="ssm-grid ssm-stats"><div class="ssm-stat"><b>' . (int) $total . '</b>productos</div><div class="ssm-stat"><b>' . (int) $vacios . '</b>sin descripción</div><div class="ssm-stat"><b>' . (int) $hechos . '</b>con ficha generada</div>';
		echo '<div class="ssm-stat ssm-cob"><b>' . (int) $cob . '%</b>con descripción<span class="ssm-m-bar" aria-hidden="true"><i style="width:' . (int) $cob . '%"></i></span></div></div>';

		$r = self::buscar( $f, $paged );

		echo '<div class="ssm-card ssm-list">';
		// Pestañas.
		$tabs = array(
			'vacios' => array( 'Sin descripción', $vacios ),
			'sin'    => array( 'Sin ficha', $sin ),
			'con'    => array( 'Con ficha', $hechos ),
			'todos'  => array( 'Todos', $total ),
		);
		echo '<div class="ssm-seg" role="group" aria-label="Estado de la ficha">';
		foreach ( $tabs as $k => $t ) {
			echo '<a href="' . esc_url( self::url( self::filtros_url( array_merge( $f, array( 'f' => $k ) ) ) ) ) . '"' . ( $k === $f['f'] ? ' class="on" aria-current="true"' : '' ) . '>' . esc_html( $t[0] ) . ' <b>' . (int) $t[1] . '</b></a>';
		}
		echo '</div>';

		// Búsqueda avanzada.
		$act = self::filtros_activos( $f );
		echo '<form class="ssm-flt" method="get" action="' . esc_url( admin_url( 'admin.php' ) ) . '" role="search" aria-label="Buscar productos">';
		echo '<input type="hidden" name="page" value="' . esc_attr( self::SLUG ) . '"><input type="hidden" name="f" value="' . esc_attr( $f['f'] ) . '">';
		echo '<label class="ssm-fq"><span>Buscar</span><input type="search" name="q" value="' . esc_attr( $f['q'] ) . '" placeholder="Nombre o SKU"></label>';
		echo '<label><span>Categoría</span>';
		wp_dropdown_categories(
			array(
				'taxonomy'        => 'product_cat',
				'name'            => 'cat',
				'selected'        => $f['cat'],
				'show_option_all' => 'Todas',
				'hierarchical'    => true,
				'show_count'      => true,
				'hide_empty'      => false,
				'orderby'         => 'name',
				'value_field'     => 'term_id',
			)
		);
		echo '</label>';
		echo '<label><span>Tipo detectado</span><select name="tipo"><option value="">Todos</option>';
		$tipos = Specsmith_Parser::TIPOS;
		uasort(
			$tipos,
			function ( $a, $b ) {
				return strcmp( $a[0], $b[0] );
			}
		);
		foreach ( $tipos as $k => $t ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $f['tipo'], $k, false ) . '>' . esc_html( $t[0] ) . '</option>';
		}
		echo '</select></label>';
		$sel = function ( $name, $label, $opts, $cur ) {
			echo '<label><span>' . esc_html( $label ) . '</span><select name="' . esc_attr( $name ) . '">';
			foreach ( $opts as $v => $t ) {
				echo '<option value="' . esc_attr( $v ) . '"' . selected( (string) $cur, (string) $v, false ) . '>' . esc_html( $t ) . '</option>';
			}
			echo '</select></label>';
		};
		$sel( 'est', 'Estado', array( '' => 'Todos', 'publish' => 'Publicado', 'draft' => 'Borrador', 'private' => 'Privado' ), $f['est'] );
		$sel( 'img', 'Imagen', array( '' => 'Todas', 'con' => 'Con imagen', 'sin' => 'Sin imagen' ), $f['img'] );
		$sel( 'orden', 'Ordenar por', array( 'nuevos' => 'Más nuevos', 'editados' => 'Editados hace poco', 'nombre' => 'Nombre (A-Z)', 'precio_asc' => 'Precio: menor a mayor', 'precio_desc' => 'Precio: mayor a menor' ), $f['orden'] );
		$sel( 'pp', 'Por página', array( 25 => '25', 50 => '50', 100 => '100' ), $f['pp'] );
		echo '<div class="ssm-fa"><button class="button button-primary">Filtrar</button>';
		if ( $act > 0 ) {
			echo '<a class="ssm-clear" href="' . esc_url( self::url( array( 'f' => $f['f'] ) ) ) . '">Limpiar filtros (' . (int) $act . ')</a>';
		}
		echo '</div></form>';
		echo '<p class="ssm-count" role="status">' . esc_html( sprintf( _n( '%s producto en esta vista', '%s productos en esta vista', $r['total'], 'specsmith' ), number_format_i18n( $r['total'] ) ) ) . '</p>';

		// Tabla + generación.
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'specsmith_bulk' );
		echo '<input type="hidden" name="action" value="specsmith_bulk">';
		foreach ( self::filtros_url( $f ) as $k => $v ) {
			echo '<input type="hidden" name="flt[' . esc_attr( $k ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo '<div class="ssm-tw"><table class="ssm-t"><thead><tr><th class="c"><input type="checkbox" aria-label="Seleccionar todos" onclick="document.querySelectorAll(\'.ssm-ck\').forEach(c=>c.checked=this.checked)"></th><th class="im"><span class="screen-reader-text">Imagen</span></th><th>Producto</th><th>Tipo detectado</th><th class="pr">' . self::th_precio( $f ) . '</th><th class="sc">SEO</th><th class="sc">GEO</th><th class="sc">AEO</th></tr></thead><tbody>';
		if ( ! $r['ids'] ) {
			echo '<tr><td colspan="8" class="ssm-empty"><b>No hay productos con estos filtros.</b><br>' . ( $act > 0 ? 'Probá quitar algún filtro o ' : 'Cuando cargues productos sin descripción, aparecen acá para generarles la ficha. ' ) . ( $act > 0 ? '<a href="' . esc_url( self::url( array( 'f' => $f['f'] ) ) ) . '">limpiar todos</a>.' : '' ) . '</td></tr>';
		}
		foreach ( $r['ids'] as $pid ) {
			$p = wc_get_product( $pid );
			if ( ! $p ) {
				continue;
			}
			$parsed = Specsmith_Parser::parse( $p->get_name() );
			$tipo   = Specsmith_Parser::TIPOS[ $parsed['tipo'] ][0];
			$s      = Specsmith_Scorer::score( $p );
			$img    = $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), array( 44, 44 ), false, array( 'alt' => '', 'class' => 'ssm-th' ) ) : '<span class="ssm-th ssm-noimg" aria-hidden="true"></span>';
			$ficha  = get_post_meta( $pid, '_specsmith_fecha', true ) ? '<span class="ssm-tag ok">con ficha</span>' : '';
			if ( 'excluir' === $parsed['tipo'] ) {
				$ficha = '<span class="ssm-tag">sin ficha: accesorio o servicio</span>';
			}
			echo '<tr><td class="c"><input class="ssm-ck" type="checkbox" name="ids[]" value="' . (int) $pid . '" aria-label="Seleccionar ' . esc_attr( $p->get_name() ) . '"></td><td class="im">' . wp_kses_post( $img ) . '</td>';
			echo '<td><a class="ssm-pn" href="' . esc_url( get_edit_post_link( $pid ) ) . '">' . esc_html( $p->get_name() ) . '</a>' . ( $p->get_sku() ? '<span class="ssm-sku">' . esc_html( $p->get_sku() ) . '</span>' : '' ) . wp_kses_post( $ficha ) . '</td>';
			echo '<td><span class="ssm-pill">' . esc_html( $tipo ) . '</span></td>';
			$precio_html = '' !== (string) $p->get_price() ? $p->get_price_html() : '<span class="ssm-nop">sin precio</span>';
			echo '<td class="pr">' . wp_kses_post( $precio_html ) . '</td>';
			echo '<td class="sc">' . wp_kses_post( self::meter( 'SEO', $s['seo'] ) ) . '</td><td class="sc">' . wp_kses_post( self::meter( 'GEO', $s['geo'] ) ) . '</td><td class="sc">' . wp_kses_post( self::meter( 'AEO', $s['aeo'] ) ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
		echo '<div class="ssm-bar"><div class="ssm-seg ssm-mode" role="radiogroup" aria-label="Modo"><label><input type="radio" name="mode" value="fill" checked><span>Solo completar lo vacío</span></label><label><input type="radio" name="mode" value="over"><span>Reemplazar descripción, resumen y SEO</span></label></div>';
		echo '<button class="button button-primary ssm-go">Generar ficha a los seleccionados</button>';
		if ( $r['total'] > count( $r['ids'] ) ) {
			echo '<label class="ssm-all"><input type="checkbox" name="all" value="1"> Aplicar a los ' . (int) $r['total'] . ' productos de este filtro (hasta ' . (int) self::MAX_LOTE . ' por vez)</label>';
		}
		echo '<span class="description">Los atributos que ya existen nunca se tocan. Cada producto se puede deshacer desde su edición.</span></div></form>';
		if ( $r['pages'] > 1 ) {
			echo '<p class="ssm-pg">' . wp_kses_post(
				paginate_links(
					array(
						'base'    => add_query_arg( 'paged', '%#%', self::url( self::filtros_url( $f ) ) ),
						'format'  => '',
						'current' => $paged,
						'total'   => $r['pages'],
					)
				)
			) . '</p>';
		}
		echo '</div>';
	}

	private static function tab_probar() {
		$t = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : '';
		echo '<div class="ssm-card"><h2>Probar un título</h2><p>Escribí o pegá el título de un producto y mirá qué ficha saldría, sin tocar ningún producto.</p>';
		echo '<form method="get"><input type="hidden" name="page" value="' . esc_attr( self::SLUG ) . '"><input type="hidden" name="tab" value="probar">';
		echo '<input type="text" name="t" value="' . esc_attr( $t ) . '" class="large-text" placeholder="SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs"> <p><button class="button button-primary">Ver ficha</button></p></form></div>';
		if ( '' === $t ) {
			return;
		}
		$f = Specsmith_Engine::build( null, $t );
		echo '<div class="ssm-card"><h2>Resultado</h2><p><strong>Tipo detectado:</strong> ' . esc_html( Specsmith_Parser::TIPOS[ $f['tipo'] ][0] ) . '</p>';
		echo '<p><strong>Datos extraídos:</strong> ';
		$bits = array();
		foreach ( $f['v'] as $k => $val ) {
			if ( '' !== $val && ! in_array( $k, array( 'tienda', 'garantia', 'factura', 'pagos', 'retiro', 'cta', 'tipo', 'tipo_cap', 'un_tipo', 'sku', 'titulo_h', 'titulo', 'es', 'tiene', 'el_tipo', 'el_nombre', 'conexion_p', '_seed' ), true ) ) {
				$bits[] = '<code>' . esc_html( $k ) . '</code> = ' . esc_html( $val );
			}
		}
		echo wp_kses_post( implode( ' · ', $bits ) ) . '</p>';
		echo '<p><strong>Título SEO</strong> (' . (int) mb_strlen( $f['meta_title'] ) . ' caracteres): ' . esc_html( $f['meta_title'] ) . '<br><strong>Descripción SEO</strong> (' . (int) mb_strlen( $f['meta_desc'] ) . ' caracteres): ' . esc_html( $f['meta_desc'] ) . '</p>';
		echo '<p><strong>Resumen:</strong></p><div class="ssm-prev">' . wp_kses_post( $f['excerpt'] ) . '</div>';
		echo '<p><strong>Descripción:</strong></p><div class="ssm-prev">' . wp_kses_post( $f['html'] ) . '</div></div>';
	}

	private static function tab_plantillas() {
		$all  = Specsmith_Defaults::all();
		$tipo = isset( $_GET['tipo'] ) ? sanitize_key( $_GET['tipo'] ) : 'ssd';
		if ( ! isset( $all[ $tipo ] ) ) {
			$tipo = 'generico';
		}
		$custom = (array) get_option( Specsmith_Engine::TPL, array() );
		echo '<div class="ssm-card"><h2>Plantillas por tipo de producto</h2><p>Cada tipo tiene su plantilla; la genérica se usa solo cuando no se reconoce el producto. La plantilla <code>_base</code> aporta lo común: encabezados, cierre, preguntas de garantía y SEO.</p><p><strong>Variaciones:</strong> escribí <code>{{opción A|opción B|opción C}}</code> dentro de una frase y cada producto usa una de las opciones, siempre la misma para el mismo SKU. Así las fichas del mismo tipo no repiten el texto palabra por palabra. Las plantillas que ya editaste no cambian hasta que las restaures.</p><p>';
		foreach ( array_keys( $all ) as $k ) {
			$label = '_base' === $k ? 'Base (común)' : ucfirst( $k );
			echo '<a class="button' . ( $k === $tipo ? ' button-primary' : '' ) . '" href="' . esc_url( self::url( array( 'tab' => 'plantillas', 'tipo' => $k ) ) ) . '">' . esc_html( $label ) . ( isset( $custom[ $k ] ) ? ' ✎' : '' ) . '</a> ';
		}
		echo '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'specsmith_tpl' );
		echo '<input type="hidden" name="action" value="specsmith_save_tpl"><input type="hidden" name="tipo" value="' . esc_attr( $tipo ) . '">';
		echo '<textarea name="text" rows="28" class="large-text ssm-mono">' . esc_textarea( Specsmith_Engine::template_text( $tipo ) ) . '</textarea>';
		echo '<p><button class="button button-primary">Guardar plantilla</button> <label><input type="checkbox" name="restore" value="1"> Restaurar la versión original</label></p></form>';
		echo '<details><summary><strong>Cómo se escribe una plantilla</strong></summary><ul style="list-style:disc;margin-left:20px">';
		echo '<li><code>{variable}</code> se reemplaza por el dato (por ejemplo <code>{marca}</code>, <code>{capacidad}</code>, <code>{garantia}</code>, <code>{tienda}</code>). Mirá las disponibles en la pestaña "Probar un título".</li>';
		echo '<li><code>[[ de la marca {marca} ]]</code>: el bloque entero desaparece si falta el dato de adentro.</li>';
		echo '<li>Beneficios, "para quién" y ficha técnica: si a una línea le falta un dato, no se muestra.</li>';
		echo '<li>Ficha técnica: <code>Etiqueta = {variable}</code>. Preguntas: una línea <code>P:</code> y la siguiente <code>R:</code>.</li>';
		echo '<li>Secciones: definicion, corta, para_quien, beneficios, specs, faq, cierre, meta_title, meta_desc, alt y los encabezados h_*. En meta_title y meta_desc podés poner varias líneas: se elige la más larga que entre en Google.</li>';
		echo '<li>Escribí como hablás con el cliente: directo, en vos, con datos reales y sin exclamaciones.</li></ul></details></div>';
	}

	/** Completar o deshacer el SEO de las categorías elegidas. */
	public static function handle_cats() {
		check_admin_referer( 'specsmith_cats' );
		if ( ! current_user_can( 'manage_product_terms' ) ) {
			wp_die( 'Sin permiso.' );
		}
		$ids  = isset( $_POST['cat'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['cat'] ) ) : array();
		$undo = isset( $_POST['modo'] ) && 'deshacer' === sanitize_key( wp_unslash( $_POST['modo'] ) );
		$n    = 0;
		foreach ( $ids as $id ) {
			$r = $undo ? Specsmith_Category::undo( $id ) : Specsmith_Category::apply( $id );
			if ( $r ) {
				++$n;
			}
		}
		self::flash( $undo ? sprintf( 'Se deshicieron %d categorías.', $n ) : sprintf( 'Se completaron %d categorías. Lo que ya tenían datos quedó igual.', $n ) );
		wp_safe_redirect( self::url( array( 'tab' => 'categorias' ) ) );
		exit;
	}

	private static function tab_categorias() {
		echo '<div class="ssm-card"><h2>SEO de categorías</h2>';
		if ( ! Specsmith_Category::keys() ) {
			echo '<p>Con Yoast SEO las categorías se editan desde Yoast: Specsmith no las toca.</p></div>';
			return;
		}
		echo '<p>Completa el título y la descripción SEO de las categorías que los tienen vacíos, a partir del nombre y de lo que hay adentro (marcas, procesadores, placas). No toca la descripción de la categoría ni lo que ya tiene datos, y no menciona precios ni stock. Se puede deshacer.</p>';
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 60 ) );
		$keys  = Specsmith_Category::keys();
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'specsmith_cats' );
		echo '<input type="hidden" name="action" value="specsmith_cats"><table class="widefat striped"><thead><tr><th style="width:2em"></th><th>Categoría</th><th>Productos</th><th>Título SEO</th><th>Descripción SEO</th></tr></thead><tbody>';
		$sin  = (int) get_option( 'default_product_cat' );
		foreach ( is_array( $terms ) ? $terms : array() as $t ) {
			if ( $t->term_id === $sin ) {
				continue; // «Sin categorizar» no se posiciona.
			}
			$mt  = (string) get_term_meta( $t->term_id, $keys[0], true );
			$md  = (string) get_term_meta( $t->term_id, $keys[1], true );
			$own = is_array( get_term_meta( $t->term_id, Specsmith_Category::BACKUP, true ) );
			$f   = ( '' === $mt || '' === $md ) ? Specsmith_Category::build( $t ) : null;
			$cel = function ( $cur, $gen ) {
				return '' !== $cur ? esc_html( $cur ) : '<span style="opacity:.65">Vacío. Propuesta: ' . esc_html( $gen ) . '</span>';
			};
			echo '<tr><td><input type="checkbox" name="cat[]" value="' . esc_attr( $t->term_id ) . '"></td><td><b>' . esc_html( $t->name ) . '</b>' . ( $own ? ' <small>(Specsmith)</small>' : '' ) . '</td><td>' . esc_html( $t->count ) . '</td>';
			echo '<td>' . $cel( $mt, $f ? $f['meta_title'] : '' ) . '</td><td>' . $cel( $md, $f ? $f['meta_desc'] : '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</tbody></table><p><button class="button button-primary" name="modo" value="completar">Completar vacíos de las elegidas</button> <button class="button" name="modo" value="deshacer">Deshacer en las elegidas</button></p></form></div>';
	}

	private static function tab_ajustes() {
		$o = Specsmith_Engine::opt();
		$f = function ( $key, $label, $help = '', $big = false ) use ( $o ) {
			echo '<tr><th><label>' . esc_html( $label ) . '</label></th><td>';
			if ( $big ) {
				echo '<textarea name="o[' . esc_attr( $key ) . ']" rows="3" class="large-text">' . esc_textarea( $o[ $key ] ) . '</textarea>';
			} else {
				echo '<input type="text" name="o[' . esc_attr( $key ) . ']" value="' . esc_attr( $o[ $key ] ) . '" class="regular-text" style="width:100%;max-width:640px">';
			}
			if ( $help ) {
				echo '<p class="description">' . esc_html( $help ) . '</p>';
			}
			echo '</td></tr>';
		};
		if ( Specsmith_Engine::preset() ) {
			echo '<div class="ssm-card"><p><b>Este sitio trae ajustes iniciales</b> desde <code>wp-content/specsmith-config.json</code>. Lo que guardes acá tiene prioridad sobre ese archivo.</p></div>';
		}
		echo '<div class="ssm-card"><h2>Ajustes</h2><p>Estos datos entran en las plantillas. Cargá solo cosas ciertas: aparecen publicadas en cada producto.</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'specsmith_opt' );
		echo '<input type="hidden" name="action" value="specsmith_save_opt"><table class="form-table">';
		$f( 'tienda', 'Nombre de la tienda' );
		$f( 'garantia_comp', 'Garantía de componentes', 'Por ejemplo "6 meses". Si lo dejás vacío, no se menciona la garantía.' );
		$f( 'garantia_pc', 'Garantía de PC armada', 'Por ejemplo "12 meses".' );
		$f( 'garantia_nb', 'Garantía de notebooks', 'Vacío por defecto: cargala solo si es un dato confirmado.' );
		$f( 'factura', 'Factura' );
		$f( 'pagos', 'Medios de pago', '', true );
		$f( 'retiro', 'Retiro en el local' );
		$f( 'cta', 'Llamada a la acción final', 'Una frase que invite a escribir por WhatsApp.', true );
		echo '<tr><th>Plugin de SEO</th><td><select name="o[seo_plugin]">';
		foreach ( array( 'auto' => 'Detectar solo', 'siteseo' => 'SiteSEO', 'seopress' => 'SEOPress', 'yoast' => 'Yoast SEO', 'rankmath' => 'Rank Math', 'none' => 'Ninguno (guardar aparte)' ) as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $o['seo_plugin'], $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select><p class="description">Dónde se guardan el título y la descripción SEO. Probá con un producto antes de generar en lote y confirmá que se vean en el plugin de SEO.</p></td></tr>';
		echo '<tr><th>Solo SEO</th><td><label><input type="checkbox" name="o[solo_seo]" value="1"' . checked( (int) $o['solo_seo'], 1, false ) . '> No tocar la descripción ni el resumen</label><p class="description">Completa solo título y descripción SEO, texto alternativo y atributos que falten. Sirve para tiendas que cargan las descripciones a mano.</p></td></tr>';
		echo '<tr><th>Preguntas frecuentes</th><td><label><input type="checkbox" name="o[faq_schema]" value="1"' . checked( (int) $o['faq_schema'], 1, false ) . '> Publicar datos estructurados de preguntas (FAQPage)</label></td></tr>';
		echo '<tr><th>Actualizaciones</th><td><label><input type="checkbox" name="o[check_updates]" value="1"' . checked( (int) $o['check_updates'], 1, false ) . '> Avisar cuando haya una versión nueva en GitHub</label><p class="description">Consulta a GitHub cada 12 horas si hay un release nuevo. No envía datos de tu tienda.</p></td></tr>';
		$f( 'marcas_extra', 'Marcas extra', 'Una por línea o separadas por coma. Se suman a las que el plugin ya conoce.', true );
		echo '</table><p><button class="button button-primary">Guardar ajustes</button></p></form></div>';
	}

	private static function tab_acerca() {
		echo '<div class="ssm-card ssm-about"><h2>Acerca de Specsmith</h2>';
		echo '<p class="lead">Specsmith escribe la ficha de cada producto de WooCommerce por reglas y plantillas: sin IA, sin claves de API y sin costo por uso. Es gratis y de código abierto.</p>';
		echo '<ul class="ssm-links"><li><a class="pri" href="' . esc_url( self::link( 'https://noamdan.com/specsmith', 'acerca' ) ) . '" target="_blank" rel="noopener">Página del plugin ↗</a></li><li><a href="' . esc_url( SPECSMITH_REPO ) . '" target="_blank" rel="noopener">Código en GitHub ↗</a></li><li><a href="' . esc_url( SPECSMITH_REPO . '/issues' ) . '" target="_blank" rel="noopener">Reportar un problema ↗</a></li></ul></div>';

		echo '<div class="ssm-cols"><div class="ssm-card"><h2>Quién lo hizo</h2><div class="ssm-me"><a class="logo" href="' . esc_url( self::link( 'https://noamdan.com', 'acerca' ) ) . '" target="_blank" rel="noopener" aria-label="Noamdan">' . self::svg( 'noamdan-logo.svg' ) . '</a>';
		echo '<p>Lo diseñé y lo desarrollé yo, <b>Daniel Campos Lozada</b>, director creativo en Buenos Aires, dentro del <a href="' . esc_url( self::link( 'https://noamdan.com/laboratorio', 'acerca' ) ) . '" target="_blank" rel="noopener">Laboratorio de Noamdan</a>. Todo lo que hago está en <a href="' . esc_url( self::link( 'https://noamdan.com', 'acerca' ) ) . '" target="_blank" rel="noopener">noamdan.com</a>.</p></div></div>';

		echo '<div class="ssm-card"><h2>Dónde nació</h2><div class="ssm-agency"><a class="logo" href="' . esc_url( self::link( 'https://abrandados.com', 'acerca' ) ) . '" target="_blank" rel="noopener" aria-label="Abrandados, Brand Growth Company">' . self::svg( 'abrandados-logo.svg' ) . '</a>';
		echo '<p>Specsmith nació de un trabajo real en <a href="' . esc_url( self::link( 'https://abrandados.com', 'acerca' ) ) . '" target="_blank" rel="noopener"><b>Abrandados | Brand Growth Company</b></a>, la agencia que lo usa con sus tiendas WooCommerce. <i>Creamos marcas que se instalan y crecen.</i></p></div></div></div>';

		echo '<div class="ssm-card"><h2>Privacidad</h2><p>Specsmith no envía datos de tu tienda a ningún servicio y no usa cookies. Lo único que consulta es la API pública de GitHub, cada 12 horas, para avisarte si hay una versión nueva (podés apagarlo en Ajustes). Los enlaces de esta pantalla solo se abren si hacés clic. Todo el trabajo ocurre dentro de tu WordPress.</p></div>';
	}
}
