# WooCommerce 플러그인 메인 파일 및 readme.txt 작성 가이드

> **작성일**: 2025-11-11
> **Phase**: Phase 2 - Task D
> **목적**: WordPress.org 표준을 만족하는 플러그인 메인 파일, uninstall.php, readme.txt, 메인 클래스 작성 가이드

---

## 📋 목차

1. [메인 플러그인 파일 (my-woocommerce-plugin.php)](#1-메인-플러그인-파일)
2. [플러그인 제거 스크립트 (uninstall.php)](#2-플러그인-제거-스크립트)
3. [WordPress.org readme.txt](#3-wordpressorg-readmetxt)
4. [메인 클래스 (includes/class-core.php)](#4-메인-클래스)
5. [작성 유의사항](#5-작성-유의사항)
6. [검증 체크리스트](#6-검증-체크리스트)

---

## 1. 메인 플러그인 파일

### 📁 파일 경로
```
my-woocommerce-plugin/my-woocommerce-plugin.php
```

### 📝 필수 포함 요소

1. **WordPress 플러그인 헤더** (Plugin Name, Version, Author, License 등)
2. **WooCommerce 메타데이터** (WC requires at least, WC tested up to)
3. **직접 접근 방지** (`if ( ! defined( 'ABSPATH' ) )`)
4. **WooCommerce 활성화 체크**
5. **Composer Autoloader 로드**
6. **메인 플러그인 클래스** (싱글톤 패턴)
7. **상수 정의** (VERSION, PATH, URL)
8. **Hooks 초기화**
9. **플러그인 초기화 함수**

### 🔧 완전한 코드

```php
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

	// Check WooCommerce.
	if ( ! my_woocommerce_plugin_is_woocommerce_active() ) {
		deactivate_plugins( MY_WOOCOMMERCE_PLUGIN_BASENAME );
		wp_die(
			wp_kses_post(
				sprintf(
					/* translators: %s: WooCommerce plugin link */
					__( '<strong>My WooCommerce Plugin</strong> requires <a href="%s" target="_blank">WooCommerce</a> version 7.0 or higher to be installed and activated.', 'my-woocommerce-plugin' ),
					'https://wordpress.org/plugins/woocommerce/'
				)
			)
		);
	}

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

	// Check WooCommerce.
	if ( ! my_woocommerce_plugin_is_woocommerce_active() ) {
		add_action( 'admin_notices', 'my_woocommerce_plugin_admin_notice' );
		return;
	}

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
```

---

## 2. 플러그인 제거 스크립트

### 📁 파일 경로
```
my-woocommerce-plugin/uninstall.php
```

### 📝 필수 포함 요소

1. **직접 접근 방지**
2. **WordPress 확인** (WP_UNINSTALL_PLUGIN)
3. **플러그인 데이터 완전 제거**
4. **커스텀 테이블 삭제** (필요시)
5. **옵션 삭제**
6. **메타 데이터 정리**

### 🔧 완전한 코드

```php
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
```

---

## 3. WordPress.org readme.txt

### 📁 파일 경로
```
my-woocommerce-plugin/readme.txt
```

### 📝 필수 섹션

1. **헤더** (플러그인 이름, Contributors, Requires, Requires PHP, Tested up to, Stable tag, License, License URI)
2. **Description** (플러그인 설명, 주요 기능)
3. **Installation** (설치 방법, 단계별 지침)
4. **Frequently Asked Questions** (FAQ, 최소 2개)
5. **Screenshots** (선택, 스크린샷 설명)
6. **Changelog** (변경 이력, 버전별)
7. **Upgrade Notice** (업그레이드 알림, 버전별)

### 🔧 완전한 readme.txt

```
=== My WooCommerce Plugin ===
Contributors: yourname, contributor2
Donate link: https://example.com/donate
Tags: woocommerce, ecommerce, products, sales, custom
Requires at least: 6.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A modern WooCommerce plugin with advanced features for extending your online store.

== Description ==

My WooCommerce Plugin is a powerful extension for WooCommerce that adds advanced features to your online store. This plugin is designed to enhance the customer experience and provide store owners with more control over their products and sales.

= Key Features =

* **Advanced Product Management**: Easily manage complex product variations and attributes
* **Custom Product Fields**: Add custom fields to products for additional information
* **Enhanced Search**: Improved product search functionality with filters
* **Sales Analytics**: Comprehensive sales reports and analytics dashboard
* **Bulk Operations**: Perform bulk actions on products and orders
* **Custom Pricing Rules**: Create dynamic pricing rules based on various conditions
* **Multi-language Support**: Fully translatable and RTL ready
* **HPOS Compatible**: Fully compatible with WooCommerce High-Performance Order Storage

= Why Choose This Plugin? =

* **Easy to Use**: Intuitive interface that integrates seamlessly with WooCommerce
* **Performance Optimized**: Minimal impact on site performance
* **Regular Updates**: Continuous improvements and new features
* **Excellent Support**: Dedicated support team to help you
* **Well Documented**: Comprehensive documentation and tutorials

= Requirements =

* WordPress 6.0 or higher
* WooCommerce 7.0 or higher
* PHP 7.4 or higher

= Documentation =

For detailed documentation, please visit [our documentation site](https://example.com/docs).

= Support =

If you need help, please visit our [support forum](https://example.com/support).

== Installation ==

= Automatic Installation =

1. Log in to your WordPress dashboard
2. Navigate to Plugins > Add New
3. Search for "My WooCommerce Plugin"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Download the plugin zip file
2. Log in to your WordPress dashboard
3. Navigate to Plugins > Add New > Upload Plugin
4. Choose the downloaded zip file and click "Install Now"
5. Click "Activate Plugin"

= After Activation =

1. Navigate to WooCommerce > Settings > My Plugin
2. Configure your plugin settings
3. Click "Save Changes"

= First Steps =

1. **Configure General Settings**: Set up your basic plugin options
2. **Enable Features**: Activate the features you want to use
3. **Test Functionality**: Test the plugin with a few products
4. **Customize**: Adjust settings to match your store's needs

== Frequently Asked Questions ==

= Is this plugin compatible with my theme? =

Yes, My WooCommerce Plugin is designed to work with any properly coded WordPress theme. It uses WooCommerce templates and hooks, ensuring maximum compatibility.

= Do I need WooCommerce to use this plugin? =

Yes, this plugin is an extension for WooCommerce and requires WooCommerce to be installed and activated.

= Will this plugin slow down my site? =

No, the plugin is optimized for performance and has minimal impact on page load times. We use efficient code and database queries.

= Is the plugin compatible with HPOS (High-Performance Order Storage)? =

Yes, the plugin is fully compatible with WooCommerce's High-Performance Order Storage (HPOS) feature.

= Can I use this plugin on a multisite installation? =

Yes, the plugin is multisite compatible. You can activate it network-wide or on individual sites.

= How do I get support? =

You can get support through:
* [Support Forum](https://example.com/support)
* [Documentation](https://example.com/docs)
* Email: support@example.com

= Can I translate the plugin? =

Yes, the plugin is fully translatable. Translation files are located in the /languages directory. You can use tools like Poedit or Loco Translate.

= Does the plugin work with PHP 8.0+? =

Yes, the plugin is tested and compatible with PHP 7.4, 8.0, 8.1, and 8.2.

= How do I report a bug? =

Please report bugs through our [GitHub repository](https://github.com/yourname/my-woocommerce-plugin/issues) or contact our support team.

= Can I customize the plugin? =

Yes, the plugin provides numerous hooks and filters for developers to extend and customize functionality. Check our developer documentation for details.

== Screenshots ==

1. Settings page - Configure your plugin options
2. Product management interface - Manage products with enhanced features
3. Analytics dashboard - View comprehensive sales reports
4. Bulk operations - Perform actions on multiple products
5. Custom pricing rules - Create dynamic pricing conditions

== Changelog ==

= 1.0.0 - 2025-11-11 =
* Initial release
* Added advanced product management features
* Added custom product fields
* Added enhanced search functionality
* Added sales analytics dashboard
* Added bulk operations support
* Added custom pricing rules engine
* Added multi-language support
* Added HPOS compatibility
* Added comprehensive documentation

== Upgrade Notice ==

= 1.0.0 =
Initial release. Install to get all the amazing features!

== Additional Information ==

= Privacy Policy =

This plugin does not collect or store any personal data. All data is stored locally in your WordPress database.

= Credits =

* Developed by [Your Name](https://example.com)
* Icons by [Font Awesome](https://fontawesome.com)

= Translations =

* English - Default
* Contributions welcome for other languages

== Development ==

* [GitHub Repository](https://github.com/yourname/my-woocommerce-plugin)
* [Report Issues](https://github.com/yourname/my-woocommerce-plugin/issues)
* [Contribute](https://github.com/yourname/my-woocommerce-plugin/pulls)
```

---

## 4. 메인 클래스

### 📁 파일 경로
```
my-woocommerce-plugin/includes/class-core.php
```

### 📝 필수 포함 요소

1. **싱글톤 패턴**
2. **상수 정의**
3. **Hooks 초기화**
4. **텍스트 도메인 로드**
5. **초기화 메서드**

### 🔧 완전한 코드

```php
<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 */

namespace MyWooCommercePlugin;

/**
 * The core plugin class.
 *
 * @since      1.0.0
 * @package    MyWooCommercePlugin
 * @subpackage MyWooCommercePlugin/includes
 * @author     Your Name <email@example.com>
 */
class Core {

	/**
	 * The single instance of the class.
	 *
	 * @since 1.0.0
	 * @var Core|null
	 */
	protected static $instance = null;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * Main Core Instance.
	 *
	 * Ensures only one instance of Core is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 * @static
	 * @return Core - Main instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	protected function __construct() {
		if ( defined( 'MY_WOOCOMMERCE_PLUGIN_VERSION' ) ) {
			$this->version = MY_WOOCOMMERCE_PLUGIN_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'my-woocommerce-plugin';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_woocommerce_hooks();
	}

	/**
	 * Prevent cloning of the instance.
	 *
	 * @since 1.0.0
	 */
	private function __clone() {
		// Singleton pattern: prevent cloning.
	}

	/**
	 * Prevent unserializing of the instance.
	 *
	 * @since 1.0.0
	 */
	public function __wakeup() {
		// Singleton pattern: prevent unserialization.
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Loader: Orchestrates the hooks of the plugin.
	 * - I18n: Defines internationalization functionality.
	 * - Admin: Defines all hooks for the admin area.
	 * - Public_Hooks: Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'admin/class-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once MY_WOOCOMMERCE_PLUGIN_PATH . 'public/class-public.php';

		$this->loader = new Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the I18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new I18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new Admin( $this->get_plugin_name(), $this->get_version() );

		// Enqueue styles and scripts.
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		// Add admin menu.
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );

		// Register settings.
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
		$plugin_public = new PublicHooks( $this->get_plugin_name(), $this->get_version() );

		// Enqueue styles and scripts.
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
	}

	/**
	 * Register all of the hooks related to WooCommerce functionality.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_woocommerce_hooks() {
		// Example: Add custom product field.
		$this->loader->add_action( 'woocommerce_product_options_general_product_data', $this, 'add_custom_product_field' );
		$this->loader->add_action( 'woocommerce_process_product_meta', $this, 'save_custom_product_field' );

		// Example: Modify product price.
		// $this->loader->add_filter( 'woocommerce_get_price_html', $this, 'modify_price_html', 10, 2 );
	}

	/**
	 * Add custom product field to admin.
	 *
	 * @since    1.0.0
	 */
	public function add_custom_product_field() {
		global $post;

		echo '<div class="options_group">';

		woocommerce_wp_text_input(
			array(
				'id'          => '_my_custom_field',
				'label'       => __( 'My Custom Field', 'my-woocommerce-plugin' ),
				'placeholder' => __( 'Enter custom value', 'my-woocommerce-plugin' ),
				'desc_tip'    => true,
				'description' => __( 'This is a custom field description.', 'my-woocommerce-plugin' ),
				'value'       => get_post_meta( $post->ID, '_my_custom_field', true ),
			)
		);

		echo '</div>';
	}

	/**
	 * Save custom product field.
	 *
	 * @since    1.0.0
	 * @param    int $post_id    The product ID.
	 */
	public function save_custom_product_field( $post_id ) {
		$custom_field = isset( $_POST['_my_custom_field'] ) ? sanitize_text_field( wp_unslash( $_POST['_my_custom_field'] ) ) : '';
		update_post_meta( $post_id, '_my_custom_field', $custom_field );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}
```

---

## 5. 작성 유의사항

### 5.1 WordPress 플러그인 헤더

**필수 항목**:
- `Plugin Name`: 플러그인 이름
- `Version`: 버전 번호 (SemVer 준수)
- `Author`: 작성자 이름
- `License`: 라이센스 (GPL-2.0+ 권장)
- `Text Domain`: 번역 도메인 (플러그인 슬러그와 동일)

**권장 항목**:
- `Plugin URI`: 플러그인 홈페이지
- `Description`: 간단한 설명
- `Author URI`: 작성자 웹사이트
- `Domain Path`: 번역 파일 경로
- `Requires at least`: 최소 WordPress 버전
- `Requires PHP`: 최소 PHP 버전
- `WC requires at least`: 최소 WooCommerce 버전
- `WC tested up to`: 테스트된 WooCommerce 버전

### 5.2 WooCommerce 메타데이터

```php
/**
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 */
```

**중요**: WooCommerce 플러그인은 반드시 이 메타데이터를 포함해야 합니다.

### 5.3 직접 접근 방지

```php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
```

**모든 PHP 파일**에 포함해야 합니다.

### 5.4 PSR-4 네임스페이스

```php
namespace MyWooCommercePlugin;
```

**규칙**:
- 네임스페이스는 플러그인 이름 기반
- 파일 구조와 일치해야 함
- Composer autoload 설정과 일치

### 5.5 주석 및 문서화

**DocBlock 스타일**:
```php
/**
 * Short description.
 *
 * Long description (if needed).
 *
 * @since      1.0.0
 * @param      string $param_name Parameter description.
 * @return     bool   Return value description.
 */
```

**필수 태그**:
- `@since`: 추가된 버전
- `@param`: 매개변수 설명
- `@return`: 반환값 설명
- `@package`: 패키지 이름
- `@subpackage`: 서브패키지 이름

### 5.6 다국어 지원

```php
__( 'Translatable text', 'my-woocommerce-plugin' );
_e( 'Translatable text', 'my-woocommerce-plugin' );
esc_html__( 'Translatable text', 'my-woocommerce-plugin' );
esc_html_e( 'Translatable text', 'my-woocommerce-plugin' );
```

**규칙**:
- 모든 사용자 대면 텍스트는 번역 가능해야 함
- `Text Domain`과 동일한 도메인 사용
- 번역 함수 사용 시 escape 함수와 함께 사용

### 5.7 HPOS 호환성

```php
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);
```

**WooCommerce 7.0+**의 High-Performance Order Storage (HPOS) 호환성을 선언해야 합니다.

---

## 6. 검증 체크리스트

### 6.1 플러그인 헤더 유효성

- [ ] Plugin Name 존재
- [ ] Version 존재 및 SemVer 준수
- [ ] Author 존재
- [ ] License 존재 (GPL-2.0+ 권장)
- [ ] Text Domain 존재 및 플러그인 슬러그와 일치
- [ ] WC requires at least 존재
- [ ] WC tested up to 존재
- [ ] Requires PHP 존재 (7.4+)

### 6.2 readme.txt WordPress.org 표준 준수

- [ ] 헤더 섹션 완성
- [ ] Description 섹션 존재
- [ ] Installation 섹션 존재
- [ ] FAQ 섹션 존재 (최소 2개)
- [ ] Changelog 섹션 존재
- [ ] Upgrade Notice 섹션 존재
- [ ] Tags 적절히 설정 (최대 5개)
- [ ] License 명시

### 6.3 uninstall.php 데이터 정리 로직

- [ ] WP_UNINSTALL_PLUGIN 체크
- [ ] 직접 접근 방지
- [ ] 옵션 삭제 로직
- [ ] 메타 데이터 삭제 로직
- [ ] 커스텀 테이블 삭제 (필요시)
- [ ] Transients 삭제
- [ ] Cron jobs 정리
- [ ] 업로드 파일 삭제 (필요시)
- [ ] Multisite 지원

### 6.4 클래스 구조 명확성

- [ ] 싱글톤 패턴 사용
- [ ] 네임스페이스 사용
- [ ] PSR-4 준수
- [ ] DocBlock 주석 완성
- [ ] 접근 제어자 명시 (public, protected, private)
- [ ] __clone, __wakeup 방지 (싱글톤)

### 6.5 주석 및 문서화 완성도

- [ ] 모든 클래스에 DocBlock
- [ ] 모든 메서드에 DocBlock
- [ ] @since 태그 포함
- [ ] @param 태그 포함 (매개변수 있는 경우)
- [ ] @return 태그 포함 (반환값 있는 경우)
- [ ] 인라인 주석 적절히 사용

### 6.6 보안 체크

- [ ] 직접 접근 방지 (`ABSPATH`)
- [ ] Nonce 검증 (폼 제출 시)
- [ ] 데이터 Sanitization
- [ ] 데이터 Escaping
- [ ] 권한 체크 (capability check)
- [ ] SQL Injection 방지 (Prepared Statements)

### 6.7 성능 체크

- [ ] 불필요한 쿼리 최소화
- [ ] Transients 활용
- [ ] Autoload 옵션 최소화
- [ ] 조건부 로딩 (필요한 경우만)
- [ ] 캐싱 활용

### 6.8 WordPress 코딩 표준 준수

- [ ] WordPress Coding Standards 준수
- [ ] PHP CodeSniffer 통과
- [ ] PHPCS ruleset: WordPress, WordPress-Extra, WordPress-Docs
- [ ] 변수명 snake_case
- [ ] 함수명 snake_case
- [ ] 클래스명 PascalCase
- [ ] 상수명 UPPERCASE

### 6.9 WooCommerce 호환성

- [ ] WooCommerce 활성화 체크
- [ ] WooCommerce 버전 체크
- [ ] HPOS 호환성 선언
- [ ] WooCommerce hooks 사용
- [ ] WooCommerce templates 재정의 (필요시)

### 6.10 테스트

- [ ] 플러그인 활성화 테스트
- [ ] 플러그인 비활성화 테스트
- [ ] 플러그인 삭제 테스트 (uninstall.php)
- [ ] WooCommerce 없이 활성화 시 알림 확인
- [ ] PHP 7.4, 8.0, 8.1, 8.2 테스트
- [ ] WordPress 최신 버전 테스트
- [ ] WooCommerce 최신 버전 테스트
- [ ] Multisite 테스트 (필요시)

---

## 📚 추가 리소스

### WordPress.org Plugin Handbook
- [Plugin Handbook](https://developer.wordpress.org/plugins/)
- [Plugin Header Requirements](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/)
- [readme.txt Standard](https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/)

### WooCommerce Documentation
- [WooCommerce Developer Documentation](https://woocommerce.com/document/create-a-plugin/)
- [HPOS Compatibility](https://github.com/woocommerce/woocommerce/wiki/High-Performance-Order-Storage-Upgrade-Recipe-Book)
- [WooCommerce Coding Standards](https://github.com/woocommerce/woocommerce/wiki/Coding-Standards)

### WordPress Coding Standards
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- [Inline Documentation Standards](https://developer.wordpress.org/coding-standards/inline-documentation-standards/)

### Tools
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards)
- [Plugin Check Plugin](https://wordpress.org/plugins/plugin-check/)

---

## 🎯 다음 단계

1. **파일 생성**: 위 코드를 사용하여 실제 파일 생성
2. **Composer 설정**: PSR-4 autoload 설정
3. **지원 클래스 작성**: Loader, I18n, Admin, Public, Activator, Deactivator
4. **WordPress Coding Standards 검증**: PHPCS 실행
5. **테스트**: 로컬 환경에서 플러그인 테스트

---

**작성자**: Claude Code Agent
**작성일**: 2025-11-11
**버전**: 1.0.0
**상태**: ✅ 완료
