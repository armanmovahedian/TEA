<?php
/**
 * Front Page Template — Tamin Electric Alborz
 */
get_header();

$price_settings = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_settings() : [];
$categories     = class_exists( 'TEA_Price_List' ) ? TEA_Price_List::get_categories() : [
	'سیم افشان', 'کابل افشان', 'کابل زمینی', 'کابل کولری', 'کابل مخابراتی هوایی', 'کابل افشان شیلدار', 'کابل افشان دو روکشه',
];
?>

<!-- بخش هیرو -->
<section class="bg-gradient-to-bl from-slate-900 via-slate-900 to-brand-900 text-white py-14 sm:py-20">
	<div class="tea-container grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
		<div class="lg:col-span-7 space-y-6">
			<span class="inline-flex items-center gap-2 bg-brand-700/30 border border-brand-600/40 text-rose-200 text-xs font-semibold px-3 py-1.5 rounded-full">
				نمایندگی رسمی سیم و کابل خراسان (افشارنژاد)
			</span>
			<h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
				تأمین مستقیم سیم و کابل <span class="text-rose-300">افشارنژاد خراسان</span> برای پروژه‌های صنعتی و ساختمانی
			</h1>
			<p class="text-slate-300 text-base sm:text-lg leading-8 max-w-2xl">
				دریافت سریع لیست قیمت به‌روز کارخانه، بررسی دیتاشیت‌های فنی استاندارد و ثبت آنلاین درخواست پیش‌فاکتور با پاسخگویی فوری کارشناسان فروش تأمین الکتریک البرز.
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
					کاتالوگ و دیتاشیت‌ها
				</a>
			</div>
		</div>

		<!-- کارت وضعیت لیست قیمت روز -->
		<div class="lg:col-span-5">
			<div class="bg-white text-slate-800 rounded-2xl p-6 shadow-2xl border border-slate-200 space-y-4">
				<div class="flex items-center justify-between border-b border-slate-100 pb-3">
					<div>
						<div class="text-xs text-slate-500">استعلام سریع</div>
						<h2 class="text-lg font-extrabold text-slate-900">لیست قیمت روز افشارنژاد</h2>
					</div>
					<span class="bg-brand-50 text-brand-700 text-xs font-bold px-3 py-1 rounded-full border border-brand-200">
						بروزرسانی: <?php echo esc_html( $price_settings['updated_at'] ?? 'امروز' ); ?>
					</span>
				</div>
				<p class="text-sm text-slate-600 leading-7">
					نرخ‌های روزانه بر اساس لیست پایه کارخانه و ضریب مصوب امروز به‌صورت خودکار محاسبه شده‌اند.
				</p>
				<div class="grid grid-cols-2 gap-3 text-center">
					<div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
						<div class="text-xs text-slate-500">تاریخ لیست پایه</div>
						<div class="font-bold text-slate-900 mt-1"><?php echo esc_html( $price_settings['base_list_date'] ?? '1405/07/15' ); ?></div>
					</div>
					<div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
						<div class="text-xs text-slate-500">تنوع سایز و مقطع</div>
						<div class="font-bold text-brand-700 mt-1">+۱۱۰ ردیف فعال</div>
					</div>
				</div>
				<a href="<?php echo esc_url( tea_page_url( 'price-list' ) ); ?>"
				   class="block w-full text-center bg-slate-900 hover:bg-brand-700 text-white font-bold py-3 rounded-xl transition">
					ورود به جدول کامل قیمت و جستجوی سایز
				</a>
			</div>
		</div>
	</div>
</section>

