<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 */

namespace MyWooCommercePlugin;

/**
 * Fired during plugin activation.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 * @author     Your Name <email@example.com>
 */
class Activator {

	/**
	 * Plugin activation tasks.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		// Create custom database tables.
		self::create_tables();

		// Set default options.
		self::set_default_options();

		// Create custom capabilities.
		self::add_capabilities();

		// Schedule cron jobs.
		self::schedule_events();

		// Flush rewrite rules.
		flush_rewrite_rules();

		// Set activation timestamp.
		update_option( 'my_woocommerce_plugin_activated', time() );
		update_option( 'my_woocommerce_plugin_version', MY_WOOCOMMERCE_PLUGIN_VERSION );
	}

	/**
	 * Create custom database tables.
	 *
	 * @since    1.0.0
	 */
	private static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Custom data table.
		$table_name = $wpdb->prefix . 'my_woocommerce_plugin_data';

		$sql = "CREATE TABLE IF NOT EXISTS $table_name (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL,
			product_id bigint(20) unsigned NOT NULL,
			data_key varchar(255) NOT NULL,
			data_value longtext,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY product_id (product_id),
			KEY data_key (data_key)
		) $charset_collate;";

		// Logs table.
		$logs_table_name = $wpdb->prefix . 'my_woocommerce_plugin_logs';

		$logs_sql = "CREATE TABLE IF NOT EXISTS $logs_table_name (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			level varchar(20) NOT NULL,
			message text NOT NULL,
			context longtext,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY level (level),
			KEY created_at (created_at)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		dbDelta( $logs_sql );
	}

	/**
	 * Set default plugin options.
	 *
	 * @since    1.0.0
	 */
	private static function set_default_options() {
		$default_options = array(
			'my_woocommerce_plugin_enable_features'  => '1',
			'my_woocommerce_plugin_debug_mode'       => '0',
			'my_woocommerce_plugin_cache_enabled'    => '1',
			'my_woocommerce_plugin_cache_duration'   => '3600',
		);

		foreach ( $default_options as $option_name => $option_value ) {
			if ( false === get_option( $option_name ) ) {
				add_option( $option_name, $option_value );
			}
		}
	}

	/**
	 * Add custom capabilities to roles.
	 *
	 * @since    1.0.0
	 */
	private static function add_capabilities() {
		// Get administrator role.
		$admin_role = get_role( 'administrator' );
		if ( null !== $admin_role ) {
			$admin_role->add_cap( 'manage_my_woocommerce_plugin' );
		}

		// Get shop_manager role.
		$shop_manager_role = get_role( 'shop_manager' );
		if ( null !== $shop_manager_role ) {
			$shop_manager_role->add_cap( 'manage_my_woocommerce_plugin' );
		}
	}

	/**
	 * Schedule cron events.
	 *
	 * @since    1.0.0
	 */
	private static function schedule_events() {
		// Schedule daily cleanup.
		if ( ! wp_next_scheduled( 'my_woocommerce_plugin_daily_cleanup' ) ) {
			wp_schedule_event( time(), 'daily', 'my_woocommerce_plugin_daily_cleanup' );
		}

		// Schedule weekly report.
		if ( ! wp_next_scheduled( 'my_woocommerce_plugin_weekly_report' ) ) {
			wp_schedule_event( time(), 'weekly', 'my_woocommerce_plugin_weekly_report' );
		}
	}
}
