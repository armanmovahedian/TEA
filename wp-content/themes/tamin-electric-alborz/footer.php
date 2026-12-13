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

			<!-- دکمه‌های مسیریابی نشان، بلد و گوگل مپ با فایل‌های اصلی لوگو -->
			<?php $img_uri = get_template_directory_uri() . '/assets/images/'; ?>
			<div class="grid grid-cols-3 gap-2.5 pt-1">
				<a href="<?php echo esc_url( $neshan_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<img src="<?php echo esc_url( $img_uri . 'icon-neshan.ico' ); ?>" alt="نشان" class="w-7 h-7 object-contain">
					<span class="text-[11px] font-bold">مسیریابی با نشان</span>
				</a>
				<a href="<?php echo esc_url( $balad_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<img src="<?php echo esc_url( $img_uri . 'icon-balad.svg' ); ?>" alt="بلد" class="w-7 h-7 object-contain">
					<span class="text-[11px] font-bold">مسیریابی با بلد</span>
				</a>
				<a href="<?php echo esc_url( $gmaps_url ); ?>" target="_blank" rel="noopener"
				   class="bg-white hover:bg-slate-100 text-slate-900 rounded-xl p-2.5 text-center transition shadow-sm flex flex-col items-center gap-1.5">
					<img src="<?php echo esc_url( $img_uri . 'icon-gmaps.svg' ); ?>" alt="گوگل مپ" class="w-7 h-7 object-contain">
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
				<div class="flex flex-col items-end gap-1" dir="ltr">
					<a href="tel:02133113024" class="text-white font-bold hover:text-rose-300 transition">021-33113024</a>
					<a href="tel:02133113027" class="text-white font-bold hover:text-rose-300 transition">021-33113027</a>
					<a href="tel:02182803552" class="text-white font-bold hover:text-rose-300 transition">021-82803552 (داخلی ۱)</a>
				</div>
			</div>
			<div class="flex justify-between gap-3">
				<span class="text-slate-400">واتساپ و بله:</span>
				<a href="tel:09107033357" class="text-white font-bold hover:text-rose-300 transition" dir="ltr">09107033357</a>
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
				<a href="https://wa.me/989107033357" target="_blank" rel="noopener" class="bg-white p-1.5 rounded-lg hover:scale-105 transition" aria-label="واتساپ">
					<img src="<?php echo esc_url( $img_uri . 'icon-whatsapp.svg' ); ?>" alt="واتساپ" class="w-5 h-5 object-contain">
				</a>
				<a href="https://t.me/+989107033357" target="_blank" rel="noopener" class="bg-white p-1.5 rounded-lg hover:scale-105 transition" aria-label="تلگرام">
					<img src="<?php echo esc_url( $img_uri . 'icon-telegram.svg' ); ?>" alt="تلگرام" class="w-5 h-5 object-contain">
				</a>
				<a href="https://ble.ir/09107033357" target="_blank" rel="noopener" class="bg-white p-1.5 rounded-lg hover:scale-105 transition" aria-label="بله">
					<img src="<?php echo esc_url( $img_uri . 'icon-bale.svg' ); ?>" alt="بله" class="w-5 h-5 object-contain">
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
