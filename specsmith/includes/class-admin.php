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

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 99 );
		add_action( 'admin_post_specsmith_one', array( __CLASS__, 'handle_one' ) );
		add_action( 'admin_post_specsmith_bulk', array( __CLASS__, 'handle_bulk' ) );
		add_action( 'admin_post_specsmith_save_opt', array( __CLASS__, 'save_opt' ) );
		add_action( 'admin_post_specsmith_save_tpl', array( __CLASS__, 'save_tpl' ) );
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
				self::flash( 'No se pudo generar la ficha.' );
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
		$ids = isset( $_POST['ids'] ) ? array_map( 'absint', (array) $_POST['ids'] ) : array();
		$n   = self::run_many( $ids, isset( $_POST['mode'] ) && 'over' === $_POST['mode'] );
		self::flash( 'Ficha generada en <strong>' . (int) $n . '</strong> productos.' );
		wp_safe_redirect( self::url() );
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
			if ( 'faq_schema' === $k || 'check_updates' === $k ) {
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
		$tabs = array( 'panel' => 'Panel', 'probar' => 'Probar un título', 'plantillas' => 'Plantillas', 'ajustes' => 'Ajustes', 'acerca' => 'Acerca de' );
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

	private static function tab_panel() {
		global $wpdb;
		$filtro = isset( $_GET['f'] ) && 'todos' === $_GET['f'] ? 'todos' : 'vacios';
		$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
		$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='product' AND post_status IN ('publish','draft','private')" );
		$vacios = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='product' AND post_status IN ('publish','draft','private') AND TRIM(post_content)=''" );
		$hechos = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key='_specsmith_fecha'" );
		$cob    = $total > 0 ? (int) round( ( $total - $vacios ) * 100 / $total ) : 0;
		echo '<div class="ssm-grid ssm-stats"><div class="ssm-stat"><b>' . (int) $total . '</b>productos</div><div class="ssm-stat"><b>' . (int) $vacios . '</b>sin descripción</div><div class="ssm-stat"><b>' . (int) $hechos . '</b>con ficha generada</div>';
		echo '<div class="ssm-stat ssm-cob"><b>' . (int) $cob . '%</b>con descripción<span class="ssm-m-bar" aria-hidden="true"><i style="width:' . (int) $cob . '%"></i></span></div></div>';

		$filter = function ( $where ) use ( $wpdb ) {
			return $where . " AND TRIM({$wpdb->posts}.post_content) = ''";
		};
		if ( 'vacios' === $filtro ) {
			add_filter( 'posts_where', $filter );
		}
		$q = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => 25,
				'paged'          => $paged,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		if ( 'vacios' === $filtro ) {
			remove_filter( 'posts_where', $filter );
		}

		echo '<div class="ssm-card ssm-list"><div class="ssm-seg" role="group" aria-label="Filtrar productos">';
		echo '<a href="' . esc_url( self::url( array( 'f' => 'vacios' ) ) ) . '"' . ( 'vacios' === $filtro ? ' class="on" aria-current="true"' : '' ) . '>Sin descripción <b>' . (int) $vacios . '</b></a>';
		echo '<a href="' . esc_url( self::url( array( 'f' => 'todos' ) ) ) . '"' . ( 'todos' === $filtro ? ' class="on" aria-current="true"' : '' ) . '>Todos <b>' . (int) $total . '</b></a></div>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'specsmith_bulk' );
		echo '<input type="hidden" name="action" value="specsmith_bulk">';
		echo '<div class="ssm-tw"><table class="ssm-t"><thead><tr><th class="c"><input type="checkbox" aria-label="Seleccionar todos" onclick="document.querySelectorAll(\'.ssm-ck\').forEach(c=>c.checked=this.checked)"></th><th class="im"><span class="screen-reader-text">Imagen</span></th><th>Producto</th><th>Tipo detectado</th><th class="sc">SEO</th><th class="sc">GEO</th><th class="sc">AEO</th></tr></thead><tbody>';
		if ( ! $q->have_posts() ) {
			echo '<tr><td colspan="7" class="ssm-empty"><b>No hay productos en esta vista.</b><br>Cuando cargues productos sin descripción, aparecen acá para generarles la ficha.</td></tr>';
		}
		while ( $q->have_posts() ) {
			$q->the_post();
			$p = wc_get_product( get_the_ID() );
			if ( ! $p ) {
				continue;
			}
			$parsed = Specsmith_Parser::parse( $p->get_name() );
			$tipo   = Specsmith_Parser::TIPOS[ $parsed['tipo'] ][0];
			$s      = Specsmith_Scorer::score( $p );
			$img    = $p->get_image_id() ? wp_get_attachment_image( $p->get_image_id(), array( 44, 44 ), false, array( 'alt' => '', 'class' => 'ssm-th' ) ) : '<span class="ssm-th ssm-noimg" aria-hidden="true"></span>';
			echo '<tr><td class="c"><input class="ssm-ck" type="checkbox" name="ids[]" value="' . (int) get_the_ID() . '" aria-label="Seleccionar ' . esc_attr( $p->get_name() ) . '"></td><td class="im">' . wp_kses_post( $img ) . '</td>';
			echo '<td><a class="ssm-pn" href="' . esc_url( get_edit_post_link( get_the_ID() ) ) . '">' . esc_html( $p->get_name() ) . '</a>' . ( $p->get_sku() ? '<span class="ssm-sku">' . esc_html( $p->get_sku() ) . '</span>' : '' ) . '</td>';
			echo '<td><span class="ssm-pill">' . esc_html( $tipo ) . '</span></td>';
			echo '<td class="sc">' . wp_kses_post( self::meter( 'SEO', $s['seo'] ) ) . '</td><td class="sc">' . wp_kses_post( self::meter( 'GEO', $s['geo'] ) ) . '</td><td class="sc">' . wp_kses_post( self::meter( 'AEO', $s['aeo'] ) ) . '</td></tr>';
		}
		wp_reset_postdata();
		echo '</tbody></table></div>';
		echo '<div class="ssm-bar"><div class="ssm-seg ssm-mode" role="radiogroup" aria-label="Modo"><label><input type="radio" name="mode" value="fill" checked><span>Solo completar lo vacío</span></label><label><input type="radio" name="mode" value="over"><span>Reemplazar descripción, resumen y SEO</span></label></div>';
		echo '<button class="button button-primary ssm-go">Generar ficha a los seleccionados</button><span class="description">Los atributos que ya existen nunca se tocan. Cada producto se puede deshacer desde su edición.</span></div></form>';
		$pages = (int) $q->max_num_pages;
		if ( $pages > 1 ) {
			echo '<p class="ssm-pg">' . wp_kses_post(
				paginate_links(
					array(
						'base'    => add_query_arg( 'paged', '%#%', self::url( array( 'f' => $filtro ) ) ),
						'format'  => '',
						'current' => $paged,
						'total'   => $pages,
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
			if ( '' !== $val && ! in_array( $k, array( 'tienda', 'garantia', 'factura', 'pagos', 'retiro', 'cta', 'tipo', 'tipo_cap', 'un_tipo', 'sku', 'titulo_h', 'titulo', 'es', 'tiene', 'el_tipo', 'el_nombre', 'conexion_p' ), true ) ) {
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
		echo '<div class="ssm-card"><h2>Plantillas por tipo de producto</h2><p>Cada tipo tiene su plantilla. Los tipos sin plantilla propia (cooler, mousepad, impresora, etc.) usan la genérica. La plantilla <code>_base</code> aporta lo común: encabezados, cierre, preguntas de garantía y SEO.</p><p>';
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
