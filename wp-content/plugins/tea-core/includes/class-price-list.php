<?php
/**
 * Daily Price List Engine with Official & Unofficial Invoice Percentages & CSV Import.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Price_List {

	const OPT_BASE_PRICES = 'tea_base_prices';
	const OPT_SETTINGS    = 'tea_price_settings';
	const OPT_SYNC_VER    = 'tea_base_prices_sync_v2';

	public static function init() {
		add_action( 'init', [ __CLASS__, 'maybe_sync_new_items' ], 5 );
		add_action( 'admin_menu', [ __CLASS__, 'register_admin_menu' ] );
		add_action( 'admin_post_tea_save_daily_percent', [ __CLASS__, 'handle_save_daily_percent' ] );
		add_action( 'admin_post_tea_import_csv', [ __CLASS__, 'handle_import_csv' ] );
		add_action( 'admin_post_tea_reset_default_prices', [ __CLASS__, 'handle_reset_default' ] );
		add_action( 'admin_post_tea_download_sample_csv', [ __CLASS__, 'handle_download_sample_csv' ] );
	}

	/**
	 * Merge newly added factory catalog items (e.g. fire-resistant & network cables) into existing base list once.
	 */
	public static function maybe_sync_new_items() {
		if ( get_option( self::OPT_SYNC_VER ) ) {
			return;
		}
		$json_file = TEA_CORE_PATH . 'data/afsharnejad-base-prices.json';
		if ( ! file_exists( $json_file ) ) {
			return;
		}
		$bundle   = json_decode( file_get_contents( $json_file ), true );
		$existing = get_option( self::OPT_BASE_PRICES, [] );
		if ( ! is_array( $bundle ) ) {
			return;
		}
		if ( empty( $existing ) || ! is_array( $existing ) ) {
			update_option( self::OPT_BASE_PRICES, $bundle, false );
			update_option( self::OPT_SYNC_VER, '1', false );
			return;
		}

		$seen = [];
		foreach ( $existing as $item ) {
			$seen[ ( $item['category'] ?? '' ) . '|' . ( $item['size'] ?? '' ) ] = true;
		}
		$added = false;
		foreach ( $bundle as $item ) {
			$key = ( $item['category'] ?? '' ) . '|' . ( $item['size'] ?? '' );
			if ( ! isset( $seen[ $key ] ) ) {
				$existing[]   = $item;
				$seen[ $key ] = true;
				$added        = true;
			}
		}
		if ( $added ) {
			update_option( self::OPT_BASE_PRICES, $existing, false );
		}
		update_option( self::OPT_SYNC_VER, '1', false );
	}

	/**
	 * Seed default Afsharnejad price list from bundled JSON.
	 */
	public static function seed_default_prices( $force = false ) {
		$existing = get_option( self::OPT_BASE_PRICES, [] );
		if ( ! empty( $existing ) && ! $force ) {
			return;
		}
		$json_file = TEA_CORE_PATH . 'data/afsharnejad-base-prices.json';
		if ( file_exists( $json_file ) ) {
			$data = json_decode( file_get_contents( $json_file ), true );
			if ( is_array( $data ) ) {
				update_option( self::OPT_BASE_PRICES, $data, false );
			}
		}
		if ( ! get_option( self::OPT_SETTINGS ) || $force ) {
			update_option( self::OPT_SETTINGS, [
				'mode'                         => 'global',
				'official_global_percent'      => 0,
				'unofficial_global_percent'    => 0,
				'official_category_percents'   => [],
				'unofficial_category_percents' => [],
				'unit'                         => 'ریال',
				'base_list_date'               => '1405/07/15',
				'updated_at'                   => current_time( 'Y/m/d H:i' ),
				'note'                         => 'قیمت‌ها بر اساس لیست کارخانه افشارنژاد و با احتساب درصد روز فاکتور رسمی و غیررسمی محاسبه شده است.',
			], false );
		}
	}

	public static function get_settings() {
		$defaults = [
			'mode'                         => 'global',
			'official_global_percent'      => 0,
			'unofficial_global_percent'    => 0,
			'official_category_percents'   => [],
			'unofficial_category_percents' => [],
			'unit'                         => 'ریال',
			'base_list_date'               => '1405/07/15',
			'updated_at'                   => current_time( 'Y/m/d H:i' ),
			'note'                         => '',
		];
		$saved = get_option( self::OPT_SETTINGS, [] );
		return wp_parse_args( is_array( $saved ) ? $saved : [], $defaults );
	}

	public static function get_base_items() {
		$items = get_option( self::OPT_BASE_PRICES, [] );
		if ( empty( $items ) ) {
			self::seed_default_prices( true );
			$items = get_option( self::OPT_BASE_PRICES, [] );
		}
		return is_array( $items ) ? $items : [];
	}

	public static function get_categories() {
		$items = self::get_base_items();
		$cats  = [];
		foreach ( $items as $item ) {
			if ( ! empty( $item['category'] ) && ! in_array( $item['category'], $cats, true ) ) {
				$cats[] = $item['category'];
			}
		}
		return $cats;
	}

	/**
	 * Group sizes by category for cascading dropdowns (e.g. Proforma form).
	 */
	public static function get_sizes_by_category() {
		$items   = self::get_base_items();
		$grouped = [];
		foreach ( $items as $item ) {
			$cat  = $item['category'] ?? '';
			$size = $item['size'] ?? '';
			if ( '' !== $cat && '' !== $size ) {
				if ( ! isset( $grouped[ $cat ] ) ) {
					$grouped[ $cat ] = [];
				}
				if ( ! in_array( $size, $grouped[ $cat ], true ) ) {
					$grouped[ $cat ][] = $size;
				}
			}
		}
		return $grouped;
	}

	/**
	 * Calculate today's official & unofficial prices for every item.
	 */
	public static function get_calculated_rows() {
		$items    = self::get_base_items();
		$settings = self::get_settings();
		$mode     = $settings['mode'];

		$off_global   = (float) $settings['official_global_percent'];
		$unoff_global = (float) $settings['unofficial_global_percent'];
		$off_cats     = (array) $settings['official_category_percents'];
		$unoff_cats   = (array) $settings['unofficial_category_percents'];

		// نگاشت ۱ به ۱ ردیف‌های لیست قیمت به لینک صفحه محصول در سایت
		$product_links = [];
		$linked_posts  = get_posts( [
			'post_type'      => 'tea_product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => '_tea_price_cat',
			'fields'         => 'ids',
		] );
		foreach ( $linked_posts as $pid ) {
			$p_cat  = get_post_meta( $pid, '_tea_price_cat', true );
			$p_size = get_post_meta( $pid, '_tea_price_size', true );
			if ( '' !== $p_cat && '' !== $p_size ) {
				$product_links[ $p_cat . '|' . $p_size ] = [
					'url'   => get_permalink( $pid ),
					'title' => get_the_title( $pid ),
				];
			}
		}

		$rows = [];
		foreach ( $items as $item ) {
			$cat        = $item['category'] ?? '';
			$size       = $item['size'] ?? '';
			$base_price = (float) ( $item['base_price'] ?? 0 );

			$off_pct = ( 'per_category' === $mode && isset( $off_cats[ $cat ] ) )
				? (float) $off_cats[ $cat ]
				: $off_global;

			$unoff_pct = ( 'per_category' === $mode && isset( $unoff_cats[ $cat ] ) )
				? (float) $unoff_cats[ $cat ]
				: $unoff_global;

			$key  = $cat . '|' . $size;
			$link = $product_links[ $key ] ?? null;

			$rows[] = [
				'category'           => $cat,
				'size'               => $size,
				'product_title'      => $link ? $link['title'] : sprintf( '%s %s خراسان افشارنژاد', $cat, $size ),
				'product_url'        => $link ? $link['url'] : '',
				'base_price'         => $base_price,
				'official_percent'   => $off_pct,
				'unofficial_percent' => $unoff_pct,
				'official_price'     => round( $base_price * ( 1 + ( $off_pct / 100 ) ) ),
				'unofficial_price'   => round( $base_price * ( 1 + ( $unoff_pct / 100 ) ) ),
			];
		}
		return $rows;
	}

	/**
	 * Fast cached lookup of official & unofficial prices for a single product post ID.
	 */
	public static function get_product_prices( $post_id ) {
		$cat  = get_post_meta( $post_id, '_tea_price_cat', true );
		$size = get_post_meta( $post_id, '_tea_price_size', true );
		if ( '' === $cat || '' === $size ) {
			return null;
		}

		static $price_map = null;
		static $unit      = null;
		if ( null === $price_map ) {
			$settings  = self::get_settings();
			$unit      = $settings['unit'] ?? 'ریال';
			$price_map = [];
			foreach ( self::get_calculated_rows() as $row ) {
				$price_map[ $row['category'] . '|' . $row['size'] ] = $row;
			}
		}

		$row = $price_map[ $cat . '|' . $size ] ?? null;
		if ( ! $row ) {
			return null;
		}
		$row['unit'] = $unit;
		return $row;
	}

	public static function register_admin_menu() {
		add_menu_page(
			'مدیریت لیست قیمت روز',
			'لیست قیمت روز',
			'edit_pages',
			'tea-price-list',
			[ __CLASS__, 'render_admin_page' ],
			'dashicons-chart-line',
			4
		);
	}

	public static function handle_save_daily_percent() {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'دسترسی غیرمجاز' );
		}
		check_admin_referer( 'tea_save_daily_percent_nonce' );

		$settings                              = self::get_settings();
		$settings['mode']                      = ( isset( $_POST['mode'] ) && 'per_category' === $_POST['mode'] ) ? 'per_category' : 'global';
		$settings['official_global_percent']   = isset( $_POST['official_global_percent'] ) ? (float) str_replace( ',', '.', wp_unslash( $_POST['official_global_percent'] ) ) : 0;
		$settings['unofficial_global_percent'] = isset( $_POST['unofficial_global_percent'] ) ? (float) str_replace( ',', '.', wp_unslash( $_POST['unofficial_global_percent'] ) ) : 0;
		$settings['unit']                      = ( isset( $_POST['unit'] ) && 'تومان' === $_POST['unit'] ) ? 'تومان' : 'ریال';
		$settings['base_list_date']            = isset( $_POST['base_list_date'] ) ? sanitize_text_field( wp_unslash( $_POST['base_list_date'] ) ) : $settings['base_list_date'];
		$settings['note']                      = isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( $_POST['note'] ) ) : '';
		$settings['updated_at']                = current_time( 'Y/m/d H:i' );

		$off_cat_percents   = [];
		$unoff_cat_percents = [];

		if ( isset( $_POST['off_cat_percent'] ) && is_array( $_POST['off_cat_percent'] ) ) {
			foreach ( $_POST['off_cat_percent'] as $cat_name => $pct ) {
				$off_cat_percents[ sanitize_text_field( wp_unslash( $cat_name ) ) ] = (float) str_replace( ',', '.', wp_unslash( $pct ) );
			}
		}
		if ( isset( $_POST['unoff_cat_percent'] ) && is_array( $_POST['unoff_cat_percent'] ) ) {
			foreach ( $_POST['unoff_cat_percent'] as $cat_name => $pct ) {
				$unoff_cat_percents[ sanitize_text_field( wp_unslash( $cat_name ) ) ] = (float) str_replace( ',', '.', wp_unslash( $pct ) );
			}
		}

		$settings['official_category_percents']   = $off_cat_percents;
		$settings['unofficial_category_percents'] = $unoff_cat_percents;

		update_option( self::OPT_SETTINGS, $settings, false );

		wp_safe_redirect( add_query_arg( [ 'page' => 'tea-price-list', 'updated' => '1' ], admin_url( 'admin.php' ) ) );
		exit;
	}

	public static function handle_import_csv() {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'دسترسی غیرمجاز' );
		}
		check_admin_referer( 'tea_import_csv_nonce' );

		if ( empty( $_FILES['price_csv']['tmp_name'] ) ) {
			wp_safe_redirect( add_query_arg( [ 'page' => 'tea-price-list', 'error' => 'nofile' ], admin_url( 'admin.php' ) ) );
			exit;
		}

		$handle = fopen( $_FILES['price_csv']['tmp_name'], 'r' );
		if ( ! $handle ) {
			wp_safe_redirect( add_query_arg( [ 'page' => 'tea-price-list', 'error' => 'read' ], admin_url( 'admin.php' ) ) );
			exit;
		}

		$new_items = [];
		$row_num   = 0;
		while ( ( $data = fgetcsv( $handle, 1000, ',' ) ) !== false ) {
			$row_num++;
			if ( count( $data ) < 3 ) {
				continue;
			}
			$cat   = trim( preg_replace( '/^\xEF\xBB\xBF/', '', $data[0] ) );
			$size  = trim( $data[1] );
			$price = preg_replace( '/[^0-9]/', '', $data[2] );

			if ( 1 === $row_num && ! is_numeric( $price ) ) {
				continue;
			}
			if ( '' !== $cat && '' !== $size && '' !== $price ) {
				$new_items[] = [
					'category'   => sanitize_text_field( $cat ),
					'size'       => sanitize_text_field( $size ),
					'base_price' => (float) $price,
				];
			}
		}
		fclose( $handle );

		if ( ! empty( $new_items ) ) {
			update_option( self::OPT_BASE_PRICES, $new_items, false );
			$settings               = self::get_settings();
			$settings['updated_at'] = current_time( 'Y/m/d H:i' );
			update_option( self::OPT_SETTINGS, $settings, false );
		}

		wp_safe_redirect( add_query_arg( [ 'page' => 'tea-price-list', 'imported' => count( $new_items ) ], admin_url( 'admin.php' ) ) );
		exit;
	}

	public static function handle_reset_default() {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'دسترسی غیرمجاز' );
		}
		check_admin_referer( 'tea_reset_default_nonce' );
		self::seed_default_prices( true );
		wp_safe_redirect( add_query_arg( [ 'page' => 'tea-price-list', 'reset' => '1' ], admin_url( 'admin.php' ) ) );
		exit;
	}

	public static function handle_download_sample_csv() {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'دسترسی غیرمجاز' );
		}
		check_admin_referer( 'tea_sample_csv_nonce' );

		$items = self::get_base_items();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=afsharnejad-base-prices.csv' );
		$out = fopen( 'php://output', 'w' );
		fprintf( $out, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) );
		fputcsv( $out, [ 'دسته', 'سایز / مقطع', 'قیمت پایه' ] );
		foreach ( $items as $item ) {
			fputcsv( $out, [ $item['category'], $item['size'], $item['base_price'] ] );
		}
		fclose( $out );
		exit;
	}

	public static function render_admin_page() {
		$settings   = self::get_settings();
		$categories = self::get_categories();
		$rows       = self::get_calculated_rows();
		?>
		<div class="wrap" dir="rtl">
			<h1 style="font-weight:700; margin-bottom:16px;">تنظیم درصد روز (فاکتور رسمی و غیررسمی) — لیست قیمت افشارنژاد</h1>

			<?php if ( isset( $_GET['updated'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>درصدهای رسمی و غیررسمی امروز با موفقیت اعمال شدند و لیست سایت بروزرسانی شد.</p></div>
			<?php elseif ( isset( $_GET['imported'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo intval( $_GET['imported'] ); ?> ردیف از فایل CSV با موفقیت بارگذاری شد.</p></div>
			<?php elseif ( isset( $_GET['reset'] ) ) : ?>
				<div class="notice notice-info is-dismissible"><p>لیست پایه به مقادیر پیش‌فرض افشارنژاد بازگردانی شد.</p></div>
			<?php endif; ?>

			<div style="display:grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items:start; margin-top:16px;">
				<div style="background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px;">
					<h2 style="margin-top:0; color:#7D1138;">۱. تنظیم درصد امروز (فاکتور رسمی / فاکتور غیررسمی)</h2>
					<p class="description">برای کاهش قیمت عدد منفی (مثلاً <code>-12</code>) و برای افزایش قیمت عدد مثبت (مثلاً <code>+5.5</code>) وارد کنید.</p>

					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="tea_save_daily_percent">
						<?php wp_nonce_field( 'tea_save_daily_percent_nonce' ); ?>

						<table class="form-table">
							<tr>
								<th>حالت اعمال درصد</th>
								<td>
									<label style="margin-left:16px;">
										<input type="radio" name="mode" value="global" <?php checked( $settings['mode'], 'global' ); ?>>
										درصد یکسان روی کل لیست
									</label>
									<label>
										<input type="radio" name="mode" value="per_category" <?php checked( $settings['mode'], 'per_category' ); ?>>
										درصد مجزا برای هر دسته‌بندی
									</label>
								</td>
							</tr>
							<tr>
								<th>درصد کلی امروز (%)</th>
								<td>
									<div style="display:flex; gap:20px; flex-wrap:wrap;">
										<label style="background:#fdf2f5; padding:10px 14px; border-radius:6px; border:1px solid #f9d0dc;">
											<strong>فاکتور رسمی (%):</strong>
											<input type="number" step="0.1" name="official_global_percent" value="<?php echo esc_attr( $settings['official_global_percent'] ); ?>" style="width:100px; font-size:15px; font-weight:bold; margin-right:6px;">
										</label>
										<label style="background:#f8fafc; padding:10px 14px; border-radius:6px; border:1px solid #cbd5e1;">
											<strong>با اعمال ۱۰٪ مالیات (%):</strong>
											<input type="number" step="0.1" name="unofficial_global_percent" value="<?php echo esc_attr( $settings['unofficial_global_percent'] ); ?>" style="width:100px; font-size:15px; font-weight:bold; margin-right:6px;">
										</label>
									</div>
								</td>
							</tr>
							<tr>
								<th>درصد به تفکیک دسته (%)</th>
								<td>
									<div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:10px;">
										<?php foreach ( $categories as $cat ) :
											$off_val   = $settings['official_category_percents'][ $cat ] ?? $settings['official_global_percent'];
											$unoff_val = $settings['unofficial_category_percents'][ $cat ] ?? $settings['unofficial_global_percent'];
											?>
											<div style="background:#f9fafb; padding:10px; border-radius:6px; border:1px solid #e5e7eb;">
												<div style="font-weight:700; margin-bottom:6px;"><?php echo esc_html( $cat ); ?></div>
												<div style="display:flex; gap:10px; align-items:center; font-size:12px;">
													<label>رسمی: <input type="number" step="0.1" name="off_cat_percent[<?php echo esc_attr( $cat ); ?>]" value="<?php echo esc_attr( $off_val ); ?>" style="width:72px;"> %</label>
													<label>با ۱۰٪ مالیات: <input type="number" step="0.1" name="unoff_cat_percent[<?php echo esc_attr( $cat ); ?>]" value="<?php echo esc_attr( $unoff_val ); ?>" style="width:72px;"> %</label>
												</div>
											</div>
										<?php endforeach; ?>
									</div>
								</td>
							</tr>
							<tr>
								<th>واحد نمایش قیمت</th>
								<td>
									<select name="unit">
										<option value="ریال" <?php selected( $settings['unit'], 'ریال' ); ?>>ریال</option>
										<option value="تومان" <?php selected( $settings['unit'], 'تومان' ); ?>>تومان</option>
									</select>
								</td>
							</tr>
							<tr>
								<th><label for="base_list_date">تاریخ لیست پایه کارخانه</label></th>
								<td><input type="text" id="base_list_date" name="base_list_date" value="<?php echo esc_attr( $settings['base_list_date'] ); ?>"></td>
							</tr>
							<tr>
								<th><label for="note">توضیح کوتاه بالای جدول سایت</label></th>
								<td><input type="text" id="note" name="note" class="large-text" value="<?php echo esc_attr( $settings['note'] ); ?>"></td>
							</tr>
						</table>

						<p>
							<button type="submit" class="button button-primary button-hero" style="background:#7D1138; border-color:#7D1138;">
								اعمال درصدهای امروز و بروزرسانی سایت
							</button>
						</p>
					</form>
				</div>

				<div style="background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px;">
					<h2 style="margin-top:0;">۲. بروزرسانی ماهانه لیست پایه (CSV)</h2>
					<p class="description">هر ماه که لیست قیمت کارخانه تغییر کرد، فایل اکسل را با فرمت <strong>CSV UTF-8</strong> ذخیره و اینجا آپلود کنید.</p>

					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
						<input type="hidden" name="action" value="tea_import_csv">
						<?php wp_nonce_field( 'tea_import_csv_nonce' ); ?>
						<p><input type="file" name="price_csv" accept=".csv" required></p>
						<p><button type="submit" class="button button-secondary">آپلود و جایگزینی لیست پایه</button></p>
					</form>

					<hr>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom:10px;">
						<input type="hidden" name="action" value="tea_download_sample_csv">
						<?php wp_nonce_field( 'tea_sample_csv_nonce' ); ?>
						<button type="submit" class="button">دانلود فایل CSV فعلی (نمونه اکسل)</button>
					</form>

					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('لیست به مقادیر پیش‌فرض افشارنژاد برگردد؟');">
						<input type="hidden" name="action" value="tea_reset_default_prices">
						<?php wp_nonce_field( 'tea_reset_default_nonce' ); ?>
						<button type="submit" class="button-link-delete">بازگردانی به لیست پیش‌فرض افشارنژاد</button>
					</form>
				</div>
			</div>

			<div style="background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px; margin-top:20px;">
				<h2 style="margin-top:0;">پیش‌نمایش قیمت‌های امروز در سایت (<?php echo count( $rows ); ?> ردیف)</h2>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>دسته‌بندی</th>
							<th>سایز / مقطع</th>
							<th>قیمت پایه (<?php echo esc_html( $settings['unit'] ); ?>)</th>
							<th>قیمت فاکتور رسمی (<?php echo esc_html( $settings['unit'] ); ?>)</th>
							<th>با اعمال ۱۰ درصد مالیات (<?php echo esc_html( $settings['unit'] ); ?>)</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) : ?>
							<tr>
								<td><?php echo esc_html( $row['category'] ); ?></td>
								<td dir="ltr" style="text-align:right; font-weight:600;"><?php echo esc_html( $row['size'] ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $row['base_price'] ) ); ?></td>
								<td style="font-weight:700; color:#7D1138;">
									<?php echo esc_html( number_format_i18n( $row['official_price'] ) ); ?>
									<small style="color:#64748b;" dir="ltr">(<?php echo esc_html( $row['official_percent'] ); ?>%)</small>
								</td>
								<td style="font-weight:700; color:#0f172a;">
									<?php echo esc_html( number_format_i18n( $row['unofficial_price'] ) ); ?>
									<small style="color:#64748b;" dir="ltr">(<?php echo esc_html( $row['unofficial_percent'] ); ?>%)</small>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php
	}
}
