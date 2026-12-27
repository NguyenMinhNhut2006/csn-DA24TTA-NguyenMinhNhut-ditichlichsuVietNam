# Website giới thiệu di tích lịch sử và văn hóa Việt Nam

Đồ án PHP 8 + MySQL (PDO) + Bootstrap 5, chạy trên XAMPP.

- **Sinh viên thực hiện:** Nguyễn Minh Nhựt – MSSV 110124143 – Lớp DA24TTA
- **Liên hệ:** Email nguyennhut.dh2021@gmail.com – Điện thoại 0979452171
- **Giảng viên hướng dẫn:** ThS. Trầm Hoàng Nam
- Đồ án cơ sở ngành, Khoa Công nghệ Thông tin, Trường Đại học Trà Vinh, năm 2026

## Tài liệu đồ án (thư mục `thesis/` và `progress-report/`)

| Tài liệu | File |
|---|---|
| Báo cáo đồ án (.DOC) | [thesis/doc/BaoCao_DoAn_DiSanViet.docx](thesis/doc/BaoCao_DoAn_DiSanViet.docx) |
| Báo cáo đồ án (.PDF) | [thesis/pdf/BaoCao_DoAn_DiSanViet.pdf](thesis/pdf/BaoCao_DoAn_DiSanViet.pdf) |
| Slide thuyết trình | [thesis/abs/SlideThuyetTrinh_DiSanViet.pptx](thesis/abs/SlideThuyetTrinh_DiSanViet.pptx) · [.pdf](thesis/abs/SlideThuyetTrinh_DiSanViet.pdf) |
| Poster 60 × 90 cm (bản nộp) | [thesis/abs/Poster_DiSanViet_60x90.pdf](thesis/abs/Poster_DiSanViet_60x90.pdf) · [.png](thesis/abs/Poster_DiSanViet_60x90.png) |
| Poster khổ A3 | [thesis/abs/Poster_DiSanViet_A3.pdf](thesis/abs/Poster_DiSanViet_A3.pdf) · [.png](thesis/abs/Poster_DiSanViet_A3.png) |
| Báo cáo tiến độ | [progress-report/BaoCaoTienDo_DoAnCoSoNganh_2026.doc](progress-report/BaoCaoTienDo_DoAnCoSoNganh_2026.doc) |

## 1. Cài đặt với XAMPP

Các file cài đặt và dữ liệu nằm trong thư mục [`setup/`](setup/).

1. Cài XAMPP có **PHP 8.x**. Mở XAMPP Control Panel, bấm Start cho **Apache** và **MySQL**.
2. Tải repository về (nút **Code → Download ZIP** hoặc `git clone`), giải nén rồi đặt cả thư mục vào
   `C:\xampp\htdocs` với tên **`di-tich`**, tức là có `C:\xampp\htdocs\di-tich\public\index.php`.
3. Tạo cơ sở dữ liệu `heritage_db`. Mở http://localhost/phpmyadmin, tab **Import**, lần lượt import:
   1. `setup/full_setup.sql` (tạo mới CSDL, **xóa** CSDL `heritage_db` cũ nếu có),
   2. `setup/noi_dung_di_tich.sql` (nội dung di tích đã đối chiếu nguồn),
   3. `setup/anh_di_tich.sql` (gắn ảnh Wikimedia Commons có sẵn trong `public/uploads/`).

   Hoặc dùng dòng lệnh tại thư mục `C:\xampp\htdocs\di-tich`:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < setup\full_setup.sql
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 heritage_db < setup\noi_dung_di_tich.sql
   C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 heritage_db < setup\anh_di_tich.sql
   ```
   Đã có CSDL từ phiên bản cũ thì chạy `setup/upgrade.sql` thay cho bước 1 để giữ dữ liệu.
4. Thông tin kết nối MySQL nằm trong `src/db.php` (mặc định XAMPP: user `root`, mật khẩu rỗng).
5. Mở website: http://localhost/di-tich/public, trang quản trị: http://localhost/di-tich/public/quan-tri.
   Tài khoản mẫu ghi ở đầu file `setup/full_setup.sql`; hãy đổi mật khẩu sau khi cài.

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
thesis/      tài liệu đồ án: doc/ (báo cáo .docx), pdf/ (báo cáo .pdf), abs/ (slide, poster 60×90 và A3)
progress-report/  báo cáo tiến độ
setup/       file cài đặt CSDL và dữ liệu: full_setup.sql, upgrade.sql, noi_dung_di_tich.sql, anh_di_tich.sql
--- mã nguồn website ---
src/         bootstrap.php (nạp mọi thứ, câu truy vấn di tích chuẩn), db.php (kết nối PDO),
             functions.php (e(), CSRF, flash, upload ảnh...), auth.php, site_form.php, site_info.php
templates/   phần đầu/cuối trang, thẻ di tích, form di tích của trang quản trị
public/      thư mục truy cập được từ trình duyệt (đường dẫn đẹp cấu hình trong public/.htaccess)
  index.php, sites.php, detail.php, provinces.php, ...   trang công khai
  admin/                                                  trang quản trị
  assets/, uploads/
```

