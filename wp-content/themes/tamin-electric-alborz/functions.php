<?php
/**
 * Theme Functions — Tamin Electric Alborz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TEA_THEME_VERSION', '1.0.0' );

function tea_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ] );

	register_nav_menus( [
		'primary' => 'منوی اصلی هدر',
		'footer'  => 'منوی دسترسی سریع فوتر',
	] );
}
add_action( 'after_setup_theme', 'tea_theme_setup' );

function tea_enqueue_assets() {
	// فونت وزیرمتن برای خوانایی بالا در متون و اعداد فارسی
	wp_enqueue_style(
		'tea-vazirmatn',
		'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap',
		[],
		null
	);

	// Tailwind Play CDN برای ادیت سریع و مستقیم در فایل‌های HTML/PHP بدون نیاز به Build
	wp_enqueue_script( 'tea-tailwind', 'https://cdn.tailwindcss.com', [], null, false );
	wp_add_inline_script( 'tea-tailwind', "
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						brand: {
							50: '#fdf2f5',
							100: '#fce7ed',
							200: '#f9d0dc',
							600: '#991b47',
							700: '#7D1138',
							800: '#640D2C',
							900: '#4a0820',
						}
					},
					fontFamily: {
						sans: ['Vazirmatn', 'Tahoma', 'sans-serif'],
					}
				}
			}
		};
	" );

	wp_enqueue_style(
		'tea-custom-css',
		get_template_directory_uri() . '/assets/css/custom.css',
		[],
		TEA_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'tea_enqueue_assets' );

/**
 * Helper to get URL of a page by its slug, with clean fallback.
 */
function tea_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}
