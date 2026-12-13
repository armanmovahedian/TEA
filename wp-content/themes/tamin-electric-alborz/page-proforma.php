<?php
/**
 * Template Name: درخواست پیش‌فاکتور
 */
get_header();

$sizes_by_cat = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_sizes_by_category() : [];
$categories   = array_keys( $sizes_by_cat );
$status       = isset( $_GET['proforma_status'] ) ? sanitize_text_field( wp_unslash( $_GET['proforma_status'] ) ) : '';
?>

<main class="tea-container py-10">
	<div class="max-w-4xl mx-auto">
		<div class="mb-8 text-center space-y-2">
			<span class="text-xs font-bold text-brand-700">تأمین الکتریک البرز — فروش مستقیم</span>
			<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">فرم ثبت درخواست پیش‌فاکتور</h1>
			<p class="text-sm text-slate-600">نوع فاکتور، محصول و سایز مورد نیاز خود را از لیست موجود انتخاب کنید تا پیش‌فاکتور در کوتاه‌ترین زمان برایتان ارسال شود.</p>
		</div>

		<?php if ( 'sent' === $status ) : ?>
			<div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-5 mb-6 text-sm font-semibold">
				درخواست پیش‌فاکتور شما با موفقیت ثبت و برای واحد فروش ارسال شد. همکاران ما به‌زودی با شما تماس می‌گیرند.
			</div>
		<?php elseif ( 'missing' === $status ) : ?>
			<div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-5 mb-6 text-sm font-semibold">
				لطفاً نام و شماره تماس خود را به درستی وارد نمایید.
			</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-5 mb-6 text-sm font-semibold">
				خطایی در ارسال فرم رخ داد. لطفاً دوباره تلاش کنید.
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data"
			  class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
			<input type="hidden" name="action" value="tea_submit_proforma">
			<?php wp_nonce_field( 'tea_proforma_submit', 'tea_proforma_nonce' ); ?>
			<input type="text" name="tea_website_hp" value="" class="hidden" tabindex="-1" autocomplete="off">

			<div>
				<h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">۱. مشخصات درخواست‌کننده و نوع فاکتور</h2>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">نام و نام خانوادگی *</label>
						<input type="text" name="full_name" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">نام شرکت / پروژه (اختیاری)</label>
						<input type="text" name="company" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">شماره تماس *</label>
						<input type="tel" name="phone" required placeholder="0912..." dir="ltr" style="text-align:right;" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">ایمیل (جهت دریافت پیش‌فاکتور)</label>
						<input type="email" name="email" dir="ltr" style="text-align:right;" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">شهر مقصد</label>
						<input type="text" name="city" placeholder="مثلاً تهران، کرج، مشهد..." class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">نوع فاکتور درخواستی *</label>
						<select name="invoice_type" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-brand-700">
							<option value="فاکتور رسمی">فاکتور رسمی</option>
							<option value="با اعمال ۱۰ درصد مالیات">با اعمال ۱۰ درصد مالیات</option>
						</select>
					</div>
				</div>
			</div>

			<div>
				<div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-4">
					<h2 class="text-base font-bold text-slate-900">۲. انتخاب محصولات از لیست موجود</h2>
					<button type="button" id="tea-add-row" class="text-xs font-bold bg-brand-50 text-brand-700 hover:bg-brand-700 hover:text-white px-3 py-1.5 rounded-lg border border-brand-200 transition">
						+ افزودن ردیف جدید
					</button>
				</div>

				<div id="tea-items-container" class="space-y-3">
					<div class="tea-item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-end bg-slate-50 p-3 rounded-xl border border-slate-200">
						<div class="sm:col-span-5">
							<label class="block text-xs text-slate-600 mb-1">دسته‌بندی محصول</label>
							<select name="item_category[]" class="tea-cat-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
								<?php foreach ( $categories as $cat ) : ?>
									<option value="<?php echo esc_attr( $cat ); ?>"><?php echo esc_html( $cat ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="sm:col-span-3">
							<label class="block text-xs text-slate-600 mb-1">سایز / مقطع</label>
							<select name="item_size[]" class="tea-size-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white" dir="ltr" style="text-align:right;"></select>
						</div>
						<div class="sm:col-span-3">
							<label class="block text-xs text-slate-600 mb-1">متراژ (متر)</label>
							<input type="number" name="item_length[]" placeholder="مثلاً 500" min="1" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
						</div>
						<div class="sm:col-span-1 text-left">
							<button type="button" class="tea-remove-row text-xs text-rose-600 hover:text-rose-800 font-bold py-2">حذف</button>
						</div>
					</div>
				</div>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
				<div>
					<label class="block text-xs font-bold text-slate-700 mb-1.5">آپلود فایل لیست خرید (اختیاری - PDF، اکسل یا تصویر)</label>
					<input type="file" name="request_file" accept=".pdf,.xlsx,.xls,.csv,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 border border-slate-300 rounded-xl p-2 bg-slate-50">
				</div>
				<div>
					<label class="block text-xs font-bold text-slate-700 mb-1.5">توضیحات تکمیلی (رنگ، نوع بسته‌بندی و...)</label>
					<textarea name="notes" rows="3" class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-brand-700"></textarea>
				</div>
			</div>

			<button type="submit" class="w-full bg-brand-700 hover:bg-brand-800 text-white font-bold py-4 rounded-xl shadow-md transition text-base">
				ثبت و ارسال درخواست پیش‌فاکتور
			</button>
		</form>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const sizesByCat = <?php echo wp_json_encode( $sizes_by_cat ); ?>;
	const container = document.getElementById('tea-items-container');
	const addBtn = document.getElementById('tea-add-row');

	function populateSizes(row) {
		const catSelect = row.querySelector('.tea-cat-select');
		const sizeSelect = row.querySelector('.tea-size-select');
		const sizes = sizesByCat[catSelect.value] || [];
		sizeSelect.innerHTML = '';
		sizes.forEach(s => {
			const opt = document.createElement('option');
			opt.value = s;
			opt.textContent = s;
			sizeSelect.appendChild(opt);
		});
	}

	// Initialize first row
	populateSizes(container.querySelector('.tea-item-row'));

	container.addEventListener('change', function(e) {
		if (e.target.classList.contains('tea-cat-select')) {
			populateSizes(e.target.closest('.tea-item-row'));
		}
	});

	addBtn.addEventListener('click', function() {
		const firstRow = container.querySelector('.tea-item-row');
		const clone = firstRow.cloneNode(true);
		clone.querySelectorAll('input').forEach(inp => inp.value = '');
		populateSizes(clone);
		container.appendChild(clone);
	});

	container.addEventListener('click', function(e) {
		if (e.target.classList.contains('tea-remove-row')) {
			const allRows = container.querySelectorAll('.tea-item-row');
			if (allRows.length > 1) {
				e.target.closest('.tea-item-row').remove();
			}
		}
	});
});
</script>

<?php get_footer(); ?>
