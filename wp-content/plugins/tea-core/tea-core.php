<?php
/**
 * Plugin Name: هسته اختصاصی تأمین الکتریک البرز (TEA Core)
 * Description: مدیریت کاتالوگ محصولات سیم و کابل، دیتاشیت، موتور محاسبه روزانه لیست قیمت با درصد، و فرم درخواست پیش‌فاکتور با ارسال ایمیل.
 * Version: 1.0.0
 * Author: Tamin Electric Alborz
 * Text Domain: tea-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TEA_CORE_VERSION', '1.0.0' );
define( 'TEA_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'TEA_CORE_URL', plugin_dir_url( __FILE__ ) );

// گیرندگان ایمیل درخواست پیش‌فاکتور
define( 'TEA_PROFORMA_RECIPIENTS', [
	'asanbargh369@gmail.com',
	'arman.m138215@gmail.com',
] );

require_once TEA_CORE_PATH . 'includes/class-products.php';
require_once TEA_CORE_PATH . 'includes/class-price-list.php';
require_once TEA_CORE_PATH . 'includes/class-proforma.php';
require_once TEA_CORE_PATH . 'includes/class-admin-clean.php';
require_once TEA_CORE_PATH . 'includes/class-catalog-seeder.php';

/**
 * Initialize plugin modules.
 */
function tea_core_init() {
	TEA_Products::init();
	TEA_Price_List::init();
	TEA_Proforma::init();
	TEA_Admin_Clean::init();
	TEA_Catalog_Seeder::init();
}
add_action( 'plugins_loaded', 'tea_core_init' );

/**
 * Activation hook: seed default base prices and flush rewrite rules.
 */
function tea_core_activate() {
	TEA_Products::register_post_types();
	TEA_Price_List::seed_default_prices();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'tea_core_activate' );

/**
 * Deactivation hook.
 */
function tea_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'tea_core_deactivate' );
