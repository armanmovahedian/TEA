<?php
/**
 * Product Catalog Archive
 */
get_header();

$terms = get_terms( [
	'taxonomy'   => 'tea_product_cat',
	'hide_empty' => false,
] );
?>

<main class="tea-container py-10">
	<div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
		<div>
			<span class="text-xs font-bold text-brand-700">کاتالوگ فنی سیم و کابل خراسان (افشارنژاد)</span>
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">محصولات تأمین الکتریک البرز</h1>
			<p class="text-sm text-slate-600 mt-1">مشاهده مشخصات مهندسی و دانلود دیتاشیت هر محصول — برای استعلام نرخ روز از صفحه لیست قیمت استفاده کنید.</p>
		</div>
		<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>"
		   class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-5 py-3 rounded-xl whitespace-nowrap transition">
			مشاهده لیست قیمت روز
		</a>
	</div>

	<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
		<div class="flex flex-wrap gap-2 mb-6">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>"
			   class="px-4 py-2 rounded-xl text-xs font-bold border <?php echo ! is_tax( 'tea_product_cat' ) ? 'bg-brand-700 text-white border-brand-700' : 'bg-white text-slate-700 border-slate-200'; ?>">
				همه محصولات
			</a>
			<?php foreach ( $terms as $term ) : ?>
				<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
				   class="px-4 py-2 rounded-xl text-xs font-bold border <?php echo is_tax( 'tea_product_cat', $term->term_id ) ? 'bg-brand-700 text-white border-brand-700' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-700'; ?>">
					<?php echo esc_html( $term->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php while ( have_posts() ) : the_post();
				$standard  = get_post_meta( get_the_ID(), '_tea_standard', true );
				$datasheet = class_exists( 'TEA_Products' ) ? TEA_Products::find_datasheet_url( get_the_ID() ) : get_post_meta( get_the_ID(), '_tea_datasheet_url', true );
				if ( $datasheet && false !== strpos( $datasheet, 'http' ) && false === strpos( $datasheet, 'taminelectricalborz.com' ) ) {
					$ds_file   = basename( (string) parse_url( $datasheet, PHP_URL_PATH ) );
					$datasheet = $ds_file ? content_url( '/plugins/tea-core/assets/datasheets/' . $ds_file ) : '';
				}
				$prices    = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_product_prices( get_the_ID() ) : null;
				?>
				<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
					<a href="<?php the_permalink(); ?>" class="block h-52 bg-slate-100 overflow-hidden">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-full object-cover' ] ); ?>
						<?php elseif ( $default_img = get_post_meta( get_the_ID(), '_tea_default_image', true ) ) : ?>
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $default_img ); ?>"
								 alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
						<?php else : ?>
							<div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">تصویر محصول</div>
						<?php endif; ?>
					</a>
					<div class="p-5 flex-1 flex flex-col justify-between space-y-4">
						<div>
							<?php if ( $standard ) : ?>
								<span class="text-[11px] font-bold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md"><?php echo esc_html( $standard ); ?></span>
							<?php endif; ?>
							<h2 class="font-bold text-slate-900 text-lg mt-2">
								<a href="<?php the_permalink(); ?>" class="hover:text-brand-700 transition"><?php echo tea_format_product_title( get_the_title() ); ?></a>
							</h2>
							<p class="text-xs text-slate-600 mt-2 leading-6"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						</div>

						<?php if ( $prices ) : ?>
							<div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-100">
								<div>
									<span class="text-[10px] text-slate-500 block">فاکتور رسمی (<?php echo esc_html( $prices['unit'] ); ?>)</span>
									<strong class="text-brand-700 font-extrabold"><?php echo esc_html( number_format_i18n( $prices['official_price'] ) ); ?></strong>
								</div>
								<div>
									<span class="text-[10px] text-slate-500 block">با اعمال ۱۰٪ مالیات (<?php echo esc_html( $prices['unit'] ); ?>)</span>
									<strong class="text-slate-900 font-extrabold"><?php echo esc_html( number_format_i18n( $prices['unofficial_price'] ) ); ?></strong>
								</div>
							</div>
						<?php endif; ?>

						<div class="flex items-center justify-between pt-3 border-t border-slate-100">
							<a href="<?php the_permalink(); ?>" class="text-xs font-bold text-brand-700 hover:underline">مشاهده مشخصات ←</a>
							<?php if ( $datasheet ) : ?>
								<a href="<?php echo esc_url( $datasheet ); ?>" target="_blank" rel="noopener"
								   class="text-xs font-semibold text-slate-600 hover:text-brand-700">
									دانلود دیتاشیت (PDF)
								</a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="mt-8 flex justify-center">
			<?php
			the_posts_pagination( [
				'mid_size'  => 2,
				'prev_text' => '← قبلی',
				'next_text' => 'بعدی →',
			] );
			?>
		</div>
	<?php else : ?>
		<div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-slate-500">
			هنوز محصولی در این بخش ثبت نشده است.
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
