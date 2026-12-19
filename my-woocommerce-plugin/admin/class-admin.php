<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/admin
 */

namespace MyWooCommercePlugin;

/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/admin
 * @author     Your Name <email@example.com>
 */
class Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string $plugin_name       The name of this plugin.
	 * @param    string $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			MY_WOOCOMMERCE_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			MY_WOOCOMMERCE_PLUGIN_URL . 'admin/js/admin.js',
			array( 'jquery' ),
			$this->version,
			false
		);
	}

	/**
	 * Add admin menu.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'My WooCommerce Plugin Settings', 'my-woocommerce-plugin' ),
			__( 'My Plugin', 'my-woocommerce-plugin' ),
			'manage_my_woocommerce_plugin',
			'my-woocommerce-plugin-settings',
			array( $this, 'display_settings_page' )
		);
	}

	/**
	 * Display settings page.
	 *
	 * @since    1.0.0
	 */
	public function display_settings_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<!-- Hello World Section -->
			<div class="notice notice-success" style="margin: 20px 0; padding: 20px; border-left: 4px solid #46b450;">
				<h2 style="margin: 0 0 10px 0; color: #46b450;">🎉 Hello World!</h2>
				<p style="margin: 0; font-size: 16px;">
					<?php esc_html_e( 'Welcome to My WooCommerce Plugin! This is your Hello World demonstration.', 'my-woocommerce-plugin' ); ?>
				</p>
				<p style="margin: 10px 0 0 0; color: #666;">
					<?php printf(
						esc_html__( 'Plugin version: %s | WordPress: %s | WooCommerce: %s', 'my-woocommerce-plugin' ),
						esc_html( $this->version ),
						esc_html( get_bloginfo( 'version' ) ),
						esc_html( defined( 'WC_VERSION' ) ? WC_VERSION : 'Not installed' )
					); ?>
				</p>
			</div>

			<!-- Settings Form -->
			<form method="post" action="options.php">
				<?php
				settings_fields( 'my_woocommerce_plugin_settings' );
				do_settings_sections( 'my-woocommerce-plugin-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Register settings.
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {
		// Register settings.
		register_setting( 'my_woocommerce_plugin_settings', 'my_woocommerce_plugin_enable_features' );
		register_setting( 'my_woocommerce_plugin_settings', 'my_woocommerce_plugin_debug_mode' );
		register_setting( 'my_woocommerce_plugin_settings', 'my_woocommerce_plugin_cache_enabled' );
		register_setting( 'my_woocommerce_plugin_settings', 'my_woocommerce_plugin_cache_duration' );

		// Add settings section.
		add_settings_section(
			'my_woocommerce_plugin_general_section',
			__( 'General Settings', 'my-woocommerce-plugin' ),
			array( $this, 'general_section_callback' ),
			'my-woocommerce-plugin-settings'
		);

		// Add settings fields.
		add_settings_field(
			'my_woocommerce_plugin_enable_features',
			__( 'Enable Features', 'my-woocommerce-plugin' ),
			array( $this, 'enable_features_callback' ),
			'my-woocommerce-plugin-settings',
			'my_woocommerce_plugin_general_section'
		);

		add_settings_field(
			'my_woocommerce_plugin_debug_mode',
			__( 'Debug Mode', 'my-woocommerce-plugin' ),
			array( $this, 'debug_mode_callback' ),
			'my-woocommerce-plugin-settings',
			'my_woocommerce_plugin_general_section'
		);

		add_settings_field(
			'my_woocommerce_plugin_cache_enabled',
			__( 'Enable Cache', 'my-woocommerce-plugin' ),
			array( $this, 'cache_enabled_callback' ),
			'my-woocommerce-plugin-settings',
			'my_woocommerce_plugin_general_section'
		);

		add_settings_field(
			'my_woocommerce_plugin_cache_duration',
			__( 'Cache Duration (seconds)', 'my-woocommerce-plugin' ),
			array( $this, 'cache_duration_callback' ),
			'my-woocommerce-plugin-settings',
			'my_woocommerce_plugin_general_section'
		);
	}

	/**
	 * General section callback.
	 *
	 * @since    1.0.0
	 */
	public function general_section_callback() {
		echo '<p>' . esc_html__( 'Configure your plugin settings below.', 'my-woocommerce-plugin' ) . '</p>';
	}

	/**
	 * Enable features field callback.
	 *
	 * @since    1.0.0
	 */
	public function enable_features_callback() {
		$value = get_option( 'my_woocommerce_plugin_enable_features', '1' );
		?>
		<input type="checkbox" name="my_woocommerce_plugin_enable_features" value="1" <?php checked( $value, '1' ); ?> />
		<p class="description"><?php esc_html_e( 'Enable plugin features.', 'my-woocommerce-plugin' ); ?></p>
		<?php
	}

	/**
	 * Debug mode field callback.
	 *
	 * @since    1.0.0
	 */
	public function debug_mode_callback() {
		$value = get_option( 'my_woocommerce_plugin_debug_mode', '0' );
		?>
		<input type="checkbox" name="my_woocommerce_plugin_debug_mode" value="1" <?php checked( $value, '1' ); ?> />
		<p class="description"><?php esc_html_e( 'Enable debug mode for troubleshooting.', 'my-woocommerce-plugin' ); ?></p>
		<?php
	}

	/**
	 * Cache enabled field callback.
	 *
	 * @since    1.0.0
	 */
	public function cache_enabled_callback() {
		$value = get_option( 'my_woocommerce_plugin_cache_enabled', '1' );
		?>
		<input type="checkbox" name="my_woocommerce_plugin_cache_enabled" value="1" <?php checked( $value, '1' ); ?> />
		<p class="description"><?php esc_html_e( 'Enable caching for better performance.', 'my-woocommerce-plugin' ); ?></p>
		<?php
	}

	/**
	 * Cache duration field callback.
	 *
	 * @since    1.0.0
	 */
	public function cache_duration_callback() {
		$value = get_option( 'my_woocommerce_plugin_cache_duration', '3600' );
		?>
		<input type="number" name="my_woocommerce_plugin_cache_duration" value="<?php echo esc_attr( $value ); ?>" min="60" step="60" />
		<p class="description"><?php esc_html_e( 'Cache duration in seconds (default: 3600).', 'my-woocommerce-plugin' ); ?></p>
		<?php
	}
}
