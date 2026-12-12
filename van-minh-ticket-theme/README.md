# Nhà Xe Văn Minh — WordPress theme

Giao diện responsive cho website nhà xe, viết theo cấu trúc theme cổ điển của WordPress. Trang chủ có thanh điều hướng dạng pill, hero nền xanh, cụm minh họa vé điện tử và form đặt vé.

## Cài đặt

1. Nén thư mục `van-minh-ticket-theme` thành file ZIP hoặc chép thư mục vào `wp-content/themes/`.
2. Trong quản trị WordPress, vào **Giao diện → Giao diện**, kích hoạt **Nhà Xe Văn Minh**.
3. Vào **Giao diện → Menu**, tạo menu và gán vào vị trí **Menu chính** hoặc **Menu chân trang**.
4. Vào **Giao diện → Tùy biến** (hoặc **Giao diện → Trình tùy biến**) để tải logo. Các trang và nội dung có thể tạo trong **Trang → Thêm trang**.

## Xem trước không cần WordPress

Mở `preview.html` bằng VS Code Live Server. Trang này là bản xem trước tĩnh; khi chạy WordPress, giao diện thật được render từ các file PHP của theme.

## Cấu trúc

- `style.css`: thông tin nhận diện theme cho WordPress.
- `functions.php`: hỗ trợ theme, menu và nạp tài nguyên.
- `front-page.php`: trang chủ và giao diện tìm chuyến.
- `header.php`, `footer.php`: phần đầu trang và chân trang.
- `page.php`, `index.php`: mẫu trang và mẫu dự phòng cho nội dung WordPress.
- `assets/css/main.css`, `assets/js/main.js`: kiểu dáng responsive và tương tác menu/form.

Form hiện là giao diện nhập tiêu chí và gửi tham số GET về trang chủ; cần kết nối với plugin đặt vé hoặc API/logic bán vé của nhà xe để tìm chuyến, chọn ghế, thanh toán và phát hành vé.

Ảnh minh họa và font đang lấy từ Unsplash và Google Fonts, nên cần kết nối mạng để tải đầy đủ.
