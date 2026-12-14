<?php
/** Office directory page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$office_booking_home = home_url( '/' );
$office_results_base = home_url( '/ve-xe/' );
get_header();
?>
<main id="main-content" class="ticket-booking-page">
	<section class="booking-section" id="booking">
		<div class="container"><div class="booking-card booking-card-reveal">
			<form class="booking-form" action="<?php echo esc_url( $office_booking_home ); ?>" data-results-base="<?php echo esc_url( $office_results_base ); ?>" method="get">
				<label class="field"><span class="input-wrap"><svg class="booking-icon pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><select name="from" aria-label="Điểm đi" required><option value="">Chọn điểm đi</option><option>Hà Nội</option><option>Vinh</option><option>Hà Tĩnh</option><option>Đà Nẵng</option></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<button class="swap-button" type="button" aria-label="Đổi điểm đi và điểm đến"><svg class="booking-icon swap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15l-3-3m3 3-3 3M20 16H5l3 3m-3-3 3-3"/></svg></button>
				<label class="field"><span class="input-wrap"><svg class="booking-icon flag-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg><select name="to" aria-label="Điểm đến" required><option value="">Chọn điểm đến</option><option>Hà Nội</option><option>Vinh</option><option>Hà Tĩnh</option><option>Đà Nẵng</option></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<label class="field"><span class="input-wrap"><svg class="booking-icon calendar-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/></svg><input type="date" name="departure" aria-label="Ngày đi" required></span></label>
				<button class="booking-search" type="submit"><svg class="booking-icon search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><span>Tìm chuyến</span></button>
			</form>
		</div></div>
	</section>
	<div class="office-page-content">
		<nav class="ticket-breadcrumb" aria-label="Đường dẫn"><a href="<?php echo esc_url( $office_booking_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a><span aria-hidden="true">/</span><span>Văn Phòng</span></nav>
		<h1 class="office-page-title">Địa Chỉ Văn Phòng | Xe Văn Minh</h1>
		<section class="office-system-section office-page-section" aria-label="Danh sách văn phòng Văn Minh">
			<div class="office-page-tabs office-city-tabs" role="tablist" aria-label="Chọn tỉnh thành">
				<button class="is-active" type="button" role="tab" aria-selected="true" data-office-city="ha-noi">Hà Nội</button>
				<button type="button" role="tab" aria-selected="false" data-office-city="nghe-an">Nghệ An</button>
				<button type="button" role="tab" aria-selected="false" data-office-city="ha-tinh">Hà Tĩnh</button>
				<button type="button" role="tab" aria-selected="false" data-office-city="quang-tri">Quảng Trị</button>
				<button type="button" role="tab" aria-selected="false" data-office-city="da-nang">Đà Nẵng</button>
			</div>
			<h2 data-office-city-heading>Văn Phòng Văn Minh Tại Hà Nội</h2>
			<div class="office-directory-cards" aria-live="polite"></div>
			<p class="office-list-empty" hidden>Thông tin địa chỉ đang được cập nhật. Vui lòng liên hệ tổng đài để được hỗ trợ.</p>
		</section>
	</div>
</main>
<?php get_footer(); ?>
