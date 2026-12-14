<?php
/**
 * Booking page template for the dat-ve page.
 *
 * @package van-minh-ticket
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$booking_places = array(
	'ha-noi'     => 'Hà Nội',
	'nghe-an'    => 'Nghệ An',
	'ha-tinh'    => 'Hà Tĩnh',
	'ky-anh'     => 'Kỳ Anh',
	'quang-binh' => 'Quảng Bình',
	'da-nang'    => 'Đà Nẵng',
);
$booking_routes = array(
	array( 'ha-noi', 'nghe-an', 'Hà Nội → Nghệ An, Vinh, Cửa Lò', '300 Km', '5 Tiếng' ),
	array( 'ha-noi', 'ha-tinh', 'Hà Nội → Hà Tĩnh', '350 Km', '6 Tiếng' ),
	array( 'ha-noi', 'ky-anh', 'Hà Nội → Kỳ Anh', '400 Km', '6,5 Tiếng' ),
	array( 'ha-noi', 'quang-binh', 'Hà Nội → Quảng Bình', '490 Km', '8,5 Tiếng' ),
	array( 'ha-noi', 'da-nang', 'Hà Nội → Đà Nẵng', '750 Km', '13 Tiếng' ),
);
$reverse_routes = array();
foreach ( $booking_routes as $route ) {
	$reverse_routes[] = array( $route[1], $route[0], str_replace( 'Hà Nội → ', '', $route[2] ) . ' → Hà Nội', $route[3], $route[4] );
}
$booking_today = wp_date( 'Y-m-d', null, wp_timezone() );
$booking_results_base = home_url( '/ve-xe/' );
$booking_home = home_url( '/' );
get_header();
?>
<main id="main-content" class="ticket-booking-page">
	<section class="ticket-search-band" aria-label="Tìm chuyến xe">
		<div class="ticket-search-container">
			<form class="ticket-search-form booking-form" action="<?php echo esc_url( $booking_home ); ?>" data-results-base="<?php echo esc_url( $booking_results_base ); ?>" method="get">
				<label class="ticket-search-field"><span class="input-wrap"><svg class="booking-icon pin-icon ticket-search-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><select name="from" aria-label="Chọn điểm đi" required><option value="">Chọn điểm đi</option><?php foreach ( $booking_places as $slug => $place ) : ?><option value="<?php echo esc_attr( $place ); ?>"><?php echo esc_html( $place ); ?></option><?php endforeach; ?></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<button class="ticket-swap swap-button" type="button" aria-label="Đổi điểm đi và điểm đến"><svg class="booking-icon swap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15l-3-3m3 3-3 3M20 16H5l3 3m-3-3 3-3"/></svg></button>
				<label class="ticket-search-field"><span class="input-wrap"><svg class="booking-icon flag-icon ticket-search-icon ticket-search-icon-destination" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg><select name="to" aria-label="Chọn điểm đến" required><option value="">Chọn điểm đến</option><?php foreach ( $booking_places as $slug => $place ) : ?><option value="<?php echo esc_attr( $place ); ?>"><?php echo esc_html( $place ); ?></option><?php endforeach; ?></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<label class="ticket-search-field"><span class="input-wrap"><svg class="booking-icon calendar-icon ticket-search-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01"/></svg><input type="date" name="departure" aria-label="Chọn ngày đi" min="<?php echo esc_attr( $booking_today ); ?>" required></span></label>
				<button class="ticket-search-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>Tìm chuyến</button>
			</form>
		</div>
	</section>

	<div class="ticket-booking-content">
		<nav class="ticket-breadcrumb" aria-label="Đường dẫn"><a href="<?php echo esc_url( $booking_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5 9v11h14V9M9 20v-7h6v7"/></svg></a><span aria-hidden="true">/</span><span>Đặt Vé Xe</span></nav>
		<h1>Đặt Vé Xe Trực Tuyến | Xe Văn Minh</h1>
		<div class="ticket-route-columns">
			<?php foreach ( array( array( 'Khởi hành', 'Đi từ Hà Nội', $booking_routes ), array( 'Điểm đến', 'Đi đến Hà Nội', $reverse_routes ) ) as $column ) : ?>
			<section class="ticket-route-panel" aria-label="<?php echo esc_attr( $column[1] ); ?>">
				<header><span><?php echo esc_html( $column[0] ); ?></span><h2><?php echo esc_html( $column[1] ); ?></h2></header>
				<?php foreach ( $column[2] as $route ) : ?>
					<?php $route_url = home_url( '/ve-xe/' . $route[0] . '-' . $route[1] . '/' ); ?>
					<article class="ticket-route-row"><div><h3><?php echo esc_html( $route[2] ); ?></h3><p><?php echo esc_html( $route[3] ); ?><span aria-hidden="true">•</span><?php echo esc_html( $route[4] ); ?></p></div><a href="<?php echo esc_url( $route_url ); ?>">Đặt Vé</a></article>
				<?php endforeach; ?>
			</section>
			<?php endforeach; ?>
		</div>

		<section class="ticket-steps" aria-labelledby="ticket-steps-title">
			<h2 id="ticket-steps-title">Đặt vé nhanh trong 3 bước</h2>
			<div class="ticket-steps-grid">
				<article><span>1</span><div><h3>Tìm chuyến</h3><p>Chọn tuyến và ngày khởi hành</p></div></article>
				<article><span>2</span><div><h3>Chọn giờ &amp; điểm đón/trả</h3><p>Chọn giờ đi và điểm đón/trả phù hợp</p></div></article>
				<article><span>3</span><div><h3>Thanh toán &amp; nhận vé</h3><p>Hoàn tất đặt vé và nhận thông tin vé</p></div></article>
			</div>
		</section>

		<aside class="ticket-booking-help"><div><h2>Cần hỗ trợ đặt vé?</h2><p>Tổng đài hỗ trợ khách hàng 24/7</p></div><div class="ticket-help-actions"><a class="ticket-help-call" href="tel:0941859966">Gọi 0941 859 966</a><a class="ticket-help-zalo" href="https://zalo.me/436222969140738015" target="_blank" rel="noopener noreferrer">Chat Zalo</a></div></aside>
	</div>
</main>
<?php get_footer(); ?>
