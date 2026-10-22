# Website giới thiệu di tích lịch sử và văn hóa Việt Nam

Đồ án PHP 8 + MySQL (PDO) + Bootstrap 5, chạy trên XAMPP.

## 1. Cài đặt với XAMPP

1. Cài XAMPP có **PHP 8.x**. Mở XAMPP Control Panel, bấm Start cho **Apache** và **MySQL**.
2. Sao chép cả thư mục dự án vào `C:\xampp\htdocs\di-tich`.
3. Tạo cơ sở dữ liệu. Mở http://localhost/phpmyadmin → tab **Import**:
   - import `database/schema.sql` trước,
   - sau đó import `database/seed.sql`.

   Hoặc dùng dòng lệnh:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root < database\schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root < database\seed.sql
   ```
4. Sao chép `config/config.example.php` thành `config/config.php`, sửa user/mật khẩu MySQL nếu khác mặc định.
   `base_url` để `/di-tich/public` (khớp với tên thư mục ở bước 2).
5. Tạo tài khoản quản trị (mở terminal tại thư mục dự án):
   ```
   C:\xampp\php\php.exe database\create_admin.php
   ```
6. Mở website: http://localhost/di-tich/public — trang quản trị: http://localhost/di-tich/public/admin/login.php

> Các extension `pdo_mysql`, `mbstring`, `fileinfo` đã được bật sẵn trong XAMPP. Nếu báo lỗi
> `Class "finfo" not found`, hãy bỏ dấu `;` trước `extension=fileinfo` trong `C:\xampp\php\php.ini` rồi khởi động lại Apache.

Cách chạy khác (không dùng Apache): `php -S localhost:8000 -t public` và đặt `base_url` là `''`.

## 2. Cấu trúc thư mục

```
config/      cấu hình (config.php chứa mật khẩu, không nộp/không đưa lên git)
database/    schema.sql, seed.sql, create_admin.php
src/         xử lý nghiệp vụ & truy cập dữ liệu
  bootstrap.php   nạp cấu hình, session an toàn, xử lý lỗi
  db.php          kết nối PDO + hàm query() dùng prepared statement
  helpers.php     e() escape HTML, url(), CSRF, flash, render(), phân trang
  auth.php        đăng nhập / đăng xuất / require_admin()
  upload.php      kiểm tra & lưu ảnh tải lên
  validation.php  kiểm tra dữ liệu form
  models/         mỗi bảng 1 file, chỉ chứa câu SQL
templates/   giao diện (chỉ hiển thị, không truy vấn DB)
public/      thư mục duy nhất truy cập được từ trình duyệt
  index.php, sites.php, site.php        trang công khai (controller)
  admin/                                trang quản trị (controller)
  assets/, uploads/
```

Luồng xử lý một request: `public/xxx.php` (nhận input, kiểm tra quyền, validate)
→ gọi hàm trong `src/models` (SQL) → truyền dữ liệu cho `render()` → `templates/...` (HTML).

## 3. Cơ sở dữ liệu (ERD)

```
provinces (1) ──< (N) heritage_sites (N) >── (1) heritage_types
                         │ (1)
                         └──< (N) heritage_images
