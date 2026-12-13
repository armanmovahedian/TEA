<?php
/**
 * Theme Footer (Inspired by Khorasan Electric with Balad, Neshan, Google Maps & Full Contact Card)
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$map_query   = urlencode( 'تهران لاله زار شمالی چهارراه تقوی کوچه مهنا پلاک 2' );
$balad_url   = 'https://balad.ir/search?query=' . $map_query;
$neshan_url  = 'https://neshan.org/maps/search/' . $map_query;
$gmaps_url   = 'https://www.google.com/maps/search/?api=1&query=' . $map_query;
?>
<footer class="bg-slate-900 text-slate-300 mt-16 border-t-4 border-brand-700 rounded-t-3xl no-print">
	<div class="tea-container py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
		<!-- ستون برند و مسیریابی -->
		<div class="lg:col-span-4 space-y-5">
			<div class="flex items-center gap-3">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>"
					 alt="تأمین الکتریک البرز" class="w-14 h-14 rounded-full bg-white p-0.5 object-cover">
				<div>
					<h3 class="text-white font-extrabold text-lg">تأمین الکتریک البرز</h3>
					<p class="text-xs text-slate-400">عامل فروش رسمی سیم و کابل خراسان (افشارنژاد) | ثبت: ۵۹۱۲۴۷</p>
				</div>
			</div>
			<p class="text-xs sm:text-sm leading-7 text-slate-400">
				تامین‌کننده تخصصی انواع سیم و کابل برق، کابل‌های افشان، زمینی، شیلدار، ضدحریق و مخابراتی برند معتبر افشارنژاد خراسان با ضمانت اصالت کالا و صدور پیش‌فاکتور رسمی.
			</p>

			<!-- دکمه‌های مسیریابی نشان، بلد و گوگل مپ با لوگوهای اصلی -->
			<div class="grid grid-cols-3 gap-2.5 pt-1">
				<a href="<?php echo esc_url( $neshan_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<!-- لوگوی نشان -->
					<svg class="w-7 h-7" viewBox="0 0 48 48" fill="none">
						<rect width="48" height="48" rx="12" fill="#1D63ED"/>
						<path d="M24 10C17.925 10 13 14.925 13 21C13 29.25 24 38 24 38C24 38 35 29.25 35 21C35 14.925 30.075 10 24 10Z" fill="#FFFFFF"/>
						<circle cx="24" cy="21" r="4.5" fill="#1D63ED"/>
					</svg>
					<span class="text-[11px] font-bold">مسیریابی با نشان</span>
				</a>
				<a href="<?php echo esc_url( $balad_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<!-- لوگوی بلد -->
					<svg class="w-7 h-7" viewBox="0 0 48 48" fill="none">
						<rect width="48" height="48" rx="12" fill="#2A2B72"/>
						<path d="M12 16L20 12L28 16L36 12V32L28 36L20 32L12 36V16Z" fill="#3B82F6" fill-opacity="0.35"/>
						<path d="M24 13C19.58 13 16 16.58 16 21C16 27 24 35 24 35C24 35 32 27 32 21C32 16.58 28.42 13 24 13Z" fill="#22D3EE"/>
						<circle cx="24" cy="21" r="3.5" fill="#2A2B72"/>
					</svg>
					<span class="text-[11px] font-bold">مسیریابی با بلد</span>
				</a>
				<a href="<?php echo esc_url( $gmaps_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<!-- لوگوی گوگل مپ -->
					<svg class="w-7 h-7" viewBox="0 0 48 48" fill="none">
						<path d="M24 6C16.82 6 11 11.82 11 19C11 28.75 24 42 24 42C24 42 37 28.75 37 19C37 11.82 31.18 6 24 6Z" fill="#EA4335"/>
						<path d="M24 6C16.82 6 11 11.82 11 19C11 22.1 12.1 25.4 13.8 28.5L24 19V6Z" fill="#4285F4"/>
						<path d="M13.8 28.5C17.2 34.8 24 42 24 42L29.5 24.5L13.8 28.5Z" fill="#34A853"/>
						<path d="M24 19L37 19C37 23.1 34.4 27.9 31.3 32.1L24 19Z" fill="#FBBC04"/>
						<circle cx="24" cy="19" r="5.5" fill="#FFFFFF"/>
					</svg>
					<span class="text-[11px] font-bold">گوگل مپ</span>
				</a>
			</div>
		</div>

		<!-- لینک‌های سریع -->
		<div class="lg:col-span-2 bg-slate-800/50 rounded-2xl p-5 border border-slate-800">
			<h4 class="text-white font-bold mb-4 text-sm">لینک‌های سریع</h4>
			<ul class="space-y-2.5 text-xs sm:text-sm">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition">صفحه نخست</a></li>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="hover:text-white transition">کاتالوگ محصولات</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="hover:text-white transition">لیست قیمت روز</a></li>
				<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>" class="hover:text-white transition">مقالات و بلاگ</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'about' ) ); ?>" class="hover:text-white transition">درباره ما</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>" class="hover:text-white transition">تماس با ما</a></li>
			</ul>
		</div>

		<!-- لینک‌های کاربردی -->
		<div class="lg:col-span-2 bg-slate-800/50 rounded-2xl p-5 border border-slate-800">
			<h4 class="text-white font-bold mb-4 text-sm">لینک‌های کاربردی</h4>
			<ul class="space-y-2.5 text-xs sm:text-sm">
				<li><a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>" class="hover:text-white transition">درخواست پیش‌فاکتور</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'agency' ) ); ?>" class="hover:text-white transition">تاییدیه نمایندگی</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#tea-calculator' ) ); ?>" class="hover:text-white transition">محاسبه‌گر کشش جریان</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'agency' ) ); ?>" class="hover:text-white transition">گواهینامه‌ها و استانداردها</a></li>
			</ul>
		</div>

		<!-- باکس اطلاعات تماس -->
		<div class="lg:col-span-4 bg-slate-800/70 rounded-2xl p-5 border border-slate-700/80 space-y-3 text-xs sm:text-sm">
			<h4 class="text-white font-bold text-sm border-b border-slate-700 pb-2.5">اطلاعات تماس</h4>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400 whitespace-nowrap">دفتر و فروشگاه:</span>
				<span class="text-slate-100 text-left">تهران، لاله‌زار شمالی، چهارراه تقوی، کوچه مهنا، نبش بن‌بست اول، پلاک ۲</span>
			</div>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400">تلفن تماس:</span>
				<a href="tel:02133113024" class="text-white font-bold hover:text-rose-300 transition" dir="ltr">021-33113024</a>
			</div>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400">واحد فروش (همراه):</span>
				<a href="tel:09126095968" class="text-white font-bold hover:text-rose-300 transition" dir="ltr">09126095968</a>
			</div>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400">ایمیل:</span>
				<a href="mailto:asanbargh369@gmail.com" class="text-slate-200 hover:text-white transition">asanbargh369@gmail.com</a>
			</div>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400">ساعات پاسخگویی:</span>
				<span class="text-slate-200">شنبه تا چهارشنبه ۹ تا ۱۷ | پنج‌شنبه ۹ تا ۱۳</span>
			</div>
		</div>
	</div>

	<!-- نوار کپی‌رایت و شبکه‌های اجتماعی -->
	<div class="border-t border-slate-800 py-4">
		<div class="tea-container flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
			<div>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> تأمین الکتریک البرز — تمامی حقوق محفوظ است.</div>
			<div class="flex items-center gap-3">
				<span>تأمین الکتریک البرز در شبکه‌های اجتماعی:</span>
				<a href="https://wa.me/989126095968" target="_blank" rel="noopener" class="bg-white text-emerald-600 p-1.5 rounded-lg hover:scale-105 transition" aria-label="واتساپ">
					<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
				</a>
				<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>" class="bg-white text-sky-500 p-1.5 rounded-lg hover:scale-105 transition" aria-label="تلگرام">
					<svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69z"/></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
