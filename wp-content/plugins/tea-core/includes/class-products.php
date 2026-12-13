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
}
