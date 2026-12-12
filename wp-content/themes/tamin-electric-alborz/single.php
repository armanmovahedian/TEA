<?php
/**
 * Single Blog Post Template
 */
get_header();
while ( have_posts() ) : the_post();
?>
<main class="tea-container py-10">
	<article class="max-w-3xl mx-auto bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-sm space-y-6">
		<div class="space-y-2 border-b border-slate-100 pb-4">
			<div class="text-xs text-slate-400"><?php echo esc_html( get_the_date() ); ?></div>
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug"><?php the_title(); ?></h1>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="rounded-xl overflow-hidden"><?php the_post_thumbnail( 'large', [ 'class' => 'w-full h-auto' ] ); ?></div>
		<?php endif; ?>
		<div class="text-sm sm:text-base text-slate-700 leading-8 space-y-4">
			<?php the_content(); ?>
		</div>
	</article>
</main>
<?php
endwhile;
get_footer();
