<?php
/** Contact page template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$contact_home = home_url( '/' );
get_header();
?>
<main id="main-content" class="ticket-booking-content contact-page">
	<nav class="ticket-breadcrumb" aria-label="Đường dẫn">
		<a href="<?php echo esc_url( $contact_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a>
		<span aria-hidden="true">/</span><span>Liên hệ</span>
	</nav>
	<header class="contact-heading">
		<h1>Liên hệ với chúng tôi</h1>
		<p>Để lại thông tin, <strong>Nhà xe Văn Minh – Đại lý Adam Việt</strong> sẽ liên hệ hỗ trợ bạn trong giờ làm việc (06:00 - 23:59).</p>
	</header>
	<div class="contact-layout">
		<section class="contact-form-card" aria-labelledby="contact-form-title">
			<h2 id="contact-form-title">Gửi yêu cầu</h2>
			<form action="mailto:contact@nhaxevanminh.vn" method="post" enctype="text/plain">
				<div class="contact-form-fields">
					<label>Họ và tên *<input type="text" name="Họ và tên" autocomplete="name" required></label>
					<label>Số điện thoại *<input type="tel" name="Số điện thoại" autocomplete="tel" inputmode="tel" required></label>
					<label>Email *<input type="email" name="Email" autocomplete="email" required></label>
				</div>
				<fieldset class="contact-topics"><legend>Bạn cần hỗ trợ về</legend>
					<label><input type="radio" name="Chủ đề" value="Đặt vé" checked><span>Đặt vé xe</span></label>
					<label><input type="radio" name="Chủ đề" value="Đổi hoặc hủy vé"><span>Đổi hoặc hủy vé</span></label>
					<label><input type="radio" name="Chủ đề" value="Gửi nhận hàng hóa"><span>Gửi/nhận hàng hóa</span></label>
					<label><input type="radio" name="Chủ đề" value="Hợp tác đại lý"><span>Hợp tác đại lý</span></label>
					<label><input type="radio" name="Chủ đề" value="Khác"><span>Khác</span></label>
				</fieldset>
				<label class="contact-message">Nội dung<textarea name="Nội dung" rows="5" placeholder="Nhập nội dung bạn cần hỗ trợ..."></textarea></label>
				<button class="contact-submit" type="submit">Gửi yêu cầu</button>
				<p class="contact-form-note">Nút gửi sẽ mở ứng dụng email để bạn gửi yêu cầu đến Nhà xe Văn Minh.</p>
			</form>
		</section>
		<aside class="contact-details" aria-label="Thông tin liên hệ">
			<a class="contact-hotline" href="tel:1900575725"><small>Hotline hỗ trợ đặt vé</small><strong>1900 57 57 25</strong><span>Hotline 24/7: 0888 389 996 · 0915 383 663</span></a>
			<div class="contact-detail-grid">
				<a class="contact-detail-card" href="mailto:contact@nhaxevanminh.vn"><small>Email</small><strong>contact@nhaxevanminh.vn</strong></a>
				<a class="contact-detail-card" href="https://zalo.me/2790028924321259756" target="_blank" rel="noopener noreferrer"><small>Zalo hỗ trợ</small><strong>Nhắn tin qua Zalo</strong></a>
			</div>
			<div class="contact-detail-card"><small>Giờ làm việc</small><strong>06:00 - 23:59, Thứ 2 - Chủ Nhật</strong></div>
			<div class="contact-detail-card"><small>Tổng đài đặt vé</small><strong><a href="tel:02438506999">0243 850 6999</a></strong></div>
			<p class="contact-address-note">Cần tìm văn phòng hoặc điểm giao dịch? Vui lòng gọi tổng đài để được hướng dẫn địa điểm phù hợp.</p>
		</aside>
	</div>
</main>
<?php get_footer(); ?>
