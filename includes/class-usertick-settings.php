<?php
/**
 * The plugin's settings page, Settings → Usertick: the site ID, which a person may paste as the whole install code,
 * and, while WooCommerce is active, whether the order confirmation page sends purchase_completed.
 *
 * @package Usertick
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings, stored in one option, and the page that changes them.
 */
final class Usertick_Settings {

	/** The option that holds the settings: site_id (string) and woocommerce (bool). */
	const OPTION = 'usertick_settings';

	/** The settings page's slug and the settings group its form saves. */
	const PAGE = 'usertick';

	/** A site ID: a UUID, as Usertick shows it under Install code. */
	const ID_PATTERN = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

	/** An example site ID for the field's placeholder and the error message. It belongs to no site. */
	const EXAMPLE_ID = '123e4567-e89b-42d3-a456-426614174000';

	/**
	 * Hooks the page, the setting, the notice and the Settings link into WordPress.
	 */
	public static function register_hooks() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_notices', array( __CLASS__, 'missing_site_id_notice' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( USERTICK_PLUGIN_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * The stored settings with the defaults filled in. WooCommerce's event is on until a person turns it off.
	 *
	 * @return array{site_id: string, woocommerce: bool}
	 */
	public static function get() {
		$stored = get_option( self::OPTION, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return array(
			'site_id'     => isset( $stored['site_id'] ) && is_string( $stored['site_id'] ) ? $stored['site_id'] : '',
			'woocommerce' => isset( $stored['woocommerce'] ) ? (bool) $stored['woocommerce'] : true,
		);
	}

	/**
	 * The stored site ID when it is one, otherwise ''. Every use of the ID goes through here, so a value changed outside
	 * the settings page never reaches a page.
	 *
	 * @return string
	 */
	public static function site_id() {
		$site_id = self::get()['site_id'];
		return preg_match( '/^' . self::ID_PATTERN . '$/D', $site_id ) ? $site_id : '';
	}

	/**
	 * Reads a site ID from what a person pasted: the ID itself, or the install code, whose script loads
	 * https://cdn.usertick.com/s/<site ID>.js. Anything else gives ''.
	 *
	 * @param mixed $input What the person pasted.
	 * @return string The site ID in lower case, or ''.
	 */
	public static function parse_site_id( $input ) {
		if ( ! is_string( $input ) ) {
			return '';
		}
		$value = strtolower( trim( $input ) );
		if ( preg_match( '/^' . self::ID_PATTERN . '$/D', $value ) ) {
			return $value;
		}
		if ( preg_match( '#https://cdn\.usertick\.com/s/(' . self::ID_PATTERN . ')\.js#', $value, $match ) ) {
			return $match[1];
		}
		return '';
	}

	/**
	 * Cleans what the form sent. Text that holds no site ID keeps the saved one and says why; an empty field clears it.
	 * The WooCommerce box is read only when the form showed it, so a save while WooCommerce is inactive keeps the choice.
	 *
	 * @param mixed $input The form's values.
	 * @return array{site_id: string, woocommerce: bool}
	 */
	public static function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$previous = self::get();
		$raw      = isset( $input['site_id'] ) && is_string( $input['site_id'] ) ? trim( $input['site_id'] ) : '';
		$site_id  = self::parse_site_id( $raw );
		if ( '' !== $raw && '' === $site_id ) {
			add_settings_error(
				self::OPTION,
				'usertick_site_id',
				sprintf(
					/* translators: %s: an example site ID. */
					__( 'The site ID wasn\'t saved, because the field holds neither a site ID nor the install code. A site ID looks like %s.', 'usertick' ),
					self::EXAMPLE_ID
				),
				'error'
			);
			$site_id = $previous['site_id'];
		}
		return array(
			'site_id'     => $site_id,
			'woocommerce' => isset( $input['woocommerce_shown'] ) ? ! empty( $input['woocommerce'] ) : $previous['woocommerce'],
		);
	}

