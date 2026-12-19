<?php
/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 */

namespace MyWooCommercePlugin;

/**
 * Define the internationalization functionality.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 * @author     Your Name <email@example.com>
 */
class I18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'my-woocommerce-plugin',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);
	}
}
