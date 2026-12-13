<?php
/**
 * Front Page Template — Tamin Electric Alborz (Inspired by Khorasan Electric & Barghsan)
 */
get_header();

$price_settings = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_settings() : [];
$img_uri        = get_template_directory_uri() . '/assets/images/';
?>

<!-- ۱. بخش هیرو (آماده برای قرارگیری تصویر اختصاصی شما) -->
<section class="bg-gradient-to-bl from-slate-900 via-slate-900 to-brand-900 text-white py-14 sm:py-20 overflow-hidden">
	<div class="tea-container grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
		<div class="lg:col-span-7 space-y-6">
			<span class="inline-flex items-center gap-2 bg-brand-700/30 border border-brand-600/40 text-rose-200 text-xs font-semibold px-3.5 py-1.5 rounded-full">
				عامل فروش و نمایندگی رسمی سیم و کابل خراسان (افشارنژاد)
			</span>
			<h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
				تأمین مستقیم سیم و کابل <span class="text-rose-300">افشارنژاد خراسان</span> برای پروژه‌های صنعتی و ساختمانی
			</h1>
			<p class="text-slate-300 text-base sm:text-lg leading-8 max-w-2xl">
				دسترسی آنی به لیست قیمت روز کارخانه (فاکتور رسمی و غیررسمی)، مشخصات فنی کامل و ثبت آنلاین درخواست پیش‌فاکتور با پشتیبانی تخصصی تیم تأمین الکتریک البرز.
			</p>
			<div class="flex flex-wrap gap-3 pt-2">
				<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>"
				   class="bg-brand-700 hover:bg-brand-600 text-white font-bold px-6 py-3.5 rounded-xl shadow-lg transition">
					مشاهده لیست قیمت امروز
				</a>
				<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
				   class="bg-white text-slate-900 hover:bg-slate-100 font-bold px-6 py-3.5 rounded-xl transition">
					ثبت درخواست پیش‌فاکتور
				</a>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>"
				   class="border border-slate-600 hover:border-slate-400 text-slate-200 font-medium px-5 py-3.5 rounded-xl transition">
					کاتالوگ محصولات
				</a>
			</div>
		</div>

		<!-- باکس تصویر هیرو + کارت وضعیت لیست قیمت -->
		<div class="lg:col-span-5 space-y-4">
			<div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-5 space-y-4">
				<div class="aspect-[16/9] rounded-xl overflow-hidden bg-slate-800/80 border border-white/10 flex items-center justify-center relative">
					<img src="<?php echo esc_url( $img_uri . 'product-cable-zamini.jpg' ); ?>"
						 alt="سیم و کابل خراسان افشارنژاد" class="w-full h-full object-cover opacity-90">
					<span class="absolute bottom-3 right-3 bg-slate-900/80 text-white text-[11px] px-3 py-1 rounded-lg">
						بروزرسانی لیست قیمت: <?php echo esc_html( $price_settings['updated_at'] ?? 'امروز' ); ?>
					</span>
				</div>
				<div class="grid grid-cols-2 gap-3 text-center">
					<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>" class="bg-white text-slate-900 hover:bg-rose-50 p-3 rounded-xl transition">
						<div class="text-[11px] text-slate-500">نرخ روز کارخانه</div>
						<div class="font-extrabold text-sm text-brand-700 mt-0.5">لیست قیمت رسمی و غیررسمی</div>
					</a>
					<a href="#tea-calculator" class="bg-slate-800/90 hover:bg-slate-800 text-white p-3 rounded-xl border border-slate-700 transition">
						<div class="text-[11px] text-slate-400">ابزار مهندسی</div>
						<div class="font-bold text-sm mt-0.5">محاسبه کشش جریان برق</div>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ۲. ۴ کارت آمار کلیدی + سکشن معرفی شرکت -->
