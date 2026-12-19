<?php
/** Payment procedure information page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$payment_home = home_url( '/' );
get_header();
?>
<main id="main-content" class="ticket-booking-content payment-page">
	<nav class="ticket-breadcrumb" aria-label="Đường dẫn">
		<a href="<?php echo esc_url( $payment_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a>
		<span aria-hidden="true">›</span><span>Thủ tục thanh toán</span>
	</nav>
	<h1>Thủ tục thanh toán</h1>
	<p class="payment-lead"><strong>Nhà xe Văn Minh</strong> hỗ trợ hành khách đặt vé và thanh toán theo hướng dẫn xác nhận của nhân viên cho từng chuyến đi.</p>
	<p class="payment-intro">Hành khách vui lòng kiểm tra kỹ tuyến, ngày đi, giờ khởi hành, số lượng vé và thông tin liên hệ trước khi thanh toán. Nếu cần hỗ trợ, hãy liên hệ tổng đài <a href="tel:1900575725">1900 57 57 25</a>.</p>
	<section class="payment-panel" aria-labelledby="payment-methods-title">
		<h2 id="payment-methods-title">Các hình thức thanh toán</h2>
		<p>Hình thức thanh toán áp dụng có thể khác nhau tùy chuyến xe và nhà xe vận chuyển. Nhân viên sẽ xác nhận phương thức, số tiền cần thanh toán và thời hạn giữ chỗ khi tư vấn hoặc sau khi quý khách chọn chuyến.</p>
		<div class="payment-method-grid">
			<article><span class="payment-step">1</span><div><h3>Thanh toán theo hướng dẫn của nhân viên</h3><p>Quý khách nhận thông tin thanh toán và xác nhận đặt vé qua kênh liên hệ chính thức của Văn Minh.</p></div></article>
			<article><span class="payment-step">2</span><div><h3>Kiểm tra lại xác nhận vé</h3><p>Sau khi thanh toán, vui lòng lưu lại chứng từ và kiểm tra tin nhắn hoặc cuộc gọi xác nhận chuyến đi.</p></div></article>
		</div>
		<div class="payment-notice"><strong>Lưu ý:</strong> Chỉ thanh toán theo thông tin được nhân viên Văn Minh xác nhận cho đúng chuyến. Không sử dụng thông tin tài khoản không được xác nhận.</div>
	</section>
	<section class="payment-policy" aria-labelledby="payment-policy-title">
		<h2 id="payment-policy-title">Đổi, hủy vé và hoàn tiền</h2>
		<p>Điều kiện đổi, hủy vé và hoàn tiền phụ thuộc vào quy định của chuyến xe và thời điểm quý khách gửi yêu cầu. Vui lòng liên hệ tổng đài sớm, cung cấp số điện thoại đặt vé và thông tin chuyến để nhân viên kiểm tra chính sách đang áp dụng.</p>
		<p>Trường hợp đã thanh toán, hãy giữ lại chứng từ giao dịch đến khi nhận được xác nhận xử lý. Thời gian hoàn tiền (nếu có) sẽ được thông báo sau khi yêu cầu được tiếp nhận.</p>
	</section>
	<aside class="payment-contact"><div><strong>Cần hỗ trợ thanh toán?</strong><span>Nhân viên Văn Minh sẵn sàng hướng dẫn quý khách.</span></div><a href="tel:1900575725">Gọi 1900 57 57 25</a></aside>
</main>
<?php get_footer(); ?>
