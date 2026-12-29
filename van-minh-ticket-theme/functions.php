<?php
/** Theme setup and assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function van_minh_ticket_setup() {
	load_theme_textdomain( 'van-minh-ticket', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 72, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Menu chính', 'van-minh-ticket' ), 'footer' => __( 'Menu chân trang', 'van-minh-ticket' ) ) );
}
add_action( 'after_setup_theme', 'van_minh_ticket_setup' );

/** Keep public page responses in UTF-8 so Vietnamese text is decoded correctly. */
function van_minh_ticket_utf8_headers( $headers ) {
	if ( ! is_admin() && ! is_feed() ) {
		$headers['Content-Type'] = 'text/html; charset=UTF-8';
	}
	return $headers;
}
add_filter( 'wp_headers', 'van_minh_ticket_utf8_headers', 999 );

function van_minh_ticket_assets() {
	$version = wp_get_theme()->get( 'Version' );
	$main_css_path = get_template_directory() . '/assets/css/main.css';
	$main_js_path  = get_template_directory() . '/assets/js/main.js';
	$main_css_version = file_exists( $main_css_path ) ? filemtime( $main_css_path ) : $version;
	$main_js_version  = file_exists( $main_js_path ) ? filemtime( $main_js_path ) : $version;
	wp_enqueue_style( 'van-minh-ticket-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style( 'van-minh-ticket-main', get_template_directory_uri() . '/assets/css/main.css', array( 'van-minh-ticket-style' ), $main_css_version );
	wp_enqueue_script( 'van-minh-ticket-main', get_template_directory_uri() . '/assets/js/main.js', array(), $main_js_version, true );
	wp_localize_script( 'van-minh-ticket-main', 'vanMinhBookingConfig', array(
		'cf7FormId' => van_minh_ticket_booking_cf7_form_id(),
		'homeUrl'   => home_url( '/' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'van_minh_ticket_assets' );

function van_minh_ticket_booking_cf7_setting() {
	register_setting( 'general', 'van_minh_ticket_booking_cf7_form_id', array( 'sanitize_callback' => 'absint' ) );
	add_settings_field( 'van_minh_ticket_booking_cf7_form_id', 'Contact Form 7 đặt vé', 'van_minh_ticket_booking_cf7_field', 'general' );
}
add_action( 'admin_init', 'van_minh_ticket_booking_cf7_setting' );

function van_minh_ticket_booking_cf7_form_id() {
	$form_id = absint( get_option( 'van_minh_ticket_booking_cf7_form_id', 0 ) );
	if ( $form_id && get_post_type( $form_id ) === 'wpcf7_contact_form' && get_post_status( $form_id ) === 'publish' ) { return $form_id; }
	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) { return 0; }
	$forms = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'publish', 'numberposts' => -1 ) );
	foreach ( $forms as $form ) {
		if ( preg_match( '/đặt\s*v[ée]|booking|reservation/i', $form->post_title ) ) { return absint( $form->ID ); }
	}
	return 0;
}

function van_minh_ticket_booking_cf7_field() {
	$form_id = van_minh_ticket_booking_cf7_form_id();
	$forms = post_type_exists( 'wpcf7_contact_form' ) ? get_posts( array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) : array();
	echo '<select name="van_minh_ticket_booking_cf7_form_id"><option value="0">Chọn biểu mẫu Contact Form 7</option>';
	foreach ( $forms as $form ) {
		printf( '<option value="%1$d" %2$s>%3$s</option>', absint( $form->ID ), selected( $form_id, $form->ID, false ), esc_html( $form->post_title ) );
	}
	echo '</select><p class="description">Chọn biểu mẫu có trường họ tên, số điện thoại và nội dung (ví dụ: your-name, your-tel, your-message). Người nhận thư được cấu hình trong tab Mail của biểu mẫu Contact Form 7.</p>';
}

function van_minh_ticket_booking_cf7_transport() {
	if ( ! get_query_var( 'van_minh_ticket_route' ) || ! shortcode_exists( 'contact-form-7' ) ) { return; }
	$form_id = van_minh_ticket_booking_cf7_form_id();
	if ( ! $form_id ) { return; }
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) { wpcf7_enqueue_scripts(); }
	echo '<div id="booking-cf7-transport" class="booking-cf7-transport" aria-hidden="true">' . do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ) . '</div>';
}
add_action( 'wp_footer', 'van_minh_ticket_booking_cf7_transport', 5 );

