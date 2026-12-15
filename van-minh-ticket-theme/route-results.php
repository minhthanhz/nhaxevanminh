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
if ( 'Hà Nội' === $origin && 'Hà Tĩnh' === $destination ) {
	$gallery_sets = array( $gallery_sets[1], $gallery_sets[0], $gallery_sets[2], $gallery_sets[3] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '510.000đ', 'trips' => '27 chuyến', 'time' => '07:45–23:25' ),
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '340.000đ', 'trips' => '7 chuyến', 'time' => '08:20–22:11' ),
		array( 'name' => 'Giường Nằm 32 Chỗ', 'price' => '370.000đ', 'trips' => '4 chuyến', 'time' => '09:00–19:10' ),
		array( 'name' => 'Giường Nằm 34 Chỗ', 'price' => '350.000đ', 'trips' => '5 chuyến', 'time' => '13:40–23:14' ),
	);
}
$is_ha_tinh_hanoi = 'Hà Tĩnh' === $origin && 'Hà Nội' === $destination;
if ( $is_ha_tinh_hanoi ) {
	$gallery_sets = array( $gallery_sets[1], $gallery_sets[2], $gallery_sets[0], $gallery_sets[3] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '510.000đ', 'trips' => '16 chuyến', 'time' => '01:45–23:20' ),
		array( 'name' => 'Giường Nằm 32 Chỗ', 'price' => '370.000đ', 'trips' => '4 chuyến', 'time' => '08:30–23:10' ),
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '340.000đ', 'trips' => '8 chuyến', 'time' => '08:35–22:15' ),
		array( 'name' => 'Giường Nằm 34 Chỗ', 'price' => '350.000đ', 'trips' => '6 chuyến', 'time' => '12:00–23:15' ),
	);
}
$is_hanoi_ky_anh = 'Hà Nội' === $origin && 'Kỳ Anh' === $destination;
$is_ky_anh_hanoi = 'Kỳ Anh' === $origin && 'Hà Nội' === $destination;
$is_ky_anh_da_nang = 'Kỳ Anh' === $origin && 'Đà Nẵng' === $destination;
$is_quang_binh_hanoi = 'Quảng Bình' === $origin && 'Hà Nội' === $destination;
$is_quang_binh_nghe_an = 'quang-binh-nghe-an' === $route_slug;
$is_quang_binh_ha_tinh = 'quang-binh-ha-tinh' === $route_slug;
if ( $is_hanoi_ky_anh ) {
	$gallery_sets = array( $gallery_sets[1], $gallery_sets[0] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '560.000đ', 'trips' => '7 chuyến', 'time' => '08:50–23:20' ),
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '390.000đ', 'trips' => '2 chuyến', 'time' => '09:45–22:10' ),
	);
}
if ( $is_ky_anh_hanoi ) {
	$gallery_sets = array( $gallery_sets[1], $gallery_sets[0] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '560.000đ', 'trips' => '8 chuyến', 'time' => '03:40–22:20' ),
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '390.000đ', 'trips' => '1 chuyến', 'time' => '20:00' ),
	);
}
if ( $is_ky_anh_da_nang ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '6 chuyến', 'time' => '00:35–23:15' ),
	);
}
$is_hanoi_quang_binh = 'Hà Nội' === $origin && 'Quảng Bình' === $destination;
if ( $is_hanoi_quang_binh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '590.000đ', 'trips' => '5 chuyến', 'time' => '08:50–23:20' ),
	);
}
if ( $is_quang_binh_hanoi ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '590.000đ', 'trips' => '5 chuyến', 'time' => '10:15–21:00' ),
	);
}
if ( $is_quang_binh_nghe_an ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => $bus_options[1]['name'], 'price' => html_entity_decode( '360.000&#273;', ENT_QUOTES, 'UTF-8' ), 'trips' => '4 chuyến', 'time' => '12:00–21:00' ),
	);
}
if ( $is_quang_binh_ha_tinh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => $bus_options[1]['name'], 'price' => html_entity_decode( '360.000&#273;', ENT_QUOTES, 'UTF-8' ), 'trips' => '4 chuyến', 'time' => '12:00–21:00' ),
	);
}
$is_hanoi_da_nang = 'Hà Nội' === $origin && 'Đà Nẵng' === $destination;
$is_da_nang_hanoi = 'Đà Nẵng' === $origin && 'Hà Nội' === $destination;
if ( $is_hanoi_da_nang ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '800.000đ', 'trips' => '5 chuyến', 'time' => '09:30–22:00' ),
	);
}
if ( $is_da_nang_hanoi ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '800.000đ', 'trips' => '2 chuyến', 'time' => '21:45–22:45' ),
	);
}
$is_nghe_an_hanoi = 'Nghệ An' === $origin && 'Hà Nội' === $destination;
$is_nghe_an_ha_tinh = 'Nghệ An' === $origin && 'Hà Tĩnh' === $destination;
$is_ha_tinh_nghe_an = 'Hà Tĩnh' === $origin && 'Nghệ An' === $destination;
$is_ha_tinh_quang_binh = 'Hà Tĩnh' === $origin && 'Quảng Bình' === $destination;
$is_ha_tinh_da_nang = 'Hà Tĩnh' === $origin && 'Đà Nẵng' === $destination;
if ( $is_nghe_an_ha_tinh ) {
	$gallery_sets = array( $gallery_sets[0], $gallery_sets[3], $gallery_sets[2] );
	$bus_options = array(
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '200.000đ', 'trips' => '10 chuyến', 'time' => '07:30–23:19' ),
		array( 'name' => 'Giường Nằm 34 Chỗ', 'price' => '350.000đ', 'trips' => '7 chuyến', 'time' => '07:35–23:14' ),
		array( 'name' => 'Giường Nằm 32 Chỗ', 'price' => '370.000đ', 'trips' => '4 chuyến', 'time' => '09:00–19:10' ),
	);
}
if ( $is_ha_tinh_nghe_an ) {
	$gallery_sets = array( $gallery_sets[0], $gallery_sets[3], $gallery_sets[2] );
	$bus_options = array(
		array( 'name' => 'Giường Nằm 38 Chỗ', 'price' => '200.000đ', 'trips' => '7 chuyến', 'time' => '06:45–22:15' ),
		array( 'name' => 'Giường Nằm 34 Chỗ', 'price' => '350.000đ', 'trips' => '5 chuyến', 'time' => '06:50–23:15' ),
		array( 'name' => 'Giường Nằm 32 Chỗ', 'price' => '370.000đ', 'trips' => '2 chuyến', 'time' => '08:30–21:20' ),
	);
}
$is_nghe_an_quang_binh = 'Nghệ An' === $origin && 'Quảng Bình' === $destination;
if ( $is_nghe_an_quang_binh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '360.000đ', 'trips' => '4 chuyến', 'time' => '02:45–14:05' ),
	);
}
if ( $is_ha_tinh_quang_binh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '360.000đ', 'trips' => '4 chuyến', 'time' => '03:35–15:30' ),
	);
}
if ( $is_ha_tinh_da_nang ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '9 chuyến', 'time' => '00:15–23:40' ),
	);
}
$is_nghe_an_da_nang = 'Nghệ An' === $origin && 'Đà Nẵng' === $destination;
$is_da_nang_nghe_an = 'Đà Nẵng' === $origin && 'Nghệ An' === $destination;
$is_da_nang_ha_tinh = 'Đà Nẵng' === $origin && 'Hà Tĩnh' === $destination;
$is_da_nang_ky_anh = 'Đà Nẵng' === $origin && 'Kỳ Anh' === $destination;
if ( $is_nghe_an_da_nang ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '8 chuyến', 'time' => '01:20–23:20' ),
	);
}
if ( $is_da_nang_nghe_an ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '5 chuyến', 'time' => '09:30–22:45' ),
	);
}
if ( $is_da_nang_ha_tinh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '8 chuyến', 'time' => '09:30–22:45' ),
	);
}
if ( $is_da_nang_ky_anh ) {
	$gallery_sets = array( $gallery_sets[1] );
	$bus_options = array(
		array( 'name' => 'Limousine 21 Phòng VIP', 'price' => '650.000đ', 'trips' => '6 chuyến', 'time' => '12:30–22:45' ),
	);
}
$route_distance = '290 Km';
$route_duration = '5,5 Tiếng';
$route_first_departure = '07:45';
$route_last_departure = '23:25';
$route_total_trips = '70';
$route_vehicle_options = $bus_options;
if ( ! $is_hanoi_ky_anh && ! $is_ha_tinh_hanoi && 'Hà Tĩnh' !== $destination && 4 === count( $bus_options ) ) {
	$route_vehicle_options = array( $bus_options[1], $bus_options[0], $bus_options[2], $bus_options[3] );
}
$route_fare_min = '340.000đ';
$route_fare_max = '510.000đ';
$show_route_details = in_array( $destination, array( 'Nghệ An', 'Hà Tĩnh', 'Kỳ Anh', 'Quảng Bình', 'Đà Nẵng' ), true ) || $is_nghe_an_hanoi || $is_ha_tinh_hanoi || $is_ha_tinh_nghe_an || $is_ha_tinh_quang_binh || $is_ha_tinh_da_nang || $is_ky_anh_hanoi || $is_ky_anh_da_nang || $is_quang_binh_hanoi || $is_quang_binh_ha_tinh || $is_da_nang_hanoi;
if ( 'Hà Nội' === $origin && 'Hà Tĩnh' === $destination ) {
	$route_distance = '350 Km';
	$route_duration = '7 Tiếng';
	$route_total_trips = '43';
	$route_vehicle_options = $bus_options;
}
if ( $is_hanoi_ky_anh ) {
	$route_distance = '410 Km';
	$route_duration = '8,5 Tiếng';
	$route_first_departure = '08:50';
	$route_last_departure = '23:20';
	$route_total_trips = '9';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '390.000đ';
	$route_fare_max = '560.000đ';
}
if ( $is_ky_anh_hanoi ) {
	$route_distance = '410 Km';
	$route_duration = '8,5 Tiếng';
	$route_first_departure = '03:40';
	$route_last_departure = '22:20';
	$route_total_trips = '9';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '390.000đ';
	$route_fare_max = '560.000đ';
}
if ( $is_ky_anh_da_nang ) {
	$route_distance = '350 Km';
	$route_duration = '7 Tiếng';
	$route_first_departure = '00:35';
	$route_last_departure = '23:15';
	$route_total_trips = '6';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_hanoi_quang_binh ) {
	$route_distance = '500 Km';
	$route_duration = '10 Tiếng';
	$route_first_departure = '08:50';
	$route_last_departure = '23:20';
	$route_total_trips = '5';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '590.000đ';
	$route_fare_max = '590.000đ';
}
if ( $is_quang_binh_hanoi ) {
	$route_distance = '500 Km';
	$route_duration = '10 Tiếng';
	$route_first_departure = '10:15';
	$route_last_departure = '21:00';
	$route_total_trips = '5';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '590.000đ';
	$route_fare_max = '590.000đ';
}
if ( $is_quang_binh_nghe_an ) {
	$route_distance = '210 Km';
	$route_duration = '5 Tiếng';
	$route_first_departure = '12:00';
	$route_last_departure = '21:00';
	$route_total_trips = '4';
	$route_vehicle_options = $bus_options;
	$route_fare_min = html_entity_decode( '360.000&#273;', ENT_QUOTES, 'UTF-8' );
	$route_fare_max = $route_fare_min;
}
if ( $is_quang_binh_ha_tinh ) {
	$route_distance = '160 Km';
	$route_duration = '4 Tiếng';
	$route_first_departure = '12:00';
	$route_last_departure = '21:00';
	$route_total_trips = '4';
	$route_vehicle_options = $bus_options;
	$route_fare_min = html_entity_decode( '360.000&#273;', ENT_QUOTES, 'UTF-8' );
	$route_fare_max = $route_fare_min;
}
if ( $is_da_nang_hanoi ) {
	$route_distance = '750 Km';
	$route_duration = '13 Tiếng';
	$route_first_departure = '21:45';
	$route_last_departure = '22:45';
	$route_total_trips = '2';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '800.000đ';
	$route_fare_max = '800.000đ';
}
if ( $is_hanoi_da_nang ) {
	$route_distance = '750 Km';
	$route_duration = '13 Tiếng';
	$route_first_departure = '09:30';
	$route_last_departure = '22:00';
	$route_total_trips = '5';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '800.000đ';
	$route_fare_max = '800.000đ';
}
if ( $is_nghe_an_ha_tinh ) {
	$route_distance = '60 Km';
	$route_duration = '1,5 Tiếng';
	$route_first_departure = '07:30';
	$route_last_departure = '23:19';
	$route_total_trips = '21';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '200.000đ';
	$route_fare_max = '370.000đ';
}
if ( $is_ha_tinh_nghe_an ) {
	$route_distance = '60 Km';
	$route_duration = '1,5 Tiếng';
	$route_first_departure = '06:45';
	$route_last_departure = '23:15';
	$route_total_trips = '14';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '200.000đ';
	$route_fare_max = '370.000đ';
}
if ( $is_nghe_an_quang_binh ) {
	$route_distance = '210 Km';
	$route_duration = '5 Tiếng';
	$route_first_departure = '02:45';
	$route_last_departure = '14:05';
	$route_total_trips = '4';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '360.000đ';
	$route_fare_max = '360.000đ';
}
if ( $is_ha_tinh_quang_binh ) {
	$route_distance = '160 Km';
	$route_duration = '4 Tiếng';
	$route_first_departure = '03:35';
	$route_last_departure = '15:30';
	$route_total_trips = '4';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '360.000đ';
	$route_fare_max = '360.000đ';
}
if ( $is_ha_tinh_da_nang ) {
	$route_distance = '400 Km';
	$route_duration = '8 Tiếng';
	$route_first_departure = '00:15';
	$route_last_departure = '23:40';
	$route_total_trips = '9';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_nghe_an_da_nang ) {
	$route_distance = '450 Km';
	$route_duration = '9 Tiếng';
	$route_first_departure = '01:20';
	$route_last_departure = '23:20';
	$route_total_trips = '8';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_da_nang_nghe_an ) {
	$route_distance = '450 Km';
	$route_duration = '9 Tiếng';
	$route_first_departure = '09:30';
	$route_last_departure = '22:45';
	$route_total_trips = '5';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_da_nang_ha_tinh ) {
	$route_distance = '400 Km';
	$route_duration = '8 Tiếng';
	$route_first_departure = '09:30';
	$route_last_departure = '22:45';
	$route_total_trips = '8';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_da_nang_ky_anh ) {
	$route_distance = '350 Km';
	$route_duration = '7 Tiếng';
	$route_first_departure = '12:30';
	$route_last_departure = '22:45';
	$route_total_trips = '6';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '650.000đ';
	$route_fare_max = '650.000đ';
}
if ( $is_ha_tinh_hanoi ) {
	$route_distance = '350 Km';
	$route_duration = '7 Tiếng';
	$route_first_departure = '01:45';
	$route_last_departure = '23:20';
	$route_total_trips = '34';
	$route_vehicle_options = $bus_options;
	$route_fare_min = '340.000đ';
	$route_fare_max = '510.000đ';
}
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
				<div class="bus-result-gallery<?php echo 'Limousine 21 Phòng VIP' === $bus['name'] ? ' bus-result-gallery-limousine' : ( 'Giường Nằm 38 Chỗ' === $bus['name'] ? ' bus-result-gallery-38' : ( 'Giường Nằm 32 Chỗ' === $bus['name'] ? ' bus-result-gallery-32' : ( 'Giường Nằm 34 Chỗ' === $bus['name'] ? ' bus-result-gallery-34' : '' ) ) ); ?>">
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
			<div class="route-info-stats"><div><small>Quãng đường</small><strong><?php echo esc_html( $route_distance ); ?></strong></div><div><small>Thời gian di chuyển</small><strong><?php echo esc_html( $route_duration ); ?></strong></div><div><small>Giờ đi sớm nhất</small><strong><?php echo esc_html( $route_first_departure ); ?></strong></div><div><small>Giờ đi muộn nhất</small><strong><?php echo esc_html( $route_last_departure ); ?></strong></div></div>
			<h3>Xe Văn Minh Từ <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Văn Minh khai thác tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?>, phục vụ nhu cầu di chuyển của hành khách giữa hai khu vực. Trên trang này, hành khách có thể tra cứu lịch trình, giá vé, dòng xe, điểm đón, điểm trả và các quy định áp dụng trước khi lựa chọn chuyến phù hợp.</p>
			<h3>Lịch Trình Xe Văn Minh <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Trong <strong>ngày <?php echo esc_html( $display_date ); ?></strong>, Văn Minh có <strong><?php echo esc_html( $route_total_trips ); ?> chuyến</strong> từ <?php echo esc_html( $origin ); ?> đi <?php echo esc_html( $destination ); ?>. Chuyến đầu tiên khởi hành lúc <strong><?php echo esc_html( $route_first_departure ); ?></strong> và chuyến cuối cùng khởi hành lúc <strong><?php echo esc_html( $route_last_departure ); ?></strong>.</p>
			<p>Tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?> có quãng đường khoảng <strong><?php echo esc_html( $route_distance ); ?></strong>, thời gian di chuyển dự kiến khoảng <strong><?php echo esc_html( $route_duration ); ?></strong>. Thời gian thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.</p>
			<table class="route-info-table"><tbody><tr><th>Nhà xe</th><td>Văn Minh</td></tr><tr><th>Tuyến đường</th><td><?php echo esc_html( $origin . ' → ' . $destination ); ?></td></tr><tr><th>Giá vé</th><td><?php echo esc_html( $route_fare_min . ' – ' . $route_fare_max ); ?></td></tr><tr><th>Số chuyến</th><td><?php echo esc_html( $route_total_trips ); ?> chuyến</td></tr></tbody></table>
			<h3>Giá Vé Xe Văn Minh <?php echo esc_html( $origin . ' Đi ' . $destination ); ?></h3>
			<p>Trong <strong>ngày <?php echo esc_html( $display_date ); ?></strong>, giá vé xe Văn Minh tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?> dao động từ <strong><?php echo esc_html( $route_fare_min ); ?></strong> đến <strong><?php echo esc_html( $route_fare_max ); ?></strong>. Giá cụ thể phụ thuộc vào chuyến và dòng xe hành khách lựa chọn tại thời điểm đặt vé.</p>
			<blockquote>Giá vé có thể thay đổi theo thời điểm hoặc chính sách khai thác. Hành khách nên kiểm tra giá đang hiển thị tại chuyến muốn đặt trước khi hoàn tất thanh toán.</blockquote>
			<h3>Các Dòng Xe Văn Minh Chạy Tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?></h3>
			<p>Các dòng xe đang được Văn Minh khai thác trên tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?>:</p>
			<ul class="route-info-vehicle-list"><?php foreach ( $route_vehicle_options as $bus ) : ?><li><strong><?php echo esc_html( $bus['name'] ); ?></strong> (1 tuyến - <?php echo esc_html( $bus['trips'] ); ?>/ngày)</li><?php endforeach; ?></ul>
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
	if ( 'Hà Nội' === $origin && in_array( $destination, array( 'Hà Tĩnh', 'Quảng Bình', 'Đà Nẵng' ), true ) ) {
			$pickup_points_hanoi = array(
				array( 'Bến Xe Nước Ngầm', 'Yên Sở, Hà Nội' ),
				array( 'Bến Xe Yên Nghĩa', 'QL6, Hà Đông, Hà Nội' ),
				array( 'KCN Phú Nghĩa', 'Phú Nghĩa, Hà Nội' ),
				array( 'Văn Phòng Xuân Mai', 'Số 140 - Thôn Xuân Thủy - Xã Xuân Mai - Hà Nội' ),
				array( 'Miếu Môn', 'Hà Nội' ),
				array( 'Nút Giao Vạn Điểm - Đỗ Xá', 'Phú Xuyên - Hà Nội' ),
				array( 'HH2E Chung Cư Xuân Mai Complex - Hà Đông', 'Yên Nghĩa - Hà Nội' ),
				array( 'Bệnh Viện Nhi Mới - Hà Đông', 'Cầu Vượt Yên Nghĩa, P. Nguyễn Trác, Dương Nội, Hà Nội' ),
				array( 'Đại Học Phenikaa', 'P. Nguyễn Trác, Dương Nội, Hà Nội' ),
				array( 'Tòa HPC - KĐT Văn Khê - Hà Đông', 'La Khê - Hà Nội' ),
				array( 'Cổng KĐT Him Lam', 'Vạn Phúc - Hà Đông - Hà Nội' ),
				array( '63 Vạn Phúc - Hà Đông', 'Ngọc Hà, Hà Nội' ),
				array( 'Học Viện An Ninh', '125 Trần Phú, Hà Đông - Hà Nội' ),
				array( 'Vườn Hoa - Hà Đông', '16 Đ. Quang Trung, Hà Đông - Hà Nội' ),
				array( 'Bệnh Viện Quân Đội 103', 'Số 160 Phùng Hưng - Hà Nội' ),
				array( 'Cổng 02 Bệnh Viện K3 Tân Triều', '30 Đ. Cầu Bươu, Thanh Liệt - Hà Nội' ),
				array( 'Cổng Số 1A Bệnh Viện 108', '1B Trần Hưng Đạo, phường Hai Bà Trưng, Hà Nội' ),
				array( 'Cổng Số 1 Bệnh Viện Việt Đức', 'Số 40 Phố Tràng Thi - Hà Nội' ),
				array( 'Rạp Xiếc TW', '67-69 P. Trần Nhân Tông, Hai Bà Trưng, Hà Nội' ),
				array( 'Văn Phòng Xã Đàn', '189 Xã Đàn, Đống Đa - Hà Nội' ),
				array( '159 Lê Thanh Nghị', 'Đối Diện BV Bạch Mai - Hà Nội' ),
				array( 'Tiêm Chủng VNVC', '180 Trường Chinh - Hà Nội' ),
				array( 'Văn Phòng Trần Bình', '172 Trần Bình, Cầu Giấy - Hà Nội' ),
				array( '493 Nguyễn Trãi', 'Thanh Liệt, Hà Nội' ),
				array( '275 Nguyễn Trãi', 'Thanh Xuân, Hà Nội' ),
				array( 'Cổng Số 1 Bệnh Viện Phương Đông', 'Khu Vực Cổ Nhuế - Hà Nội' ),
				array( 'Cổng Đại Học Mỏ Địa Chất', '18 P. Viên, Đông Ngạc - Hà Nội' ),
				array( '138 Phạm Văn Đồng', 'P. Đông Ngạc, Hà Nội' ),
				array( '326 Phạm Văn Đồng', 'Đ. Phạm Văn Đồng, Đông Ngạc, Hà Nội' ),
				array( '241 Xuân Thủy', 'Khu Vực Cổ Nhuế - Hà Nội' ),
				array( '265 Cầu Giấy', 'Giảng Võ, Hà Nội' ),
				array( 'Cổng Đại Học GTVT', '3 Cầu Giấy, Láng, Hà Nội' ),
				array( 'Cổng Bệnh Viện GTVT', '169 Huỳnh Thúc Kháng, Láng, Hà Nội' ),
				array( 'Bệnh Viện Nhi TW', '80 Chùa Láng - Hà Nội' ),
				array( '231 Lê Duẩn', 'Hai Bà Trưng - Hà Nội' ),
				array( 'Ga Nội Địa - Cửa Đến E5 - Ga T1 - SBNB', 'Hà Nội' ),
				array( 'Ga Quốc Tế - Cột Số 1 - Tầng 1 - SBNB', 'Hà Nội' ),
				array( 'Mê Linh Plaza', 'Km8 Đ. Võ Văn Kiệt, Quang Minh, Hà Nội' ),
				array( 'Thôn Bầu - Đông Anh', 'Thiên Lộc - Hà Nội' ),
				array( 'R6 Royal City', '72 Nguyễn Trãi - Hà Nội' ),
				array( 'HH2A Linh Đàm', 'Hoàng Liệt - Hà Nội' ),
				array( 'Văn Phòng Gia Lâm', '72 Ngô Gia Khảm - Hà Nội' ),
				array( '118 Khuất Duy Tiến', 'Mỹ Đình - Hà Nội' ),
				array( 'Bệnh Viện Đại Học Y', '1 Tôn Thất Tùng, Kim Liên - Hà Nội' ),
				array( 'Số 3 Đường Yên Xá', 'Hà Đông - Hà Nội' ),
				array( 'Khách Sạn Nội Bài Airport', '8 Võ Văn Kiệt - Hà Nội' ),
			);
		}
		if ( $show_route_details ) : ?>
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
		$dropoff_points = $dropoff_points_nghe_an;
		if ( $is_nghe_an_hanoi || $is_ha_tinh_hanoi || $is_ky_anh_hanoi || $is_quang_binh_hanoi || $is_quang_binh_nghe_an || $is_quang_binh_ha_tinh || $is_da_nang_hanoi ) {
			$reverse_pickup_points = $dropoff_points_nghe_an;
			if ( $is_ha_tinh_hanoi ) {
				$reverse_pickup_points = array(
					array( 'Trung chuyển tận nơi', '' ),
					array( 'Cẩm Trung - HT', 'Hà Tĩnh' ),
					array( 'Ngã Ba Cẩm Sơn', 'Hà Tĩnh' ),
					array( 'Ngã Ba Cẩm Thịnh', 'Hà Tĩnh' ),
					array( 'VP Cẩm Xuyên - HT', '233 Hà Huy Tập - Hà Tĩnh' ),
					array( 'Điện Máy Ngọc Ánh - HT', 'Cẩm Bình - Hà Tĩnh' ),
					array( 'BX Hà Tĩnh - HT', 'Hà Tĩnh' ),
					array( 'VP Thạch Hà - HT', 'Vòng Xuyến Đường Tránh Thạch Long - Hà Tĩnh' ),
					array( 'Xăng Dầu Thạch Liên', 'Hà Tĩnh' ),
					array( 'ĐL Nam Nghèn - HT', 'Số 199 - Xô Viết Nghệ Tĩnh - Hà Tĩnh' ),
					array( 'VP Can Lộc - HT', 'Khối 9 - Bắc Nghèn - Xã Can Lộc - Hà Tĩnh' ),
					array( 'ĐL Hạ Vàng', 'Hà Tĩnh' ),
					array( 'VP Hồng Lĩnh', '33 Quang Trung - Phường Nam Hồng Lĩnh - Hà Tĩnh' ),
					array( 'ĐL Đại Lý Bắc Hồng Lĩnh - HT', 'Hà Tĩnh' ),
					array( 'Đèn Cùi - HT', 'Hà Tĩnh' ),
					array( 'VP Gia Lách - HT', '15 Đường Xô Viết Nghệ Tĩnh - Bắc Ngã 3 Gia Lách - Hà Tĩnh' ),
					array( 'Xanh Đỏ Thạch Long - HT', 'Hà Tĩnh' ),
					array( 'Cây Xăng Mai Phụ', 'Hà Tĩnh' ),
					array( 'Ngã Ba Thạch Bắc', 'Hà Tĩnh' ),
					array( 'VP Thạch Châu - HT', 'Ngã 4 Thị tứ Thạch Châu - Xã Mai Phụ - Hà Tĩnh' ),
					array( 'ĐL Đại Lý Bắc Trang Mai Phụ - HT', 'Hà Tĩnh' ),
					array( 'Vòng Xuyến Thạch Bằng - HT', 'Hà Tĩnh' ),
					array( 'Ngã Tư Xuân Hải - HT', 'Hà Tĩnh' ),
					array( 'ĐL Đại Lý Thịnh Lộc - Hoàng Nhung Mart', 'Hà Tĩnh' ),
					array( 'ĐL UBND Xã Thịnh Lộc - HT', 'Hà Tĩnh' ),
					array( 'Ngã Ba Chùa Bình Vôi', 'Hà Tĩnh' ),
					array( 'VP Cương Gián - HT', 'Thôn Bắc Sơn - Xã Cổ Đạm - Hà Tĩnh' ),
					array( 'KDC Cổ Đạm - HT', 'Siêu Thị GO99 - Hà Tĩnh' ),
					array( 'Ngã Tư Xuân Thành - HT', 'Hà Tĩnh' ),
					array( 'VP Xuân Hội - HT', 'Hà Tĩnh' ),
				);
			}
			if ( $is_ky_anh_hanoi ) {
				$reverse_pickup_points = array(
					array( 'Ngã Ba Thị Trấn Voi - KA', 'Hà Tĩnh' ),
					array( 'Ngã Ba Kỳ Đồng - KA', 'Hà Tĩnh' ),
					array( 'Ngã Ba Kỳ Khang - KA', 'Hà Tĩnh' ),
					array( 'Ngã 3 Đường Tránh Kỳ Văn - KA', 'Hà Tĩnh' ),
					array( 'BIDV Cầu Mụ Lược - KA', 'Hà Tĩnh' ),
					array( 'BX Kỳ Anh - KA', 'Hà Tĩnh' ),
					array( 'VP Kỳ Anh - KA', '487 Lê Đại Hành - Phường Sông Trí - Hà Tĩnh' ),
					array( 'Ngã Tư Nguyễn Thị Bích Châu - Kỳ Trinh', 'Hà Tĩnh' ),
					array( 'Ngã Ba Cảng Vũng Áng - KA', 'Hà Tĩnh' ),
					array( 'Ngã Tư Kỳ Thịnh - KA', 'Hà Tĩnh' ),
					array( 'Bưu Điện Kỳ Long - KA', 'Hà Tĩnh' ),
					array( 'ĐL Formosa - KA', 'Hà Tĩnh' ),
					array( 'Ngã 3 Kỳ Phương - KA', 'Kỳ Anh' ),
					array( 'ĐL Ngã Ba Voi - KA', 'Kỳ Anh' ),
					array( 'ĐL Đối Diện KS Thành Phát - KA', '807 Lý Thái Tổ - Vũng Áng - Kỳ Anh' ),
				);
			}
			if ( $is_quang_binh_hanoi || $is_quang_binh_nghe_an || $is_quang_binh_ha_tinh ) {
				$reverse_pickup_points = array(
					array( 'Trung chuyển tận nơi', '' ),
					array( 'Giáo Xứ Xuân Hòa - QB', 'Quảng Bình' ),
					array( 'Ngã 3 Nhiệt Điện - QB', 'Quảng Bình' ),
					array( 'NGÃ 3 MỘ BÁC GIÁP', 'Quảng Bình' ),
					array( 'Ròn, Quảng Phú (Cây Xăng 11 Petro) - QB', 'Quảng Bình' ),
					array( 'Ngã 3 Huyện Mới Quảng Xuân - QB', 'Quảng Bình' ),
					array( 'Ngã 4 Ba Đồn (Cây Xăng 15 Petro) - QB', 'Quảng Bình' ),
					array( 'Giáo Xứ Thanh Hải - QB', 'Quảng Bình' ),
					array( 'Cổng Chào Quảng Thuận - QB', 'Quảng Bình' ),
					array( 'Cổng Làng Thanh Khê - QB', 'Quảng Bình' ),
					array( 'Ngã 3 Hạ Trạch - QB', 'Quảng Bình' ),
					array( 'Bãi Đá Nhảy - Lý Hòa - QB', 'Quảng Bình' ),
					array( 'Bưu Điện Lý Hòa - QB', 'Quảng Bình' ),
					array( 'Chợ Đồng Trạch - Bố Trạch - QB', 'Quảng Bình' ),
					array( 'Bưu Điện Hoàn Lão - QB', 'Quảng Bình' ),
					array( 'Ngã 3 Cầu Chánh Hòa - QB', 'Quảng Bình' ),
					array( 'Ngã 3 Nhân Trạch - Lý Trạch - QB', 'Quảng Bình' ),
					array( 'Ngã 4 Sân Bay TP Đồng Hới - QB', 'Quảng Bình' ),
					array( 'Ngã 3 - F325 (Gần ĐH Quảng Bình)', 'Quảng Bình' ),
					array( 'Cây Xăng Dầu Số 1 - QB', 'Lý Thường Kiệt - Quảng Bình' ),
					array( 'BX TP Đồng Hới - QB', 'Quảng Bình' ),
				);
			}
			if ( $is_da_nang_hanoi ) {
				$reverse_pickup_points = array(
					array( 'Trung chuyển tận nơi', '' ),
					array( 'Bến Xe Hồ Xá - Vĩnh Linh - QT', 'Hẻm Lê Duẩn, Vĩnh Linh, Quảng Trị - Đà Nẵng' ),
					array( 'BX Đông Hà - Quảng Trị', '425 Lê Duẩn - TP Đông Hà - Đà Nẵng' ),
					array( '83 Lê Duẩn - Đối Diện BX TX Quảng Trị', '83 Lê Duẩn, Quảng Trị - Đà Nẵng' ),
					array( 'Cây Xăng Dầu Số 2 Hương Trà', 'Ngã 3 Tứ Hạ - Huế - Đà Nẵng' ),
					array( 'Cây Xăng Dầu Khánh Hòa 9', '522 Nguyễn Lương Bằng - Đà Nẵng' ),
					array( 'BX Trung Tâm TP Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng' ),
					array( 'Cây Xăng Dầu Petrolimex 29', 'Nam Ô 1, Hải Vân, Đà Nẵng' ),
					array( 'Cây Xăng PETROLIMEX - Cửa Hàng Số 24 - Kim Long - TP Huế', 'Ngã 3 QL1A & Đường Văn Thánh - Đà Nẵng' ),
					array( 'Trạm Dừng Chân Vườn Xoài', 'Ngã 3 Đường Tránh Phú Bài - Đà Nẵng' ),
				);
			}
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
			<p>Danh sách điểm đón tại <?php echo esc_html( $origin ); ?> trên tuyến <?php echo esc_html( $origin . ' đi ' . $destination ); ?>.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $reverse_pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
			$dropoff_points = array(
				array( 'ĐL Nghi Sơn (NH Tường Vy) - TH', 'Nghệ An' ),
				array( 'NEW - Trạm Dừng Nghỉ Mai Sơn - NB', 'Yên Thắng, Ninh Bình' ),
				array( 'NEW - Nút Giao Liêm Tuyền', 'Phủ Lý - Hà Nam' ),
				array( 'Nút Giao Thông Vực Vòng', 'DCT Cầu Giẽ - Ninh Bình, Đồng Văn, Ninh Bình' ),
				array( 'NEW - Nút Giao Vạn Điểm - Đỗ Xá - Hà Nam', 'Phú Xuyên - Hà Nội' ),
				array( 'Bến Xe Nước Ngầm', 'Yên Sở, Hà Nội' ),
				array( 'Ngã 3 Yên Cát', 'Thanh Hóa' ),
				array( 'Khe Hạ', 'Thanh Hóa' ),
				array( 'Ngã 3 Thọ Phú', 'Thanh Hóa' ),
				array( 'Bến Xe Cũ Ngọc Lặc (Huynhdai)', 'Thanh Hóa' ),
				array( 'Nhà Hàng Đồng Quê', 'Thanh Hóa' ),
				array( 'Phố Sáu', 'Yên Thủy - Hòa Bình' ),
				array( 'Ngã 3 Thanh Hà', 'Hòa Bình' ),
				array( 'Chợ Bến', 'Hòa Bình' ),
				array( 'Miếu Môn', 'Hà Nội' ),
				array( 'Văn Phòng Xuân Mai', 'Số 140 - Thôn Xuân Thủy - Xã Xuân Mai - Hà Nội' ),
				array( 'KCN Phú Nghĩa', 'Phú Nghĩa, Hà Nội' ),
				array( 'Bến Xe Yên Nghĩa', 'QL6, Hà Đông, Hà Nội' ),
				array( 'Vườn Hoa Phủ Lý', 'Hà Nam' ),
				array( 'Xăng Dầu 109 Đồng Văn', 'Hà Nam' ),
				array( 'Khách Sạn Gold Ninh Bình', 'Nam Hoa Lư, Ninh Bình' ),
				array( 'Xăng Dầu 268', 'Ngã Tư Gián Khẩu, Ninh Bình' ),
				array( 'Nút Giao Vạn Điểm - Đỗ Xá', 'Phú Xuyên - Hà Nội' ),
				array( '159 Lê Thanh Nghị', 'Đối Diện BV Bạch Mai - Hà Nội' ),
				array( 'Tiêm Chủng VNVC', '180 Trường Chinh - Hà Nội' ),
				array( 'Cổng Số 1 Bệnh Viện Việt Đức', 'Số 40 Phố Tràng Thi - Hà Nội' ),
				array( 'Cổng Số 1A Bệnh Viện 108', '1B Trần Hưng Đạo, phường Hai Bà Trưng, Hà Nội' ),
				array( 'Văn Phòng Xã Đàn', '189 Xã Đàn, Đống Đa - Hà Nội' ),
				array( 'Văn Phòng Trần Bình', '172 Trần Bình, Cầu Giấy - Hà Nội' ),
				array( '275 Nguyễn Trãi', 'Thanh Xuân, Hà Nội' ),
				array( '63 Vạn Phúc - Hà Đông', 'Ngọc Hà, Hà Nội' ),
				array( 'Bệnh Viện Nhi Mới - Hà Đông', 'Cầu Vượt Yên Nghĩa, P. Nguyễn Trác, Dương Nội, Hà Nội' ),
				array( 'Bệnh Viện Quân Đội 103', 'Số 160 Phùng Hưng - Hà Nội' ),
				array( 'Cổng 02 Bệnh Viện K3 Tân Triều', '30 Đ. Cầu Bươu, Thanh Liệt, Hà Nội' ),
				array( 'Cổng KĐT Him Lam', 'Vạn Phúc - Hà Đông - Hà Nội' ),
				array( 'Đại Học Phenikaa', 'P. Nguyễn Trác, Dương Nội, Hà Nội' ),
				array( 'HH2A Linh Đàm', 'Hoàng Liệt, Hà Nội' ),
				array( 'Tòa HPC - KĐT Văn Khê - Hà Đông', 'La Khê - Hà Nội' ),
				array( 'Học Viện An Ninh', '125 Trần Phú, Hà Đông - Hà Nội' ),
				array( 'Vườn Hoa - Hà Đông', '16 Đ. Quang Trung, Hà Đông - Hà Nội' ),
				array( 'Ga Nội Địa - Cửa Đến E5 - Ga T1 - SBNB', 'Hà Nội' ),
				array( 'Ga Quốc Tế - Cột Số 1 - Tầng 1 - SBNB', 'Hà Nội' ),
				array( 'Mê Linh Plaza', 'Km8 Đ. Võ Văn Kiệt, Quang Minh, Hà Nội' ),
				array( 'Thôn Bầu - Đông Anh', 'Thiên Lộc - Hà Nội' ),
				array( '138 Phạm Văn Đồng', 'P. Đông Ngạc, Hà Nội' ),
				array( '241 Xuân Thủy', 'Khu Vực Cổ Nhuế - Hà Nội' ),
				array( '265 Cầu Giấy', 'Giảng Võ, Hà Nội' ),
				array( '326 Phạm Văn Đồng', 'Đ. Phạm Văn Đồng, Đông Ngạc, Hà Nội' ),
				array( 'Bệnh Viện Nhi TW', '80 Chùa Láng - Hà Nội' ),
				array( 'Cổng Số 1 Bệnh Viện Phương Đông', 'Khu Vực Cổ Nhuế - Hà Nội' ),
				array( 'Cổng Bệnh Viện GTVT', '169 Huỳnh Thúc Kháng, Láng, Hà Nội' ),
				array( 'Cổng Đại Học GTVT', '3 Cầu Giấy, Láng, Hà Nội' ),
				array( 'Cổng Đại Học Mỏ Địa Chất', '18 P. Viên, Đông Ngạc - Hà Nội' ),
				array( 'Cổng Học Viện Cảnh Sát', 'Khu Vực Cổ Nhuế - Hà Nội' ),
				array( 'R6 Royal City', '72 Nguyễn Trãi - Hà Nội' ),
				array( 'HH2E Chung Cư Xuân Mai Complex - Hà Đông', 'Yên Nghĩa - Hà Nội' ),
				array( '231 Lê Duẩn', 'Hai Bà Trưng - Hà Nội' ),
				array( '493 Nguyễn Trãi', 'Thanh Liệt, Hà Nội' ),
				array( '118 Khuất Duy Tiến', 'Mỹ Đình - Hà Nội' ),
				array( 'Bệnh Viện Đại Học Y', '1 Tôn Thất Tùng, Kim Liên - Hà Nội' ),
				array( 'Số 3 Đường Yên Xá', 'Hà Đông - Hà Nội' ),
				array( 'Khách Sạn Nội Bài Airport', '8 Võ Văn Kiệt - Hà Nội' ),
			);
			if ( $is_nghe_an_hanoi ) {
				$dropoff_points = array_values( array_filter( $dropoff_points, static function ( $point ) {
					return false === strpos( $point[0] . ' ' . $point[1], 'Nghệ An' );
				} ) );
			}
			usort( $dropoff_points, static function ( $left, $right ) {
				$rank = static function ( $point ) {
					$text = $point[0] . ' ' . $point[1];
					if ( false !== strpos( $text, 'Thanh Hóa' ) ) { return 0; }
					if ( false !== strpos( $text, 'Ninh Bình' ) ) { return 1; }
					if ( false !== strpos( $text, 'Hà Nam' ) ) { return 2; }
					if ( false !== strpos( $text, 'Hòa Bình' ) ) { return 4; }
					if ( false !== strpos( $text, 'Hà Nội' ) ) { return 3; }
					return 3;
				};
				return $rank( $left ) <=> $rank( $right );
			} );
		}
		if ( $is_quang_binh_nghe_an ) {
			$dropoff_points = $dropoff_points_nghe_an;
		}
		if ( $is_nghe_an_ha_tinh ) {
			$pickup_points = array(
				array( 'ĐL Cao Tốc Quỳnh Lưu - NA', 'Nghệ An' ),
				array( 'VP Yên Lý - NA', 'Ngã 3 Yên Lý - Xã Hùng Châu - Nghệ An' ),
				array( 'ĐL Cầu Lồi - NA', 'Nghệ An' ),
				array( 'VP Diễn Kỳ - NA', 'Ngã 3 Cầu Bùng - Xã Đức Châu - Nghệ An' ),
				array( 'Văn Phòng Diễn Châu', 'Khối 3 - Xã Diễn Châu - Nghệ An' ),
				array( 'CF Tuấn Hương Chợ Sy Nam - NA', 'Nghệ An' ),
				array( 'VP Nam Cấm - NA', 'Ngã 3 Nam Cấm - Xã Trung Lộc - Nghệ An' ),
				array( 'VP Quán Hành - NA', 'Tổ dân phố số 3 - Xã Nghi Lộc - Nghệ An' ),
				array( 'VP Quán Bánh - NA', '156 Thăng Long - Phường Vinh Hưng - Nghệ An' ),
				array( 'Bến Xe Phía Đông', 'QL46 - Khối 3 - Phường Vinh Phú - Nghệ An' ),
				array( 'VP Chợ Lò Vôi - NA', 'Xóm Thái Thịnh - Vinh Lộc - Nghệ An' ),
				array( 'VP Mai Trang - NA', 'Chợ Mai Trang - Phạm Nguyễn Du - Phường Cửa Lò - Nghệ An' ),
				array( 'VP Hoàng Mai - NA', '303 Nguyễn Tất Thành - Phường Hoàng Mai - Nghệ An' ),
				array( 'ĐL Ngã 4 Văn Bảng - NA', 'Nghệ An' ),
				array( 'ĐL Quỳnh Hậu - NA', 'Nghệ An' ),
				array( 'VP Cầu Giát - NA', 'Xã Quỳnh Lưu - Nghệ An' ),
			);
			$pickup_points = array_values( array_filter( $pickup_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Hà Nội' );
			} ) );
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Nghệ An đến Hà Tĩnh.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><small><?php echo esc_html( $pickup_point[1] ); ?></small></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_ha_tinh_nghe_an || $is_ha_tinh_quang_binh || $is_ha_tinh_da_nang ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'VP Xuân Hội - HT', 'Hà Tĩnh' ),
				array( 'Ngã Tư Xuân Thành - HT', 'Hà Tĩnh' ),
				array( 'KDC Cổ Đạm - HT', 'Siêu Thị GO99 - Hà Tĩnh' ),
				array( 'UBND Xã Xuân Liên', 'Hà Tĩnh' ),
				array( 'VP Cương Gián - HT', 'Thôn Bắc Sơn - Xã Cổ Đạm - Hà Tĩnh' ),
				array( 'Ngã Ba Chùa Bình Vôi', 'Hà Tĩnh' ),
				array( 'ĐL UBND Xã Thịnh Lộc - HT', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Thịnh Lộc - Hoàng Nhung Mart', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Bắc Trang Mai Phụ - HT', 'Hà Tĩnh' ),
				array( 'Ngã Tư Xuân Hải - HT', 'Hà Tĩnh' ),
				array( 'Vòng Xuyến Thạch Bằng - HT', 'Hà Tĩnh' ),
				array( 'VP Thạch Châu - HT', 'Ngã 4 Thị tứ Thạch Châu - Xã Mai Phụ - Hà Tĩnh' ),
				array( 'Ngã Ba Thạch Bắc', 'Hà Tĩnh' ),
				array( 'Cây Xăng Mai Phụ', 'Hà Tĩnh' ),
				array( 'Xanh Đỏ Thạch Long - HT', 'Hà Tĩnh' ),
				array( 'BX Hà Tĩnh - HT', 'Hà Tĩnh' ),
				array( 'VP Gia Lách - HT', '15 Đường Xô Viết Nghệ Tĩnh - Bắc Ngã 3 Gia Lách - Hà Tĩnh' ),
				array( 'Đèn Cùi - HT', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Bắc Hồng Lĩnh - HT', 'Hà Tĩnh' ),
				array( 'VP Hồng Lĩnh', '33 Quang Trung - Phường Nam Hồng Lĩnh - Hà Tĩnh' ),
				array( 'ĐL Hà Vàng', 'Hà Tĩnh' ),
				array( 'VP Can Lộc - HT', 'Khối 9 - Bắc Nghèn - Xã Can Lộc - Hà Tĩnh' ),
				array( 'Xăng Dầu Thạch Liên', 'Hà Tĩnh' ),
				array( 'VP Thạch Hà - HT', 'Vòng Xuyến Đường Tránh Thạch Long - Hà Tĩnh' ),
				array( 'VP Cẩm Xuyên - HT', '233 Hà Huy Tập - Hà Tĩnh' ),
				array( 'Cẩm Trung - HT', 'Hà Tĩnh' ),
				array( 'ĐL Nam Nghèn - HT', 'Số 199 - Xô Viết Nghệ Tĩnh - Hà Tĩnh' ),
				array( 'Cây Dầu 75 - Đăng Kiểm Hà Tĩnh', 'Hà Tĩnh' ),
				array( 'Điện Máy Ngọc Ánh - HT', 'Cẩm Bình - Hà Tĩnh' ),
				array( 'Ngã Ba Cẩm Thịnh', 'Hà Tĩnh' ),
				array( 'Ngã Ba Cẩm Sơn', 'Hà Tĩnh' ),
			);
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Hà Tĩnh đến <?php echo esc_html( $destination ); ?>.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_ky_anh_hanoi || $is_ky_anh_da_nang ) {
			$pickup_points = array(
				array( 'Ngã Ba Thị Trấn Voi - KA', 'Hà Tĩnh' ),
				array( 'Ngã Ba Kỳ Đồng - KA', 'Hà Tĩnh' ),
				array( 'Ngã Ba Kỳ Khang - KA', 'Hà Tĩnh' ),
				array( 'Ngã 3 Đường Tránh Kỳ Văn - KA', 'Hà Tĩnh' ),
				array( 'BIDV Cầu Mụ Lược - KA', 'Hà Tĩnh' ),
				array( 'BX Kỳ Anh - KA', 'Hà Tĩnh' ),
				array( 'VP Kỳ Anh - KA', '487 Lê Đại Hành - Phường Sông Trí - Hà Tĩnh' ),
				array( 'Ngã Tư Nguyễn Thị Bích Châu - Kỳ Trinh', 'Hà Tĩnh' ),
				array( 'Ngã Ba Cảng Vũng Áng - KA', 'Hà Tĩnh' ),
				array( 'Ngã Tư Kỳ Thịnh - KA', 'Hà Tĩnh' ),
				array( 'Bưu Điện Kỳ Long - KA', 'Hà Tĩnh' ),
				array( 'ĐL Formosa - KA', 'Hà Tĩnh' ),
				array( 'Ngã 3 Kỳ Phương - KA', 'Kỳ Anh' ),
				array( 'ĐL Ngã Ba Voi - KA', 'Kỳ Anh' ),
				array( 'ĐL Đối Diện KS Thành Phát - KA', '807 Lý Thái Tổ - Vũng Áng - Kỳ Anh' ),
			);
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Kỳ Anh đến <?php echo esc_html( $destination ); ?>.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><small><?php echo esc_html( $pickup_point[1] ); ?></small></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_nghe_an_quang_binh ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'ĐL Hương Đạt - ĐC', 'Nghệ An' ),
				array( 'VP Quán Hành - NA', 'Tổ dân phố số 3 - Xã Nghi Lộc - Nghệ An' ),
				array( 'Bến Xe Phía Đông', 'QL46, Vinh Phú, Nghệ An' ),
				array( 'Điểm Lên Cao Tốc Diễn Châu', 'Diễn Châu - Nghệ An' ),
			);
			$pickup_points = array_values( array_filter( $pickup_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Hà Nội' );
			} ) );
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Nghệ An đến Quảng Bình.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_nghe_an_da_nang ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'VP Quán Hành - NA', 'Tổ dân phố số 3 - Xã Nghi Lộc - Nghệ An' ),
				array( 'BX Phía Đông - NA', 'Hà Tĩnh' ),
				array( 'ĐL Hương Đạt - ĐC', 'Nghệ An' ),
				array( 'Điểm Lên Cao Tốc Diễn Châu', 'Diễn Châu - Nghệ An' ),
			);
			$pickup_points = array_values( array_filter( $pickup_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Hà Nội' );
			} ) );
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Nghệ An đi Đà Nẵng.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_da_nang_nghe_an ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'Bến Xe Hồ Xá - Vĩnh Linh - QT', 'Hẻm Lê Duẩn, Vĩnh Linh, Quảng Trị - Đà Nẵng' ),
				array( 'BX Đông Hà - Quảng Trị', '425 Lê Duẩn - TP Đông Hà - Đà Nẵng' ),
				array( '83 Lê Duẩn - Đối Diện BX TX Quảng Trị', '83 Lê Duẩn, Quảng Trị - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Số 2 Hương Trà', 'Ngã 3 Tứ Hạ - Huế - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Khánh Hòa 9', '522 Nguyễn Lương Bằng - Đà Nẵng' ),
				array( 'BX Trung Tâm TP Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng' ),
				array( 'Cây Xăng Dầu Petrolimex 29', 'Nam Ô 1, Hải Vân, Đà Nẵng' ),
				array( 'Cây Xăng PETROLIMEX - Cửa Hàng Số 24 - Kim Long - TP Huế', 'Ngã 3 QL1A & Đường Văn Thánh - Đà Nẵng' ),
				array( 'Trạm Dừng Chân Vườn Xoài', 'Ngã 3 Đường Tránh Phú Bài - Đà Nẵng' ),
			);
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Đà Nẵng đến Nghệ An.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_da_nang_ha_tinh ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'Bến Xe Hồ Xá - Vĩnh Linh - QT', 'Hẻm Lê Duẩn, Vĩnh Linh, Quảng Trị - Đà Nẵng' ),
				array( 'BX Đông Hà - Quảng Trị', '425 Lê Duẩn - TP Đông Hà - Đà Nẵng' ),
				array( '83 Lê Duẩn - Đối Diện BX TX Quảng Trị', '83 Lê Duẩn, Quảng Trị - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Số 2 Hương Trà', 'Ngã 3 Tứ Hạ - Huế - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Khánh Hòa 9', '522 Nguyễn Lương Bằng - Đà Nẵng' ),
				array( 'BX Trung Tâm TP Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng' ),
				array( 'Cây Xăng Dầu Petrolimex 29', 'Nam Ô 1, Hải Vân, Đà Nẵng' ),
				array( 'Cây Xăng PETROLIMEX - Cửa Hàng Số 24 - Kim Long - TP Huế', 'Ngã 3 QL1A & Đường Văn Thánh - Đà Nẵng' ),
				array( 'Trạm Dừng Chân Vườn Xoài', 'Ngã 3 Đường Tránh Phú Bài - Đà Nẵng' ),
			);
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Đà Nẵng đến Hà Tĩnh.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( $is_da_nang_ky_anh ) {
			$pickup_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'Bến Xe Hồ Xá - Vĩnh Linh - QT', 'Hẻm Lê Duẩn, Vĩnh Linh, Quảng Trị - Đà Nẵng' ),
				array( 'BX Đông Hà - Quảng Trị', '425 Lê Duẩn - TP Đông Hà - Đà Nẵng' ),
				array( '83 Lê Duẩn - Đối Diện BX TX Quảng Trị', '83 Lê Duẩn, Quảng Trị - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Số 2 Hương Trà', 'Ngã 3 Tứ Hạ - Huế - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Khánh Hòa 9', '522 Nguyễn Lương Bằng - Đà Nẵng' ),
				array( 'BX Trung Tâm TP Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng' ),
				array( 'Cây Xăng Dầu Petrolimex 29', 'Nam Ô 1, Hải Vân, Đà Nẵng' ),
				array( 'Cây Xăng PETROLIMEX - Cửa Hàng Số 24 - Kim Long - TP Huế', 'Ngã 3 QL1A & Đường Văn Thánh - Đà Nẵng' ),
				array( 'Trạm Dừng Chân Vườn Xoài', 'Ngã 3 Đường Tránh Phú Bài - Đà Nẵng' ),
			);
			?>
			<section class="route-pickup-section" aria-labelledby="route-pickup-title">
				<h2 id="route-pickup-title">Các Điểm Đón Khách</h2>
				<p>Hành khách có thể lựa chọn điểm đón phù hợp khi đi từ Đà Nẵng đến Kỳ Anh.</p>
				<ul class="route-pickup-list">
					<?php foreach ( $pickup_points as $pickup_point ) : ?><li><span class="pickup-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong><?php echo esc_html( $pickup_point[0] ); ?></strong><?php if ( $pickup_point[1] ) : ?><small><?php echo esc_html( $pickup_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
				</ul>
			</section>
			<?php
		}
		if ( 'Hà Tĩnh' === $destination ) {
			$dropoff_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'ĐL Nghi Sơn (NH Tường Vy) - TH', 'Nghệ An' ),
				array( 'VP Xuân Hội - HT', 'Hà Tĩnh' ),
				array( 'Ngã Tư Xuân Thành - HT', 'Hà Tĩnh' ),
				array( 'KDC Cổ Đạm - HT', 'Siêu Thị GO99 - Hà Tĩnh' ),
				array( 'UBND Xã Xuân Liên', 'Hà Tĩnh' ),
				array( 'VP Cương Gián - HT', 'Thôn Bắc Sơn - Xã Cổ Đạm - Hà Tĩnh' ),
				array( 'Ngã Ba Chùa Bình Vôi', 'Hà Tĩnh' ),
				array( 'ĐL UBND Xã Thịnh Lộc - HT', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Thịnh Lộc - Hoàng Nhung Mart', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Bắc Trang Mai Phụ - HT', 'Hà Tĩnh' ),
				array( 'Ngã Tư Xuân Hải - HT', 'Hà Tĩnh' ),
				array( 'Vòng Xuyến Thạch Bằng - HT', 'Hà Tĩnh' ),
				array( 'VP Thạch Châu - HT', 'Ngã 4 Thị tứ Thạch Châu - Xã Mai Phụ - Hà Tĩnh' ),
				array( 'Ngã Ba Thạch Bắc', 'Hà Tĩnh' ),
				array( 'Cây Xăng Mai Phụ', 'Hà Tĩnh' ),
				array( 'Xanh Đỏ Thạch Long - HT', 'Hà Tĩnh' ),
				array( 'BX Hà Tĩnh - HT', 'Hà Tĩnh' ),
				array( 'VP Gia Lách - HT', '15 Đường Xô Viết Nghệ Tĩnh - Bắc Ngã 3 Gia Lách - Hà Tĩnh' ),
				array( 'Đèn Cùi - HT', 'Hà Tĩnh' ),
				array( 'ĐL Đại Lý Bắc Hồng Lĩnh - HT', 'Hà Tĩnh' ),
				array( 'VP Hồng Lĩnh', '33 Quang Trung - Phường Nam Hồng Lĩnh - Hà Tĩnh' ),
				array( 'ĐL Hà Vàng', 'Hà Tĩnh' ),
				array( 'VP Can Lộc - HT', 'Khối 9 - Bắc Nghèn - Xã Can Lộc - Hà Tĩnh' ),
				array( 'Xăng Dầu Thạch Liên', 'Hà Tĩnh' ),
				array( 'VP Thạch Hà - HT', 'Vòng Xuyến Đường Tránh Thạch Long - Hà Tĩnh' ),
				array( 'VP Cẩm Xuyên - HT', '233 Hà Huy Tập - Hà Tĩnh' ),
				array( 'Cẩm Trung - HT', 'Hà Tĩnh' ),
				array( 'ĐL Nam Nghèn - HT', 'Số 199 - Xô Viết Nghệ Tĩnh - Hà Tĩnh' ),
				array( 'Cây Dầu 75 - Đăng Kiểm Hà Tĩnh', 'Hà Tĩnh' ),
				array( 'Điện Máy Ngọc Ánh - HT', 'Cẩm Bình - Hà Tĩnh' ),
				array( 'Ngã Ba Cẩm Thịnh', 'Hà Tĩnh' ),
				array( 'Ngã Ba Cẩm Sơn', 'Hà Tĩnh' ),
			);
		}
		if ( 'Kỳ Anh' === $destination ) {
			$dropoff_points = array(
				array( 'Ngã Ba Thị Trấn Voi - KA', 'Hà Tĩnh' ),
				array( 'Ngã Ba Kỳ Đồng - KA', 'Hà Tĩnh' ),
				array( 'Ngã Ba Kỳ Khang - KA', 'Hà Tĩnh' ),
				array( 'Ngã 3 Đường Tránh Kỳ Văn - KA', 'Hà Tĩnh' ),
				array( 'BIDV Cầu Mụ Lược - KA', 'Hà Tĩnh' ),
				array( 'BX Kỳ Anh - KA', 'Hà Tĩnh' ),
				array( 'VP Kỳ Anh - KA', '487 Lê Đại Hành - Phường Sông Trí - Hà Tĩnh' ),
				array( 'Ngã Tư Nguyễn Thị Bích Châu - Kỳ Trinh', 'Hà Tĩnh' ),
				array( 'Ngã Ba Cảng Vũng Áng - KA', 'Hà Tĩnh' ),
				array( 'Ngã Tư Kỳ Thịnh - KA', 'Hà Tĩnh' ),
				array( 'Bưu Điện Kỳ Long - KA', 'Hà Tĩnh' ),
				array( 'ĐL Formosa - KA', 'Hà Tĩnh' ),
				array( 'Ngã 3 Kỳ Phương - KA', 'Kỳ Anh' ),
				array( 'ĐL Ngã Ba Voi - KA', 'Kỳ Anh' ),
				array( 'ĐL Đối Diện KS Thành Phát - KA', '807 Lý Thái Tổ - Vũng Áng - Kỳ Anh' ),
			);
		}
		if ( 'Quảng Bình' === $destination ) {
			$dropoff_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'Giáo Xứ Xuân Hòa - QB', 'Quảng Bình' ),
				array( 'Ngã 3 Nhiệt Điện - QB', 'Quảng Bình' ),
				array( 'NGÃ 3 MỘ BÁC GIÁP', 'Quảng Bình' ),
				array( 'Ròn, Quảng Phú (Cây Xăng 11 Petro) - QB', 'Quảng Bình' ),
				array( 'Ngã 3 Huyện Mới Quảng Xuân - QB', 'Quảng Bình' ),
				array( 'Ngã 4 Ba Đồn (Cây Xăng 15 Petro) - QB', 'Quảng Bình' ),
				array( 'Giáo Xứ Thanh Hải - QB', 'Quảng Bình' ),
				array( 'Cổng Chào Quảng Thuận - QB', 'Quảng Bình' ),
				array( 'Cổng Làng Thanh Khê - QB', 'Quảng Bình' ),
				array( 'Ngã 3 Hạ Trạch - QB', 'Quảng Bình' ),
				array( 'Bãi Đá Nhảy - Lý Hòa - QB', 'Quảng Bình' ),
				array( 'Bưu Điện Lý Hòa - QB', 'Quảng Bình' ),
				array( 'Chợ Đồng Trạch - Bố Trạch - QB', 'Quảng Bình' ),
				array( 'Bưu Điện Hoàn Lão - QB', 'Quảng Bình' ),
				array( 'Ngã 3 Cầu Chánh Hòa - QB', 'Quảng Bình' ),
				array( 'Ngã 3 Nhân Trạch - Lý Trạch - QB', 'Quảng Bình' ),
				array( 'Ngã 4 Sân Bay TP Đồng Hới - QB', 'Quảng Bình' ),
				array( 'Ngã 3 - F325 (Gần ĐH Quảng Bình)', 'Quảng Bình' ),
				array( 'Cây Xăng Dầu Số 1 - QB', 'Lý Thường Kiệt - Quảng Bình' ),
				array( 'BX TP Đồng Hới - QB', 'Quảng Bình' ),
			);
		}
		if ( 'Đà Nẵng' === $destination ) {
			$dropoff_points = array(
				array( 'Trung chuyển tận nơi', '' ),
				array( 'Bến Xe Hồ Xá - Vĩnh Linh - QT', 'Hẻm Lê Duẩn, Vĩnh Linh, Quảng Trị - Đà Nẵng' ),
				array( 'BX Đông Hà - Quảng Trị', '425 Lê Duẩn - TP Đông Hà - Đà Nẵng' ),
				array( '83 Lê Duẩn - Đối Diện BX TX Quảng Trị', '83 Lê Duẩn, Quảng Trị - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Số 2 Hương Trà', 'Ngã 3 Tứ Hạ - Huế - Đà Nẵng' ),
				array( 'Cây Xăng Dầu Khánh Hòa 9', '522 Nguyễn Lương Bằng - Đà Nẵng' ),
				array( 'BX Trung Tâm TP Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng' ),
				array( 'Cây Xăng Dầu Petrolimex 29', 'Nam Ô 1, Hải Vân, Đà Nẵng' ),
				array( 'Cây Xăng PETROLIMEX - Cửa Hàng Số 24 - Kim Long - TP Huế', 'Ngã 3 QL1A & Đường Văn Thánh - Đà Nẵng' ),
				array( 'Trạm Dừng Chân Vườn Xoài', 'Ngã 3 Đường Tránh Phú Bài - Đà Nẵng' ),
			);
		}
		if ( $is_ha_tinh_nghe_an ) {
			$dropoff_points = array(
				array( 'ĐL Cao Tốc Quỳnh Lưu - NA', 'Nghệ An' ),
				array( 'VP Yên Lý - NA', 'Ngã 3 Yên Lý - Xã Hùng Châu - Nghệ An' ),
				array( 'ĐL Cầu Lồi - NA', 'Nghệ An' ),
				array( 'VP Diễn Kỳ - NA', 'Ngã 3 Cầu Bùng - Xã Đức Châu - Nghệ An' ),
				array( 'Văn Phòng Diễn Châu', 'Khối 3 - Xã Diễn Châu - Nghệ An' ),
				array( 'CF Tuấn Hương Chợ Sy Nam - NA', 'Nghệ An' ),
				array( 'VP Nam Cấm - NA', 'Ngã 3 Nam Cấm - Xã Trung Lộc - Nghệ An' ),
				array( 'VP Quán Hành - NA', 'Tổ dân phố số 3 - Xã Nghi Lộc - Nghệ An' ),
				array( 'VP Quán Bánh - NA', '156 Thăng Long - Phường Vinh Hưng - Nghệ An' ),
				array( 'Bến Xe Phía Đông', 'QL46 - Khối 3 - Phường Vinh Phú - Nghệ An' ),
				array( 'VP Chợ Lò Vôi - NA', 'Xóm Thái Thịnh - Vinh Lộc - Nghệ An' ),
				array( 'VP Mai Trang - NA', 'Chợ Mai Trang - Phạm Nguyễn Du - Phường Cửa Lò - Nghệ An' ),
				array( 'VP Hoàng Mai - NA', '303 Nguyễn Tất Thành - Phường Hoàng Mai - Nghệ An' ),
				array( 'ĐL Ngã 4 Văn Bảng - NA', 'Nghệ An' ),
				array( 'ĐL Quỳnh Hậu - NA', 'Nghệ An' ),
				array( 'VP Cầu Giát - NA', 'Xã Quỳnh Lưu - Nghệ An' ),
			);
		}
		if ( $is_quang_binh_ha_tinh ) {
			$dropoff_points = array_values( array_filter( $dropoff_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Nghệ An' );
			} ) );
		}
		if ( $is_nghe_an_ha_tinh ) {
			$dropoff_points = array_values( array_filter( $dropoff_points, static function ( $point ) {
				$text = $point[0] . ' ' . $point[1];
				return false === strpos( $text, 'Hà Nội' ) && false === strpos( $text, 'Nghệ An' );
			} ) );
		}
		if ( $is_nghe_an_quang_binh ) {
			$dropoff_points = array_values( array_filter( $dropoff_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Hà Nội' );
			} ) );
		}
		if ( $is_nghe_an_da_nang ) {
			$dropoff_points = array_values( array_filter( $dropoff_points, static function ( $point ) {
				return false === strpos( $point[0] . ' ' . $point[1], 'Hà Nội' );
			} ) );
		}
		if ( $show_route_details ) :
		?>
		<section class="route-dropoff-section" aria-labelledby="route-dropoff-title">
			<h2 id="route-dropoff-title">Các Điểm Trả Khách</h2>
			<p>Danh sách các điểm trả khách của Văn Minh tại <?php echo esc_html( $destination ); ?> được hiển thị dưới đây. Hành khách nên kiểm tra điểm trả phù hợp trước khi hoàn tất đặt vé.</p>
			<ul class="route-dropoff-list">
				<?php foreach ( $dropoff_points as $dropoff_point ) : ?><li><span class="dropoff-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg></span><span><strong><?php echo esc_html( $dropoff_point[0] ); ?></strong><?php if ( $dropoff_point[1] ) : ?><small><?php echo esc_html( $dropoff_point[1] ); ?></small><?php endif; ?></span></li><?php endforeach; ?>
			</ul>
		</section>
		<section class="route-passenger-rules" aria-labelledby="route-passenger-rules-title">
			<h2 id="route-passenger-rules-title">Quy Định Dành Cho Hành Khách</h2>
			<h3>Xe 21 Cabin</h3>
			<p>Tất cả giường đều cùng kích thước 1.75m x 0.8m, nằm 01 người tính giá đơn, nằm 02 người tính giá đôi.<br>Riêng giường S6 kích thước 1.5m x 0.8m, chỉ 01 người nằm, bán giá đơn, không bán giá đôi.</p>
			<h3>Thời gian đón trả</h3>
			<p>Tất cả thời gian trên hệ thống chỉ là <strong><em>“dự kiến”</em></strong>, còn tùy thuộc vào tình hình giao thông và các vấn đề phát sinh ngoài ý muốn, đặc biệt là các ngày cao điểm như <strong><em>cuối tuần, lễ, tết...</em></strong><br>Tài xế sẽ luôn gọi trước cho quý khách để hẹn giờ trước khi đến đón.</p>
			<h3>Hóa đơn</h3>
			<p>Tất cả các vé đều chỉ xuất <strong><em>Vé điện tử</em></strong>, có giá trị khấu trừ VAT giống như hóa đơn VAT và chỉ được phát hành sau khi quý khách đã hoàn tất chuyến đi từ 1–2 ngày (không tính thứ 7, chủ nhật).</p>
		</section>
		<section class="route-booking-policy" aria-labelledby="route-booking-policy-title">
			<h2 id="route-booking-policy-title">Chính Sách Đổi, Hủy Và Hoàn Tiền</h2>
			<h3>A. Các trường hợp đổi trả vé được hoàn 100%:</h3>
			<p>Từ 1 - 3 vé: trước 2 tiếng so với giờ đón khách<br>Từ 4 - 10 vé: trước 12 tiếng so với giờ đón khách<br>Từ 11 - 20 vé: trước 24 tiếng so với giờ đón khách<br>Từ 21 vé trở lên: trước 48 tiếng so với giờ đón khách<br>Vé mua sát giờ: trong vòng 30 phút so với giờ xe khởi hành</p>
			<h3>B. Các trường hợp đổi trả vé được hoàn 50%:</h3>
			<p>Trong vòng 2 tiếng trước giờ xe khởi hành đến tối đa 30 phút sau giờ xe khởi hành.</p>
			<div class="route-booking-guide">
				<h2>Cách Đặt Vé Xe Văn Minh Tuyến <?php echo esc_html( $origin . ' - ' . $destination ); ?></h2>
				<p>Hành khách có thể đặt vé trực tuyến ngay trên xevanminh.vn theo các bước sau:</p>
				<div class="route-booking-guide-grid">
					<article><span>1</span><h3>Chọn chuyến</h3><p>Chọn ngày đi và loại xe phù hợp với lịch trình của hành khách.</p></article>
					<article><span>2</span><h3>Chọn giờ xuất bến và nhập thông tin</h3><p>Chọn giờ đi và nhập thông tin hành khách theo yêu cầu.</p></article>
					<article><span>3</span><h3>Thanh toán và nhận vé</h3><p>Kiểm tra thông tin, hoàn tất thanh toán và nhận thông tin vé sau khi đặt thành công.</p></article>
				</div>
			</div>
		</section>
		<section class="route-faq-section" aria-labelledby="route-faq-title">
			<h2 id="route-faq-title">Câu Hỏi Thường Gặp</h2>
			<div class="route-faq-list">
				<details><summary>Xe Văn Minh từ <?php echo esc_html( $origin ); ?> đi <?php echo esc_html( $destination ); ?> có bao nhiêu chuyến?<span aria-hidden="true">+</span></summary><p>Tuyến <?php echo esc_html( $origin . ' – ' . $destination ); ?> có khoảng <?php echo esc_html( $route_total_trips ); ?> chuyến mỗi ngày. Chuyến đầu khởi hành lúc <?php echo esc_html( $route_first_departure ); ?> và chuyến cuối lúc <?php echo esc_html( $route_last_departure ); ?>. Lịch chạy có thể thay đổi theo ngày, vui lòng kiểm tra chuyến tại thời điểm đặt vé.</p></details>
				<details><summary>Giá vé xe Văn Minh <?php echo esc_html( $origin ); ?> đi <?php echo esc_html( $destination ); ?> bao nhiêu?<span aria-hidden="true">+</span></summary><p>Giá vé tham khảo từ <?php echo esc_html( $route_fare_min ); ?> đến <?php echo esc_html( $route_fare_max ); ?>, tùy chuyến và loại xe. Giá áp dụng sẽ được hiển thị khi chọn chuyến.</p></details>
				<details><summary>Thời gian đi từ <?php echo esc_html( $origin ); ?> đến <?php echo esc_html( $destination ); ?> khoảng bao lâu?<span aria-hidden="true">+</span></summary><p>Thời gian di chuyển dự kiến khoảng <?php echo esc_html( $route_duration ); ?>; có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông.</p></details>
				<details><summary>Có thể đặt vé Văn Minh trực tuyến không?<span aria-hidden="true">+</span></summary><p>Có. Hành khách chọn tuyến và ngày đi trên trang, chọn chuyến phù hợp rồi nhập thông tin để hoàn tất đặt vé. Nếu cần hỗ trợ, vui lòng gọi tổng đài <a href="tel:1900575725">1900 57 57 25</a>.</p></details>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( $show_route_details ) : ?></div><?php endif; ?>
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
<?php get_footer(); ?>
