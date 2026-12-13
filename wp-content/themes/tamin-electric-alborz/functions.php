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

/**
 * Ensure custom page templates load automatically even if the user created the page with a Persian slug
 * or forgot to pick the template in the Page Editor.
 */
function tea_auto_page_templates( $template ) {
	$map = [
		'price-list'         => 'page-price-list.php',
		'لیست-قیمت'          => 'page-price-list.php',
		'لیست-قیمت-روز'      => 'page-price-list.php',
		'proforma'           => 'page-proforma.php',
		'درخواست-پیش-فاکتور' => 'page-proforma.php',
		'agency'             => 'page-agency.php',
		'تاییدیه-نمایندگی'   => 'page-agency.php',
		'about'              => 'page-about.php',
		'درباره-ما'          => 'page-about.php',
		'contact'            => 'page-contact.php',
		'تماس-با-ما'         => 'page-contact.php',
	];

	if ( is_page() ) {
		$slug = urldecode( get_post_field( 'post_name', get_queried_object_id() ) );
		if ( isset( $map[ $slug ] ) ) {
			$located = locate_template( $map[ $slug ] );
			if ( $located ) {
				return $located;
			}
		}
	}

	// اگر برگه هنوز در پیشخوان ساخته نشده باشد (404)، بر اساس آدرس URL قالب اختصاصی را لود کن
	if ( is_404() && ! empty( $_SERVER['REQUEST_URI'] ) ) {
		$path = trim( urldecode( (string) parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) ), '/' );
		if ( isset( $map[ $path ] ) ) {
			$located = locate_template( $map[ $path ] );
			if ( $located ) {
				global $wp_query;
				$wp_query->is_404 = false;
				status_header( 200 );
				return $located;
			}
		}
	}

	return $template;
}
add_filter( 'template_include', 'tea_auto_page_templates', 99 );

/**
 * Isolate LTR cable size expressions (e.g. 5 x 1.5, 3 x 25+16) inside RTL Persian product titles
 * so numbers never flip order in BiDi rendering.
 */
function tea_format_product_title( $title ) {
	$escaped = esc_html( $title );
	return preg_replace(
		'/(\d+(?:\.\d+)?(?:\s*[x×]\s*\d+(?:\.\d+)?(?:\+\d+(?:\.\d+)?)?)+|\d+(?:\.\d+)?c-\d+v)/iu',
		'<span dir="ltr" style="unicode-bidi:isolate; display:inline-block;">$1</span>',
		$escaped
	);
}

/**
 * Fallback Site Icon (Favicon) to theme brand logo.
 */
add_filter( 'get_site_icon_url', function( $url ) {
	return $url ?: get_template_directory_uri() . '/assets/images/logo-tamin.jpg';
} );
