<?php
/**
 * Auto-seeds the full Afsharnejad Khorasan product catalog (115+ products with rich structured descriptions)
 * plus sample blog articles so the site looks complete out of the box.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Catalog_Seeder {

	const OPT_SEEDED = 'tea_catalog_seeded_v11';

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
		self::seed_sample_blogs();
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
				'apps'       => 'سیم‌کشی داخلی تابلوهای توزیع و فرمان، لوله‌گذاری توکار و روکار ساختمان‌ها، سیستم‌های روشنایی و تغذیه تجهیزات الکتریکی.',
			],
			'کابل افشان' => [
				'standard'   => 'ISIRI 607-05 / IEC 60227-5 (NYMHY)',
				'voltage'    => '300/500 ولت تا 450/750 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'PVC/D و روکش نهایی PVC/ST5',
				'image'      => 'product-cable-afshan.jpg',
				'desc'       => 'کابل چندرشته‌ای انعطاف‌پذیر افشارنژاد برای اتصال تجهیزات برقی، ماشین‌آلات و تاسیسات ساختمانی.',
				'apps'       => 'تغذیه دستگاه‌های صنعتی سبک و سنگین، موتورهای الکتریکی، کارگاه‌ها، سینی کابل و اتصالات نیازمند شعاع خمش بالا.',
			],
			'کابل زمینی' => [
				'standard'   => 'ISIRI 3569-1 / IEC 60502-1 (NYY)',
				'voltage'    => '0.6/1 کیلوولت',
				'conductor'  => 'مس آنیل‌شده کلاس ۱ یا کلاس ۲',
				'insulation' => 'PVC/A و روکش بیرونی مقاوم در برابر رطوبت و UV',
				'image'      => 'product-cable-zamini.jpg',
				'desc'       => 'کابل قدرت فشار ضعیف افشارنژاد مناسب دفن مستقیم در خاک، داکت، سینی کابل و شبکه‌های توزیع.',
				'apps'       => 'شبکه‌های توزیع برق شهری و صنعتی، دفن مستقیم در زمین، عبور از کانال‌ها، رایزر برج‌ها و تغذیه تابلوهای اصلی.',
			],
			'کابل کولری' => [
				'standard'   => 'ISIRI 607-05',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'PVC مقاوم در برابر رطوبت و تابش آفتاب',
				'image'      => 'product-cable-afshan.jpg',
				'desc'       => 'کابل استاندارد مخصوص تغذیه و فرمان کولرهای آبی با رشته‌های کد رنگی مجزا.',
				'apps'       => 'اتصال کلید دوپل کولر آبی به موتور و پمپ آب روی پشت‌بام و فضاهای باز در معرض نور آفتاب و رطوبت.',
			],
			'کابل افشان شیلدار' => [
				'standard'   => 'VDE 0250 / IEC 60227 (NYSLYCY)',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵ + شیلد بافته مسی',
				'insulation' => 'PVC مقاوم در برابر روغن و نویز الکترومغناطیسی',
				'image'      => 'product-cable-shielded.jpg',
				'desc'       => 'کابل فرمان و ابزار دقیق شیلدار افشارنژاد جهت انتقال بدون نویز سیگنال در مجاورت اینورترها و موتورها.',
				'apps'       => 'اتصال سنسورها، ترانسمیترها، PLC، درایوهای کنترل دور (اینورتر) و خطوط ابزار دقیق کارخانجات.',
			],
			'کابل افشان دو روکشه' => [
				'standard'   => 'ISIRI 3569-1 / IEC 60245',
				'voltage'    => '0.6/1 کیلوولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation' => 'عایق و روکش مضاعف مقاوم در برابر سایش',
				'image'      => 'product-cable-zamini.jpg',
				'desc'       => 'کابل تک‌رشته افشان دو روکشه مناسب تابلوهای قدرت، دستگاه‌های جوش و اتصالات جریان بالا.',
				'apps'       => 'اتصالات متحرک جریان بالا، باس‌داکت‌ها، ترانسفورماتورهای جوشکاری و تغذیه موقت کارگاهی.',
			],
			'کابل مخابراتی هوایی' => [
				'standard'   => 'استاندارد مخابرات ایران / VDE 0816',
				'voltage'    => 'ارتباطی / سیگنال',
				'conductor'  => 'مس آنیل‌شده 0.6 میلی‌متر',
				'insulation' => 'PE / PVC مقاوم در برابر اشعه UV',
				'image'      => 'product-cable-shielded.jpg',
				'desc'       => 'کابل مخابراتی و ارتباطی افشارنژاد با افت سیگنال ناچیز برای خطوط تلفن، آیفون و سیستم‌های نظارتی.',
				'apps'       => 'شبکه‌های تلفن هوایی و داکتی، سیستم‌های آیفون تصویری، اینترکام و خطوط انتقال سیگنال ساختمانی.',
			],
			'کابل افشان شیلدار اعلام حریق' => [
				'standard'   => 'IEC 60332 / EN 50200 / LSHF',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵ + شیلد فویل آلومینیوم و بافته مس (CWB)',
				'insulation' => 'عایق XLPE و روکش هالوژن‌فری کم‌دود (LSHF)',
				'image'      => 'product-cable-fire.jpg',
				'desc'       => 'کابل اعلام حریق افشان شیلدار با ساختار CU/XLPE/AL-pet/CWB/LSHF، مقاوم در برابر نویز و فاقد گازهای سمی هنگام آتش‌سوزی.',
				'apps'       => 'سیستم‌های اعلام حریق متعارف و آدرس‌پذیر، دتکتورهای دود و حرارت و مدارهای کنترلی ساختمان‌های حساس.',
			],
			'کابل افشان شیلدار ضد حریق (با نوار میکا)' => [
				'standard'   => 'IEC 60331 / IEC 60332 / LSHF',
				'voltage'    => '0.6/1 کیلوولت',
				'conductor'  => 'مس آنیل‌شده افشان کلاس ۵ + نوار میکا (MGT) + شیلد CWB',
				'insulation' => 'عایق XLPE و روکش هالوژن‌فری کم‌دود (LSHF)',
				'image'      => 'product-cable-fire.jpg',
				'desc'       => 'کابل ضد حریق با نوار میکا (Mica Glass Tape) و ساختار CU/MGT/XLPE/AL-Pet/CWB/LSHF جهت تداوم جریان برق در حریق.',
				'apps'       => 'مدارهای حیاتی اعلام و اطفای حریق، آسانسورهای اضطراری، فن‌های اگزاست و سیستم‌های روشنایی اضطراری.',
			],
			'کابل مفتولی مقاوم به حريق (تاییدیه آتش‌نشانی)' => [
				'standard'   => 'BS 6387 CWZ / EN 50200 (تاییدیه آتش‌نشانی)',
				'voltage'    => '300/500 ولت',
				'conductor'  => 'مس آنیل‌شده مفتولی کلاس ۱ + نوار میکا + هادی محافظ مدار (CPC)',
				'insulation' => 'عایق سیلیکون سرامیکی SiR(HTV) + فویل آلومینیوم + روکش LSHF',
				'image'      => 'product-cable-fire.jpg',
				'desc'       => 'کابل مقاوم به حریق دارای تاییدیه آتش‌نشانی با ساختار پیشرفته Cu/MGT/SiR(HTV)/CPC/AL-foil/LSHF.',
				'apps'       => 'پروژه‌های مشمول تاییدیه آتش‌نشانی، برج‌ها، بیمارستان‌ها، مراکز تجاری، مترو و اماکن عمومی پرجمعیت.',
			],
			'کابل شبکه و KNX و کواکسیال' => [
				'standard'   => 'ISO/IEC 11801 / TIA-568 / KNX',
				'voltage'    => 'انتقال دیتا و سیگنال (تا 300/300 ولت در KNX)',
				'conductor'  => 'مس خالص مفتولی کلاس ۱ (23 AWG / 0.8mm)',
				'insulation' => 'روکش PVC یا هالوژن‌فری LSHF',
				'image'      => 'product-cable-shielded.jpg',
				'desc'       => 'کابل‌های شبکه Cat 6 (شیلدار SF/UTP و بدون شیلد U/UTP)، کابل هوشمندسازی ساختمان KNX و کواکسیال RG6/U افشارنژاد.',
				'apps'       => 'شبکه‌های کامپیوتری پرسرعت، سیستم‌های هوشمندسازی ساختمان (BMS / KNX)، دوربین مداربسته و آنتن مرکزی.',
			],
		];

		return $map[ $category ] ?? $map['کابل افشان'];
	}

	private static function build_rich_content( $title, $tpl, $size_text = '' ) {
		$html  = '<h3>معرفی محصول</h3>';
		$html .= '<p>' . esc_html( $title ) . ' از تولیدات استاندارد شرکت صنعتی الکتریک خراسان (افشارنژاد) است که با استفاده از مس الکترولیت با خلوص ۹۹.۹٪ و آمیزه‌های پلیمری مرغوب تولید می‌شود. ' . esc_html( $tpl['desc'] ) . '</p>';
		$html .= '<h3>ساختار و ویژگی‌های فنی</h3>';
		$html .= '<ul>';
		$html .= '<li><strong>استاندارد تولید:</strong> ' . esc_html( $tpl['standard'] ) . '</li>';
		$html .= '<li><strong>ولتاژ نامی:</strong> ' . esc_html( $tpl['voltage'] ) . '</li>';
		$html .= '<li><strong>ساختار هادی:</strong> ' . esc_html( $tpl['conductor'] ) . '</li>';
		$html .= '<li><strong>عایق و روکش:</strong> ' . esc_html( $tpl['insulation'] ) . '</li>';
		if ( $size_text ) {
			$html .= '<li><strong>سایز / سطح مقطع:</strong> ' . esc_html( $size_text ) . ' میلی‌متر مربع</li>';
		}
		$html .= '</ul>';
		$html .= '<h3>کاربردهای اصلی</h3>';
		$html .= '<p>' . esc_html( $tpl['apps'] ) . '</p>';
		$html .= '<h3>تضمین اصالت و سفارش از تأمین الکتریک البرز</h3>';
		$html .= '<p>تمامی محصولات عرضه‌شده توسط شرکت تأمین الکتریک البرز (عامل فروش رسمی الکتریک خراسان) دارای تاییدیه سازمان ملی استاندارد ایران و ضمانت اصالت کارخانه هستند. برای استعلام قیمت روز (فاکتور رسمی و غیررسمی) می‌توانید از صفحه لیست قیمت یا فرم درخواست پیش‌فاکتور استفاده نمایید.</p>';
		return $html;
	}

	private static function local_pdf_url( $filename ) {
		$filename = basename( (string) $filename );
		if ( '' !== $filename && file_exists( TEA_CORE_PATH . 'assets/datasheets/' . $filename ) ) {
			return TEA_CORE_URL . 'assets/datasheets/' . $filename;
		}
		return '';
	}

	/**
	 * Load extracted Afsharnejad datasheets & technical specs from local JSON.
	 */
	private static function load_datasheet_map() {
		$file = TEA_CORE_PATH . 'data/afsharnejad-specs.json';
		if ( ! file_exists( $file ) ) {
			return [];
		}
		$rows = json_decode( file_get_contents( $file ), true );
		if ( ! is_array( $rows ) ) {
			return [];
		}

		$map = [];
		foreach ( $rows as $row ) {
			$title = $row['title'] ?? '';
			$fname = $row['datasheet_file'] ?? '';
			$specs = $row['specs'] ?? [];
			if ( ! $title ) {
				continue;
			}

			// Extract normalized size from title or specs (e.g. "3 در 2.5" -> "3x2.5", "نمره 185" -> "185")
			$norm_size = '';
			if ( ! empty( $specs['سطح مقطع mm2'] ) ) {
				$norm_size = strtolower( preg_replace( '/\s+/', '', str_replace( [ '×', '*', 'در' ], 'x', $specs['سطح مقطع mm2'] ) ) );
			} elseif ( preg_match( '/(\d+(?:\.\d+)?)\s*(?:در|\*|x|×)\s*(\d+(?:\.\d+)?(?:\+\d+)?)/iu', $title, $m ) ) {
				$norm_size = $m[1] . 'x' . $m[2];
			} elseif ( preg_match( '/نمره\s*(\d+(?:\.\d+)?)/iu', $title, $m ) ) {
				$norm_size = $m[1];
			}

			$type_key = 'other';
			if ( false !== mb_strpos( $title, 'شیلدار' ) || false !== mb_strpos( $title, 'شیلد' ) ) {
				$type_key = 'shielded';
			} elseif ( false !== mb_strpos( $title, 'زمینی' ) ) {
				$type_key = 'zamini';
			} elseif ( false !== mb_strpos( $title, 'کولری' ) ) {
				$type_key = 'cooler';
			} elseif ( false !== mb_strpos( $title, 'دو روکشه' ) ) {
				$type_key = 'double';
			} elseif ( false !== mb_strpos( $title, 'مخابراتی' ) || false !== mb_strpos( $title, 'تلفن' ) ) {
				$type_key = 'telecom';
			} elseif ( false !== mb_strpos( $title, 'کابل' ) && false !== mb_strpos( $title, 'افشان' ) ) {
				$type_key = 'cable_afshan';
			} elseif ( false !== mb_strpos( $title, 'سیم' ) && false !== mb_strpos( $title, 'افشان' ) ) {
				$type_key = 'sim_afshan';
			}

			if ( $norm_size ) {
				$map[ $type_key . '|' . $norm_size ] = [
					'pdf'    => self::local_pdf_url( $fname ),
					'weight' => self::extract_metric( $specs, 'وزن هر متر' ),
					'diam'   => self::extract_metric( $specs, 'قطر' ),
					'pack'   => $specs['نوع بسته بندی'] ?? '',
				];
			}
		}
		return $map;
	}

	private static function extract_metric( $specs, $needle ) {
		foreach ( $specs as $k => $v ) {
			if ( false !== mb_strpos( $k, $needle ) && preg_match( '/' . preg_quote( $needle, '/' ) . '[^0-9]*([0-9.,]+\s*(?:کیلوگرم|گرم|میلیمتر|میلی‌متر)?)/u', $k . ' ' . $v, $m ) ) {
				return trim( $m[1] );
			}
		}
		return '';
	}

	private static function map_category_type( $cat ) {
		$map = [
			'سیم افشان'          => 'sim_afshan',
			'کابل افشان'         => 'cable_afshan',
			'کابل زمینی'         => 'zamini',
			'کابل کولری'         => 'cooler',
			'کابل افشان شیلدار'  => 'shielded',
			'کابل افشان دو روکشه' => 'double',
			'کابل مخابراتی هوایی' => 'telecom',
		];
		return $map[ $cat ] ?? 'other';
	}

	public static function seed_products() {
		@set_time_limit( 120 );

		// حذف سیم خودرویی در صورت وجود از نسخه‌های قبلی
		$auto_wire = get_page_by_title( 'سیم خودرویی خراسان افشارنژاد (FLRY)', OBJECT, 'tea_product' );
		if ( $auto_wire ) {
			wp_delete_post( $auto_wire->ID, true );
		}

		$products      = [];
		$datasheet_map = self::load_datasheet_map();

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
					$tpl      = self::get_category_specs_template( $cat );
					$title    = sprintf( '%s %s خراسان افشارنژاد', $cat, $size );
					$norm_sz  = strtolower( preg_replace( '/\s+/', '', str_replace( [ '×', '*' ], 'x', $size ) ) );
					$ds_match = $datasheet_map[ self::map_category_type( $cat ) . '|' . $norm_sz ] ?? null;

					$extra_lines = [
						'سایز / سطح مقطع : ' . $size . ( false !== mb_strpos( $cat, 'شبکه' ) ? '' : ' میلی‌متر مربع' ),
						'برند سازنده : شرکت صنعتی الکتریک خراسان (افشارنژاد)',
					];
					if ( ! empty( $item['code'] ) ) {
						$extra_lines[] = 'کد کالای کارخانه : ' . $item['code'];
					}
					if ( ! empty( $item['class'] ) ) {
						$extra_lines[] = 'کلاس کابل : ' . $item['class'];
					}
					if ( ! empty( $item['construction'] ) ) {
						$extra_lines[] = 'ساختمان کابل : ' . $item['construction'];
					}
					if ( ! empty( $ds_match['weight'] ) ) {
						$extra_lines[] = 'وزن تقریبی هر متر : ' . $ds_match['weight'];
					}
					if ( ! empty( $ds_match['diam'] ) ) {
						$extra_lines[] = 'قطر خارجی تقریبی : ' . $ds_match['diam'];
					}
					if ( ! empty( $ds_match['pack'] ) ) {
						$extra_lines[] = 'نوع بسته‌بندی : ' . $ds_match['pack'];
					}

					$products[] = [
						'title'         => $title,
						'category'      => $cat,
						'price_cat'     => $cat,
						'price_size'    => $size,
						'datasheet_url' => $ds_match['pdf'] ?? '',
						'excerpt'       => sprintf( '%s (%s)؛ %s', $title, $size, $tpl['desc'] ),
						'content'       => self::build_rich_content( $title, $tpl, $size ),
						'standard'      => $tpl['standard'],
						'voltage'       => ! empty( $item['voltage'] ) ? $item['voltage'] : $tpl['voltage'],
						'conductor'     => $tpl['conductor'],
						'insulation'    => ! empty( $item['construction'] ) ? $item['construction'] : $tpl['insulation'],
						'extra_specs'   => implode( "\n", $extra_lines ),
						'image'         => $tpl['image'],
					];
				}
			}
		}

		$specialized = [
			[
				'title'         => 'سیم مفتولی (خشک) خراسان افشارنژاد (NYA)',
				'category'      => 'سیم مفتولی',
				'datasheet_url' => self::local_pdf_url( 'solid-copper-wire-2-5-afsharnejad-khorasan-NYA-datasheet.pdf' ),
				'excerpt'     => 'سیم تک‌رشته مفتولی کلاس ۱ مناسب تابلوهای توزیع، سیم‌کشی ثابت داخل لوله و مدارهای روشنایی.',
				'standard'    => 'ISIRI 607-01 / IEC 60227-3 (H07V-U)',
				'voltage'     => '450/750 ولت',
				'conductor'   => 'مس آنیل‌شده مفتولی کلاس ۱',
				'insulation'  => 'PVC نوع C مقاوم در برابر شعله',
				'desc'        => 'تولید شده با هادی تک‌لایه مفتولی کلاس ۱ برای پایداری مکانیکی بالا در تابلوهای برق و لوله‌گذاری ثابت.',
				'apps'        => 'سیم‌بندی ثابت داخل تابلوهای برق صنعتی، لوله‌های خرطومی و پی‌وی‌سی، و مدارهای روشنایی ساختمان.',
				'extra_specs' => "بازه سطح مقطع : 1.5 تا 16 میلی‌متر مربع\nمحدوده دمای کاری : -30 تا +70 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
			[
				'title'         => 'سیم نیمه‌افشان خراسان افشارنژاد (H07V-R)',
				'category'      => 'سیم نیمه‌افشان',
				'datasheet_url' => self::local_pdf_url( 'solid-copper-wire-50-afsharnejad-khorasan-NYA-datasheet.pdf' ),
				'excerpt'     => 'سیم با هادی تابیده‌شده کلاس ۲ مناسب انشعابات تابلوهای قدرت و مسیرهای ثابت با آمپراژ بالا.',
				'standard'    => 'ISIRI 607-02 / H07V-R',
				'voltage'     => '450/750 ولت',
				'conductor'   => 'مس آنیل‌شده تابیده کلاس ۲',
				'insulation'  => 'PVC نوع C',
				'desc'        => 'دارای هادی هفت‌رشته یا چندرشته تابیده کلاس ۲ جهت سهولت در فرم‌دهی و اتصال ایمن در ترمینال‌های قدرت.',
				'apps'        => 'تغذیه اصلی تابلوهای برق ساختمان‌ها، باس‌بارها و مسیرهای ثابت با جریان بالا.',
				'extra_specs' => "بازه سطح مقطع : 6 تا 240 میلی‌متر مربع\nحداکثر دمای مجاز هادی : 70 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
			[
				'title'       => 'کابل قدرت XLPE زمینی خراسان افشارنژاد (N2XY)',
				'category'    => 'کابل زمینی',
				'excerpt'     => 'کابل قدرت با عایق پلی‌اتیلن کراس‌لینک‌شده (XLPE) جهت تحمل جریان بالاتر و دمای کاری تا ۹۰ درجه.',
				'standard'    => 'ISIRI 3569-1 / IEC 60502-1',
				'voltage'     => '0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده کلاس ۱ یا ۲',
				'insulation'  => 'پلی‌اتیلن کراس‌لینک‌شده (XLPE) + روکش PVC',
				'desc'        => 'بهره‌گیری از عایق XLPE باعث افزایش ظرفیت حمل جریان و پایداری در دمای اتصال کوتاه تا ۲۵۰ درجه سانتی‌گراد می‌شود.',
				'apps'        => 'پست‌های برق، کارخانجات صنعتی، نیروگاه‌ها و خطوط تغذیه اصلی با بار حرارتی بالا.',
				'extra_specs' => "حداکثر دمای کارکرد : 90 درجه سانتی‌گراد\nدمای اتصال کوتاه : 250 درجه سانتی‌گراد",
				'image'       => 'product-cable-zamini.jpg',
			],
			[
				'title'         => 'کابل قدرت زره‌دار (آرموردار) خراسان افشارنژاد (NYRY / NYBY)',
				'category'      => 'کابل زمینی',
				'datasheet_url' => '',
				'excerpt'     => 'کابل قدرت مسلح به زره فولادی گالوانیزه جهت محافظت در برابر ضربه، فشار خاک و جوندگان.',
				'standard'    => 'ISIRI 3569-1 / IEC 60502-1',
				'voltage'     => '0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده کلاس ۱ یا ۲',
				'insulation'  => 'PVC یا XLPE + زره فولادی گالوانیزه',
				'desc'        => 'مجهز به زره مفتولی (SWA) یا نوار فولادی (STA) برای حفاظت مکانیکی حداکثری در شرایط سخت محیطی.',
				'apps'        => 'پتروشیمی‌ها، معادن، زیرسازی‌های سنگلاخی و مسیرهای در معرض فشار مکانیکی شدید.',
				'extra_specs' => "نوع زره : مفتول فولادی (SWA) یا نوار فولادی (STA)\nکاربرد : محیط‌های صنعتی سخت",
				'image'       => 'product-cable-armored.jpg',
			],
			[
				'title'       => 'کابل فرمان و کنترل خراسان افشارنژاد (NYSLY)',
				'category'    => 'کابل افشان',
				'excerpt'     => 'کابل چندرشته‌ای افشان شماره‌دار مخصوص مدارهای فرمان، اتوماسیون صنعتی و تابلوهای PLC.',
				'standard'    => 'VDE 0250 / IEC 60227',
				'voltage'     => '300/500 ولت',
				'conductor'   => 'مس آنیل‌شده افشان کلاس ۵',
				'insulation'  => 'PVC مقاوم در برابر روغن',
				'desc'        => 'دارای رشته‌های مشکی شماره‌گذاری‌شده سفید برای نصب سریع و عیب‌یابی آسان در تابلوهای اتوماسیون.',
				'apps'        => 'خطوط تولید کارخانجات، رباتیک، نوار نقاله‌ها و تابلوهای کنترل PLC.',
				'extra_specs' => "تعداد رشته : 2 تا 61 رشته\nشناسایی رشته‌ها : شماره‌گذاری سفید روی عایق مشکی",
				'image'       => 'product-cable-afshan.jpg',
			],
			[
				'title'         => 'کابل هالوژن‌فری و ضد حریق خراسان افشارنژاد (LSOH / Fire Resistant)',
				'category'      => 'کابل تخصصی و ضد حریق',
				'datasheet_url' => self::local_pdf_url( 'fire-resistant-cable-3-2-5-khorasan-datasheet.pdf' ),
				'excerpt'     => 'کابل کم‌دود و بدون گازهای سمی هالوژن همراه با نوار میکا برای مدارهای اضطراری و اعلام حریق.',
				'standard'    => 'IEC 60331 / IEC 60332 / IEC 61034',
				'voltage'     => '450/750 ولت تا 0.6/1 کیلوولت',
				'conductor'   => 'مس آنیل‌شده + نوار میکا',
				'insulation'  => 'پلیمر هالوژن‌فری کم‌دود (LSZH)',
				'desc'        => 'فاقد گازهای اسیدی و سمی هنگام آتش‌سوزی؛ حفظ تداوم جریان برق مدارهای حیاتی تا ۱۸۰ دقیقه در دمای ۷۵۰ درجه.',
				'apps'        => 'بیمارستان‌ها، مترو، برج‌های مسکونی و اداری، سیستم‌های اعلام حریق و پمپ‌های آتش‌نشانی.',
				'extra_specs' => "گازهای خورنده : صفر درصد\nمقاومت حریق : حفظ عملکرد تا 180 دقیقه در 750 درجه",
				'image'       => 'product-cable-fire.jpg',
			],
			[
				'title'       => 'سیم و کابل سیلیکونی نسوز خراسان افشارنژاد (SIF / SIHF)',
				'category'    => 'کابل تخصصی و ضد حریق',
				'excerpt'     => 'سیم و کابل مقاوم در برابر حرارت بالا (تا ۱۸۰ درجه سانتی‌گراد) مناسب کوره‌ها و صنایع فولاد.',
				'standard'    => 'VDE 0250 / IEC 60245',
				'voltage'     => '300/500 ولت',
				'conductor'   => 'مس قلع‌اندود افشان کلاس ۵',
				'insulation'  => 'لاستیک سیلیکون مقاوم در برابر حرارت',
				'desc'        => 'تولیدشده با عایق لاستیک سیلیکون انعطاف‌پذیر مقاوم در برابر شوک‌های حرارتی از ۶۰- تا ۱۸۰+ درجه سانتی‌گراد.',
				'apps'        => 'صنایع فولاد و ذوب فلز، کوره‌ها، المنت‌های حرارتی و سیستم‌های روشنایی با دمای بالا.',
				'extra_specs' => "محدوده دمای کاری : -60 تا +180 درجه سانتی‌گراد\nهادی : مس قلع‌اندود",
				'image'       => 'product-cable-fire.jpg',
			],
			[
				'title'         => 'گرانول PVC و عایق کابل خراسان افشارنژاد',
				'category'      => 'گرانول',
				'excerpt'     => 'گرانول‌های تخصصی PVC و آمیزه‌های پلیمری با گرید عایق و روکش مخصوص تولید سیم و کابل استاندارد.',
				'standard'    => 'ISIRI 607 / IEC 60227 / IEC 60502',
				'voltage'     => 'مواد اولیه پلیمری',
				'conductor'   => '—',
				'insulation'  => 'کامپاند PVC عایقی و روکشی',
				'desc'        => 'تولید انواع کامپاند و گرانول PVC در گریدهای مختلف عایق (PVC/A, C, D) و روکش (ST1, ST5) با ثبات حرارتی بالا.',
				'apps'        => 'خطوط اکستروژن کارخانجات تولید سیم و کابل و صنایع پلیمری.',
				'extra_specs' => "کاربرد : اکستروژن عایق و روکش سیم و کابل\nمقاومت حرارتی : تا 70 و 90 درجه سانتی‌گراد",
				'image'       => 'product-sim-afshan.jpg',
			],
		];

		foreach ( $specialized as &$sp ) {
			$sp['content'] = self::build_rich_content( $sp['title'], $sp );
		}
		unset( $sp );

		// ۳. افزودن تمامی محصولات تکمیلی افشارنژاد (تمامی سایزهای سیم مفتولی، نیمه‌افشان، آرموردار، آلومینیومی و ضدحریق)
		$extra_file = TEA_CORE_PATH . 'data/afsharnejad-specs.json';
		$bgs_extra = [];
		$seen_titles = [];
		foreach ( $products as $p ) {
			$seen_titles[ $p['title'] ] = true;
		}
		if ( file_exists( $extra_file ) ) {
			$bgs_rows = json_decode( file_get_contents( $extra_file ), true );
			if ( is_array( $bgs_rows ) ) {
				foreach ( $bgs_rows as $row ) {
					$b_title = trim( $row['title'] ?? '' );
					$b_pdf   = self::local_pdf_url( $row['datasheet_file'] ?? '' );
					$b_specs = $row['specs'] ?? [];
					if ( ! $b_title || isset( $seen_titles[ $b_title ] ) ) {
						continue;
					}
					// دسته‌بندی خودکار محصولات تکمیلی (مفتولی، نیمه‌افشان، آرموردار، آلومینیومی و ...)
					if ( false !== mb_strpos( $b_title, 'مفتول' ) ) {
						$b_cat = 'سیم مفتولی';
						$b_img = 'product-sim-afshan.jpg';
					} elseif ( false !== mb_strpos( $b_title, 'نیمه افشان' ) || false !== mb_strpos( $b_title, 'نیمه‌افشان' ) ) {
						$b_cat = 'سیم نیمه‌افشان';
						$b_img = 'product-sim-afshan.jpg';
					} elseif ( false !== mb_strpos( $b_title, 'آرموردار' ) ) {
						$b_cat = 'کابل آرموردار';
						$b_img = 'product-cable-armored.jpg';
					} elseif ( false !== mb_strpos( $b_title, 'ضد حریق' ) || false !== mb_strpos( $b_title, 'ضدحریق' ) ) {
						$b_cat = 'کابل تخصصی و ضد حریق';
						$b_img = 'product-cable-fire.jpg';
					} elseif ( false !== mb_strpos( $b_title, 'آلومینیوم' ) ) {
						$b_cat = 'کابل آلومینیومی';
						$b_img = 'product-cable-zamini.jpg';
					} else {
						continue; // بقیه سایزها قبلاً در $products تولید شده‌اند
					}

					$seen_titles[ $b_title ] = true;
					$tpl_b = self::get_category_specs_template( $b_cat === 'کابل آلومینیومی' || $b_cat === 'کابل آرموردار' ? 'کابل زمینی' : ( $b_cat === 'سیم مفتولی' || $b_cat === 'سیم نیمه‌افشان' ? 'سیم افشان' : 'کابل افشان' ) );

					$ex_lines = [ 'برند سازنده : شرکت صنعتی الکتریک خراسان (افشارنژاد)' ];
					if ( ! empty( $b_specs['سطح مقطع mm2'] ) ) {
						$ex_lines[] = 'سایز / سطح مقطع : ' . $b_specs['سطح مقطع mm2'] . ' میلی‌متر مربع';
					}
					if ( ! empty( $b_specs['نوع هادی'] ) ) {
						$ex_lines[] = 'نوع هادی : ' . $b_specs['نوع هادی'];
					}
					if ( ! empty( $b_specs['نوع بسته بندی'] ) ) {
						$ex_lines[] = 'نوع بسته‌بندی : ' . $b_specs['نوع بسته بندی'];
					}
					$w = self::extract_metric( $b_specs, 'وزن هر متر' );
					$d = self::extract_metric( $b_specs, 'قطر' );
					if ( $w ) {
						$ex_lines[] = 'وزن تقریبی هر متر : ' . $w;
					}
					if ( $d ) {
						$ex_lines[] = 'قطر خارجی تقریبی : ' . $d;
					}

					$bgs_extra[] = [
						'title'         => $b_title,
						'category'      => $b_cat,
						'datasheet_url' => $b_pdf,
						'excerpt'       => sprintf( '%s تولید کارخانه خراسان افشارنژاد همراه با دیتاشیت فنی و استاندارد ملی.', $b_title ),
						'content'       => self::build_rich_content( $b_title, $tpl_b, $b_specs['سطح مقطع mm2'] ?? '' ),
						'standard'      => 'ISIRI 607 / ISIRI 3569 / IEC 60227',
						'voltage'       => $b_specs['ولتاژ نامی'] ?? $tpl_b['voltage'],
						'conductor'     => $b_specs['جنس هادی'] ?? $tpl_b['conductor'],
						'insulation'    => $b_specs['جنس روکش'] ?? $tpl_b['insulation'],
						'extra_specs'   => implode( "\n", $ex_lines ),
						'image'         => $b_img,
					];
				}
			}
		}

		$all_products = array_merge( $products, $specialized, $bgs_extra );

		foreach ( $all_products as $item ) {
			$existing = get_page_by_title( $item['title'], OBJECT, 'tea_product' );
			if ( $existing ) {
				wp_update_post( [
					'ID'           => $existing->ID,
					'post_content' => $item['content'],
					'post_excerpt' => $item['excerpt'],
				] );
				update_post_meta( $existing->ID, '_tea_default_image', $item['image'] );
				update_post_meta( $existing->ID, '_tea_extra_specs', $item['extra_specs'] );
				if ( ! empty( $item['datasheet_url'] ) ) {
					update_post_meta( $existing->ID, '_tea_datasheet_url', $item['datasheet_url'] );
				} else {
					delete_post_meta( $existing->ID, '_tea_datasheet_url' );
				}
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
				if ( ! empty( $item['datasheet_url'] ) ) {
					update_post_meta( $post_id, '_tea_datasheet_url', $item['datasheet_url'] );
				}
				if ( ! empty( $item['price_cat'] ) ) {
					update_post_meta( $post_id, '_tea_price_cat', $item['price_cat'] );
					update_post_meta( $post_id, '_tea_price_size', $item['price_size'] );
				}
			}
		}
	}

	public static function seed_sample_blogs() {
		$articles = [
			[
				'title'   => 'تأثیر سیم و کابل نامناسب بر مصرف برق؛ افت ولتاژ، تلفات و آسیب به تجهیزات',
				'excerpt' => 'انتخاب سطح مقطع نامناسب یا استفاده از سیم غیراستاندارد چگونه باعث افت ولتاژ، افزایش تلفات انرژی، داغ شدن کابل و کاهش عمر موتورها می‌شود؟',
				'content' => '<p>استفاده از سیم و کابل با سطح مقطع کمتر از مقدار محاسبه‌شده یا دارای مس ناخالص، یکی از اصلی‌ترین دلایل اتلاف انرژی در ساختمان‌ها و کارخانجات است. مقاومت بالای هادی باعث تبدیل بخش قابل توجهی از توان الکتریکی به گرما شده و علاوه بر افزایش قبض برق، به موتورها و تجهیزات حساس آسیب می‌رساند.</p><h3>چرا انتخاب کابل استاندارد افشارنژاد مهم است؟</h3><p>کابل‌های استاندارد شرکت صنعتی الکتریک خراسان با مس آنیل‌شده خالص (۹۹.۹٪) تولید می‌شوند که کمترین مقاومت اهمی و افت ولتاژ را در مسیرهای طولانی تضمین می‌کنند.</p>',
			],
			[
				'title'   => 'سیم و کابل غیراستاندارد؛ عامل اصلی آتش‌سوزی‌های ساختمانی',
				'excerpt' => 'چرا سیم و کابل تقلبی و کم‌مقطع یکی از مهم‌ترین عوامل آتش‌سوزی ساختمان‌هاست و چگونه می‌توان از ایمنی تاسیسات مطمئن شد؟',
				'content' => '<p>در بسیاری از حوادث آتش‌سوزی با منشأ برق، علت اصلی استفاده از سیم‌های متفرقه با روکش PVC نامرغوب و هادی آلومینیومی با روکش مس (CCA) است. این سیم‌ها هنگام عبور جریان نامی به شدت داغ شده و عایق آن‌ها شعله‌ور می‌شود.</p><h3>راهکار پیشگیری</h3><p>برای پروژه‌های مسکونی و اداری پرجمعیت، استفاده از سیم و کابل دارای نشان استاندارد ملی ایران (INSO) و در مسیرهای اضطراری استفاده از کابل‌های هالوژن‌فری (LSOH) توصیه می‌شود.</p>',
			],
			[
				'title'   => 'انواع کابل‌های الکتریکی؛ طبقه‌بندی کامل بر اساس ولتاژ، هادی و کاربرد',
				'excerpt' => 'آشنایی با تفاوت کابل‌های افشان (NYMHY)، زمینی (NYY)، آرموردار (NYRY) و شیلدار در طراحی و اجرای پروژه‌های برق.',
				'content' => '<p>در طراحی تاسیسات الکتریکی، شناخت دقیق ساختار کابل‌ها اهمیت بالایی دارد. کابل‌های زمینی NYY با هادی مفتولی یا نیمه‌افشان برای نصب ثابت و دفن در خاک طراحی شده‌اند، در حالی که کابل‌های افشان NYMHY برای تجهیزات متحرک و مسیرهای دارای خمش کاربرد دارند.</p><p>برای مدارهای کنترل حساس به نویز نیز باید از کابل‌های شیلدار دارای بافته مسی استفاده کرد.</p>',
			],
			[
				'title'   => 'راهنمای تشخیص سیم و کابل اصل افشارنژاد خراسان از نمونه‌های تقلبی',
				'excerpt' => 'نکات کلیدی برای بررسی چاپ روی کابل، کد ردیابی استاندارد، بسته‌بندی و خرید مطمئن از عاملین فروش رسمی.',
				'content' => '<p>برای اطمینان از اصالت سیم و کابل خراسان افشارنژاد به سه نکته دقت کنید: ۱) وضوح و دقت چاپ لیزری نام برند و استاندارد روی روکش کابل، ۲) وجود برچسب و کد رهگیری ۱۰ رقمی سازمان ملی استاندارد روی کلاف، و ۳) خرید مستقیم از عاملین فروش رسمی معرفی‌شده در وب‌سایت شرکت صنعتی الکتریک خراسان.</p>',
			],
		];

		foreach ( $articles as $art ) {
			if ( get_page_by_title( $art['title'], OBJECT, 'post' ) ) {
				continue;
			}
			wp_insert_post( [
				'post_type'    => 'post',
				'post_title'   => $art['title'],
				'post_excerpt' => $art['excerpt'],
				'post_content' => $art['content'],
				'post_status'  => 'publish',
			] );
		}
	}
}
