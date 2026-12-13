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
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>">
	<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-800 antialiased' ); ?>>
<?php wp_body_open(); ?>

<!-- نوار اطلاعات بالای سایت -->
<div class="bg-slate-900 text-slate-200 text-xs py-2.5 border-b border-slate-800 no-print">
	<div class="tea-container flex flex-col sm:flex-row flex-wrap items-center justify-center sm:justify-between gap-2 sm:gap-3 text-center sm:text-right">
		<div class="flex items-center justify-center sm:justify-start gap-3">
			<span class="font-medium text-[11px] sm:text-xs">نمایندگی رسمی فروش سیم و کابل خراسان (افشارنژاد)</span>
			<span class="hidden sm:inline text-slate-600">|</span>
			<span class="hidden sm:inline text-slate-400">شماره ثبت: ۵۹۱۲۴۷</span>
		</div>
		<div class="flex flex-wrap items-center justify-center sm:justify-end gap-2">
			<a href="tel:02133113024"
			   class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-brand-700 text-white font-bold text-xs sm:text-sm px-2.5 py-1.5 rounded-lg border border-white/15 transition cursor-pointer" dir="ltr">
				<svg class="w-3.5 h-3.5 text-rose-300" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
				<span>021-33113024</span>
			</a>
			<a href="tel:02133113027"
			   class="hidden md:inline-flex items-center gap-1.5 bg-white/10 hover:bg-brand-700 text-white font-bold text-xs sm:text-sm px-2.5 py-1.5 rounded-lg border border-white/15 transition cursor-pointer" dir="ltr">
				<svg class="w-3.5 h-3.5 text-rose-300" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
				<span>021-33113027</span>
			</a>
			<a href="tel:02182803552"
			   class="hidden xl:inline-flex items-center gap-1.5 bg-white/10 hover:bg-brand-700 text-white font-bold text-xs sm:text-sm px-2.5 py-1.5 rounded-lg border border-white/15 transition cursor-pointer" dir="ltr">
				<svg class="w-3.5 h-3.5 text-rose-300" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
				<span>021-82803552 (داخلی ۱)</span>
			</a>
			<a href="tel:09107033357"
			   class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-brand-700 text-white font-bold text-xs sm:text-sm px-2.5 py-1.5 rounded-lg border border-white/15 transition cursor-pointer" dir="ltr">
				<svg class="w-3.5 h-3.5 text-emerald-300" viewBox="0 0 24 24" fill="currentColor"><path d="M17 1.01 7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z"/></svg>
				<span>09107033357</span>
			</a>
			<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>"
			   class="hidden md:inline-flex items-center bg-brand-700/80 hover:bg-brand-600 text-white font-semibold px-3 py-1.5 rounded-lg transition">
				لیست قیمت روز
			</a>
		</div>
	</div>
</div>

<!-- هدر اصلی -->
<header class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-40 shadow-sm no-print">
	<div class="tea-container flex items-center justify-between gap-2 h-16 sm:h-20">
		<!-- لوگو و نام برند -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 sm:gap-3 group min-w-0">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>"
				 alt="تأمین الکتریک البرز"
				 class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover border border-slate-200 shadow-sm shrink-0">
			<div class="min-w-0">
				<div class="font-extrabold text-sm sm:text-lg text-slate-900 group-hover:text-brand-700 transition truncate">تأمین الکتریک البرز</div>
				<div class="text-[10px] sm:text-xs text-slate-500 leading-tight truncate">نمایندگی سیم و کابل خراسان افشارنژاد</div>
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
		<div class="flex items-center gap-2 sm:gap-3 shrink-0">
			<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
			   class="inline-flex items-center justify-center text-center whitespace-nowrap bg-brand-700 hover:bg-brand-800 text-white text-[11px] sm:text-sm font-semibold px-2.5 py-2 sm:px-4 sm:py-2.5 rounded-lg shadow-sm transition">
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
