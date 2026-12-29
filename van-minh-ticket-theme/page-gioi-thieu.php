<?php
/** About page for Nhà xe Văn Minh. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content" class="about-page">
	<nav class="ticket-breadcrumb container" aria-label="Đường dẫn">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7M5.5 9v11h13V9"/><path d="M9 20v-6h6v6"/></svg></a>
		<span aria-hidden="true">/</span><span aria-current="page">Giới thiệu</span>
	</nav>
	<section class="about-hero" aria-labelledby="about-hero-title">
		<div class="about-hero-inner">
			<div class="about-hero-copy">
				<p class="about-eyebrow">Giới Thiệu</p>
				<h1 id="about-hero-title">NHÀ XE VĂN MINH</h1>
				<p>Nhà xe Văn Minh là một trong những nhà xe cao cấp, chất lượng đã có được cho mình những tiếng vang nhất định trong ngành cung cấp dịch vụ vận chuyển hành khách trên tuyến đường Hà Nội - Nghệ An - Hà Tĩnh - Quảng Bình - Đà Nẵng.</p>
				<p>Đến với Nhà xe Văn Minh, ngoài một dịch vụ vận chuyển cao cấp thì bạn còn được những hỗ trợ nhiệt tình nhất từ phía đội ngũ nhân viên, mức giá cả phải chăng, luôn lịch sự, văn minh nhất đối với khách hàng cũng như mọi người xung quanh.</p>
				<a class="about-more-button" href="#about-details">Tìm hiểu thêm <span aria-hidden="true">↓</span></a>
			</div>
			<div class="about-hero-art">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Xe-Van-Minh.webp' ); ?>" alt="Xe khách Văn Minh màu vàng trên đường" fetchpriority="high">
			</div>
		</div>
	</section>
	<section class="about-details container" id="about-details" aria-labelledby="about-details-title">
		<div class="about-details-heading">
			<h2 id="about-details-title">THÔNG TIN CHI TIẾT VỀ NHÀ XE VĂN MINH</h2>
		</div>
		<div class="about-details-copy">
			<p><strong>Nhà xe Văn Minh</strong> luôn khẳng định đẳng cấp, chất lượng dịch vụ mà mình cung cấp cho khách hàng trên mỗi chuyến đi. Bằng chứng là sự phản hồi tích cực từ phía những hành khách tham gia các chuyến xe của hãng.</p>
			<p>Trên thực tế, với những đặc điểm nổi trội của mình, sau hơn 10 năm hoạt động, <strong>Nhà xe Văn Minh</strong> tự tin là nhà xe cung cấp dịch vụ vận chuyển hành khách tuyến Hà Nội – Vinh – Nghệ An, Hà Nội – Hà Tĩnh,...</p>
			<ul>
				<li>Chất lượng phục vụ tốt, thái độ chuyên nghiệp chính là điều đầu tiên mà bạn cảm nhận được khi đến với <strong>Nhà xe Văn Minh</strong>.</li>
				<li>Tần suất hoạt động liên tục trong ngày, đảm bảo đáp ứng đủ nhu cầu đi lại của hành khách.</li>
				<li>Không chèn thêm người lên xe, không tăng thêm phụ phí, không khởi hành trễ giờ.</li>
				<li>Thời gian xe hoạt động phù hợp với nhu cầu người dùng từ sáng sớm đến tối muộn.</li>
				<li>Đội ngũ tài xế được đào tạo bài bản, lành nghề, chuyên nghiệp.</li>
				<li><strong>Nhà xe Văn Minh</strong> hỗ trợ kinh doanh vé trực tuyến, dễ dàng đặt vé dễ dàng thanh toán.</li>
				<li>Có đầy đủ các tiện ích trên xe cung cấp cho hành khách một chuyến đi tuyệt vời nhất từ hệ thống wifi miễn phí, tivi, tủ lạnh, loa,...</li>
				<li>Không gian được thiết kế sang trọng, chuẩn 5 sao cùng với những chiếc ghế êm ái, làm hài lòng mọi khách hàng khó tính khi đến với <strong>Nhà xe Văn Minh</strong>.</li>
			</ul>
		</div>
	</section>
	<section class="about-offices container" aria-labelledby="about-offices-title">
		<h2 id="about-offices-title">TRỤ SỞ CHÍNH &amp; VĂN PHÒNG NHÀ XE VĂN MINH</h2>
		<h3>- Tại Hà Nội:</h3>
		<ul class="about-details-copy">
			<li><strong>Văn phòng Ngọc Hồi</strong> (Ngõ 83 Ngọc Hồi – Phường Hoàng Liệt – Quận Hoàng Mai – Hà Nội)</li>
			<li><strong>Văn phòng Xã Đàn</strong> (189 Xã Đàn – Phường Nam Đồng – Quận Đống Đa – Hà Nội)</li>
			<li><strong>Văn phòng Gia Lâm</strong> (72 Ngô Gia Khám – Phường Ngọc Lâm – Quận Long Biên – Hà Nội) – Đối diện cổng vào BX Gia Lâm</li>
			<li><strong>Văn phòng Ninh Hiệp</strong> (Kho C2 Nhà máy Vĩnh Quang – KCN Ninh Hiệp – Huyện Gia Lâm – Hà Nội)</li>
			<li><strong>Văn phòng Mỹ Đình</strong> (Trần Bình – Phường Mỹ Đình 2 – Quận Nam Từ Liêm – Hà Nội)</li>
			<li><strong>Văn phòng Yên Nghĩa</strong> (Đối diện 973 Quang Trung – Quận Yên Nghĩa – Hà Nội) – No14LK543 Yên Nghĩa</li>
			<li><strong>Văn phòng Yên Nghĩa 2</strong> (Bến xe Yên Nghĩa – QL6 – Quận Hà Đông – Hà Nội)</li>
			<li><strong>Văn phòng Phú Lương</strong> (Tổ 20 Đền Vẽ – Phường Phú Lương – Quận Hà Đông – Hà Nội)</li>
			<li><strong>Văn phòng Xuân Mai</strong> (Xuân Thủy – Xã Thủy Xuân Tiên – Huyện Chương Mỹ – Hà Nội)</li>
			<li><strong>Văn phòng Nước Ngầm</strong> (Cổng C8 BX Nước Ngầm – Quận Hoàng Mai – Hà Nội)</li>
			<li><strong>Văn phòng Nước Ngầm 2</strong> (Tầng 2 Quầy 20–21 BX Nước Ngầm – Quận Hoàng Mai – Hà Nội)</li>
			<li><strong>Văn phòng Giải Phóng</strong> (10 Kim Đồng – Phường Giáp Bát – Quận Hoàng Mai – Hà Nội)</li>
			<li><strong>Văn phòng Duy Hưng</strong> (170A Trần Duy Hưng – Phường Trung Hòa – Quận Cầu Giấy – Hà Nội)</li>
			<li><strong>Văn phòng Đồng Xuân</strong> (54 Trần Nhật Duật – Phường Đồng Xuân – Quận Hoàn Kiếm – Hà Nội)</li>
			<li><strong>Văn phòng Phú Xuyên</strong> (Cầu Giẽ – Xã Châu Can – Huyện Phú Xuyên – Hà Nội)</li>
			<li><strong>Điểm lên – KCN Phú Nghĩa</strong> (Cầu vượt KCN Phú Nghĩa – Huyện Chương Mỹ – Hà Nội) – Đường mòn Hồ Chí Minh</li>
			<li><strong>Điểm lên – Miếu Môn</strong> (Trạm y tế xã Trần Phú – Huyện Chương Mỹ – TP Hà Nội) – Đường mòn Hồ Chí Minh</li>
		</ul>
		<h3>- Tại Nghệ An:</h3>
		<ul class="about-details-copy">
			<li><strong>Điểm lên – Bệnh viện Phong Hoàng Mai</strong> (Phường Quỳnh Thiện – TX Hoàng Mai – Nghệ An)</li>
			<li><strong>Văn phòng Cầu Giát</strong> (Thị Trấn Cầu Giát – Huyện Quỳnh Lưu – Nghệ An)</li>
			<li><strong>Văn phòng Yên Lý</strong> (Ngã 3 Yên Lý – Xã Diễn Yên – Diễn Châu – Nghệ An)</li>
			<li><strong>Văn phòng Diễn Kỷ</strong> (Ngã 3 Cầu Bùng – Xã Diễn Kỷ – Diễn Châu – Nghệ An)</li>
			<li><strong>Văn phòng Diễn Châu</strong> (Khối 3 – Thị Trấn Diễn Châu – Diễn Châu – Nghệ An)</li>
			<li><strong>Văn phòng Chợ Bộng</strong> (Xóm 10B – Xã Bảo Thành – Yên Thành – Nghệ An)</li>
			<li><strong>Văn phòng Đô Lương</strong> (Căn hộ A3-031 Chợ Hải An – TT Đô Lương)</li>
			<li><strong>Điểm lên – Đồng Hiếu</strong> (Đồng Hiếu – Đông Mỹ – Nghĩa Đàn – Nghệ An) – Đường mòn Hồ Chí Minh</li>
			<li><strong>Điểm lên – 19/5</strong> (Xóm Sơn Liên – Nghĩa Sơn – Nghĩa Đàn – Nghệ An) – Đường mòn Hồ Chí Minh</li>
			<li><strong>Văn phòng Nghĩa Đàn</strong> (Khối Tân Tiến – Thị Trấn Nghĩa Đàn – Nghệ An – Đường mòn Hồ Chí Minh)</li>
			<li><strong>Văn phòng Thái Hòa</strong> (39 Nguyễn Trãi – Phường Hòa Hiếu – TX Thái Hòa)</li>
			<li><strong>Điểm lên – Chợ Sy Nam</strong> (Xã Diễn Thịnh – Diễn Châu – Nghệ An)</li>
			<li><strong>Điểm lên – Nam Cấm</strong> (Ngã 3 Nam Cấm – Xã Nghi Quang – Nghi Lộc – Nghệ An)</li>
			<li><strong>Văn phòng Quán Hành</strong> (Khối 4 – Thị Trấn Quán Hành – Nghi Lộc – Nghệ An)</li>
			<li><strong>Văn phòng Quán Bánh</strong> (210 Thăng Long – Xóm 14 – Xã Nghi Kim – TP Vinh – Nghệ An)</li>
			<li><strong>Văn phòng BX Phía Đông</strong> (Xóm 3 – Xã Nghi Phú – TP Vinh – Nghệ An)</li>
			<li><strong>Điểm lên – Cầu Bến Thủy 1</strong> (101 Dũng Quyết – Phường Bến Thủy – TP Vinh – Nghệ An)</li>
			<li><strong>Văn phòng Vinh</strong> (110 Lý Thường Kiệt – TP Vinh – Nghệ An – Nghệ An)</li>
			<li><strong>Văn phòng Chợ Lò Vôi</strong> (Xóm 15 – Xã Nghi Phong – Huyện Nghi Lộc – Nghệ An)</li>
			<li><strong>Điểm lên – Đoàn điều dưỡng 40 Bộ Quốc Phòng Cửa Hội</strong> (ĐT535 – Phường Nghi Hải – Cửa Lò – Nghệ An)</li>
			<li><strong>Văn phòng Mai Trang</strong> (Chợ Mai Trang – Phạm Nguyễn Du – Phường Nghi Hải – TX Cửa Lò – Nghệ An)</li>
			<li><strong>Điểm lên – Chợ Sơn</strong> (Xóm 1 – Xã Nghi Thạch – Huyện Nghi Lộc – Nghệ An)</li>
			<li><strong>Văn phòng TX Cửa Lò</strong> (Đường Mai Thúc Loan – Khối 4 – Phường Nghi Hương – TX Cửa Lò – Nghệ An)</li>
		</ul>
	</section>
</main>
<?php get_footer(); ?>
