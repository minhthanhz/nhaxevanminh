<?php
/** Search results for a selected route. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$route_slug = sanitize_title( get_query_var( 'van_minh_ticket_route' ) );
$places = array(
	'ha-noi' => 'Hà Nội',
	'nghe-an' => 'Nghệ An',
	'ha-tinh' => 'Hà Tĩnh',
	'ky-anh' => 'Kỳ Anh',
	'quang-binh' => 'Quảng Bình',
	'da-nang' => 'Đà Nẵng',
);
$origin = '';
$destination = '';
foreach ( $places as $from_slug => $from_name ) {
	$prefix = $from_slug . '-';
	if ( 0 === strpos( $route_slug, $prefix ) ) {
		$to_slug = substr( $route_slug, strlen( $prefix ) );
		if ( isset( $places[ $to_slug ] ) ) {
			$origin = $from_name;
			$destination = $places[ $to_slug ];
			break;
		}
	}
}
if ( ! $origin || ! $destination ) {
	status_header( 404 );
	$origin = 'Hà Nội';
	$destination = 'Nghệ An';
}

$travel_date = isset( $_GET['ngay'] ) ? sanitize_text_field( wp_unslash( $_GET['ngay'] ) ) : '';
$date_object = null;
if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $travel_date ) ) {
	$date_object = DateTimeImmutable::createFromFormat( '!Y-m-d', $travel_date );
	if ( ! $date_object || $date_object->format( 'Y-m-d' ) !== $travel_date ) { $date_object = null; }
}
if ( ! $date_object ) {
	$date_object = new DateTimeImmutable( 'today', wp_timezone() );
	$travel_date = $date_object->format( 'Y-m-d' );
}
$display_date = wp_date( 'd/m/Y', $date_object->getTimestamp(), wp_timezone() );
$result_title = sprintf( 'Đặt Vé Xe Từ %s Đi %s - Nhà Xe Văn Minh', $origin, $destination );
$home_url = home_url( '/' );
$results_base = home_url( '/ve-xe/' );
$place_slugs = array_flip( $places );
$gallery_sets = array(
	array( 'Xe-38-Giuong.jpg', 'Xe-38-Giuong-1.jpg', 'Xe-38-Giuong-2.jpg', 'Xe-38-Giuong-3.jpg', 'Xe-38-Giuong-5.jpg' ),
	array( 'Xe-Vip-21-Cabin.jpg', 'Xe-Vip-21-Cabin-1.jpg', 'Xe-Vip-21-Cabin-2.jpg', 'Xe-Vip-21-Cabin-3.jpg', 'Xe-Vip-21-Cabin-4.jpg' ),
	array( 'Xe-32-Giuong.jpg', 'Xe-32-Giuong-1.jpg', 'Xe-32-Giuong-2.jpg', 'Xe-32-Giuong-3.jpg', 'Xe-32-Giuong-4.jpg' ),
	array( 'Xe-34-Giuong.jpg', 'Xe-34-Giuong-1.jpg', 'Xe-34-Giuong-2.jpg', 'Xe-34-Giuong-3.jpg', 'Xe-34-Giuong-4.jpg' ),
);
$bus_options = array(
	array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '340.000đ', 'trips' => '15 chuyến', 'time' => '08:00–23:18' ),
	array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '510.000đ', 'trips' => '38 chuyến', 'time' => '08:30–23:25' ),
	array( 'name' => 'Giường Nằm 32 Chỗ', 'price' => '370.000đ', 'trips' => '7 chuyến', 'time' => '09:00–22:15' ),
	array( 'name' => 'Giường Nằm 34 Chỗ', 'price' => '350.000đ', 'trips' => '10 chuyến', 'time' => '10:30–23:15' ),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( $result_title ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'route-results-page is-home' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Bỏ qua đến nội dung</a>
<div class="topline"><div class="container topline-inner"><span>&#128652; Đi muôn nơi, trọn niềm vui</span><a href="tel:1900575725">Tổng đài hỗ trợ <strong>1900 57 57 25</strong></a></div></div><header class="site-header"><div class="container header-inner"><a class="brand" href="<?php echo esc_url( $home_url ); ?>" aria-label="Nhà xe Văn Minh - Trang chủ"><img class="site-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Logo-Van-Minh.png' ); ?>" alt="Nhà xe Văn Minh"></a><button class="menu-toggle" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span><b class="screen-reader-text">Mở menu</b></button><nav class="primary-nav" id="primary-navigation" aria-label="Menu chính"><ul class="nav-list"><li><a href="<?php echo esc_url( $home_url ); ?>">Trang chủ</a></li><li><a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>">Đặt Vé</a></li><li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Văn Phòng</a></li><li><a href="<?php echo esc_url( home_url( '/#invoice' ) ); ?>">Hóa Đơn</a></li><li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Liên Hệ</a></li></ul></nav><a class="header-booking" href="tel:1900575725"><span class="booking-label">Đặt Vé Ngay</span></a><a class="header-phone" href="tel:1900575725"><span>☎</span><span><small>Đặt vé nhanh</small><strong>1900 57 57 25</strong></span></a></div></header>
<main id="main-content" class="route-results-main">
	<section class="booking-section" aria-label="Tìm chuyến xe khác"><div class="container"><div class="booking-card"><form class="booking-form" action="<?php echo esc_url( $home_url ); ?>" data-results-base="<?php echo esc_url( $results_base ); ?>" method="get">
				<label class="field"><span class="input-wrap"><svg class="booking-icon pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><select name="from" aria-label="Điểm đi"><option value="">Chọn điểm đi</option><?php foreach ( $places as $slug => $name ) : ?><option value="<?php echo esc_attr( $name ); ?>" <?php selected( $origin, $name ); ?>><?php echo esc_html( $name ); ?></option><?php endforeach; ?></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<button class="swap-button" type="button" aria-label="Đổi điểm đi và điểm đến"><svg class="booking-icon swap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15l-3-3m3 3-3 3M20 16H5l3 3m-3-3 3-3"/></svg></button>
				<label class="field"><span class="input-wrap"><svg class="booking-icon flag-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg><select name="to" aria-label="Điểm đến"><option value="">Chọn điểm đến</option><?php foreach ( $places as $slug => $name ) : ?><option value="<?php echo esc_attr( $name ); ?>" <?php selected( $destination, $name ); ?>><?php echo esc_html( $name ); ?></option><?php endforeach; ?></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<label class="field"><span class="input-wrap"><svg class="booking-icon calendar-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/></svg><input type="date" name="departure" aria-label="Ngày đi" value="<?php echo esc_attr( $travel_date ); ?>" required></span></label>
				<button class="booking-search" type="submit"><svg class="booking-icon search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><span>Tìm chuyến</span></button>
			</form></div></div></section><div class="results-content">
		<div class="results-breadcrumb"><a href="<?php echo esc_url( $home_url ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5 9v11h14V9M9 20v-7h6v7"/></svg></a><span>/</span><span>Tuyến đường</span><span>/</span><span><?php echo esc_html( $origin . ' → ' . $destination ); ?></span></div>
		<h1><?php echo esc_html( $result_title ); ?></h1>
		<div class="results-date"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><?php echo esc_html( $display_date ); ?></div>
		<section class="bus-results-grid" aria-label="Các loại xe và chuyến">
			<?php foreach ( $bus_options as $index => $bus ) : ?>
			<article class="bus-result-card">
				<div class="bus-result-heading"><div><h2><?php echo esc_html( $bus['name'] ); ?></h2><span class="bus-rating"><b>★</b> 4.6 <small>(5 đánh giá)</small></span></div><div class="bus-result-price"><strong>Từ <?php echo esc_html( $bus['price'] ); ?></strong><a href="tel:1900575725">Đặt chỗ</a></div></div>
				<div class="bus-result-meta"><span><?php echo esc_html( $bus['trips'] . ' · ' . $bus['time'] ); ?></span></div>
				<div class="bus-result-tabs"><button class="is-active" type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m5 17 5-5 3 3 2-2 4 4"/></svg><span>Hình ảnh</span></button><button type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 8 3v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg><span>Chính sách</span></button><button type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10V5h18v5M4 10v9m16-9v9M4 15h16M7 10v5m5-5v5m5-5v5"/><path d="M3 19h18"/></svg><span>Sơ đồ giường</span></button><button type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v12H9l-5 4V5Z"/><path d="M8 10h.01M12 10h.01M16 10h.01"/></svg><span>Đánh giá</span></button></div>
				<div class="bus-result-gallery<?php echo 0 === $index ? ' bus-result-gallery-38' : ( 1 === $index ? ' bus-result-gallery-limousine' : ( 2 === $index ? ' bus-result-gallery-32' : ( 3 === $index ? ' bus-result-gallery-34' : '' ) ) ); ?>">
					<?php foreach ( $gallery_sets[ $index ] as $image_index => $image_id ) : ?>
					<?php $is_local_image = file_exists( get_template_directory() . '/assets/images/' . $image_id ); $image_url = $is_local_image ? get_template_directory_uri() . '/assets/images/' . $image_id : 'https://images.unsplash.com/' . $image_id . '?auto=format&fit=crop&w=600&q=80'; ?>
					<img class="bus-result-image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $bus['name'] ); ?>" loading="lazy">
					<?php endforeach; ?>
				</div>
				<div class="bus-result-dots"><?php if ( 0 === $index || 1 === $index || 2 === $index || 3 === $index ) : ?><button class="is-active" type="button" aria-label="Xem ảnh đầu tiên"></button><button type="button" aria-label="Xem các ảnh tiếp theo"></button><?php else : ?><i></i><i></i><?php endif; ?></div>
			</article>
			<?php endforeach; ?>
		</section>
		<section class="route-info-section" aria-labelledby="route-info-title">
			<h2 id="route-info-title">Thông tin tuyến đường</h2>
			<div class="route-info-stats"><div><small>Quãng đường</small><strong>290 Km</strong></div><div><small>Thời gian di chuyển</small><strong>5,5 Tiếng</strong></div><div><small>Giờ đi sớm nhất</small><strong>07:45</strong></div><div><small>Giờ đi muộn nhất</small><strong>23:25</strong></div></div>
			<h3>Xe Văn Minh Từ <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Văn Minh khai thác tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?>, phục vụ nhu cầu di chuyển của hành khách giữa hai khu vực. Trên trang này, hành khách có thể tra cứu lịch trình, giá vé, dòng xe, điểm đón, điểm trả và các quy định áp dụng trước khi lựa chọn chuyến phù hợp.</p>
			<h3>Lịch Trình Xe Văn Minh <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Trong <strong>ngày <?php echo esc_html( $display_date ); ?></strong>, Văn Minh có <strong>70 chuyến</strong> từ <?php echo esc_html( $origin ); ?> đi <?php echo esc_html( $destination ); ?>. Chuyến đầu tiên khởi hành lúc <strong>07:45</strong> và chuyến cuối cùng khởi hành lúc <strong>23:25</strong>.</p>
			<p>Tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?> có quãng đường khoảng <strong>290 Km</strong>, thời gian di chuyển dự kiến khoảng <strong>5,5 Tiếng</strong>. Thời gian thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.</p>
			<table class="route-info-table"><tbody><tr><th>Nhà xe</th><td>Văn Minh</td></tr><tr><th>Tuyến đường</th><td><?php echo esc_html( $origin . ' → ' . $destination ); ?></td></tr><tr><th>Giá vé</th><td>340.000đ – 510.000đ</td></tr><tr><th>Số chuyến</th><td>70 chuyến</td></tr></tbody></table>
			<h3>Giá Vé Xe Văn Minh <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Trong <strong>ngày <?php echo esc_html( $display_date ); ?></strong>, giá vé xe Văn Minh tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?> dao động từ <strong>340.000đ</strong> đến <strong>510.000đ</strong>. Giá cụ thể phụ thuộc vào chuyến và dòng xe hành khách lựa chọn tại thời điểm đặt vé.</p>
			<blockquote>Giá vé có thể thay đổi theo thời điểm hoặc chính sách khai thác. Hành khách nên kiểm tra giá đang hiển thị tại chuyến muốn đặt trước khi hoàn tất thanh toán.</blockquote>
			<h3>Các Dòng Xe Văn Minh Chạy Tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?></h3>
			<p>Các dòng xe đang được Văn Minh khai thác trên tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?>:</p>
			<ul class="route-info-vehicle-list"><li><strong>Limousine 21 Phòng VIP</strong> (1 tuyến - 38 chuyến/ngày)</li><li><strong>Giường Nằm 38 Chỗ</strong> (1 tuyến - 15 chuyến/ngày)</li><li><strong>Giường Nằm 32 Chỗ</strong> (1 tuyến - 7 chuyến/ngày)</li><li><strong>Giường Nằm 34 Chỗ</strong> (1 tuyến - 10 chuyến/ngày)</li></ul>
		</section>
		<?php
		$pickup_points_hanoi = array(
	array( 'Bến Xe Nước Ngầm', 'Yên Sở, Hà Nội' ),
	array( 'Bến Xe Yên Nghĩa', 'QL6, Hà Đông, Hà Nội' ),
	array( 'KCN Phú Nghĩa', 'Phú Nghĩa, Hà Nội' ),
	array( 'Miếu Môn', 'Hà Nội' ),
	array( 'Văn Phòng Xuân Mai', 'Số 140 - Thôn Xuân Thủy - Xã Xuân Mai - Hà Nội' ),
	array( '138 Phạm Văn Đồng', 'P. Đông Ngạc, Hà Nội' ),
	array( '159 Lê Thanh Nghị', 'Đối diện BV Bạch Mai, Hà Nội' ),
	array( 'Tiêm Chủng VNVC', '180 Trường Chinh, Hà Nội' ),
	array( '231 Lê Duẩn', 'Hai Bà Trưng, Hà Nội' ),
	array( '241 Xuân Thủy', 'Khu vực Cổ Nhuế, Hà Nội' ),
	array( '265 Cầu Giấy', 'Giảng Võ, Hà Nội' ),
	array( '275 Nguyễn Trãi', 'Thanh Xuân, Hà Nội' ),
	array( '326 Phạm Văn Đồng', 'Đ. Phạm Văn Đồng, Đông Ngạc, Hà Nội' ),
	array( '493 Nguyễn Trãi', 'Thanh Liệt, Hà Nội' ),
	array( '63 Vạn Phúc - Hà Đông', 'Ngọc Hà, Hà Nội' ),
	array( 'Bệnh Viện Nhi Mới - Hà Đông', 'Cầu Vượt Yên Nghĩa, P. Nguyễn Trác, Dương Nội, Hà Nội' ),
	array( 'Bệnh viện Nhi TW', '80 Chùa Láng, Hà Nội' ),
	array( 'Bệnh Viện Quân Đội 103', 'Số 160 Phùng Hưng, Hà Nội' ),
	array( 'Cổng 02 Bệnh Viện K3 Tân Triều', '30 Đ. Cầu Bươu, Thanh Liệt, Hà Nội' ),
	array( 'Cổng Bệnh Viện GTVT', '169 Huỳnh Thúc Kháng, Láng, Hà Nội' ),
	array( 'Cổng Đại Học GTVT', '3 Cầu Giấy, Láng, Hà Nội' ),
	array( 'Cổng Đại Học Mỏ Địa Chất', '18 P. Viên, Đông Ngạc, Hà Nội' ),
	array( 'Cổng Học Viện Cảnh Sát', 'Khu vực Cổ Nhuế, Hà Nội' ),
	array( 'Cổng KĐT Him Lam', 'Vạn Phúc - Hà Đông, Hà Nội' ),
	array( 'Cổng Số 1 Bệnh Viện Việt Đức', 'Số 40 Phố Tràng Thi, Hà Nội' ),
	array( 'Cổng Số 1 Bệnh Viện Phương Đông', 'Khu vực Cổ Nhuế, Hà Nội' ),
	array( 'Cổng Số 1A Bệnh Viện 108', '1B Trần Hưng Đạo, Hai Bà Trưng, Hà Nội' ),
	array( 'Đại Học Phenikaa', 'P. Nguyễn Trác, Dương Nội, Hà Nội' ),
	array( 'Ga Nội Địa - Cửa Đến E5 - Ga T1 - SBND', 'Hà Nội' ),
	array( 'Ga Quốc Tế - Cột Số 1 - Tầng 1 - SBND', 'Hà Nội' ),
	array( 'HH2A Linh Đàm', 'Hoàng Liệt, Hà Nội' ),
	array( 'HH2E Chung Cư Xuân Mai Complex - Hà Đông', 'Yên Nghĩa, Hà Nội' ),
	array( 'Mê Linh Plaza', 'Km8 Đ. Võ Văn Kiệt, Quang Minh, Hà Nội' ),
	array( 'R6 Royal City', '72 Nguyễn Trãi, Hà Nội' ),
	array( 'Rạp Xiếc TW', '67-69 P. Trần Nhân Tông, Hai Bà Trưng, Hà Nội' ),
	array( 'Thôn Bầu - Đông Anh', 'Thiên Lộc, Hà Nội' ),
	array( 'Tòa HPC - KĐT Văn Khê - Hà Đông', 'La Khê, Hà Nội' ),
	array( 'Văn Phòng Trần Bình', '172 Trần Bình, Cầu Giấy, Hà Nội' ),
	array( 'Văn Phòng Xã Đàn', '189 Xã Đàn, Đống Đa, Hà Nội' ),
	array( 'Văn Phòng Gia Lâm', '72 Ngô Gia Khảm, Hà Nội' ),
	array( '118 Khuất Duy Tiến', 'Mỹ Đình, Hà Nội' ),
	array( 'Khách Sạn Nội Bài Airport', '8 Võ Văn Kiệt, Hà Nội' ),
	array( 'Bệnh Viện Đại Học Y', '1 Tôn Thất Tùng, Kim Liên, Hà Nội' ),
	array( 'Số 3 Đường Yên Xá', 'Hà Đông, Hà Nội' ),
	array( 'Vườn Hoa - Hà Đông', '16 Đ. Quang Trung, Hà Đông, Hà Nội' ),
	array( 'Nút Giao Vạn Điểm - Đỗ Xá', 'Phú Xuyên, Hà Nội' ),
	array( 'Học Viện An Ninh', '125 Trần Phú, Hà Đông, Hà Nội' ),
);
		if ( 'Nghệ An' === $destination ) : ?>
		<div class="route-points-frame">
		<?php endif; ?>
		if ( 0 === strpos( $route_slug, 'ha-noi-' ) ) :
		?>
		<section class="route-pickup-section" aria-labelledby="route-pickup-title">
			<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
			<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đặt vé xe Văn Minh từ Hà Nội đi <?php echo esc_html( $destination ); ?>.</p>
			<ul class="route-pickup-list">
				<?php foreach ( $pickup_points_hanoi as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><small><?php echo esc_html( $pickup_point[1] ); ?></small></span></li><?php endforeach; ?>
			</ul>
		</section>
		<?php endif; ?>
		<?php
		$dropoff_points_nghe_an = array(
			array( 'Trung chuyển tận nơi', '' ),
			array( 'VP Hoàng Mai - NA', '303 Nguyễn Tất Thành - Phường Hoàng Mai - Nghệ An' ),
			array( 'ĐL Ngã 4 Văn Bảng - NA', 'Nghệ An' ),
			array( 'ĐL Quỳnh Hậu - NA', 'Nghệ An' ),
			array( 'VP Cầu Giát - NA', 'Xã Quỳnh Lưu - Nghệ An' ),
			array( 'VP Yên Lý - NA', 'Ngã 3 Yên Lý - Xã Hùng Châu - Nghệ An' ),
			array( 'ĐL Cầu Lồi - NA', 'Nghệ An' ),
			array( 'VP Diễn Kỳ - NA', 'Ngã 3 Cầu Bùng - Xã Đức Châu - Nghệ An' ),
			array( 'CF Tuấn Hương Chợ Sy Nam - NA', 'Nghệ An' ),
			array( 'Nam Cấm - TC CL', 'Nghệ An' ),
			array( 'VP Nam Cấm - NA', 'Ngã 3 Nam Cấm - Xã Trung Lộc - Nghệ An' ),
			array( 'VP Quán Hành - NA', 'Tổ dân phố số 3 - Xã Nghi Lộc - Nghệ An' ),
			array( 'VP Quán Bánh - NA', '156 Thăng Long - Phường Vinh Hưng - Nghệ An' ),
			array( 'ĐL Cây Xăng Hưng Đạo (Chợ Lò) - NA', 'Nghệ An' ),
			array( 'Cổng Chào Đền Rào - THC', 'Nghệ An' ),
			array( 'Cầu Miệu - THC', 'Nghệ An' ),
			array( 'Đại Lý Nam Giang - NĐ', 'Chợ Sáo - Nghệ An' ),
			array( 'ĐL Tạp Hóa Thanh Minh - Kim Liên - NĐ', 'Nghệ An' ),
			array( 'Cổng Chào Quê Nội Bác Hồ - NĐ', 'Nghệ An' ),
			array( 'Chợ Vạc - NĐ', 'Nghệ An' ),
			array( 'Trường THPT Mai Hắc Đế - NĐ', 'Nghệ An' ),
			array( 'Điểm Lên Xuân Hòa - Nam Anh - NĐ', 'Nghệ An' ),
			array( 'Ảnh Viện Áo Cưới Diện Thủy', 'Nghệ An' ),
			array( 'Đại Lý Nam Đàn', 'Chợ Sen - Nghệ An' ),
			array( 'Cây Xăng Nam Thái - NĐ', 'Nghệ An' ),
			array( 'Chợ Cầu Gang - THC', 'Nghệ An' ),
			array( 'Đại Lý Chợ Cồn - THC', 'Nghệ An' ),
			array( 'Chợ Gia - THC', 'Nghệ An' ),
			array( 'Cây Xăng Cầu Rộ - THC', 'Nghệ An' ),
			array( 'Chợ Da, CH VLXD Trường Bình - THC', 'Nghệ An' ),
			array( 'Ngã Ba Thanh Ngọc - THC', 'Nghệ An' ),
			array( 'Đại Lý Thị Trấn Dùng - THC', 'Nghệ An' ),
			array( 'Cây Xăng Thanh Đồng - THC', 'Nghệ An' ),
			array( 'Cổng Làng Đinh Chu - THC', 'Nghệ An' ),
			array( 'CF Phổ - THC', 'Nghệ An' ),
			array( 'Cây Xăng Rang - THC', 'Nghệ An' ),
			array( '19/5 Đ. Mòn - NA', 'Nghệ An' ),
			array( 'Chợ Sy Nam - ĐC', 'Nghệ An' ),
			array( 'ĐL Cao Tốc Quỳnh Lưu - NA', 'Nghệ An' ),
			array( 'VP Nghĩa Đàn (mới)', 'Nghệ An' ),
			array( 'VP Mai Trang - NA', 'Chợ Mai Trang - Phạm Nguyễn Du - Phường Cửa Lò - Nghệ An' ),
			array( 'VP Chợ Lò Vôi - NA', 'Xóm Thái Thịnh - Vinh Lộc - Nghệ An' ),
			array( 'Đồng Hiếu - Nghĩa Đàn - NA', 'Nghệ An' ),
			array( 'Đoàn Điều Dưỡng BQP 40 - Cửa Lò', 'Nghệ An' ),
			array( 'Văn Phòng Cửa Lò', 'Đường Mai Thúc Loan - Khối 4 - Phường Cửa Lò - Nghệ An' ),
			array( 'ĐL Hương Đạt - ĐC', 'Nghệ An' ),
			array( 'Bể Bơi Thành Vinh - THC', 'Nghệ An' ),
			array( 'Bưu Điện Chợ Giăng - THC', 'Nghệ An' ),
			array( 'Cây Xăng Thanh Lĩnh - THC', 'Nghệ An' ),
			array( 'Cây Xăng Thanh Niên - THC', 'Nghệ An' ),
			array( 'Chợ 32 Thanh Mỹ - THC', 'Tam Động, Nghệ An' ),
			array( 'Chợ Chiều Am - Thanh Liêm - THC', 'Nghệ An' ),
			array( 'Chợ Gia Hội - THC', 'Nghệ An' ),
			array( 'Cổng Chào Thanh Mỹ - THC', 'Nghệ An' ),
			array( 'Cổng Chào Thanh Niên Cũ (Tam Đồng Mới) - THC', 'Nghệ An' ),
			array( 'Cổng K1 Trại Giam Số 6 - THC', 'Nghệ An' ),
			array( 'Cổng K2 Trại Giam Số 6 - THC', 'Nghệ An' ),
			array( 'Cổng Nhà Thờ Họ Lê Ngọc - THC', 'Nghệ An' ),
			array( 'Cổng Trường THPT Cát Ngạn - THC', 'Nghệ An' ),
			array( 'Đê Cụt Thanh Tiên - THC', 'Nghệ An' ),
			array( 'Hương Trầm Liên Đức - THC', 'Nghệ An' ),
			array( 'Ngã 3 Hạnh Lâm - THC', 'Nghệ An' ),
			array( 'Ngã 3 Thanh Hà - HB', 'Thanh Hà - Nghệ An' ),
			array( 'Nhà Thuốc Trâm Anh - THC', 'Nghệ An' ),
			array( 'Thanh Tiên - THC', 'Nghệ An' ),
			array( 'Trường Mầm Non Thanh Lĩnh - THC', 'Nghệ An' ),
			array( 'Trường TH Hạnh Lâm - THC', 'Nghệ An' ),
			array( 'Vòng Xuyến Cầu Dùng - THC', 'Nghệ An' ),
			array( 'Vòng Xuyến Cột Cờ - THC', 'Nghệ An' ),
			array( 'Xưởng Tôn Anh Khoa - THC', 'Nghệ An' ),
			array( 'NH Đồng Quế - TH', 'Nghệ An' ),
			array( 'ĐL Tuấn - NA', 'Nghệ An' ),
			array( 'Điểm Lên Cao Tốc Diễn Châu', 'Diễn Châu - Nghệ An' ),
		);
		if ( 'Nghệ An' === $destination ) :
		?>
		<section class="route-dropoff-section" aria-labelledby="route-dropoff-title">
			<h2 id="route-dropoff-title">Các Điểm Trả Khách</h2>
			<p>Danh sách các điểm trả khách của Văn Minh tại Nghệ An được hiển thị dưới đây. Hành khách nên kiểm tra điểm trả phù hợp trước khi hoàn tất đặt vé.</p>
			<ul class="route-dropoff-list">
				<?php foreach ( $dropoff_points_nghe_an as $dropoff_point ) : ?><li><span class="dropoff-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg></span><span><strong><?php echo esc_html( $dropoff_point[0] ); ?></strong><?php if ( $dropoff_point[1] ) : ?><small><?php echo esc_html( $dropoff_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
			</ul>
		</section>
		<?php endif; ?>
		<?php if ( 'Nghệ An' === $destination ) : ?></div><?php endif; ?>
		<template id="bus-policy-template">
			<div class="bus-policy-panel" hidden>
				<details class="bus-policy-group" open><summary>Hủy Vé</summary><div class="bus-policy-copy">
					<p><strong>1. Các trường hợp đổi trả vé được hoàn 100%:</strong></p>
					<p>Từ 1 - 3 vé: trước 2 tiếng so với giờ đón khách<br>Từ 4 - 10 vé: trước 12 tiếng so với giờ đón khách<br>Từ 11 - 20 vé: trước 24 tiếng so với giờ đón khách<br>Từ 21 vé trở lên: trước 48 tiếng so với giờ đón khách<br>Vé mua sát giờ: trong vòng 30 phút so với giờ xe khởi hành</p>
					<p><strong>2. Các trường hợp đổi trả vé được hoàn 50%:</strong></p>
					<p>Trong vòng 2 tiếng trước giờ xe khởi hành đến tối đa 30 phút sau giờ xe khởi hành.</p>
				</div></details>
				<details class="bus-policy-group"><summary>Trẻ Em</summary><div class="bus-policy-copy">
					<p><strong>Đối với xe giường nằm hạng thường (Từ 25 giường trở lên):</strong><br>- Vé được đi kèm với 1 trẻ em dưới 1m40.</p>
					<p><strong>Đối với xe giường nằm hạng cao cấp (Từ 24 giường trở xuống):</strong><br>- Vé giường đơn được đi kèm 2 trẻ em: 1 trẻ em dưới 1m và 1 trẻ em dưới 1m40.<br>- Vé giường đôi: 1 người lớn + 2 trẻ em dưới 1m40 hoặc 2 người lớn + 1 trẻ em dưới 80cm.</p>
				</div></details>
				<details class="bus-policy-group"><summary>Hành Lý</summary><div class="bus-policy-copy">
					<p><strong>Đối với xe giường nằm hạng thường (Từ 25 giường trở lên): Tối đa 60KG</strong></p>
					<p><strong>Đối với xe giường nằm hạng cao cấp (Từ 24 giường trở xuống): Tối đa 80KG</strong></p>
					<p><strong>Nếu thừa trọng lượng, tính theo bảng cước ban hành (không áp dụng xe máy, xe đạp người lớn).</strong></p>
					<p><strong>Hành lý mang theo gọn nhẹ, không mang theo động vật gia súc, gia cầm sống.</strong></p>
				</div></details>
			</div>
		</template>
		<template id="bus-seat-template">
			<div class="bus-seat-map" hidden>
				<h3>Phòng VIP 21 Cabin</h3>
				<div class="bus-seat-levels">
					<section class="bus-seat-level"><h4>Tầng dưới</h4><div class="bus-seat-grid">
						<span>M1</span><span>V1</span><span>M2</span><span>V2</span><span>M3</span><span>V3</span><span>M4</span><span>V4</span><span>M5</span><span>V5</span>
					</div></section>
					<section class="bus-seat-level"><h4>Tầng trên</h4><div class="bus-seat-grid">
						<span>S1</span><span>L1</span><span>S2</span><span>L2</span><span>S3</span><span>L3</span><span>S4</span><span>L4</span><span>S5</span><span>L5</span><span>S6</span>
					</div></section>
				</div>
			</div>
		</template>
		<template id="bus-seat-template-38">
			<div class="bus-seat-map bus-seat-map-38" hidden>
				<h3>Giường Nằm 38 Chỗ</h3>
				<div class="bus-seat-levels">
					<section class="bus-seat-level"><h4>Tầng dưới</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>B1</span><span>D1</span><span>F1</span><span>B2</span><span>D2</span><span>F2</span><span>B3</span><span>D3</span><span>F3</span><span>B4</span><span>D4</span><span>F4</span><span>B5</span><span>D5</span><span>F5</span><span>B6</span><span>V5</span><span>D6</span><span class="bus-seat-last">F6</span>
					</div></section>
					<section class="bus-seat-level"><h4>Tầng trên</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>A1</span><span>C1</span><span>E1</span><span>A2</span><span>C2</span><span>E2</span><span>A3</span><span>C3</span><span>E3</span><span>A4</span><span>C4</span><span>E4</span><span>A5</span><span>C5</span><span>E5</span><span>A6</span><span>V6</span><span>C6</span><span class="bus-seat-last">E6</span>
					</div></section>
				</div>
			</div>
		</template>
		<template id="bus-seat-template-32">
			<div class="bus-seat-map bus-seat-map-32" hidden>
				<h3>Giường Nằm 32 Chỗ</h3>
				<div class="bus-seat-levels">
					<section class="bus-seat-level"><h4>Tầng dưới</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>B1</span><span>D1</span><span>F1</span><span>B2</span><span>D2</span><span>F2</span><span>B3</span><span>D3</span><span>F3</span><span>B4</span><span>D4</span><span>F4</span><span>B5</span><span>D5</span><span>F5</span><span class="bus-seat-last bus-seat-first-column">B6</span>
					</div></section>
					<section class="bus-seat-level"><h4>Tầng trên</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>A1</span><span>C1</span><span>E1</span><span>A2</span><span>C2</span><span>E2</span><span>A3</span><span>C3</span><span>E3</span><span>A4</span><span>C4</span><span>E4</span><span>A5</span><span>C5</span><span>E5</span><span class="bus-seat-last bus-seat-first-column">A6</span>
					</div></section>
				</div>
			</div>
		</template>
		<template id="bus-seat-template-34">
			<div class="bus-seat-map bus-seat-map-34" hidden>
				<h3>Giường Nằm 34 Chỗ</h3>
				<div class="bus-seat-levels">
					<section class="bus-seat-level"><h4>Tầng dưới</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>B1</span><span>D1</span><span>F1</span><span>B2</span><span>D2</span><span>F2</span><span>B3</span><span>D3</span><span>F3</span><span>B4</span><span>D4</span><span>F4</span><span>B5</span><span>D5</span><span>F5</span><span class="bus-seat-first-column">B6</span><span class="bus-seat-second-column">D6</span>
					</div></section>
					<section class="bus-seat-level"><h4>Tầng trên</h4><div class="bus-seat-grid bus-seat-grid-38">
						<span>A1</span><span>C1</span><span>E1</span><span>A2</span><span>C2</span><span>E2</span><span>A3</span><span>C3</span><span>E3</span><span>A4</span><span>C4</span><span>E4</span><span>A5</span><span>C5</span><span>E5</span><span class="bus-seat-first-column">A6</span><span class="bus-seat-second-column">C6</span>
					</div></section>
				</div>
			</div>
		</template>
	</div>
</main>
<?php wp_footer(); ?>
</body>
</html>
