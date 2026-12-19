<?php
/** Ticket changes, cancellations and refunds policy. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$policy_home = home_url( '/' );
get_header();
?>
<main id="main-content" class="ticket-booking-content ticket-policy-page">
	<nav class="ticket-breadcrumb" aria-label="Đường dẫn">
		<a href="<?php echo esc_url( $policy_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a>
		<span aria-hidden="true">›</span><span>Chính sách đổi trả</span>
	</nav>
	<h1>Chính sách đổi – hủy vé</h1>
	<p class="ticket-policy-lead">Nhà xe Văn Minh hỗ trợ yêu cầu đổi hoặc hủy vé theo thời điểm gửi yêu cầu, số lượng vé trong đơn và điều kiện áp dụng của chuyến xe.</p>
	<section class="ticket-policy-section" id="change-ticket">
		<h2>Chính sách đổi vé, đổi ngày giờ đi</h2>
		<p>Nếu cần đổi ngày hoặc giờ khởi hành, quý khách vui lòng liên hệ tổng đài đặt vé <a href="tel:1900575725">1900 57 57 25</a> sớm nhất có thể.</p>
		<p>Yêu cầu đổi vé phụ thuộc vào tình trạng chỗ trống và điều kiện của chuyến xe. Nhân viên sẽ kiểm tra lựa chọn thay thế và thông báo mọi khoản chênh lệch (nếu có) trước khi xác nhận.</p>
	</section>
	<section class="ticket-policy-section" id="cancel-ticket">
		<h2>Chính sách hủy vé và hoàn tiền</h2>
		<p>Mức hoàn tiền áp dụng theo thời điểm yêu cầu hủy so với giờ khởi hành và số vé trong đơn:</p>
		<div class="ticket-refund-card">
			<h3>Trường hợp được hoàn 100%</h3>
			<ul>
				<li>Đơn từ 1–3 vé: gửi yêu cầu trước giờ đón ít nhất 2 tiếng.</li>
				<li>Đơn từ 4–10 vé: gửi yêu cầu trước giờ đón ít nhất 12 tiếng.</li>
				<li>Đơn từ 11–20 vé: gửi yêu cầu trước giờ đón ít nhất 24 tiếng.</li>
				<li>Đơn từ 21 vé trở lên: gửi yêu cầu trước giờ đón ít nhất 48 tiếng.</li>
				<li>Vé mua sát giờ: gửi yêu cầu trong vòng 30 phút tính từ lúc mua và trước giờ xe khởi hành.</li>
			</ul>
			<h3>Trường hợp được hoàn 50%</h3>
			<ul><li>Gửi yêu cầu trong vòng 2 tiếng trước giờ khởi hành đến tối đa 30 phút sau giờ khởi hành.</li></ul>
		</div>
		<p>Thời điểm tiếp nhận yêu cầu được tính theo lúc Văn Minh nhận được thông tin. Vui lòng cung cấp số điện thoại đặt vé và mã vé để nhân viên kiểm tra.</p>
	</section>
	<aside class="ticket-policy-help" id="contact-policy"><div><strong>Cần hỗ trợ đổi hoặc hủy vé?</strong><span>Liên hệ tổng đài để được kiểm tra điều kiện của chuyến cụ thể.</span></div><a href="tel:1900575725">Gọi 1900 57 57 25</a></aside>
</main>
<?php get_footer(); ?>
