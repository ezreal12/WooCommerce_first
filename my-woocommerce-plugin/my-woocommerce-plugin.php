<?php
/**
 * Plugin Name: My WooCommerce Plugin
 * Plugin URI: https://example.com/my-woocommerce-plugin
 * Description: A modern WooCommerce plugin with advanced features for extending your online store.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: my-woocommerce-plugin
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 *
 * @package MyWooCommercePlugin
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 */
define( 'MY_WOOCOMMERCE_PLUGIN_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'MY_WOOCOMMERCE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'MY_WOOCOMMERCE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'MY_WOOCOMMERCE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Plugin file path.
 */
define( 'MY_WOOCOMMERCE_PLUGIN_FILE', __FILE__ );

/**
 * Check if WooCommerce is active and version is compatible.
 *
 * @return bool True if WooCommerce is active and compatible, false otherwise.
 */
function my_woocommerce_plugin_is_woocommerce_active() {
	// Check if WooCommerce is active.
	if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ), true ) ) {
		return false;
	}

	// Check WooCommerce version.
	if ( defined( 'WC_VERSION' ) && version_compare( WC_VERSION, '7.0', '<' ) ) {
		return false;
	}

	return true;
}

/**
 * Display admin notice if WooCommerce is not active or compatible.
 */
function my_woocommerce_plugin_admin_notice() {
	?>
	<div class="notice notice-error">
		<p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %s: WooCommerce plugin link */
					__( '<strong>My WooCommerce Plugin</strong> requires <a href="%s" target="_blank">WooCommerce</a> version 7.0 or higher to be installed and activated.', 'my-woocommerce-plugin' ),
					'https://wordpress.org/plugins/woocommerce/'
				)
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Check PHP version compatibility.
 *
 * @return bool True if PHP version is compatible, false otherwise.
 */
function my_woocommerce_plugin_is_php_compatible() {
	return version_compare( PHP_VERSION, '7.4', '>=' );
}

/**
 * Display admin notice if PHP version is not compatible.
 */
function my_woocommerce_plugin_php_notice() {
	?>
	<div class="notice notice-error">
		<p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: 1: Current PHP version, 2: Required PHP version */
					__( '<strong>My WooCommerce Plugin</strong> requires PHP version %2$s or higher. Your current PHP version is %1$s. Please upgrade your PHP version.', 'my-woocommerce-plugin' ),
					PHP_VERSION,
					'7.4'
				)
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Load Composer autoloader.
 */
if ( file_exists( MY_WOOCOMMERCE_PLUGIN_PATH . 'vendor/autoload.php' ) ) {
	require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'vendor/autoload.php';
}

/**
 * Load required plugin classes.
 */
require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-loader.php';
require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-i18n.php';
require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-core.php';
require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'admin/class-admin.php';
require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'public/class-public.php';

/**
 * The code that runs during plugin activation.
 */
function activate_my_woocommerce_plugin() {
	// Check PHP version.
	if ( ! my_woocommerce_plugin_is_php_compatible() ) {
		deactivate_plugins( MY_WOOCOMMERCE_PLUGIN_BASENAME );
		wp_die(
			wp_kses_post(
				sprintf(
					/* translators: 1: Current PHP version, 2: Required PHP version */
					__( '<strong>My WooCommerce Plugin</strong> requires PHP version %2$s or higher. Your current PHP version is %1$s. Please upgrade your PHP version.', 'my-woocommerce-plugin' ),
					PHP_VERSION,
					'7.4'
				)
			)
		);
	}

	// Check WooCommerce (temporarily disabled for demo purposes).
	/*
	if ( ! my_woocommerce_plugin_is_woocommerce_active() ) {
		deactivate_plugins( MY_WOOCOMMERCE_PLUGIN_BASENAME );
		wp_die(
			wp_kses_post(
				sprintf(
					/* translators: %s: WooCommerce plugin link *
					__( '<strong>My WooCommerce Plugin</strong> requires <a href="%s" target="_blank">WooCommerce</a> version 7.0 or higher to be installed and activated.', 'my-woocommerce-plugin' ),
					'https://wordpress.org/plugins/woocommerce/'
				)
			)
		);
	}
	*/

	// Run activation tasks.
	require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-activator.php';
	\MyWooCommercePlugin\Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_my_woocommerce_plugin() {
	require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-deactivator.php';
	\MyWooCommercePlugin\Deactivator::deactivate();
}

// Register activation and deactivation hooks.
register_activation_hook( __FILE__, 'activate_my_woocommerce_plugin' );
register_deactivation_hook( __FILE__, 'deactivate_my_woocommerce_plugin' );

/**
 * Initialize the plugin.
 */
function run_my_woocommerce_plugin() {
	// Check PHP version.
	if ( ! my_woocommerce_plugin_is_php_compatible() ) {
		add_action( 'admin_notices', 'my_woocommerce_plugin_php_notice' );
		return;
	}

	// Check WooCommerce (temporarily disabled for demo purposes).
	/*
	if ( ! my_woocommerce_plugin_is_woocommerce_active() ) {
		add_action( 'admin_notices', 'my_woocommerce_plugin_admin_notice' );
		return;
	}
	*/

	// Initialize the main plugin class.
	$plugin = \MyWooCommercePlugin\Core::get_instance();
	$plugin->run();
}

// Initialize plugin after plugins are loaded.
add_action( 'plugins_loaded', 'run_my_woocommerce_plugin' );

/**
 * Declare HPOS compatibility.
 *
 * @see https://github.com/woocommerce/woocommerce/wiki/High-Performance-Order-Storage-Upgrade-Recipe-Book
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Add settings link to plugins page.
 *
 * @param array $links Plugin action links.
 * @return array Modified plugin action links.
 */
function my_woocommerce_plugin_add_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		admin_url( 'admin.php?page=my-woocommerce-plugin-settings' ),
		__( 'Settings', 'my-woocommerce-plugin' )
	);

	array_unshift( $links, $settings_link );

	return $links;
}
add_filter( 'plugin_action_links_' . MY_WOOCOMMERCE_PLUGIN_BASENAME, 'my_woocommerce_plugin_add_action_links' );

/**
 * Add plugin row meta links.
 *
 * @param array  $links Plugin row meta.
 * @param string $file  Plugin base file.
 * @return array Modified plugin row meta.
 */
function my_woocommerce_plugin_add_row_meta( $links, $file ) {
	if ( MY_WOOCOMMERCE_PLUGIN_BASENAME !== $file ) {
		return $links;
	}

	$row_meta = array(
		'docs'    => sprintf(
			'<a href="%s" target="_blank">%s</a>',
			'https://example.com/docs',
			__( 'Documentation', 'my-woocommerce-plugin' )
		),
		'support' => sprintf(
			'<a href="%s" target="_blank">%s</a>',
			'https://example.com/support',
			__( 'Support', 'my-woocommerce-plugin' )
		),
	);

	return array_merge( $links, $row_meta );
}
add_filter( 'plugin_row_meta', 'my_woocommerce_plugin_add_row_meta', 10, 2 );
