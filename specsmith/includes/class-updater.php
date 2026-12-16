<?php
/**
 * Actualizaciones desde los releases públicos de GitHub. No envía datos del sitio.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specsmith_Updater {
	const API = 'https://api.github.com/repos/danielcamposlozada/specsmith/releases/latest';
	const KEY = 'specsmith_latest_release';

	public static function init() {
		add_filter( 'pre_set_site_transient_update_plugins', array( __CLASS__, 'inject' ) );
		add_filter( 'plugins_api', array( __CLASS__, 'info' ), 10, 3 );
		add_action( 'upgrader_process_complete', array( __CLASS__, 'clear' ), 10, 0 );
	}

	public static function clear() {
		delete_transient( self::KEY );
	}

	private static function enabled() {
		return (int) Specsmith_Engine::opt( 'check_updates' ) === 1;
	}

	/** @return array|null { version, zip, url, notes } */
	private static function latest() {
		$c = get_transient( self::KEY );
		if ( false !== $c ) {
			return $c ? $c : null;
		}
		$res = wp_remote_get(
			self::API,
			array(
				'timeout' => 8,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'Specsmith/' . SPECSMITH_VERSION,
				),
			)
		);
		$out = array();
		if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
			$j = json_decode( wp_remote_retrieve_body( $res ), true );
			if ( is_array( $j ) && ! empty( $j['tag_name'] ) ) {
				$zip = '';
				foreach ( (array) ( isset( $j['assets'] ) ? $j['assets'] : array() ) as $as ) {
					if ( isset( $as['name'], $as['browser_download_url'] ) && preg_match( '/^specsmith-.*\.zip$/', $as['name'] ) ) {
						$zip = $as['browser_download_url'];
						break;
					}
				}
				if ( $zip && 0 === strpos( $zip, 'https://github.com/danielcamposlozada/specsmith/' ) ) {
					$out = array(
						'version' => ltrim( (string) $j['tag_name'], 'vV' ),
						'zip'     => $zip,
						'url'     => isset( $j['html_url'] ) ? (string) $j['html_url'] : SPECSMITH_REPO,
						'notes'   => isset( $j['body'] ) ? (string) $j['body'] : '',
					);
				}
			}
		}
		set_transient( self::KEY, $out, 12 * HOUR_IN_SECONDS );
		return $out ? $out : null;
	}

	public static function inject( $t ) {
		if ( ! is_object( $t ) || ! self::enabled() ) {
			return $t;
		}
		$l = self::latest();
		if ( ! $l || version_compare( $l['version'], SPECSMITH_VERSION, '<=' ) ) {
			return $t;
		}
		$file               = plugin_basename( SPECSMITH_FILE );
		$t->response[ $file ] = (object) array(
			'id'          => 'github.com/danielcamposlozada/specsmith',
			'slug'        => 'specsmith',
			'plugin'      => $file,
			'new_version' => $l['version'],
			'url'         => $l['url'],
			'package'     => $l['zip'],
		);
		return $t;
	}

	public static function info( $res, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || 'specsmith' !== $args->slug || ! self::enabled() ) {
			return $res;
		}
		$l = self::latest();
		if ( ! $l ) {
			return $res;
		}
		return (object) array(
			'name'          => 'Specsmith',
			'slug'          => 'specsmith',
			'version'       => $l['version'],
			'author'        => '<a href="https://noamdan.com">Daniel Campos Lozada (Noamdan)</a>',
			'homepage'      => 'https://noamdan.com/specsmith',
			'download_link' => $l['zip'],
			'sections'      => array( 'description' => 'Fichas de producto para WooCommerce por reglas, sin IA.', 'changelog' => nl2br( esc_html( $l['notes'] ) ) ),
		);
	}
}