<section class="tea-container py-14 space-y-10">
	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
		<?php
		$stats = [
			[ 'title' => '۶۰ سال', 'sub' => 'قدمت و پیشگامی تولید', 'icon' => '📅' ],
			[ 'title' => '۳۰,۰۰۰ تن', 'sub' => 'ظرفیت تولید در سال', 'icon' => '⚙️' ],
			[ 'title' => 'ISO 9002 / 9001', 'sub' => 'تولید استاندارد جهانی', 'icon' => '🏅' ],
			[ 'title' => '+۱۰۰ نمایندگی', 'sub' => 'شبکه فروش در کل ایران', 'icon' => '📍' ],
		];
		foreach ( $stats as $st ) : ?>
			<div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between gap-4">
				<div>
					<div class="font-extrabold text-xl text-slate-900"><?php echo esc_html( $st['title'] ); ?></div>
					<div class="text-xs text-slate-500 mt-1"><?php echo esc_html( $st['sub'] ); ?></div>
				</div>
				<div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-lg border border-brand-100">
					<?php echo esc_html( $st['icon'] ); ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
		<div class="lg:col-span-6 space-y-5">
			<div>
				<span class="text-xs font-bold text-brand-700">درباره ما</span>
				<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">معرفی شرکت و کارخانه افشارنژاد</h2>
			</div>
			<div class="grid grid-cols-3 gap-3 border-y border-slate-100 py-4 text-center sm:text-right">
				<div>
					<div class="font-extrabold text-slate-900 text-base">۶۰ سال</div>
					<div class="text-[11px] text-slate-500">قدمت و پیشگامی</div>
				</div>
				<div>
					<div class="font-extrabold text-slate-900 text-base">۳۰,۰۰۰ تن</div>
					<div class="text-[11px] text-slate-500">ظرفیت تولید سالانه</div>
				</div>
				<div>
					<div class="font-extrabold text-slate-900 text-base">ISO 9002</div>
					<div class="text-[11px] text-slate-500">تولید استاندارد جهانی</div>
				</div>
			</div>
			<p class="text-sm text-slate-600 leading-8">
				شرکت صنعتی الکتریک خراسان (افشارنژاد) در سال ۱۳۴۵ در مشهد تأسیس شد و از نخستین دریافت‌کنندگان نشان استاندارد ملی ایران (INSO / ISIRI) و استانداردهای بین‌المللی VDE، IEC و BS است. مجموعه <strong>تأمین الکتریک البرز</strong> (شماره ثبت: ۵۹۱۲۴۷) به‌عنوان نماینده فروش رسمی این برند، عرضه مستقیم و بدون واسطه محصولات را با ضمانت اصالت و پیش‌فاکتور رسمی بر عهده دارد.
			</p>
			<div class="pt-1">
				<a href="<?php echo esc_url( tea_page_url( 'about' ) ); ?>"
				   class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-6 py-3 rounded-xl transition">
					تاریخچه و معرفی کامل شرکت ←
				</a>
			</div>
		</div>

		<div class="lg:col-span-6 relative">
			<div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md aspect-[16/10] bg-slate-100">
				<img src="<?php echo esc_url( $img_uri . 'product-cable-armored.jpg' ); ?>"
					 alt="کارخانه و محصولات صنعتی الکتریک خراسان افشارنژاد" class="w-full h-full object-cover">
			</div>
			<div class="hidden sm:block absolute top-4 left-4 bg-white/95 backdrop-blur rounded-xl px-4 py-3 shadow-lg border border-slate-200">
				<div class="font-extrabold text-slate-900 text-sm">۳۰,۰۰۰ مترمربع</div>
				<div class="text-[11px] text-slate-500">فضای تولید انواع سیم و کابل</div>
			</div>
			<div class="hidden sm:block absolute bottom-4 right-4 bg-white/95 backdrop-blur rounded-xl px-4 py-3 shadow-lg border border-slate-200">
				<div class="font-extrabold text-slate-900 text-sm">+۴۵۰ نفر</div>
				<div class="text-[11px] text-slate-500">پرسنل متخصص و کارآزموده</div>
			</div>
		</div>
	</div>
