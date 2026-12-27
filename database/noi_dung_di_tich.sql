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
