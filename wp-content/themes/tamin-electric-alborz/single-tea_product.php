<?php
/**
 * Single Product Template (Specs + Datasheet PDF + Proforma CTA)
 */
get_header();

while ( have_posts() ) : the_post();
	$datasheet = get_post_meta( get_the_ID(), '_tea_datasheet_url', true );
	$specs     = class_exists( 'TEA_Products' ) ? TEA_Products::get_parsed_specs( get_the_ID() ) : [];
	$eng_data  = class_exists( 'TEA_Products' ) ? TEA_Products::get_engineering_datasheet( get_the_ID() ) : [];
	$all_specs = array_merge( $specs, $eng_data );
?>

<main class="tea-container py-10">
	<!-- سربرگ اختصاصی فقط در حالت چاپ / خروجی PDF دیتاشیت -->
	<div class="hidden print:flex items-center justify-between border-b-2 border-brand-700 pb-4 mb-6">
		<div class="flex items-center gap-3">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-tamin.jpg' ); ?>" alt="تأمین الکتریک البرز" class="w-12 h-12 rounded-full">
			<div>
				<div class="font-extrabold text-lg text-slate-900">تأمین الکتریک البرز — برگه مشخصات فنی (Datasheet)</div>
				<div class="text-xs text-slate-600">عامل فروش رسمی سیم و کابل خراسان (افشارنژاد) | شماره ثبت: ۵۹۱۲۴۷</div>
			</div>
		</div>
		<div class="text-xs text-left text-slate-600" dir="ltr">
			<div>021-33113024 | 09126095968</div>
			<div>taminelectricalborz.com</div>
		</div>
	</div>

	<div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
			<!-- تصویر محصول -->
			<div class="lg:col-span-5 bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden aspect-square flex items-center justify-center">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', [ 'class' => 'w-full h-full object-cover' ] ); ?>
				<?php elseif ( $default_img = get_post_meta( get_the_ID(), '_tea_default_image', true ) ) : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $default_img ); ?>"
						 alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
				<?php else : ?>
					<span class="text-slate-400 text-sm">تصویر محصول</span>
				<?php endif; ?>
			</div>

			<!-- اطلاعات فنی و دکمه‌ها -->
			<div class="lg:col-span-7 space-y-6">
				<div>
					<span class="text-xs font-bold text-brand-700">کاتالوگ فنی سیم و کابل خراسان افشارنژاد</span>
					<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1"><?php echo tea_format_product_title( get_the_title() ); ?></h1>
				</div>

				<div class="text-sm text-slate-700 leading-8 space-y-3 [&_h3]:text-base [&_h3]:font-bold [&_h3]:text-slate-900 [&_h3]:pt-2 [&_ul]:list-disc [&_ul]:pr-5 [&_ul]:space-y-1">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $all_specs ) ) : ?>
					<div>
						<div class="flex items-center justify-between mb-3">
							<h2 class="text-base font-bold text-slate-900">جدول مشخصات فنی و مهندسی (Datasheet)</h2>
							<span class="text-[11px] text-slate-500">مطابق استاندارد IEC 60228 / ISIRI</span>
						</div>
						<div class="border border-slate-200 rounded-xl overflow-hidden">
							<table class="w-full text-sm">
								<tbody class="divide-y divide-slate-200">
									<?php foreach ( $all_specs as $label => $val ) : ?>
										<tr class="odd:bg-slate-50">
											<th class="py-2.5 px-4 text-right font-semibold text-slate-700 w-2/5"><?php echo esc_html( $label ); ?></th>
											<td class="py-2.5 px-4 text-slate-900 font-medium"><?php echo esc_html( $val ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>

				<div class="flex flex-wrap gap-3 pt-2 no-print">
					<?php if ( $datasheet ) : ?>
						<a href="<?php echo esc_url( $datasheet ); ?>" target="_blank" rel="noopener"
						   class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-3.5 rounded-xl text-sm transition">
							دانلود فایل دیتاشیت کارخانه (PDF)
						</a>
					<?php else : ?>
						<button type="button" onclick="window.print()"
								class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-6 py-3.5 rounded-xl text-sm transition">
							دریافت / چاپ دیتاشیت فنی (PDF)
						</button>
					<?php endif; ?>
					<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
					   class="bg-brand-700 hover:bg-brand-800 text-white font-bold px-6 py-3.5 rounded-xl text-sm transition">
						استعلام قیمت و درخواست پیش‌فاکتور
					</a>
					<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>"
					   class="border border-slate-300 hover:border-brand-700 text-slate-700 font-bold px-5 py-3.5 rounded-xl text-sm transition">
						مشاهده لیست قیمت روز
					</a>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
endwhile;
get_footer();
