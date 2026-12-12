<?php
/**
 * Proforma Invoice Request Handler (Saves in Admin + Emails Recipients).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TEA_Proforma {

	public static function init() {
		add_action( 'init', [ __CLASS__, 'register_cpt' ] );
		add_action( 'admin_post_tea_submit_proforma', [ __CLASS__, 'handle_submit' ] );
		add_action( 'admin_post_nopriv_tea_submit_proforma', [ __CLASS__, 'handle_submit' ] );
		add_filter( 'manage_tea_proforma_posts_columns', [ __CLASS__, 'admin_columns' ] );
		add_action( 'manage_tea_proforma_posts_custom_column', [ __CLASS__, 'admin_column_content' ], 10, 2 );
	}

	public static function register_cpt() {
		register_post_type( 'tea_proforma', [
			'labels' => [
				'name'          => 'درخواست‌های پیش‌فاکتور',
				'singular_name' => 'درخواست پیش‌فاکتور',
				'menu_name'     => 'پیش‌فاکتورها',
			],
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-media-spreadsheet',
			'menu_position'   => 6,
			'supports'        => [ 'title', 'editor' ],
			'capabilities'    => [
				'create_posts' => 'do_not_allow',
			],
			'map_meta_cap'    => true,
		] );
	}

	public static function admin_columns( $columns ) {
		return [
			'cb'       => $columns['cb'],
			'title'    => 'نام مشتری / شرکت',
			'phone'    => 'شماره تماس',
			'city'     => 'شهر',
			'items'    => 'تعداد اقلام',
			'date'     => 'تاریخ ثبت',
		];
	}

	public static function admin_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'phone':
				echo esc_html( get_post_meta( $post_id, '_tea_phone', true ) );
				break;
			case 'city':
				echo esc_html( get_post_meta( $post_id, '_tea_city', true ) );
				break;
			case 'items':
				$items = get_post_meta( $post_id, '_tea_items', true );
				echo is_array( $items ) ? count( $items ) . ' قلم' : '—';
				break;
		}
	}

	public static function handle_submit() {
		$redirect_url = wp_get_referer() ?: home_url( '/proforma/' );

		if ( ! isset( $_POST['tea_proforma_nonce'] ) || ! wp_verify_nonce( $_POST['tea_proforma_nonce'], 'tea_proforma_submit' ) ) {
			wp_safe_redirect( add_query_arg( 'proforma_status', 'error', $redirect_url ) );
			exit;
		}

		// Honeypot anti-spam
		if ( ! empty( $_POST['tea_website_hp'] ) ) {
			wp_safe_redirect( add_query_arg( 'proforma_status', 'sent', $redirect_url ) );
			exit;
		}

		$full_name    = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
		$company      = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
		$phone        = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$email        = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$city         = sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) );
		$invoice_type = sanitize_text_field( wp_unslash( $_POST['invoice_type'] ?? 'فاکتور رسمی' ) );
		$notes        = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

		if ( empty( $full_name ) || empty( $phone ) ) {
			wp_safe_redirect( add_query_arg( 'proforma_status', 'missing', $redirect_url ) );
			exit;
		}

		// Parse line items
		$categories = (array) ( $_POST['item_category'] ?? [] );
		$sizes      = (array) ( $_POST['item_size'] ?? [] );
		$lengths    = (array) ( $_POST['item_length'] ?? [] );
		$items      = [];

		foreach ( $categories as $idx => $cat ) {
			$cat_clean  = sanitize_text_field( wp_unslash( $cat ) );
			$size_clean = sanitize_text_field( wp_unslash( $sizes[ $idx ] ?? '' ) );
			$len_clean  = sanitize_text_field( wp_unslash( $lengths[ $idx ] ?? '' ) );
			if ( '' !== $cat_clean || '' !== $size_clean ) {
				$items[] = [
					'category' => $cat_clean,
					'size'     => $size_clean,
					'length'   => $len_clean,
				];
			}
		}

		// Optional file attachment
		$attachments = [];
		$file_url    = '';
		if ( ! empty( $_FILES['request_file']['name'] ) && $_FILES['request_file']['size'] <= 5 * 1024 * 1024 ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$uploaded = wp_handle_upload( $_FILES['request_file'], [ 'test_form' => false ] );
			if ( empty( $uploaded['error'] ) && ! empty( $uploaded['file'] ) ) {
				$attachments[] = $uploaded['file'];
				$file_url      = $uploaded['url'];
			}
		}

		// Build HTML body
		$html  = '<div dir="rtl" style="font-family:Tahoma,Arial,sans-serif; line-height:1.8; color:#1e293b;">';
		$html .= '<h2 style="color:#7D1138; border-bottom:2px solid #7D1138; padding-bottom:8px;">درخواست پیش‌فاکتور جدید — تأمین الکتریک البرز</h2>';
		$html .= '<p><strong>نام و نام خانوادگی:</strong> ' . esc_html( $full_name ) . '</p>';
		if ( $company ) {
			$html .= '<p><strong>نام شرکت / پروژه:</strong> ' . esc_html( $company ) . '</p>';
		}
		$html .= '<p><strong>شماره تماس:</strong> ' . esc_html( $phone ) . '</p>';
		if ( $email ) {
			$html .= '<p><strong>ایمیل مشتری:</strong> ' . esc_html( $email ) . '</p>';
		}
		if ( $city ) {
			$html .= '<p><strong>شهر مقصد:</strong> ' . esc_html( $city ) . '</p>';
		}
		$html .= '<p><strong>نوع فاکتور درخواستی:</strong> <span style="color:#7D1138; font-weight:bold;">' . esc_html( $invoice_type ) . '</span></p>';

		if ( ! empty( $items ) ) {
			$html .= '<h3>اقلام درخواستی:</h3>';
			$html .= '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse; width:100%; border-color:#cbd5e1;">';
			$html .= '<thead style="background:#f1f5f9;"><tr><th>ردیف</th><th>نوع سیم / کابل</th><th>سایز / مقطع</th><th>متراژ (متر)</th></tr></thead><tbody>';
			foreach ( $items as $i => $it ) {
				$html .= '<tr><td>' . ( $i + 1 ) . '</td><td>' . esc_html( $it['category'] ) . '</td><td dir="ltr">' . esc_html( $it['size'] ) . '</td><td>' . esc_html( $it['length'] ) . '</td></tr>';
			}
			$html .= '</tbody></table>';
		}

		if ( $notes ) {
			$html .= '<p style="margin-top:14px;"><strong>توضیحات تکمیلی:</strong><br>' . nl2br( esc_html( $notes ) ) . '</p>';
		}
		if ( $file_url ) {
			$html .= '<p><strong>فایل پیوست:</strong> <a href="' . esc_url( $file_url ) . '">مشاهده / دانلود فایل</a></p>';
		}
		$html .= '</div>';

		// Save record in WP Admin
		$post_title = $full_name . ( $company ? ' (' . $company . ')' : '' );
		$post_id    = wp_insert_post( [
			'post_type'    => 'tea_proforma',
			'post_title'   => $post_title,
			'post_content' => $html,
			'post_status'  => 'publish',
		] );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_tea_phone', $phone );
			update_post_meta( $post_id, '_tea_city', $city );
			update_post_meta( $post_id, '_tea_items', $items );
		}

		// Send email to configured recipients
		$subject = 'درخواست پیش‌فاکتور جدید از ' . $post_title;
		$headers = [ 'Content-Type: text/html; charset=UTF-8' ];
		if ( $email ) {
			$headers[] = 'Reply-To: ' . $full_name . ' <' . $email . '>';
		}

		wp_mail( TEA_PROFORMA_RECIPIENTS, $subject, $html, $headers, $attachments );

		wp_safe_redirect( add_query_arg( 'proforma_status', 'sent', $redirect_url ) );
		exit;
	}
}
