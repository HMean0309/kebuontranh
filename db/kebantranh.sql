CREATE DATABASE IF NOT EXISTS `webbantranh`
/*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */
/*!80016 DEFAULT ENCRYPTION='N' */
;
USE `webbantranh`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: webbantranh
-- ------------------------------------------------------
-- Server version	8.0.39
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!50503 SET NAMES utf8 */
;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */
;
/*!40103 SET TIME_ZONE='+00:00' */
;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */
;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */
;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */
;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */
;
--
-- Table structure for table `ctdonhang`
--
DROP TABLE IF EXISTS `ctdonhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `ctdonhang` (
  `iddonhang` int NOT NULL,
  `idtranh` int NOT NULL,
  `dongia` decimal(16, 5) DEFAULT NULL,
  `sl` int NOT NULL,
  PRIMARY KEY (`iddonhang`, `idtranh`),
  KEY `fk_ctdonhang_tranh` (`idtranh`),
  CONSTRAINT `fk_ctdonhang_donhang` FOREIGN KEY (`iddonhang`) REFERENCES `donhang` (`id`),
  CONSTRAINT `fk_ctdonhang_tranh` FOREIGN KEY (`idtranh`) REFERENCES `tranh` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
--
-- Dumping data for table `ctdonhang`
--
LOCK TABLES `ctdonhang` WRITE;
/*!40000 ALTER TABLE `ctdonhang` DISABLE KEYS */
;
INSERT INTO `ctdonhang`
VALUES (1, 5, 250000000.00000, 1),
(1, 8, 150000000.00000, 1),
(1, 9, 5000000000.00000, 1),
(1, 12, 50000000.00000, 1),
(1, 13, 160000000.00000, 1),
(2, 3, 2000000000.00000, 5),
(2, 10, 9000000000.00000, 1),
(3, 10, 9000000000.00000, 1),
(4, 21, 4800000000.00000, 1),
(5, 16, 3200000000.00000, 1),
(6, 9, 5000000000.00000, 1),
(7, 3, 2000000000.00000, 1),
(8, 13, 160000000.00000, 1),
(9, 9, 5000000000.00000, 1),
(9, 10, 9000000000.00000, 2),
(10, 10, 9900000000.00000, 2),
(11, 27, 370000000.00000, 1),
(12, 37, 10000000000.00000, 1),
(13, 12, 50000000.00000, 2),
(13, 13, 160000000.00000, 1),
(13, 34, 250000000.00000, 1),
(13, 39, 250000000.00000, 1),
(14, 28, 50000000.00000, 1),
(14, 51, 11111.00000, 1),
(15, 37, 10000000000.00000, 23),
(16, 35, 9500000000.00000, 10);
/*!40000 ALTER TABLE `ctdonhang` ENABLE KEYS */
;
UNLOCK TABLES;
--
-- Table structure for table `donhang`
--
DROP TABLE IF EXISTS `donhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `donhang` (
  `id` int NOT NULL,
  `idkhachhang` int DEFAULT NULL,
  `diachi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sdt` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `ngaydat` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngaygiao` timestamp NULL DEFAULT NULL,
  `trangthai` int DEFAULT NULL,
  `phuongthuc` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_donhang_khachhang` (`idkhachhang`),
  CONSTRAINT `fk_donhang_khachhang` FOREIGN KEY (`idkhachhang`) REFERENCES `taikhoan` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
--
-- Dumping data for table `donhang`
--
LOCK TABLES `donhang` WRITE;
/*!40000 ALTER TABLE `donhang` DISABLE KEYS */
;
INSERT INTO `donhang`
VALUES (
    1,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-04-27 10:24:22',
    '2025-04-30 10:24:22',
    4,
    'tiền mặt'
  ),
(
    2,
    3,
    'tp hồ chí minh 14/9 kỳ đồng quận 3',
    '0909246319',
    '2025-04-28 10:24:22',
    NULL,
    5,
    'tiền mặt'
  ),
(
    3,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-04-29 10:24:22',
    NULL,
    5,
    'tiền mặt'
  ),
(
    4,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-04-30 10:24:22',
    '2025-05-16 18:50:44',
    4,
    'tiền mặt'
  ),
(
    5,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-05-02 10:24:22',
    '2025-05-16 18:51:22',
    4,
    'tiền mặt'
  ),
(
    6,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-05-03 10:24:22',
    '2025-05-16 18:51:26',
    4,
    'tiền mặt'
  ),
(
    7,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-05-04 10:24:22',
    NULL,
    5,
    'tiền mặt'
  ),
(
    8,
    3,
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hà nội',
    '0909246319',
    '2025-05-09 12:43:15',
    NULL,
    2,
    'tiền mặt'
  ),
(
    9,
    6,
    '199 đất thánh thành phố hồ chí minh',
    '0909567891',
    '2025-05-09 19:25:37',
    '2025-05-16 19:03:13',
    4,
    'tiền mặt'
  ),
(
    10,
    11,
    '127 điện biên phủ quận 1 thành phố hồ chí minh',
    '0909567213',
    '2025-05-16 11:06:14',
    '2025-05-16 17:17:43',
    4,
    'chuyển khoản'
  ),
(
    11,
    11,
    '167 ba đình quận 5 tphcm',
    '0909567213',
    '2025-05-16 17:12:45',
    '2025-05-16 18:50:23',
    4,
    'tiền mặt'
  ),
(
    12,
    10,
    '123/3 hoàn kiếm thành phố hà nội',
    '0767394051',
    '2025-05-16 19:01:26',
    '2025-05-16 19:02:47',
    4,
    'tiền mặt'
  ),
(
    13,
    9,
    '123 quận 6 tphcm đường 1 chiều',
    '0909246315',
    '2025-05-16 19:02:23',
    '2025-05-16 19:02:36',
    4,
    'chuyển khoản'
  ),
(
    14,
    12,
    'qqq',
    '0909900099',
    '2025-07-17 01:45:21',
    '2025-07-17 01:46:36',
    4,
    'tiền mặt'
  ),
(
    15,
    12,
    'qqq',
    '0909900099',
    '2025-05-17 02:53:56',
    NULL,
    1,
    'tiền mặt'
  ),
(
    16,
    3,
    '123 sydney',
    '0909246319',
    '2025-05-17 06:50:53',
    NULL,
    1,
    'chuyển khoản'
  );
/*!40000 ALTER TABLE `donhang` ENABLE KEYS */
;
UNLOCK TABLES;
--
-- Table structure for table `taikhoan`
--
DROP TABLE IF EXISTS `taikhoan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `taikhoan` (
  `id` int NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `matkhau` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `diachi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sdt` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `quyen` int DEFAULT NULL,
  `trangthai` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
--
-- Dumping data for table `taikhoan`
--
LOCK TABLES `taikhoan` WRITE;
/*!40000 ALTER TABLE `taikhoan` DISABLE KEYS */
;
INSERT INTO `taikhoan`
VALUES (
    1,
    'superadmin',
    'Ngô Công Thành',
    'admin123',
    '123 Hòa Bình phường hiệp tân quận tần phú thành phố hồ chí minh',
    '0909246319',
    1,
    1
  ),
(
    3,
    'customertest',
    'Đặng Thành An',
    'customer123',
    '123 Hòa Bình phường hiệp tân quận tần phú, thành phố hà nội',
    '0909246319',
    3,
    1
  ),
(
    4,
    'toilakhach123',
    'nguyễn thanh danh',
    'thanh123',
    '11/2A Lê văn sỉ quận 5 thành phố Hồ chí minh',
    '0909246333',
    2,
    0
  ),
(
    5,
    'admin123',
    'Ngô Công Thành',
    'admin123',
    '123 ngô công cán thành phố hồ chí minh',
    '909222135',
    1,
    1
  ),
(
    6,
    'minhduc309',
    'Nguyễn Minh Đức',
    'minhduc309',
    '199 đất thánh thành phố hồ chí minh',
    '0909567891',
    2,
    1
  ),
(
    7,
    'anhminh123',
    'nguyễn anh minhh',
    'anhminh123',
    '123 hoàng văn thụ thành phố Hà Nội quận hoàn kiếm',
    '0909246319',
    2,
    0
  ),
(
    8,
    'nguyenminhcho309',
    'minh chó',
    'minhcho123',
    '123 hoàng văn thụ thành phố Hà Nội',
    '0909246319',
    2,
    1
  ),
(
    9,
    'hoangkim123',
    'ngô hoàng kim',
    'hoangkim123',
    '11/2A Lê văn sỉ quận 5 thành phố Hồ chí minh',
    '0909246315',
    2,
    1
  ),
(
    10,
    'arsenal123',
    'Vòng Đình Huy',
    '12345678',
    '123/3 hoàn kiếm thành phố hà nội',
    '0767394051',
    2,
    1
  ),
(
    11,
    'danhnguyen1412',
    'nguyễn thanh danh',
    'danh1234',
    '127 điện biên phủ quận 1 thành phố hồ chí minh',
    '0909567213',
    2,
    1
  ),
(
    12,
    '12345678',
    'qqq',
    '12345678',
    'qqq',
    '0909900099',
    2,
    1
  );
/*!40000 ALTER TABLE `taikhoan` ENABLE KEYS */
;
UNLOCK TABLES;
--
-- Table structure for table `tranh`
--
DROP TABLE IF EXISTS `loai_sanpham`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `loai_sanpham` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mota` text,
  `trangthai` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_loai_sanpham_ten` (`ten`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
DROP TABLE IF EXISTS `tranh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `tranh` (
  `id` int NOT NULL,
  `ten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `loai` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `loai_id` int DEFAULT NULL,
  `mota` text NOT NULL,
  `imgurl` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `gia` decimal(16, 5) DEFAULT NULL,
  `trangthai` int DEFAULT NULL,
  `soluong` int DEFAULT '0',
  `gia_von` decimal(16, 5) DEFAULT '0.00000',
  `loinhuan` decimal(5, 2) DEFAULT '20.00',
  PRIMARY KEY (`id`),
  KEY `idx_tranh_loai_id` (`loai_id`),
  CONSTRAINT `fk_tranh_loai` FOREIGN KEY (`loai_id`) REFERENCES `loai_sanpham` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
--
-- Dumping data for table `tranh`
--
LOCK TABLES `tranh` WRITE;
/*!40000 ALTER TABLE `tranh` DISABLE KEYS */
;
INSERT INTO `tranh` (`id`, `ten`, `loai`, `mota`, `imgurl`, `gia`, `trangthai`)
VALUES (
    1,
    'Chiều Buông Nắng',
    'tranh trừu tượng',
    'Bức tranh \"Chiều Buông Nắng\" là một khúc ca êm đềm về khoảnh khắc cuối ngày. Họa sĩ đã tài tình ghi lại thứ ánh sáng vàng óng như mật ong, nhẹ nhàng buông xuống từ bầu trời rực rỡ sắc cam, hồng và tím. Ánh nắng trải dài trên cảnh vật, tạo nên những mảng màu ấm áp và bóng đổ mềm mại, gợi lên cảm giác bình yên, tĩnh lặng và chút hoài niệm trước khi màn đêm buông xuống.',
    '1.png',
    100000000.00000,
    1
  ),
(
    2,
    'Chớm nắng',
    'tranh trừu tượng',
    'Bức tranh \"Chớm Nắng\" nắm bắt khoảnh khắc kỳ diệu khi ngày mới vừa hé rạng. Những tia nắng đầu tiên còn non tơ, vàng nhạt, khẽ xuyên qua màn sương mỏng hoặc không khí trong lành của buổi sớm. Cảnh vật dường như vẫn còn ngái ngủ, được bao phủ trong một thứ ánh sáng dịu dàng, tràn đầy hy vọng và sự tĩnh lặng, báo hiệu một ngày mới đầy hứa hẹn.',
    '2.png',
    120000000.00000,
    1
  ),
(
    3,
    'Những thửa ruộng bậc thang',
    'tranh trừu tượng',
    'Bức tranh \"Những thửa ruộng bậc thang\" hiện lên như một kỳ quan được tạo tác từ sự hòa quyện giữa bàn tay con người và thiên nhiên hùng vĩ. Trên sườn đồi hoặc thung lũng uốn lượn, từng thửa ruộng xếp chồng lên nhau như những bậc thang khổng lồ vươn tới bầu trời. Các đường cong mềm mại nhưng vững chãi của ruộng bậc thang tạo nên một hoa văn độc đáo, lặp lại và mở rộng, hút tầm mắt người xem vào chiều sâu và sự rộng lớn của cảnh vật. Bức tranh không chỉ thể hiện vẻ đẹp ngoạn mục của địa hình, mà còn ca ngợi sự kỳ công và sức lao động bền bỉ của con người vùng cao.',
    '3.png',
    2000000000.00000,
    1
  ),
(
    4,
    'Hoa',
    'tranh trừu tượng',
    'Bức tranh mang tên \"Hoa\" là một tác phẩm tôn vinh vẻ đẹp tinh khôi và độc đáo của một bông hoa duy nhất. Họa sĩ đã đi sâu vào chi tiết, khắc họa rõ nét từng cánh hoa mềm mại, nhụy hoa phức tạp và cuống lá xanh tươi. Ánh sáng được sử dụng tinh tế để làm nổi bật kết cấu và độ chuyển màu trên từng cánh hoa, khiến bông hoa như bừng sáng và sống động. Bức tranh gợi lên cảm giác về sự thuần khiết, mong manh nhưng đầy sức sống.',
    '4.png',
    110000000.00000,
    1
  ),
(
    5,
    'Ngày nắng',
    'tranh trừu tượng',
    'Bức tranh \"Ngày Nắng\" tràn ngập ánh sáng rực rỡ và trong trẻo, lột tả trọn vẹn vẻ đẹp của một ngày nắng đẹp. Ánh sáng chan hòa từ bầu trời xanh (hoặc có vài gợn mây trắng) bao phủ khắp cảnh vật, làm bừng sáng mọi chi tiết. Không khí trong tranh dường như trở nên ấm áp, khô ráo và đầy năng lượng tích cực. Bức tranh mang đến cảm giác vui tươi, sảng khoái và sự sống động đặc trưng của những ngày có nắng.',
    '5.png',
    250000000.00000,
    1
  ),
(
    6,
    'Đường về',
    'tranh phong cảnh',
    'Bức tranh “Đường về” được sáng tác vào tháng 04 năm 2025. Đây không chỉ đơn thuần là một tác phẩm hội họa, mà là một lát cắt đầy xúc động của tuổi thơ – nơi tình phụ tử được khắc họa bằng những đường nét mộc mạc nhưng đầy sâu sắc. Giữa không gian làng quê thanh bình với đụn rơm, bụi chuối, bờ ao… hình ảnh người Ba chở ba đứa con gái nhỏ trên chiếc xe đạp cũ kỹ luôn in hằn trong kí ức của mỗi chúng tôi như một biểu tượng của tình yêu thương thầm lặng và bền bỉ.',
    '6.png',
    130400000.00000,
    1
  ),
(
    7,
    'Hừng đông',
    'tranh phong cảnh',
    'Bức tranh \"Hừng Đông\" là một cảnh tượng ngoạn mục về sự bừng tỉnh của ngày mới. Bầu trời phía Đông hiện lên như một tấm phông nền kịch tính, nơi các mảng màu tối của đêm dần bị đẩy lùi bởi sự bùng nổ của những gam màu ấm áp: đỏ rực, cam cháy, vàng chói lọi và cả tím than, hồng nhạt hòa quyện. Ánh sáng từ phía chân trời mạnh mẽ như ngọn lửa, chiếu rọi, tạo nên một không gian đầy ấn tượng và choáng ngợp.',
    '7.png',
    22000000.00000,
    1
  ),
(
    8,
    'Hoàng hôn bên sông',
    'tranh phong cảnh',
    'Bức tranh \"Hoàng Hôn Bên Sông\" là một chủ đề kinh điển và rất đẹp, thường mang đến cảm giác lãng mạn, yên bình và lắng đọng. Bức tranh này chắc chắn sẽ nổi bật với sự kết hợp của màu sắc hoàng hôn trên bầu trời và sự phản chiếu của chúng trên mặt nước.',
    '8.png',
    150000000.00000,
    1
  ),
(
    9,
    'Hoàng hôn đỏ',
    'tranh phong cảnh',
    'Bức tranh \"Hoàng Hôn Đỏ\" là một cảnh tượng đầy kịch tính và choáng ngợp về khoảnh khắc cuối ngày. Bầu trời phía Tây bùng cháy với đủ sắc thái đỏ từ đỏ tươi, đỏ cam rực rỡ đến đỏ thẩm sâu lắng. Màu đỏ là nhân vật chính, bao trùm không gian, tạo nên một \"biển lửa\" trên trời khi mặt trời dần lặn xuống. Sự tương phản giữa sắc đỏ mãnh liệt và các gam màu tối hơn (như tím than hay silhouette của cảnh vật phía dưới) làm tăng thêm vẻ ấn tượng và quyền lực của buổi hoàng hôn này.',
    '9.png',
    5000000000.00000,
    1
  ),
(
    10,
    'Phố mùa thu.',
    'tranh phong cảnh',
    'Trong \"Phố Mùa Thu\", không khí của mùa thu dường như tràn ngập trong từng nét vẽ. Ánh nắng mùa thu thường có sắc vàng dịu, hanh hao, chiếu qua những tán lá thưa dần, tạo ra các mảng sáng và bóng đổ nhẹ nhàng trên mặt phố và các tòa nhà. Không khí trong tranh gợi lên cảm giác trong lành, se lạnh đặc trưng của mùa thu. Bức tranh có thể mang đến cảm giác yên bình, trầm lắng, hoặc chút hoài niệm khi nhìn con phố quen thuộc đang chuyển mình theo mùaa.',
    '10.png',
    9000000000.00000,
    1
  ),
(
    11,
    'Super Lotus',
    'tranh hoa',
    'Bức tranh \"Super Lotus\" khắc họa một bông sen với kích thước phi thường, vươn lên mạnh mẽ và chiếm lĩnh không gian của tác phẩm. Cánh sen khổng lồ, đài sen đồ sộ tạo nên một cảnh tượng choáng ngợp, biểu thị sức sống mãnh liệt và sự vươn lên vượt bậc. Bông sen \"siêu\" này không chỉ là một loài hoa, mà là một biểu tượng tối thượng của vẻ đẹp thanh khiết và sự quật cường, nổi bật giữa khung cảnh (có thể là bùn lầy, mặt nước, hoặc một không gian huyền ảo).',
    '11.png',
    3800000.00000,
    1
  ),
(
    12,
    'Hạ Xanh',
    'tranh hoa',
    ' Tên gọi \"Hạ Xanh\" gợi lên hình ảnh một mùa hè ngập tràn sắc xanh của cây cối, lá cỏ dưới ánh nắng đặc trưng của mùa này. Bức tranh này chắc chắn sẽ mang đến cảm giác tươi mát, đầy sức sống và trong lành.',
    '12.png',
    50000000.00000,
    1
  ),
(
    13,
    'Sen hạ',
    'tranh hoa',
    'Bức tranh \"Sen Hạ\" là một khúc ca tràn đầy sức sống về vẻ đẹp của hoa sen khi vào mùa hè. Dưới ánh nắng vàng rực rỡ của ngày hạ, vô số bông sen hồng, trắng (hoặc màu khác) đang đua nhau khoe sắc, nở rộ và vươn mình đầy kiêu hãnh trên mặt nước. Những chiếc lá sen xanh mướt to tròn như những chiếc dù nhỏ che phủ mặt đầm, tạo nên một cảnh tượng tươi tốt và đầy sức sống, lột tả trọn vẹn sự sinh sôi nảy nở của thiên nhiên trong mùa hè.',
    '13.png',
    160000000.00000,
    1
  ),
(
    14,
    'Xuân sang',
    'tranh hoa',
    'Bức tranh \"Xuân sang\" khắc họa chùm hoa hồng rực rỡ sắc hồng và trắng, được thể hiện bằng nét cọ dày ấn tượng. Tác phẩm nổi bật với kết cấu sống động của cánh hoa và tương phản trên nền vàng ấm áp. Bức tranh toát lên vẻ tươi mới, tràn đầy sức sống, mang đậm không khí rộn ràng của mùa xuân.',
    '14.png',
    16000000.00000,
    1
  ),
(
    15,
    'Mẫu đơn trắng',
    'tranh hoa',
    'Bức tranh \"Mẫu đơn trắng\" lột tả vẻ đẹp thanh khiết và tinh khôi của những đóa mẫu đơn trắng. Tác phẩm nổi bật với cách thể hiện mềm mại, tinh tế trên nền có kết cấu độc đáo, mang gam màu trung tính. Tổng thể bức tranh mang đến cảm giác bình yên, thanh tao và sang trọng.',
    '15.png',
    32000000.00000,
    1
  ),
(
    16,
    'Tháng tư',
    'tranh tĩnh vật',
    'Bức tranh \"Tháng Tư\" là một tác phẩm sơn dầu tĩnh vật, khắc họa bình hoa với những bông hoa rực rỡ sắc vàng và trắng. Bức tranh nổi bật với nét cọ phóng khoáng, tạo kết cấu trên bình và nền tối, làm tôn lên vẻ bừng sáng của hoa. Tác phẩm mang đến cảm giác tươi vui, tràn đầy sức sống và hy vọng, đúng không khí tháng Tư.',
    '16.png',
    3200000000.00000,
    1
  ),
(
    17,
    'Nắng',
    'tranh tĩnh vật',
    'Bức tranh \"Nắng\" là một tác phẩm tĩnh vật rực rỡ, khắc họa bình hoa đầy những bông hướng dương vàng và hoa tím, được đặt dưới ánh sáng mạnh mẽ. Phong cách vẽ ấn tượng với nét cọ rõ ràng làm nổi bật sự bừng sáng của màu sắc dưới nắng. Bức tranh toát lên không khí tươi vui, ấm áp và tràn đầy năng lượng của một ngày đầy nắng.',
    '17.png',
    780000000.00000,
    1
  ),
(
    18,
    'Cà phê cùng hoa',
    'tranh tĩnh vật',
    'Bức tranh \"Cà Phê Cùng Hoa\" là một tác phẩm tĩnh vật nhẹ nhàng, khắc họa bình hoa đầy những bông hoa nhỏ màu tím bên cạnh một tách cà phê. Tranh được thể hiện theo phong cách ấn tượng với nét cọ mềm mại và bảng màu dịu dàng, tạo cảm giác yên bình, thư thái và ấm cúng.',
    '18.png',
    6000000.00000,
    1
  ),
(
    19,
    'Nắng cuối thu',
    'tranh tĩnh vật',
    'Bức tranh là tác phẩm tĩnh vật khắc họa ba bông hoa hướng dương rực rỡ trong một chiếc lọ thủy tinh trong suốt, bên cạnh có một quả cam. Tranh được vẽ theo phong cách tả thực nhưng mềm mại, tập trung vào việc thể hiện ánh sáng dịu nhẹ đặc trưng của những ngày cuối thu. Tác phẩm mang đến cảm giác yên bình, ấm áp và man mác.',
    '19.png',
    60000000.00000,
    1
  ),
(
    20,
    'Tĩnh vật hoa và trái',
    'tranh tĩnh vật',
    'Bức tranh là một tác phẩm tĩnh vật theo phong cách hiện đại, trừu tượng. Tranh khắc họa bình hoa và quả được đặt trong không gian nền và mặt bàn được phân chia thành các mảng màu và hình khối hình học. Sự kết hợp này tạo nên một bức tranh đầy màu sắc, sống động và mới mẻ.',
    '20.png',
    48000000.00000,
    1
  ),
(
    21,
    'Thiên mã',
    'tranh ngựa',
    'Bức tranh \"Thiên mã\" là tác phẩm trừu tượng đầy năng lượng, khắc họa hình ảnh những chú ngựa bằng các đường nét mạnh mẽ, uyển chuyển trên nền màu rực rỡ, pha trộn. Bức tranh toát lên vẻ năng động, mạnh mẽ và có chút huyền bí.',
    '21.png',
    4800000000.00000,
    1
  ),
(
    22,
    'Bảo mã truy phong',
    'tranh ngựa',
    'Bức tranh \"Bão mã Truy Phong\" là tác phẩm đầy năng lượng, khắc họa hình ảnh chú ngựa sáng màu đang phi nước đại với bờm tung bay trên nền màu nóng rực cháy. Bức tranh toát lên sức mạnh, tốc độ phi thường và vẻ đẹp hoang dã.',
    '22.png',
    500000000.00000,
    1
  ),
(
    23,
    'Độc mã thảo nguyên',
    'tranh ngựa',
    'Bức tranh \"Độc mã thảo nguyên\" là tác phẩm bán trừu tượng khắc họa hình ảnh một chú ngựa đứng đơn độc trên thảo nguyên rộng lớn, với vòng tròn lớn màu vàng/cam ở hậu cảnh. Ngựa được vẽ với các họa tiết độc đáo, toát lên vẻ cô độc, mạnh mẽ và hoang dã giữa không gian bao la.',
    '23.png',
    10000000.00000,
    1
  ),
(
    24,
    'Thảo nguyên',
    'tranh ngựa',
    'Bức tranh \"Trên thảo nguyên\" là tác phẩm trừu tượng đầy năng lượng. Tranh sử dụng các hình khối và mảng màu được phân mảnh, chồng lấn với đường viền mạnh mẽ, tạo nên bố cục phức tạp và đa dạng màu sắc. Tác phẩm gợi cảm giác về sự sống động hoặc không gian rộng lớn theo cách trừu tượng.',
    '24.png',
    12000000.00000,
    1
  ),
(
    25,
    'Ngũ mã tranh châu',
    'tranh ngựa',
    'Bức tranh \"Ngũ mã tranh châu\" là tác phẩm trừu tượng đầy năng lượng, khắc họa năm chú ngựa bằng các hình khối phân mảnh và đường nét mạnh mẽ, chồng lấn lên nhau. Với bảng màu rực rỡ, bức tranh toát lên tinh thần tranh đua, sức mạnh và sự sống động mãnh liệt.',
    '25.png',
    300000000.00000,
    1
  ),
(
    26,
    'Biển xanh cát vàng',
    'tranh phong cảnh',
    'Bức tranh là một tác phẩm trừu tượng sử dụng kỹ thuật đổ màu (pour painting) hoặc tương tự. Màu sắc chủ đạo là các sắc thái của màu xanh dương, xanh ngọc bích (thể hiện \"Biển Xanh\") hòa quyện với màu vàng ánh kim hoặc màu nâu vàng (thể hiện \"Cát Vàng\").',
    '26.png',
    5000000000.00000,
    1
  ),
(
    27,
    'Vượt qua giông bão',
    'tranh phong cảnh',
    'Bức tranh miêu tả một con thuyền nhỏ đang cố gắng vượt qua một cơn bão dữ dội trên biển. Biển được vẽ với những con sóng lớn, cuộn trào dữ dội, sử dụng nhiều sắc thái của màu xanh dương, trắng và xám để thể hiện sự hỗn loạn. Bầu trời đầy mây đen vần vũ, tạo cảm giác u ám và nguy hiểm. Con thuyền màu đỏ và xanh nổi bật giữa phong cảnh đầy bão tố, với lá cờ nhỏ tung bay trước gió mạnh, thể hiện sự kiên cường và nỗ lực. Tổng thể bức tranh truyền tải cảm giác về sự đối mặt với khó khăn và sức mạnh ý chí để vượt qua thử thách.',
    '27.png',
    370000000.00000,
    1
  ),
(
    28,
    'qqq',
    'tranh hoa',
    'qqq',
    '28.png',
    50000000.00000,
    1
  ),
(
    29,
    'Nhà ngoại',
    'tranh trừu tượng',
    'Bức tranh miêu tả một phong cảnh làng quê yên bình và tươi sáng. Bố cục tranh tập trung vào một ngôi nhà nhỏ màu trắng với mái ngói đỏ, nằm giữa những cánh đồng và cây cối xanh mướt. Hình ảnh cây cổ thụ lớn với tán lá vàng cam rực rỡ chiếm phần lớn phía bên trái tranh, tạo điểm nhấn ấm áp. Cánh đồng được vẽ với nhiều sắc thái của màu xanh lá cây, thể hiện sự trù phú.',
    '29.png',
    250000000.00000,
    1
  ),
(
    30,
    'sắc phố',
    'tranh trừu tượng',
    'Bức tranh \"Sắc Phố\" là một tác phẩm trừu tượng sử dụng màu sắc rực rỡ và kết cấu dày dặn. Bức tranh dường như khắc họa một cảnh quan đô thị hoặc con phố với nhiều ánh đèn và tòa nhà, nhưng không theo lối tả thực mà thông qua các mảng màu và nét vẽ chồng lớp. Các màu sắc ấm như vàng, cam, đỏ, hồng được sử dụng chủ đạo, xen kẽ với các tông màu lạnh hơn như xanh dương, tím, trắng và đen, tạo ra sự tương phản mạnh mẽ và cảm giác về ánh sáng nhộn nhịp của thành phố.',
    '30.png',
    8500000000.00000,
    1
  ),
(
    31,
    'Dòng chảy cảm xúc',
    'tranh trừu tượng',
    'Bức tranh trừu tượng \"Dòng chảy cảm xúc\" (Acrylic, 90x130cm) sử dụng bảng màu rực rỡ với các tông nóng xen kẽ lạnh, tạo nên bố cục đầy năng lượng. Tác phẩm thể hiện sự chuyển động, lớp lang và gợi lên nhiều cảm xúc đa dạng thông qua ngôn ngữ màu sắc.',
    '31.png',
    15000000.00000,
    1
  ),
(
    32,
    'Mùa hoa mã',
    'tranh ngựa',
    'Tác phẩm sử dụng sự kết hợp độc đáo của các tông màu lạnh như xanh dương, trắng, xám để tạo nền không gian, gợi cảm giác về bầu trời rộng lớn hoặc một thảo nguyên mênh mông. Trên nền đó, hình ảnh những chú ngựa hiện lên với các hình khối được tạo nên từ mảng màu và đường nét mạnh mẽ, đan xen các tông màu ấm nóng như vàng, cam, đỏ cùng nâu đất.',
    '32.png',
    230000000.00000,
    1
  ),
(
    33,
    'Cúc chi',
    'tranh tĩnh vật',
    'Tác phẩm khắc họa một bình hoa Cúc chi vàng rực rỡ được đặt trang trọng, làm trung tâm của bức tranh. Hàng trăm bông hoa nhỏ li ti, chi chít, tạo thành một khối lượng bồng bềnh, tràn đầy sức sống. Màu vàng tươi sáng của hoa nổi bật mạnh mẽ trên nền phông màu xanh lam hoặc xanh lục nhạt, tạo nên sự tương phản dịu dàng, làm nổi bật chủ thể chính. Chiếc bình có tông màu nâu đất mộc mạc, với kết cấu bề mặt được thể hiện khéo léo bằng nét cọ sơn dầu, góp phần tạo nên cảm giác gần gũi, chân thực cho bức tranh.',
    '33.png',
    52000000.00000,
    1
  ),
(
    34,
    'Sau vườn nhà',
    'tranh hoa',
    'Tranh tĩnh vật \"Sau Vườn Nhà\" là một tác phẩm nghệ thuật rực rỡ và sống động, được sáng tác vào năm 2024 dưới dạng độc bản. Bức tranh sử dụng chất liệu Sơn dầu cao cấp trên toan, đảm bảo độ bền và màu sắc tươi tắn theo thời gian, đi kèm khung sang trọng. Tác phẩm thuộc danh mục Tranh Hoa và Tranh Tĩnh Vật, thể hiện vẻ đẹp gần gũi và trù phú từ khu vườn thân thương.',
    '34.png',
    250000000.00000,
    1
  ),
(
    35,
    'Gánh mẹ',
    'tranh hoa',
    'Có những bức tranh không chỉ để ngắm nhìn bằng mắt, mà còn để cảm nhận bằng cả trái tim, để ký ức ùa về và dòng lệ chực trào. \"Gánh Mẹ\" là một tác phẩm như thế. Sáng tác vào năm 2024 trên chất liệu Acrylic, bức tranh thuộc danh mục Tranh Nghệ Thuật, Ngõ Nhỏ, Phố Nhỏ, nhưng câu chuyện nó kể thì vượt qua mọi không gian và thời gian, chạm đến sâu thẳm tâm hồn mỗi người con.',
    '35.png',
    9500000000.00000,
    1
  ),
(
    36,
    'Peony',
    'tranh hoa',
    'Tác phẩm là một bức chân dung cận cảnh tuyệt đẹp về bông hoa Mẫu Đơn màu hồng rực rỡ, chiếm trọn sự chú ý của người xem. Nghệ sĩ đã tài tình khắc họa vẻ đẹp lộng lẫy của từng cánh hoa với kết cấu dày dặn, uyển chuyển và sự chuyển màu tinh tế, từ sắc hồng đậm ở ngoài đến những tông nhạt dần vào trong. Phần nhụy hoa ở trung tâm được thể hiện chi tiết với các điểm chấm màu vàng cam, tạo nên một điểm nhấn sống động và nổi bật.',
    '36.png',
    2500000.00000,
    1
  ),
(
    37,
    'Mona Lisa Fake',
    'tranh trừu tượng',
    'Trong lịch sử nghệ thuật thế giới, nếu có một tác phẩm được công nhận rộng rãi nhất về sự nổi tiếng và sức hút đầy bí ẩn, thì đó chính là bức chân dung Mona Lisa. Được sáng tác vào thời kỳ đỉnh cao của kỷ nguyên Phục Hưng bởi thiên tài toàn năng Leonardo da Vinci, bức tranh không chỉ là một kiệt tác hội họa mà còn là một biểu tượng văn hóa toàn cầu.',
    '37.png',
    10000000000.00000,
    1
  ),
(
    38,
    'Tĩnh vật anh đào',
    'tranh tĩnh vật',
    '1 bức tranh tĩnh vật tinh tế mang màu sắc ưu buồn.',
    '38.png',
    2500000.00000,
    1
  ),
(
    39,
    'Một sớm bình yên',
    'tranh hoa',
    'Đúng như tên gọi, bức tranh mở ra trước mắt người xem một không gian ngập tràn sự tĩnh lặng và vẻ đẹp thanh bình của buổi sớm mai. Bối cảnh là một khu vườn hoặc cảnh quan thiên nhiên được thể hiện với phông nền mềm mại, mờ ảo như được bao phủ bởi sương sớm hoặc ánh sáng dịu nhẹ đầu ngày. Các mảng màu xanh lục, vàng, xám hòa quyện tạo nên một không gian nền êm dịu, thơ mộng.',
    '39.png',
    250000000.00000,
    1
  ),
(
    40,
    'Sớm tinh sương',
    'tranh tĩnh vật',
    'Tranh thể hiện bình hoa hoa thiên điểu thơ mộng dưới một buổi sáng sớm tinh sương với gam màu sang nhã và trong trẻo.',
    '40.png',
    25000000.00000,
    1
  ),
(
    41,
    'Phi nước đại #1',
    'tranh ngựa',
    'Tranh \"Phi nước đại #1\" là một tác phẩm đầy mãnh lực và giàu biểu cảm, thuộc seri tranh ngựa được sáng tác bằng chất liệu Sơn Dầu. Nằm trong danh mục Tranh Sơn Dầu và Tranh Ngựa, bức tranh hiện đã Đã Bán, thể hiện sự yêu thích và đánh giá cao của người yêu nghệ thuật đối với chủ đề này.',
    '41.png',
    50000000.00000,
    1
  ),
(
    42,
    'Độc hành',
    'tranh ngựa',
    'Tác phẩm khắc họa hình ảnh một nhân vật đầy phong thái đang ung dung trên lưng ngựa. Nhân vật đội chiếc mũ rộng vành đặc trưng, mang theo vũ khí, tư thế vững vàng, toát lên vẻ kiên quyết và độc lập. Chú ngựa bên cạnh được thể hiện với màu sắc tươi sáng hơn phông nền, dáng vẻ mạnh mẽ, sẵn sàng đồng hành trên mọi nẻo đường.',
    '42.png',
    15000000.00000,
    1
  ),
(
    43,
    'Vết xưa',
    'tranh trừu tượng',
    'Tác phẩm mang tên \"Vết xưa\" là một bức chân dung tĩnh tại và đầy chiều sâu, khắc họa hình ảnh một nhân vật nữ trong trang phục truyền thống, như một biểu tượng của quá khứ và những giá trị văn hóa bền vững. Đúng như tên gọi, bức tranh gợi lên sự hoài niệm về những nét đẹp xưa cũ vẫn còn vẹn nguyên theo dòng chảy thời gian.',
    '43.png',
    65000000.00000,
    1
  ),
(
    44,
    'Hạ vương',
    'tranh hoa',
    'Tác phẩm mang tên \"Hạ vương\" là một bức tranh biểu đạt đầy ấn tượng, sử dụng kỹ thuật vẽ giàu kết cấu và bảng màu rực rỡ để gợi lên vẻ đẹp và năng lượng đặc trưng của mùa hè. Trọng tâm của bức tranh là những bông hoa màu trắng tinh khôi cùng các nụ hoa đang vươn lên, ẩn mình giữa tán lá và cỏ cây được thể hiện với kết cấu dày dặn, nổi khối (impasto). Bề mặt tranh sống động với các lớp sơn chồng chất, tạo cảm giác chân thực về kết cấu của thực vật và tăng thêm chiều sâu thị giác.',
    '44.png',
    40000000.00000,
    1
  ),
(
    45,
    'Nghề vẽ',
    'tranh tĩnh vật',
    'Tác phẩm mang tên \"Nghề vẽ\" là một bức tranh tĩnh vật đầy ý nghĩa, trực tiếp tôn vinh những công cụ quen thuộc và tinh thần miệt mài của người họa sĩ. Bức tranh không miêu tả một cảnh tượng hoành tráng, mà tập trung vào những vật dụng bình dị làm nên quá trình sáng tạo nghệ thuật.',
    '45.png',
    80000000.00000,
    1
  ),
(
    46,
    'Mã điệu',
    'tranh ngựa',
    'Tác phẩm mang tên \"Mã điệu\" là một bức tranh đầy sức sống và tính biểu tượng, sử dụng ngôn ngữ hội họa để diễn tả nhịp điệu, vũ điệu và tinh thần mãnh liệt của loài ngựa.',
    '46.png',
    1000000000.00000,
    1
  ),
(
    47,
    'Sắc thắm',
    'tranh hoa',
    'Tác phẩm mang tên \"Sắc thắm\" là một bức tranh tĩnh vật hoa đầy ấn tượng, không chỉ về vẻ đẹp của chủ thể mà còn về kỹ thuật biểu đạt mạnh mẽ, gợi mở về chiều sâu của màu sắc và kết cấu trong hội họa.',
    '47.png',
    26000000.00000,
    1
  ),
(
    48,
    'Lặng',
    'tranh trừu tượng',
    'Tác phẩm mang tên \"Lặng\" là một bức tranh trừu tượng đầy sức gợi và chiều sâu, sử dụng ngôn ngữ màu sắc và kết cấu để dẫn dắt người xem vào không gian của sự bình yên và suy tư nội tâm. Đúng như tên gọi, bức tranh không ồn ào hay phô trương, mà trầm lắng,',
    '48.png',
    1900000000.00000,
    1
  ),
(
    49,
    'Kí ức',
    'tranh tĩnh vật',
    'Tác phẩm mang tên \"Ký ức\" là một bức tranh tĩnh vật đầy gợi cảm và ý nghĩa, sử dụng hình ảnh những vật dụng quen thuộc, gần gũi để dẫn dắt người xem vào không gian của hoài niệm và ký ức. Bức tranh không chỉ vẽ lại vật thể, mà còn vẽ lại những câu chuyện, những khoảnh khắc đã neo đậu trong dòng thời gian.',
    '49.png',
    2100000001.00000,
    1
  ),
(
    50,
    'Bạch mãqqq',
    'tranh ngựa',
    'Tác phẩm mang tên \"Bạch mã\" là một bức tranh đầy năng lượng, sử dụng ngôn ngữ đường nét phóng khoáng và màu sắc tối giản để khắc họa hình ảnh những chú ngựa trắng đang phi nước đại.',
    '50.png',
    63000000.00000,
    1
  ),
(
    51,
    'qqqq1',
    'tranh hoa',
    'qqqq',
    '51.png',
    11111.00000,
    1
  ),
(
    52,
    'cccccccccccc',
    'tranh trừu tượng',
    'luan',
    '52.png',
    10000.00000,
    1
  );
/*!40000 ALTER TABLE `tranh` ENABLE KEYS */
;
UNLOCK TABLES;

--
-- Normalize category data for table `tranh` -> `loai_sanpham`
--
INSERT IGNORE INTO `loai_sanpham` (`ten`)
SELECT DISTINCT `loai`
FROM `tranh`
WHERE `loai` IS NOT NULL
  AND TRIM(`loai`) <> '';

UPDATE `tranh` t
JOIN `loai_sanpham` l ON l.`ten` = t.`loai`
SET t.`loai_id` = l.`id`
WHERE t.`loai_id` IS NULL;

--
-- Table structure for table `phieunhap`
--
DROP TABLE IF EXISTS `phieunhap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `phieunhap` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ngaynhap` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_admin` int DEFAULT NULL,
  `tongtien` decimal(16, 5) DEFAULT '0.00000',
  `ghichu` text,
  PRIMARY KEY (`id`),
  KEY `fk_phieunhap_admin` (`id_admin`),
  CONSTRAINT `fk_phieunhap_admin` FOREIGN KEY (`id_admin`) REFERENCES `taikhoan` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;

--
-- Table structure for table `ctphieunhap`
--
DROP TABLE IF EXISTS `ctphieunhap`;
/*!40101 SET @saved_cs_client     = @@character_set_client */
;
/*!50503 SET character_set_client = utf8mb4 */
;
CREATE TABLE `ctphieunhap` (
  `idphieunhap` int NOT NULL,
  `idtranh` int NOT NULL,
  `soluong` int NOT NULL,
  `gianhap` decimal(16, 5) NOT NULL,
  PRIMARY KEY (`idphieunhap`, `idtranh`),
  KEY `fk_ctphieunhap_tranh` (`idtranh`),
  CONSTRAINT `fk_ctphieunhap_phieunhap` FOREIGN KEY (`idphieunhap`) REFERENCES `phieunhap` (`id`),
  CONSTRAINT `fk_ctphieunhap_tranh` FOREIGN KEY (`idtranh`) REFERENCES `tranh` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */
;
--
-- Dumping routines for database 'webbantranh'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */
;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */
;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */
;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */
;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */
;
-- Dump completed on 2025-12-29 23:10:51
-- Add Quantity and Cost Price to Product table
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS soluong INT DEFAULT 0;
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS gia_von DECIMAL(16,5) DEFAULT 0;
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS loinhuan DECIMAL(5,2) DEFAULT 20;

-- Create Import Slip table
CREATE TABLE IF NOT EXISTS phieunhap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ngaynhap TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_admin INT,
    tongtien DECIMAL(16,5) DEFAULT 0,
    ghichu TEXT,
    FOREIGN KEY (id_admin) REFERENCES taikhoan(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Create Import Detail table
CREATE TABLE IF NOT EXISTS ctphieunhap (
    idphieunhap INT,
    idtranh INT,
    soluong INT,
    gianhap DECIMAL(16,5),
    PRIMARY KEY (idphieunhap, idtranh),
    FOREIGN KEY (idphieunhap) REFERENCES phieunhap(id),
    FOREIGN KEY (idtranh) REFERENCES tranh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Product category table (dynamic category management)
CREATE TABLE IF NOT EXISTS loai_sanpham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(255) NOT NULL UNIQUE,
    mota TEXT NULL,
    trangthai TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Migrate existing category values from tranh.loai into loai_sanpham
INSERT IGNORE INTO loai_sanpham (ten)
SELECT DISTINCT loai
FROM tranh
WHERE loai IS NOT NULL AND loai <> '';

-- Normalize category relation on product table
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS loai_id INT NULL;
SET @idx_exists := (
    SELECT COUNT(1)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'tranh'
      AND index_name = 'idx_tranh_loai_id'
);
SET @idx_sql := IF(@idx_exists = 0, 'CREATE INDEX idx_tranh_loai_id ON tranh(loai_id)', 'SELECT 1');
PREPARE idx_stmt FROM @idx_sql;
EXECUTE idx_stmt;
DEALLOCATE PREPARE idx_stmt;

-- Backfill loai_id from existing loai text
UPDATE tranh t
JOIN loai_sanpham l ON l.ten = t.loai
SET t.loai_id = l.id
WHERE t.loai_id IS NULL;

-- Optional FK (keeps compatibility because loai_id is nullable)
SET @fk_exists := (
    SELECT COUNT(1)
    FROM information_schema.table_constraints
    WHERE constraint_schema = DATABASE()
      AND table_name = 'tranh'
      AND constraint_name = 'fk_tranh_loai'
      AND constraint_type = 'FOREIGN KEY'
);
SET @fk_sql := IF(@fk_exists = 0,
    'ALTER TABLE tranh ADD CONSTRAINT fk_tranh_loai FOREIGN KEY (loai_id) REFERENCES loai_sanpham(id)',
    'SELECT 1');
PREPARE fk_stmt FROM @fk_sql;
EXECUTE fk_stmt;
DEALLOCATE PREPARE fk_stmt;
