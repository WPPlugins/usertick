<?php
/**
 * Deleting the plugin removes its settings. The mark on orders that already sent the purchase event stays with those
 * orders: it holds nothing but "yes".
 *
 * @package Usertick
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'usertick_settings' );
