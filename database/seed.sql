-- =============================================================
-- Dữ liệu mẫu. Chạy SAU schema.sql.
--
-- NGUỒN VÀ LƯU Ý:
-- * Tỉnh/thành: 34 đơn vị hành chính cấp tỉnh theo Nghị quyết
--   202/2025/QH15 về sắp xếp đơn vị hành chính cấp tỉnh (hiệu lực 01/7/2025).
-- * Loại di tích: 4 loại theo Nghị định 98/2010/NĐ-CP hướng dẫn
--   Luật Di sản văn hóa.
-- * Nội dung di tích là bản TÓM TẮT NGẮN từ nguồn ghi ở cột source_url
--   (trang Danh mục Di sản thế giới của UNESCO hoặc Wikipedia tiếng Việt).
--   Việc gán loại di tích chỉ để minh họa chức năng lọc; cần đối chiếu
--   quyết định xếp hạng chính thức trước khi dùng cho mục đích khác.
-- * Không ghi giờ mở cửa, giá vé hay tọa độ vì chưa có nguồn kiểm chứng;
--   quản trị viên bổ sung qua trang quản trị.
-- * Tài khoản quản trị KHÔNG nằm trong file này; tạo bằng
--   database/create_admin.php để không lưu mật khẩu trong mã nguồn.
-- =============================================================

USE heritage_db;

INSERT INTO provinces (id, name) VALUES
(1, 'Hà Nội'), (2, 'Huế'), (3, 'Hải Phòng'), (4, 'Đà Nẵng'),
(5, 'TP. Hồ Chí Minh'), (6, 'Cần Thơ'), (7, 'Tuyên Quang'), (8, 'Cao Bằng'),
(9, 'Lai Châu'), (10, 'Lào Cai'), (11, 'Thái Nguyên'), (12, 'Điện Biên'),
(13, 'Lạng Sơn'), (14, 'Sơn La'), (15, 'Phú Thọ'), (16, 'Bắc Ninh'),
(17, 'Quảng Ninh'), (18, 'Hưng Yên'), (19, 'Ninh Bình'), (20, 'Thanh Hóa'),
(21, 'Nghệ An'), (22, 'Hà Tĩnh'), (23, 'Quảng Trị'), (24, 'Quảng Ngãi'),
(25, 'Gia Lai'), (26, 'Khánh Hòa'), (27, 'Lâm Đồng'), (28, 'Đắk Lắk'),
(29, 'Đồng Nai'), (30, 'Tây Ninh'), (31, 'Vĩnh Long'), (32, 'Đồng Tháp'),
(33, 'Cà Mau'), (34, 'An Giang');

INSERT INTO heritage_types (id, name, description) VALUES
(1, 'Di tích lịch sử', 'Công trình, địa điểm gắn với sự kiện, nhân vật lịch sử tiêu biểu.'),
(2, 'Di tích kiến trúc nghệ thuật', 'Công trình có giá trị tiêu biểu về kiến trúc, nghệ thuật.'),
(3, 'Di tích khảo cổ', 'Địa điểm khảo cổ có giá trị tiêu biểu về các giai đoạn phát triển văn hóa khảo cổ.'),
(4, 'Danh lam thắng cảnh', 'Cảnh quan thiên nhiên hoặc sự kết hợp giữa thiên nhiên với công trình kiến trúc có giá trị.');

SET @visit = 'Giờ mở cửa và giá vé có thể thay đổi theo từng thời kỳ. Vui lòng xem thông báo chính thức của ban quản lý di tích trước khi tham quan.';

INSERT INTO heritage_sites
(province_id, type_id, name, address, summary, history, significance, description, visit_info, source_url, is_featured)
VALUES
(2, 2, 'Quần thể di tích Cố đô Huế', 'Thành phố Huế',
 'Quần thể di tích gắn với kinh đô của triều Nguyễn, được UNESCO ghi danh Di sản thế giới năm 1993.',
 'Huế là kinh đô của Việt Nam dưới triều Nguyễn từ năm 1802 đến năm 1945.',
 'Năm 1993, UNESCO ghi danh Quần thể di tích Cố đô Huế vào Danh mục Di sản thế giới.',
 'Quần thể gồm hệ thống kinh thành, cung điện cùng các lăng tẩm, đền miếu phân bố dọc hai bờ sông Hương.',
 @visit, 'https://whc.unesco.org/en/list/678', 1),

