<?php
/**
 * Auto-seeds the full Afsharnejad Khorasan product catalog (110+ individual sizes + specialized families)
 * with unique SEO descriptions, technical specs, and clean watermark-free studio images.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Catalog_Seeder {

	const OPT_SEEDED = 'tea_catalog_seeded_v5';

	public static function init() {
		add_action( 'init', [ __CLASS__, 'maybe_seed_catalog' ], 20 );
	}

	public static function maybe_seed_catalog() {
		if ( get_option( self::OPT_SEEDED ) ) {
			return;
		}
		if ( ! post_type_exists( 'tea_product' ) ) {
			return;
		}
		self::seed_products();
		update_option( self::OPT_SEEDED, '1', false );
	}

	private static function get_category_specs_template( $category ) {
		$map = [
			'سیم افشان' => [
				'standard'   => 'ISIRI 607-02 / IEC 60227-3 (H07V-K)',
				'voltage'    => '450/750 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵ (ISIRI 3084)',
				'insulation' => 'PVC نوع C مقاوم در برابر شعله',
				'image'      => 'product-sim-afshan.jpg',
				'desc'       => 'مناسب سیم‌کشی ساختمان، تابلوهای برق و لوله‌گذاری با انعطاف‌پذیری بالا و خلوص مس ۹۹.۹٪.',
			],
			'کابل افشان' => [
				'standard'   => 'ISIRI 607-05 / IEC 60227-5 (NYMHY)',
				'voltage'    => '300/500 ولت تا 450/750 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'PVC/D و روکش نهایی PVC/ST5',
				'image'      => 'product-cable-afshan.jpg',
				'desc'       => 'کابل چندرشته‌ای انعطاف‌پذیر افشارنژاد برای اتصال تجهیزات برقی، ماشین‌آلات و تاسیسات ساختمانی.',
			],
			'کابل زمینی' => [
				'standard'   => 'ISIRI 3569-1 / IEC 60502-1 (NYY)',
				'voltage'    => '0.6/1 کیلوولت',
				'conductor'  => 'مس آنیل‌شده کلاس ۱ یا کلاس ۲',
				'insulation' => 'PVC/A و روکش بیرونی مقاوم در برابر رطوبت و UV',
				'image'      => 'product-cable-zamini.jpg',
				'desc'       => 'کابل قدرت فشار ضعیف افشارنژاد مناسب دفن مستقیم در خاک، داکت، سینی کابل و شبکه‌های توزیع.',
			],
			'کابل کولری' => [
				'standard'   => 'ISIRI 607-05',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'PVC مقاوم در برابر رطوبت و تابش آفتاب',
				'image'      => 'product-cable-afshan.jpg',
				'desc'       => 'کابل استاندارد مخصوص تغذیه و فرمان کولرهای آبی با رشته‌های کد رنگی مجزا.',
			],
			'کابل افشان شیلدار' => [
				'standard'   => 'VDE 0250 / IEC 60227 (NYSLYCY)',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵ + شیلد بافته مسی',
				'insulation' => 'PVC مقاوم در برابر روغن و نویز الکترومغناطیسی',
				'image'      => 'product-cable-shielded.jpg',
				'desc'       => 'کابل فرمان و ابزار دقیق شیلدار افشارنژاد جهت انتقال بدون نویز سیگنال در مجاورت اینورترها و موتورها.',
			],
			'کابل افشان دو روکشه' => [
				'standard'   => 'ISIRI 3569-1 / IEC 60245',
				'voltage'    => '0.6/1 کیلوولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'عایق و روکش مضاعف مقاوم در برابر سایش',
				'image'      => 'product-cable-zamini.jpg',
				'desc'       => 'کابل تک‌رشته افشان دو روکشه مناسب تابلوهای قدرت، دستگاه‌های جوش و اتصالات جریان بالا.',
			],
			'کابل مخابراتی هوایی' => [
				'standard'   => 'استاندارد مخابرات ایران / VDE 0816',
				'voltage'    => 'ارتباطی / سیگنال',
				'conductor'  => 'مس آنیل‌شده 0.6 میلی‌متر',
				'insulation' => 'PE / PVC مقاوم در برابر اشعه UV',
				'image'      => 'product-cable-shielded.jpg',
				'desc'       => 'کابل مخابراتی و ارتباطی افشارنژاد با افت سیگنال ناچیز برای خطوط تلفن، آیفون و سیستم‌های نظارتی.',
			],
		];

		return $map[ $category ] ?? $map['کابل افشان'];
	}

	public static function seed_products() {
		@set_time_limit( 60 );
		$products = [];

		// ۱. تولید خودکار بیش از ۱۱۰ محصول مجزا از روی لیست رسمی سایزهای افشارنژاد
		$json_file = TEA_CORE_PATH . 'data/afsharnejad-base-prices.json';
		if ( file_exists( $json_file ) ) {
			$items = json_decode( file_get_contents( $json_file ), true );
			if ( is_array( $items ) ) {
				foreach ( $items as $item ) {
					$cat  = $item['category'] ?? '';
					$size = $item['size'] ?? '';
					if ( '' === $cat || '' === $size ) {
						continue;
					}
					$tpl   = self::get_category_specs_template( $cat );
					$title = sprintf( '%s %s خراسان افشارنژاد', $cat, $size );

					$products[] = [
						'title'       => $title,
						'category'    => $cat,
						'price_cat'   => $cat,
						'price_size'  => $size,
						'excerpt'     => sprintf( '%s با سطح مقطع %s میلی‌متر مربع؛ %s', $title, $size, $tpl['desc'] ),
						'content'     => sprintf( '%s تولید شرکت صنعتی الکتریک خراسان (افشارنژاد) مطابق استاندارد %s با هادی مس خالص عرضه می‌شود. %s برای دریافت فایل دیتاشیت فنی و ثبت سفارش با بخش فروش تأمین الکتریک البرز تماس بگیرید.', $title, $tpl['standard'], $tpl['desc'] ),
						'standard'    => $tpl['standard'],
						'voltage'     => $tpl['voltage'],
						'conductor'   => $tpl['conductor'],
						'insulation'  => $tpl['insulation'],
						'extra_specs' => sprintf( "سایز / سطح مقطع : %s میلی‌متر مربع\nبرند سازنده : شرکت صنعتی الکتریک خراسان (افشارنژاد)\nحداکثر دمای مجاز هادی : 70 درجه سانتی‌گراد", $size ),
						'image'       => $tpl['image'],
					];
				}
			}
		}

		// ۲. افزودن خانواده‌های تخصصی تکمیلی (مفتولی، نیمه‌افشان، XLPE، آرموردار، فرمان، ضد حریق و سیلیکونی)
		$specialized = [
			[
				'title'       => 'سیم مفتولی (خشک) خراسان افشارنژاد (NYA)',
				'category'    => 'سیم مفتولی',
				'excerpt'     => 'سیم تک‌رشته مفتولی کلاس ۱ مناسب تابلوهای توزیع، سیم‌کشی ثابت داخل لوله و مدارهای روشنایی.',
				'content'     => 'سیم مفتولی افشارنژاد با هادی مسی تک‌لایه آنیل‌شده کلاس ۱ تولید شده و برای نصب ثابت در تابلوهای برق صنعتی و ترمینال‌ها بهترین پایداری مکانیکی را ارائه می‌دهد.',
				'standard'    => 'ISIRI 607-01 / IEC 60227-3 (H07V-U)',
				'voltage'     => '450/750 ولت',
				'conductor'   => 'مس آنیل‌شده مفتولی کلاس ۱',
				'insulation'  => 'PVC نوع C',
				'extra_specs' => "بازه سطح مقطع : 1.5 تا 16 میلی‌متر مربع\nمحدوده دمای کاری : -30 تا +70 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
			[
				'title'       => 'سیم نیمه‌افشان خراسان افشارنژاد (H07V-R)',
				'category'    => 'سیم نیمه‌افشان',
				'excerpt'     => 'سیم با هادی تابیده‌شده کلاس ۲ مناسب انشعابات تابلوهای قدرت و مسیرهای ثابت با آمپراژ بالا.',
				'content'     => 'سیم نیمه‌افشان خراسان افشارنژاد با رشته‌های مس تابیده‌شده کلاس ۲، گزینه‌ای مطمئن برای تغذیه اصلی تابلوهای برق در پروژه‌های ساختمانی و صنعتی است.',
				'standard'    => 'ISIRI 607-02 / H07V-R',
				'voltage'     => '450/750 ولت',
				'conductor'   => 'مس آنیل‌شده تابیده کلاس ۲',
				'insulation'  => 'PVC نوع C',
				'extra_specs' => "بازه سطح مقطع : 6 تا 240 میلی‌متر مربع\nحداکثر دمای مجاز هادی : 70 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
			[
				'title'       => 'کابل قدرت XLPE زمینی خراسان افشارنژاد (N2XY)',
				'category'    => 'کابل زمینی',
				'excerpt'     => 'کابل قدرت با عایق پلی‌اتیلن کراس‌لینک‌شده (XLPE) جهت تحمل جریان بالاتر و دمای کاری تا ۹۰ درجه.',
				'content'     => 'کابل‌های N2XY افشارنژاد به دلیل بهره‌گیری از عایق XLPE، ظرفیت حمل جریان بالاتری نسبت به کابل‌های PVC هم‌سایز دارند و در دمای اتصال کوتاه تا ۲۵۰ درجه پایدار می‌مانند.',
				'standard'    => 'ISIRI 3569-1 / IEC 60502-1',
				'voltage'     => '0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده کلاس ۱ یا ۲',
				'insulation'  => 'پلی‌اتیلن کراس‌لینک‌شده (XLPE) + روکش PVC',
				'extra_specs' => "حداکثر دمای کارکرد : 90 درجه سانتی‌گراد\nدمای اتصال کوتاه : 250 درجه سانتی‌گراد",
				'image'       => 'product-cable-zamini.jpg',
			],
			[
				'title'       => 'کابل قدرت زره‌دار (آرموردار) خراسان افشارنژاد (NYRY / NYBY)',
				'category'    => 'کابل زمینی',
				'excerpt'     => 'کابل قدرت مسلح به زره فولادی گالوانیزه جهت محافظت در برابر ضربه، فشار خاک و جوندگان.',
				'content'     => 'کابل‌های آرموردار افشارنژاد در دو نوع زره مفتولی (NYRY) و زره نواری (NYBY) با عایق PVC یا XLPE تولید می‌شوند و برای محیط‌های صنعتی سخت بهترین امنیت را فراهم می‌کنند.',
				'standard'    => 'ISIRI 3569-1 / IEC 60502-1',
				'voltage'     => '0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده کلاس ۱ یا ۲',
				'insulation'  => 'PVC یا XLPE + زره فولادی گالوانیزه',
				'extra_specs' => "نوع زره : مفتول فولادی (SWA) یا نوار فولادی (STA)\nکاربرد : پتروشیمی، معادن و زیرسازی صنعتی",
				'image'       => 'product-cable-armored.jpg',
			],
			[
				'title'       => 'کابل فرمان و کنترل خراسان افشارنژاد (NYSLY)',
				'category'    => 'کابل افشان',
				'excerpt'     => 'کابل چندرشته‌ای افشان شماره‌دار مخصوص مدارهای فرمان، اتوماسیون صنعتی و تابلوهای PLC.',
				'content'     => 'کابل فرمان NYSLY افشارنژاد با رشته‌های مشکی شماره‌گذاری‌شده، عیب‌یابی و سیم‌بندی خطوط اتوماسیون و تابلوهای کنترل را بسیار سریع و استاندارد می‌کند.',
				'standard'    => 'VDE 0250 / IEC 60227',
				'voltage'     => '300/500 ولت',
				'conductor'   => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation'  => 'PVC مقاوم در برابر روغن',
				'extra_specs' => "تعداد رشته : 2 تا 61 رشته\nشناسایی رشته‌ها : شماره‌گذاری سفید روی عایق مشکی",
				'image'       => 'product-cable-afshan.jpg',
			],
			[
				'title'       => 'کابل هالوژن‌فری و ضد حریق خراسان افشارنژاد (LSOH / Fire Resistant)',
				'category'    => 'کابل تخصصی و ضد حریق',
				'excerpt'     => 'کابل کم‌دود و بدون گازهای سمی هالوژن همراه با نوار میکا برای مدارهای اضطراری و اعلام حریق.',
				'content'     => 'کابل‌های ضد حریق و LSOH افشارنژاد هنگام آتش‌سوزی دود غلیظ و گازهای سمی منتشر نمی‌کنند و در مدل‌های دارای نوار میکا، برق‌رسانی مدارهای حیاتی را در حریق حفظ می‌نمایند.',
				'standard'    => 'IEC 60331 / IEC 60332 / IEC 61034',
				'voltage'     => '450/750 ولت تا 0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده + نوار میکا',
				'insulation'  => 'پلیمر هالوژن‌فری کم‌دود (LSZH)',
				'extra_specs' => "گازهای خورنده : صفر درصد\nمقاومت حریق : حفظ عملکرد تا 180 دقیقه در 750 درجه",
				'image'       => 'product-cable-fire.jpg',
			],
			[
				'title'       => 'سیم و کابل سیلیکونی نسوز خراسان افشارنژاد (SIF / SIHF)',
				'category'    => 'کابل تخصصی و ضد حریق',
				'excerpt'     => 'سیم و کابل مقاوم در برابر حرارت بالا (تا ۱۸۰ درجه سانتی‌گراد) مناسب کوره‌ها و صنایع فولاد.',
				'content'     => 'سیم و کابل‌های سیلیکونی افشارنژاد با عایق لاستیک سیلیکون انعطاف‌پذیر، در برابر دمای مداوم ۱۸۰ درجه سانتی‌گراد و سرمای ۶۰- درجه مقاوم هستند.',
				'standard'    => 'VDE 0250 / IEC 60245',
				'voltage'     => '300/500 ولت',
				'conductor'   => 'مس قلع‌اندود افشان کلاس ۵',
				'insulation'  => 'لاستیک سیلیکون مقاوم در برابر حرارت',
				'extra_specs' => "محدوده دمای کاری : -60 تا +180 درجه سانتی‌گراد\nکاربرد : صنایع فولاد، کوره‌ها و المنت‌ها",
				'image'       => 'product-cable-fire.jpg',
			],
			[
				'title'       => 'گرانول PVC و عایق کابل خراسان افشارنژاد',
				'category'    => 'گرانول',
				'excerpt'     => 'گرانول‌های تخصصی PVC و آمیزه‌های پلیمری با گرید عایق و روکش مخصوص تولید سیم و کابل استاندارد.',
				'content'     => 'واحد تولید کامپاند و گرانول شرکت صنعتی الکتریک خراسان (افشارنژاد) با فرمولاسیون استاندارد برای تولید عایق (PVC/A, PVC/C, PVC/D) و روکش مقاوم کابل‌های ساختمانی و قدرت (PVC/ST1, PVC/ST5) فعالیت می‌کند.',
				'standard'    => 'ISIRI 607 / IEC 60227 / IEC 60502',
				'voltage'     => 'مواد اولیه پلیمری',
				'conductor'   => '—',
				'insulation'  => 'کامپاند PVC عایقی و روکشی',
				'extra_specs' => "کاربرد : اکستروژن عایق و روکش سیم و کابل\nمقاومت حرارتی : تا 70 و 90 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
		];

		$all_products = array_merge( $products, $specialized );

		foreach ( $all_products as $item ) {
			$existing = get_page_by_title( $item['title'], OBJECT, 'tea_product' );
			if ( $existing ) {
				update_post_meta( $existing->ID, '_tea_default_image', $item['image'] );
				if ( ! empty( $item['price_cat'] ) ) {
					update_post_meta( $existing->ID, '_tea_price_cat', $item['price_cat'] );
					update_post_meta( $existing->ID, '_tea_price_size', $item['price_size'] );
				}
				continue;
			}

			$post_id = wp_insert_post( [
				'post_type'    => 'tea_product',
				'post_title'   => $item['title'],
				'post_excerpt' => $item['excerpt'],
				'post_content' => $item['content'],
				'post_status'  => 'publish',
			] );

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				wp_set_object_terms( $post_id, $item['category'], 'tea_product_cat' );
				update_post_meta( $post_id, '_tea_standard', $item['standard'] );
				update_post_meta( $post_id, '_tea_voltage', $item['voltage'] );
				update_post_meta( $post_id, '_tea_conductor', $item['conductor'] );
				update_post_meta( $post_id, '_tea_insulation', $item['insulation'] );
				update_post_meta( $post_id, '_tea_extra_specs', $item['extra_specs'] );
				update_post_meta( $post_id, '_tea_default_image', $item['image'] );
				if ( ! empty( $item['price_cat'] ) ) {
					update_post_meta( $post_id, '_tea_price_cat', $item['price_cat'] );
					update_post_meta( $post_id, '_tea_price_size', $item['price_size'] );
				}
			}
		}
	}
}
