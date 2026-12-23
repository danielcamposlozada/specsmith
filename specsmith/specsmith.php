<?php
/**
 * Plugin Name: Specsmith
 * Plugin URI: https://noamdan.com/specsmith
 * Description: Fichas de producto para WooCommerce por reglas, sin IA: descripción, atributos, SEO, GEO y AEO a partir del título. Rule-based product sheets, no AI. Diseñado y desarrollado por Daniel Campos Lozada (Noamdan); nació en Abrandados.
 * Version: 1.6.0
 * Author: Daniel Campos Lozada (Noamdan)
 * Author URI: https://noamdan.com
 * Text Domain: specsmith
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPECSMITH_VERSION', '1.6.0' );
define( 'SPECSMITH_URL', plugin_dir_url( __FILE__ ) );
define( 'SPECSMITH_REPO', 'https://github.com/danielcamposlozada/specsmith' );
define( 'SPECSMITH_DIR', plugin_dir_path( __FILE__ ) );
define( 'SPECSMITH_FILE', __FILE__ );

require_once SPECSMITH_DIR . 'includes/class-parser.php';
require_once SPECSMITH_DIR . 'includes/class-defaults.php';
require_once SPECSMITH_DIR . 'includes/class-engine.php';
require_once SPECSMITH_DIR . 'includes/class-scorer.php';
require_once SPECSMITH_DIR . 'includes/class-apply.php';
require_once SPECSMITH_DIR . 'includes/class-category.php';
require_once SPECSMITH_DIR . 'includes/class-output.php';
require_once SPECSMITH_DIR . 'includes/class-admin.php';
require_once SPECSMITH_DIR . 'includes/class-updater.php';

add_action(
	'plugins_loaded',
	function () {
		Specsmith_Updater::init();
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-warning"><p>' . esc_html__( 'Specsmith necesita WooCommerce activo.', 'specsmith' ) . '</p></div>';
				}
			);
			return;
		}
		Specsmith_Output::init();
		if ( is_admin() ) {
			Specsmith_Admin::init();
		}
	}
);

// Accesos en la lista de plugins: ajustes, acerca de y los sitios del autor y de la agencia.
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=specsmith' ) ) . '">Panel</a>' );
		return $links;
	}
);
add_filter(
	'plugin_row_meta',
	function ( $meta, $file ) {
		if ( plugin_basename( __FILE__ ) === $file ) {
			$meta[] = '<a href="https://noamdan.com/specsmith?utm_source=specsmith&utm_medium=plugin&utm_campaign=plugins" target="_blank" rel="noopener">Página del plugin</a>';
			$meta[] = '<a href="' . esc_url( SPECSMITH_REPO ) . '" target="_blank" rel="noopener">GitHub</a>';
			$meta[] = '<a href="https://abrandados.com?utm_source=specsmith&utm_medium=plugin&utm_campaign=plugins" target="_blank" rel="noopener">Abrandados</a>';
		}
		return $meta;
	},
	10,
	2
);
