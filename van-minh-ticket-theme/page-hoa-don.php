<?php
/**
 * Electronic invoice lookup page.
 *
 * @package van-minh-ticket
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$invoice_home = home_url( '/' );
get_header();
?>
<main id="main-content" class="ticket-booking-content invoice-page">
	<nav class="ticket-breadcrumb" aria-label="Đường dẫn">
		<a href="<?php echo esc_url( $invoice_home ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a>
		<span aria-hidden="true">/</span><span>Hóa Đơn</span>
	</nav>
	<h1>Hóa Đơn Điện Tử | Xe Văn Minh</h1>
	<p class="invoice-intro">Quý khách có thể tra cứu hóa đơn điện tử của Nhà xe Văn Minh thông qua hệ thống FPT.eInvoice.</p>
	<section class="invoice-guide" aria-labelledby="invoice-guide-title">
		<h2 id="invoice-guide-title">Hướng dẫn tra cứu hóa đơn</h2>
		<div class="invoice-guide-steps">
			<article><span>1</span><div><h3>Chuẩn bị mã tra cứu</h3><p>Chuẩn bị <strong>mã tra cứu hóa đơn</strong> được cung cấp cho quý khách.</p></div></article>
			<article><span>2</span><div><h3>Truy cập FPT.eInvoice</h3><p>Nhấn <strong>Tra cứu hóa đơn</strong> để chuyển đến hệ thống FPT.eInvoice.</p></div></article>
			<article><span>3</span><div><h3>Nhập mã tra cứu</h3><p>Nhập <strong>mã tra cứu</strong> và nhấn <strong>Tra cứu</strong> để xem hóa đơn.</p></div></article>
		</div>
		<a class="invoice-lookup-button" href="https://tracuuhoadon.fpt.com.vn/?mst=2900839257" target="_blank" rel="noopener noreferrer">Tra cứu hóa đơn</a>
		<p class="invoice-note"><strong>Lưu ý:</strong> Quý khách sẽ được chuyển sang hệ thống FPT.eInvoice để thực hiện tra cứu hóa đơn.</p>
	</section>
</main>
<?php get_footer(); ?>
