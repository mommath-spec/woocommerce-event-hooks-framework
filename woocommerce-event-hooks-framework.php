<?php
/**
 * Plugin Name: WooCommerce Event Hooks Framework
 * Plugin URI: https://github.com/krzysztofslonina/woocommerce-event-hooks-framework
 * Description: Event-driven mini framework for WooCommerce automations, audits, and integrations.
 * Version: 0.1.0
 * Author: Krzysztof Slonina
 * Author URI: https://github.com/krzysztofslonina
 * License: GPL-2.0-or-later
 * Text Domain: woocommerce-event-hooks-framework
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

if ( ! class_exists( '\\WEHF\\Plugin' ) ) {
	require_once __DIR__ . '/includes/class-wehf-plugin.php';
}

WEHF\Plugin::instance();
