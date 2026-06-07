CREATE DATABASE k17mobile_shop;
USE k17mobile_shop;
-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 14, 2020 lúc 03:00 PM
-- Phiên bản máy phục vụ: 10.4.8-MariaDB
-- Phiên bản PHP: 7.3.11

SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `mobile_shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(255) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`) VALUES
(1, 'Creator'),
(2, 'Technich'),
(3, 'Star Wars'),
(4, 'City'),
(5, 'Friends'),
(6, 'Architecture'),
(7, 'Duplo');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `prd_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `prd_name` varchar(255) NOT NULL,
  `prd_image` varchar(255) NOT NULL,
  `prd_price` int(11) UNSIGNED NOT NULL,
  `prd_warranty` varchar(255) NOT NULL,
  `prd_accessories` varchar(255) NOT NULL,
  `prd_new` varchar(255) NOT NULL,
  `prd_promotion` varchar(255) NOT NULL,
  `prd_status` int(1) NOT NULL,
  `prd_featured` int(1) NOT NULL,
  `prd_details` text NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`prd_id`, `cat_id`, `prd_name`, `prd_image`, `prd_price`, `prd_warranty`, `prd_accessories`, `prd_new`, `prd_promotion`, `prd_status`, `prd_featured`, `prd_details`) VALUES
(1, 1, 'Lego Creator Volkswagen Beetle', 'product-1.png', 2490000, '950 chi tiết', 'Hướng dẫn lắp ráp, phụ kiện', 'Từ 16 tuổi', 'Phiên bản đặc biệt', 1, 1, 'Bộ Lego Creator Volkswagen Beetle với thiết kế hoài cổ và chi tiết chân thực, phù hợp trưng bày.'),
(2, 1, 'Lego Creator Modular Bookshop', 'product-2.png', 4290000, '2500 chi tiết', 'Hướng dẫn, sticker', 'Từ 16 tuổi', 'Miễn phí vận chuyển', 1, 1, 'Mô hình Lego Creator cuốn sách và quán cà phê với không gian chi tiết và đồ nội thất đẹp mắt.'),
(3, 1, 'Lego Creator Sunset Track Racer', 'product-3.png', 1690000, '799 chi tiết', 'Hướng dẫn, phụ kiện', 'Từ 9 tuổi', 'Giảm giá 10%', 1, 0, 'Xe đua Lego Creator với khả năng biến hình thành xe thể thao hoặc truck nhỏ gọn.'),
(4, 1, 'Lego Creator Ferris Wheel', 'product-4.png', 3990000, '2200 chi tiết', 'Hướng dẫn, trang trí', 'Từ 16 tuổi', 'Bộ quà tặng', 1, 0, 'Vòng quay đu quay Lego Creator đa năng với động cơ quay tay và cabin chi tiết.'),
(5, 1, 'Lego Creator Deep Sea Creatures', 'product-5.png', 1190000, '671 chi tiết', 'Hướng dẫn', 'Từ 9 tuổi', 'Tặng túi phụ kiện', 0, 0, 'Bộ Lego Creator khám phá sinh vật biển với các mẫu sinh động và màu sắc sinh động.'),
(6, 2, 'Lego Technic Porsche 911 RSR', 'product-6.png', 12900000, '1580 chi tiết', 'Hộp, sách hướng dẫn', 'Từ 16 tuổi', 'Bảo hành lắp ráp 1 đổi 1', 1, 1, 'Mô hình Lego Technic chân thực với hệ dẫn động và bộ số bánh răng chuyển động.'),
(7, 2, 'Lego Technic Bugatti Chiron', 'product-7.png', 19900000, '3599 chi tiết', 'Hộp, sách hướng dẫn', 'Từ 16 tuổi', 'Phiên bản giới hạn', 1, 1, 'Bộ Lego Technic Bugatti Chiron với động cơ piston, hệ truyền động và khung khớp nối.'),
(8, 2, 'Lego Technic Lamborghini Sian', 'product-8.png', 21900000, '3696 chi tiết', 'Hộp, sách hướng dẫn', 'Từ 18 tuổi', 'Tặng móc khóa', 1, 0, 'Xe đua Lego Technic Lamborghini Sian với chi tiết động cơ, cánh gió và lốp đường đua.'),
(9, 2, 'Lego Technic Rescue Helicopter', 'product-9.png', 3190000, '921 chi tiết', 'Hướng dẫn, phụ kiện', 'Từ 10 tuổi', 'Giảm 5%', 1, 0, 'Trực thăng cứu hộ Lego Technic với cánh quạt quay và móc cứu hộ hoạt động.'),
(10, 2, 'Lego Technic Tow Truck', 'product-10.png', 1990000, '883 chi tiết', 'Hướng dẫn, phụ kiện', 'Từ 9 tuổi', 'Tặng sticker', 0, 0, 'Xe cứu hộ Lego Technic với cần cẩu nâng hạ, bánh xe xoay và hệ thống cơ khí.'),
(11, 3, 'Lego Star Wars X-wing Starfighter', 'product-11.png', 3990000, '1480 chi tiết', 'Hướng dẫn, mini figure', 'Từ 10 tuổi', 'Bộ quà mini', 1, 1, 'Phi thuyền X-wing Lego Star Wars với cockpit mở, cánh có thể gập và mini figure Luke Skywalker.'),
(12, 3, 'Lego Star Wars Millennium Falcon', 'product-12.png', 7990000, '1351 chi tiết', 'Hướng dẫn, mini figures', 'Từ 10 tuổi', 'Tặng poster', 1, 0, 'Mô hình Lego Star Wars Millennium Falcon huyền thoại với khoang tàu và bàn điều khiển chi tiết.'),
(13, 3, 'Lego Star Wars TIE Fighter', 'product-13.png', 2590000, '708 chi tiết', 'Hướng dẫn, mini figure', 'Từ 9 tuổi', 'Miễn phí ship', 1, 0, 'Máy bay TIE Fighter Lego Star Wars với cánh tròn đặc trưng và chân đỡ thân thiện.'),
(14, 3, 'Lego Star Wars AT-AT Walker', 'product-14.png', 10900000, '1357 chi tiết', 'Hướng dẫn, mini figures', 'Từ 10 tuổi', 'Giảm 7%', 1, 0, 'Chân bộ binh AT-AT đồ sộ của Star Wars với cơ chế di chuyển độc đáo và khoang tải.'),
(15, 3, 'Lego Star Wars R2-D2', 'product-15.png', 3890000, '2314 chi tiết', 'Hướng dẫn', 'Từ 10 tuổi', 'Phiên bản đặc biệt', 0, 0, 'Robot R2-D2 Lego Star Wars mô phỏng chuyển động và chi tiết thân máy tinh xảo.'),
(16, 4, 'Lego City Police Station', 'product-16.png', 2790000, '894 chi tiết', 'Hướng dẫn, mini figures', 'Từ 7 tuổi', 'Giảm 10%', 1, 1, 'Trạm cảnh sát Lego City đầy đủ với xe tuần tra, trực thăng và hệ thống an ninh.'),
(17, 4, 'Lego City Fire Station', 'product-17.png', 2190000, '746 chi tiết', 'Hướng dẫn, mini figures', 'Từ 7 tuổi', 'Tặng cờ cảnh sát', 1, 0, 'Trạm cứu hỏa Lego City với xe cứu hỏa, xe thang và đài chỉ huy hiện đại.'),
(18, 4, 'Lego City Cargo Train', 'product-18.png', 2390000, '665 chi tiết', 'Hướng dẫn, đường ray', 'Từ 8 tuổi', 'Miễn phí phụ kiện', 1, 0, 'Tàu hàng Lego City kèm đường ray, toa hàng và trạm xe lửa sôi động.'),
(19, 4, 'Lego City Ocean Explorer', 'product-19.png', 1890000, '1006 chi tiết', 'Hướng dẫn, mini figures', 'Từ 8 tuổi', 'Bộ quà tặng', 1, 0, 'Tàu thám hiểm đại dương Lego City với trực thăng, thuyền cứu hộ và khung tàu chi tiết.'),
(20, 4, 'Lego City Ice Cream Truck', 'product-20.png', 1170000, '430 chi tiết', 'Hướng dẫn, mini figures', 'Từ 6 tuổi', 'Giảm 5%', 1, 0, 'Xe kem Lego City dễ thương với cửa bán đồ, nhà hàng di động và nhân vật vui nhộn.'),
(21, 5, 'Lego Friends Heartlake School', 'product-21.png', 2990000, '1615 chi tiết', 'Hướng dẫn, mini figures', 'Từ 8 tuổi', 'Quà tặng nhỏ', 1, 1, 'Trường học Heartlake Lego Friends với lớp học, sân chơi và nhiều chi tiết đời sống học đường.'),
(22, 5, 'Lego Friends Olivia''s House', 'product-22.png', 1790000, '1337 chi tiết', 'Hướng dẫn, mini figures', 'Từ 8 tuổi', 'Tặng phụ kiện', 1, 0, 'Ngôi nhà Lego Friends đầy màu sắc với vườn, phòng khách và xe hơi nhỏ.'),
(23, 5, 'Lego Friends Adventure Camp', 'product-23.png', 1490000, '840 chi tiết', 'Hướng dẫn, phụ kiện', 'Từ 8 tuổi', 'Miễn phí ship', 1, 0, 'Trại hè Lego Friends với cắm trại, thuyền kayak và cảnh quan thiên nhiên.'),
(24, 6, 'Lego Architecture Skyline Collection', 'product-24.png', 2590000, '1975 chi tiết', 'Hướng dẫn, poster', 'Từ 12 tuổi', 'Phiên bản kolektor', 1, 0, 'Bộ Lego Architecture gồm các biểu tượng thành phố nổi tiếng cho trang trí bàn làm việc.'),
(25, 6, 'Lego Architecture Sydney Opera House', 'product-25.png', 1590000, '1332 chi tiết', 'Hướng dẫn, poster', 'Từ 12 tuổi', 'Giảm 8%', 0, 0, 'Mô hình Sydney Opera House trong bộ Lego Architecture với kiến trúc đầy ấn tượng.'),
(26, 7, 'Lego Duplo My First Number Train', 'product-26.png', 890000, '26 chi tiết', 'Hướng dẫn', 'Từ 2 tuổi', 'An toàn cho bé', 1, 1, 'Đoàn tàu số Lego Duplo cho bé tập đếm và làm quen với màu sắc an toàn.'),
(27, 7, 'Lego Duplo Town Submarine Adventure', 'product-27.png', 1200000, '40 chi tiết', 'Hướng dẫn', 'Từ 2 tuổi', 'Phù hợp gia đình', 1, 0, 'Chuyến phiêu lưu du thuyền dưới nước Lego Duplo với sinh vật biển và nhân vật đáng yêu.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comment`
--

