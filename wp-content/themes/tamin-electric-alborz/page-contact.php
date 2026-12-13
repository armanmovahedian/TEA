<?php
/**
 * Template Name: تماس با ما
 */
get_header();
?>
<main class="tea-container py-10">
	<div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
		<div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
			<span class="text-xs font-bold text-brand-700">ارتباط مستقیم با واحد فروش</span>
			<h1 class="text-2xl font-extrabold text-slate-900">تماس با تأمین الکتریک البرز</h1>
			<ul class="space-y-3.5 text-sm text-slate-700 pt-2">
				<li><strong>مدیریت:</strong> میلاد صفاری</li>
				<li><strong>تلفن تماس دفتر:</strong>
					<a href="tel:02133113024" class="text-brand-700 font-bold hover:underline" dir="ltr">021-33113024</a> |
					<a href="tel:02133113027" class="text-brand-700 font-bold hover:underline" dir="ltr">021-33113027</a> |
					<a href="tel:02182803552" class="text-brand-700 font-bold hover:underline" dir="ltr">021-82803552 (داخلی ۱)</a>
				</li>
				<li><strong>واتساپ و بله (همراه):</strong> <a href="tel:09107033357" class="text-brand-700 font-bold hover:underline" dir="ltr">09107033357</a></li>
				<li><strong>ایمیل فروش:</strong> <a href="mailto:asanbargh369@gmail.com" class="text-brand-700 hover:underline">asanbargh369@gmail.com</a></li>
				<li><strong>آدرس دفتر و فروشگاه:</strong> تهران، لاله‌زار شمالی، چهارراه تقوی، کوچه مهنا، نبش بن‌بست اول، پلاک ۲</li>
				<li><strong>شماره ثبت:</strong> ۵۹۱۲۴۷</li>
				<li><strong>ساعات کاری:</strong> شنبه تا چهارشنبه ۹ تا ۱۷ | پنج‌شنبه ۹ تا ۱۳</li>
			</ul>
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="text-sm text-slate-600 leading-7 pt-2"><?php the_content(); ?></div>
			<?php endwhile; ?>
		</div>
		<div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between space-y-6">
			<div class="space-y-2">
				<h2 class="text-xl font-bold">نیاز به پیش‌فاکتور یا استعلام فوری دارید؟</h2>
				<p class="text-sm text-slate-300 leading-7">از طریق فرم آنلاین پیش‌فاکتور، لیست سایز و متراژ خود را ثبت کنید تا سریعاً برایتان ایمیل و پیگیری شود.</p>
			</div>
			<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>" class="bg-brand-700 hover:bg-brand-600 text-white font-bold text-center py-3.5 rounded-xl transition">
				ورود به فرم درخواست پیش‌فاکتور
			</a>
		</div>
	</div>
</main>
<?php get_footer(); ?>