users (độc lập, tài khoản quản trị)
```

| Quan hệ | Quy tắc xóa | Lý do |
|---|---|---|
| heritage_sites → provinces | RESTRICT | Không xóa tỉnh khi còn di tích |
| heritage_sites → heritage_types | RESTRICT | Không xóa loại đang dùng |
| heritage_images → heritage_sites | CASCADE | Xóa di tích thì xóa luôn ảnh |

## 4. Bảo mật đã áp dụng

| Yêu cầu | Cách làm | Ở đâu |
|---|---|---|
| SQL Injection | PDO prepared statement, tắt emulate prepares | `src/db.php` |
| XSS | `e()` = `htmlspecialchars(ENT_QUOTES)` cho mọi dữ liệu in ra; link nguồn chỉ cho http/https | `src/helpers.php`, `src/validation.php` |
| CSRF | Token ngẫu nhiên trong session, kiểm tra bằng `hash_equals` ở mọi POST (cả đăng xuất) | `csrf_field()`, `csrf_verify()` |
| Mật khẩu | `password_hash()` / `password_verify()` | `user_model.php`, `auth.php` |
| Session | HttpOnly, SameSite=Lax, strict mode, `session_regenerate_id` khi đăng nhập | `bootstrap.php`, `auth.php` |
| Phân quyền | `require_admin()` ở đầu mọi trang quản trị (kiểm tra phía server) | `public/admin/*.php` |
| Upload | Kiểm tra MIME thật bằng `finfo` + `getimagesize`, ≤ 2MB, tên file ngẫu nhiên, `.htaccess` chặn chạy script | `src/upload.php` |
| Lộ lỗi | `display_errors=0`, lỗi ghi vào log, người dùng chỉ thấy thông báo chung | `bootstrap.php` |
| Bí mật | Mật khẩu DB trong `config/config.php` (git ignore); tài khoản admin tạo bằng script | |

## 5. Kịch bản kiểm thử thủ công

| # | Thao tác | Kết quả mong đợi |
|---|---|---|
| 1 | Mở trang chủ | Thấy banner, di tích nổi bật, mới cập nhật, loại, địa phương |
| 2 | Tìm "hue" (không dấu) | Ra "Quần thể di tích Cố đô Huế" (collation không phân biệt dấu) |
| 3 | Lọc Tỉnh = Hà Nội + Loại = Di tích lịch sử | Chỉ ra Hoàng thành Thăng Long; ô lọc vẫn giữ giá trị đã chọn |
| 4 | Tìm "xyz" | Thông báo "Không tìm thấy di tích nào..." |
| 5 | Mở `site.php?id=9999` hoặc `id=abc` | Trang 404 |
| 6 | Mở `admin/sites.php` khi chưa đăng nhập | Bị chuyển về trang đăng nhập |
| 7 | Đăng nhập sai mật khẩu | "Tên đăng nhập hoặc mật khẩu không đúng." |
| 8 | Thêm di tích để trống tên | Báo lỗi tại trường, giữ dữ liệu đã nhập |
| 9 | Tải file .txt đổi tên thành .jpg | Bị từ chối |
| 10 | Xóa tỉnh Hà Nội | "Không thể xóa: còn N di tích..." |
| 11 | Thêm tỉnh trùng tên | "đã tồn tại" |
| 12 | Gửi POST không có csrf_token | HTTP 400, dữ liệu không đổi |
| 13 | Nhập tên di tích `<script>alert(1)</script>` | Hiện nguyên văn, không chạy script |

## 6. Nguồn dữ liệu mẫu

Xem chú thích đầu file `database/seed.sql`. Nội dung là tóm tắt ngắn từ trang UNESCO World Heritage
và Wikipedia tiếng Việt, mỗi di tích có cột `source_url`. Giờ mở cửa, giá vé, tọa độ, ảnh **không**
được nhập sẵn vì chưa có nguồn kiểm chứng; hãy bổ sung qua trang quản trị (ảnh nên dùng ảnh có giấy
phép rõ ràng, ví dụ Wikimedia Commons, và ghi nguồn).

## 7. Hạn chế đã biết

- Chưa giới hạn số lần đăng nhập sai (chống dò mật khẩu).
- Chỉ có một vai trò `admin`.
- Nếu tổng dung lượng upload vượt `post_max_size` của PHP, PHP bỏ toàn bộ dữ liệu POST và trang báo
  "Phiên làm việc không hợp lệ" thay vì "ảnh quá lớn".
- Danh sách tỉnh theo 34 đơn vị hành chính từ 01/7/2025; một số địa chỉ ghi kèm tên tỉnh cũ để dễ tra cứu.