	/**
	 * Adds Settings → Usertick for people who manage options.
	 */
	public static function add_page() {
		add_options_page(
			__( 'Usertick', 'usertick' ),
			__( 'Usertick', 'usertick' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Registers the option and the page's fields; the WooCommerce field only while WooCommerce is active.
	 */
	public static function register_setting() {
		register_setting(
			self::PAGE,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => array(
					'site_id'     => '',
					'woocommerce' => true,
				),
				'show_in_rest'      => false,
			)
		);
		add_settings_section( 'usertick_main', '', '__return_false', self::PAGE );
		add_settings_field(
			'usertick_site_id',
			__( 'Site ID', 'usertick' ),
			array( __CLASS__, 'render_site_id' ),
			self::PAGE,
			'usertick_main',
			array( 'label_for' => 'usertick_site_id' )
		);
		if ( class_exists( 'WooCommerce' ) ) {
			add_settings_field( 'usertick_woocommerce', __( 'WooCommerce', 'usertick' ), array( __CLASS__, 'render_woocommerce' ), self::PAGE, 'usertick_main' );
		}
	}

	/**
	 * The settings page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$site_id = self::site_id();
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<p><?php esc_html_e( 'Usertick shows your website surveys on this site. With your site ID saved, Usertick loads on every page, and the surveys you publish in Usertick decide where and when they open.', 'usertick' ); ?></p>
			<?php if ( '' !== $site_id ) : ?>
				<p>
					<strong><?php esc_html_e( 'Usertick loads on every page of this site.', 'usertick' ); ?></strong>
					<a href="https://app.usertick.com" target="_blank" rel="noopener"><?php esc_html_e( 'Open Usertick', 'usertick' ); ?></a>
				</p>
			<?php endif; ?>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * The site ID field.
	 */
	public static function render_site_id() {
		$settings = self::get();
		printf(
			'<input type="text" id="usertick_site_id" name="%1$s[site_id]" value="%2$s" class="regular-text code" placeholder="%3$s" autocomplete="off" spellcheck="false" />',
			esc_attr( self::OPTION ),
			esc_attr( $settings['site_id'] ),
			esc_attr( self::EXAMPLE_ID )
		);
		echo '<p class="description">' . esc_html__( 'Paste your site ID or the whole install code. In Usertick, go to Settings, then Sites, open this site and copy the code under Install code.', 'usertick' ) . '</p>';
	}

	/**
	 * The WooCommerce box, with a hidden field that tells sanitize() the box was shown.
	 */
	public static function render_woocommerce() {
		$settings = self::get();
		printf( '<input type="hidden" name="%s[woocommerce_shown]" value="1" />', esc_attr( self::OPTION ) );
		printf(
			'<label><input type="checkbox" name="%1$s[woocommerce]" value="1" %2$s /> %3$s</label>',
			esc_attr( self::OPTION ),
			checked( $settings['woocommerce'], true, false ),
			esc_html__( 'Send purchase_completed after checkout', 'usertick' )
		);
		echo '<p class="description">' . esc_html__( 'On the order confirmation page, Usertick receives the event purchase_completed with the order total and currency, so a survey can open right after a purchase. The event carries no name, email address or postal address.', 'usertick' ) . '</p>';
	}

	/**
	 * Tells people who manage options, on the dashboard and the plugins screen, that no survey shows until a site ID is saved.
	 */
	public static function missing_site_id_notice() {
		if ( '' !== self::site_id() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Usertick is active but has no site ID yet, so no survey shows on this site.', 'usertick' ),
			esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ),
			esc_html__( 'Add the site ID', 'usertick' )
		);
	}

	/**
	 * Puts Settings first among the plugin's links on the plugins screen.
	 *
	 * @param array $links The plugin's links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$settings = sprintf( '<a href="%1$s">%2$s</a>', esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'usertick' ) );
		array_unshift( $links, $settings );
		return $links;
	}
}