</section>

<!-- ۳. باکس دسته‌بندی محصولات (الهام‌گرفته از طراحی صنعتی تیره) -->
<section class="bg-slate-900 text-white py-14">
	<div class="tea-container">
		<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
			<div>
				<span class="text-xs font-bold text-rose-300">سبد کامل تولیدات افشارنژاد</span>
				<h2 class="text-2xl sm:text-3xl font-extrabold mt-1">دسته‌بندی تخصصی محصولات</h2>
			</div>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="text-xs sm:text-sm font-bold text-rose-300 hover:text-white transition">
				مشاهده کل کاتالوگ (۱۱۰+ محصول) ←
			</a>
		</div>

		<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
			<?php
			$box_cats = [
				[ 'title' => 'کابل‌های نصب ثابت', 'img' => 'product-cable-zamini.jpg', 'cat' => 'کابل زمینی' ],
				[ 'title' => 'کابل‌های افشان', 'img' => 'product-cable-afshan.jpg', 'cat' => 'کابل افشان' ],
				[ 'title' => 'کابل کواکسیال', 'img' => 'product-cable-shielded.jpg', 'cat' => 'کابل مخابراتی هوایی' ],
				[ 'title' => 'کابل تلفن و ابزار دقیق', 'img' => 'product-cable-shielded.jpg', 'cat' => 'کابل افشان شیلدار' ],
				[ 'title' => 'کابل‌های مقاوم در برابر حرارت', 'img' => 'product-cable-fire.jpg', 'cat' => 'کابل تخصصی و ضد حریق' ],
				[ 'title' => 'هالوژن‌فری و ضد حریق', 'img' => 'product-cable-fire.jpg', 'cat' => 'کابل تخصصی و ضد حریق' ],
				[ 'title' => 'سیم‌ها', 'img' => 'product-sim-afshan.jpg', 'cat' => 'سیم افشان' ],
				[ 'title' => 'کابل زره‌دار و گرانول', 'img' => 'product-cable-armored.jpg', 'cat' => 'کابل زمینی' ],
			];
			foreach ( $box_cats as $box ) :
				$term = get_term_by( 'name', $box['cat'], 'tea_product_cat' );
				$url  = ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : get_post_type_archive_link( 'tea_product' );
				?>
				<a href="<?php echo esc_url( $url ); ?>"
				   class="group bg-slate-800/80 hover:bg-brand-800/90 border border-slate-700 hover:border-rose-400/50 rounded-2xl p-4 sm:p-5 flex flex-col justify-between transition shadow-sm">
					<div class="aspect-[4/3] rounded-xl overflow-hidden bg-white mb-4">
						<img src="<?php echo esc_url( $img_uri . $box['img'] ); ?>"
							 alt="<?php echo esc_attr( $box['title'] ); ?>"
							 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
					</div>
					<div class="flex items-center justify-between gap-2">
						<h3 class="font-bold text-xs sm:text-sm text-white"><?php echo esc_html( $box['title'] ); ?></h3>
						<span class="text-rose-300 text-xs">←</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ۴. محاسبه‌گر آنلاین کشش جریان برق و انتخاب مقطع سیم و کابل -->
