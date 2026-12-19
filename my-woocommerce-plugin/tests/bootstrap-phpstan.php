<?php
/**
 * PHPStan Bootstrap
 *
 * @package MyWooCommercePlugin
 */

// Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

// WordPress stubs for PHPStan
require_once __DIR__ . '/../phpstan/wordpress-stubs.php';

// 전역 변수 초기화
global $wpdb, $post, $wp_query;

$wpdb     = new stdClass();
$post     = new stdClass();
$wp_query = new stdClass();
