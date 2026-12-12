<?php
/**
 * Default Page & Fallback Index Template
 */
get_header();
?>
<main class="tea-container py-10">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="max-w-4xl mx-auto bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm space-y-5">
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900"><?php the_title(); ?></h1>
			<div class="text-sm sm:text-base text-slate-700 leading-8"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