<section id="tea-calculator" class="tea-container py-14">
	<div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
			<div class="lg:col-span-5 space-y-4">
				<span class="text-xs font-bold text-brand-700">ابزار مهندسی آنلاین</span>
				<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">محاسبه کشش جریان برق و انتخاب سطح مقطع کابل</h2>
				<p class="text-sm text-slate-600 leading-7">
					توان مصرفی و طول مسیر پروژه خود را وارد کنید تا بر اساس استاندارد افت ولتاژ مجاز و ظرفیت جریان سیم و کابل مسی افشارنژاد، مناسب‌ترین سطح مقطع به شما پیشنهاد شود.
				</p>
				<div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 text-xs text-slate-600 space-y-1.5">
					<div>• محاسبه برای هادی مس استاندارد با ضریب توان (PF = 0.85)</div>
					<div>• لحاظ کردن افت ولتاژ مجاز زیر ۳٪ برای طول مسیرهای طولانی</div>
				</div>
			</div>

			<div class="lg:col-span-7 bg-slate-50 rounded-2xl p-5 sm:p-6 border border-slate-200 space-y-5">
				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">نوع برق (فاز)</label>
						<select id="calc-phase" class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-xl bg-white">
							<option value="1">تک‌فاز (220 ولت)</option>
							<option value="3">سه‌فاز (380 ولت)</option>
						</select>
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">توان مصرفی (کیلووات kW)</label>
						<input type="number" id="calc-kw" value="5" min="0.5" step="0.5"
							   class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-xl bg-white">
					</div>
					<div>
						<label class="block text-xs font-bold text-slate-700 mb-1.5">طول مسیر کابل (متر)</label>
						<input type="number" id="calc-length" value="30" min="1" step="1"
							   class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-xl bg-white">
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white rounded-xl p-4 border border-slate-200 text-center">
					<div>
						<div class="text-xs text-slate-500">جریان عبوری تقریبی</div>
						<div id="calc-res-amp" class="text-lg font-extrabold text-slate-900 mt-1">26.7 آمپر</div>
					</div>
					<div>
						<div class="text-xs text-slate-500">سطح مقطع پیشنهادی</div>
						<div id="calc-res-size" class="text-xl font-extrabold text-brand-700 mt-1">4 mm²</div>
					</div>
					<div>
						<div class="text-xs text-slate-500">افت ولتاژ در این مقطع</div>
						<div id="calc-res-vdrop" class="text-lg font-extrabold text-emerald-700 mt-1">1.8%</div>
					</div>
				</div>

				<div class="flex flex-wrap items-center justify-between gap-3">
					<span class="text-xs text-slate-500">توجه: برای بارهای موتوری سنگین حتماً با کارشناس فنی مشورت کنید.</span>
					<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
					   class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition">
						ثبت استعلام همین سایز
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ۵. استانداردها و گواهینامه‌ها -->
<section class="tea-container pb-14">
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
		<div>
			<span class="text-xs font-bold text-brand-700">گواهینامه‌ها و استانداردها</span>
			<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">استانداردها و تاییدیه‌های معتبر</h2>
			<p class="text-xs sm:text-sm text-slate-600 mt-1">محصولات شرکت صنعتی الکتریک خراسان بر اساس الزامات استانداردهای ملی و بین‌المللی کنترل و ارزیابی می‌شوند.</p>
		</div>
		<div class="flex flex-wrap gap-2" id="tea-cert-tabs">
			<button type="button" data-cert-tab="all" class="tea-cert-tab px-4 py-2 rounded-xl text-xs font-bold bg-brand-700 text-white transition">همه گواهینامه‌ها</button>
			<button type="button" data-cert-tab="intl" class="tea-cert-tab px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 transition">استانداردهای بین‌المللی</button>
			<button type="button" data-cert-tab="lab" class="tea-cert-tab px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 transition">تاییدیه‌ها و آزمایشگاه</button>
			<button type="button" data-cert-tab="nat" class="tea-cert-tab px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 transition">استانداردهای ملی</button>
		</div>
	</div>

	<div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
			<?php
			$certs = [
				[ 'tab' => 'nat', 'title' => 'نشان استاندارد ملی ایران (INSO)', 'issuer' => 'سازمان ملی استاندارد ایران', 'code' => 'ISIRI 607 / 3569', 'exp' => '1406/02/10', 'img' => 'cert-inso.webp' ],
				[ 'tab' => 'lab', 'title' => 'تایید صلاحیت آزمایشگاه (NACI)', 'issuer' => 'مرکز ملی تایید صلاحیت ایران', 'code' => 'ISO/IEC 17025 (NACI/Lab/800)', 'exp' => '1406/02/10', 'img' => 'cert-naci.webp' ],
				[ 'tab' => 'intl', 'title' => 'گواهینامه سیستم مدیریت کیفیت (MTIC)', 'issuer' => 'MTIC InterCert', 'code' => 'DIN EN ISO 9001:2015', 'exp' => '1406/02/10', 'img' => 'cert-mtic.webp' ],
				[ 'tab' => 'nat', 'title' => 'گواهینامه فنی محصول', 'issuer' => 'سازمان ملی استاندارد و مرکز تحقیقات', 'code' => 'استاندارد کابل‌های مقاوم و ساختمانی', 'exp' => '1406/02/10', 'img' => 'cert-tech.webp' ],
			];
			foreach ( $certs as $c ) :
				$cert_img_url = $img_uri . $c['img'];
				?>
				<div class="tea-cert-card bg-slate-50 rounded-2xl p-5 border border-slate-200 flex flex-col justify-between space-y-4" data-cert-group="<?php echo esc_attr( $c['tab'] ); ?>">
					<div class="space-y-3">
						<div class="h-44 rounded-xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center p-2">
							<img src="<?php echo esc_url( $cert_img_url ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" class="max-h-full w-auto object-contain">
						</div>
						<h3 class="font-bold text-slate-900 text-sm"><?php echo esc_html( $c['title'] ); ?></h3>
					</div>
					<div class="space-y-2 text-xs text-slate-500 border-t border-slate-200 pt-3">
						<div class="flex justify-between"><span>مرجع صادرکننده:</span><span class="text-slate-800 font-medium"><?php echo esc_html( $c['issuer'] ); ?></span></div>
						<div class="flex justify-between"><span>اعتبار:</span><span class="text-slate-800 font-medium"><?php echo esc_html( $c['exp'] ); ?></span></div>
						<button type="button"
								onclick="openCertModal('<?php echo esc_js( $cert_img_url ); ?>', '<?php echo esc_js( $c['title'] ); ?>')"
								class="w-full text-center mt-2 bg-white hover:bg-brand-700 hover:text-white text-slate-800 border border-slate-300 font-bold py-2 rounded-xl transition">
							مشاهده گواهینامه
						</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- مودال بزرگ‌نمایی گواهینامه -->
	<div id="tea-cert-modal" class="hidden fixed inset-0 z-50 bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this)this.classList.add('hidden')">
		<div class="bg-white rounded-2xl max-w-2xl w-full p-4 sm:p-6 space-y-4 shadow-2xl">
			<div class="flex items-center justify-between border-b border-slate-100 pb-3">
				<h3 id="tea-cert-modal-title" class="font-bold text-slate-900 text-base"></h3>
				<button type="button" onclick="document.getElementById('tea-cert-modal').classList.add('hidden')" class="text-slate-500 hover:text-slate-900 font-bold text-lg px-2">✕</button>
			</div>
			<div class="bg-slate-50 rounded-xl p-3 flex items-center justify-center max-h-[75vh] overflow-auto">
				<img id="tea-cert-modal-img" src="" alt="" class="max-h-[68vh] w-auto rounded-lg">
			</div>
		</div>
	</div>
