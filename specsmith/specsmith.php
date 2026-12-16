<?php
/**
 * Plugin Name: Specsmith
 * Description: Rule-based product sheets for WooCommerce: description, attributes, SEO/GEO/AEO meta and FAQ from the product title. No AI, no API keys, no usage costs. Genera la ficha de cada producto por reglas y plantillas.
 * Version: 1.0.0
 * Author: Specsmith contributors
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

define( 'SPECSMITH_VERSION', '1.0.0' );
define( 'SPECSMITH_DIR', plugin_dir_path( __FILE__ ) );

require_once SPECSMITH_DIR . 'includes/class-parser.php';
require_once SPECSMITH_DIR . 'includes/class-defaults.php';
require_once SPECSMITH_DIR . 'includes/class-engine.php';
require_once SPECSMITH_DIR . 'includes/class-scorer.php';
require_once SPECSMITH_DIR . 'includes/class-apply.php';
require_once SPECSMITH_DIR . 'includes/class-output.php';
require_once SPECSMITH_DIR . 'includes/class-admin.php';

add_action(
	'plugins_loaded',
	function () {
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
