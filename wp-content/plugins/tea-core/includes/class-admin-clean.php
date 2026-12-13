<?php
/**
 * Clean WordPress Dashboard & Quick Access Widget for Tamin Electric Alborz.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Admin_Clean {

	public static function init() {
		add_action( 'wp_dashboard_setup', [ __CLASS__, 'register_dashboard_widget' ] );
		add_action( 'admin_menu', [ __CLASS__, 'simplify_menus_for_client' ], 999 );
	}

	public static function register_dashboard_widget() {
		wp_add_dashboard_widget(
			'tea_quick_actions',
			'مدیریت سریع — تأمین الکتریک البرز',
			[ __CLASS__, 'render_widget' ]
		);
	}

	public static function render_widget() {
		$settings = TEA_Price_List::get_settings();
		?>
		<div dir="rtl" style="line-height:1.8;">
			<p>خوش آمدید! وضعیت فعلی لیست قیمت روز:</p>
			<ul style="background:#f8fafc; padding:10px 16px; border-radius:6px; border:1px solid #e2e8f0; list-style:none; margin:0 0 12px;">
				<li><strong>حالت اعمال درصد:</strong> <?php echo 'per_category' === $settings['mode'] ? 'مجزا برای هر دسته' : 'درصد یکسان روی کل لیست'; ?></li>
				<li><strong>درصد فاکتور رسمی:</strong> <span dir="ltr"><?php echo esc_html( $settings['official_global_percent'] ); ?>%</span></li>
				<li><strong>درصد با اعمال ۱۰٪ مالیات:</strong> <span dir="ltr"><?php echo esc_html( $settings['unofficial_global_percent'] ); ?>%</span></li>
				<li><strong>آخرین بروزرسانی:</strong> <?php echo esc_html( $settings['updated_at'] ); ?></li>
			</ul>
			<p style="display:flex; flex-wrap:wrap; gap:8px;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tea-price-list' ) ); ?>" class="button button-primary" style="background:#7D1138; border-color:#7D1138;">تنظیم درصد امروز</a>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=tea_product' ) ); ?>" class="button">افزودن محصول جدید</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tea_proforma' ) ); ?>" class="button">مشاهده پیش‌فاکتورها</a>
				<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="button">نوشتن مقاله جدید</a>
			</p>
		</div>
		<?php
	}

	public static function simplify_menus_for_client() {
		if ( ! current_user_can( 'manage_options' ) ) {
			remove_menu_page( 'edit-comments.php' );
			remove_menu_page( 'tools.php' );
		}
	}
}