</section>

<!-- ۶. سکشن کال‌تو‌اکشن (CTA) و شبکه‌های اجتماعی -->
<section class="tea-container pb-14">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
		<!-- شبکه‌های اجتماعی با فایل‌های رسمی آیکون -->
		<div class="lg:col-span-4 grid grid-cols-4 gap-3">
			<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>"
			   class="bg-sky-50/80 hover:bg-sky-100 border border-sky-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 text-center transition">
				<img src="<?php echo esc_url( $img_uri . 'icon-telegram.svg' ); ?>" alt="تلگرام" class="w-9 h-9 object-contain">
				<span class="text-xs font-bold text-slate-800">تلگرام</span>
			</a>
			<a href="https://wa.me/989126095968" target="_blank" rel="noopener"
			   class="bg-emerald-50/80 hover:bg-emerald-100 border border-emerald-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 text-center transition">
				<img src="<?php echo esc_url( $img_uri . 'icon-whatsapp.svg' ); ?>" alt="واتساپ" class="w-9 h-9 object-contain">
				<span class="text-xs font-bold text-slate-800">واتساپ</span>
			</a>
			<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>"
			   class="bg-rose-50/80 hover:bg-rose-100 border border-rose-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 text-center transition">
				<img src="<?php echo esc_url( $img_uri . 'icon-instagram.svg' ); ?>" alt="اینستاگرام" class="w-9 h-9 object-contain">
				<span class="text-xs font-bold text-slate-800">اینستاگرام</span>
			</a>
			<a href="<?php echo esc_url( tea_page_url( 'contact' ) ); ?>"
			   class="bg-teal-50/80 hover:bg-teal-100 border border-teal-100 rounded-2xl p-4 flex flex-col items-center justify-center gap-2.5 text-center transition">
				<img src="<?php echo esc_url( $img_uri . 'icon-bale.svg' ); ?>" alt="بله" class="w-9 h-9 object-contain">
				<span class="text-xs font-bold text-slate-800">بله</span>
			</a>
		</div>

		<!-- باکس CTA اصلی -->
		<div class="lg:col-span-8 bg-gradient-to-l from-rose-50 to-slate-100 border border-rose-200 rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
			<div class="space-y-2">
				<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">برای دریافت قیمت روز و مشاوره فنی با کارشناسان ما در ارتباط باشید</h2>
				<p class="text-xs sm:text-sm text-slate-600">کارشناسان فروش تأمین الکتریک البرز آماده ارائه مشاوره تخصصی و صدور پیش‌فاکتور متناسب با نیاز پروژه شما هستند.</p>
			</div>
			<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
			   class="bg-brand-700 hover:bg-brand-800 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl whitespace-nowrap shadow-md transition">
				مشاوره و استعلام قیمت
			</a>
		</div>
	</div>
