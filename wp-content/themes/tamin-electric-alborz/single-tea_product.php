<?php
/**
 * Single Product Template (Specs + Datasheet PDF + Proforma CTA)
 */
get_header();

while ( have_posts() ) : the_post();
	$datasheet = class_exists( 'TEA_Products' ) ? TEA_Products::find_datasheet_url( get_the_ID() ) : get_post_meta( get_the_ID(), '_tea_datasheet_url', true );
	$specs     = class_exists( 'TEA_Products' ) ? TEA_Products::get_parsed_specs( get_the_ID() ) : [];
	$eng_data  = class_exists( 'TEA_Products' ) ? TEA_Products::get_engineering_datasheet( get_the_ID() ) : [];
	$all_specs = array_merge( $specs, $eng_data );
	$prices    = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_product_prices( get_the_ID() ) : null;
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

				<?php if ( $prices ) : ?>
					<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
						<div class="bg-white p-3.5 rounded-xl border border-rose-200 flex items-center justify-between">
							<div>
								<span class="text-xs text-slate-500 block">قیمت روز فاکتور رسمی</span>
								<strong class="text-lg font-extrabold text-brand-700">
									<?php echo esc_html( number_format_i18n( $prices['official_price'] ) . ' ' . $prices['unit'] ); ?>
								</strong>
							</div>
							<span class="text-xs font-bold bg-rose-100 text-brand-800 px-2 py-1 rounded-lg" dir="ltr">
								<?php echo esc_html( ( $prices['official_percent'] > 0 ? '+' : '' ) . $prices['official_percent'] ); ?>%
							</span>
						</div>
						<div class="bg-white p-3.5 rounded-xl border border-slate-200 flex items-center justify-between">
							<div>
								<span class="text-xs text-slate-500 block">قیمت روز فاکتور غیررسمی</span>
								<strong class="text-lg font-extrabold text-slate-900">
									<?php echo esc_html( number_format_i18n( $prices['unofficial_price'] ) . ' ' . $prices['unit'] ); ?>
								</strong>
							</div>
							<span class="text-xs font-bold bg-slate-100 text-slate-700 px-2 py-1 rounded-lg" dir="ltr">
								<?php echo esc_html( ( $prices['unofficial_percent'] > 0 ? '+' : '' ) . $prices['unofficial_percent'] ); ?>%
							</span>
						</div>
					</div>
				<?php endif; ?>

				<div class="text-sm text-slate-700 leading-8 space-y-3 [&_h3]:text-base [&_h3]:font-bold [&_h3]:text-slate-900 [&_h3]:pt-2 [&_ul]:list-disc [&_ul]:pr-5 [&_ul]:space-y-1">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $all_specs ) ) : ?>
					<div>
						<div class="flex items-center justify-between mb-3">
							<h2 class="text-base font-bold text-slate-900">برگه مشخصات فنی و مهندسی (Technical Specification)</h2>
							<span class="text-[11px] text-slate-500">Khorasan Electric Ind. Co.</span>
						</div>
						<div class="border-2 border-slate-800 rounded-xl overflow-hidden bg-white" dir="ltr">
							<div class="bg-slate-900 text-white px-4 py-2.5 flex items-center justify-between text-xs">
								<span class="font-bold">TECHNICAL SPECIFICATION — Khorasan Electric (Afsharnejad)</span>
								<span class="text-rose-300 font-semibold"><?php echo esc_html( get_post_meta( get_the_ID(), '_tea_price_size', true ) ?: 'Standard' ); ?></span>
							</div>
							<table class="w-full text-xs sm:text-sm text-left">
								<thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
									<tr>
										<th class="py-2 px-3">Parameter / Description</th>
										<th class="py-2 px-3 text-right" dir="rtl">مشخصه فنی</th>
									</tr>
								</thead>
								<tbody class="divide-y divide-slate-200">
									<?php
									$spec_rows = [
										[ 'Brand / Manufacturer', 'Khorasan Electric Ind. Co. (افشارنژاد)' ],
										[ 'Applicable Standard(s)', get_post_meta( get_the_ID(), '_tea_standard', true ) ?: 'IEC 60227 / ISIRI 607' ],
										[ 'Conductor Material & Type', get_post_meta( get_the_ID(), '_tea_conductor', true ) ?: 'Plain Annealed Copper' ],
										[ 'Insulation & Outer Sheath', get_post_meta( get_the_ID(), '_tea_insulation', true ) ?: 'Extruded PVC' ],
										[ 'Rated Voltage Uo/U', get_post_meta( get_the_ID(), '_tea_voltage', true ) ?: '450/750 V' ],
										[ 'System Frequency', '50 Hz' ],
										[ 'Max. Short-Circuit Temperature', '+160 °C (PVC) / +250 °C (XLPE)' ],
									];
									foreach ( $spec_rows as $sr ) : ?>
										<tr class="odd:bg-slate-50/70">
											<th class="py-2 px-3 font-semibold text-slate-700 w-2/5 border-r border-slate-200"><?php echo esc_html( $sr[0] ); ?></th>
											<td class="py-2 px-3 text-slate-900 text-right" dir="rtl"><?php echo esc_html( $sr[1] ); ?></td>
										</tr>
									<?php endforeach; ?>
									<?php foreach ( $eng_data as $label => $val ) : ?>
										<tr class="odd:bg-slate-50/70">
											<th class="py-2 px-3 font-semibold text-slate-700 w-2/5 border-r border-slate-200 text-right" dir="rtl"><?php echo esc_html( $label ); ?></th>
											<td class="py-2 px-3 text-slate-900 font-bold text-right" dir="ltr"><?php echo esc_html( $val ); ?></td>
										</tr>
									<?php endforeach; ?>
									<?php
									$skip_keys = [ 'استاندارد / کد فنی', 'ولتاژ نامی', 'جنس هادی', 'عایق و روکش' ];
									foreach ( $specs as $label => $val ) :
										if ( in_array( $label, $skip_keys, true ) ) {
											continue;
										}
										?>
										<tr class="odd:bg-slate-50/70">
											<th class="py-2 px-3 font-semibold text-slate-700 w-2/5 border-r border-slate-200 text-right" dir="rtl"><?php echo esc_html( $label ); ?></th>
											<td class="py-2 px-3 text-slate-900 font-medium text-right" dir="rtl"><?php echo esc_html( $val ); ?></td>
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
							دانلود دیتاشیت (PDF)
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