Mã nguồn được giữ ở thư mục gốc (`src/`, `templates/`, `public/`) thay vì gom vào một thư mục riêng,
để chỉ cần đặt cả repository vào `htdocs` là website chạy ngay, không phải sửa đường dẫn.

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
giấy phép tự do; tác giả và giấy phép của từng ảnh ghi trong `setup/anh_di_tich.sql` và hiện ngay dưới ảnh trên web.

## 6. Nhật ký cập nhật

Xem chi tiết từng thay đổi ở mục [Commits](../../commits/main) của repository.

### 21/10/2026 – Khởi tạo repository
- Tạo repository (commit `81d035f`).

### 22/10/2026 – Phiên bản đầu tiên (commit `3b0826b`)
- Trang công khai: trang chủ, danh sách di tích có tìm kiếm, lọc và phân trang, trang chi tiết di tích.
- Trang quản trị (chỉ một vai trò admin): đăng nhập, thêm/sửa/xóa di tích, quản lý ảnh, tỉnh thành, loại di tích.
- CSDL 5 bảng: `users`, `provinces`, `heritage_types`, `heritage_sites`, `heritage_images` (`schema.sql`, `seed.sql`).
- Mã nguồn chia theo `src/models`, giao diện Bootstrap 5 lưu trong thư mục `vendor`.

### 27/12/2026 – Phiên bản hoàn thiện (commit `8631da7`)
Gộp toàn bộ phần phát triển tiếp theo trên máy, gồm:

**Người dùng và cộng đồng**
- Đăng ký, đăng nhập, trang tài khoản cho thành viên (vai trò `user` bên cạnh `admin`).
- Bình luận kèm chấm sao, danh sách di tích yêu thích, đếm lượt xem mỗi di tích.
- Trang quản trị có thêm quản lý người dùng và quản lý bình luận.

**Nội dung**
- 34 tỉnh thành theo sắp xếp đơn vị hành chính từ 01/7/2025, nhóm theo miền, có trang tỉnh thành riêng.
- Nội dung di tích đối chiếu nguồn (`noi_dung_di_tich.sql`), ảnh Wikimedia Commons có ghi tác giả (`anh_di_tich.sql`).
- File cài đặt mới `full_setup.sql` và file nâng cấp `upgrade.sql` cho CSDL cũ.

**Giao diện**
- Giao diện mới mang họa tiết truyền thống (trống đồng, Khuê Văn Các, chim Lạc…), trang 404, trang giới thiệu, dòng lịch sử.
- Đường dẫn thân thiện tiếng Việt (`/di-tich`, `/tinh-thanh`, `/quan-tri`…).

**Theo góp ý của giảng viên (24/12/2026)**
- Thêm bảng xếp hạng trên trang chủ: top 5 di tích được đánh giá tốt nhất và top 5 di tích được xem nhiều nhất.
- Bảng điều khiển quản trị có thêm mục "Đánh giá tốt nhất".
- Sắp xếp theo đánh giá/lượt xem ở trang danh sách có tiêu chí phụ khi bằng điểm.

**Theo nhận xét báo cáo (27/12/2026)**
- Hàm `save_uploaded_image`: kiểm tra MIME thật bằng `getimagesize` + `finfo`, đuôi file phải khớp loại ảnh, chặn file có chèn mã `<?php`.
- Kiểm thử bảo mật thực tế: chèn `<script>` vào bình luận (hiển thị dạng chữ, không chạy), tải file `.php` đổi đuôi `.jpg` và ảnh giả có chèn mã PHP (đều bị từ chối).
- Nới rộng cột "Loại" ở trang quản lý tỉnh thành để không bị cắt chữ "Thành phố".
