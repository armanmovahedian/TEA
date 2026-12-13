<?php
/**
 * Theme Header
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-800 antialiased' ); ?>>
<?php wp_body_open(); ?>

<!-- نوار اطلاعات بالای سایت -->
<div class="bg-slate-900 text-slate-200 text-xs py-2 border-b border-slate-800 no-print">
	<div class="tea-container flex flex-wrap items-center justify-between gap-2">
		<div class="flex items-center gap-4">
			<span>نمایندگی رسمی فروش سیم و کابل خراسان (افشارنژاد)</span>
			<span class="hidden sm:inline text-slate-500">|</span>
			<span class="hidden sm:inline">شماره ثبت: ۵۹۱۲۴۷</span>
		</div>
		<div class="flex items-center gap-4">
			<a href="tel:02133113024" class="hover:text-white transition" dir="ltr">021-33113024</a>
			<span class="hidden sm:inline text-slate-600">|</span>
			<a href="tel:09126095968" class="hidden sm:inline hover:text-white transition" dir="ltr">09126095968</a>
			<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="text-rose-300 hover:text-white font-semibold transition">
				مشاهده لیست قیمت روز
			</a>
		</div>
	</div>
</div>

<!-- هدر اصلی -->
<header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-40 shadow-sm no-print">
	<div class="tea-container flex items-center justify-between h-20">
		<!-- لوگو و نام برند -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 group">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>"
				 alt="تأمین الکتریک البرز"
				 class="w-12 h-12 rounded-full object-cover border border-slate-200 shadow-sm">
			<div>
				<div class="font-extrabold text-base sm:text-lg text-slate-900 group-hover:text-brand-700 transition">تأمین الکتریک البرز</div>
				<div class="text-xs text-slate-500">نمایندگی سیم و کابل خراسان افشارنژاد</div>
			</div>
		</a>

		<!-- منوی دسکتاپ -->
		<nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-700">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-brand-700 transition">صفحه اصلی</a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="hover:text-brand-700 transition">محصولات</a>
			<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="text-brand-700 font-bold hover:text-brand-800 transition">لیست قیمت روز</a>
			<a href="<?php echo esc_url( tea_page_url( 'agency' ) ); ?>" class="hover:text-brand-700 transition">تاییدیه نمایندگی</a>
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>" class="hover:text-brand-700 transition">بلاگ و راهنما</a>
			<a href="<?php echo esc_url( tea_page_url( 'about' ) ); ?>" class="hover:text-brand-700 transition">درباره ما</a>
			<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>" class="hover:text-brand-700 transition">تماس با ما</a>
		</nav>

		<!-- دکمه اقدام و منوی موبایل -->
		<div class="flex items-center gap-3">
			<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
			   class="bg-brand-700 hover:bg-brand-800 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm transition">
				درخواست پیش‌فاکتور
			</a>
			<button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
					class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700" aria-label="منو">
				☰
			</button>
		</div>
	</div>

	<!-- منوی موبایل -->
	<div id="mobile-nav" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block py-1.5">صفحه اصلی</a>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="block py-1.5">محصولات</a>
		<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="block py-1.5 font-bold text-brand-700">لیست قیمت روز</a>
		<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>" class="block py-1.5">درخواست پیش‌فاکتور</a>
		<a href="<?php echo esc_url( tea_page_url( 'agency' ) ); ?>" class="block py-1.5">تاییدیه نمایندگی</a>
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>" class="block py-1.5">بلاگ و راهنما</a>
		<a href="<?php echo esc_url( tea_page_url( 'about' ) ); ?>" class="block py-1.5">درباره ما</a>
		<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>" class="block py-1.5">تماس با ما</a>
	</div>
</header>