(17, 4, 'Vịnh Hạ Long', 'Tỉnh Quảng Ninh',
 'Vịnh biển với hàng nghìn đảo đá vôi, được UNESCO ghi danh Di sản thiên nhiên thế giới năm 1994.',
 'UNESCO ghi danh Vịnh Hạ Long năm 1994; năm 2023 di sản được mở rộng thành "Vịnh Hạ Long – Quần đảo Cát Bà".',
 'Di sản thiên nhiên thế giới có giá trị nổi bật về cảnh quan và địa chất, địa mạo.',
 'Vịnh có rất nhiều đảo đá vôi và hang động, nằm ở vùng biển đông bắc Việt Nam.',
 @visit, 'https://whc.unesco.org/en/list/672', 1),

(4, 2, 'Phố cổ Hội An', 'Phường Hội An, thành phố Đà Nẵng (thuộc tỉnh Quảng Nam trước năm 2025)',
 'Đô thị cảng thương mại từ thế kỷ XV đến thế kỷ XIX, được UNESCO ghi danh Di sản thế giới năm 1999.',
 'Theo UNESCO, Hội An là một cảng thương mại hoạt động từ thế kỷ XV đến thế kỷ XIX.',
 'Phố cổ được UNESCO ghi danh năm 1999 như một ví dụ được bảo tồn tốt về cảng thị truyền thống ở Đông Nam Á.',
 'Các công trình kiến trúc phản ánh sự giao thoa giữa văn hóa bản địa và văn hóa nước ngoài.',
 @visit, 'https://whc.unesco.org/en/list/948', 1),

(4, 2, 'Khu đền tháp Mỹ Sơn', 'Thành phố Đà Nẵng (thuộc huyện Duy Xuyên, tỉnh Quảng Nam trước năm 2025)',
 'Quần thể đền tháp Chăm Pa được xây dựng từ thế kỷ IV đến thế kỷ XIII, UNESCO ghi danh năm 1999.',
 'Theo UNESCO, các đền tháp tại Mỹ Sơn được xây dựng trong khoảng từ thế kỷ IV đến thế kỷ XIII.',
 'Di sản thế giới (1999), minh chứng cho nền văn hóa Chăm Pa.',
 'Khu đền tháp nằm trong một thung lũng được bao quanh bởi đồi núi.',
 @visit, 'https://whc.unesco.org/en/list/949', 0),

(1, 1, 'Khu trung tâm Hoàng thành Thăng Long – Hà Nội', 'Số 19C Hoàng Diệu, Hà Nội',
 'Trung tâm quyền lực qua nhiều triều đại, được UNESCO ghi danh Di sản thế giới năm 2010.',
 'Khu di tích gắn với kinh thành Thăng Long, nơi đặt trung tâm quyền lực qua nhiều triều đại.',
 'UNESCO ghi danh Khu trung tâm Hoàng thành Thăng Long – Hà Nội vào Danh mục Di sản thế giới năm 2010.',
 'Khu di tích gồm khu khảo cổ học và các công trình kiến trúc còn lại trong khu vực Thành cổ Hà Nội.',
 @visit, 'https://whc.unesco.org/en/list/1328', 1),

(20, 2, 'Thành nhà Hồ', 'Tỉnh Thanh Hóa',
 'Tòa thành đá xây dựng năm 1397 thời Hồ Quý Ly, được UNESCO ghi danh Di sản thế giới năm 2011.',
 'Thành được xây dựng năm 1397 dưới thời Hồ Quý Ly.',
 'UNESCO ghi danh Thành nhà Hồ vào Danh mục Di sản thế giới năm 2011.',
 'Tường thành được xây bằng những khối đá lớn.',
 @visit, 'https://whc.unesco.org/en/list/1358', 0),

