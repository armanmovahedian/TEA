<?php
/**
 * Blog Index (Guides & SEO Articles)
 */
get_header();
?>
<main class="tea-container py-10">
	<div class="mb-8">
		<span class="text-xs font-bold text-brand-700">دانشنامه تخصصی برق و کابل</span>
		<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">بلاگ و راهنمای خرید سیم و کابل</h1>
	</div>

	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="block h-48 overflow-hidden">
							<?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-full object-cover' ] ); ?>
						</a>
					<?php endif; ?>
					<div class="p-5 flex-1 flex flex-col justify-between space-y-3">
						<div>
							<div class="text-xs text-slate-400 mb-1"><?php echo esc_html( get_the_date() ); ?></div>
							<h2 class="font-bold text-slate-900 text-lg leading-7">
								<a href="<?php the_permalink(); ?>" class="hover:text-brand-700 transition"><?php the_title(); ?></a>
							</h2>
							<p class="text-xs text-slate-600 mt-2 leading-6"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
						</div>
						<a href="<?php the_permalink(); ?>" class="text-xs font-bold text-brand-700 hover:underline">ادامه مطلب ←</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="mt-8"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-slate-500">هنوز مقاله‌ای منتشر نشده است.</div>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
