-- =====================================================================
--  CSDL WEBSITE DI TÍCH LỊCH SỬ VIỆT NAM  (heritage_db)
--  Cài mới: import file này trong phpMyAdmin (sẽ XÓA và tạo lại CSDL).
--  Tài khoản quản trị mặc định:  admin / admin12345
--  Tài khoản người dùng mẫu:     nguoidung / user12345
-- =====================================================================
DROP DATABASE IF EXISTS heritage_db;
CREATE DATABASE heritage_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE heritage_db;

CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  full_name     VARCHAR(100) DEFAULT NULL,
  email         VARCHAR(150) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          VARCHAR(20)  NOT NULL DEFAULT 'user',
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE provinces (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  kind        VARCHAR(20)  NOT NULL DEFAULT 'Tỉnh',
  region      VARCHAR(50)  DEFAULT NULL,
  merged_from VARCHAR(255) DEFAULT NULL,
  sort_order  SMALLINT UNSIGNED NOT NULL DEFAULT 99,
  PRIMARY KEY (id),
  UNIQUE KEY name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE heritage_types (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  description VARCHAR(500) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE heritage_sites (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  province_id  INT UNSIGNED NOT NULL,
  type_id      INT UNSIGNED NOT NULL,
  name         VARCHAR(255) NOT NULL,
  address      VARCHAR(255) NOT NULL,
  summary      VARCHAR(500) NOT NULL,
  history      TEXT DEFAULT NULL,
  significance TEXT DEFAULT NULL,
  description  TEXT DEFAULT NULL,
  visit_info   TEXT DEFAULT NULL,
  thumbnail    VARCHAR(100) DEFAULT NULL,
  latitude     DECIMAL(9,6) DEFAULT NULL,
  longitude    DECIMAL(9,6) DEFAULT NULL,
  source_url   VARCHAR(500) DEFAULT NULL,
  is_featured  TINYINT(1) NOT NULL DEFAULT 0,
  views        INT UNSIGNED NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY fk_sites_province (province_id),
  KEY fk_sites_type (type_id),
  CONSTRAINT fk_sites_province FOREIGN KEY (province_id) REFERENCES provinces (id) ON UPDATE CASCADE,
  CONSTRAINT fk_sites_type FOREIGN KEY (type_id) REFERENCES heritage_types (id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE heritage_images (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  site_id    INT UNSIGNED NOT NULL,
  filename   VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY fk_images_site (site_id),
  CONSTRAINT fk_images_site FOREIGN KEY (site_id) REFERENCES heritage_sites (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE favorites (
  user_id    INT UNSIGNED NOT NULL,
  site_id    INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, site_id),
  KEY fk_fav_site (site_id),
  CONSTRAINT fk_fav_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_fav_site FOREIGN KEY (site_id) REFERENCES heritage_sites (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE comments (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  site_id    INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  rating     TINYINT UNSIGNED DEFAULT NULL,
  content    TEXT NOT NULL,
  is_hidden  TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY fk_cmt_site (site_id),
  KEY fk_cmt_user (user_id),
  CONSTRAINT fk_cmt_site FOREIGN KEY (site_id) REFERENCES heritage_sites (id) ON DELETE CASCADE,
  CONSTRAINT fk_cmt_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Dữ liệu gốc
-- ---------------------------------------------------------------------
INSERT INTO users (username, full_name, password_hash, role) VALUES
('admin', 'Quản trị viên', '$2y$10$9XIZSo5WldOjJDLWmMgi2.BS4G0e7MImIFUsYYBNdj6Ya1fk6zncG', 'admin');

INSERT INTO provinces (id, name) VALUES
(1, 'Trà Vinh'), (2, 'Hà Nội'), (3, 'Thừa Thiên Huế'), (4, 'TP. Hồ Chí Minh');

INSERT INTO heritage_types (id, name, description) VALUES
(1, 'Di tích lịch sử cách mạng', 'Gắn liền với các sự kiện lịch sử, đấu tranh bảo vệ Tổ quốc'),
(2, 'Kiến trúc nghệ thuật', 'Công trình chùa chiền, đình đền, kiến trúc cổ đặc sắc'),
(3, 'Danh lam thắng cảnh', 'Cảnh quan thiên nhiên kết hợp giá trị văn hóa lịch sử');

INSERT INTO heritage_sites (id, province_id, type_id, name, address, summary, history, description, visit_info, is_featured) VALUES
(1, 1, 3, 'Danh thắng Ao Bà Om', 'Khóm 3, Phường 8, TP. Trà Vinh, Tỉnh Trà Vinh',
 'Thắng cảnh cấp Quốc gia nổi tiếng với mặt nước phẳng lặng và hàng trăm cây sao, dầu cổ thụ bộ rễ kỳ vĩ.',
 'Theo truyền thuyết Khmer, ao được đào trong cuộc thi tài giữa phái nam và phái nữ dưới sự chỉ huy của bà Om.',
 'Ao Bà Om có hình chữ nhật, rộng khoảng 300m, dài 500m, bao quanh bởi gò cát tự nhiên và rừng cây cổ thụ hàng trăm năm tuổi.',
 'Mở cửa tự do cả ngày. Rất nhộn nhịp vào dịp lễ hội Ok Om Bok.', 1),
(2, 1, 2, 'Chùa Âng (Angkorajaborey)', 'Khóm 4, Phường 8, TP. Trà Vinh, Tỉnh Trà Vinh',
 'Ngôi chùa Khmer cổ kính có niên đại hơn 1.000 năm, nằm ngay cạnh danh thắng Ao Bà Om.',
 'Được xây dựng từ thế kỷ thứ X, chùa là trung tâm văn hóa tâm linh lớn của đồng bào dân tộc Khmer tại Trà Vinh.',
 'Kiến trúc chùa mang đậm nghệ thuật Phật giáo Nam tông Khmer với mái chánh điện vút cong hình đầu rồng và các họa tiết chạm khắc tinh xảo.',
 'Giờ mở cửa: 06:00 - 18:00. Lưu ý mặc trang phục lịch sự khi vào viếng Phật.', 1),
(3, 1, 1, 'Đền thờ Chủ tịch Hồ Chí Minh', 'Ấp Vĩnh Hội, Xã Long Đức, TP. Trà Vinh, Tỉnh Trà Vinh',
 'Công trình lịch sử biểu tượng cho tấm lòng sắc son của quân và dân Trà Vinh đối với Bác Hồ.',
 'Khởi công xây dựng ngày 10/3/1970 trong khói lửa chiến tranh ác liệt, hoàn thành ngày 26/1/1971.',
 'Khu di tích gồm ngôi đền thờ chính, nhà trưng bày thân thế sự nghiệp Bác Hồ và mô hình nhà sàn Bác Hồ theo tỷ lệ 97%.',
 'Giờ mở cửa: 07:30 - 17:00 hàng ngày. Miễn phí vé tham quan.', 1);

-- ---------------------------------------------------------------------
-- Dữ liệu mẫu bổ sung (không trùng nếu chạy lại)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO provinces (name) VALUES
('Phú Thọ'), ('Thanh Hóa'), ('Điện Biên'), ('Quảng Ninh'), ('Ninh Bình'), ('Quảng Trị');

INSERT IGNORE INTO heritage_types (name, description) VALUES
('Di tích lịch sử', 'Nơi ghi dấu sự kiện, nhân vật và các triều đại trong tiến trình dựng nước, giữ nước'),
('Di tích khảo cổ học', 'Di chỉ, địa điểm lưu giữ dấu tích văn hóa vật chất của người xưa');

INSERT IGNORE INTO users (username, full_name, email, password_hash, role) VALUES
('nguoidung', 'Nguyễn Văn An', 'nguoidung@example.com', '$2y$10$YogYFBajC5wZu5ipI2yNc.uoecPXReOobqQ9Bufu.9Vw0.GvZYYBm', 'user');

-- Mỗi di tích: chỉ thêm khi chưa có tên trùng
INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Văn Miếu – Quốc Tử Giám', '58 Quốc Tử Giám, phường Văn Miếu – Quốc Tử Giám, Hà Nội',
 'Trường đại học đầu tiên của Việt Nam, nơi lưu giữ 82 tấm bia đề danh tiến sĩ các khoa thi thời Lê – Mạc.',
 'Văn Miếu được vua Lý Thánh Tông cho xây dựng năm 1070 để thờ Khổng Tử và các bậc tiên hiền. Năm 1076, vua Lý Nhân Tông lập Quốc Tử Giám bên cạnh, ban đầu dành cho con em hoàng tộc, về sau mở rộng cho con nhà thường dân học giỏi. Từ năm 1484, triều Lê bắt đầu dựng bia ghi tên người đỗ tiến sĩ.',
 '82 tấm bia tiến sĩ được UNESCO công nhận là Di sản tư liệu thế giới năm 2010. Văn Miếu là biểu tượng của truyền thống hiếu học và tôn sư trọng đạo của dân tộc.',
 'Quần thể kiến trúc được chia làm năm lớp không gian, lần lượt qua Văn Miếu Môn, Đại Trung Môn, Khuê Văn Các, sân Thiên Quang Tỉnh có giếng vuông, khu Đại Thành và khu Thái Học. Khuê Văn Các ngày nay là biểu tượng của Thủ đô Hà Nội.',
 'Mở cửa hằng ngày, thường từ 8:00 đến 17:00. Vào dịp trước kỳ thi, nhiều sĩ tử đến cầu may. Giá vé có thể thay đổi, nên xem thông báo của ban quản lý trước khi đi.',
 21.028300, 105.835500, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Hà Nội' AND t.name = 'Kiến trúc nghệ thuật'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Văn Miếu – Quốc Tử Giám');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Hoàng thành Thăng Long', '19C Hoàng Diệu, quận Ba Đình, Hà Nội',
 'Trung tâm quyền lực của các vương triều Đại Việt suốt hơn mười thế kỷ, Di sản Văn hóa thế giới từ năm 2010.',
 'Năm 1010, vua Lý Thái Tổ ban Chiếu dời đô từ Hoa Lư ra thành Đại La và đổi tên là Thăng Long. Từ đó, nơi đây liên tục là kinh đô qua các triều Lý, Trần, Lê và là trị sở của nhiều thời kỳ về sau.',
 'Khu trung tâm Hoàng thành Thăng Long được UNESCO ghi danh năm 2010, đúng dịp kỷ niệm 1000 năm Thăng Long – Hà Nội. Các lớp khảo cổ chồng xếp lên nhau phản ánh sự tiếp nối liên tục của lịch sử.',
 'Khu di tích gồm Đoan Môn, nền điện Kính Thiên với bậc rồng đá thời Lê sơ, Hậu Lâu, Bắc Môn, khu khảo cổ 18 Hoàng Diệu và nhà hầm chỉ huy trong kháng chiến chống Mỹ.',
 'Thường mở cửa từ 8:00 đến 17:00, nghỉ thứ Hai. Nên dành ít nhất nửa ngày để tham quan cả khu khảo cổ.',
 21.035000, 105.840000, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Hà Nội' AND t.name = 'Di tích lịch sử'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Hoàng thành Thăng Long');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Khu di tích lịch sử Đền Hùng', 'Núi Nghĩa Lĩnh, tỉnh Phú Thọ',
 'Nơi thờ các Vua Hùng, những người có công dựng nước Văn Lang, cội nguồn tâm linh của người Việt.',
 'Theo truyền thuyết, các Vua Hùng đóng đô ở vùng đất Phong Châu và lập nên nhà nước Văn Lang. Hệ thống đền trên núi Nghĩa Lĩnh được nhiều triều đại trùng tu, tôn tạo qua các thế kỷ.',
 'Tín ngưỡng thờ cúng Hùng Vương ở Phú Thọ được UNESCO ghi danh là Di sản văn hóa phi vật thể đại diện của nhân loại năm 2012. Ngày Giỗ Tổ mùng 10 tháng 3 âm lịch là ngày lễ lớn của cả nước.',
 'Quần thể gồm Đền Hạ, chùa Thiên Quang, Đền Trung, Đền Thượng, lăng Vua Hùng và Đền Giếng. Đường lên đền đi qua những bậc đá giữa rừng cây cổ thụ.',
 'Mở cửa quanh năm. Dịp Giỗ Tổ rất đông người, nên đi sớm và chuẩn bị giày dễ leo bậc.',
 21.370000, 105.322000, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Phú Thọ' AND t.name = 'Di tích lịch sử'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Khu di tích lịch sử Đền Hùng');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Quần thể di tích Cố đô Huế', 'Bờ bắc sông Hương, thành phố Huế',
 'Kinh đô của triều Nguyễn (1802–1945), Di sản Văn hóa thế giới đầu tiên của Việt Nam.',
 'Năm 1802, vua Gia Long thống nhất đất nước và chọn Phú Xuân làm kinh đô. Kinh thành được xây dựng từ năm 1805 và hoàn thiện dưới thời vua Minh Mạng.',
 'Quần thể di tích Cố đô Huế được UNESCO công nhận là Di sản Văn hóa thế giới năm 1993. Nhã nhạc cung đình Huế cũng là Di sản văn hóa phi vật thể của nhân loại.',
 'Quần thể gồm Kinh thành, Hoàng thành, Tử Cấm Thành, hệ thống lăng tẩm của các vua Nguyễn, Đàn Nam Giao, chùa Thiên Mụ và nhiều công trình dọc sông Hương.',
 'Đại Nội thường mở cửa từ sáng đến chiều, có chương trình tham quan đêm vào một số dịp. Nên mua vé liên tuyến nếu đi cả lăng tẩm.',
 16.469800, 107.578600, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Thừa Thiên Huế' AND t.name = 'Kiến trúc nghệ thuật'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Quần thể di tích Cố đô Huế');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Di chỉ khảo cổ Đông Sơn', 'Làng Đông Sơn, bờ nam sông Mã, tỉnh Thanh Hóa',
 'Nơi phát hiện và đặt tên cho nền văn hóa Đông Sơn, cái nôi của trống đồng và nhà nước Văn Lang – Âu Lạc.',
 'Năm 1924, những hiện vật bằng đồng đầu tiên được tìm thấy tại làng Đông Sơn bên bờ sông Mã. Các cuộc khai quật sau đó phát hiện nhiều mộ táng, công cụ, vũ khí và đồ trang sức bằng đồng.',
 'Văn hóa Đông Sơn phát triển rực rỡ trong khoảng nửa cuối thiên niên kỷ thứ nhất trước Công nguyên. Trống đồng Đông Sơn với hình mặt trời, chim Lạc, người hóa trang lông chim và thuyền chiến là biểu tượng của văn minh Việt cổ.',
 'Hiện vật tiêu biểu gồm trống đồng, thạp đồng, rìu xéo, mũi giáo, dao găm có chuôi hình người. Nhiều hiện vật đang được trưng bày tại Bảo tàng tỉnh Thanh Hóa và Bảo tàng Lịch sử quốc gia.',
 'Nên kết hợp tham quan Bảo tàng tỉnh Thanh Hóa để xem trực tiếp các hiện vật Đông Sơn.',
 19.815000, 105.800000, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Thanh Hóa' AND t.name = 'Di tích khảo cổ học'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Di chỉ khảo cổ Đông Sơn');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Thành nhà Hồ', 'Huyện Vĩnh Lộc, tỉnh Thanh Hóa',
 'Tòa thành đá độc đáo do Hồ Quý Ly cho xây năm 1397, Di sản Văn hóa thế giới năm 2011.',
 'Năm 1397, Hồ Quý Ly cho xây dựng thành Tây Đô và dời kinh đô từ Thăng Long về đây. Năm 1400, ông lên ngôi lập ra nhà Hồ. Thành được hoàn thành trong thời gian rất ngắn.',
 'Thành nhà Hồ là minh chứng cho kỹ thuật xây dựng bằng đá khối lớn đạt trình độ cao ở Đông Nam Á cuối thế kỷ XIV. UNESCO ghi danh di sản này năm 2011.',
 'Thành có mặt bằng gần vuông, tường được xếp từ những khối đá lớn ghép khít mà không dùng vữa. Bốn cổng thành theo bốn hướng, cổng Nam là cổng chính với ba vòm cuốn.',
 'Mở cửa hằng ngày. Khu vực rộng và nắng, nên mang nón và nước uống.',
 20.079000, 105.605000, 0
FROM provinces p, heritage_types t
WHERE p.name = 'Thanh Hóa' AND t.name = 'Di tích lịch sử'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Thành nhà Hồ');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Di tích lịch sử Chiến trường Điện Biên Phủ', 'Lòng chảo Mường Thanh, tỉnh Điện Biên',
 'Nơi diễn ra chiến dịch "lừng lẫy năm châu, chấn động địa cầu" kết thúc ngày 7/5/1954.',
 'Chiến dịch Điện Biên Phủ do Đại tướng Võ Nguyên Giáp chỉ huy, kéo dài 56 ngày đêm từ 13/3 đến 7/5/1954. Thắng lợi buộc Pháp ký Hiệp định Genève, chấm dứt chiến tranh ở Đông Dương.',
 'Chiến thắng Điện Biên Phủ khép lại cuộc kháng chiến chống thực dân Pháp và cổ vũ phong trào giải phóng dân tộc trên thế giới.',
 'Cụm di tích gồm đồi A1, hầm chỉ huy của tướng De Castries, Sở chỉ huy chiến dịch ở Mường Phăng, nghĩa trang liệt sĩ và Bảo tàng Chiến thắng lịch sử Điện Biên Phủ.',
 'Bảo tàng và các điểm di tích mở cửa hằng ngày. Nên đi xe để di chuyển giữa các điểm cách xa nhau.',
 21.383000, 103.020000, 1
FROM provinces p, heritage_types t
WHERE p.name = 'Điện Biên' AND t.name = 'Di tích lịch sử cách mạng'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Di tích lịch sử Chiến trường Điện Biên Phủ');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Địa đạo Củ Chi', 'Xã Phú Mỹ Hưng, huyện Củ Chi, TP. Hồ Chí Minh',
 'Hệ thống đường hầm dài hàng trăm cây số, căn cứ kháng chiến kiên cường ở cửa ngõ Sài Gòn.',
 'Địa đạo bắt đầu được đào từ thời kháng chiến chống Pháp và mở rộng mạnh trong kháng chiến chống Mỹ. Quân và dân Củ Chi đã bám trụ, chiến đấu ngay dưới lòng đất.',
 'Địa đạo Củ Chi là biểu tượng của ý chí kiên cường và sức sáng tạo của chiến tranh nhân dân, được xếp hạng Di tích quốc gia đặc biệt.',
 'Địa đạo có nhiều tầng, gồm hầm ở, bếp Hoàng Cầm, giếng nước, hầm chỉ huy, hầm cứu thương và các lỗ thông hơi ngụy trang. Hai khu tham quan chính là Bến Dược và Bến Đình.',
 'Mở cửa hằng ngày. Một số đoạn hầm rất hẹp, không phù hợp với người sợ không gian kín.',
 11.143000, 106.463000, 0
FROM provinces p, heritage_types t
WHERE p.name = 'TP. Hồ Chí Minh' AND t.name = 'Di tích lịch sử cách mạng'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Địa đạo Củ Chi');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Vịnh Hạ Long', 'Thành phố Hạ Long, tỉnh Quảng Ninh',
 'Kỳ quan với gần hai nghìn hòn đảo đá vôi nhô lên giữa biển xanh, Di sản thiên nhiên thế giới.',
 'Theo truyền thuyết, Ngọc Hoàng sai rồng mẹ dẫn đàn rồng con xuống giúp người Việt đánh giặc. Rồng nhả ngọc thành muôn đảo đá ngăn thuyền giặc, rồi ở lại hạ giới, nơi rồng đáp xuống gọi là Hạ Long.',
 'Vịnh Hạ Long được UNESCO công nhận là Di sản thiên nhiên thế giới năm 1994 về giá trị thẩm mỹ và năm 2000 về giá trị địa chất, địa mạo.',
 'Vịnh có nhiều hang động đẹp như hang Sửng Sốt, động Thiên Cung, hang Đầu Gỗ, cùng các làng chài nổi và bãi tắm trên đảo Ti Tốp.',
 'Có tour tàu trong ngày hoặc ngủ đêm trên vịnh. Thời tiết đẹp nhất thường từ tháng 4 đến tháng 10.',
 20.910100, 107.183900, 0
FROM provinces p, heritage_types t
WHERE p.name = 'Quảng Ninh' AND t.name = 'Danh lam thắng cảnh'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Vịnh Hạ Long');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Quần thể danh thắng Tràng An', 'Tỉnh Ninh Bình',
 'Non nước hữu tình gắn với cố đô Hoa Lư, di sản hỗn hợp văn hóa và thiên nhiên đầu tiên của Việt Nam.',
 'Năm 968, Đinh Bộ Lĩnh dẹp loạn mười hai sứ quân, lên ngôi Hoàng đế, đặt quốc hiệu Đại Cồ Việt và đóng đô ở Hoa Lư. Kinh đô Hoa Lư tồn tại qua ba triều Đinh, Tiền Lê và đầu nhà Lý.',
 'Quần thể danh thắng Tràng An được UNESCO ghi danh là Di sản văn hóa và thiên nhiên thế giới năm 2014.',
 'Du khách đi thuyền xuyên qua các hang động xuyên thủy giữa những dãy núi đá vôi, ghé thăm đền vua Đinh, đền vua Lê và các phủ, đền cổ ven sông.',
 'Tour thuyền thường kéo dài 2 đến 3 tiếng. Mùa lúa chín ở Tam Cốc khoảng cuối tháng 5 đầu tháng 6 rất đẹp.',
 20.255000, 105.897000, 0
FROM provinces p, heritage_types t
WHERE p.name = 'Ninh Bình' AND t.name = 'Danh lam thắng cảnh'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Quần thể danh thắng Tràng An');

INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance, description, visit_info, latitude, longitude, is_featured)
SELECT p.id, t.id, 'Thành cổ Quảng Trị', 'Thị xã Quảng Trị, tỉnh Quảng Trị',
 'Nơi diễn ra 81 ngày đêm chiến đấu ác liệt mùa hè năm 1972, đất thiêng của lòng yêu nước.',
 'Thành được xây dựng dưới triều Nguyễn, ban đầu bằng đất rồi được xây lại bằng gạch. Năm 1972, quân giải phóng đã chiến đấu bảo vệ thành suốt 81 ngày đêm trước hỏa lực khốc liệt.',
 'Thành cổ Quảng Trị là biểu tượng của sự hy sinh anh dũng, được xếp hạng Di tích quốc gia đặc biệt.',
 'Ngày nay trong thành là công viên tưởng niệm với đài tưởng niệm trung tâm, bảo tàng và những dấu tích tường thành, hào nước còn lại. Dòng Thạch Hãn gần đó là nơi người dân thả hoa đăng tưởng nhớ liệt sĩ.',
 'Mở cửa hằng ngày. Lễ thả hoa đăng trên sông Thạch Hãn thường diễn ra dịp 27/7.',
 16.752000, 107.188000, 0
FROM provinces p, heritage_types t
WHERE p.name = 'Quảng Trị' AND t.name = 'Di tích lịch sử cách mạng'
  AND NOT EXISTS (SELECT 1 FROM heritage_sites WHERE name = 'Thành cổ Quảng Trị');

-- Bổ sung tọa độ cho các di tích Trà Vinh ban đầu (nếu còn trống)
UPDATE heritage_sites SET latitude = 9.920000, longitude = 106.316000 WHERE name = 'Danh thắng Ao Bà Om' AND latitude IS NULL;
UPDATE heritage_sites SET latitude = 9.921000, longitude = 106.318000 WHERE name = 'Chùa Âng (Angkorajaborey)' AND latitude IS NULL;

-- Một vài bình luận mẫu
INSERT INTO comments (site_id, user_id, rating, content)
SELECT s.id, u.id, 5, 'Không gian rất trang nghiêm, đọc bia tiến sĩ mới thấy truyền thống hiếu học của ông cha mình.'
FROM heritage_sites s, users u
WHERE s.name = 'Văn Miếu – Quốc Tử Giám' AND u.username = 'nguoidung'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.site_id = s.id AND c.user_id = u.id);

INSERT INTO comments (site_id, user_id, rating, content)
SELECT s.id, u.id, 5, 'Lên đến Đền Thượng gió mát, nhìn xuống cả vùng trung du. Rất đáng để đưa con cháu đi một lần.'
FROM heritage_sites s, users u
WHERE s.name = 'Khu di tích lịch sử Đền Hùng' AND u.username = 'nguoidung'
  AND NOT EXISTS (SELECT 1 FROM comments c WHERE c.site_id = s.id AND c.user_id = u.id);

-- ---------------------------------------------------------------------
-- 34 ĐƠN VỊ HÀNH CHÍNH CẤP TỈNH (áp dụng từ 01/7/2025)
-- 6 thành phố trực thuộc Trung ương + 28 tỉnh
-- ---------------------------------------------------------------------
INSERT INTO provinces (name, kind, region, merged_from, sort_order) VALUES
-- Miền Bắc
('Hà Nội',          'Thành phố', 'Miền Bắc', NULL, 1),
('Hải Phòng',       'Thành phố', 'Miền Bắc', 'Hải Phòng, Hải Dương', 2),
('Cao Bằng',        'Tỉnh', 'Miền Bắc', NULL, 3),
('Lạng Sơn',        'Tỉnh', 'Miền Bắc', NULL, 4),
('Lai Châu',        'Tỉnh', 'Miền Bắc', NULL, 5),
('Điện Biên',       'Tỉnh', 'Miền Bắc', NULL, 6),
('Sơn La',          'Tỉnh', 'Miền Bắc', NULL, 7),
('Quảng Ninh',      'Tỉnh', 'Miền Bắc', NULL, 8),
('Tuyên Quang',     'Tỉnh', 'Miền Bắc', 'Tuyên Quang, Hà Giang', 9),
('Lào Cai',         'Tỉnh', 'Miền Bắc', 'Lào Cai, Yên Bái', 10),
('Thái Nguyên',     'Tỉnh', 'Miền Bắc', 'Thái Nguyên, Bắc Kạn', 11),
('Phú Thọ',         'Tỉnh', 'Miền Bắc', 'Phú Thọ, Vĩnh Phúc, Hòa Bình', 12),
('Bắc Ninh',        'Tỉnh', 'Miền Bắc', 'Bắc Ninh, Bắc Giang', 13),
('Hưng Yên',        'Tỉnh', 'Miền Bắc', 'Hưng Yên, Thái Bình', 14),
('Ninh Bình',       'Tỉnh', 'Miền Bắc', 'Ninh Bình, Hà Nam, Nam Định', 15),
-- Miền Trung – Tây Nguyên
('Thanh Hóa',       'Tỉnh', 'Miền Trung – Tây Nguyên', NULL, 16),
('Nghệ An',         'Tỉnh', 'Miền Trung – Tây Nguyên', NULL, 17),
('Hà Tĩnh',         'Tỉnh', 'Miền Trung – Tây Nguyên', NULL, 18),
('Quảng Trị',       'Tỉnh', 'Miền Trung – Tây Nguyên', 'Quảng Trị, Quảng Bình', 19),
('Huế',             'Thành phố', 'Miền Trung – Tây Nguyên', NULL, 20),
('Đà Nẵng',         'Thành phố', 'Miền Trung – Tây Nguyên', 'Đà Nẵng, Quảng Nam', 21),
('Quảng Ngãi',      'Tỉnh', 'Miền Trung – Tây Nguyên', 'Quảng Ngãi, Kon Tum', 22),
('Gia Lai',         'Tỉnh', 'Miền Trung – Tây Nguyên', 'Gia Lai, Bình Định', 23),
('Đắk Lắk',         'Tỉnh', 'Miền Trung – Tây Nguyên', 'Đắk Lắk, Phú Yên', 24),
('Khánh Hòa',       'Tỉnh', 'Miền Trung – Tây Nguyên', 'Khánh Hòa, Ninh Thuận', 25),
('Lâm Đồng',        'Tỉnh', 'Miền Trung – Tây Nguyên', 'Lâm Đồng, Đắk Nông, Bình Thuận', 26),
-- Miền Nam
('TP. Hồ Chí Minh', 'Thành phố', 'Miền Nam', 'TP. Hồ Chí Minh, Bình Dương, Bà Rịa – Vũng Tàu', 27),
('Đồng Nai',        'Tỉnh', 'Miền Nam', 'Đồng Nai, Bình Phước', 28),
('Tây Ninh',        'Tỉnh', 'Miền Nam', 'Tây Ninh, Long An', 29),
('Cần Thơ',         'Thành phố', 'Miền Nam', 'Cần Thơ, Sóc Trăng, Hậu Giang', 30),
('Vĩnh Long',       'Tỉnh', 'Miền Nam', 'Vĩnh Long, Bến Tre, Trà Vinh', 31),
('Đồng Tháp',       'Tỉnh', 'Miền Nam', 'Đồng Tháp, Tiền Giang', 32),
('An Giang',        'Tỉnh', 'Miền Nam', 'An Giang, Kiên Giang', 33),
('Cà Mau',          'Tỉnh', 'Miền Nam', 'Cà Mau, Bạc Liêu', 34)
ON DUPLICATE KEY UPDATE kind = VALUES(kind), region = VALUES(region),
  merged_from = VALUES(merged_from), sort_order = VALUES(sort_order);

-- Bảng đối chiếu 63 tỉnh cũ -> 34 tỉnh mới (dùng để chuyển dữ liệu cũ)
CREATE TEMPORARY TABLE IF NOT EXISTS province_map (old_name VARCHAR(100) PRIMARY KEY, new_name VARCHAR(100)) DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO province_map VALUES
('Hải Dương','Hải Phòng'),('Hà Giang','Tuyên Quang'),('Yên Bái','Lào Cai'),('Bắc Kạn','Thái Nguyên'),
('Vĩnh Phúc','Phú Thọ'),('Hòa Bình','Phú Thọ'),('Bắc Giang','Bắc Ninh'),('Thái Bình','Hưng Yên'),
('Hà Nam','Ninh Bình'),('Nam Định','Ninh Bình'),('Quảng Bình','Quảng Trị'),('Thừa Thiên Huế','Huế'),
('Thừa Thiên - Huế','Huế'),('Quảng Nam','Đà Nẵng'),('Kon Tum','Quảng Ngãi'),('Bình Định','Gia Lai'),
('Phú Yên','Đắk Lắk'),('Ninh Thuận','Khánh Hòa'),('Đắk Nông','Lâm Đồng'),('Bình Thuận','Lâm Đồng'),
('Bình Dương','TP. Hồ Chí Minh'),('Bà Rịa - Vũng Tàu','TP. Hồ Chí Minh'),('Bà Rịa – Vũng Tàu','TP. Hồ Chí Minh'),
('Hồ Chí Minh','TP. Hồ Chí Minh'),('TP Hồ Chí Minh','TP. Hồ Chí Minh'),('Thành phố Hồ Chí Minh','TP. Hồ Chí Minh'),
('Bình Phước','Đồng Nai'),('Long An','Tây Ninh'),('Sóc Trăng','Cần Thơ'),('Hậu Giang','Cần Thơ'),
('Bến Tre','Vĩnh Long'),('Trà Vinh','Vĩnh Long'),('Tiền Giang','Đồng Tháp'),('Kiên Giang','An Giang'),
('Bạc Liêu','Cà Mau');

-- Chuyển di tích từ tỉnh cũ sang tỉnh mới, rồi xóa tỉnh cũ
UPDATE heritage_sites s
  JOIN provinces o ON o.id = s.province_id
  JOIN province_map m ON m.old_name = o.name
  JOIN provinces n ON n.name = m.new_name
SET s.province_id = n.id;
DELETE o FROM provinces o JOIN province_map m ON m.old_name = o.name;
DROP TEMPORARY TABLE IF EXISTS province_map;

-- Ghi chú địa chỉ cũ của các di tích Trà Vinh
UPDATE heritage_sites SET address = REPLACE(address, 'Tỉnh Trà Vinh', 'tỉnh Trà Vinh cũ (nay thuộc tỉnh Vĩnh Long)')
WHERE address LIKE '%Tỉnh Trà Vinh' COLLATE utf8mb4_bin;


-- =====================================================================
--  NỘI DUNG DI TÍCH ĐÃ ĐỐI CHIẾU NGUỒN (cập nhật 12/2026)
--  - Địa chỉ ghi theo đơn vị hành chính sau ngày 01/7/2025 (không còn cấp huyện).
--  - Thông tin đối chiếu với Wikipedia tiếng Việt, cổng thông tin địa phương
--    và báo chí chính thống; nguồn chính lưu ở cột source_url.
--  - Ảnh lấy từ Wikimedia Commons (giấy phép tự do), ghi rõ tác giả.
--  Chạy được nhiều lần (idempotent).
-- =====================================================================
SET NAMES utf8mb4;

ALTER TABLE heritage_sites
  ADD COLUMN IF NOT EXISTS thumbnail_credit     VARCHAR(255) NULL AFTER thumbnail,
  ADD COLUMN IF NOT EXISTS thumbnail_credit_url VARCHAR(255) NULL AFTER thumbnail_credit;

ALTER TABLE heritage_images
  ADD COLUMN IF NOT EXISTS caption    VARCHAR(255) NULL AFTER filename,
  ADD COLUMN IF NOT EXISTS credit     VARCHAR(255) NULL AFTER caption,
  ADD COLUMN IF NOT EXISTS credit_url VARCHAR(255) NULL AFTER credit;

-- 1. Ao Bà Om -----------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Quốc lộ 53, phường Nguyệt Hóa, tỉnh Vĩnh Long (trước 01/7/2025 thuộc tỉnh Trà Vinh, cách trung tâm thành phố Trà Vinh cũ khoảng 5–7 km)',
  summary = 'Ao nước ngọt gắn với truyền thuyết của người Khmer, bao quanh là rừng sao, dầu cổ thụ có bộ rễ nổi kỳ lạ; di tích cấp quốc gia loại danh lam thắng cảnh từ năm 1994.',
  history = 'Theo truyền thuyết, để có nước ngọt dùng trong mùa khô, dân làng người Khmer tổ chức cuộc thi đào ao giữa hai nhóm nam và nữ, bên thua phải đi cưới hỏi bên thắng. Nhóm nữ do bà Om dẫn đầu đã dùng mưu: khi đào gần xong, họ thả đèn lồng ở phía đông khiến nhóm nam tưởng sao Mai đã mọc nên nghỉ sớm. Nhóm nữ thắng cuộc và ao được đặt theo tên bà Om; ao của nhóm nam nay vẫn còn dấu tích nhưng đã cạn nước. Ngày 20/7/1994, Bộ Văn hóa – Thông tin công nhận Ao Bà Om là di tích cấp quốc gia loại danh lam thắng cảnh (Quyết định số 921-QĐ/BT).',
  significance = 'Ao Bà Om là không gian văn hóa tiêu biểu của đồng bào Khmer Nam Bộ. Cùng với chùa Âng và Bảo tàng Văn hóa dân tộc Khmer ở ngay bên cạnh, nơi đây tạo thành cụm điểm tham quan văn hóa – tâm linh quan trọng nhất của vùng đất Trà Vinh xưa.',
  description = 'Ao có hình gần vuông nên còn được gọi là Ao Vuông, dài khoảng 500 m, rộng khoảng 300 m. Mặt nước trong và phẳng lặng, mùa nước có sen, súng. Quanh ao là những gò cát cao thấp với hàng cây sao, cây dầu hàng trăm năm tuổi; nhiều gốc cây có bộ rễ trồi lên mặt đất thành những hình thù lạ mắt.',
  visit_info = 'Khu thắng cảnh mở cửa hằng ngày, thích hợp đi dạo vào sáng sớm hoặc chiều mát. Dịp lễ Ok Om Bok (rằm tháng 10 âm lịch) là lúc khu vực Ao Bà Om và chùa Âng đông vui nhất trong năm.',
  latitude = 9.917667, longitude = 106.304031,
  source_url = 'https://vi.wikipedia.org/wiki/Ao_B%C3%A0_Om'
WHERE name = 'Danh thắng Ao Bà Om';

-- 2. Chùa Âng -----------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Quốc lộ 53, phường Nguyệt Hóa, tỉnh Vĩnh Long (trong khuôn viên thắng cảnh Ao Bà Om; trước 01/7/2025 thuộc tỉnh Trà Vinh)',
  summary = 'Một trong những ngôi chùa Khmer cổ và tiêu biểu nhất vùng Trà Vinh xưa, nằm trong khuôn viên thắng cảnh Ao Bà Om; di tích kiến trúc nghệ thuật cấp quốc gia từ năm 1994.',
  history = 'Chùa Âng có tên Khmer là Angkorajaborey. Theo bảng giới thiệu di tích tại chùa, chùa có từ năm 990. Năm 1695, chính điện được dựng lại bằng tre lá; năm 1842, chùa được xây lại bằng gỗ quý với 60 cây cột, lợp ngói, tường xây, về sau còn được trùng tu nhiều lần. Ngày 20/7/1994, Bộ Văn hóa – Thông tin công nhận chùa Âng là di tích cấp quốc gia (Quyết định số 921-QĐ/BT).',
  significance = 'Chùa Âng là một trong những ngôi chùa tiêu biểu trong hệ thống chùa Khmer của vùng Trà Vinh xưa. Như nhiều chùa Phật giáo Nam tông Khmer khác, chùa vừa là nơi tu học của sư sãi và thanh niên Khmer, vừa là trung tâm sinh hoạt văn hóa của cộng đồng. Lễ hội Ok Om Bok (rằm tháng 10 âm lịch) là lễ lớn nhất trong năm của chùa.',
  description = 'Chùa nằm trong khuôn viên khoảng 4 ha, có hào nước bao quanh. Cổng chùa có ba ngọn tháp. Chánh điện quay về hướng đông, đặt trên nền cao 2 m, mái ba cấp trang trí hình rắn thần Naga; trên đầu cột có tượng vũ nữ và tượng người đầu chim (Krud) đỡ mái. Bên trong chánh điện chỉ thờ Phật Thích Ca, tượng chính cao 2,1 m; vách và trần có tranh vẽ về cuộc đời Đức Phật từ đản sinh, xuất gia, đắc đạo đến nhập niết bàn.',
  visit_info = 'Khi vào chánh điện, du khách nên mặc trang phục kín đáo, cởi giày dép và giữ yên lặng. Đối diện chùa là Bảo tàng Văn hóa dân tộc Khmer, có thể kết hợp tham quan cùng Ao Bà Om.',
  latitude = 9.915955, longitude = 106.303464,
  source_url = 'https://vi.wikipedia.org/wiki/Ch%C3%B9a_%C3%82ng'
WHERE name = 'Chùa Âng (Angkorajaborey)';

-- 3. Đền thờ Chủ tịch Hồ Chí Minh (Long Đức) ---------------------------
UPDATE heritage_sites SET
  address = 'Khóm Vĩnh Hội, phường Long Đức, tỉnh Vĩnh Long (trước 01/7/2025: ấp Vĩnh Hội, xã Long Đức, thành phố Trà Vinh, tỉnh Trà Vinh)',
  summary = 'Ngôi đền quân và dân Long Đức dựng để tưởng nhớ Chủ tịch Hồ Chí Minh ngay giữa những năm chiến tranh; di tích lịch sử cách mạng cấp quốc gia từ năm 1989.',
  history = 'Sau khi Chủ tịch Hồ Chí Minh qua đời ngày 2/9/1969, Chi bộ Đảng và quân dân cách mạng xã Long Đức quyết định xây đền thờ Người. Đền khởi công ngày 10/3/1970 và khánh thành ngày 26/1/1971; ban đầu chỉ là công trình tre lá rộng 16 m², cách đồn địch vài trăm mét. Trong chiến tranh, đền nhiều lần bị bom đạn tàn phá và bị đốt, lần cuối vào chiều 9/4/1975, nhưng người dân vẫn góp công góp của dựng lại. Sau năm 1975, đền được trùng tu, tôn tạo nhiều lần.',
  significance = 'Ngày 5/9/1989, Bộ Văn hóa – Thông tin công nhận Đền thờ Chủ tịch Hồ Chí Minh là di tích lịch sử cách mạng cấp quốc gia (Quyết định số 1570/VH-QĐ). Ngôi đền là biểu tượng cho lòng kính yêu Bác Hồ và ý chí kiên cường của nhân dân Trà Vinh, từng được tỉnh Trà Vinh chọn làm biểu trưng.',
  description = 'Ngôi đền giữ kiểu dáng mộc mạc như buổi đầu: hình khối vuông, nóc bánh ú, mái lợp lá. Khu di tích được mở rộng khoảng 4 ha với cổng chào, nhà bao che đền thờ, nhà truyền thống, nhà trưng bày vũ khí và nhà sàn phục dựng theo nguyên mẫu nhà sàn của Bác ở Hà Nội. Trong đền còn lưu giữ lư đồng, lục bình, bàn thờ và tủ thờ gỗ khảm xà cừ cùng chân dung Bác Hồ.',
  visit_info = 'Khu di tích mở cửa hằng ngày. Đây là nơi trang nghiêm, du khách nên ăn mặc lịch sự khi vào dâng hương. Dịp 19/5 và 2/9 có nhiều hoạt động tưởng niệm.',
  latitude = 9.984240, longitude = 106.330641,
  source_url = 'https://vi.wikipedia.org/wiki/%C4%90%E1%BB%81n_th%E1%BB%9D_Ch%E1%BB%A7_t%E1%BB%8Bch_H%E1%BB%93_Ch%C3%AD_Minh_(Tr%C3%A0_Vinh)'
WHERE name = 'Đền thờ Chủ tịch Hồ Chí Minh';

-- 4. Văn Miếu – Quốc Tử Giám -------------------------------------------
UPDATE heritage_sites SET
  address = '58 Quốc Tử Giám, phường Văn Miếu – Quốc Tử Giám, Hà Nội',
  summary = 'Nơi thờ Khổng Tử và là trường Quốc Tử Giám – được coi là trường đại học đầu tiên của Việt Nam; lưu giữ 82 tấm bia tiến sĩ các khoa thi từ năm 1442 đến 1779.',
  history = 'Văn Miếu được xây dựng vào mùa thu năm 1070 đời vua Lý Thánh Tông để thờ Khổng Tử, Chu Công và các bậc tiên hiền. Năm 1076, vua Lý Nhân Tông lập Quốc Tử Giám bên cạnh, ban đầu chỉ dành cho con vua và con các nhà quyền quý. Năm 1253, vua Trần Thái Tông đổi thành Quốc Học viện và nhận cả con em thường dân học giỏi. Thầy giáo Chu Văn An từng giữ chức Tư nghiệp Quốc Tử Giám. Năm 1484, vua Lê Thánh Tông cho dựng bia ghi tên những người đỗ tiến sĩ, bắt đầu từ khoa thi năm 1442.',
  significance = 'Trong số 82 tấm bia còn lại, tấm sớm nhất dựng năm 1484 (khoa 1442), tấm muộn nhất dựng năm 1780 (khoa 1779). Năm 2010, 82 tấm bia tiến sĩ được UNESCO công nhận là Di sản tư liệu thế giới. Văn Miếu – Quốc Tử Giám là biểu tượng của truyền thống hiếu học và tôn sư trọng đạo; Khuê Văn Các được chọn làm biểu tượng của Thủ đô Hà Nội.',
  description = 'Khu Văn Miếu – Quốc Tử Giám có tường gạch vồ bao quanh, bên trong chia thành 5 lớp không gian, mỗi lớp ngăn bởi tường có ba cửa. Từ ngoài vào lần lượt qua cổng Văn Miếu, Đại Trung môn, Khuê Văn Các, cổng Đại Thành và cổng Thái Học. Hai bên giếng Thiên Quang là hai nhà bia, mỗi bên 41 tấm bia đặt trên lưng rùa đá. Phía trước quần thể còn có hồ Văn.',
  visit_info = 'Mở cửa hằng ngày, thường từ khoảng 8:00 đến 17:00; giờ mở cửa và giá vé có thể thay đổi, nên xem thông báo của Trung tâm Hoạt động Văn hóa Khoa học Văn Miếu – Quốc Tử Giám. Không chạm, xoa đầu rùa và bia đá để bảo vệ di sản.',
  latitude = 21.028611, longitude = 105.835556,
  source_url = 'https://vi.wikipedia.org/wiki/V%C4%83n_Mi%E1%BA%BFu_%E2%80%93_Qu%E1%BB%91c_T%E1%BB%AD_Gi%C3%A1m'
WHERE name = 'Văn Miếu – Quốc Tử Giám';

-- 5. Hoàng thành Thăng Long ---------------------------------------------
UPDATE heritage_sites SET
  address = '19C Hoàng Diệu, phường Ba Đình, Hà Nội',
  summary = 'Trung tâm quyền lực của các triều đại Đại Việt suốt nhiều thế kỷ, với các tầng văn hóa từ thế kỷ VII đến thế kỷ XX chồng xếp lên nhau; Di sản Văn hóa thế giới từ năm 2010.',
  history = 'Tiền thân của Thăng Long là thành Đại La, được Cao Biền cho củng cố vào thế kỷ IX. Năm 1010, vua Lý Thái Tổ ban Chiếu dời đô từ Hoa Lư ra thành Đại La và đổi tên là Thăng Long. Từ đó, nơi đây là kinh đô của các triều Lý, Trần, Lê, Mạc; thời Nguyễn trở thành trị sở Bắc Thành rồi tỉnh Hà Nội. Tháng 12/2002, cuộc khai quật khảo cổ trên diện tích khoảng 19.000 m² tại 18 Hoàng Diệu đã làm lộ ra dấu tích kiến trúc và hàng triệu hiện vật của nhiều thời kỳ.',
  significance = 'Năm 2009, Thủ tướng Chính phủ xếp hạng Khu Trung tâm Hoàng thành Thăng Long – Hà Nội là Di tích quốc gia đặc biệt. Ngày 31/7/2010 (giờ Brasil, tức 1/8/2010 giờ Việt Nam), Ủy ban Di sản thế giới UNESCO ghi danh khu di tích là Di sản Văn hóa thế giới, đúng dịp kỷ niệm 1000 năm Thăng Long – Hà Nội.',
  description = 'Khu di tích gồm hai phần: khu khảo cổ 18 Hoàng Diệu và khu thành cổ Hà Nội với Đoan Môn, nền điện Kính Thiên còn bậc rồng đá thời Lê sơ, Hậu Lâu, Bắc Môn, Cột cờ Hà Nội (xây năm 1812) cùng nhà và hầm D67 – nơi Bộ Chính trị và Quân ủy Trung ương làm việc trong kháng chiến chống Mỹ.',
  visit_info = 'Nên dành ít nhất nửa ngày để tham quan cả khu khảo cổ và khu thành cổ. Giờ mở cửa và giá vé có thể thay đổi, nên xem thông báo của Trung tâm Bảo tồn Di sản Thăng Long – Hà Nội trước khi đi.',
  latitude = 21.039444, longitude = 105.837222,
  source_url = 'https://vi.wikipedia.org/wiki/Ho%C3%A0ng_th%C3%A0nh_Th%C4%83ng_Long'
WHERE name = 'Hoàng thành Thăng Long';

-- 6. Đền Hùng -----------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Núi Nghĩa Lĩnh, xã Hy Cương, tỉnh Phú Thọ',
  summary = 'Quần thể đền chùa thờ các Vua Hùng và tôn thất trên núi Nghĩa Lĩnh, nơi diễn ra Giỗ Tổ Hùng Vương mùng 10 tháng 3 âm lịch – cội nguồn tâm linh của người Việt.',
  history = 'Khu vực Đền Hùng nằm trong vùng đất Phong Châu, kinh đô của nước Văn Lang thời các Vua Hùng. Theo nhiều nghiên cứu, nền móng kiến trúc đền bắt đầu có từ thời Đinh; đến thời Hậu Lê (thế kỷ XV) được xây dựng hoàn chỉnh theo quy mô như hiện nay. Năm 1962, Đền Hùng được Bộ Văn hóa xếp hạng là di tích đặc biệt quan trọng. Ngày 19/9/1954, tại Đền Giếng, Chủ tịch Hồ Chí Minh căn dặn cán bộ, chiến sĩ Đại đoàn Quân Tiên Phong: “Các Vua Hùng đã có công dựng nước, Bác cháu ta phải cùng nhau giữ lấy nước”.',
  significance = 'Tín ngưỡng thờ cúng Hùng Vương ở Phú Thọ được UNESCO ghi danh là Di sản văn hóa phi vật thể đại diện của nhân loại năm 2012. Ngày Giỗ Tổ Hùng Vương mùng 10 tháng 3 âm lịch là ngày lễ lớn của cả nước, thể hiện đạo lý “uống nước nhớ nguồn”.',
  description = 'Quần thể trải từ chân lên đỉnh núi Nghĩa Lĩnh cao 175 m. Theo đường bậc đá đi lên lần lượt qua Đền Hạ – tương truyền là nơi Mẹ Âu Cơ sinh bọc trăm trứng, chùa Thiên Quang, Đền Trung – nơi các Vua Hùng họp bàn việc nước với Lạc hầu, Lạc tướng, rồi lên Đền Thượng và lăng Hùng Vương trên đỉnh núi. Từ Đền Thượng đi xuống phía tây nam là Đền Giếng, nơi có giếng đá tương truyền các công chúa Tiên Dung, Ngọc Hoa thường soi gương, chải tóc.',
  visit_info = 'Mở cửa quanh năm. Dịp Giỗ Tổ (mùng 10 tháng 3 âm lịch) rất đông người, nên đi sớm, mang giày dễ leo bậc và ăn mặc trang nghiêm.',
  latitude = 21.369550, longitude = 105.324170,
  source_url = 'https://vi.wikipedia.org/wiki/%C4%90%E1%BB%81n_H%C3%B9ng'
WHERE name = 'Khu di tích lịch sử Đền Hùng';

-- 7. Cố đô Huế ----------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Kinh thành Huế, bờ bắc sông Hương, phường Phú Xuân, thành phố Huế',
  summary = 'Quần thể kinh thành, cung điện, lăng tẩm, đàn miếu của triều Nguyễn (1802–1945) – Di sản Văn hóa thế giới đầu tiên của Việt Nam, được UNESCO ghi danh năm 1993.',
  history = 'Năm 1802, vua Gia Long lên ngôi, chọn Phú Xuân (Huế) làm kinh đô. Kinh thành Huế được khảo sát từ năm 1803, khởi công năm 1805 và hoàn chỉnh năm 1832 dưới triều vua Minh Mạng. Huế là kinh đô của 13 đời vua Nguyễn cho đến khi vua Bảo Đại thoái vị năm 1945.',
  significance = 'Ngày 11/12/1993, tại kỳ họp thứ 17 của Ủy ban Di sản thế giới, Quần thể di tích Cố đô Huế được UNESCO công nhận là Di sản Văn hóa thế giới – di sản thế giới đầu tiên của Việt Nam. Năm 2003, Nhã nhạc cung đình Huế được UNESCO ghi danh là Kiệt tác di sản truyền khẩu và phi vật thể của nhân loại.',
  description = 'Quần thể gồm các công trình bên trong Kinh thành như Kỳ Đài, Ngọ Môn, điện Thái Hòa, Tử Cấm Thành, Thế Miếu, Hiển Lâm Các, cung Diên Thọ; và các công trình bên ngoài như lăng của các vua Gia Long, Minh Mạng, Thiệu Trị, Tự Đức, Đồng Khánh, Khải Định, Đàn Nam Giao, Hổ Quyền, điện Hòn Chén, chùa Thiên Mụ.',
  visit_info = 'Nên dành ít nhất một ngày cho Đại Nội và một ngày cho các lăng tẩm; có vé liên tuyến cho nhiều điểm. Giờ mở cửa, chương trình tham quan đêm và giá vé do Trung tâm Bảo tồn Di tích Cố đô Huế công bố.',
  latitude = 16.469722, longitude = 107.577778,
  source_url = 'https://vi.wikipedia.org/wiki/Qu%E1%BA%A7n_th%E1%BB%83_di_t%C3%ADch_C%E1%BB%91_%C4%91%C3%B4_Hu%E1%BA%BF'
WHERE name = 'Quần thể di tích Cố đô Huế';

-- 8. Di chỉ Đông Sơn ----------------------------------------------------
UPDATE heritage_sites SET
  address = 'Làng cổ Đông Sơn, bờ nam sông Mã (gần cầu Hàm Rồng), phường Hàm Rồng, tỉnh Thanh Hóa',
  summary = 'Nơi phát hiện và đặt tên cho văn hóa Đông Sơn – nền văn hóa thời đại kim khí gắn với trống đồng và nhà nước Văn Lang – Âu Lạc; di tích quốc gia từ năm 1962.',
  history = 'Năm 1924, một người câu cá tên là Nguyễn Văn Lắm tìm thấy một số đồ đồng ở làng Đông Sơn bên bờ sông Mã. Sau đó, L. Pajot – một viên thuế quan người Pháp yêu khảo cổ – tiến hành khai quật và phát hiện nhiều hiện vật của một nền văn hóa lớn. Năm 1934, nhà khảo cổ học Robert von Heine-Geldern lần đầu gọi tên “Văn hóa Đông Sơn”. Năm 1962, di chỉ được Bộ Văn hóa xếp hạng di tích cấp quốc gia.',
  significance = 'Văn hóa Đông Sơn xuất hiện vào khoảng năm 800 trước Công nguyên, phân bố chủ yếu ở lưu vực sông Hồng, sông Mã và sông Cả. Nhiều nhà nghiên cứu cho rằng trên nền tảng văn hóa này đã hình thành nhà nước Văn Lang của các Vua Hùng và Âu Lạc của An Dương Vương. Trống đồng Đông Sơn với hình mặt trời, chim Lạc, người hóa trang lông chim và thuyền là biểu tượng của văn minh Việt cổ.',
  description = 'Di chỉ gồm hai khu vực chính: ven bờ nam sông Mã và trong làng cổ Đông Sơn, với vùng bảo vệ khoảng 45 ha. Hố khai quật trong làng được giữ lại làm hố trưng bày ngoài trời. Hiện vật tiêu biểu gồm trống đồng, thạp đồng, rìu, giáo, dao găm có chuôi hình người, đồ trang sức; nhiều hiện vật đang được trưng bày tại Bảo tàng tỉnh Thanh Hóa và Bảo tàng Lịch sử Quốc gia.',
  visit_info = 'Nên kết hợp tham quan làng cổ Đông Sơn, núi Hàm Rồng và Bảo tàng tỉnh Thanh Hóa để xem trực tiếp hiện vật Đông Sơn. Ảnh trống đồng trên trang này là hiện vật Đông Sơn đang trưng bày tại các bảo tàng.',
  latitude = 19.836000, longitude = 105.792500,
  source_url = 'https://vi.wikipedia.org/wiki/V%C4%83n_h%C3%B3a_%C4%90%C3%B4ng_S%C6%A1n'
WHERE name = 'Di chỉ khảo cổ Đông Sơn';

-- 9. Thành nhà Hồ -------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Xã Tây Đô, tỉnh Thanh Hóa (trước 01/7/2025 thuộc huyện Vĩnh Lộc)',
  summary = 'Kinh đô bằng đá của nước Đại Ngu do Hồ Quý Ly cho xây năm 1397 chỉ trong khoảng 3 tháng; Di sản Văn hóa thế giới từ năm 2011.',
  history = 'Thành Tây Đô (còn gọi là thành An Tôn, Tây Kinh, Tây Giai) được xây từ tháng Giêng đến tháng 3 năm Đinh Sửu (1397), dưới triều Trần, theo chủ trương của Hồ Quý Ly; Thượng thư Đỗ Tỉnh trực tiếp tổ chức thi công. Cùng năm, Hồ Quý Ly dời kinh đô từ Thăng Long về đây. Năm 1400, ông lên ngôi, lập ra nhà Hồ và đặt quốc hiệu là Đại Ngu.',
  significance = 'Ngày 27/6/2011, Thành nhà Hồ được UNESCO công nhận là Di sản Văn hóa thế giới. Đây là tòa thành đá quy mô lớn hiếm hoi còn lại ở Đông Nam Á, minh chứng cho trình độ kỹ thuật xây dựng bằng đá khối lớn cuối thế kỷ XIV. Thành cũng được xếp hạng Di tích quốc gia đặc biệt.',
  description = 'Vùng lõi di sản gồm Thành nội, La thành và Đàn tế Nam Giao. Thành nội có mặt bằng gần vuông, chiều bắc – nam khoảng 870,5 m, chiều đông – tây khoảng 883,5 m; tường ghép thẳng đứng bằng những khối đá lớn đẽo vuông vức. Thành có bốn cổng theo bốn hướng; cổng Nam là cổng chính với ba cửa vòm cuốn.',
  visit_info = 'Mở cửa hằng ngày. Khu di sản rộng và nắng, nên mang nón, nước uống; có thể đi thêm La thành và Đàn tế Nam Giao ở gần đó.',
  latitude = 20.078056, longitude = 105.604722,
  source_url = 'https://vi.wikipedia.org/wiki/Th%C3%A0nh_nh%C3%A0_H%E1%BB%93'
WHERE name = 'Thành nhà Hồ';

-- 10. Điện Biên Phủ -----------------------------------------------------
UPDATE heritage_sites SET
  address = 'Lòng chảo Mường Thanh, phường Điện Biên Phủ, tỉnh Điện Biên',
  summary = 'Nơi diễn ra chiến dịch Điện Biên Phủ 56 ngày đêm (13/3 – 7/5/1954), thắng lợi “lừng lẫy năm châu, chấn động địa cầu” kết thúc cuộc kháng chiến chống thực dân Pháp.',
  history = 'Chiến dịch Điện Biên Phủ do Đại tướng Võ Nguyên Giáp chỉ huy, mở màn ngày 13/3/1954 và kết thúc chiều 7/5/1954 khi bộ đội ta đánh chiếm hầm chỉ huy, bắt sống tướng De Castries cùng toàn bộ Bộ chỉ huy tập đoàn cứ điểm. Thắng lợi này buộc Pháp ký Hiệp định Genève ngày 21/7/1954, chấm dứt chiến tranh ở Đông Dương.',
  significance = 'Chiến thắng Điện Biên Phủ khép lại cuộc kháng chiến chín năm chống thực dân Pháp và cổ vũ mạnh mẽ phong trào giải phóng dân tộc trên thế giới. Khu di tích lịch sử Chiến trường Điện Biên Phủ được xếp hạng Di tích quốc gia đặc biệt.',
  description = 'Cụm di tích gồm đồi A1 với hố bộc phá khối thuốc nổ gần 1.000 kg, hầm chỉ huy của tướng De Castries ở giữa cánh đồng Mường Thanh (cách đồi A1 khoảng 1 km), các cứ điểm Him Lam, Độc Lập, nghĩa trang liệt sĩ A1, Bảo tàng Chiến thắng lịch sử Điện Biên Phủ và Sở chỉ huy chiến dịch trong rừng Mường Phăng.',
  visit_info = 'Bảo tàng và các điểm di tích mở cửa hằng ngày. Các điểm cách nhau khá xa, nên đi xe máy hoặc ô tô và dành thời gian riêng cho Sở chỉ huy chiến dịch ở Mường Phăng, nằm trong rừng cách xa trung tâm.',
  latitude = 21.383093, longitude = 103.017624,
  source_url = 'https://vi.wikipedia.org/wiki/Khu_di_t%C3%ADch_chi%E1%BA%BFn_tr%C6%B0%E1%BB%9Dng_%C4%90i%E1%BB%87n_Bi%C3%AAn_Ph%E1%BB%A7'
WHERE name = 'Di tích lịch sử Chiến trường Điện Biên Phủ';

-- 11. Địa đạo Củ Chi ----------------------------------------------------
UPDATE heritage_sites SET
  address = 'Địa đạo Bến Dược: ấp Phú Hiệp, xã An Nhơn Tây; địa đạo Bến Đình: xã Nhuận Đức, TP. Hồ Chí Minh (huyện Củ Chi cũ)',
  summary = 'Hệ thống đường hầm dài khoảng 250 km dưới vùng “đất thép” Củ Chi, căn cứ kháng chiến kiên cường ở cửa ngõ Sài Gòn; Di tích quốc gia đặc biệt.',
  history = 'Những đoạn địa đạo đầu tiên được đào từ năm 1948, thời kháng chiến chống Pháp, ở hai xã Tân Phú Trung và Phước Vĩnh An, chủ yếu để ẩn nấp và cất giấu tài liệu, vũ khí. Trong kháng chiến chống Mỹ, địa đạo được mở rộng thành hệ thống liên hoàn dài khoảng 250 km. Trong cuộc Tổng tiến công Tết Mậu Thân 1968, lực lượng giải phóng đã xuất phát từ khu vực này để tiến vào Sài Gòn.',
  significance = 'Địa đạo Bến Dược được xếp hạng di tích lịch sử quốc gia năm 1979, địa đạo Bến Đình năm 2004. Ngày 12/2/2016, khu di tích đón nhận Bằng xếp hạng Di tích quốc gia đặc biệt. Địa đạo Củ Chi là biểu tượng của ý chí kiên cường và sức sáng tạo trong chiến tranh nhân dân.',
  description = 'Địa đạo có nhiều tầng với hầm ở, bếp Hoàng Cầm, giếng nước, kho, hầm chỉ huy, hầm cứu thương và các lỗ thông hơi ngụy trang dưới bụi cây. Hiện còn khoảng 120 km địa đạo được bảo vệ. Khu di tích gồm hai điểm tham quan chính là Bến Dược (có Đền tưởng niệm liệt sĩ Bến Dược) và Bến Đình – căn cứ của Huyện ủy Củ Chi thời kháng chiến.',
  visit_info = 'Mở cửa hằng ngày. Một số đoạn hầm rất hẹp và tối, không phù hợp với người sợ không gian kín hoặc có bệnh tim mạch; nên mặc quần áo gọn, đi giày bệt.',
  latitude = 11.143253, longitude = 106.463211,
  source_url = 'https://vi.wikipedia.org/wiki/%C4%90%E1%BB%8Ba_%C4%91%E1%BA%A1o_C%E1%BB%A7_Chi'
WHERE name = 'Địa đạo Củ Chi';

-- 12. Vịnh Hạ Long ------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Vùng biển phía đông bắc tỉnh Quảng Ninh (ven các phường Tuần Châu, Bãi Cháy, Hồng Gai, Hạ Long… và đặc khu Vân Đồn)',
  summary = 'Kỳ quan với 1.969 hòn đảo, phần lớn là đảo đá vôi, nhô lên giữa biển xanh; Di sản thiên nhiên thế giới, nay thuộc di sản liên tỉnh Vịnh Hạ Long – Quần đảo Cát Bà.',
  history = 'Theo truyền thuyết, khi giặc ngoại xâm kéo đến, Ngọc Hoàng sai Rồng Mẹ dẫn đàn rồng con xuống giúp người Việt. Rồng nhả ngọc thành muôn vàn đảo đá ngăn thuyền giặc, rồi ở lại hạ giới; nơi rồng mẹ đáp xuống gọi là Hạ Long. Vùng vịnh còn là nơi sinh sống của người tiền sử qua các nền văn hóa Soi Nhụ, Cái Bèo và Hạ Long.',
  significance = 'Vịnh Hạ Long được UNESCO công nhận là Di sản thiên nhiên thế giới năm 1994 về giá trị thẩm mỹ và năm 2000 về giá trị địa chất, địa mạo. Năm 2023, di sản được mở rộng thành Di sản thiên nhiên thế giới liên tỉnh “Vịnh Hạ Long – Quần đảo Cát Bà” (Quảng Ninh và Hải Phòng).',
  description = 'Vịnh có diện tích khoảng 1.553 km² với 1.969 hòn đảo, trong đó vùng di sản được UNESCO công nhận rộng khoảng 434 km² với 775 hòn đảo. Nơi đây có nhiều hang động đẹp như hang Sửng Sốt, động Thiên Cung, hang Đầu Gỗ; các hòn đảo nổi tiếng như hòn Trống Mái, đảo Ti Tốp, cùng những làng chài trên mặt nước.',
  visit_info = 'Có tour tàu trong ngày hoặc ngủ đêm trên vịnh, xuất phát chủ yếu từ cảng tàu khách quốc tế Tuần Châu. Mùa bão (khoảng tháng 7 – 9) tàu có thể tạm dừng, nên theo dõi thông báo của Ban Quản lý vịnh Hạ Long.',
  latitude = 20.910100, longitude = 107.183900,
  source_url = 'https://vi.wikipedia.org/wiki/V%E1%BB%8Bnh_H%E1%BA%A1_Long'
WHERE name = 'Vịnh Hạ Long';

-- 13. Tràng An ----------------------------------------------------------
UPDATE heritage_sites SET
  address = 'Tỉnh Ninh Bình (chủ yếu ở các phường Hoa Lư, Tây Hoa Lư, Nam Hoa Lư; bến thuyền Tràng An thuộc phường Hoa Lư)',
  summary = 'Non nước hữu tình gắn với cố đô Hoa Lư; di sản thế giới hỗn hợp văn hóa và thiên nhiên đầu tiên của Việt Nam và Đông Nam Á, được UNESCO ghi danh năm 2014.',
  history = 'Các hang động ở Tràng An còn lưu dấu tích con người sinh sống từ hàng vạn năm trước, như hang Trống, hang Bói, mái đá Ốc. Năm 968, Đinh Bộ Lĩnh dẹp loạn 12 sứ quân, lên ngôi Hoàng đế, đặt quốc hiệu Đại Cồ Việt và đóng đô ở Hoa Lư. Hoa Lư là kinh đô qua ba triều Đinh, Tiền Lê và đầu triều Lý cho đến năm 1010.',
  significance = 'Ngày 23/6/2014, tại kỳ họp ở Doha (Qatar), Ủy ban Di sản thế giới UNESCO ghi danh Quần thể danh thắng Tràng An là Di sản văn hóa và thiên nhiên thế giới. Quần thể gồm khu Tràng An, Tam Cốc – Bích Động, cố đô Hoa Lư và rừng đặc dụng Hoa Lư, tổng diện tích khoảng 12.252 ha.',
  description = 'Du khách đi thuyền trên sông, suối xuyên qua các hang động xuyên thủy giữa những dãy núi đá vôi, ghé các đền, phủ cổ ven sông. Khu cố đô Hoa Lư có đền thờ vua Đinh Tiên Hoàng và đền thờ vua Lê Đại Hành; khu Tam Cốc – Bích Động có ba hang nước và chùa Bích Động trên sườn núi.',
  visit_info = 'Tour thuyền Tràng An thường kéo dài 2–3 giờ. Mùa lúa chín ở Tam Cốc khoảng cuối tháng 5 đầu tháng 6 rất đẹp. Nên mang nón, áo mưa mỏng và giữ vệ sinh trên sông.',
  latitude = 20.252686, longitude = 105.918077,
  source_url = 'https://vi.wikipedia.org/wiki/Qu%E1%BA%A7n_th%E1%BB%83_danh_th%E1%BA%AFng_Tr%C3%A0ng_An'
WHERE name = 'Quần thể danh thắng Tràng An';

-- 14. Thành cổ Quảng Trị ------------------------------------------------
UPDATE heritage_sites SET
  address = 'Trung tâm phường Quảng Trị, tỉnh Quảng Trị (trước 01/7/2025 thuộc thị xã Quảng Trị)',
  summary = 'Tòa thành triều Nguyễn, nơi diễn ra 81 ngày đêm chiến đấu ác liệt mùa hè năm 1972; Di tích quốc gia đặc biệt.',
  history = 'Năm 1809, vua Gia Long cho dời thành Quảng Trị về xã Thạch Hãn (vị trí ngày nay). Ban đầu thành đắp bằng đất; năm 1837, vua Minh Mạng cho xây lại bằng gạch. Trong thời Nguyễn, đây là thành lũy quân sự và trụ sở hành chính của tỉnh; từ năm 1929, thực dân Pháp lập nhà lao giam giữ người yêu nước. Năm 1972, quân giải phóng đã chiến đấu bảo vệ thành cổ suốt 81 ngày đêm (28/6 – 16/9/1972) trước sức hủy diệt khốc liệt của bom đạn.',
  significance = 'Thành cổ Quảng Trị là biểu tượng của tinh thần chiến đấu và sự hy sinh anh dũng; người dân xem nơi đây là “đất thiêng”, vì mỗi tấc đất đều thấm máu xương chiến sĩ. Di tích được xếp hạng Di tích quốc gia đặc biệt.',
  description = 'Thành có dạng hình vuông, chu vi hơn 2.000 m, tường cao hơn 4 m, bốn góc có pháo đài nhô ra, bốn cửa chính theo bốn hướng, bao quanh là hào nước. Sau năm 1972, thành gần như bị san phẳng, chỉ còn cửa Đông tương đối nguyên vẹn. Từ thập niên 1990, thành được tôn tạo với đài tưởng niệm ở trung tâm và bảo tàng ở góc tây nam.',
  visit_info = 'Mở cửa hằng ngày. Có thể kết hợp viếng bến thả hoa trên sông Thạch Hãn; đêm 27/7 hằng năm thường có lễ thả hoa đăng tri ân các anh hùng liệt sĩ.',
  latitude = 16.753912, longitude = 107.189519,
  source_url = 'https://vi.wikipedia.org/wiki/Th%C3%A0nh_c%E1%BB%95_Qu%E1%BA%A3ng_Tr%E1%BB%8B'
WHERE name = 'Thành cổ Quảng Trị';

-- Ảnh di tích lấy từ Wikimedia Commons (giấy phép tự do, đã ghi tác giả)
SET NAMES utf8mb4;
DELETE FROM heritage_images WHERE filename LIKE 'ditich-%';
UPDATE heritage_sites SET thumbnail='ditich-1-1.jpg', thumbnail_credit='Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Ao_B%C3%A0_Om.jpg' WHERE name='Danh thắng Ao Bà Om';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-1-2.jpg', 'Hàng cổ thụ rễ nổi trên gò cát quanh Ao Bà Om', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:C%E1%BB%95_th%E1%BB%A5_%E1%BB%9F_ao_B%C3%A0_%C3%94m.jpg' FROM heritage_sites WHERE name='Danh thắng Ao Bà Om';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-1-3.jpg', 'Mặt nước Ao Bà Om, ven bờ có sen, phía xa là rừng cây cổ thụ', 'Ảnh: ASM · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Ao_B%C3%A0_Om,_Tr%C3%A0_Vinh.jpg' FROM heritage_sites WHERE name='Danh thắng Ao Bà Om';
UPDATE heritage_sites SET thumbnail='ditich-2-1.jpg', thumbnail_credit='Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Ch%C3%B9a_%C3%82ng.jpg' WHERE name='Chùa Âng (Angkorajaborey)';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-2-2.jpg', 'Cổng chùa Âng với ba ngọn tháp', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:C%E1%BB%95ng_ch%C3%B9a_%C3%82ng.jpg' FROM heritage_sites WHERE name='Chùa Âng (Angkorajaborey)';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-2-3.jpg', 'Chánh điện chùa Âng', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Ch%C3%ADnh_%C4%91i%E1%BB%87n_ch%C3%B9a_%C3%82ng.jpg' FROM heritage_sites WHERE name='Chùa Âng (Angkorajaborey)';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-2-4.jpg', 'Tranh tường kể về cuộc đời Đức Phật trong chánh điện', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Tranh_t%C6%B0%E1%BB%9Dng_trong_ch%C3%B9a_%C3%82ng.jpg' FROM heritage_sites WHERE name='Chùa Âng (Angkorajaborey)';
UPDATE heritage_sites SET thumbnail='ditich-3-1.jpg', thumbnail_credit='Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:%C4%90%E1%BB%81n_th%E1%BB%9D_B%C3%A1c_H%E1%BB%93_%E1%BB%9F_Long_%C4%90%E1%BB%A9c.jpg' WHERE name='Đền thờ Chủ tịch Hồ Chí Minh';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-3-2.jpg', 'Khu đền thờ Bác Hồ ở Long Đức', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Khu_%C4%91%E1%BB%81n_th%E1%BB%9D_B%C3%A1c_H%E1%BB%93_%E1%BB%9F_Long_%C4%90%E1%BB%A9c.jpg' FROM heritage_sites WHERE name='Đền thờ Chủ tịch Hồ Chí Minh';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-3-3.jpg', 'Đền thờ Bác Hồ tại Long Đức', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:%C4%90%E1%BB%81n_th%E1%BB%9D_B%C3%A1c_H%E1%BB%93_%E1%BB%9F_Tr%C3%A0_Vinh.jpg' FROM heritage_sites WHERE name='Đền thờ Chủ tịch Hồ Chí Minh';
UPDATE heritage_sites SET thumbnail='ditich-4-1.jpg', thumbnail_credit='Ảnh: Christophe95 · CC BY-SA 4.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Constellation_of_Literature_pavilion_(Temple_of_Literature,_Hanoi).jpg' WHERE name='Văn Miếu – Quốc Tử Giám';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-4-2.jpg', 'Nhà bia tiến sĩ bên giếng Thiên Quang', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Nh%C3%A0_bia_ti%E1%BA%BFn_s%C4%A9.jpg' FROM heritage_sites WHERE name='Văn Miếu – Quốc Tử Giám';
UPDATE heritage_sites SET thumbnail='ditich-5-1.jpg', thumbnail_credit='Ảnh: Phan Minh Tuấn · CC BY-SA 4.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:%C4%90oan_M%C3%B4n,_Ho%C3%A0ng_th%C3%A0nh_Th%C4%83ng_Long,_H%C3%A0_N%E1%BB%99i_001.JPG' WHERE name='Hoàng thành Thăng Long';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-5-2.jpg', 'Bắc Môn (cửa Chính Bắc) của thành Hà Nội', 'Ảnh: Nguyễn Thanh Quang · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:B%E1%BA%AFc_M%C3%B4n.JPG' FROM heritage_sites WHERE name='Hoàng thành Thăng Long';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-5-3.jpg', 'Phòng họp trong nhà D67, nơi Bộ Chính trị và Quân ủy Trung ương làm việc thời chống Mỹ', 'Ảnh: Viethavvh · Public domain · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Ham_ngam_D67.jpg' FROM heritage_sites WHERE name='Hoàng thành Thăng Long';
UPDATE heritage_sites SET thumbnail='ditich-6-2.jpg', thumbnail_credit='Ảnh: Viethavvh · Public domain · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Thuong_temple.JPG' WHERE name='Khu di tích lịch sử Đền Hùng';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-6-3.jpg', 'Đền Giếng', 'Ảnh: Khương Việt Hà · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:%C4%90%E1%BB%81n_H%C3%B9ng,_%C4%90%E1%BB%81n_Gi%E1%BA%BFng.jpg' FROM heritage_sites WHERE name='Khu di tích lịch sử Đền Hùng';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-6-4.jpg', 'Cổng Khu di tích lịch sử Đền Hùng', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:C%E1%BB%95ng_%C4%91%E1%BB%81n_H%C3%B9ng_(Ph%C3%BA_Th%E1%BB%8D).jpg' FROM heritage_sites WHERE name='Khu di tích lịch sử Đền Hùng';
UPDATE heritage_sites SET thumbnail='ditich-7-1.jpg', thumbnail_credit='Ảnh: Suicasmo · CC BY-SA 4.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Meridian_Gate_(Citadel_of_Hue)_20190916-2.jpg' WHERE name='Quần thể di tích Cố đô Huế';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-7-2.jpg', 'Cung Diên Thọ trong Hoàng thành Huế', 'Ảnh: Christophe95 · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Di%C3%AAn_Th%E1%BB%8D_palace_02.jpg' FROM heritage_sites WHERE name='Quần thể di tích Cố đô Huế';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-7-3.jpg', 'Trang trí khảm sành sứ trên mái một công trình trong Đại Nội', 'Ảnh: CEphoto, Uwe Aranas · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Hue_Vietnam_Citadel-of-Hu%E1%BA%BF-16.jpg' FROM heritage_sites WHERE name='Quần thể di tích Cố đô Huế';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-7-4.jpg', 'Một cổng trong Hoàng thành Huế', 'Ảnh: Suicasmo · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Imperial_City_Hue_20190917-2.jpg' FROM heritage_sites WHERE name='Quần thể di tích Cố đô Huế';
UPDATE heritage_sites SET thumbnail='ditich-8-1.jpg', thumbnail_credit='Ảnh: VuThiAnh · Public domain · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:DongSonBronzeDrum.JPG' WHERE name='Di chỉ khảo cổ Đông Sơn';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-8-2.jpg', 'Trống đồng Đông Sơn trưng bày tại Bảo tàng Guimet (Paris)', 'Ảnh: MikeHS · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Trong_dong_Dong_Son_Guimet.jpg' FROM heritage_sites WHERE name='Di chỉ khảo cổ Đông Sơn';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-8-3.jpg', 'Trống đồng cỡ nhỏ thuộc văn hóa Đông Sơn', 'Ảnh: Ptdtch · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:TrongDongNho.JPG' FROM heritage_sites WHERE name='Di chỉ khảo cổ Đông Sơn';
UPDATE heritage_sites SET thumbnail='ditich-9-1.jpg', thumbnail_credit='Ảnh: Silviculture · Public domain · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Tay_Do_castle_South_gate.JPG' WHERE name='Thành nhà Hồ';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-9-2.jpg', 'Cổng Bắc thành nhà Hồ', 'Ảnh: Silviculture · Public domain · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Tay_Do_castle_North_gate.JPG' FROM heritage_sites WHERE name='Thành nhà Hồ';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-9-3.jpg', 'Cổng Đông thành nhà Hồ', 'Ảnh: Silviculture · Public domain · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Tay_Do_castle_East_gate.JPG' FROM heritage_sites WHERE name='Thành nhà Hồ';
UPDATE heritage_sites SET thumbnail='ditich-10-1.jpg', thumbnail_credit='Ảnh: Ioe2015 · CC BY 4.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:H%E1%BA%A7m_ch%E1%BB%89_huy_t%E1%BA%ADp_%C4%91o%C3%A0n_c%E1%BB%A9_%C4%91i%E1%BB%83m_%C4%90i%E1%BB%87n_Bi%C3%AAn_Ph%E1%BB%A7_(2022).jpg' WHERE name='Di tích lịch sử Chiến trường Điện Biên Phủ';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-10-2.jpg', 'Hố bộc phá trên đồi A1', 'Ảnh: Ioe2015 · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:H%E1%BB%91_b%E1%BB%99c_ph%C3%A1_%E1%BB%9F_%C4%91%E1%BB%93i_A1.jpg' FROM heritage_sites WHERE name='Di tích lịch sử Chiến trường Điện Biên Phủ';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-10-3.jpg', 'Bảo tàng Chiến thắng lịch sử Điện Biên Phủ', 'Ảnh: Ioe2015 · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:The_Museum_of_Dien_Bien_Phu_Victory_(front,_2022).jpg' FROM heritage_sites WHERE name='Di tích lịch sử Chiến trường Điện Biên Phủ';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-10-4.jpg', 'Lá cờ “Quyết chiến quyết thắng” tung bay trên nóc hầm De Castries chiều 7/5/1954', 'Ảnh: Vietnam People\'s Army · Public domain · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Victory_in_Battle_of_Dien_Bien_Phu.jpg' FROM heritage_sites WHERE name='Di tích lịch sử Chiến trường Điện Biên Phủ';
UPDATE heritage_sites SET thumbnail='ditich-11-3.jpg', thumbnail_credit='Ảnh: Phương Huy · Public domain · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:W_C%E1%BB%A7_Chi_%C4%90%E1%BB%8Ba_%C4%91%E1%BA%A1o_C%E1%BB%A7_Chi_ng%E1%BB%A5y_trang.JPG' WHERE name='Địa đạo Củ Chi';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-11-2.jpg', 'Nắp hầm bí mật ngụy trang dưới lớp lá khô', 'Ảnh: Liftold · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:%C4%90%E1%BB%8Ba_%C4%91%E1%BA%A1o_C%E1%BB%A7_Chi_2.jpg' FROM heritage_sites WHERE name='Địa đạo Củ Chi';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-11-1.jpg', 'Biển chào đón tại lối vào khu di tích', 'Ảnh: Lars Curfs (Grashoofd) · CC BY-SA 3.0 nl · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:C%E1%BB%A7_Chi_tunnels_entrance.JPG' FROM heritage_sites WHERE name='Địa đạo Củ Chi';
UPDATE heritage_sites SET thumbnail='ditich-12-1.jpg', thumbnail_credit='Ảnh: Ondřej Žváček · CC BY 2.5 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Ha_Long_Bay.jpg' WHERE name='Vịnh Hạ Long';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-12-2.jpg', 'Bên trong hang Sửng Sốt', 'Ảnh: Mike Colvin · CC BY 2.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Hang_S%E1%BB%ADng_S%E1%BB%91t_3.jpg' FROM heritage_sites WHERE name='Vịnh Hạ Long';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-12-3.jpg', 'Đảo Ti Tốp', 'Ảnh: NKSTTSSHNVN · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:%C4%90%E1%BA%A3o_Ti_T%E1%BB%91p.jpg' FROM heritage_sites WHERE name='Vịnh Hạ Long';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-12-4.jpg', 'Hòn Trống Mái', 'Ảnh: Nguyễn Thanh Quang · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Ha_Long_bay_The_Kissing_Rocks.jpg' FROM heritage_sites WHERE name='Vịnh Hạ Long';
UPDATE heritage_sites SET thumbnail='ditich-13-1.jpg', thumbnail_credit='Ảnh: Kien1980v · Public domain · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Trang_An_41.JPG' WHERE name='Quần thể danh thắng Tràng An';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-13-3.jpg', 'Đền thờ vua Đinh Tiên Hoàng ở cố đô Hoa Lư', 'Ảnh: Jean-Pierre Dalbéra · CC BY 2.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Temple_comm%C3%A9moratif_au_roi_Dinh_Tien_Hoang_(Hoa_Lu).jpg' FROM heritage_sites WHERE name='Quần thể danh thắng Tràng An';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-13-4.jpg', 'Thuyền đưa khách trên sông ở Tràng An', 'Ảnh: Kien1980v · Public domain · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Trang_An_31.JPG' FROM heritage_sites WHERE name='Quần thể danh thắng Tràng An';
UPDATE heritage_sites SET thumbnail='ditich-14-1.jpg', thumbnail_credit='Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', thumbnail_credit_url='https://commons.wikimedia.org/wiki/File:Th%C3%A0nh_c%E1%BB%95_Qu%E1%BA%A3ng_Tr%E1%BB%8B.jpg' WHERE name='Thành cổ Quảng Trị';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-14-2.jpg', 'Một góc Thành cổ Quảng Trị', 'Ảnh: Bùi Thụy Đào Nguyên · CC BY-SA 3.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Th%C3%A0nh_c%E1%BB%95_Qu%E1%BA%A3ng_Tr%E1%BB%8B_2.jpg' FROM heritage_sites WHERE name='Thành cổ Quảng Trị';
INSERT INTO heritage_images (site_id, filename, caption, credit, credit_url) SELECT id, 'ditich-14-3.jpg', 'Phù điêu 81 tờ lịch tưởng nhớ 81 ngày đêm năm 1972', 'Ảnh: Phương Huy · CC BY-SA 4.0 · Wikimedia Commons', 'https://commons.wikimedia.org/wiki/File:Th%C3%A0nh_c%E1%BB%95_Qu%E1%BA%A3ng_Tr%E1%BB%8B_(Ph%C3%B9_%C4%91i%C3%AAu_81_t%E1%BB%9D_l%E1%BB%8Bch),_T%E1%BA%BFt_n%C4%83m_2018_(15).jpg' FROM heritage_sites WHERE name='Thành cổ Quảng Trị';
