<?php
/**
 * Template Name: تاییدیه نمایندگی
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images/';
?>
<main class="tea-container py-10">
	<div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm max-w-5xl mx-auto space-y-8">
		<div class="border-b border-slate-100 pb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
			<div>
				<span class="text-xs font-bold text-brand-700">تضمین اصالت کالا و فروش مستقیم از کارخانه</span>
				<h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">تاییدیه رسمی عاملیت فروش شرکت صنعتی الکتریک خراسان (افشارنژاد)</h1>
			</div>
			<a href="https://khorasanelectric.com/sales_partner/agent-tamin-electric-alborz/" target="_blank" rel="noopener"
			   class="bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold px-5 py-3 rounded-xl whitespace-nowrap shadow transition">
				مشاهده استعلام آنلاین در سایت خراسان الکتریک ↗
			</a>
		</div>

		<div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-6 space-y-3">
			<h2 class="text-base font-extrabold text-brand-800">تأییدیه رسمی در وب‌سایت کارخانه افشارنژاد</h2>
			<p class="text-sm sm:text-base text-slate-700 leading-8">
				شرکت <strong>تأمین الکتریک البرز</strong> (شماره ثبت: <strong>۵۹۱۲۴۷</strong>) به مدیریت <strong>جناب آقای میلاد صفاری</strong>، به‌صورت رسمی در پورتال شرکت صنعتی الکتریک خراسان (افشارنژاد) به‌عنوان <strong>عامل فروش رسمی</strong> ثبت و تأیید گردیده است. مشتریان، پیمانکاران و کارفرمایان محترم می‌توانند تمامی اقلام سیم و کابل افشارنژاد را با ضمانت ۱۰۰٪ اصالت، تاییدیه استاندارد ملی و پیش‌فاکتور رسمی از مجموعه ما تهیه نمایند.
			</p>
			<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-xs">
				<div class="bg-white p-3 rounded-xl border border-rose-100"><strong>تلفن فروش:</strong> <span dir="ltr">021-33113024 / 021-33113027</span></div>
				<div class="bg-white p-3 rounded-xl border border-rose-100"><strong>واتساپ و بله:</strong> <span dir="ltr">09107033357</span></div>
				<div class="bg-white p-3 rounded-xl border border-rose-100"><strong>آدرس:</strong> لاله‌زار شمالی، کوچه مهنا، پلاک ۲</div>
			</div>
		</div>

		<div class="space-y-6">
			<div>
				<h3 class="text-base font-bold text-slate-900 mb-3">۱. پروفایل رسمی تأمین الکتریک البرز در سایت الکتریک خراسان</h3>
				<div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
					<img src="<?php echo esc_url( $img_uri . 'khorasan-agent-profile.png' ); ?>"
						 alt="تاییدیه رسمی عامل فروش تامین الکتریک البرز در سایت خراسان الکتریک" class="w-full h-auto">
				</div>
			</div>

			<div>
				<h3 class="text-base font-bold text-slate-900 mb-3">۲. ثبت در فهرست عاملین فروش رسمی شرکت صنعتی الکتریک خراسان</h3>
				<div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
					<img src="<?php echo esc_url( $img_uri . 'khorasan-agents-list.png' ); ?>"
						 alt="فهرست عاملین فروش رسمی خراسان الکتریک" class="w-full h-auto">
				</div>
			</div>

			<div>
				<h3 class="text-base font-bold text-slate-900 mb-3">۳. گواهینامه‌ها و استانداردهای کیفیت کارخانه افشارنژاد</h3>
				<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
					<?php foreach ( [
						[ 'img' => 'cert-inso.webp', 'title' => 'نشان استاندارد ملی ایران' ],
						[ 'img' => 'cert-naci.webp', 'title' => 'تایید صلاحیت آزمایشگاه NACI' ],
						[ 'img' => 'cert-mtic.webp', 'title' => 'ISO 9001:2015 MTIC' ],
						[ 'img' => 'cert-tech.webp', 'title' => 'گواهینامه فنی محصول' ],
					] as $cert ) : ?>
						<div class="bg-slate-50 rounded-xl p-3 border border-slate-200 text-center space-y-2">
							<img src="<?php echo esc_url( $img_uri . $cert['img'] ); ?>" alt="<?php echo esc_attr( $cert['title'] ); ?>" class="w-full h-40 object-contain bg-white rounded-lg p-1 border border-slate-100">
							<div class="text-xs font-bold text-slate-800"><?php echo esc_html( $cert['title'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<?php while ( have_posts() ) : the_post(); ?>
			<div class="text-sm text-slate-700 leading-8"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
