<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 */

namespace MyWooCommercePlugin;

/**
 * Fired during plugin deactivation.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 * @author     Your Name <email@example.com>
 */
class Deactivator {

	/**
	 * Plugin deactivation tasks.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		// Clear scheduled cron jobs.
		self::clear_scheduled_events();

		// Flush rewrite rules.
		flush_rewrite_rules();

		// Clear transients.
		self::clear_transients();

		// Set deactivation timestamp.
		update_option( 'my_woocommerce_plugin_deactivated', time() );
	}

	/**
	 * Clear scheduled cron events.
	 *
	 * @since    1.0.0
	 */
	private static function clear_scheduled_events() {
		wp_clear_scheduled_hook( 'my_woocommerce_plugin_daily_cleanup' );
		wp_clear_scheduled_hook( 'my_woocommerce_plugin_weekly_report' );
	}

	/**
	 * Clear plugin transients.
	 *
	 * @since    1.0.0
	 */
	private static function clear_transients() {
		global $wpdb;

		// Delete transients.
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_my_woocommerce_plugin_%'" );
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_my_woocommerce_plugin_%'" );

		// Delete site transients (multisite).
		if ( is_multisite() ) {
			$wpdb->query( "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE '_site_transient_my_woocommerce_plugin_%'" );
			$wpdb->query( "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE '_site_transient_timeout_my_woocommerce_plugin_%'" );
		}
	}
}
