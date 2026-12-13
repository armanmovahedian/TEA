<?php
/**
 * Template Name: لیست قیمت روز
 */
get_header();

$settings   = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_settings() : [];
$rows       = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_calculated_rows() : [];
$categories = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_categories() : [];
$active_cat = isset( $_GET['cat_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['cat_filter'] ) ) : 'all';
?>

<main class="tea-container py-10">
	<!-- هدر صفحه -->
	<div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm mb-6">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
			<div>
				<span class="text-xs font-bold text-brand-700">تأمین الکتریک البرز — نمایندگی افشارنژاد</span>
				<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">لیست قیمت روز سیم و کابل خراسان</h1>
				<?php if ( ! empty( $settings['note'] ) ) : ?>
					<p class="text-sm text-slate-600 mt-2"><?php echo esc_html( $settings['note'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="flex flex-wrap items-center gap-3 no-print">
				<div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs">
					<span class="text-slate-500 block">تاریخ لیست پایه:</span>
					<strong class="text-slate-900"><?php echo esc_html( $settings['base_list_date'] ?? '' ); ?></strong>
				</div>
				<div class="bg-brand-50 border border-brand-200 rounded-xl px-4 py-2 text-xs">
					<span class="text-brand-700 block">آخرین بروزرسانی:</span>
					<strong class="text-brand-800"><?php echo esc_html( $settings['updated_at'] ?? '' ); ?></strong>
				</div>
				<button type="button" onclick="window.print()"
						class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-3 rounded-xl transition">
					چاپ / خروجی PDF
				</button>
				<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
				   class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-4 py-3 rounded-xl transition">
					درخواست پیش‌فاکتور
				</a>
			</div>
		</div>

		<!-- ابزارهای جستجو و فیلتر دسته‌بندی -->
		<div class="mt-6 pt-5 border-t border-slate-100 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center no-print">
			<div class="flex flex-wrap gap-2" id="tea-cat-tabs">
				<button type="button" data-cat="all"
						class="tea-cat-btn px-3.5 py-2 rounded-lg text-xs font-bold border transition <?php echo 'all' === $active_cat ? 'bg-brand-700 text-white border-brand-700' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-700'; ?>">
					همه دسته‌ها
				</button>
				<?php foreach ( $categories as $cat ) : ?>
					<button type="button" data-cat="<?php echo esc_attr( $cat ); ?>"
							class="tea-cat-btn px-3.5 py-2 rounded-lg text-xs font-bold border transition <?php echo $active_cat === $cat ? 'bg-brand-700 text-white border-brand-700' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-700'; ?>">
						<?php echo esc_html( $cat ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="w-full md:w-72">
				<input type="text" id="tea-price-search" placeholder="جستجوی سایز یا مقطع (مثلاً 3x2.5 یا 16)..."
					   class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
			</div>
		</div>
	</div>

	<!-- جدول قیمت دو ستونه (رسمی / غیررسمی) -->
	<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
		<div class="overflow-x-auto">
			<table class="w-full text-sm text-right" id="tea-price-table">
				<thead class="bg-slate-900 text-white text-xs">
					<tr>
						<th class="py-3.5 px-4">ردیف</th>
						<th class="py-3.5 px-4">نام محصول</th>
						<th class="py-3.5 px-4">دسته‌بندی</th>
						<th class="py-3.5 px-4">سایز / مقطع</th>
						<th class="py-3.5 px-4">قیمت پایه (<?php echo esc_html( $settings['unit'] ?? 'ریال' ); ?>)</th>
						<th class="py-3.5 px-4 bg-brand-800">قیمت فاکتور رسمی (<?php echo esc_html( $settings['unit'] ?? 'ریال' ); ?>)</th>
						<th class="py-3.5 px-4">قیمت فاکتور غیررسمی (<?php echo esc_html( $settings['unit'] ?? 'ریال' ); ?>)</th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<?php foreach ( $rows as $idx => $row ) : ?>
						<tr class="tea-price-row hover:bg-rose-50/40 transition"
							data-cat="<?php echo esc_attr( $row['category'] ); ?>"
							data-search="<?php echo esc_attr( strtolower( $row['product_title'] . ' ' . $row['category'] . ' ' . $row['size'] ) ); ?>">
							<td class="py-3 px-4 text-slate-400 text-xs"><?php echo intval( $idx + 1 ); ?></td>
							<td class="py-3 px-4 font-bold text-slate-900">
								<?php if ( ! empty( $row['product_url'] ) ) : ?>
									<a href="<?php echo esc_url( $row['product_url'] ); ?>" class="text-slate-900 hover:text-brand-700 hover:underline transition">
										<?php echo tea_format_product_title( $row['product_title'] ); ?>
									</a>
								<?php else : ?>
									<?php echo tea_format_product_title( $row['product_title'] ); ?>
								<?php endif; ?>
							</td>
							<td class="py-3 px-4 text-xs text-slate-600"><?php echo esc_html( $row['category'] ); ?></td>
							<td class="py-3 px-4 font-bold text-slate-900" dir="ltr" style="text-align:right;"><?php echo esc_html( $row['size'] ); ?></td>
							<td class="py-3 px-4 text-slate-500"><?php echo esc_html( number_format_i18n( $row['base_price'] ) ); ?></td>
							<td class="py-3 px-4 font-extrabold text-brand-700 text-base bg-rose-50/30">
								<?php echo esc_html( number_format_i18n( $row['official_price'] ) ); ?>
								<span class="inline-block text-[11px] font-bold bg-rose-100 text-brand-800 px-1.5 py-0.5 rounded mr-1" dir="ltr">
									<?php echo esc_html( ( $row['official_percent'] > 0 ? '+' : '' ) . $row['official_percent'] ); ?>%
								</span>
							</td>
							<td class="py-3 px-4 font-extrabold text-slate-900 text-base">
								<?php echo esc_html( number_format_i18n( $row['unofficial_price'] ) ); ?>
								<span class="inline-block text-[11px] font-bold bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded mr-1" dir="ltr">
									<?php echo esc_html( ( $row['unofficial_percent'] > 0 ? '+' : '' ) . $row['unofficial_percent'] ); ?>%
								</span>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const buttons = document.querySelectorAll('.tea-cat-btn');
	const searchInput = document.getElementById('tea-price-search');
	const rows = document.querySelectorAll('.tea-price-row');
	let currentCat = <?php echo wp_json_encode( $active_cat ); ?>;

	function filterTable() {
		const q = (searchInput.value || '').trim().toLowerCase().replace(/\s+/g, '');
		rows.forEach(row => {
			const rowCat = row.getAttribute('data-cat');
			const rowText = row.getAttribute('data-search').replace(/\s+/g, '');
			const catMatch = (currentCat === 'all' || rowCat === currentCat);
			const textMatch = (!q || rowText.includes(q));
			row.style.display = (catMatch && textMatch) ? '' : 'none';
		});
	}

	buttons.forEach(btn => {
		btn.addEventListener('click', function() {
			currentCat = this.getAttribute('data-cat');
			buttons.forEach(b => {
				b.classList.remove('bg-brand-700', 'text-white', 'border-brand-700');
				b.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
			});
			this.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
			this.classList.add('bg-brand-700', 'text-white', 'border-brand-700');
			filterTable();
		});
	});

	searchInput.addEventListener('input', filterTable);
	filterTable();
});
</script>

<?php get_footer(); ?>