<!-- مزایای کلیدی -->
<section class="tea-container -mt-7 relative z-10">
	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
		<?php
		$features = [
			[ 'title' => 'ضمانت اصالت کالا', 'desc' => 'عرضه مستقیم سیم و کابل استاندارد خراسان افشارنژاد' ],
			[ 'title' => 'دیتاشیت فنی کامل', 'desc' => 'مشخصات دقیق مهندسی و فایل PDF استاندارد برای هر محصول' ],
			[ 'title' => 'لیست قیمت به‌روز', 'desc' => 'بروزرسانی صبحگاهی نرخ‌ها با درصد دقیق روزانه' ],
			[ 'title' => 'پیش‌فاکتور سریع', 'desc' => 'بررسی و ارسال پیش‌فاکتور رسمی برای پروژه‌ها و همکاران' ],
		];
		foreach ( $features as $f ) : ?>
			<div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
				<h3 class="font-bold text-slate-900 text-sm mb-1.5"><?php echo esc_html( $f['title'] ); ?></h3>
				<p class="text-xs text-slate-600 leading-6"><?php echo esc_html( $f['desc'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<!-- دسته‌بندی محصولات کاتالوگ -->
<section class="tea-container py-14">
	<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
		<div>
			<span class="text-xs font-bold text-brand-700">کاتالوگ فنی محصولات</span>
			<h2 class="text-2xl font-extrabold text-slate-900 mt-1">دسته‌بندی سیم و کابل افشارنژاد</h2>
		</div>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'tea_product' ) ); ?>" class="text-sm font-bold text-brand-700 hover:underline">
			مشاهده همه محصولات ←
		</a>
	</div>

	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
		<?php foreach ( $categories as $cat_name ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'cat_filter', urlencode( $cat_name ), tea_page_url( 'price-list' ) ) ); ?>"
			   class="group bg-white rounded-2xl p-6 border border-slate-200 hover:border-brand-700 shadow-sm hover:shadow-md transition flex flex-col justify-between">
				<div>
					<div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center font-extrabold mb-4 group-hover:bg-brand-700 group-hover:text-white transition">
						⚡
					</div>
					<h3 class="font-bold text-slate-900 text-base group-hover:text-brand-700 transition"><?php echo esc_html( $cat_name ); ?></h3>
					<p class="text-xs text-slate-500 mt-2 leading-6">مشاهده سایزبندی، قیمت روز و مشخصات فنی</p>
				</div>
				<span class="text-xs font-semibold text-brand-700 mt-4 inline-block">بررسی لیست قیمت ←</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<!-- بنر درخواست پیش‌فاکتور -->
<section class="tea-container pb-14">
	<div class="bg-slate-900 text-white rounded-2xl p-8 sm:p-10 flex flex-col lg:flex-row items-center justify-between gap-6">
		<div class="space-y-2 max-w-2xl">
			<h2 class="text-2xl font-extrabold">لیست خرید پروژه دارید؟</h2>
			<p class="text-slate-300 text-sm sm:text-base leading-7">
				سایزها و متراژ مورد نیاز خود را در فرم پیش‌فاکتور وارد کنید یا فایل لیست را آپلود نمایید تا تیم فروش تأمین الکتریک البرز در کوتاه‌ترین زمان پیش‌فاکتور را برای شما ارسال کند.
			</p>
		</div>
		<a href="<?php echo esc_url( tea_page_url( 'proforma' ) ); ?>"
		   class="bg-brand-700 hover:bg-brand-600 text-white font-bold px-7 py-4 rounded-xl whitespace-nowrap shadow-lg transition">
			ارسال لیست و درخواست پیش‌فاکتور
		</a>
	</div>
</section>

<!-- آخرین مقالات و راهنماهای فنی -->
<?php
$recent_posts = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3 ] );
if ( $recent_posts->have_posts() ) : ?>
<section class="tea-container pb-14">
	<div class="flex items-end justify-between mb-6">
		<div>
			<span class="text-xs font-bold text-brand-700">دانشنامه تخصصی</span>
			<h2 class="text-2xl font-extrabold text-slate-900 mt-1">مقالات و راهنمای انتخاب سیم و کابل</h2>
		</div>
	</div>
	<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
		<?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post(); ?>
			<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" class="block h-44 overflow-hidden">
						<?php the_post_thumbnail( 'medium_large', [ 'class' => 'w-full h-full object-cover' ] ); ?>
					</a>
				<?php endif; ?>
				<div class="p-5 flex-1 flex flex-col justify-between space-y-3">
					<div>
						<h3 class="font-bold text-slate-900 text-base leading-7">
							<a href="<?php the_permalink(); ?>" class="hover:text-brand-700 transition"><?php the_title(); ?></a>
						</h3>
						<p class="text-xs text-slate-600 mt-2 leading-6"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
					<a href="<?php the_permalink(); ?>" class="text-xs font-bold text-brand-700 hover:underline">مطالعه مقاله ←</a>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); ?>
	</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
