<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * This file may be updated more in future version of the boilerplate; however, this is the
 * general skeleton and outline for how the file should work.
 *
 * For more information, see the following discussion:
 * https://github.com/tommcfarlin/WordPress-Plugin-Boilerplate/pull/123#issuecomment-28541913
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete plugin options.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function my_woocommerce_plugin_delete_options() {
	global $wpdb;

	// Single site.
	if ( ! is_multisite() ) {
		// Delete plugin options.
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE 'my_woocommerce_plugin_%'" );

		// Delete plugin user meta.
		$wpdb->query( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'my_woocommerce_plugin_%'" );

		// Delete plugin post meta.
		$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_my_woocommerce_plugin_%'" );

		// Delete plugin term meta.
		$wpdb->query( "DELETE FROM {$wpdb->termmeta} WHERE meta_key LIKE 'my_woocommerce_plugin_%'" );
	} else {
		// Multisite: delete for all sites.
		$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( $blog_id );

			// Delete plugin options.
			$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE 'my_woocommerce_plugin_%'" );

			// Delete plugin user meta.
			$wpdb->query( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'my_woocommerce_plugin_%'" );

			// Delete plugin post meta.
			$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_my_woocommerce_plugin_%'" );

			// Delete plugin term meta.
			$wpdb->query( "DELETE FROM {$wpdb->termmeta} WHERE meta_key LIKE 'my_woocommerce_plugin_%'" );

			restore_current_blog();
		}

		// Delete network-wide options.
		$wpdb->query( "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE 'my_woocommerce_plugin_%'" );
	}
}

/**
 * Delete custom database tables.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function my_woocommerce_plugin_delete_tables() {
	global $wpdb;

	// Define custom table names.
	$tables = array(
		$wpdb->prefix . 'my_woocommerce_plugin_data',
		$wpdb->prefix . 'my_woocommerce_plugin_logs',
	);

	// Drop each table.
	foreach ( $tables as $table ) {
		$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}

/**
 * Delete transients.
 *
 * @global wpdb $wpdb WordPress database abstraction object.
 */
function my_woocommerce_plugin_delete_transients() {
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

/**
 * Delete user roles and capabilities.
 */
function my_woocommerce_plugin_delete_roles() {
	// Remove custom role (if any).
	remove_role( 'my_woocommerce_plugin_custom_role' );

	// Remove capabilities from existing roles.
	$roles = array( 'administrator', 'shop_manager' );

	foreach ( $roles as $role_name ) {
		$role = get_role( $role_name );

		if ( null !== $role ) {
			$role->remove_cap( 'manage_my_woocommerce_plugin' );
		}
	}
}

/**
 * Delete plugin files (uploads, logs, etc.).
 */
function my_woocommerce_plugin_delete_files() {
	$upload_dir = wp_upload_dir();
	$plugin_dir = $upload_dir['basedir'] . '/my-woocommerce-plugin';

	// Delete plugin upload directory.
	if ( is_dir( $plugin_dir ) ) {
		my_woocommerce_plugin_delete_directory( $plugin_dir );
	}
}

/**
 * Recursively delete a directory.
 *
 * @param string $dir Directory path.
 */
function my_woocommerce_plugin_delete_directory( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return;
	}

	$files = array_diff( scandir( $dir ), array( '.', '..' ) );

	foreach ( $files as $file ) {
		$path = $dir . '/' . $file;

		if ( is_dir( $path ) ) {
			my_woocommerce_plugin_delete_directory( $path );
		} else {
			unlink( $path );
		}
	}

	rmdir( $dir );
}

/**
 * Clear scheduled cron jobs.
 */
function my_woocommerce_plugin_clear_scheduled_hooks() {
	// Clear scheduled hooks.
	wp_clear_scheduled_hook( 'my_woocommerce_plugin_daily_cleanup' );
	wp_clear_scheduled_hook( 'my_woocommerce_plugin_weekly_report' );
}

// Execute uninstall tasks.
my_woocommerce_plugin_delete_options();
my_woocommerce_plugin_delete_tables();
my_woocommerce_plugin_delete_transients();
my_woocommerce_plugin_delete_roles();
my_woocommerce_plugin_delete_files();
my_woocommerce_plugin_clear_scheduled_hooks();

// Flush rewrite rules.
flush_rewrite_rules();
