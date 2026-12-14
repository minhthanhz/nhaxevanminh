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
}
add_action( 'wp_enqueue_scripts', 'van_minh_ticket_assets' );

function van_minh_ticket_body_classes( $classes ) {
	if ( is_front_page() ) { $classes[] = 'is-home'; }
	if ( get_query_var( 'van_minh_ticket_booking' ) ) {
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
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'van_minh_ticket_booking_menu_link', 10, 2 );

function van_minh_ticket_register_route_rewrite() {
	add_rewrite_rule( '^ve-xe/([a-z0-9-]+)/?$', 'index.php?van_minh_ticket_route=$matches[1]', 'top' );
	add_rewrite_rule( '^dat-ve/?$', 'index.php?van_minh_ticket_booking=1', 'top' );
	add_rewrite_rule( '^van-phong/?$', 'index.php?van_minh_ticket_offices=1', 'top' );
	if ( get_option( 'van_minh_ticket_route_rewrite_version' ) !== '3' ) {
		flush_rewrite_rules( false );
		update_option( 'van_minh_ticket_route_rewrite_version', '3' );
	}
}
add_action( 'init', 'van_minh_ticket_register_route_rewrite' );

function van_minh_ticket_route_query_var( $vars ) {
	$vars[] = 'van_minh_ticket_route';
	$vars[] = 'van_minh_ticket_booking';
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
	if ( get_query_var( 'van_minh_ticket_route' ) ) {
		$route_template = get_template_directory() . '/route-results.php';
		if ( file_exists( $route_template ) ) { return $route_template; }
	}
	return $template;
}
add_filter( 'template_include', 'van_minh_ticket_route_template' );
