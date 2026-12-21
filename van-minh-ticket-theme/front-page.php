<?php get_header(); ?>
<main id="main-content">
	<section class="hero">
		<div class="hero-photo" aria-hidden="true"></div>
		<div class="container hero-content">
			<div class="hero-title"><div class="hero-booking-cta">Đặt Vé Xe Khách</div><h2>NHÀ XE <span>VĂN MINH</span></h2><p class="hero-description"><strong>Nhà Xe Văn Minh</strong> là đơn vị vận tải hành khách lâu năm thuộc Công Ty TNHH Văn Minh, thành lập từ năm 2007. Nhà Xe Văn Minh hoạt động chuyên các tuyến từ Hà Nội đi Nghệ An, Vinh, Cửa Lò, Thanh Chương, Hà Tĩnh, Kỳ Anh, Quảng Bình, Quảng Trị, Huế, Đà Nẵng. Dòng xe giường nằm 21 Cabin VIP, giường nằm 32 chỗ, 34 chỗ và 38 chỗ với nhiều khung giờ chạy trong ngày, cam kết giữ đúng chỗ 100% và hỗ trợ khách hàng 24/7.</p><div class="hero-contact-actions"><a class="hero-call-button" href="tel:1900575725"><svg class="hero-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3.8 9 3.2l2 4.9-1.8 1.4a14.5 14.5 0 0 0 5.3 5.3l1.4-1.8 4.9 2-.6 2.4a2 2 0 0 1-2 1.5A15.5 15.5 0 0 1 5.1 5.8a2 2 0 0 1 1.5-2Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><span>1900 57 57 25</span></a><a class="hero-ticket-button" href="<?php echo esc_url( home_url( '/dat-ve/' ) ); ?>"><svg class="hero-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9a3 3 0 0 0 0 6v3a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-3a3 3 0 0 1 0-6V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v3Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M13 5v2m0 3v2m0 3v2m0 3v1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span>&#272;&#7863;t V&#233; Ngay</span></a></div></div>
			<div class="app-visual" role="img" aria-label="Minh họa ứng dụng Văn Minh với vé điện tử tuyến Hà Nội đến Vinh"><div class="app-glow"></div><div class="app-orbit orbit-one"></div><div class="app-orbit orbit-two"></div>
				<img class="app-visual-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/background-vm.png' ); ?>" alt="Hành khách giới thiệu dịch vụ đặt vé Văn Minh trên điện thoại"> 
			</div>
		</div>
	</section>
	<section class="booking-section" id="booking">
	<div class="container">
		<div class="booking-card booking-card-reveal">
			<form class="booking-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-results-base="<?php echo esc_url( home_url( '/ve-xe/' ) ); ?>" method="get">
				<label class="field"><span class="input-wrap"><svg class="booking-icon pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><select name="from" aria-label="Điểm đi" required><option value="">Chọn điểm đi</option><option>Hà Nội</option><option>Vinh</option><option>Hà Tĩnh</option><option>Đà Nẵng</option></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<button class="swap-button" type="button" aria-label="Đổi điểm đi và điểm đến" title="Đổi điểm đi và điểm đến"><svg class="booking-icon swap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15l-3-3m3 3-3 3M20 16H5l3 3m-3-3 3-3"/></svg></button>
				<label class="field"><span class="input-wrap"><svg class="booking-icon flag-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c6-4 8 4 14 0v10c-6 4-8-4-14 0"/></svg><select name="to" aria-label="Điểm đến" required><option value="">Chọn điểm đến</option><option>Hà Nội</option><option>Vinh</option><option>Hà Tĩnh</option><option>Đà Nẵng</option></select><span class="select-chevron" aria-hidden="true"></span></span></label>
				<label class="field"><span class="input-wrap"><svg class="booking-icon calendar-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/></svg><input type="date" name="departure" aria-label="Ngày đi" required></span></label>
				<button class="booking-search" type="submit"><svg class="booking-icon search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><span>Tìm chuyến</span></button>
			</form>
		</div>
	</div>
	</section>
	<section class="booking-steps-section booking-steps-reveal" aria-label="Thông tin về Văn Minh">
		<div class="container booking-steps-container">
		<h2 class="booking-steps-title">VỀ CHÚNG TÔI</h2>
		<div class="booking-steps-grid">
		<article class="booking-step-card">
			<svg class="booking-step-icon" viewBox="0 0 64 64" aria-hidden="true"><path d="M19 12h26v8c0 12-5 20-13 20s-13-8-13-20v-8Zm0 5H9v5c0 9 5 14 14 14m22-19h10v5c0 9-5 14-14 14M32 40v9m-9 4h18M26 49h12v4H26z"/><path d="M22 16h20v5c0 9-4 15-10 15s-10-6-10-15z"/></svg>
			<h2>12 giải thưởng vô lăng vàng</h2><p>Khẳng định chất lượng vận hành và uy tín thương hiệu được công nhận trên toàn quốc.</p>
		</article>
		<article class="booking-step-card">
			<svg class="booking-step-icon" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="16" r="7"/><circle cx="15" cy="27" r="6"/><circle cx="49" cy="27" r="6"/><circle cx="32" cy="39" r="7"/><path d="M22 57v-6c0-7 4-11 10-11s10 4 10 11v6M5 55v-5c0-6 3-10 9-10 3 0 5 1 7 3M59 55v-5c0-6-3-10-9-10-3 0-5 1-7 3M12 56v-4m40 4v-4"/></svg>
			<h2>Hơn 500.000 khách hàng</h2><p>Tin tưởng lựa chọn mỗi năm nhờ trải nghiệm an toàn, ổn định và dịch vụ ngày càng nâng cao.</p>
		</article>
		<article class="booking-step-card">
			<svg class="booking-step-icon" viewBox="0 0 64 64" aria-hidden="true"><path d="M9 42V21a6 6 0 0 1 6-6h29a8 8 0 0 1 8 8v19H9Z"/><path d="M9 31h43M17 15v16m10-16v16m10-16v16M9 38h43"/><circle cx="19" cy="45" r="4"/><circle cx="43" cy="45" r="4"/></svg>
			<h2>Hơn 100 chuyến xe</h2><p>Được Văn Minh vận hành liên tục mỗi ngày, đảm bảo kết nối nhanh chóng, đúng giờ và linh hoạt.</p>
		</article>
	</div></div></section>
	<section class="section popular-routes-section popular-routes-reveal" id="routes">
	<div class="container">
		<div class="popular-routes-heading"><h2>TUYẾN PHỔ BIẾN</h2></div>
		<div class="popular-route-carousel">
			<button type="button" class="popular-route-side-arrow" data-route-scroll="-1" aria-label="Xem tuyến trước"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
			<div class="popular-route-track">
			<article class="popular-route-card" style="--route-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/Nghe-An.jpg' ); ?>')"><img class="popular-route-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Nghe-An.jpg' ); ?>" alt="" aria-hidden="true"><span class="popular-route-meta">◷ &nbsp;289km | 5 - 6 tiếng</span><div class="popular-route-copy"><div><h3>Hà Nội - Nghệ An</h3><p>Từ 340.000 - 530.000đ</p></div><a href="<?php echo esc_url( home_url( '/ve-xe/ha-noi-nghe-an/' ) ); ?>" aria-label="Đặt vé Hà Nội - Nghệ An"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></div></article>
			<article class="popular-route-card" style="--route-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/Ha-Tinh.jpg' ); ?>')"><img class="popular-route-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Ha-Tinh.jpg' ); ?>" alt="" aria-hidden="true"><span class="popular-route-meta">◷ &nbsp;350km | 6 tiếng</span><div class="popular-route-copy"><div><h3>Hà Nội - Hà Tĩnh</h3><p>Từ 340.000 - 530.000đ</p></div><a href="<?php echo esc_url( home_url( '/ve-xe/ha-noi-ha-tinh/' ) ); ?>" aria-label="Đặt vé Hà Nội - Hà Tĩnh"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></div></article>
			<article class="popular-route-card" style="--route-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/Ky-Anh.jpg' ); ?>')"><img class="popular-route-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Ky-Anh.jpg' ); ?>" alt="" aria-hidden="true"><span class="popular-route-meta">◷ &nbsp;400km | 6,5 tiếng</span><div class="popular-route-copy"><div><h3>Hà Nội - Kỳ Anh</h3><p>Từ 390.000 - 560.000đ</p></div><a href="<?php echo esc_url( home_url( '/ve-xe/ha-noi-ky-anh/' ) ); ?>" aria-label="Đặt vé Hà Nội - Kỳ Anh"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></div></article>
			<article class="popular-route-card" style="--route-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/Quang-Binh.jpg' ); ?>')"><img class="popular-route-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Quang-Binh.jpg' ); ?>" alt="" aria-hidden="true"><span class="popular-route-meta">◷ &nbsp;490km | 8,5 tiếng</span><div class="popular-route-copy"><div><h3>Hà Nội - Quảng Bình</h3><p>Giá Vé 590.000đ</p></div><a href="<?php echo esc_url( home_url( '/ve-xe/ha-noi-quang-binh/' ) ); ?>" aria-label="Đặt vé Hà Nội - Quảng Bình"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></div></article>
			<article class="popular-route-card" style="--route-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/Da-Nang.jpg' ); ?>')"><img class="popular-route-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Da-Nang.jpg' ); ?>" alt="" aria-hidden="true"><span class="popular-route-meta">◷ &nbsp;750km | 13 tiếng</span><div class="popular-route-copy"><div><h3>Hà Nội - Đà Nẵng</h3><p>Giá Vé 800.000đ</p></div><a href="<?php echo esc_url( home_url( '/ve-xe/ha-noi-da-nang/' ) ); ?>" aria-label="Đặt vé Hà Nội - Đà Nẵng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></a></div></article>			</div>
			<button type="button" class="popular-route-side-arrow" data-route-scroll="1" aria-label="Xem tuyến tiếp theo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
		</div>
	</div>
