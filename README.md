# Website giới thiệu di tích lịch sử và văn hóa Việt Nam

Đồ án PHP 8 + MySQL (PDO) + Bootstrap 5, chạy trên XAMPP.

## 1. Cài đặt với XAMPP

1. Cài XAMPP có **PHP 8.x**. Mở XAMPP Control Panel, bấm Start cho **Apache** và **MySQL**.
2. Sao chép cả thư mục dự án vào `C:\xampp\htdocs\di-tich`.
3. Tạo cơ sở dữ liệu `heritage_db`. Mở http://localhost/phpmyadmin, tab **Import**, lần lượt import:
   1. `database/full_setup.sql` (tạo mới CSDL, **xóa** CSDL `heritage_db` cũ nếu có),
   2. `database/noi_dung_di_tich.sql` (nội dung di tích đã đối chiếu nguồn),
   3. `database/anh_di_tich.sql` (gắn ảnh Wikimedia Commons có sẵn trong `public/uploads/`).

   Hoặc dùng dòng lệnh tại thư mục dự án:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\full_setup.sql
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 heritage_db < database\noi_dung_di_tich.sql
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 heritage_db < database\anh_di_tich.sql
   ```
   Đã có CSDL từ phiên bản cũ thì chạy `database/upgrade.sql` thay cho bước 1 để giữ dữ liệu.
4. Thông tin kết nối MySQL nằm trong `src/db.php` (mặc định XAMPP: user `root`, mật khẩu rỗng).
5. Mở website: http://localhost/di-tich/public, trang quản trị: http://localhost/di-tich/public/quan-tri.
   Tài khoản mẫu ghi ở đầu file `database/full_setup.sql`; hãy đổi mật khẩu sau khi cài.

> Cần bật `mod_rewrite` của Apache (XAMPP bật sẵn) và các extension `pdo_mysql`, `mbstring`, `fileinfo`.

## 2. Chức năng

- **Khách:** xem trang chủ, danh sách và chi tiết di tích, tìm kiếm và lọc theo tỉnh thành, loại hình;
  sắp xếp theo mới nhất, tên, lượt xem, đánh giá; xem 34 tỉnh thành theo đơn vị hành chính từ 01/7/2025.
- **Bảng xếp hạng** (trang chủ, mục "Di tích được yêu thích nhất"): top 5 di tích được đánh giá tốt nhất
  (điểm sao trung bình) và top 5 di tích được xem nhiều nhất.
- **Thành viên:** đăng ký, đăng nhập, yêu thích di tích, viết bình luận và chấm sao, quản lý tài khoản.
- **Quản trị viên:** bảng điều khiển thống kê (xem nhiều nhất, đánh giá tốt nhất), quản lý di tích và ảnh,
  tỉnh thành, loại di tích, người dùng, bình luận.

## 3. Cấu trúc thư mục

```
database/    full_setup.sql, upgrade.sql, noi_dung_di_tich.sql, anh_di_tich.sql
src/         bootstrap.php (nạp mọi thứ, câu truy vấn di tích chuẩn), db.php (kết nối PDO),
             functions.php (e(), CSRF, flash, upload ảnh...), auth.php, site_form.php, site_info.php
templates/   phần đầu/cuối trang, thẻ di tích, form di tích của trang quản trị
public/      thư mục truy cập được từ trình duyệt (đường dẫn đẹp cấu hình trong public/.htaccess)
  index.php, sites.php, detail.php, provinces.php, ...   trang công khai
  admin/                                                  trang quản trị
  assets/, uploads/
```

## 4. Bảo mật đã áp dụng

| Yêu cầu | Cách làm |
|---|---|
| SQL Injection | PDO prepared statement |
| XSS | `e()` = `htmlspecialchars()` cho mọi dữ liệu in ra (tên, bình luận...) |
| CSRF | Token ngẫu nhiên trong session, kiểm tra bằng `hash_equals` ở mọi form POST |
| Mật khẩu | `password_hash()` / `password_verify()` |
| Session | Cookie HttpOnly, SameSite=Lax, `session_regenerate_id` khi đăng nhập |
| Phân quyền | `require_admin()` ở đầu mọi trang quản trị |
| Upload ảnh | Kiểm tra đuôi file, MIME thật bằng `getimagesize` + `finfo`, đuôi phải khớp loại ảnh, chặn file chứa `<?php`, tối đa 5MB, tên file ngẫu nhiên, `uploads/.htaccess` chặn chạy PHP |

## 5. Nguồn dữ liệu

Nội dung di tích đối chiếu với Wikipedia tiếng Việt, cổng thông tin địa phương và báo chí chính thống
(nguồn lưu ở cột `source_url`). Ảnh trong `public/uploads/ditich-*.jpg` lấy từ Wikimedia Commons với
giấy phép tự do; tác giả và giấy phép của từng ảnh ghi trong `database/anh_di_tich.sql` và hiện ngay dưới ảnh trên web.
