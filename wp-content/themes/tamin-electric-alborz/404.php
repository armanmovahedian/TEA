<?php
/**
 * 404 Not Found Template
 */
get_header();
?>
<main class="tea-container py-20">
	<div class="max-w-xl mx-auto bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm text-center space-y-5">
		<div class="text-5xl font-extrabold text-brand-700">404</div>
		<h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">صفحه مورد نظر یافت نشد</h1>
		<p class="text-sm text-slate-600 leading-7">ممکن است آدرس تغییر کرده باشد یا برگه هنوز در پیشخوان ایجاد نشده باشد.</p>
		<div class="flex flex-wrap justify-center gap-3 pt-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-6 py-3 rounded-xl transition">بازگشت به صفحه اصلی</a>
			<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="border border-slate-300 hover:border-brand-700 text-slate-700 text-xs font-bold px-6 py-3 rounded-xl transition">مشاهده لیست قیمت روز</a>
		</div>
	</div>
</main>
<?php get_footer(); ?>
