-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 16, 2025 lúc 01:32 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shopee`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

CREATE TABLE `danhmuc` (
  `id` int(11) NOT NULL,
  `tendanhmuc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `tendanhmuc`) VALUES
(1, 'ADIDAS'),
(2, 'NIKE'),
(3, 'UNIQLO'),
(4, 'KAPPA'),
(5, 'DIOR'),
(6, 'CHANEL'),
(7, 'GUCCI');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diachi`
--

CREATE TABLE `diachi` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi` varchar(255) NOT NULL,
  `macdinh` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi_id` int(11) DEFAULT NULL,
  `ngay` datetime NOT NULL DEFAULT current_timestamp(),
  `tongtien` float NOT NULL DEFAULT 0,
  `ghichu` varchar(255) DEFAULT NULL,
  `trangthai` tinyint(1) NOT NULL,
  `phuongthucthanhtoan` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`id`, `nguoidung_id`, `diachi_id`, `ngay`, `tongtien`, `ghichu`, `trangthai`, `phuongthucthanhtoan`) VALUES
(12, 6, NULL, '2025-12-16 17:24:59', 2800000, 'hà nội', 3, 1),
(13, 1, NULL, '2025-12-16 17:27:01', 1780000, 'sài gòn', 3, 2),
(14, 6, NULL, '2025-12-16 19:28:29', 1800000, 'hà nội', 3, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhangct`
--

