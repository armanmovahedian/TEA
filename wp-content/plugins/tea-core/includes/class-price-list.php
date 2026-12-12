<?php
/**
 * Daily Price List Engine with Global / Per-Category Percentage Adjustment & CSV Import.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Price_List {

	const OPT_BASE_PRICES = 'tea_base_prices';
	const OPT_SETTINGS    = 'tea_price_settings';

	public static function init() {
		add_action( 'admin_menu', [ __CLASS__, 'register_admin_menu' ] );
		add_action( 'admin_post_tea_save_daily_percent', [ __CLASS__, 'handle_save_daily_percent' ] );
		add_action( 'admin_post_tea_import_csv', [ __CLASS__, 'handle_import_csv' ] );
		add_action( 'admin_post_tea_reset_default_prices', [ __CLASS__, 'handle_reset_default' ] );
		add_action( 'admin_post_tea_download_sample_csv', [ __CLASS__, 'handle_download_sample_csv' ] );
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
				'mode'              => 'global',
				'global_percent'    => 0,
				'category_percents' => [],
				'unit'              => 'ریال',
				'base_list_date'    => '1405/07/15',
				'updated_at'        => current_time( 'Y/m/d H:i' ),
				'note'              => 'قیمت‌ها بر اساس لیست کارخانه افشارنژاد و با احتساب درصد روز محاسبه شده است.',
			], false );
		}
	}

	public static function get_settings() {
		$defaults = [
			'mode'              => 'global',
			'global_percent'    => 0,
			'category_percents' => [],
			'unit'              => 'ریال',
			'base_list_date'    => '1405/07/15',
			'updated_at'        => current_time( 'Y/m/d H:i' ),
			'note'              => '',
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
	 * Calculate today's prices for every item.
	 */
	public static function get_calculated_rows() {
		$items    = self::get_base_items();
		$settings = self::get_settings();
		$mode     = $settings['mode'];
		$global   = (float) $settings['global_percent'];
		$cat_pcts = (array) $settings['category_percents'];

		$rows = [];
		foreach ( $items as $item ) {
			$cat        = $item['category'] ?? '';
			$size       = $item['size'] ?? '';
			$base_price = (float) ( $item['base_price'] ?? 0 );

			$percent = ( 'per_category' === $mode && isset( $cat_pcts[ $cat ] ) )
				? (float) $cat_pcts[ $cat ]
				: $global;

			$today_price = round( $base_price * ( 1 + ( $percent / 100 ) ) );

			$rows[] = [
				'category'    => $cat,
				'size'        => $size,
				'base_price'  => $base_price,
				'percent'     => $percent,
				'today_price' => $today_price,
			];
		}
		return $rows;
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

		$settings                      = self::get_settings();
		$settings['mode']              = ( isset( $_POST['mode'] ) && 'per_category' === $_POST['mode'] ) ? 'per_category' : 'global';
		$settings['global_percent']    = isset( $_POST['global_percent'] ) ? (float) str_replace( ',', '.', wp_unslash( $_POST['global_percent'] ) ) : 0;
		$settings['unit']              = ( isset( $_POST['unit'] ) && 'تومان' === $_POST['unit'] ) ? 'تومان' : 'ریال';
		$settings['base_list_date']    = isset( $_POST['base_list_date'] ) ? sanitize_text_field( wp_unslash( $_POST['base_list_date'] ) ) : $settings['base_list_date'];
		$settings['note']              = isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( $_POST['note'] ) ) : '';
		$settings['updated_at']        = current_time( 'Y/m/d H:i' );

		$cat_percents = [];
		if ( isset( $_POST['cat_percent'] ) && is_array( $_POST['cat_percent'] ) ) {
			foreach ( $_POST['cat_percent'] as $cat_name => $pct ) {
				$cat_percents[ sanitize_text_field( wp_unslash( $cat_name ) ) ] = (float) str_replace( ',', '.', wp_unslash( $pct ) );
			}
		}
		$settings['category_percents'] = $cat_percents;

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
			// Remove UTF-8 BOM from first cell
			$cat   = trim( preg_replace( '/^\xEF\xBB\xBF/', '', $data[0] ) );
			$size  = trim( $data[1] );
			$price = preg_replace( '/[^0-9]/', '', $data[2] );

			// Skip header row if non-numeric price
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
		fprintf( $out, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) ); // UTF-8 BOM for Excel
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
			<h1 style="font-weight:700; margin-bottom:16px;">تنظیم درصد روز و مدیریت لیست قیمت افشارنژاد</h1>

			<?php if ( isset( $_GET['updated'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>درصد امروز با موفقیت اعمال شد و قیمت‌های سایت بروزرسانی شدند.</p></div>
			<?php elseif ( isset( $_GET['imported'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo intval( $_GET['imported'] ); ?> ردیف از فایل CSV با موفقیت بارگذاری شد.</p></div>
			<?php elseif ( isset( $_GET['reset'] ) ) : ?>
				<div class="notice notice-info is-dismissible"><p>لیست پایه به مقادیر پیش‌فرض افشارنژاد بازگردانی شد.</p></div>
			<?php endif; ?>

			<div style="display:grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items:start; margin-top:16px;">
				<!-- بخش تنظیم درصد روزانه -->
				<div style="background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px;">
					<h2 style="margin-top:0; color:#7D1138;">۱. تنظیم درصد امروز (تغییر سریع صبحگاهی)</h2>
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
								<th><label for="global_percent">درصد کلی امروز (%)</label></th>
								<td>
									<input type="number" step="0.1" id="global_percent" name="global_percent" value="<?php echo esc_attr( $settings['global_percent'] ); ?>" style="width:140px; font-size:16px; font-weight:bold;"> %
								</td>
							</tr>
							<tr>
								<th>درصد به تفکیک دسته (%)</th>
								<td>
									<div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:10px;">
										<?php foreach ( $categories as $cat ) :
											$val = $settings['category_percents'][ $cat ] ?? $settings['global_percent'];
											?>
											<div style="background:#f9fafb; padding:8px 10px; border-radius:6px; border:1px solid #e5e7eb;">
												<label style="display:block; font-weight:600; margin-bottom:4px;"><?php echo esc_html( $cat ); ?></label>
												<input type="number" step="0.1" name="cat_percent[<?php echo esc_attr( $cat ); ?>]" value="<?php echo esc_attr( $val ); ?>" style="width:100px;"> %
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
								اعمال درصد امروز و بروزرسانی سایت
							</button>
						</p>
					</form>
				</div>

				<!-- بخش آپلود ماهانه CSV -->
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

			<!-- پیش‌نمایش زنده -->
			<div style="background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px; margin-top:20px;">
				<h2 style="margin-top:0;">پیش‌نمایش قیمت‌های امروز در سایت (<?php echo count( $rows ); ?> ردیف)</h2>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>دسته‌بندی</th>
							<th>سایز / مقطع</th>
							<th>قیمت پایه (<?php echo esc_html( $settings['unit'] ); ?>)</th>
							<th>درصد امروز</th>
							<th>قیمت نهایی امروز (<?php echo esc_html( $settings['unit'] ); ?>)</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) : ?>
							<tr>
								<td><?php echo esc_html( $row['category'] ); ?></td>
								<td dir="ltr" style="text-align:right; font-weight:600;"><?php echo esc_html( $row['size'] ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $row['base_price'] ) ); ?></td>
								<td dir="ltr" style="text-align:right;"><?php echo esc_html( $row['percent'] ); ?>%</td>
								<td style="font-weight:700; color:#7D1138;"><?php echo esc_html( number_format_i18n( $row['today_price'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<?php
	}
}
