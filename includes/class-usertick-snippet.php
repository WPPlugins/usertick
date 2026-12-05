<?php
/**
 * Loads the Usertick widget on every front-end page: the site's own file on Usertick's CDN, the same script the install
 * code adds, async in the head.
 *
 * @package Usertick
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The widget's script tag.
 */
final class Usertick_Snippet {

	/** Usertick's CDN, which serves each site's file at /s/<site ID>.js. */
	const CDN = 'https://cdn.usertick.com';

	/**
	 * Hooks the script into the site's pages.
	 */
	public static function register_hooks() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * The address of the site's file on the CDN.
	 *
	 * @param string $site_id A site ID.
	 * @return string
	 */
	public static function script_url( $site_id ) {
		return self::CDN . '/s/' . $site_id . '.js';
	}

	/**
	 * Adds the script to the page when a site ID is saved. The plugin's version in the address changes nothing on the CDN,
	 * which serves the site's current file for 5 minutes at a time; WordPress.org's Plugin Check asks for a version.
	 */
	public static function enqueue() {
		$site_id = Usertick_Settings::site_id();
		if ( '' === $site_id ) {
			return;
		}
		wp_enqueue_script(
			'usertick',
			self::script_url( $site_id ),
			array(),
			USERTICK_VERSION,
			array(
				'strategy'  => 'async',
				'in_footer' => false,
			)
		);
	}
}