</section>

<!-- ۷. بخش همکاری و مشتریان -->
<section class="tea-container pb-14">
	<div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
			<div class="lg:col-span-4 grid grid-cols-3 gap-3">
				<?php foreach ( [ 'پروژه‌های نیروگاهی', 'پیمانکاران برق', 'صنایع فولاد' ] as $partner ) : ?>
					<div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center text-xs font-bold text-slate-500 flex items-center justify-center h-20">
						<?php echo esc_html( $partner ); ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="lg:col-span-4 text-center bg-slate-50 rounded-2xl p-6 border border-slate-200 space-y-2">
				<span class="text-xs font-bold text-brand-700">همراهان</span>
				<h2 class="text-xl font-extrabold text-slate-900">مشتریانی که به ما اعتماد کرده‌اند</h2>
				<p class="text-xs text-slate-500 leading-6">از پروژه‌های زیرساختی و ساختمانی تا صنایع بزرگ؛ همراه تأمین مطمئن صنعت برق ایران</p>
			</div>

			<div class="lg:col-span-4 grid grid-cols-3 gap-3">
				<?php foreach ( [ 'ساختمان و برج', 'تاسیسات صنعتی', 'شبکه توزیع' ] as $partner ) : ?>
					<div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center text-xs font-bold text-slate-500 flex items-center justify-center h-20">
						<?php echo esc_html( $partner ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ۸. سکشن بلاگ — مجله و اخبار سایت -->
<?php
$recent_posts = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 4 ] );
if ( $recent_posts->have_posts() ) : ?>
<section class="tea-container pb-14">
	<div class="flex items-end justify-between mb-6">
		<div>
			<span class="text-xs font-bold text-brand-700">بلاگ</span>
			<h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">مجله و راهنمای تخصصی سیم و کابل</h2>
		</div>
		<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>"
		   class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition">
			مشاهده همه مطالب
		</a>
	</div>

	<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
		<?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
			<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" class="block h-44 overflow-hidden">
						<?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-full object-cover' ] ); ?>
					</a>
				<?php endif; ?>
				<div class="p-5 flex-1 flex flex-col justify-between space-y-3">
					<div>
						<h3 class="font-bold text-slate-900 text-sm leading-7">
							<a href="<?php the_permalink(); ?>" class="hover:text-brand-700 transition"><?php the_title(); ?></a>
						</h3>
						<p class="text-xs text-slate-600 mt-2 leading-6"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					</div>
					<a href="<?php the_permalink(); ?>" class="text-xs font-bold text-brand-700 hover:underline">مشاهده جزئیات ←</a>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
	// ۱. منطق ماشین‌حساب کشش جریان و انتخاب مقطع کابل
	const phaseEl = document.getElementById('calc-phase');
	const kwEl = document.getElementById('calc-kw');
	const lenEl = document.getElementById('calc-length');
	const ampOut = document.getElementById('calc-res-amp');
	const sizeOut = document.getElementById('calc-res-size');
	const vdropOut = document.getElementById('calc-res-vdrop');

	const sizes = [1.5, 2.5, 4, 6, 10, 16, 25, 35, 50, 70, 95, 120, 150, 185, 240];
	const maxAmps = {1.5: 15, 2.5: 21, 4: 28, 6: 36, 10: 50, 16: 68, 25: 89, 35: 110, 50: 134, 70: 171, 95: 207, 120: 239, 150: 272, 185: 310, 240: 364};

	function calculateCable() {
		const phase = parseInt(phaseEl.value, 10);
		const kw = Math.max(0.1, parseFloat(kwEl.value) || 0);
		const len = Math.max(1, parseFloat(lenEl.value) || 1);
		const pf = 0.85;
		const voltage = (phase === 3) ? 380 : 220;
		const amp = (phase === 3) ? (kw * 1000) / (Math.sqrt(3) * voltage * pf) : (kw * 1000) / (voltage * pf);

		let chosen = 240;
		let vdropPct = 0;

		for (let i = 0; i < sizes.length; i++) {
			const s = sizes[i];
			if (maxAmps[s] < amp) continue;
			// افت ولتاژ تقریبی مس (rho = 0.0175)
			const factor = (phase === 3) ? Math.sqrt(3) : 2;
			const vdrop = (factor * len * amp * 0.0175) / s;
			const pct = (vdrop / voltage) * 100;
			if (pct <= 3.0 || s === 240) {
				chosen = s;
				vdropPct = pct;
				break;
			}
		}

		ampOut.textContent = amp.toFixed(1) + ' آمپر';
		sizeOut.textContent = chosen + ' mm²';
		vdropOut.textContent = vdropPct.toFixed(2) + '%';
	}

	[phaseEl, kwEl, lenEl].forEach(el => el.addEventListener('input', calculateCable));
	calculateCable();

	// ۲. فیلتر تب‌های گواهینامه‌ها
	const certTabs = document.querySelectorAll('.tea-cert-tab');
	const certCards = document.querySelectorAll('.tea-cert-card');
	certTabs.forEach(tab => {
		tab.addEventListener('click', function() {
			const group = this.getAttribute('data-cert-tab');
			certTabs.forEach(t => {
				t.classList.remove('bg-brand-700', 'text-white');
				t.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
			});
			this.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-200');
			this.classList.add('bg-brand-700', 'text-white');

			certCards.forEach(card => {
				card.style.display = (group === 'all' || card.getAttribute('data-cert-group') === group) ? '' : 'none';
			});
		});
	});
});

function openCertModal(imgUrl, title) {
	document.getElementById('tea-cert-modal-img').src = imgUrl;
	document.getElementById('tea-cert-modal-title').textContent = title;
	document.getElementById('tea-cert-modal').classList.remove('hidden');
}
</script>

<?php get_footer(); ?>
