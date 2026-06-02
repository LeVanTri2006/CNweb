-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 11, 2026 lúc 03:48 PM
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
-- Cơ sở dữ liệu: `cnweb`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_anh_tour`
--

CREATE TABLE `bang_anh_tour` (
  `id` int(11) NOT NULL,
  `id_tour` int(11) NOT NULL COMMENT 'Liên kết với bang_tour_du_lich',
  `duong_dan_anh` varchar(255) NOT NULL COMMENT 'URL của ảnh'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_anh_tour`
--

INSERT INTO `bang_anh_tour` (`id`, `id_tour`, `duong_dan_anh`) VALUES
(1, 1, 'uploads/1764769330_chua-cau-hoi-an.jpg'),
(2, 1, 'uploads/1764769330_kinh-nghiem-du-lich-da-nang-hue-hoi-an-top-banner.jpg'),
(3, 1, 'uploads/1764769330_DD(ĐN)-1720777366540-ca547cbddfa1.jpg'),
(4, 1, 'uploads/1764769330_thoi-gian-cau-rong-phun-lua-da-nang.jpg'),
(7, 2, 'uploads/1765040794_368893-tour-phu-quoc-3n2d-grand-world-cau-ca-ngam-san-ho-bay-tphcm.jpg'),
(8, 2, 'uploads/1765040794_banner-grand-world-phu-quoc.jpg'),
(9, 2, 'uploads/1765040794_Grand-World-Phu-Quoc-2.jpg'),
(10, 2, 'uploads/1765040794_ho-chi-minh-phu-quoc-tron-goi-3n2d-vietjet-air-660e67a75e071-848x477.jpg'),
(11, 2, 'uploads/1765040794_SNORKELING-DIVING-SPOTS-IN-PHU-QUOC.jpg'),
(12, 2, 'uploads/1765040794_tour-phu-quoc-ivivu-2.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_dat_tour`
--

CREATE TABLE `bang_dat_tour` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_tour` int(11) NOT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `ngay_khoi_hanh` date NOT NULL,
  `so_nguoi_lon` int(11) DEFAULT 1,
  `so_tre_em` int(11) DEFAULT 0,
  `tong_tien` decimal(15,0) NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` int(11) DEFAULT 0 COMMENT '0: Chờ xác nhận, 1: Đã xác nhận, 2: Hủy',
  `ngay_dat` datetime DEFAULT current_timestamp(),
  `trang_thai_thanh_toan` int(11) DEFAULT 0 COMMENT '0: Chưa TT, 1: Đã TT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_dat_tour`
--

INSERT INTO `bang_dat_tour` (`id`, `id_user`, `id_tour`, `ho_ten`, `email`, `so_dien_thoai`, `dia_chi`, `ngay_khoi_hanh`, `so_nguoi_lon`, `so_tre_em`, `tong_tien`, `ghi_chu`, `trang_thai`, `ngay_dat`, `trang_thai_thanh_toan`) VALUES
(21, 2, 1, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-12', 1, 0, 5000000, '', 0, '2025-12-11 22:24:25', 0),
(22, 2, 1, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-13', 1, 0, 5000000, '', 0, '2025-12-11 22:25:43', 0),
(23, 2, 1, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-13', 1, 0, 5000000, '', 0, '2025-12-11 22:27:51', 0),
(24, 2, 1, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-13', 1, 0, 5000000, '', 0, '2025-12-11 22:33:41', 0),
(25, 2, 2, 'Lê Văn Sỹ ', 'let00884@gmail.com', '0775109883', 'Đà Nẵng ', '2025-12-13', 1, 0, 6000000, '', 0, '2025-12-11 23:40:48', 0),
(26, 2, 2, 'Lê Văn Trí', 'let00884@gmail.com', '0775109883', 'Đà Nẵng', '2025-12-14', 1, 0, 5000, '', 0, '2025-12-12 01:55:50', 0),
(27, 5, 2, 'tram', 'lthiyentram170923@gmail.com', '0702633512', 'đà nẵng', '2025-12-12', 1, 0, 50000, '', 0, '2025-12-12 22:37:21', 0),
(28, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-18', 1, 0, 50000, '', 0, '2025-12-14 10:21:46', 0),
(30, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-18', 1, 0, 50000, '', 0, '2025-12-15 16:20:19', 0),
(31, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-19', 1, 0, 50000, '', 0, '2025-12-15 20:19:46', 0),
(32, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 00:21:09', 0),
(33, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 00:21:41', 0),
(34, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-25', 1, 0, 5000, '', 0, '2025-12-23 00:25:17', 0),
(35, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-19', 1, 0, 5000, '', 0, '2025-12-23 00:29:27', 0),
(36, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-19', 1, 0, 5000, '', 1, '2025-12-23 00:30:17', 0),
(37, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-27', 1, 0, 5000, '', 1, '2025-12-23 01:08:21', 0),
(38, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-26', 1, 0, 5000, '', 1, '2025-12-23 01:15:01', 0),
(39, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-19', 1, 0, 5000, '', 0, '2025-12-23 01:26:21', 0),
(40, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-02', 1, 0, 5000, '', 0, '2025-12-23 01:27:43', 0),
(41, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-25', 1, 0, 5000, '', 0, '2025-12-23 04:23:34', 0),
(42, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2025-12-26', 1, 0, 5000, '', 0, '2025-12-23 04:24:55', 0),
(43, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 23:10:20', 0),
(44, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-25', 1, 0, 5000, '', 0, '2025-12-23 23:10:43', 0),
(45, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-26', 1, 0, 5000, '', 0, '2025-12-23 23:14:34', 0),
(46, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-25', 1, 0, 5000, '', 0, '2025-12-23 23:22:07', 0),
(47, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-25', 1, 0, 5000, '', 0, '2025-12-23 23:25:16', 0),
(48, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 23:25:37', 0),
(49, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 23:35:51', 0),
(50, 2, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2025-12-24', 1, 0, 5000, '', 0, '2025-12-23 23:36:37', 0),
(52, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-10', 1, 0, 5000, '', 0, '2026-01-08 04:58:38', 0),
(53, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-09', 1, 0, 5000, '', 0, '2026-01-08 04:59:44', 0),
(54, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-31', 1, 0, 5000, '', 2, '2026-01-08 05:04:02', 0),
(55, 2, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-17', 1, 0, 5000, '', 2, '2026-01-08 05:06:52', 0),
(56, 4, 2, 'Lê Văn A', 'let00884@gmail.com', '0922486441', 'Đà Nẵng', '2026-01-23', 1, 0, 5000, '', 0, '2026-01-09 08:31:51', 0),
(57, 3, 2, 'jjisdf', 'trilv.24it@vku.udn.vn', '980240234023', 'dfgfgdfg', '2026-04-11', 1, 0, 5000, '', 0, '2026-04-08 00:59:55', 0),
(58, 3, 2, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'CHỢ KẾ XUYÊN - BÌNH TRUNG,HUYỆN THĂNG BÌNH,QUẢNG NAM', '2026-04-11', 1, 0, 5000, 'fdfsfds', 0, '2026-04-09 00:19:56', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_dich_vu_tour`
--

CREATE TABLE `bang_dich_vu_tour` (
  `id` int(11) NOT NULL,
  `id_tour` int(11) NOT NULL,
  `noi_dung` varchar(255) NOT NULL COMMENT 'VD: Xe đưa đón, Vé máy bay...',
  `loai_dich_vu` enum('bao_gom','khong_bao_gom') NOT NULL COMMENT 'Phân loại dịch vụ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_dich_vu_tour`
--

INSERT INTO `bang_dich_vu_tour` (`id`, `id_tour`, `noi_dung`, `loai_dich_vu`) VALUES
(62, 1, 'Khách sạn 3-4 sao (2 khách/phòng)', 'bao_gom'),
(63, 1, 'Ăn theo chương trình (Sáng, Trưa, Tối)', 'bao_gom'),
(64, 1, 'Vé tham quan & Xe đưa đón máy lạnh', 'bao_gom'),
(65, 1, 'Vé máy bay khứ hồi', 'khong_bao_gom'),
(66, 1, 'Chi phí cá nhân, giặt ủi, điện thoại', 'khong_bao_gom'),
(67, 1, 'Tiền tip cho HDV và lái xe', 'khong_bao_gom'),
(122, 2, 'Khách sạn 3-4 sao (2 khách/phòng).', 'bao_gom'),
(123, 2, 'Các bữa ăn theo chương trình (2 bữa sáng, 3 bữa chính, 1 bữa ăn trên tàu)', 'bao_gom'),
(124, 2, 'Tàu câu cá, dụng cụ lặn ngắm san hô (kính lặn, áo phao).', 'bao_gom'),
(125, 2, 'Xe du lịch đời mới đưa đón tham quan theo lịch trình.', 'bao_gom'),
(126, 2, 'Vé tham quan các điểm trong chương trình (trừ các điểm tự túc).', 'bao_gom'),
(127, 2, 'Vé máy bay khứ hồi (HCM - Phú Quốc).', 'khong_bao_gom'),
(128, 2, 'Vé vào cổng các khu vui chơi giải trí tốn phí riêng tại Grand World (Bảo tàng Gấu, Tinh hoa Việt Nam...).', 'khong_bao_gom'),
(129, 2, 'Chi phí cá nhân (giặt ủi, điện thoại, nước uống ngoài chương trình).', 'khong_bao_gom'),
(130, 2, 'Thuế VAT và tiền Tip cho HDV, tài xế.', 'khong_bao_gom');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_diem_noi_bat`
--

CREATE TABLE `bang_diem_noi_bat` (
  `id` int(11) NOT NULL,
  `id_tour` int(11) NOT NULL,
  `noi_dung` varchar(255) NOT NULL COMMENT 'VD: Tham quan Cầu Vàng'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_diem_noi_bat`
--

INSERT INTO `bang_diem_noi_bat` (`id`, `id_tour`, `noi_dung`) VALUES
(39, 1, 'Tham quan Cầu Vàng nổi tiếng trên Bà Nà Hills'),
(40, 1, 'Khám phá phố cổ Hội An với hàng ngàn đèn lồng'),
(41, 1, 'Tắm biển tại bãi biển Mỹ Khê - 1 trong 6 bãi biển đẹp nhất hành tinh'),
(42, 1, 'Được chơi khinh khí cầu'),
(67, 2, 'Check-in tại Grand World - '),
(68, 2, 'Trải nghiệm làm ngư dân: Câu cá và lặn ngắm rạn san hô rực rỡ sắc màu tại Nam Đảo.'),
(69, 2, 'Thưởng thức hải sản tươi ngon và các món đặc sản như Gỏi cá trích, Bún quậy.'),
(70, 2, 'Tham quan các làng nghề truyền thống nổi tiếng: Ngọc trai, Nước mắm, Hồ tiêu.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_lich_trinh_tour`
--

CREATE TABLE `bang_lich_trinh_tour` (
  `id` int(11) NOT NULL,
  `id_tour` int(11) NOT NULL,
  `ngay_thu` int(11) NOT NULL COMMENT 'Ngày 1, Ngày 2...',
  `tieu_de` varchar(255) NOT NULL COMMENT 'Tiêu đề ngày (VD: TP.HCM - Đà Nẵng)',
  `danh_sach_hoat_dong` text NOT NULL COMMENT 'Các hoạt động trong ngày (lưu dạng văn bản hoặc JSON)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_lich_trinh_tour`
--

INSERT INTO `bang_lich_trinh_tour` (`id`, `id_tour`, `ngay_thu`, `tieu_de`, `danh_sach_hoat_dong`) VALUES
(28, 1, 1, 'Ngày 1: TP.HCM - Đà Nẵng - Check-in', '[\"05:00 Xe và HDV đón quý khách tại điểm hẹn, khởi hành đi sân bay Tân Sơn Nhất.\",\"07:30 Đáp chuyến bay đi Đà Nẵng (vé máy bay tự túc).\",\"09:00 Đến sân bay Đà Nẵng, HDV đón đoàn về khách sạn.\",\"12:00 Dùng bữa trưa tại nhà hàng với đặc sản Mỳ Quảng.\",\"14:00 Tham quan Ngũ Hành Sơn và làng nghề đá Non Nước.\",\"16:00 Tắm biển tại bãi biển Mỹ Khê.\",\"18:00 Dùng bữa tối tại nhà hàng hải sản. Tự do khám phá Đà Nẵng về đêm.\"]'),
(29, 1, 2, 'Ngày 2: Bà Nà Hills - Cầu Vàng', '[\"07:00 Ăn sáng tại khách sạn.\",\"08:00 Khởi hành đi Bà Nà Hills.\",\"09:00 Trải nghiệm cáp treo Bà Nà dài nhất thế giới.\"]'),
(30, 1, 3, 'Ngày 3: Hội An - TP.HCM', '[\"07:00 Ăn sáng, trả phòng khách sạn. Khởi hành đi Hội An.\",\"09:00 Tham quan phố cổ Hội An: Chùa Cầu, Hội quán Phúc Kiến, Nhà cổ.\",\"11:00 Tự do mua sắm và chụp hình tại phố cổ.\"]'),
(40, 2, 1, 'TP.HCM - Phú Quốc - Khám phá Grand World', '[\"07:00 HDV đón quý khách tại sân bay Tân Sơn Nhất, làm thủ tục bay đi Phú Quốc.\",\"09:30 Xe đón đoàn tại sân bay Phú Quốc, đưa đi tham quan Dinh Cậu - biểu tượng tâm linh của người dân đảo.\",\"11:30 Dùng bữa trưa với đặc sản Gỏi cá trích. Về khách sạn nhận phòng nghỉ ngơi.\",\"15:30 Khởi hành đi Bắc Đảo, tham quan Grand World. Quý khách tự do check-in dòng sông Venice, tham quan Bảo tàng Gấu Teddy (vé tự túc).\",\"18:00 Dùng bữa tối tại nhà hàng trong khu Grand World.\",\"21:30 Thưởng thức show diễn thực cảnh đa phương tiện \'Sắc màu Venice\' hoành tráng. Xe đưa đoàn về lại khách sạn.\"]'),
(41, 2, 2, 'Ngày 2: Câu cá - Lặn ngắm san hô - Bãi Sao', '[\"07:30 Ăn sáng tại khách sạn. Xe đưa đoàn tiến về phía Nam Đảo.\",\"09:00 Lên tàu du lịch ra khơi. Quý khách trổ tài câu cá giữa biển khơi và trải nghiệm lặn ngắm san hô (trang bị áo phao, kính lặn, ống thở).\",\"12:00 Dùng bữa trưa \'chiến lợi phẩm\' ngay trên tàu với các món ăn dân dã miền biển.\",\"14:30 Tàu cập bến. Xe đưa đoàn đến Bãi Sao - bãi biển cát trắng mịn đẹp nhất Phú Quốc. Tự do tắm biển và thư giãn.\",\"16:30 Tham quan Di tích lịch sử Nhà tù Phú Quốc và Chùa Hộ Quốc.\",\"18:30 Ăn tối tại thị trấn Dương Đông. Tự do khám phá Chợ đêm Phú Quốc.\"]'),
(42, 2, 3, 'Tham quan làng nghề - TP.HCM', '[\"07:00 Ăn sáng, trả phòng khách sạn.\",\"08:30 Tham quan cơ sở nuôi cấy Ngọc Trai, Vườn tiêu Suối Đá và Nhà thùng nước mắm truyền thống.\",\"10:30 Ghé cơ sở sản xuất Rượu Sim, mua sắm đặc sản làm quà.\",\"11:30 Dùng bữa trưa nhẹ (Bún Quậy hoặc Cơm niêu).\",\"13:00 Xe đưa đoàn ra sân bay Phú Quốc, làm thủ tục bay về TP.HCM. Kết thúc hành trình\"]');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bang_tour_du_lich`
--

CREATE TABLE `bang_tour_du_lich` (
  `id` int(11) NOT NULL,
  `ten_tour` varchar(255) NOT NULL COMMENT 'Tên Tour từ form',
  `dia_diem` varchar(100) NOT NULL COMMENT 'Địa điểm (VD: Đà Nẵng)',
  `thoi_gian` varchar(50) NOT NULL COMMENT 'Thời gian (VD: 3 ngày 2 đêm)',
  `gia_nguoi_lon` decimal(10,0) NOT NULL COMMENT 'Giá vé người lớn',
  `gia_tre_em` decimal(10,0) DEFAULT 0 COMMENT 'Giá vé trẻ em (nếu có)',
  `danh_muc` varchar(50) DEFAULT NULL COMMENT 'Loại tour (Khám phá, Nghỉ dưỡng...)',
  `anh_dai_dien` varchar(255) NOT NULL COMMENT 'Đường dẫn ảnh đại diện',
  `danh_gia` float DEFAULT 5 COMMENT 'Điểm đánh giá (mặc định 5.0)',
  `so_luot_danh_gia` int(11) DEFAULT 0 COMMENT 'Số người đánh giá',
  `so_nguoi_toi_da` int(11) DEFAULT 20 COMMENT 'Giới hạn số khách',
  `mo_ta_chi_tiet` text DEFAULT NULL COMMENT 'Mô tả chi tiết tour',
  `diem_khoi_hanh` varchar(100) DEFAULT NULL COMMENT 'Điểm khởi hành (VD: Hà Nội)',
  `diem_ket_thuc` varchar(100) DEFAULT NULL COMMENT 'Điểm kết thúc',
  `do_tuoi_toi_thieu` int(11) DEFAULT 0 COMMENT 'Tuổi tối thiểu tham gia',
  `chinh_sach_huy` text DEFAULT NULL COMMENT 'Chính sách hủy tour',
  `trang_thai` tinyint(1) DEFAULT 1 COMMENT '1: Hiển thị (Published), 0: Ẩn',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bang_tour_du_lich`
--

INSERT INTO `bang_tour_du_lich` (`id`, `ten_tour`, `dia_diem`, `thoi_gian`, `gia_nguoi_lon`, `gia_tre_em`, `danh_muc`, `anh_dai_dien`, `danh_gia`, `so_luot_danh_gia`, `so_nguoi_toi_da`, `mo_ta_chi_tiet`, `diem_khoi_hanh`, `diem_ket_thuc`, `do_tuoi_toi_thieu`, `chinh_sach_huy`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Tour Đà Nẵng - Hội An - Bà Nà Hills  ', 'Quảng Bình', '3 ngày 2 đêm', 5000000, 2500000, 'Khám phá', 'uploads/DD(ĐN)-1720777366540-ca547cbddfa1.jpg', 4.5, 40, 15, 'Khám phá vẻ đẹp của miền Trung Việt Nam với hành trình đầy màu sắc qua Đà Nẵng - thành phố đáng sống, Hội An - phố cổ thơ mộng và Bà Nà Hills - khu du lịch nổi tiếng với cầu Vàng nằm trên bàn tay khổng lồ. Tour kết hợp hoàn hảo giữa nghỉ dưỡng biển, tham quan văn hóa và vui chơi giải trí.', 'TP.HCM', 'TP.HCM', 2, 'Hủy trước 15 ngày (phí 0%), 7-14 ngày (phí 50%), <7 ngày (phí 100%).>', 1, '2025-12-03 13:42:10', '2025-12-06 17:07:46'),
(2, 'Tour Phú Quốc 3N2Đ:HCM - Grand World - Câu Cá - Lặn Ngắm San Hô    ', 'Phú Quốc', '3 ngày 2 đêm', 5000, 2500, 'Khám phá', 'uploads/366871-tour-phu-quoc-3n2d-grand-world-cau-ca-lan-ngam-san-ho.jpg', 4.9, 220, 20, 'Hành trình 3 ngày 2 đêm đưa quý khách đến với \"Đảo Ngọc\" Phú Quốc thiên đường. Tour kết hợp trải nghiệm văn hóa bản địa, khám phá đại dương bao la với hoạt động câu cá, lặn ngắm san hô đầy thú vị và lạc lối trong không gian lễ hội bất tận tại \"Thành phố không ngủ\" Grand World. Chuyến đi hứa hẹn mang lại những phút giây thư giãn tuyệt vời và những bức hình check-in triệu like.', 'TP.HCM', 'TP.HCM', 1, 'Hủy trước ngày khởi hành 20 ngày: Hoàn 100% phí. Hủy từ 10-19 ngày: Phí 50%. Hủy từ 5-9 ngày: Phí 70%. Hủy trong vòng 4 ngày hoặc không đến: Phí 100%. (Không áp dụng Lễ/Tết)', 1, '2025-12-06 17:06:33', '2025-12-19 16:32:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_faq`
--

CREATE TABLE `tbl_faq` (
  `id` int(11) NOT NULL,
  `cau_hoi` varchar(500) NOT NULL COMMENT 'Câu hỏi',
  `tra_loi` text NOT NULL COMMENT 'Câu trả lời',
  `an_hien` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1: Hiển thị, 0: Ẩn',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_faq`
--

INSERT INTO `tbl_faq` (`id`, `cau_hoi`, `tra_loi`, `an_hien`, `ngay_tao`) VALUES
(1, 'Làm thế nào để đặt tour?', 'Bạn chọn tour yêu thích, nhấn \"Đặt ngay\", điền thông tin và thanh toán trực tuyến. Chúng tôi sẽ xác nhận qua email trong vòng 24 giờ.', 1, '2026-05-10 14:17:37'),
(2, 'Chính sách hoàn tiền khi hủy tour như thế nào?', 'Hủy trước 15 ngày: hoàn 100%. Hủy từ 7-14 ngày: phí 50%. Hủy trong 7 ngày hoặc không đến: không hoàn tiền.', 1, '2026-05-10 14:17:37'),
(3, 'Tôi có thể thay đổi ngày khởi hành sau khi đặt không?', 'Có, bạn có thể đổi ngày khởi hành trước 7 ngày, phí đổi lịch là 200.000đ/người. Liên hệ hotline để được hỗ trợ.', 1, '2026-05-10 14:17:37'),
(4, 'Giá tour đã bao gồm thuế VAT chưa?', 'Giá tour hiển thị trên website đã bao gồm thuế VAT và các phí dịch vụ. Không phát sinh thêm chi phí ẩn.', 1, '2026-05-10 14:17:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_lien_he`
--

CREATE TABLE `tbl_lien_he` (
  `id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL COMMENT 'Họ và tên',
  `email` varchar(150) NOT NULL COMMENT 'Email liên hệ',
  `so_dt` varchar(15) NOT NULL COMMENT 'Số điện thoại',
  `chu_de` enum('tour','payment','booking','feedback','other') NOT NULL DEFAULT 'other' COMMENT 'Chủ đề',
  `noi_dung` text NOT NULL COMMENT 'Nội dung yêu cầu',
  `trang_thai` enum('chua_xu_ly','dang_xu_ly','da_xu_ly') NOT NULL DEFAULT 'chua_xu_ly' COMMENT 'Trạng thái xử lý',
  `ngay_gui` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_lien_he`
--

INSERT INTO `tbl_lien_he` (`id`, `ho_ten`, `email`, `so_dt`, `chu_de`, `noi_dung`, `trang_thai`, `ngay_gui`) VALUES
(1, 'Phạm Khả Minh Nguyên', 'ltri50647@gmail.com', '0765756756756', 'tour', 'etrtertert', 'da_xu_ly', '2026-05-10 15:11:08');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(4) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `sdt` varchar(20) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0: Hoạt động, 1: Bị khoá'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `name`, `email`, `sdt`, `pass`, `role`, `is_locked`) VALUES
(1, 'Lê Văn Trí', 'ltri50647@gmail.com', '0922486441', 'Tri12345', 1, 0),
(2, 'Lê Văn A', 'let00884@gmail.com', '0775109883', 'Tri12345@', 0, 0),
(3, 'Lê Thị Yến Trâm', 'ltri0116@gmail.com', '0702633512', '12345', 0, 0),
(4, 'Nguyễn Phúc An', 'ltri37850@gmail.com', '0923123123', '12345', 0, 0),
(5, 'tram', 'lthiyentram170923@gmail.com', '0702633512', '123456789', 0, 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bang_anh_tour`
--
ALTER TABLE `bang_anh_tour`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tour` (`id_tour`);

--
-- Chỉ mục cho bảng `bang_dat_tour`
--
ALTER TABLE `bang_dat_tour`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tour` (`id_tour`),
  ADD KEY `fk_booking_user` (`id_user`);

--
-- Chỉ mục cho bảng `bang_dich_vu_tour`
--
ALTER TABLE `bang_dich_vu_tour`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tour` (`id_tour`);

--
-- Chỉ mục cho bảng `bang_diem_noi_bat`
--
ALTER TABLE `bang_diem_noi_bat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tour` (`id_tour`);

--
-- Chỉ mục cho bảng `bang_lich_trinh_tour`
--
ALTER TABLE `bang_lich_trinh_tour`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tour` (`id_tour`);

--
-- Chỉ mục cho bảng `bang_tour_du_lich`
--
ALTER TABLE `bang_tour_du_lich`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `tbl_faq`
--
ALTER TABLE `tbl_faq`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `tbl_lien_he`
--
ALTER TABLE `tbl_lien_he`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bang_anh_tour`
--
ALTER TABLE `bang_anh_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `bang_dat_tour`
--
ALTER TABLE `bang_dat_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT cho bảng `bang_dich_vu_tour`
--
ALTER TABLE `bang_dich_vu_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT cho bảng `bang_diem_noi_bat`
--
ALTER TABLE `bang_diem_noi_bat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT cho bảng `bang_lich_trinh_tour`
--
ALTER TABLE `bang_lich_trinh_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT cho bảng `bang_tour_du_lich`
--
ALTER TABLE `bang_tour_du_lich`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `tbl_faq`
--
ALTER TABLE `tbl_faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `tbl_lien_he`
--
ALTER TABLE `tbl_lien_he`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bang_anh_tour`
--
ALTER TABLE `bang_anh_tour`
  ADD CONSTRAINT `bang_anh_tour_ibfk_1` FOREIGN KEY (`id_tour`) REFERENCES `bang_tour_du_lich` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bang_dat_tour`
--
ALTER TABLE `bang_dat_tour`
  ADD CONSTRAINT `bang_dat_tour_ibfk_1` FOREIGN KEY (`id_tour`) REFERENCES `bang_tour_du_lich` (`id`),
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`id_user`) REFERENCES `tbl_user` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bang_dich_vu_tour`
--
ALTER TABLE `bang_dich_vu_tour`
  ADD CONSTRAINT `bang_dich_vu_tour_ibfk_1` FOREIGN KEY (`id_tour`) REFERENCES `bang_tour_du_lich` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bang_diem_noi_bat`
--
ALTER TABLE `bang_diem_noi_bat`
  ADD CONSTRAINT `bang_diem_noi_bat_ibfk_1` FOREIGN KEY (`id_tour`) REFERENCES `bang_tour_du_lich` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bang_lich_trinh_tour`
--
ALTER TABLE `bang_lich_trinh_tour`
  ADD CONSTRAINT `bang_lich_trinh_tour_ibfk_1` FOREIGN KEY (`id_tour`) REFERENCES `bang_tour_du_lich` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
