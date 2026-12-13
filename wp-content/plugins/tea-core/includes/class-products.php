<?php
/**
 * Custom Post Type & Meta Boxes for Wire & Cable Products + Datasheets.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Products {

	public static function init() {
		add_action( 'init', [ __CLASS__, 'register_post_types' ] );
		add_action( 'pre_get_posts', [ __CLASS__, 'set_archive_per_page' ] );
		add_action( 'add_meta_boxes', [ __CLASS__, 'add_meta_boxes' ] );
		add_action( 'save_post_tea_product', [ __CLASS__, 'save_meta_boxes' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_media' ] );
	}

	public static function set_archive_per_page( $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'tea_product' ) || is_tax( 'tea_product_cat' ) ) ) {
			$query->set( 'posts_per_page', 24 );
		}
	}

	public static function register_post_types() {
		register_post_type( 'tea_product', [
			'labels' => [
				'name'               => 'محصولات',
				'singular_name'      => 'محصول',
				'add_new'            => 'افزودن محصول',
				'add_new_item'       => 'افزودن محصول جدید',
				'edit_item'          => 'ویرایش محصول',
				'new_item'           => 'محصول جدید',
				'view_item'          => 'مشاهده محصول',
				'search_items'       => 'جستجوی محصولات',
				'not_found'          => 'محصولی یافت نشد',
				'menu_name'          => 'محصولات و دیتاشیت',
			],
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => [ 'slug' => 'products', 'with_front' => false ],
			'menu_icon'    => 'dashicons-admin-generic',
			'menu_position'=> 5,
			'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
			'show_in_rest' => true,
		] );

		register_taxonomy( 'tea_product_cat', 'tea_product', [
			'labels' => [
				'name'          => 'دسته‌بندی محصولات',
				'singular_name' => 'دسته‌بندی',
				'add_new_item'  => 'افزودن دسته‌بندی جدید',
				'edit_item'     => 'ویرایش دسته‌بندی',
			],
			'hierarchical'      => true,
			'public'            => true,
			'rewrite'           => [ 'slug' => 'product-category', 'with_front' => false ],
			'show_admin_column' => true,
			'show_in_rest'      => true,
		] );
	}

	public static function enqueue_media( $hook ) {
		global $post_type;
		if ( 'tea_product' === $post_type && in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
			wp_enqueue_media();
		}
	}

	public static function add_meta_boxes() {
		add_meta_box(
			'tea_product_specs',
			'مشخصات فنی و دیتاشیت محصول',
			[ __CLASS__, 'render_meta_box' ],
			'tea_product',
			'normal',
			'high'
		);
	}

	public static function render_meta_box( $post ) {
		wp_nonce_field( 'tea_save_product_meta', 'tea_product_meta_nonce' );

		$standard    = get_post_meta( $post->ID, '_tea_standard', true );
		$voltage     = get_post_meta( $post->ID, '_tea_voltage', true );
		$conductor   = get_post_meta( $post->ID, '_tea_conductor', true );
		$insulation  = get_post_meta( $post->ID, '_tea_insulation', true );
		$datasheet   = get_post_meta( $post->ID, '_tea_datasheet_url', true );
		$extra_specs = get_post_meta( $post->ID, '_tea_extra_specs', true );
		?>
		<style>
			.tea-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 10px; }
			.tea-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; }
			.tea-meta-field input, .tea-meta-field textarea { width: 100%; padding: 6px 10px; }
			.tea-meta-full { grid-column: 1 / -1; }
		</style>
		<div class="tea-meta-grid">
			<div class="tea-meta-field">
				<label for="tea_standard">استاندارد / کد فنی (مثلاً ISIRI 607-02 / NYM)</label>
				<input type="text" id="tea_standard" name="tea_standard" value="<?php echo esc_attr( $standard ); ?>">
			</div>
			<div class="tea-meta-field">
				<label for="tea_voltage">ولتاژ نامی (مثلاً 450/750 ولت یا 0.6/1 کیلوولت)</label>
				<input type="text" id="tea_voltage" name="tea_voltage" value="<?php echo esc_attr( $voltage ); ?>">
			</div>
			<div class="tea-meta-field">
				<label for="tea_conductor">جنس و کلاس هادی (مثلاً مس آنیل شده افشان کلاس ۵)</label>
				<input type="text" id="tea_conductor" name="tea_conductor" value="<?php echo esc_attr( $conductor ); ?>">
			</div>
			<div class="tea-meta-field">
				<label for="tea_insulation">عایق و روکش (مثلاً PVC نوع C)</label>
				<input type="text" id="tea_insulation" name="tea_insulation" value="<?php echo esc_attr( $insulation ); ?>">
			</div>
			<div class="tea-meta-field tea-meta-full">
				<label for="tea_datasheet_url">فایل دیتاشیت (PDF)</label>
				<div style="display:flex; gap:8px; align-items:center;">
					<input type="url" id="tea_datasheet_url" name="tea_datasheet_url" value="<?php echo esc_attr( $datasheet ); ?>" placeholder="لینک فایل PDF دیتاشیت">
					<button type="button" class="button button-secondary" id="tea_upload_datasheet_btn">انتخاب / آپلود PDF</button>
				</div>
			</div>
			<div class="tea-meta-field tea-meta-full">
				<label for="tea_extra_specs">جدول مشخصات فنی تکمیلی (هر خط به شکل: <code>عنوان : مقدار</code>)</label>
				<textarea id="tea_extra_specs" name="tea_extra_specs" rows="5" placeholder="مثال:&#10;حداکثر دمای مجاز هادی : 70 درجه سانتی‌گراد&#10;بسته‌بندی : کلاف 100 متری و قرقره&#10;رنگ‌بندی : مشکی، آبی، قهوه‌ای، ارت"><?php echo esc_textarea( $extra_specs ); ?></textarea>
			</div>
		</div>
		<script>
		jQuery(function($){
			$('#tea_upload_datasheet_btn').on('click', function(e){
				e.preventDefault();
				var frame = wp.media({
					title: 'انتخاب فایل دیتاشیت PDF',
					button: { text: 'استفاده از این فایل' },
					library: { type: 'application/pdf' },
					multiple: false
				});
				frame.on('select', function(){
					var attachment = frame.state().get('selection').first().toJSON();
					$('#tea_datasheet_url').val(attachment.url);
				});
				frame.open();
			});
		});
		</script>
		<?php
	}

	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['tea_product_meta_nonce'] ) || ! wp_verify_nonce( $_POST['tea_product_meta_nonce'], 'tea_save_product_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = [
			'tea_standard'      => '_tea_standard',
			'tea_voltage'       => '_tea_voltage',
			'tea_conductor'     => '_tea_conductor',
			'tea_insulation'    => '_tea_insulation',
			'tea_datasheet_url' => '_tea_datasheet_url',
		];

		foreach ( $fields as $input => $meta_key ) {
			if ( isset( $_POST[ $input ] ) ) {
				$value = ( 'tea_datasheet_url' === $input )
					? esc_url_raw( wp_unslash( $_POST[ $input ] ) )
					: sanitize_text_field( wp_unslash( $_POST[ $input ] ) );
				update_post_meta( $post_id, $meta_key, $value );
			}
		}

		if ( isset( $_POST['tea_extra_specs'] ) ) {
			update_post_meta( $post_id, '_tea_extra_specs', sanitize_textarea_field( wp_unslash( $_POST['tea_extra_specs'] ) ) );
		}
	}

	/**
	 * Parse extra specs lines into key => value pairs.
	 */
	public static function get_parsed_specs( $post_id ) {
		$specs = [];
		$map   = [
			'استاندارد / کد فنی' => get_post_meta( $post_id, '_tea_standard', true ),
			'ولتاژ نامی'         => get_post_meta( $post_id, '_tea_voltage', true ),
			'جنس هادی'           => get_post_meta( $post_id, '_tea_conductor', true ),
			'عایق و روکش'        => get_post_meta( $post_id, '_tea_insulation', true ),
		];
		foreach ( $map as $label => $val ) {
			if ( ! empty( $val ) ) {
				$specs[ $label ] = $val;
			}
		}
		$extra = get_post_meta( $post_id, '_tea_extra_specs', true );
		if ( ! empty( $extra ) ) {
			$lines = preg_split( '/\r\n|\r|\n/', $extra );
			foreach ( $lines as $line ) {
				$parts = explode( ':', $line, 2 );
				if ( count( $parts ) === 2 && trim( $parts[0] ) !== '' ) {
					$specs[ trim( $parts[0] ) ] = trim( $parts[1] );
				}
			}
		}
		return $specs;
	}

	/**
	 * Return standard IEC 60228 / ISIRI 3084 engineering datasheet values based on cross-section size.
	 */
	public static function get_engineering_datasheet( $post_id ) {
		$size_raw = get_post_meta( $post_id, '_tea_price_size', true );
		if ( ! $size_raw ) {
			return [];
		}

		// Extract main phase conductor cross-section (e.g. "3 x 2.5" -> "2.5", "3 x 50+25" -> "50")
		$main_cs = '';
		if ( preg_match( '/(\d+(?:\.\d+)?)\s*(?:\+\d+)?$/', trim( $size_raw ), $m ) ) {
			$main_cs = $m[1];
		} elseif ( preg_match( '/x\s*(\d+(?:\.\d+)?)/i', $size_raw, $m ) ) {
			$main_cs = $m[1];
		}

		// Standard IEC 60228 Max DC Resistance at 20°C (Ohm/km) & approx. Ampacity in air (A)
		$iec_table = [
			'0.75' => [ 'res_c5' => '26.0',  'res_c1' => '24.5',  'amp' => '10' ],
			'1'    => [ 'res_c5' => '19.5',  'res_c1' => '18.1',  'amp' => '13' ],
			'1.5'  => [ 'res_c5' => '13.3',  'res_c1' => '12.1',  'amp' => '17.5' ],
			'2.5'  => [ 'res_c5' => '7.98',  'res_c1' => '7.41',  'amp' => '24' ],
			'4'    => [ 'res_c5' => '4.95',  'res_c1' => '4.61',  'amp' => '32' ],
			'6'    => [ 'res_c5' => '3.30',  'res_c1' => '3.08',  'amp' => '41' ],
			'10'   => [ 'res_c5' => '1.91',  'res_c1' => '1.83',  'amp' => '57' ],
			'16'   => [ 'res_c5' => '1.21',  'res_c1' => '1.15',  'amp' => '76' ],
			'25'   => [ 'res_c5' => '0.780', 'res_c1' => '0.727', 'amp' => '101' ],
			'35'   => [ 'res_c5' => '0.554', 'res_c1' => '0.524', 'amp' => '125' ],
			'50'   => [ 'res_c5' => '0.386', 'res_c1' => '0.387', 'amp' => '151' ],
			'70'   => [ 'res_c5' => '0.272', 'res_c1' => '0.268', 'amp' => '192' ],
			'95'   => [ 'res_c5' => '0.206', 'res_c1' => '0.193', 'amp' => '232' ],
			'120'  => [ 'res_c5' => '0.161', 'res_c1' => '0.153', 'amp' => '269' ],
			'150'  => [ 'res_c5' => '0.129', 'res_c1' => '0.124', 'amp' => '309' ],
			'185'  => [ 'res_c5' => '0.106', 'res_c1' => '0.0991','amp' => '353' ],
			'240'  => [ 'res_c5' => '0.0801','res_c1' => '0.0754','amp' => '415' ],
			'300'  => [ 'res_c5' => '0.0641','res_c1' => '0.0601','amp' => '477' ],
		];

		$cat        = get_post_meta( $post_id, '_tea_price_cat', true );
		$is_rigid   = ( 'کابل زمینی' === $cat );
		$row        = $iec_table[ $main_cs ] ?? null;
		$datasheet  = [];

		$datasheet['سایز و آرایش رشته‌ها'] = $size_raw . ' mm²';
		if ( $row ) {
			$datasheet['حداکثر مقاومت هادی در ۲۰°C'] = ( $is_rigid ? $row['res_c1'] : $row['res_c5'] ) . ' Ω/km';
			$datasheet['جریان مجاز تقریبی در هوا (۳۰°C)'] = $row['amp'] . ' آمپر';
		}
		$datasheet['حداقل شعاع خمش مجاز'] = $is_rigid ? '12 × قطر خارجی کابل' : '6 × قطر خارجی کابل';
		$datasheet['تست ولتاژ عایق']      = $is_rigid ? '4 کیلوولت AC به مدت ۵ دقیقه' : '2.5 کیلوولت AC به مدت ۵ دقیقه';

		return $datasheet;
	}

	/**
	 * Convert a local datasheet filename into its full URL on our own domain if the file exists.
	 */
	private static function local_datasheet_url( $filename ) {
		$filename = basename( (string) $filename );
		if ( '' !== $filename && file_exists( TEA_CORE_PATH . 'assets/datasheets/' . $filename ) ) {
			return TEA_CORE_URL . 'assets/datasheets/' . $filename;
		}
		return '';
	}

	/**
	 * Live lookup for local PDF datasheet URL hosted on our own domain.
	 */
	public static function find_datasheet_url( $post_id ) {
		$saved = get_post_meta( $post_id, '_tea_datasheet_url', true );
		if ( ! empty( $saved ) ) {
			// اگر لینک قدیمی دامنه خارجی بود، خودکار به فایل لوکال سایت خودمان تبدیل کن
			if ( false !== strpos( $saved, 'http' ) && false === strpos( $saved, 'taminelectricalborz.com' ) ) {
				return self::local_datasheet_url( $saved );
			}
			return $saved;
		}

		$cat  = get_post_meta( $post_id, '_tea_price_cat', true );
		$size = get_post_meta( $post_id, '_tea_price_size', true );
		if ( ! $cat || ! $size ) {
			return '';
		}

		static $cache = null;
		if ( null === $cache ) {
			$cache = [];
			$file  = TEA_CORE_PATH . 'data/afsharnejad-specs.json';
			if ( file_exists( $file ) ) {
				$rows = json_decode( file_get_contents( $file ), true );
				if ( is_array( $rows ) ) {
					foreach ( $rows as $row ) {
						$title = $row['title'] ?? '';
						$fname = $row['datasheet_file'] ?? '';
						$specs = $row['specs'] ?? [];
						if ( ! $title || ! $fname ) {
							continue;
						}
						$ns = '';
						if ( ! empty( $specs['سطح مقطع mm2'] ) ) {
							$ns = strtolower( preg_replace( '/\s+/', '', str_replace( [ '×', '*', 'در' ], 'x', $specs['سطح مقطع mm2'] ) ) );
						} elseif ( preg_match( '/(\d+(?:\.\d+)?)\s*(?:در|\*|x|×)\s*(\d+(?:\.\d+)?(?:\+\d+)?)/iu', $title, $m ) ) {
							$ns = $m[1] . 'x' . $m[2];
						} elseif ( preg_match( '/(\d+)\s*زوج/iu', $title, $m ) ) {
							$ns = $m[1] . 'x2x0.6';
						} elseif ( preg_match( '/نمره\s*(\d+(?:\.\d+)?)/iu', $title, $m ) ) {
							$ns = $m[1];
						} elseif ( false !== mb_strpos( $title, 'کواکسیال' ) ) {
							$ns = '4.5c-2v';
						}

						$tk = 'other';
						if ( false !== mb_strpos( $title, 'شیلد' ) ) {
							$tk = 'shielded';
						} elseif ( false !== mb_strpos( $title, 'زمینی' ) ) {
							$tk = 'zamini';
						} elseif ( false !== mb_strpos( $title, 'کولری' ) ) {
							$tk = 'cooler';
						} elseif ( false !== mb_strpos( $title, 'مخابراتی' ) || false !== mb_strpos( $title, 'تلفن' ) || false !== mb_strpos( $title, 'کواکسیال' ) ) {
							$tk = 'telecom';
						} elseif ( false !== mb_strpos( $title, 'کابل' ) && false !== mb_strpos( $title, 'افشان' ) ) {
							$tk = 'cable_afshan';
						} elseif ( false !== mb_strpos( $title, 'سیم' ) && false !== mb_strpos( $title, 'افشان' ) ) {
							$tk = 'sim_afshan';
						}

						if ( $ns ) {
							$cache[ $tk . '|' . $ns ] = $fname;
						}
					}
				}
			}
		}

		$cat_map = [
			'سیم افشان'                                         => 'sim_afshan',
			'کابل افشان'                                        => 'cable_afshan',
			'کابل زمینی'                                        => 'zamini',
			'کابل کولری'                                        => 'cooler',
			'کابل افشان شیلدار'                                 => 'shielded',
			'کابل افشان دو روکشه'                                => 'cable_afshan',
			'کابل مخابراتی هوایی'                               => 'telecom',
			'کابل افشان شیلدار اعلام حریق'                      => 'fire_alarm',
			'کابل افشان شیلدار ضد حریق (با نوار میکا)'          => 'fire',
			'کابل مفتولی مقاوم به حريق (تاییدیه آتش‌نشانی)'     => 'fire',
			'کابل شبکه و KNX و کواکسیال'                        => 'network',
		];
		$tk      = $cat_map[ $cat ] ?? 'other';
		$norm_sz = strtolower( preg_replace( '/\s+/', '', str_replace( [ '×', '*' ], 'x', $size ) ) );

		$verified_overrides = [
			'cooler|4x1.5'              => 'cooler-cable-4-1-5-afsharnezhad-datasheet.pdf',
			'shielded|2x1.5'            => 'shielded-cable-2-1-5-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|3x1'              => 'shielded-cable-3-1-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|3x1.5'            => 'shielded-cable-3-1-5-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|3x2.5'            => 'shielded-cable-3-2-5-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|4x1.5'            => 'shielded-cable-4-1-5-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|5x1.5'            => 'shielded-cable-5-1-5-afsharnezhad-khorasan-datasheet.pdf',
			'shielded|3x0.75'           => 'shielded-cable-3-1-afsharnezhad-khorasan-datasheet.pdf',
			'fire_alarm|2x1.5'          => 'fire-alarm-cable-2-1-5-khorasan-datasheet.pdf',
			'fire_alarm|2x2.5'          => 'fire-alarm-cable-2-2-5-khorasan-datasheet.pdf',
			'fire_alarm|3x1.5'          => 'fire-alarm-cable-3-1-5-khorasan-datasheet.pdf',
			'fire_alarm|3x2.5'          => 'fire-alarm-cable-3-2-5-khorasan-datasheet.pdf',
			'fire|2x1.5'                => 'fire-resistant-cable-2-1-5-khorasan-datasheet.pdf',
			'fire|2x2.5'                => 'fire-resistant-cable-2-2-5-khorasan-datasheet.pdf',
			'fire|3x1.5'                => 'fire-resistant-cable-3-1-5-khorasan-datasheet.pdf',
			'fire|3x2.5'                => 'fire-resistant-cable-3-2-5-khorasan-datasheet.pdf',
			'fire|2x1.5+1.5'            => 'fire-resistant-cable-2-1-5-khorasan-datasheet.pdf',
			'fire|3x1.5+1.5'            => 'fire-resistant-cable-3-1-5-khorasan-datasheet.pdf',
			'fire|2x2.5+2.5'            => 'fire-resistant-cable-2-2-5-khorasan-datasheet.pdf',
			'fire|3x2.5+2.5'            => 'fire-resistant-cable-3-2-5-khorasan-datasheet.pdf',
			'network|coaxialrg6/u'      => 'antenna-cable-afsharnezhad-khorasan-datasheet.pdf',
			'network|cat6u/utp(pvc)'    => 'khorasan-afsharnezhad-cat6-utp-cable-datasheet.pdf',
			'network|cat6u/utp(lshf)'   => 'khorasan-afsharnezhad-cat6-utp-cable-datasheet.pdf',
			'network|cat6sf/utp(pvc)'   => 'khorasan-afsharnezhad-cat6-sftp-cable-datasheet.pdf',
			'network|cat6sf/utp(lshf)'  => 'khorasan-afsharnezhad-cat6-sftp-cable-datasheet.pdf',
		];

		$lookup_key = $tk . '|' . $norm_sz;
		$filename   = $verified_overrides[ $lookup_key ] ?? ( $cache[ $lookup_key ] ?? '' );

		return self::local_datasheet_url( $filename );
	}
}
