<?php
/**
 * Theme Footer
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="bg-slate-900 text-slate-300 mt-16 border-t-4 border-brand-700 no-print">
	<div class="tea-container py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
		<div class="md:col-span-2 space-y-4">
			<div class="flex items-center gap-3">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>"
					 alt="تأمین الکتریک البرز" class="w-12 h-12 rounded-full bg-white p-0.5 object-cover">
				<div>
					<h3 class="text-white font-bold text-lg">تأمین الکتریک البرز</h3>
					<p class="text-xs text-slate-400">نمایندگی فروش سیم و کابل خراسان افشارنژاد | شماره ثبت: ۵۹۱۲۴۷</p>
				</div>
			</div>
			<p class="text-sm leading-7 text-slate-400 max-w-xl">
				تامین‌کننده تخصصی انواع سیم و کابل برق، کابل‌های افشان، زمینی، شیلدار و مخابراتی برند معتبر افشارنژاد خراسان با ضمانت اصالت کالا، دیتاشیت فنی کامل و ارائه پیش‌فاکتور رسمی برای پروژه‌های صنعتی و ساختمانی.
			</p>
		</div>

		<div>
			<h4 class="text-white font-bold mb-4 text-sm">دسترسی سریع</h4>
			<ul class="space-y-2.5 text-sm">
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="hover:text-white transition">کاتالوگ محصولات</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="hover:text-white transition">لیست قیمت روز افشارنژاد</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>" class="hover:text-white transition">درخواست پیش‌فاکتور</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'agency' ) ); ?>" class="hover:text-white transition">تاییدیه نمایندگی</a></li>
				<li><a href="<?php echo esc_url( tea_page_url( 'about' ) ); ?>" class="hover:text-white transition">درباره ما</a></li>
			</ul>
		</div>

		<div>
			<h4 class="text-white font-bold mb-4 text-sm">ارتباط با فروش</h4>
			<ul class="space-y-2.5 text-sm text-slate-400">
				<li>تلفن: <a href="tel:02133113024" class="text-slate-200 hover:text-white" dir="ltr">021-33113024</a></li>
				<li>همراه: <a href="tel:09126095968" class="text-slate-200 hover:text-white" dir="ltr">09126095968</a></li>
				<li>ایمیل: <a href="mailto:asanbargh369@gmail.com" class="text-slate-200 hover:text-white">asanbargh369@gmail.com</a></li>
				<li>آدرس: تهران، لاله‌زار شمالی، چهارراه تقوی، کوچه مهنا، نبش بن‌بست اول، پلاک ۲</li>
				<li>ارسال لیست خرید: <a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>" class="text-rose-300 hover:text-white underline">فرم آنلاین پیش‌فاکتور</a></li>
			</ul>
		</div>
	</div>

	<div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
		© <?php echo esc_html( date_i18n( 'Y' ) ); ?> تأمین الکتریک البرز — تمامی حقوق محفوظ است.
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