function van_minh_ticket_body_classes( $classes ) {
	if ( is_front_page() ) { $classes[] = 'is-home'; }
	if ( get_query_var( 'van_minh_ticket_booking' ) ) {
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_invoice' ) ) {
		$classes[] = 'is-ticket-invoice';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_contact' ) ) {
		$classes[] = 'is-ticket-contact';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_payment' ) ) {
		$classes[] = 'is-ticket-payment';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_policy' ) ) {
		$classes[] = 'is-ticket-policy';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_terms' ) ) {
		$classes[] = 'is-ticket-terms';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_offices' ) ) {
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	if ( get_query_var( 'van_minh_ticket_about' ) ) {
		$classes[] = 'is-ticket-about';
		$classes[] = 'is-ticket-booking';
		$classes[] = 'is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'van_minh_ticket_body_classes' );

function van_minh_ticket_booking_menu_link( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) { return $items; }
	foreach ( $items as $item ) {
		if ( 'dat-ve' === sanitize_title( $item->title ) ) {
			$item->url = home_url( '/dat-ve/' );
		}
		if ( 'van-phong' === sanitize_title( $item->title ) ) {
			$item->url = home_url( '/van-phong/' );
		}
		if ( 'hoa-don' === sanitize_title( $item->title ) ) {
			$item->url = home_url( '/hoa-don/' );
		}
		if ( 'gioi-thieu' === sanitize_title( $item->title ) ) {
			$item->url = home_url( '/gioi-thieu/' );
		}
		if ( 'lien-he' === sanitize_title( $item->title ) || 'liên-hệ' === sanitize_title( $item->title ) ) {
			$item->url = home_url( '/lien-he/' );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'van_minh_ticket_booking_menu_link', 10, 2 );

function van_minh_ticket_register_route_rewrite() {
	add_rewrite_rule( '^ve-xe/([a-z0-9-]+)/?$', 'index.php?van_minh_ticket_route=$matches[1]', 'top' );
	add_rewrite_rule( '^dat-ve/?$', 'index.php?van_minh_ticket_booking=1', 'top' );
	add_rewrite_rule( '^hoa-don/?$', 'index.php?van_minh_ticket_invoice=1', 'top' );
	add_rewrite_rule( '^lien-he/?$', 'index.php?van_minh_ticket_contact=1', 'top' );
	add_rewrite_rule( '^thu-tuc-thanh-toan/?$', 'index.php?van_minh_ticket_payment=1', 'top' );
	add_rewrite_rule( '^chinh-sach-doi-tra/?$', 'index.php?van_minh_ticket_policy=1', 'top' );
	add_rewrite_rule( '^chinh-sach-dieu-khoan-su-dung/?$', 'index.php?van_minh_ticket_terms=1', 'top' );
	add_rewrite_rule( '^van-phong/?$', 'index.php?van_minh_ticket_offices=1', 'top' );
	add_rewrite_rule( '^gioi-thieu/?$', 'index.php?van_minh_ticket_about=1', 'top' );
	if ( get_option( 'van_minh_ticket_route_rewrite_version' ) !== '11' ) {
		flush_rewrite_rules( false );
		update_option( 'van_minh_ticket_route_rewrite_version', '11' );
	}
}
add_action( 'init', 'van_minh_ticket_register_route_rewrite' );

function van_minh_ticket_route_query_var( $vars ) {
	$vars[] = 'van_minh_ticket_route';
	$vars[] = 'van_minh_ticket_booking';
	$vars[] = 'van_minh_ticket_invoice';
	$vars[] = 'van_minh_ticket_contact';
	$vars[] = 'van_minh_ticket_payment';
	$vars[] = 'van_minh_ticket_policy';
	$vars[] = 'van_minh_ticket_terms';
	$vars[] = 'van_minh_ticket_offices';
	$vars[] = 'van_minh_ticket_about';
	return $vars;
}
add_filter( 'query_vars', 'van_minh_ticket_route_query_var' );

function van_minh_ticket_route_template( $template ) {
	if ( is_page( 'gioi-thieu' ) ) {
		$about_page_template = get_template_directory() . '/page-gioi-thieu.php';
		if ( file_exists( $about_page_template ) ) { return $about_page_template; }
	}
	if ( get_query_var( 'van_minh_ticket_offices' ) ) {
		$offices_template = get_template_directory() . '/page-van-phong.php';
		if ( file_exists( $offices_template ) ) { return $offices_template; }
	}
	if ( get_query_var( 'van_minh_ticket_about' ) ) {
		$about_template = get_template_directory() . '/page-gioi-thieu.php';
		if ( file_exists( $about_template ) ) { return $about_template; }
	}
	if ( get_query_var( 'van_minh_ticket_booking' ) ) {
		$booking_template = get_template_directory() . '/page-dat-ve.php';
		if ( file_exists( $booking_template ) ) { return $booking_template; }
	}
	if ( get_query_var( 'van_minh_ticket_invoice' ) ) {
		$invoice_template = get_template_directory() . '/page-hoa-don.php';
		if ( file_exists( $invoice_template ) ) { return $invoice_template; }
	}
	if ( get_query_var( 'van_minh_ticket_contact' ) ) {
		$contact_template = get_template_directory() . '/page-lien-he.php';
		if ( file_exists( $contact_template ) ) { return $contact_template; }
	}
	if ( get_query_var( 'van_minh_ticket_payment' ) ) {
		$payment_template = get_template_directory() . '/page-thu-tuc-thanh-toan.php';
		if ( file_exists( $payment_template ) ) { return $payment_template; }
	}
	if ( get_query_var( 'van_minh_ticket_policy' ) ) {
		$policy_template = get_template_directory() . '/page-chinh-sach-doi-tra.php';
		if ( file_exists( $policy_template ) ) { return $policy_template; }
	}
	if ( get_query_var( 'van_minh_ticket_terms' ) ) {
		$terms_template = get_template_directory() . '/page-chinh-sach-dieu-khoan.php';
		if ( file_exists( $terms_template ) ) { return $terms_template; }
	}
	if ( get_query_var( 'van_minh_ticket_route' ) ) {
		$route_template = get_template_directory() . '/route-results.php';
		if ( file_exists( $route_template ) ) { return $route_template; }
	}
	return $template;
}
add_filter( 'template_include', 'van_minh_ticket_route_template' );

/** Return true when a SEO plugin already owns titles, metadata and schema. */
function van_minh_ticket_has_seo_plugin() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Route titles for the custom route endpoint, which has no WordPress post object. */
function van_minh_ticket_route_document_title( $title_parts ) {
	if ( get_query_var( 'van_minh_ticket_about' ) ) {
		$title_parts['title'] = 'Giới thiệu | Nhà xe Văn Minh';
		return $title_parts;
	}
	$route_slug = sanitize_title( get_query_var( 'van_minh_ticket_route' ) );
	if ( ! $route_slug ) { return $title_parts; }
	$route_names = array(
		'ha-noi-nghe-an' => 'Hà Nội – Nghệ An', 'ha-noi-ha-tinh' => 'Hà Nội – Hà Tĩnh',
		'ha-noi-ky-anh' => 'Hà Nội – Kỳ Anh', 'ha-noi-quang-binh' => 'Hà Nội – Quảng Bình',
		'ha-noi-da-nang' => 'Hà Nội – Đà Nẵng', 'nghe-an-ha-noi' => 'Nghệ An – Hà Nội',
		'nghe-an-ha-tinh' => 'Nghệ An – Hà Tĩnh', 'nghe-an-quang-binh' => 'Nghệ An – Quảng Bình',
		'nghe-an-da-nang' => 'Nghệ An – Đà Nẵng', 'ha-tinh-ha-noi' => 'Hà Tĩnh – Hà Nội',
		'ha-tinh-nghe-an' => 'Hà Tĩnh – Nghệ An', 'ha-tinh-quang-binh' => 'Hà Tĩnh – Quảng Bình',
		'ha-tinh-da-nang' => 'Hà Tĩnh – Đà Nẵng', 'ky-anh-ha-noi' => 'Kỳ Anh – Hà Nội',
		'ky-anh-da-nang' => 'Kỳ Anh – Đà Nẵng', 'quang-binh-ha-noi' => 'Quảng Bình – Hà Nội',
		'quang-binh-nghe-an' => 'Quảng Bình – Nghệ An', 'quang-binh-ha-tinh' => 'Quảng Bình – Hà Tĩnh',
		'da-nang-ha-noi' => 'Đà Nẵng – Hà Nội', 'da-nang-nghe-an' => 'Đà Nẵng – Nghệ An',
		'da-nang-ha-tinh' => 'Đà Nẵng – Hà Tĩnh', 'da-nang-ky-anh' => 'Đà Nẵng – Kỳ Anh',
	);
	$display_route = isset( $route_names[ $route_slug ] ) ? $route_names[ $route_slug ] : ucwords( str_replace( '-', ' ', $route_slug ) );
	$title_parts['title'] = 'Vé xe ' . $display_route . ' | Nhà xe Văn Minh';
	return $title_parts;
}
add_filter( 'document_title_parts', 'van_minh_ticket_route_document_title' );

/** SEO fallback for installations without Rank Math, Yoast, SEOPress or AIOSEO. */
function van_minh_ticket_seo_fallback() {
	if ( van_minh_ticket_has_seo_plugin() ) { return; }
	$description = 'Nhà xe Văn Minh cung cấp vé xe khách các tuyến Hà Nội, Nghệ An, Hà Tĩnh, Kỳ Anh, Quảng Bình và Đà Nẵng. Xem lịch chạy, điểm đón trả và đặt vé trực tuyến.';
	$title = wp_get_document_title();
	$url = is_singular() ? get_permalink() : home_url( '/' );
	$image = '';
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$post = get_post( $post_id );
		if ( $post ) {
			$source = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			$source = preg_replace( '/\\s+/', ' ', trim( $source ) );
			if ( $source ) { $description = wp_trim_words( $source, 30 ); }
			if ( has_post_thumbnail( $post_id ) ) { $image = get_the_post_thumbnail_url( $post_id, 'full' ); }
		}
	} elseif ( get_query_var( 'van_minh_ticket_route' ) ) {
		$description = 'Tra cứu lịch chạy, giá vé, dòng xe và điểm đón trả tuyến ' . str_replace( '-', ' – ', sanitize_title( get_query_var( 'van_minh_ticket_route' ) ) ) . ' của nhà xe Văn Minh. Chọn chuyến và đặt vé trực tuyến.';
		$url = home_url( '/ve-xe/' . sanitize_title( get_query_var( 'van_minh_ticket_route' ) ) . '/' );
	} elseif ( is_front_page() ) {
		$url = home_url( '/' );
	}
	if ( get_query_var( 'van_minh_ticket_about' ) ) {
		$description = 'Tìm hiểu Nhà xe Văn Minh, các tuyến xe khách, dòng xe và dịch vụ đặt vé trực tuyến kết nối Hà Nội với Nghệ An, Hà Tĩnh, Kỳ Anh, Quảng Bình và Đà Nẵng.';
		$url = home_url( '/gioi-thieu/' );
	}
	$description = wp_trim_words( wp_strip_all_tags( $description ), 30 );
	if ( get_query_var( 'van_minh_ticket_route' ) || get_query_var( 'van_minh_ticket_about' ) ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:locale" content="vi_VN">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="Nhà xe Văn Minh">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image ) { echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n"; }
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	if ( $image ) { echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n"; }
	$schema = array(
		'@context' => 'https://schema.org', '@type' => 'Organization', '@id' => home_url( '/#organization' ),
		'name' => 'Nhà xe Văn Minh', 'url' => home_url( '/' ),
		'telephone' => '+84-1900-575-725', 'email' => 'contact@nhaxevanminh.vn',
	);
	if ( is_singular( 'post' ) ) {
		$schema = array(
			'@context' => 'https://schema.org', '@type' => 'BlogPosting',
			'headline' => wp_strip_all_tags( get_the_title( $post_id ) ),
			'description' => $description, 'datePublished' => get_the_date( DATE_W3C, $post_id ),
			'dateModified' => get_the_modified_date( DATE_W3C, $post_id ),
			'author' => array( '@type' => 'Organization', 'name' => 'Nhà xe Văn Minh' ),
			'publisher' => array( '@type' => 'Organization', 'name' => 'Nhà xe Văn Minh', 'url' => home_url( '/' ) ),
			'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => get_permalink( $post_id ) ),
		);
		if ( $image ) { $schema['image'] = array( $image ); }
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'van_minh_ticket_seo_fallback', 2 );

/** Vehicle and fare rows for standard WordPress posts. */
function van_minh_ticket_add_vehicle_info_meta_box() {
	add_meta_box( 'van-minh-ticket-vehicle-info', 'Thông tin xe & giá vé', 'van_minh_ticket_render_vehicle_info_meta_box', 'post', 'normal', 'high' );
}
add_action( 'add_meta_boxes_post', 'van_minh_ticket_add_vehicle_info_meta_box' );

function van_minh_ticket_render_vehicle_info_meta_box( $post ) {
	$vehicle_rows = get_post_meta( $post->ID, 'thong_tin', true );
	if ( ! is_array( $vehicle_rows ) ) { $vehicle_rows = array(); }
	$vehicle_rows = array_values( array_filter( $vehicle_rows, 'is_array' ) );
	if ( empty( $vehicle_rows ) ) { $vehicle_rows[] = array( 'icon' => '', 'title' => '', 'text' => '' ); }
	wp_nonce_field( 'van_minh_ticket_save_vehicle_info', 'van_minh_ticket_vehicle_info_nonce' );
	echo '<p>Thêm thông tin xe, giá vé hoặc liên hệ. Các dòng đã nhập sẽ xuất hiện bên dưới ảnh bài viết.</p>';
	echo '<table class="widefat striped vm-vehicle-info-table"><thead><tr><th style="width:30%">Icon (Font Awesome)</th><th style="width:25%">Tên mục</th><th>Thông tin / giá trị</th><th style="width:70px">Xóa</th></tr></thead><tbody data-next-index="' . esc_attr( count( $vehicle_rows ) ) . '">';
	foreach ( $vehicle_rows as $index => $row ) {
		$icon  = isset( $row['icon'] ) ? $row['icon'] : '';
		$title = isset( $row['title'] ) ? $row['title'] : '';
		$text  = isset( $row['text'] ) ? $row['text'] : '';
		echo '<tr><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[' . esc_attr( $index ) . '][icon]" value="' . esc_attr( $icon ) . '" placeholder="<i class=\'fas fa-bus\'></i>"></td><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[' . esc_attr( $index ) . '][title]" value="' . esc_attr( $title ) . '" placeholder="Ví dụ: Hãng xe"></td><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[' . esc_attr( $index ) . '][text]" value="' . esc_attr( $text ) . '" placeholder="Ví dụ: Hyundai Universe"></td><td><button type="button" class="button-link-delete vm-vehicle-remove-row">Xóa dòng</button></td></tr>';
	}
	echo '</tbody></table>';
	echo '<p><button type="button" class="button button-secondary vm-vehicle-add-row">Thêm dòng</button></p>';
	echo '<template class="vm-vehicle-row-template"><tr><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[__index__][icon]" value="" placeholder="<i class=\'fas fa-bus\'></i>"></td><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[__index__][title]" value="" placeholder="Ví dụ: Hãng xe"></td><td><input type="text" class="widefat" name="van_minh_ticket_vehicle_rows[__index__][text]" value="" placeholder="Ví dụ: Hyundai Universe"></td><td><button type="button" class="button-link-delete vm-vehicle-remove-row">Xóa dòng</button></td></tr></template>';
}

function van_minh_ticket_save_vehicle_info( $post_id ) {
	if ( ! isset( $_POST['van_minh_ticket_vehicle_info_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['van_minh_ticket_vehicle_info_nonce'] ) ), 'van_minh_ticket_save_vehicle_info' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( wp_is_post_revision( $post_id ) || 'post' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$submitted_rows = isset( $_POST['van_minh_ticket_vehicle_rows'] ) && is_array( $_POST['van_minh_ticket_vehicle_rows'] ) ? wp_unslash( $_POST['van_minh_ticket_vehicle_rows'] ) : array();
	$allowed_icon_html = array( 'i' => array( 'class' => true, 'aria-hidden' => true ) );
	$clean_rows = array();
	foreach ( $submitted_rows as $row ) {
		if ( ! is_array( $row ) ) { continue; }
		$icon = isset( $row['icon'] ) ? wp_kses( $row['icon'], $allowed_icon_html ) : '';
		$title = isset( $row['title'] ) ? sanitize_text_field( $row['title'] ) : '';
		$text = isset( $row['text'] ) ? sanitize_text_field( $row['text'] ) : '';
		if ( '' === trim( wp_strip_all_tags( $icon ) ) && '' === $title && '' === $text ) { continue; }
		$clean_rows[] = array( 'icon' => $icon, 'title' => $title, 'text' => $text );
	}
	if ( empty( $clean_rows ) ) { delete_post_meta( $post_id, 'thong_tin' ); }
	else { update_post_meta( $post_id, 'thong_tin', $clean_rows ); }
}
add_action( 'save_post_post', 'van_minh_ticket_save_vehicle_info' );

function van_minh_ticket_vehicle_info_admin_script() {
	echo '<script>(function(){document.addEventListener("click",function(event){var add=event.target.closest(".vm-vehicle-add-row");if(add){var box=add.closest(".inside");if(!box){return;}var table=box.querySelector(".vm-vehicle-info-table");var template=box.querySelector(".vm-vehicle-row-template");if(!table||!template){return;}var body=table.querySelector("tbody");var index=parseInt(body.getAttribute("data-next-index"),10)||0;body.setAttribute("data-next-index",index+1);body.insertAdjacentHTML("beforeend",template.innerHTML.replace(/__index__/g,String(index)));}var remove=event.target.closest(".vm-vehicle-remove-row");if(remove){var row=remove.closest("tr");if(row){row.remove();}}});})();</script>';
}
add_action( 'admin_footer-post.php', 'van_minh_ticket_vehicle_info_admin_script' );
add_action( 'admin_footer-post-new.php', 'van_minh_ticket_vehicle_info_admin_script' );