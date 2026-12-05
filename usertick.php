<?php
/**
 * Plugin Name:          Usertick: Website Surveys and Feedback
 * Plugin URI:           https://docs.usertick.com/installation
 * Description:          Shows your Usertick surveys on this site from your site ID, and on WooCommerce's order confirmation page lets a survey open right after a purchase.
 * Version:              1.0.0
 * Requires at least:    6.3
 * Requires PHP:         7.4
 * Author:               Usertick
 * Author URI:           https://usertick.com
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          usertick
 * WC requires at least: 8.0
 * WC tested up to:      11.3
 *
 * @package Usertick
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'USERTICK_VERSION', '1.0.0' );
define( 'USERTICK_PLUGIN_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-usertick-settings.php';
require_once __DIR__ . '/includes/class-usertick-snippet.php';
require_once __DIR__ . '/includes/class-usertick-woocommerce.php';

Usertick_Settings::register_hooks();
Usertick_Snippet::register_hooks();
Usertick_WooCommerce::register_hooks();
