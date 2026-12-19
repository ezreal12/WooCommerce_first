<?php
/**
 * PHPStan WordPress 상수 스텁
 *
 * @package MyWooCommercePlugin
 */

// WordPress 상수
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/var/www/html/' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', true );
}

// WooCommerce 상수
if ( ! defined( 'WC_ABSPATH' ) ) {
	define( 'WC_ABSPATH', ABSPATH . 'wp-content/plugins/woocommerce/' );
}

// 플러그인 상수
if ( ! defined( 'MY_WC_PLUGIN_FILE' ) ) {
	define( 'MY_WC_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'MY_WC_PLUGIN_DIR' ) ) {
	define( 'MY_WC_PLUGIN_DIR', __DIR__ );
}

if ( ! defined( 'MY_WC_PLUGIN_VERSION' ) ) {
	define( 'MY_WC_PLUGIN_VERSION', '1.0.0' );
}