CREATE TABLE `donhangct` (
  `id` int(11) NOT NULL,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `dongia` float NOT NULL DEFAULT 0,
  `soluong` int(11) NOT NULL DEFAULT 1,
  `thanhtien` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donhangct`
--

INSERT INTO `donhangct` (`id`, `donhang_id`, `mathang_id`, `dongia`, `soluong`, `thanhtien`) VALUES
(14, 12, 37, 400000, 1, 400000),
(15, 12, 28, 1800000, 1, 1800000),
(16, 12, 32, 600000, 1, 600000),
(17, 13, 42, 1200000, 1, 1200000),
(18, 13, 40, 580000, 1, 580000),
(19, 14, 30, 1400000, 1, 1400000),
(20, 14, 37, 400000, 1, 400000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mathang`
--

CREATE TABLE `mathang` (
  `id` int(11) NOT NULL,
  `tenmathang` varchar(255) NOT NULL,
  `size` varchar(50) NOT NULL DEFAULT '',
  `mota` text DEFAULT NULL,
  `giagoc` float NOT NULL DEFAULT 0,
  `giaban` float NOT NULL DEFAULT 0,
  `soluongton` int(11) NOT NULL DEFAULT 0,
  `hinhanh` varchar(255) DEFAULT NULL,
  `danhmuc_id` int(11) NOT NULL,
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `luotmua` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mathang`
--

INSERT INTO `mathang` (`id`, `tenmathang`, `size`, `mota`, `giagoc`, `giaban`, `soluongton`, `hinhanh`, `danhmuc_id`, `luotxem`, `luotmua`) VALUES
(26, 'Áo thun ADIDAS Originals Adicolor - White', '', '<p>Khách hàng lưu ý đọc kỹ hướng dẫn :, - giặt tay mặt ngoài áo, - giặt xong phơi , bỏ tủ thì treo lên KO XẾP ÁO, SẢN PHẨM QUẦN ÁO SHOP KO NHẬN HỖ TRỢ .</p>', 1400000, 950000, 10, 'images/products/d2.jpg', 1, 7, 0),
(27, 'Áo khoác thể thao adidas kẻ sọc thời trang năng động', '', 'Áo khoác thể thao adidas kẻ sọc cao cấp CHÍNH HÃNG với nhiều màu sắc như : Đỏ , xanh biển, đen, xanh navy, Chất liệu : vải dù cao cấp chính hãng tạo ...', 1400000, 1400000, 34, 'images/products/d3.jpg', 1, 0, 0),
(28, 'Áo Khoác Nam Adidas Originals Premium Collegiate Bomber Jacket', '', 'chính hãng GIÁ TỐT từ thương hiệu Thời trang Adidas nổi tiếng', 2000000, 1800000, 20, 'images/products/d4.webp', 1, 1, 1),
(29, 'Áo Polo Nam Adidas Club Tennis Piqué', '', 'Được thiết kế với phong cách cổ điển, áo polo Adidas Club này mang đến cho bạn sự tự tin và thoải mái khi chơi tennis. Chất liệu vải piqué mềm mại, ...', 2000000, 1700000, 5, 'images/products/d5.webp', 1, 1, 0),
(30, 'Áo thun có cổ quần vợt Nam Club 3-Stripe Polo Tennis', '', 'Thể hiện phong cách thể thao năng động của bạn trên sân với Áo Polo Nam Adidas Club Tennis 3-Stripes. Thiết kế cổ polo hai khuy hiện đại kết hợp công .', 1600000, 1400000, 33, 'images/products/d6.jpg', 1, 1, 1),
(31, 'KAPPA áo khoác thun nam', '', ' Áo khoác thun nam Kappa.- Dáng slimfit ôm vừa vặn, có thêm nón trùm đầu tiện lợi và thời trang.- Chất liệu: Cotton và Nylon.', 300000, 250000, 33, 'images/products/k1.webp', 4, 1, 0),
(32, 'Kappa áo thun nam KPCSATD50M 393', '', 'Áo thun Kappa màu đen mạnh mẽ, cá tính đến từ Bộ sưu tập BANDA với chất liệu Cotton co giãn tốt, thấm hút mồ hôi hiệu quả, thoáng mát và mang lại độ ...', 600000, 600000, 23, 'images/products/k2.jpg', 4, 1, 1),
(33, 'ÁO KHOÁC KAPPA SPORTS JACKET', '', 'ÁO KHOÁC KAPPA SPORTS JACKET', 300000, 300000, 33, 'images/products/k3.jpeg', 4, 0, 0),
(34, 'KAPPA áo khoác thun nam', '', 'KAPPA áo khoác thun nam', 300000, 300000, 33, 'images/products/k4.webp', 4, 0, 0),
(35, 'Áo tennis Nike NikeCourt Dri', '', 'Áo tennis Nike NikeCourt Dri', 400000, 350000, 42, 'images/products/n1.webp', 2, 1, 0),
(36, 'Áo Nike Printed Black', '', 'Áo Nike Printed Black', 500000, 500000, 32, 'images/products/n2.webp', 2, 0, 0),
(37, 'Áo Thun Nam Nike Dri-FIT UV Hyverse Men\'s Short-Sleeve Fitness', '', 'Áo Thun Nam Nike Dri-FIT UV Hyverse Men\'s Short-Sleeve Fitness', 400000, 400000, 5, 'images/products/n3.webp', 2, 1, 2),
(38, 'Áo Khoác Thể Thao Nam Nike Dri-Fit Foam Hooded Versatile', '', 'Áo Khoác Thể Thao Nam Nike Dri-Fit Foam Hooded Versatile', 890000, 800000, 34, 'images/products/n4.webp', 2, 0, 0),
(39, 'Áo tennis Uniqlo Federer Thượng Hải Master 2018', '', 'Áo tennis Uniqlo Federer Thượng Hải Master 2018', 700000, 700000, 4, 'images/products/u1.webp', 3, 0, 0),
(40, 'Áo tennis Uniqlo Nishikori Wimbledon 2015', '', 'Áo tennis Uniqlo Nishikori Wimbledon 2015', 800000, 580000, 45, 'images/products/u2.webp', 3, 0, 1),
(41, 'ÁO CHRISTIAN DIOR OBLIQUE T SHIRT BLACK', '', 'ÁO CHRISTIAN DIOR OBLIQUE T SHIRT BLACK', 1200000, 1000000, 5, 'images/products/di1.webp', 5, 0, 0),
(42, 'Áo Phông Nam Dior Black With Logo Printed Tshirt', '', 'Áo Phông Nam Dior Black With Logo Printed Tshirt', 1320000, 1200000, 5, 'images/products/di2.webp', 5, 1, 1),
(43, 'Áo nam Chanel hàng hiệu siêu cấp ', '', 'Áo nam Chanel hàng hiệu siêu cấp ', 700000, 700000, 8, 'images/products/c1.jpg', 6, 0, 0),
(44, 'KAPPA áo khoác thun nam', '', 'HGF', 300000, 300000, 3, 'images/products/h12.jpg', 7, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `sodienthoai` varchar(10) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `loai` tinyint(4) NOT NULL DEFAULT 3,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  `hinhanh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`id`, `email`, `sodienthoai`, `matkhau`, `hoten`, `loai`, `trangthai`, `hinhanh`) VALUES
(1, 'abc@abc.com', '0988994683', '900150983cd24fb0d6963f7d28e17f72', 'Long Xuyên', 1, 1, 'doraemon.jpg'),
(2, 'def@abc.com', '11111111', '900150983cd24fb0d6963f7d28e17f72', 'Mèo máy Doraemon', 2, 1, 'avatar.jpg'),
(3, 'ghi@abc.com', '0988994685', '900150983cd24fb0d6963f7d28e17f72', 'Nhân viên GHI', 2, 1, NULL),
(4, 'kh1@gmail.com', '0988994686', '900150983cd24fb0d6963f7d28e17f72', 'Nguyễn Thị Thu An', 3, 1, NULL),
(5, 'kh2@gmail.com', '0988994687', '900150983cd24fb0d6963f7d28e17f72', 'Hồ Xuân Minh', 3, 1, NULL),
(6, 'huybuile212322@gmail.com', '0933442234', '202cb962ac59075b964b07152d234b70', 'huy', 3, 1, 'messi1.png'),
(7, 'admin1@gmail.com', '09334422', '202cb962ac59075b964b07152d234b70', 'huy', 3, 1, NULL),
(8, 'admin109@gmail.com', '09334422', '202cb962ac59075b964b07152d234b70', 'huy5', 3, 1, NULL),
(9, 'huybuile22234@gmail.com', '0933442223', '202cb962ac59075b964b07152d234b70', 'huy333', 3, 1, NULL),
(10, 'huybuile2212322@gmail.com', '09334422', '202cb962ac59075b964b07152d234b70', 'huy', 3, 1, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `diachi`
--
ALTER TABLE `diachi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`),
  ADD KEY `diachi_id` (`diachi_id`);

--
-- Chỉ mục cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donhang_id` (`donhang_id`),
  ADD KEY `mathang_id` (`mathang_id`);

--
-- Chỉ mục cho bảng `mathang`
--
ALTER TABLE `mathang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `danhmuc_id` (`danhmuc_id`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `diachi`
--
ALTER TABLE `diachi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `mathang`
--
ALTER TABLE `mathang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `diachi`
--
ALTER TABLE `diachi`
  ADD CONSTRAINT `diachi_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `donhangct`
--
ALTER TABLE `donhangct`
  ADD CONSTRAINT `donhangct_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `donhangct_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `mathang`
--
ALTER TABLE `mathang`
  ADD CONSTRAINT `mathang_ibfk_1` FOREIGN KEY (`danhmuc_id`) REFERENCES `danhmuc` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
