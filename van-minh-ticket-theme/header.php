<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Bỏ qua đến nội dung', 'van-minh-ticket' ); ?></a>
<div class="topline"><div class="container topline-inner"><span>🚍 Đi muôn nơi, trọn niềm vui</span><a href="tel:1900575725">Tổng đài hỗ trợ <strong>1900 57 57 25</strong></a></div></div>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Nhà xe Văn Minh – Trang chủ">
			<img class="site-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo-Van-Minh.png' ); ?>" alt="Nhà xe Văn Minh">
		</a>
		<button class="menu-toggle" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span><b class="screen-reader-text">Mở menu</b></button>
		<nav class="primary-nav" id="primary-navigation" aria-label="Menu chính">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'fallback_cb' => false ) ); ?>
			<?php if ( ! has_nav_menu( 'primary' ) ) : ?><ul class="nav-list"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a></li><li><a href="<?php echo esc_url( home_url( '/dat-ve/' ) ); ?>">Đặt Vé</a></li><li><a href="<?php echo esc_url( home_url( '/van-phong/' ) ); ?>">Văn Phòng</a></li><li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Hóa Đơn</a></li><li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Liên Hệ</a></li></ul><?php endif; ?>
		</nav>
		<a class="header-booking" href="<?php echo esc_url( home_url( '/dat-ve/' ) ); ?>"><svg class="nav-phone-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 9a3 3 0 0 0 0 6v3a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-3a3 3 0 0 1 0-6V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v3Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M13 5v2m0 3v2m0 3v2m0 3v1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span class="booking-label">Đặt Vé Ngay</span></a>
		<a class="header-phone" href="tel:1900575725"><span aria-hidden="true">☎</span><span><small>Đặt vé nhanh</small><strong>1900 57 57 25</strong></span></a>
	</div>
</header>