(1, 2, 'Văn Miếu – Quốc Tử Giám', 'Số 58 Quốc Tử Giám, Hà Nội',
 'Văn Miếu xây dựng năm 1070, Quốc Tử Giám lập năm 1076, được xem là trường đại học đầu tiên của Việt Nam.',
 'Văn Miếu được xây dựng năm 1070 dưới thời vua Lý Thánh Tông. Năm 1076, Quốc Tử Giám được lập bên cạnh.',
 'Hệ thống bia tiến sĩ tại đây được UNESCO ghi danh là Di sản tư liệu thế giới.',
 'Khu di tích gồm nhiều lớp không gian với các công trình kiến trúc truyền thống và bia tiến sĩ.',
 @visit, 'https://vi.wikipedia.org/wiki/Văn_Miếu_–_Quốc_Tử_Giám', 0),

(23, 4, 'Vườn quốc gia Phong Nha – Kẻ Bàng', 'Tỉnh Quảng Trị (thuộc tỉnh Quảng Bình trước năm 2025)',
 'Vùng núi đá vôi với hệ thống hang động, được UNESCO ghi danh Di sản thiên nhiên thế giới năm 2003.',
 'UNESCO ghi danh năm 2003 và mở rộng ranh giới di sản năm 2015.',
 'Di sản thiên nhiên thế giới có giá trị nổi bật về địa chất, địa mạo và đa dạng sinh học.',
 'Khu vực có địa hình karst với nhiều hang động.',
 @visit, 'https://whc.unesco.org/en/list/951', 1),

(19, 4, 'Quần thể danh thắng Tràng An', 'Tỉnh Ninh Bình',
 'Di sản hỗn hợp văn hóa và thiên nhiên đầu tiên của Việt Nam, được UNESCO ghi danh năm 2014.',
 'UNESCO ghi danh Quần thể danh thắng Tràng An vào Danh mục Di sản thế giới năm 2014.',
 'Là di sản hỗn hợp, được công nhận cả về giá trị văn hóa và thiên nhiên.',
 'Quần thể gồm cảnh quan núi đá vôi, thung lũng, sông nước và các di tích lịch sử, văn hóa.',
 @visit, 'https://whc.unesco.org/en/list/1438', 1),

(5, 1, 'Địa đạo Củ Chi', 'TP. Hồ Chí Minh',
 'Hệ thống đường hầm dưới lòng đất được sử dụng trong các cuộc kháng chiến chống Pháp và chống Mỹ.',
 'Hệ thống địa đạo được đào và sử dụng trong thời kỳ kháng chiến chống Pháp và chống Mỹ.',
 'Di tích tiêu biểu về các cuộc kháng chiến của nhân dân Việt Nam.',
 'Địa đạo gồm nhiều tầng đường hầm, hầm trú ẩn và công trình phục vụ sinh hoạt, chiến đấu.',
 @visit, 'https://vi.wikipedia.org/wiki/Địa_đạo_Củ_Chi', 0),

(5, 1, 'Dinh Độc Lập', 'Số 135 Nam Kỳ Khởi Nghĩa, TP. Hồ Chí Minh',
 'Công trình do kiến trúc sư Ngô Viết Thụ thiết kế, gắn với sự kiện ngày 30/4/1975.',
 'Công trình được xây dựng từ năm 1962 đến năm 1966 theo thiết kế của kiến trúc sư Ngô Viết Thụ.',
 'Ngày 30/4/1975, xe tăng Quân Giải phóng tiến vào Dinh Độc Lập, đánh dấu sự kiện thống nhất đất nước.',
 'Công trình mang phong cách kiến trúc hiện đại kết hợp yếu tố truyền thống.',
 @visit, 'https://vi.wikipedia.org/wiki/Dinh_Độc_Lập', 0),

(34, 3, 'Khu di tích khảo cổ Óc Eo – Ba Thê', 'Tỉnh An Giang',
 'Khu di tích khảo cổ gắn với văn hóa Óc Eo ở vùng đồng bằng sông Cửu Long.',
 'Khu di tích gắn với văn hóa Óc Eo, nền văn hóa khảo cổ phát triển ở Nam Bộ trong những thế kỷ đầu Công nguyên.',
 'Là địa điểm quan trọng để nghiên cứu văn hóa Óc Eo.',
 'Khu vực có nhiều di chỉ khảo cổ và hiện vật được phát hiện qua các đợt khai quật.',
 @visit, 'https://vi.wikipedia.org/wiki/Văn_hóa_Óc_Eo', 0);
