<?php
/**
 * Template Name: درباره ما
 */
get_header();
?>
<main class="tea-container py-10">
	<div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm max-w-4xl mx-auto space-y-6">
		<div class="border-b border-slate-100 pb-4">
			<span class="text-xs font-bold text-brand-700">شماره ثبت: ۵۹۱۲۴۷</span>
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">درباره تأمین الکتریک البرز</h1>
		</div>
		<p class="text-sm sm:text-base text-slate-700 leading-8">
			شرکت <strong>تأمین الکتریک البرز</strong> با تمرکز بر تأمین تخصصی انواع سیم و کابل استاندارد برند معتبر <strong>خراسان افشارنژاد</strong>، آماده همکاری با پیمانکاران، شرکت‌های صنعتی، پروژه‌های ساختمانی و همکاران گرامی در سراسر کشور است.
		</p>
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="text-sm text-slate-700 leading-8"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
