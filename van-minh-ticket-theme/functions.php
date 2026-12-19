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
	if ( get_option( 'van_minh_ticket_route_rewrite_version' ) !== '8' ) {
		flush_rewrite_rules( false );
		update_option( 'van_minh_ticket_route_rewrite_version', '8' );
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
	return $vars;
}
add_filter( 'query_vars', 'van_minh_ticket_route_query_var' );

function van_minh_ticket_route_template( $template ) {
	if ( get_query_var( 'van_minh_ticket_offices' ) ) {
		$offices_template = get_template_directory() . '/page-van-phong.php';
		if ( file_exists( $offices_template ) ) { return $offices_template; }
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