</section>
		<section class="vehicle-amenities-section vehicle-amenities-reveal" id="vehicle-amenities" aria-labelledby="vehicle-amenities-title">
		<div class="container">
			<h2 id="vehicle-amenities-title">TIỆN ÍCH XE</h2>
			<div class="vehicle-amenities-tabs" role="tablist" aria-label="Chọn dòng xe">
				<button class="vehicle-amenity-tab is-active" type="button" role="tab" aria-selected="true" data-vehicle-gallery="vip21">DÒNG XE VIP 21 CABIN</button>
				<button class="vehicle-amenity-tab" type="button" role="tab" aria-selected="false" data-vehicle-gallery="bed32">DÒNG XE 32 GIƯỜNG</button>
				<button class="vehicle-amenity-tab" type="button" role="tab" aria-selected="false" data-vehicle-gallery="bed34">DÒNG XE 34 GIƯỜNG</button>
				<button class="vehicle-amenity-tab" type="button" role="tab" aria-selected="false" data-vehicle-gallery="bed38">DÒNG XE 38 GIƯỜNG</button>
			</div>
			<div class="vehicle-amenities-gallery" aria-label="Hình ảnh dòng xe VIP 21 cabin">
				<div class="vehicle-amenities-stack">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Vip-21-Cabin-1.jpg' ); ?>" alt="Khoang xe VIP 21 cabin" loading="lazy">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Vip-21-Cabin-2.jpg' ); ?>" alt="Nội thất xe VIP 21 cabin" loading="lazy">
				</div>
				<img class="vehicle-amenities-featured" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Vip-21-Cabin.jpg' ); ?>" alt="Không gian xe VIP 21 cabin" loading="lazy">
				<div class="vehicle-amenities-stack">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Vip-21-Cabin-3.jpg' ); ?>" alt="Tiện nghi xe VIP 21 cabin" loading="lazy">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Vip-21-Cabin-4.jpg' ); ?>" alt="Khoang hành khách VIP 21 cabin" loading="lazy">
				</div>
			</div>
			<div class="vehicle-amenities-pagination" aria-label="Chọn ảnh tiện ích xe">
				<button class="is-active" type="button" aria-label="Ảnh 0 và 1"></button>
				<button type="button" aria-label="Ảnh 1 và 2"></button>
				<button type="button" aria-label="Ảnh 2 và 3"></button>
				<button type="button" aria-label="Ảnh 3 và 4"></button>
			</div>		</div>
	</section>
	<section class="office-system-section office-system-reveal" id="offices" aria-labelledby="office-system-title">
		<div class="container">
			<h2 class="office-system-title" id="office-system-title">HỆ THỐNG VĂN PHÒNG</h2>
			<div class="office-system-grid">
				<aside class="office-contact-card">
					<h3>LIÊN HỆ ĐẶT VÉ</h3>
					<a class="office-contact-row" href="tel:1900575725"><span class="office-contact-icon" aria-hidden="true">☎</span><span><strong>Tổng Đài Đặt Vé</strong><b>1900 57 57 25</b></span></a>
					<a class="office-contact-row" href="tel:0941859966"><span class="office-contact-icon office-mobile-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="6.5" y="2.5" width="11" height="19" rx="2"/><path d="M10 5h4M11 18.5h2"/></svg></span><span><strong>Hotline Đặt Vé</strong><b>0941 859 966</b></span></a>
					<a class="office-contact-row" href="https://zalo.me/2790028924321259756" target="_blank" rel="noopener noreferrer"><span class="office-contact-icon office-zalo-icon" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Zalo.png' ); ?>" alt=""></span><span><strong>Zalo Chat Đặt Vé</strong><b>Nhà Xe Văn Minh</b></span></a>
					<a class="office-contact-row" href="tel:19006467"><span class="office-contact-icon" aria-hidden="true">☎</span><span><strong>Gửi/Nhận Hàng Hóa</strong><b>1900 6467</b></span></a>
				</aside>
				<div class="office-map-stage" aria-label="Bản đồ các văn phòng Văn Minh">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Maps.svg' ); ?>" alt="Bản đồ Việt Nam với các điểm văn phòng Văn Minh" loading="lazy">
				</div>
				<section class="office-directory" aria-labelledby="office-directory-title">
					<h3 id="office-directory-title">ĐỊA CHỈ VĂN PHÒNG</h3>
					<div class="office-city-tabs" role="tablist" aria-label="Chọn tỉnh thành">
						<button class="is-active" type="button" role="tab" aria-selected="true" data-office-city="ha-noi">Hà Nội</button>
						<button type="button" role="tab" aria-selected="false" data-office-city="nghe-an">Nghệ An</button>
						<button type="button" role="tab" aria-selected="false" data-office-city="ha-tinh">Hà Tĩnh</button>
						<button type="button" role="tab" aria-selected="false" data-office-city="quang-tri">Quảng Trị</button>
						<button type="button" role="tab" aria-selected="false" data-office-city="da-nang">Đà Nẵng</button>
					</div>
					<div class="office-location-list" aria-live="polite"></div>
					<p class="office-list-empty" hidden>Thông tin địa chỉ đang được cập nhật. Vui lòng liên hệ tổng đài để được hỗ trợ.</p>
				</section>
			</div>
		</div>
	</section>	

	
		