CREATE TABLE `comments` (
  `comm_id` int(11) NOT NULL,
  `prd_id` int(11) NOT NULL,
  `comm_name` varchar(255) NOT NULL,
  `comm_mail` varchar(255) NOT NULL,
  `comm_date` datetime NOT NULL,
  `comm_details` text NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `comment`
--

INSERT INTO `comments` (`comm_id`, `prd_id`, `comm_name`, `comm_mail`, `comm_date`, `comm_details`) VALUES
(1, 1, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(2, 2, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(3, 3, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(4, 4, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(5, 5, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(6, 6, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(7, 7, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(8, 8, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(9, 9, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(10, 10, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(11, 11, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(12, 12, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(13, 13, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(14, 14, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(15, 15, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(16, 16, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(17, 17, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(18, 18, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(19, 19, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(20, 20, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(21, 21, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(22, 22, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(23, 23, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(24, 24, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(25, 25, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(26, 26, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời'),
(27, 27, 'Nguyễn Văn A', 'nguyenvana@gmail.com', '2018-12-12 20:59:56', 'Đây thực sự là một sản phẩm tuyệt vời');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `users_id` int(11) NOT NULL,
  `user_full` varchar(255) NOT NULL,
  `user_mail` varchar(255) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `user_level` int(1) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `users` (`users_id`, `user_full`, `user_mail`, `user_pass`, `user_level`) VALUES
(1, 'Administrator', 'admin@gmail.com', '123456', 1),
(2, 'Nguyễn Van A', 'nguyenvana@gmail.com', '123456', 2),
(3, 'Nguyễn Van B', 'nguyenvanb@gmail.com', '123456', 2),
(4, 'Nguyễn Van C', 'nguyenvanc@gmail.com', '123456', 2),
(5, 'Nguyễn Van D', 'nguyenvand@gmail.com', '123456', 2);


CREATE TABLE IF NOT EXISTS `customers` (

  `cus_id` int(11) NOT NULL AUTO_INCREMENT,

  `cus_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,

  `cus_email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,

  `cus_phone` varchar(15) COLLATE utf8_unicode_ci NOT NULL,

  `cus_address` varchar(128) COLLATE utf8_unicode_ci NOT NULL,

  `cus_password` varchar(40) COLLATE utf8_unicode_ci NOT NULL,

  `created` int(11) NOT NULL,

  PRIMARY KEY (`cus_id`)

) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=19 ;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`),
  ADD UNIQUE KEY `cat_name` (`cat_name`);

--
-- Chỉ mục cho bảng `comment`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comm_id`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`prd_id`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`users_id`),
  ADD UNIQUE KEY `user_mail` (`user_mail`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT;

-- usersusers
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `comm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `product`
--
ALTER TABLE `product`
  MODIFY `prd_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

ALTER TABLE `product`
	ADD CONSTRAINT FK_CateProduct FOREIGN KEY(cat_id) REFERENCES  category(cat_id);
	

--
-- Cấu trúc bảng cho bảng `Orders`
--
CREATE TABLE `Orders` (
    `order_id` int(11) NOT NULL AUTO_INCREMENT,
    `OrderNumber` int(11) NOT NULL,
	`user_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
	`user_email` varchar(50) COLLATE utf8_bin NOT NULL,
	`user_phone` varchar(20) COLLATE utf8_bin NOT NULL,
	`status` tinyint(4) NOT NULL DEFAULT '0',
	`amount` decimal(15,4) NOT NULL DEFAULT '0.0000',
	`created` int(11) NOT NULL DEFAULT '0',
    PRIMARY KEY (`order_id`)
);
--
-- Cấu trúc bảng cho bảng `OrderDetail`
--
CREATE TABLE IF NOT EXISTS `OrderDetail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `prd_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '0',
  `price` decimal(15,4) NOT NULL DEFAULT '0.0000',
  PRIMARY KEY (`id`),
  CONSTRAINT FK_Detail_Order FOREIGN KEY (`order_id`) REFERENCES Orders(`order_id`),
  CONSTRAINT FK_Detail_Product FOREIGN KEY (`prd_id`) REFERENCES product(`prd_id`)

) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=6 ;

ALTER TABLE comments 
ADD CONSTRAINT fk_comments_product 
FOREIGN KEY (prd_id) REFERENCES product(prd_id);

ALTER TABLE category
ADD cat_status TINYINT(1) NOT NULL DEFAULT 0;