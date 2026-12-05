<?php
/**
 * WooCommerce's order confirmation page sends Usertick the event purchase_completed, once per order, with the order's
 * total and currency, so a survey set to open on that event asks right after a purchase. The event carries no name,
 * email address or postal address, and the widget keeps it in the browser to decide whether a survey opens.
 *
 * @package Usertick
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The purchase event.
 */
final class Usertick_WooCommerce {

	/** The event a survey's trigger names to open after a purchase. */
	const EVENT = 'purchase_completed';

	/** Order meta set once the event was sent, so a reload of the page doesn't send it again. */
	const SENT_META = '_usertick_purchase_sent';

	/** The script handle that carries the event, a handle without a file. */
	const HANDLE = 'usertick-purchase';

	/** @var string The event's script, waiting for the page's footer; '' when there is none. */
	private static $pending = '';

	/**
	 * Hooks the event and WooCommerce's compatibility declarations. The script is added in the footer, not where the
	 * thank-you hook runs: a block theme renders the confirmation before wp_head, and a script queued there didn't reach
	 * the page (WordPress 7.1 with WooCommerce 11.3, December 3, 2026).
	 */
	public static function register_hooks() {
		add_action( 'before_woocommerce_init', array( __CLASS__, 'declare_compatibility' ) );
		add_action( 'woocommerce_thankyou', array( __CLASS__, 'maybe_send_purchase' ) );
		add_action( 'wp_footer', array( __CLASS__, 'enqueue_pending' ), 5 );
	}

	/**
	 * The plugin reads orders through WooCommerce's order objects only, so it works with the order tables and with the
	 * block checkout.
	 */
	public static function declare_compatibility() {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', USERTICK_PLUGIN_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', USERTICK_PLUGIN_FILE, true );
		}
	}

	/**
	 * The page's script: Usertick.trigger when the widget, or the stub its site file sets first, is on the page; otherwise
	 * the call goes where that stub puts it, window._utCustomEventQueue, which the widget reads when it starts.
	 *
	 * @param mixed  $total    The order total.
	 * @param string $currency The order currency, such as EUR.
	 * @return string
	 */
	public static function event_script( $total, $currency ) {
		$name       = wp_json_encode( self::EVENT );
		$properties = wp_json_encode(
			array(
				'total'    => (float) $total,
				'currency' => (string) $currency,
			)
		);
		return '(function(n,p){if(window.Usertick&&typeof window.Usertick.trigger==="function"){window.Usertick.trigger(n,p);}'
			. 'else{(window._utCustomEventQueue=window._utCustomEventQueue||[]).push([n,p]);}})(' . $name . ',' . $properties . ');';
	}

	/**
	 * Runs on woocommerce_thankyou, which WooCommerce fires on the order received page only once it has checked that the
	 * visitor may see the order (the order key in the address, the signed-in customer or the billing email it asked for),
	 * in the classic template and in the block checkout's confirmation alike. For an order that isn't failed or cancelled
	 * and wasn't sent before: marks the order and keeps the event for the page's footer (enqueue_pending).
	 *
	 * @param mixed $order_id The order's ID, as WooCommerce passes it.
	 */
	public static function maybe_send_purchase( $order_id ) {
		$settings = Usertick_Settings::get();
		if ( empty( $settings['woocommerce'] ) || '' === Usertick_Settings::site_id() ) {
			return;
		}
		$order = is_numeric( $order_id ) ? wc_get_order( (int) $order_id ) : false;
		if ( ! $order ) {
			return;
		}
		if ( $order->has_status( array( 'failed', 'cancelled' ) ) || 'yes' === $order->get_meta( self::SENT_META ) ) {
			return;
		}
		$order->update_meta_data( self::SENT_META, 'yes' );
		$order->save();
		self::$pending = self::event_script( $order->get_total(), $order->get_currency() );
	}

	/**
	 * Early in wp_footer, before WordPress prints the footer scripts: adds the waiting event as an inline script.
	 */
	public static function enqueue_pending() {
		if ( '' === self::$pending ) {
			return;
		}
		$script        = self::$pending;
		self::$pending = '';
		wp_register_script( self::HANDLE, false, array(), USERTICK_VERSION, array( 'in_footer' => true ) );
		wp_enqueue_script( self::HANDLE );
		wp_add_inline_script( self::HANDLE, $script );
	}
}