<section class="customer-reviews-section office-system-reveal" id="customer-reviews" aria-labelledby="customer-reviews-title">
		<div class="container">
			<h2 class="customer-reviews-title" id="customer-reviews-title">ĐÁNH GIÁ KHÁCH HÀNG</h2>
			<div class="customer-reviews-stage">
				<article class="customer-review-card review-card-one"><div class="customer-review-heading"><span class="review-avatar">T</span><div><strong>Tâm</strong><small>✓ Đã đi · 05/11/2026</small></div></div><div class="review-stars" aria-label="5 trên 5 sao">★★★★★</div><p>Mình về trễ chuyến nhưng nhân viên tư vấn hỗ trợ đổi vé hoàn tiền nhân viên nhiệt tình chu đáo xe đi an toàn xin chân thành cảm ơn nhà xe ạ!</p><small class="review-route">Loại xe: Giường nằm limousine</small><small class="review-route">Tuyến đường: Hà Nội - Kỳ Anh</small></article>
				<article class="customer-review-card review-card-two"><div class="customer-review-heading"><span class="review-avatar">T</span><div><strong>Trường Đường Đức</strong><small>✓ Đã đi · 18/10/2026</small></div></div><div class="review-stars" aria-label="5 trên 5 sao">★★★★★</div><p>Xe đi ok ngủ rất ngon</p><small class="review-route">Loại xe: Giường nằm thường</small><small class="review-route">Tuyến đường: Hà Nội - Hà Tĩnh</small></article>
				<article class="customer-review-card review-card-three"><div class="customer-review-heading"><span class="review-avatar">AQ</span><div><strong>Nguyễn Đình Anh Quân</strong><small>✓ Đã đi · 19/06/2026</small></div></div><div class="review-stars" aria-label="5 trên 5 sao">★★★★★</div><p>Tuyệt vời</p><small class="review-route">Loại xe: Giường nằm limousine</small><small class="review-route">Tuyến đường: Hà Nội - Nghệ An</small></article>
				<article class="customer-review-card review-card-four"><div class="customer-review-heading"><span class="review-avatar">ND</span><div><strong>NAM DO</strong><small>✓ Đã đi · 22/06/2026</small></div></div><div class="review-stars" aria-label="4 trên 5 sao">★★★★<span class="review-star-muted">★</span></div><p>Xe chạy đúng giờ, lái xe êm ái không gây cảm giác khó chịu mặc dù nằm ở cabin cuối cùng</p><small class="review-route">Loại xe: Giường nằm limousine</small><small class="review-route">Tuyến đường: Quảng Bình - Hà Nội</small></article>
				<article class="customer-review-card review-card-five"><div class="customer-review-heading"><span class="review-avatar">M</span><div><strong>Minh</strong><small>✓ Đã đi · 17/06/2026</small></div></div><div class="review-stars" aria-label="5 trên 5 sao">★★★★★</div><p>Ok đó</p><small class="review-route">Loại xe: Ghế ngồi thường</small><small class="review-route">Tuyến đường: Đà Nẵng - Hà Nội</small></article>
				<article class="customer-review-card review-card-six"><div class="customer-review-heading"><span class="review-avatar">C</span><div><strong>Cường</strong><small>✓ Đã đi · 16/06/2026</small></div></div><div class="review-stars" aria-label="5 trên 5 sao">★★★★★</div><p>Nhà xe tuyệt vời, mọi thứ đều rất ổn, sẽ tiếp tục sử dụng dịch vụ trong những hành trình sau này.</p><small class="review-route">Loại xe: Ghế ngồi thường</small><small class="review-route">Tuyến đường: Hà Nội - Kỳ Anh</small></article>
			</div>
		</div>
	</section>
	<section class="cta-section"><div class="container cta-inner"><div><span class="eyebrow">SẴN SÀNG LÊN ĐƯỜNG?</span><h2>Chuyến đi tiếp theo<br><em>bắt đầu từ đây.</em></h2></div><a class="button button-light" href="#booking">Đặt vé ngay <span>→</span></a></div></section>
</main>
<?php get_footer(); ?>
