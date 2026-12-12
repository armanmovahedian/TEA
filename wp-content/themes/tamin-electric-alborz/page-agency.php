<?php
/**
 * Template Name: تاییدیه نمایندگی
 */
get_header();
?>
<main class="tea-container py-10">
	<div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm max-w-4xl mx-auto space-y-6">
		<div class="border-b border-slate-100 pb-4">
			<span class="text-xs font-bold text-brand-700">تضمین اصالت و خرید مستقیم</span>
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">تاییدیه نمایندگی رسمی سیم و کابل خراسان (افشارنژاد)</h1>
		</div>
		<p class="text-sm sm:text-base text-slate-700 leading-8">
			شرکت <strong>تأمین الکتریک البرز</strong> (شماره ثبت: ۵۹۱۲۴۷) به‌عنوان نماینده فروش محصولات شرکت صنعتی الکتریک خراسان (افشارنژاد)، تمامی محصولات را مستقیماً از کارخانه با برگه تاییدیه استاندارد ملی ایران، شماره سریال قابل استعلام و ضمانت‌نامه اصالت کالا به مشتریان و مجریان پروژه‌ها عرضه می‌نماید.
		</p>
		<div class="bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-8 text-center space-y-2">
			<div class="text-sm font-bold text-slate-800">تصویر گواهینامه / نامه نمایندگی رسمی</div>
			<p class="text-xs text-slate-500">می‌توانید تصویر گواهینامه نمایندگی را از بخش ویرایش همین برگه در پیشخوان وردپرس بارگذاری کنید.</p>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mt-4"><?php the_post_thumbnail( 'large', [ 'class' => 'mx-auto rounded-xl shadow' ] ); ?></div>
			<?php endif; ?>
		</div>
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="text-sm text-slate-700 leading-8"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
