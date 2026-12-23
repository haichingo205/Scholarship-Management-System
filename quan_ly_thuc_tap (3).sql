-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2026 at 07:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quan_ly_thuc_tap`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `MA_ADMIN` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `HO_TEN` varchar(100) NOT NULL,
  `EMAIL` varchar(100) DEFAULT NULL,
  `SDT` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`MA_ADMIN`, `MA_TK`, `HO_TEN`, `EMAIL`, `SDT`) VALUES
('AD001', 'TK001', 'PGS. TS. Trần Minh Nam', 'nam.tm@ctu.edu.vn', '0292 3831 301'),
('AD002', 'TK002', 'ThS. Nguyễn Bửu Điền', 'dien.nb@ctu.edu.vn', '0292 3831 302');

-- --------------------------------------------------------

--
-- Table structure for table `bao_cao_thuc_tap`
--

CREATE TABLE `bao_cao_thuc_tap` (
  `MA_BC` varchar(10) NOT NULL,
  `MA_SV` varchar(10) NOT NULL,
  `TIEU_DE` varchar(200) NOT NULL,
  `NOI_DUNG` text DEFAULT NULL,
  `FILE_DINH_KEM` varchar(255) DEFAULT NULL,
  `NGAY_NOP` date NOT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Da nop'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bao_cao_thuc_tap`
--

INSERT INTO `bao_cao_thuc_tap` (`MA_BC`, `MA_SV`, `TIEU_DE`, `NOI_DUNG`, `FILE_DINH_KEM`, `NGAY_NOP`, `TRANG_THAI`) VALUES
('BC001', 'B2110013', 'Báo cáo thực tập: Xây dựng API cho hệ thống bán hàng', 'Tổng hợp công việc 10 tuần tại Mê Kông Soft.', NULL, '2025-12-25', 'Da nop'),
('BC002', 'B2110014', 'Báo cáo thực tập: Phân tích yêu cầu hệ thống ERP', 'Mô tả quy trình và kết quả triển khai module kho.', NULL, '2026-05-20', 'Da nop'),
('BC003', 'B2110015', 'Báo cáo thực tập: Mô hình dự báo doanh thu', 'Kết quả thực nghiệm mô hình hồi quy.', NULL, '2026-07-25', 'Da nop'),
('BC004', 'B2110012', 'Báo cáo thực tập: Vận hành hệ thống giám sát mạng', 'Triển khai Zabbix cho 30 thiết bị.', NULL, '2025-12-26', 'Da nop'),
('BC005', 'B2110001', 'Báo cáo giữa kỳ: Phát triển API Laravel', 'Tiến độ 55% so với kế hoạch.', NULL, '2026-11-12', 'Da nop'),
('BC006', 'B2110004', 'Báo cáo giữa kỳ: Giám sát hệ thống bằng Zabbix', 'Hoàn thành cấu hình giám sát cho 20 thiết bị.', NULL, '2026-11-14', 'Da nop');

-- --------------------------------------------------------

--
-- Table structure for table `dang_ky_thuc_tap`
--

CREATE TABLE `dang_ky_thuc_tap` (
  `MA_DANG_KY` varchar(10) NOT NULL,
  `MA_SV` varchar(10) NOT NULL,
  `MA_TIN` varchar(10) NOT NULL,
  `MA_DOT` varchar(10) NOT NULL,
  `MA_GV_DUYET` varchar(10) DEFAULT NULL,
  `NGAY_DANG_KY` date NOT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Cho duyet',
  `NGAY_DUYET` date DEFAULT NULL,
  `GHI_CHU` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dang_ky_thuc_tap`
--

INSERT INTO `dang_ky_thuc_tap` (`MA_DANG_KY`, `MA_SV`, `MA_TIN`, `MA_DOT`, `MA_GV_DUYET`, `NGAY_DANG_KY`, `TRANG_THAI`, `NGAY_DUYET`, `GHI_CHU`) VALUES
('DK001', 'B2110001', 'TIN001', 'DOT004', 'GV001', '2026-08-20', 'Da duyet', '2026-08-25', NULL),
('DK002', 'B2110002', 'TIN004', 'DOT004', 'GV002', '2026-08-21', 'Da duyet', '2026-08-26', NULL),
('DK003', 'B2110003', 'TIN005', 'DOT004', 'GV003', '2026-08-21', 'Da duyet', '2026-08-26', NULL),
('DK004', 'B2110004', 'TIN003', 'DOT004', 'GV004', '2026-08-22', 'Da duyet', '2026-08-27', NULL),
('DK005', 'B2110005', 'TIN002', 'DOT004', 'GV001', '2026-08-22', 'Da duyet', '2026-08-27', NULL),
('DK006', 'B2110006', 'TIN004', 'DOT004', 'GV002', '2026-08-23', 'Da duyet', '2026-08-28', NULL),
('DK007', 'B2110007', 'TIN005', 'DOT004', NULL, '2026-09-01', 'Cho duyet', NULL, NULL),
('DK008', 'B2110008', 'TIN006', 'DOT004', 'GV004', '2026-08-24', 'Da duyet', '2026-08-29', NULL),
('DK009', 'B2110009', 'TIN007', 'DOT004', NULL, '2026-09-02', 'Cho duyet', NULL, NULL),
('DK010', 'B2110010', 'TIN004', 'DOT004', 'GV002', '2026-08-25', 'Tu choi', '2026-08-30', 'Chưa đủ số tín chỉ tích lũy.'),
('DK011', 'B2110011', 'TIN007', 'DOT004', 'GV003', '2026-08-26', 'Da duyet', '2026-08-31', NULL),
('DK012', 'B2110012', 'TIN003', 'DOT004', NULL, '2026-09-03', 'Cho duyet', NULL, NULL),
('DK013', 'B2110013', 'TIN001', 'DOT001', 'GV001', '2025-08-20', 'Da duyet', '2025-08-25', NULL),
('DK014', 'B2110014', 'TIN004', 'DOT002', 'GV002', '2026-01-20', 'Da duyet', '2026-01-25', NULL),
('DK015', 'B2110015', 'TIN005', 'DOT003', 'GV003', '2026-06-05', 'Da duyet', '2026-06-10', NULL),
('DK016', 'B2110012', 'TIN006', 'DOT001', 'GV004', '2025-08-22', 'Da duyet', '2025-08-27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia_thuc_tap`
--

CREATE TABLE `danh_gia_thuc_tap` (
  `MA_DG` varchar(10) NOT NULL,
  `MA_BC` varchar(10) NOT NULL,
  `MA_GV` varchar(10) NOT NULL,
  `DIEM` decimal(4,2) DEFAULT NULL,
  `NHAN_XET` text DEFAULT NULL,
  `NGAY_DANH_GIA` date NOT NULL
) ;

--
-- Dumping data for table `danh_gia_thuc_tap`
--

INSERT INTO `danh_gia_thuc_tap` (`MA_DG`, `MA_BC`, `MA_GV`, `DIEM`, `NHAN_XET`, `NGAY_DANH_GIA`) VALUES
('DG001', 'BC001', 'GV001', 8.50, 'Báo cáo rõ ràng, hoàn thành tốt công việc được giao.', '2025-12-30'),
('DG002', 'BC002', 'GV002', 8.00, 'Nắm vững quy trình nghiệp vụ, cần trình bày kết quả chi tiết hơn.', '2026-05-25'),
('DG003', 'BC003', 'GV003', 9.00, 'Mô hình hiệu quả, báo cáo có chiều sâu.', '2026-07-30'),
('DG004', 'BC004', 'GV004', 7.50, 'Hoàn thành yêu cầu, cần bổ sung phần đánh giá rủi ro.', '2025-12-30');

-- --------------------------------------------------------

--
-- Table structure for table `doanh_nghiep`
--

CREATE TABLE `doanh_nghiep` (
  `MA_DN` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `TEN_DN` varchar(150) NOT NULL,
  `DIA_CHI` varchar(200) DEFAULT NULL,
  `EMAIL` varchar(100) DEFAULT NULL,
  `SDT` varchar(15) DEFAULT NULL,
  `WEBSITE` varchar(100) DEFAULT NULL,
  `NGUOI_LIEN_HE` varchar(100) DEFAULT NULL,
  `LINH_VUC` varchar(100) DEFAULT NULL,
  `MO_TA` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doanh_nghiep`
--

INSERT INTO `doanh_nghiep` (`MA_DN`, `MA_TK`, `TEN_DN`, `DIA_CHI`, `EMAIL`, `SDT`, `WEBSITE`, `NGUOI_LIEN_HE`, `LINH_VUC`, `MO_TA`) VALUES
('DN001', 'TK021', 'Công ty TNHH Phần mềm Mê Kông', '12 Nguyễn Văn Cừ, Ninh Kiều, Cần Thơ', 'hr@mekongsoft.example', '0292 3811 111', 'https://mekongsoft.example', 'Nguyễn Thanh Sơn', 'Phát triển phần mềm', 'Gia công và phát triển phần mềm cho thị trường Nhật, Mỹ.'),
('DN002', 'TK022', 'Trung tâm Công nghệ Thông tin Tây Đô', '45 Trần Hưng Đạo, Ninh Kiều, Cần Thơ', 'lienhe@taydo-it.example', '0292 3822 222', 'https://taydo-it.example', 'Lâm Thị Hồng', 'Hạ tầng - Viễn thông', 'Cung cấp dịch vụ hạ tầng mạng và điện toán đám mây.'),
('DN003', 'TK023', 'Công ty CP Giải pháp Số Hậu Giang', '88 Võ Nguyên Giáp, Vị Thanh, Hậu Giang', 'tuyendung@hgdigital.example', '0293 3833 333', 'https://hgdigital.example', 'Trần Quốc Việt', 'Giải pháp doanh nghiệp', 'Triển khai ERP, ứng dụng di động cho doanh nghiệp vừa và nhỏ.'),
('DN004', 'TK024', 'Công ty TNHH Dữ liệu & AI Cửu Long', '5 Lê Lợi, Cái Khế, Cần Thơ', 'hello@cuulong-ai.example', '0292 3844 444', 'https://cuulong-ai.example', 'Phạm Ngọc Lan', 'Dữ liệu - Trí tuệ nhân tạo', 'Phân tích dữ liệu, xây dựng mô hình AI cho nông nghiệp và tài chính.'),
('DN005', 'TK025', 'Công ty CP Hạ tầng Mạng Phương Nam', '200 Cách Mạng Tháng 8, Cần Thơ', 'nhansu@phuongnam-net.example', '0292 3855 555', 'https://phuongnam-net.example', 'Võ Minh Hiếu', 'Mạng - An toàn thông tin', 'Thiết kế, vận hành hệ thống mạng và giám sát an ninh.');

-- --------------------------------------------------------

--
-- Table structure for table `dot_thuc_tap`
--

CREATE TABLE `dot_thuc_tap` (
  `MA_DOT` varchar(10) NOT NULL,
  `MA_NAM_HOC` varchar(10) NOT NULL,
  `MA_ADMIN` varchar(10) NOT NULL,
  `TEN_DOT` varchar(100) NOT NULL,
  `NGAY_BAT_DAU` date NOT NULL,
  `NGAY_KET_THUC` date NOT NULL,
  `HOC_KY` varchar(10) DEFAULT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Sap dien ra'
) ;

--
-- Dumping data for table `dot_thuc_tap`
--

INSERT INTO `dot_thuc_tap` (`MA_DOT`, `MA_NAM_HOC`, `MA_ADMIN`, `TEN_DOT`, `NGAY_BAT_DAU`, `NGAY_KET_THUC`, `HOC_KY`, `TRANG_THAI`) VALUES
('DOT001', 'NH2526', 'AD001', 'Đợt Thực tập HK1 (2025–2026)', '2025-08-15', '2025-12-30', 'HK1', 'Da ket thuc'),
('DOT002', 'NH2526', 'AD002', 'Đợt Thực tập HK2 (2025–2026)', '2026-01-15', '2026-05-25', 'HK2', 'Da ket thuc'),
('DOT003', 'NH2526', 'AD002', 'Đợt Hè Năm học 2025–2026', '2026-06-01', '2026-07-31', 'HE', 'Da ket thuc'),
('DOT004', 'NH2627', 'AD001', 'Đợt Thực tập Học kỳ 1 Năm học 2026–2027', '2026-08-15', '2026-12-30', 'HK1', 'Dang dien ra'),
('DOT005', 'NH2627', 'AD001', 'Đợt Thực tập Học kỳ 2 Năm học 2026–2027', '2027-01-15', '2027-05-25', 'HK2', 'Sap dien ra');

-- --------------------------------------------------------

--
-- Table structure for table `giang_vien`
--

CREATE TABLE `giang_vien` (
  `MA_GV` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `MA_NGANH` varchar(10) NOT NULL,
  `HO_TEN` varchar(100) NOT NULL,
  `HOC_VI` varchar(50) DEFAULT NULL,
  `EMAIL` varchar(100) DEFAULT NULL,
  `SDT` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `giang_vien`
--

INSERT INTO `giang_vien` (`MA_GV`, `MA_TK`, `MA_NGANH`, `HO_TEN`, `HOC_VI`, `EMAIL`, `SDT`) VALUES
('GV001', 'TK011', 'KTPM', 'Lê Hoàng Phước', 'Tiến sĩ', 'phuoc.lh@ctu.edu.vn', '0901000001'),
('GV002', 'TK012', 'HTTT', 'Nguyễn Thị Thu Hương', 'Tiến sĩ', 'huong.ntt@ctu.edu.vn', '0901000002'),
('GV003', 'TK013', 'KHMT', 'Phạm Quốc Bảo', 'Thạc sĩ', 'bao.pq@ctu.edu.vn', '0901000003'),
('GV004', 'TK014', 'MMT', 'Trương Minh Tuấn', 'Thạc sĩ', 'tuan.tm@ctu.edu.vn', '0901000004'),
('GV005', 'TK015', 'KTPM', 'Đỗ Thanh Hải', 'Phó giáo sư', 'hai.dt@ctu.edu.vn', '0901000005');

-- --------------------------------------------------------

--
-- Table structure for table `ket_qua_hoc_tap`
--

CREATE TABLE `ket_qua_hoc_tap` (
  `MA_KQ` varchar(10) NOT NULL,
  `MA_SYLL` varchar(10) NOT NULL,
  `DIEM_TONG_KET` decimal(4,2) DEFAULT NULL,
  `XEP_LOAI` varchar(20) DEFAULT NULL,
  `TIN_CHI` int(11) DEFAULT NULL
) ;

--
-- Dumping data for table `ket_qua_hoc_tap`
--

INSERT INTO `ket_qua_hoc_tap` (`MA_KQ`, `MA_SYLL`, `DIEM_TONG_KET`, `XEP_LOAI`, `TIN_CHI`) VALUES
('KQ001', 'SY001', 3.20, 'Gioi', 112),
('KQ002', 'SY002', 3.05, 'Gioi', 110),
('KQ003', 'SY003', 3.45, 'Gioi', 114),
('KQ004', 'SY004', 2.85, 'Kha', 108),
('KQ005', 'SY005', 2.70, 'Kha', 106),
('KQ006', 'SY006', 3.10, 'Gioi', 111),
('KQ007', 'SY007', 3.60, 'Xuat sac', 115),
('KQ008', 'SY008', 2.95, 'Kha', 109),
('KQ009', 'SY009', 2.60, 'Kha', 105),
('KQ010', 'SY010', 3.00, 'Kha', 110),
('KQ011', 'SY011', 3.30, 'Gioi', 113),
('KQ012', 'SY012', 2.55, 'Kha', 104),
('KQ013', 'SY013', 3.15, 'Gioi', 120),
('KQ014', 'SY014', 2.90, 'Kha', 118),
('KQ015', 'SY015', 3.50, 'Gioi', 121);

-- --------------------------------------------------------

--
-- Table structure for table `lich_phong_van`
--

CREATE TABLE `lich_phong_van` (
  `MA_LICH` varchar(10) NOT NULL,
  `MA_DN` varchar(10) NOT NULL,
  `MA_SV` varchar(10) NOT NULL,
  `THOI_GIAN` datetime NOT NULL,
  `DIA_DIEM` varchar(200) DEFAULT NULL,
  `HINH_THUC` varchar(30) DEFAULT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Cho phong van'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lich_phong_van`
--

INSERT INTO `lich_phong_van` (`MA_LICH`, `MA_DN`, `MA_SV`, `THOI_GIAN`, `DIA_DIEM`, `HINH_THUC`, `TRANG_THAI`) VALUES
('LPV001', 'DN001', 'B2110001', '2026-09-15 09:00:00', '12 Nguyễn Văn Cừ, Cần Thơ', 'Truc tiep', 'Da phong van'),
('LPV002', 'DN003', 'B2110002', '2026-09-16 14:00:00', 'Google Meet', 'Online', 'Da phong van'),
('LPV003', 'DN004', 'B2110003', '2026-09-17 09:30:00', '5 Lê Lợi, Cần Thơ', 'Truc tiep', 'Da phong van'),
('LPV004', 'DN002', 'B2110004', '2026-09-18 10:00:00', '45 Trần Hưng Đạo, Cần Thơ', 'Truc tiep', 'Da phong van'),
('LPV005', 'DN001', 'B2110005', '2026-09-18 15:00:00', 'Google Meet', 'Online', 'Da phong van'),
('LPV006', 'DN005', 'B2110008', '2026-09-22 08:30:00', '200 Cách Mạng Tháng 8, Cần Thơ', 'Truc tiep', 'Da phong van'),
('LPV007', 'DN003', 'B2110011', '2026-09-23 14:30:00', 'Google Meet', 'Online', 'Da phong van'),
('LPV008', 'DN003', 'B2110009', '2026-11-25 09:00:00', '88 Võ Nguyên Giáp, Hậu Giang', 'Truc tiep', 'Cho phong van');

-- --------------------------------------------------------

--
-- Table structure for table `nam_hoc`
--

CREATE TABLE `nam_hoc` (
  `MA_NAM_HOC` varchar(10) NOT NULL,
  `TEN_NAM_HOC` varchar(20) NOT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Dang dien ra'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nam_hoc`
--

INSERT INTO `nam_hoc` (`MA_NAM_HOC`, `TEN_NAM_HOC`, `TRANG_THAI`) VALUES
('NH2425', '2024-2025', 'Da ket thuc'),
('NH2526', '2025-2026', 'Da ket thuc'),
('NH2627', '2026-2027', 'Dang dien ra');

-- --------------------------------------------------------

--
-- Table structure for table `nganh`
--

CREATE TABLE `nganh` (
  `MA_NGANH` varchar(10) NOT NULL,
  `TEN_NGANH` varchar(100) NOT NULL,
  `MO_TA` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nganh`
--

INSERT INTO `nganh` (`MA_NGANH`, `TEN_NGANH`, `MO_TA`) VALUES
('HTTT', 'He thong thong tin', NULL),
('KHMT', 'Khoa hoc may tinh', NULL),
('KTPM', 'Ky thuat phan mem', NULL),
('MMT', 'Mang may tinh va truyen thong du lieu', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `nhat_ky_thuc_tap`
--

CREATE TABLE `nhat_ky_thuc_tap` (
  `MA_NK` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `NGAY` date NOT NULL,
  `NOI_DUNG` text NOT NULL,
  `TIEN_DO` int(11) DEFAULT NULL,
  `TRANG_THAI_DUYET` varchar(20) NOT NULL DEFAULT 'Cho duyet'
) ;

--
-- Dumping data for table `nhat_ky_thuc_tap`
--

INSERT INTO `nhat_ky_thuc_tap` (`MA_NK`, `MA_TK`, `NGAY`, `NOI_DUNG`, `TIEN_DO`, `TRANG_THAI_DUYET`) VALUES
('NK001', 'TK101', '2026-10-19', 'Tìm hiểu cấu trúc dự án Laravel của công ty, cài đặt môi trường.', 10, 'Da duyet'),
('NK002', 'TK101', '2026-10-26', 'Viết chức năng đăng nhập và phân quyền.', 25, 'Da duyet'),
('NK003', 'TK101', '2026-11-02', 'Xây dựng API quản lý khách hàng.', 40, 'Da duyet'),
('NK004', 'TK101', '2026-11-09', 'Viết unit test và sửa lỗi theo phản hồi của mentor.', 55, 'Cho duyet'),
('NK005', 'TK102', '2026-10-19', 'Làm quen module bán hàng của Odoo.', 10, 'Da duyet'),
('NK006', 'TK102', '2026-10-26', 'Mô tả quy trình mua hàng bằng sơ đồ BPMN.', 30, 'Da duyet'),
('NK007', 'TK102', '2026-11-02', 'Tùy biến báo cáo doanh thu.', 45, 'Cho duyet'),
('NK008', 'TK103', '2026-10-19', 'Thu thập và làm sạch bộ dữ liệu nông nghiệp.', 15, 'Da duyet'),
('NK009', 'TK103', '2026-10-26', 'Huấn luyện mô hình dự báo năng suất lúa bản đầu.', 35, 'Da duyet'),
('NK010', 'TK104', '2026-10-19', 'Tìm hiểu sơ đồ mạng và cấu hình VLAN.', 12, 'Da duyet'),
('NK011', 'TK104', '2026-10-26', 'Cấu hình giám sát bằng Zabbix.', 30, 'Cho duyet'),
('NK012', 'TK105', '2026-10-19', 'Viết test case cho module thanh toán.', 15, 'Da duyet'),
('NK013', 'TK108', '2026-10-26', 'Phân tích log cảnh báo từ hệ thống IDS.', 25, 'Da duyet'),
('NK014', 'TK111', '2026-11-02', 'Dựng giao diện màn hình đăng nhập bằng Flutter.', 30, 'Cho duyet');

-- --------------------------------------------------------

--
-- Table structure for table `sinh_vien`
--

CREATE TABLE `sinh_vien` (
  `MA_SV` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `MA_NGANH` varchar(10) NOT NULL,
  `HO_TEN` varchar(100) NOT NULL,
  `NGAY_SINH` date DEFAULT NULL,
  `GIOI_TINH` varchar(10) DEFAULT NULL,
  `LOP` varchar(20) DEFAULT NULL,
  `KHOA_HOC` varchar(10) DEFAULT NULL,
  `EMAIL` varchar(100) DEFAULT NULL,
  `SDT` varchar(15) DEFAULT NULL,
  `DIA_CHI` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sinh_vien`
--

INSERT INTO `sinh_vien` (`MA_SV`, `MA_TK`, `MA_NGANH`, `HO_TEN`, `NGAY_SINH`, `GIOI_TINH`, `LOP`, `KHOA_HOC`, `EMAIL`, `SDT`, `DIA_CHI`) VALUES
('B2110001', 'TK101', 'KTPM', 'Nguyễn Văn An', '2003-02-14', 'Nam', 'DI2195A1', 'K47', 'b2110001@student.ctu.edu.vn', '0911000001', 'Ninh Kiều, Cần Thơ'),
('B2110002', 'TK102', 'HTTT', 'Trần Thị Bích', '2003-05-21', 'Nữ', 'DI2192A1', 'K47', 'b2110002@student.ctu.edu.vn', '0911000002', 'Cái Răng, Cần Thơ'),
('B2110003', 'TK103', 'KHMT', 'Lê Hoàng Phúc', '2003-08-09', 'Nam', 'DI2196A1', 'K47', 'b2110003@student.ctu.edu.vn', '0911000003', 'Châu Thành, Hậu Giang'),
('B2110004', 'TK104', 'MMT', 'Phạm Minh Châu', '2003-11-30', 'Nữ', 'DI2194A1', 'K47', 'b2110004@student.ctu.edu.vn', '0911000004', 'Long Xuyên, An Giang'),
('B2110005', 'TK105', 'KTPM', 'Võ Quốc Đạt', '2003-01-17', 'Nam', 'DI2195A1', 'K47', 'b2110005@student.ctu.edu.vn', '0911000005', 'Vĩnh Long'),
('B2110006', 'TK106', 'HTTT', 'Huỳnh Thị Mai', '2003-03-25', 'Nữ', 'DI2192A1', 'K47', 'b2110006@student.ctu.edu.vn', '0911000006', 'Sóc Trăng'),
('B2110007', 'TK107', 'KHMT', 'Đặng Thanh Tùng', '2003-07-04', 'Nam', 'DI2196A1', 'K47', 'b2110007@student.ctu.edu.vn', '0911000007', 'Bạc Liêu'),
('B2110008', 'TK108', 'MMT', 'Bùi Ngọc Hân', '2003-09-12', 'Nữ', 'DI2194A1', 'K47', 'b2110008@student.ctu.edu.vn', '0911000008', 'Cà Mau'),
('B2110009', 'TK109', 'KTPM', 'Ngô Gia Bảo', '2003-12-02', 'Nam', 'DI2195A2', 'K47', 'b2110009@student.ctu.edu.vn', '0911000009', 'Ninh Kiều, Cần Thơ'),
('B2110010', 'TK110', 'HTTT', 'Dương Thị Kim Ngân', '2003-04-19', 'Nữ', 'DI2192A1', 'K47', 'b2110010@student.ctu.edu.vn', '0911000010', 'Bình Thủy, Cần Thơ'),
('B2110011', 'TK111', 'KHMT', 'Lý Minh Khoa', '2003-06-28', 'Nam', 'DI2196A1', 'K47', 'b2110011@student.ctu.edu.vn', '0911000011', 'Trà Vinh'),
('B2110012', 'TK112', 'MMT', 'Trương Hữu Nghĩa', '2003-10-08', 'Nam', 'DI2194A1', 'K47', 'b2110012@student.ctu.edu.vn', '0911000012', 'Kiên Giang'),
('B2110013', 'TK113', 'KTPM', 'Phan Thị Thu Hà', '2002-12-15', 'Nữ', 'DI2095A1', 'K46', 'b2110013@student.ctu.edu.vn', '0911000013', 'Đồng Tháp'),
('B2110014', 'TK114', 'HTTT', 'Cao Văn Lộc', '2002-09-23', 'Nam', 'DI2092A1', 'K46', 'b2110014@student.ctu.edu.vn', '0911000014', 'Tiền Giang'),
('B2110015', 'TK115', 'KHMT', 'Đỗ Thị Yến Nhi', '2002-11-05', 'Nữ', 'DI2096A1', 'K46', 'b2110015@student.ctu.edu.vn', '0911000015', 'Cần Thơ');

-- --------------------------------------------------------

--
-- Table structure for table `so_yeu_ly_lich`
--

CREATE TABLE `so_yeu_ly_lich` (
  `MA_SYLL` varchar(10) NOT NULL,
  `MA_SV` varchar(10) NOT NULL,
  `MUC_TIEU` text DEFAULT NULL,
  `HOC_VAN` text DEFAULT NULL,
  `KY_NANG` text DEFAULT NULL,
  `KINH_NGHIEM` text DEFAULT NULL,
  `SO_THICH` text DEFAULT NULL,
  `FILE_CV` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `so_yeu_ly_lich`
--

INSERT INTO `so_yeu_ly_lich` (`MA_SYLL`, `MA_SV`, `MUC_TIEU`, `HOC_VAN`, `KY_NANG`, `KINH_NGHIEM`, `SO_THICH`, `FILE_CV`) VALUES
('SY001', 'B2110001', 'Trở thành lập trình viên web full-stack', 'Đại học Cần Thơ - Kỹ thuật phần mềm', 'PHP, JavaScript, MySQL, Git', 'Đồ án quản lý thư viện', 'Đọc sách, bóng đá', NULL),
('SY002', 'B2110002', 'Làm việc trong lĩnh vực phân tích nghiệp vụ', 'Đại học Cần Thơ - Hệ thống thông tin', 'SQL, Power BI, UML', 'Đồ án CSDL quản lý bán hàng', 'Du lịch, nhiếp ảnh', NULL),
('SY003', 'B2110003', 'Nghiên cứu và ứng dụng AI', 'Đại học Cần Thơ - Khoa học máy tính', 'Python, scikit-learn, Pandas', 'Tham gia CLB AI khoa', 'Cờ vua', NULL),
('SY004', 'B2110004', 'Quản trị hệ thống mạng doanh nghiệp', 'Đại học Cần Thơ - Mạng máy tính', 'Cisco, Linux, Windows Server', 'Chứng chỉ CCNA mức 1', 'Âm nhạc', NULL),
('SY005', 'B2110005', 'Phát triển ứng dụng di động', 'Đại học Cần Thơ - Kỹ thuật phần mềm', 'Java, Kotlin, Firebase', 'Ứng dụng đặt lịch khám', 'Chơi game', NULL),
('SY006', 'B2110006', 'Trở thành chuyên viên dữ liệu', 'Đại học Cần Thơ - Hệ thống thông tin', 'SQL, Excel, Tableau', 'Đồ án kho dữ liệu', 'Nấu ăn', NULL),
('SY007', 'B2110007', 'Kỹ sư học máy', 'Đại học Cần Thơ - Khoa học máy tính', 'Python, TensorFlow', 'Đồ án nhận diện khuôn mặt', 'Bơi lội', NULL),
('SY008', 'B2110008', 'An toàn thông tin', 'Đại học Cần Thơ - Mạng máy tính', 'Wireshark, Kali Linux', 'Tham gia CTF sinh viên', 'Đọc truyện', NULL),
('SY009', 'B2110009', 'Lập trình viên di động', 'Đại học Cần Thơ - Kỹ thuật phần mềm', 'Flutter, Dart, REST API', 'Ứng dụng quản lý chi tiêu', 'Bóng rổ', NULL),
('SY010', 'B2110010', 'Phân tích nghiệp vụ ERP', 'Đại học Cần Thơ - Hệ thống thông tin', 'SQL, BPMN, Odoo', 'Đồ án ERP mini', 'Vẽ tranh', NULL),
('SY011', 'B2110011', 'Kỹ sư dữ liệu', 'Đại học Cần Thơ - Khoa học máy tính', 'Python, Spark, Airflow', 'Pipeline dữ liệu mini', 'Cầu lông', NULL),
('SY012', 'B2110012', 'Kỹ sư hạ tầng mạng', 'Đại học Cần Thơ - Mạng máy tính', 'Cisco, Zabbix', 'Lab mạng doanh nghiệp', 'Câu cá', NULL),
('SY013', 'B2110013', 'Lập trình viên backend', 'Đại học Cần Thơ - Kỹ thuật phần mềm', 'Java, Spring Boot', 'Đồ án thương mại điện tử', 'Xem phim', NULL),
('SY014', 'B2110014', 'Chuyên viên phân tích hệ thống', 'Đại học Cần Thơ - Hệ thống thông tin', 'SQL, UML, Figma', 'Đồ án quản lý nhân sự', 'Đá cầu', NULL),
('SY015', 'B2110015', 'Nhà khoa học dữ liệu', 'Đại học Cần Thơ - Khoa học máy tính', 'Python, R, SQL', 'Dự án dự báo doanh thu', 'Yoga', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `MA_TK` varchar(10) NOT NULL,
  `TEN_DANG_NHAP` varchar(50) NOT NULL,
  `MAT_KHAU` varchar(255) NOT NULL,
  `VAI_TRO` varchar(20) NOT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Hoat dong',
  `NGAY_TAO` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `tai_khoan`
--

INSERT INTO `tai_khoan` (`MA_TK`, `TEN_DANG_NHAP`, `MAT_KHAU`, `VAI_TRO`, `TRANG_THAI`, `NGAY_TAO`) VALUES
('TK001', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK002', 'admin2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK011', 'gv01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GIANG_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK012', 'gv02', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GIANG_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK013', 'gv03', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GIANG_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK014', 'gv04', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GIANG_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK015', 'gv05', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GIANG_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK021', 'dn01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DOANH_NGHIEP', 'Hoat dong', '2026-11-20 12:45:41'),
('TK022', 'dn02', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DOANH_NGHIEP', 'Hoat dong', '2026-11-20 12:45:41'),
('TK023', 'dn03', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DOANH_NGHIEP', 'Hoat dong', '2026-11-20 12:45:41'),
('TK024', 'dn04', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DOANH_NGHIEP', 'Hoat dong', '2026-11-20 12:45:41'),
('TK025', 'dn05', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'DOANH_NGHIEP', 'Hoat dong', '2026-11-20 12:45:41'),
('TK101', 'b2110001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK102', 'b2110002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK103', 'b2110003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK104', 'b2110004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK105', 'b2110005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK106', 'b2110006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK107', 'b2110007', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK108', 'b2110008', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK109', 'b2110009', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK110', 'b2110010', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK111', 'b2110011', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK112', 'b2110012', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK113', 'b2110013', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK114', 'b2110014', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41'),
('TK115', 'b2110015', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SINH_VIEN', 'Hoat dong', '2026-11-20 12:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `thong_bao`
--

CREATE TABLE `thong_bao` (
  `MA_TB` varchar(10) NOT NULL,
  `TIEU_DE` varchar(200) NOT NULL,
  `NOI_DUNG` text DEFAULT NULL,
  `NGAY_GUI` datetime NOT NULL DEFAULT current_timestamp(),
  `LOAI_TB` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `thong_bao`
--

INSERT INTO `thong_bao` (`MA_TB`, `TIEU_DE`, `NOI_DUNG`, `NGAY_GUI`, `LOAI_TB`) VALUES
('TB001', 'Mở đăng ký đợt thực tập HK1 2026–2027', 'Sinh viên K47 đăng ký thực tập từ 15/08 đến 30/09/2026.', '2026-08-10 08:00:00', 'He thong'),
('TB002', 'Kết quả duyệt đăng ký thực tập', 'Sinh viên kiểm tra kết quả duyệt trong mục Đăng ký thực tập.', '2026-08-31 09:00:00', 'He thong'),
('TB003', 'Nhắc nộp nhật ký thực tập hàng tuần', 'Nhật ký cần được cập nhật trước 17h thứ Sáu mỗi tuần.', '2026-10-16 08:00:00', 'Nhac nho'),
('TB004', 'Lịch nộp báo cáo thực tập', 'Hạn nộp báo cáo cuối kỳ: 30/12/2026.', '2026-11-15 08:00:00', 'He thong');

-- --------------------------------------------------------

--
-- Table structure for table `thong_bao_nhan`
--

CREATE TABLE `thong_bao_nhan` (
  `MA_TB` varchar(10) NOT NULL,
  `MA_TK` varchar(10) NOT NULL,
  `DA_DOC` tinyint(1) NOT NULL DEFAULT 0,
  `THOI_GIAN_NHAN` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `thong_bao_nhan`
--

INSERT INTO `thong_bao_nhan` (`MA_TB`, `MA_TK`, `DA_DOC`, `THOI_GIAN_NHAN`) VALUES
('TB001', 'TK101', 1, '2026-08-10 08:00:00'),
('TB001', 'TK102', 1, '2026-08-10 08:00:00'),
('TB001', 'TK103', 1, '2026-08-10 08:00:00'),
('TB001', 'TK104', 1, '2026-08-10 08:00:00'),
('TB001', 'TK105', 1, '2026-08-10 08:00:00'),
('TB001', 'TK106', 1, '2026-08-10 08:00:00'),
('TB001', 'TK107', 1, '2026-08-10 08:00:00'),
('TB001', 'TK108', 1, '2026-08-10 08:00:00'),
('TB001', 'TK109', 1, '2026-08-10 08:00:00'),
('TB001', 'TK110', 1, '2026-08-10 08:00:00'),
('TB001', 'TK111', 1, '2026-08-10 08:00:00'),
('TB001', 'TK112', 1, '2026-08-10 08:00:00'),
('TB001', 'TK113', 1, '2026-08-10 08:00:00'),
('TB001', 'TK114', 1, '2026-08-10 08:00:00'),
('TB001', 'TK115', 1, '2026-08-10 08:00:00'),
('TB002', 'TK101', 1, '2026-08-31 09:00:00'),
('TB002', 'TK102', 1, '2026-08-31 09:00:00'),
('TB002', 'TK103', 1, '2026-08-31 09:00:00'),
('TB002', 'TK104', 1, '2026-08-31 09:00:00'),
('TB002', 'TK105', 1, '2026-08-31 09:00:00'),
('TB002', 'TK106', 1, '2026-08-31 09:00:00'),
('TB002', 'TK107', 1, '2026-08-31 09:00:00'),
('TB002', 'TK108', 1, '2026-08-31 09:00:00'),
('TB002', 'TK109', 1, '2026-08-31 09:00:00'),
('TB002', 'TK110', 1, '2026-08-31 09:00:00'),
('TB002', 'TK111', 1, '2026-08-31 09:00:00'),
('TB002', 'TK112', 1, '2026-08-31 09:00:00'),
('TB003', 'TK101', 0, '2026-10-16 08:00:00'),
('TB003', 'TK102', 0, '2026-10-16 08:00:00'),
('TB003', 'TK103', 0, '2026-10-16 08:00:00'),
('TB003', 'TK104', 0, '2026-10-16 08:00:00'),
('TB003', 'TK105', 0, '2026-10-16 08:00:00'),
('TB003', 'TK106', 0, '2026-10-16 08:00:00'),
('TB003', 'TK107', 0, '2026-10-16 08:00:00'),
('TB003', 'TK108', 0, '2026-10-16 08:00:00'),
('TB004', 'TK101', 0, '2026-11-15 08:00:00'),
('TB004', 'TK102', 0, '2026-11-15 08:00:00'),
('TB004', 'TK103', 0, '2026-11-15 08:00:00'),
('TB004', 'TK104', 0, '2026-11-15 08:00:00'),
('TB004', 'TK105', 0, '2026-11-15 08:00:00'),
('TB004', 'TK106', 0, '2026-11-15 08:00:00'),
('TB004', 'TK107', 0, '2026-11-15 08:00:00'),
('TB004', 'TK108', 0, '2026-11-15 08:00:00'),
('TB004', 'TK109', 0, '2026-11-15 08:00:00'),
('TB004', 'TK110', 0, '2026-11-15 08:00:00'),
('TB004', 'TK111', 0, '2026-11-15 08:00:00'),
('TB004', 'TK112', 0, '2026-11-15 08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tin_nganh`
--

CREATE TABLE `tin_nganh` (
  `MA_TIN` varchar(10) NOT NULL,
  `MA_NGANH` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tin_nganh`
--

INSERT INTO `tin_nganh` (`MA_TIN`, `MA_NGANH`) VALUES
('TIN001', 'KHMT'),
('TIN001', 'KTPM'),
('TIN002', 'KTPM'),
('TIN003', 'MMT'),
('TIN004', 'HTTT'),
('TIN004', 'KTPM'),
('TIN005', 'HTTT'),
('TIN005', 'KHMT'),
('TIN006', 'MMT'),
('TIN007', 'KHMT'),
('TIN007', 'KTPM'),
('TIN008', 'HTTT'),
('TIN008', 'KHMT');

-- --------------------------------------------------------

--
-- Table structure for table `tin_tuyen_dung`
--

CREATE TABLE `tin_tuyen_dung` (
  `MA_TIN` varchar(10) NOT NULL,
  `MA_DN` varchar(10) NOT NULL,
  `TIEU_DE` varchar(200) NOT NULL,
  `MO_TA` text DEFAULT NULL,
  `NGAY_DANG` date NOT NULL,
  `HAN_NOP` date DEFAULT NULL,
  `TRANG_THAI` varchar(20) NOT NULL DEFAULT 'Dang tuyen'
) ;

--
-- Dumping data for table `tin_tuyen_dung`
--

INSERT INTO `tin_tuyen_dung` (`MA_TIN`, `MA_DN`, `TIEU_DE`, `MO_TA`, `NGAY_DANG`, `HAN_NOP`, `TRANG_THAI`) VALUES
('TIN001', 'DN001', 'Thực tập sinh Lập trình Web', 'Tham gia phát triển ứng dụng web bằng PHP/Laravel và React.', '2026-07-20', '2026-09-10', 'Dang tuyen'),
('TIN002', 'DN001', 'Thực tập sinh Kiểm thử phần mềm', 'Viết test case, kiểm thử thủ công và tự động.', '2026-07-20', '2026-09-10', 'Dang tuyen'),
('TIN003', 'DN002', 'Thực tập sinh Quản trị hệ thống mạng', 'Vận hành, giám sát hệ thống mạng và máy chủ.', '2026-07-25', '2026-09-15', 'Dang tuyen'),
('TIN004', 'DN003', 'Thực tập sinh Phát triển ứng dụng ERP', 'Tùy biến module ERP, phân tích yêu cầu khách hàng.', '2026-07-28', '2026-09-15', 'Dang tuyen'),
('TIN005', 'DN004', 'Thực tập sinh Phân tích dữ liệu & AI', 'Làm sạch dữ liệu, xây dựng mô hình dự báo.', '2026-08-01', '2026-09-20', 'Dang tuyen'),
('TIN006', 'DN005', 'Thực tập sinh An toàn mạng', 'Giám sát log, rà quét lỗ hổng cơ bản.', '2026-08-01', '2026-09-20', 'Dang tuyen'),
('TIN007', 'DN003', 'Thực tập sinh Phát triển ứng dụng di động', 'Phát triển ứng dụng Flutter cho khách hàng doanh nghiệp.', '2026-08-05', '2026-09-20', 'Dang tuyen'),
('TIN008', 'DN004', 'Thực tập sinh Kỹ sư dữ liệu', 'Xây dựng pipeline dữ liệu với Python và Airflow.', '2026-05-01', '2026-06-10', 'Da dong');

-- --------------------------------------------------------

--
-- Table structure for table `vi_tri_thuc_tap`
--

CREATE TABLE `vi_tri_thuc_tap` (
  `MA_VI_TRI` varchar(10) NOT NULL,
  `MA_TIN` varchar(10) NOT NULL,
  `TEN_VI_TRI` varchar(100) NOT NULL,
  `MO_TA_CONG_VIEC` text DEFAULT NULL,
  `SO_LUONG` int(11) NOT NULL DEFAULT 1
) ;

--
-- Dumping data for table `vi_tri_thuc_tap`
--

INSERT INTO `vi_tri_thuc_tap` (`MA_VI_TRI`, `MA_TIN`, `TEN_VI_TRI`, `MO_TA_CONG_VIEC`, `SO_LUONG`) VALUES
('VT001', 'TIN001', 'Web Developer Intern', 'Phát triển tính năng backend và giao diện web.', 4),
('VT002', 'TIN002', 'QA Intern', 'Viết và chạy test case.', 3),
('VT003', 'TIN003', 'Network Admin Intern', 'Cấu hình switch/router, giám sát hệ thống.', 3),
('VT004', 'TIN004', 'ERP Developer Intern', 'Tùy biến module Odoo.', 3),
('VT005', 'TIN004', 'Business Analyst Intern', 'Thu thập và mô tả yêu cầu nghiệp vụ.', 2),
('VT006', 'TIN005', 'Data Analyst Intern', 'Phân tích, trực quan hóa dữ liệu.', 3),
('VT007', 'TIN005', 'ML Engineer Intern', 'Huấn luyện và đánh giá mô hình.', 2),
('VT008', 'TIN006', 'Security Intern', 'Giám sát SOC cơ bản.', 2),
('VT009', 'TIN007', 'Mobile Developer Intern', 'Phát triển ứng dụng Flutter.', 3),
('VT010', 'TIN008', 'Data Engineer Intern', 'Xây dựng pipeline ETL.', 2);

-- --------------------------------------------------------

--
-- Table structure for table `yeu_cau_thuc_tap`
--

CREATE TABLE `yeu_cau_thuc_tap` (
  `MA_YC` varchar(10) NOT NULL,
  `MA_TIN` varchar(10) NOT NULL,
  `NOI_DUNG_YEU_CAU` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `yeu_cau_thuc_tap`
--

INSERT INTO `yeu_cau_thuc_tap` (`MA_YC`, `MA_TIN`, `NOI_DUNG_YEU_CAU`) VALUES
('YC001', 'TIN001', 'Biết PHP/MySQL cơ bản, sử dụng Git, tích lũy từ 90 tín chỉ.'),
('YC002', 'TIN002', 'Hiểu quy trình kiểm thử phần mềm, tiếng Anh đọc hiểu tài liệu.'),
('YC003', 'TIN003', 'Nắm vững TCP/IP, đã học môn Quản trị mạng.'),
('YC004', 'TIN004', 'Biết SQL, ưu tiên sinh viên có kiến thức ERP/Odoo.'),
('YC005', 'TIN005', 'Biết Python, thống kê cơ bản, điểm trung bình từ 2.5.'),
('YC006', 'TIN006', 'Có kiến thức Linux và an toàn thông tin cơ bản.'),
('YC007', 'TIN007', 'Biết Dart/Flutter hoặc Java/Kotlin.'),
('YC008', 'TIN008', 'Biết Python và SQL.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`MA_ADMIN`),
  ADD UNIQUE KEY `uq_admin_tk` (`MA_TK`);

--
-- Indexes for table `bao_cao_thuc_tap`
--
ALTER TABLE `bao_cao_thuc_tap`
  ADD PRIMARY KEY (`MA_BC`),
  ADD KEY `fk_bc_sv` (`MA_SV`);

--
-- Indexes for table `dang_ky_thuc_tap`
--
ALTER TABLE `dang_ky_thuc_tap`
  ADD PRIMARY KEY (`MA_DANG_KY`),
  ADD UNIQUE KEY `uq_dk_sv_tin_dot` (`MA_SV`,`MA_TIN`,`MA_DOT`),
  ADD KEY `fk_dk_tin` (`MA_TIN`),
  ADD KEY `fk_dk_dot` (`MA_DOT`),
  ADD KEY `fk_dk_gv` (`MA_GV_DUYET`);

--
-- Indexes for table `danh_gia_thuc_tap`
--
ALTER TABLE `danh_gia_thuc_tap`
  ADD PRIMARY KEY (`MA_DG`),
  ADD KEY `fk_dg_bc` (`MA_BC`),
  ADD KEY `fk_dg_gv` (`MA_GV`);

--
-- Indexes for table `doanh_nghiep`
--
ALTER TABLE `doanh_nghiep`
  ADD PRIMARY KEY (`MA_DN`),
  ADD UNIQUE KEY `uq_dn_tk` (`MA_TK`);

--
-- Indexes for table `dot_thuc_tap`
--
ALTER TABLE `dot_thuc_tap`
  ADD PRIMARY KEY (`MA_DOT`),
  ADD KEY `fk_dot_nam` (`MA_NAM_HOC`),
  ADD KEY `fk_dot_admin` (`MA_ADMIN`);

--
-- Indexes for table `giang_vien`
--
ALTER TABLE `giang_vien`
  ADD PRIMARY KEY (`MA_GV`),
  ADD UNIQUE KEY `uq_gv_tk` (`MA_TK`),
  ADD KEY `fk_gv_nganh` (`MA_NGANH`);

--
-- Indexes for table `ket_qua_hoc_tap`
--
ALTER TABLE `ket_qua_hoc_tap`
  ADD PRIMARY KEY (`MA_KQ`),
  ADD KEY `fk_kq_syll` (`MA_SYLL`);

--
-- Indexes for table `lich_phong_van`
--
ALTER TABLE `lich_phong_van`
  ADD PRIMARY KEY (`MA_LICH`),
  ADD KEY `fk_lpv_dn` (`MA_DN`),
  ADD KEY `fk_lpv_sv` (`MA_SV`);

--
-- Indexes for table `nam_hoc`
--
ALTER TABLE `nam_hoc`
  ADD PRIMARY KEY (`MA_NAM_HOC`),
  ADD UNIQUE KEY `uq_nam_hoc_ten` (`TEN_NAM_HOC`);

--
-- Indexes for table `nganh`
--
ALTER TABLE `nganh`
  ADD PRIMARY KEY (`MA_NGANH`),
  ADD UNIQUE KEY `uq_nganh_ten` (`TEN_NGANH`);

--
-- Indexes for table `nhat_ky_thuc_tap`
--
ALTER TABLE `nhat_ky_thuc_tap`
  ADD PRIMARY KEY (`MA_NK`),
  ADD KEY `fk_nk_tk` (`MA_TK`);

--
-- Indexes for table `sinh_vien`
--
ALTER TABLE `sinh_vien`
  ADD PRIMARY KEY (`MA_SV`),
  ADD UNIQUE KEY `uq_sv_tk` (`MA_TK`),
  ADD KEY `fk_sv_nganh` (`MA_NGANH`);

--
-- Indexes for table `so_yeu_ly_lich`
--
ALTER TABLE `so_yeu_ly_lich`
  ADD PRIMARY KEY (`MA_SYLL`),
  ADD UNIQUE KEY `uq_syll_sv` (`MA_SV`);

--
-- Indexes for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`MA_TK`),
  ADD UNIQUE KEY `uq_tk_ten_dang_nhap` (`TEN_DANG_NHAP`);

--
-- Indexes for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`MA_TB`);

--
-- Indexes for table `thong_bao_nhan`
--
ALTER TABLE `thong_bao_nhan`
  ADD PRIMARY KEY (`MA_TB`,`MA_TK`),
  ADD KEY `fk_tbn_tk` (`MA_TK`);

--
-- Indexes for table `tin_nganh`
--
ALTER TABLE `tin_nganh`
  ADD PRIMARY KEY (`MA_TIN`,`MA_NGANH`),
  ADD KEY `fk_tn_nganh` (`MA_NGANH`);

--
-- Indexes for table `tin_tuyen_dung`
--
ALTER TABLE `tin_tuyen_dung`
  ADD PRIMARY KEY (`MA_TIN`),
  ADD KEY `fk_tin_dn` (`MA_DN`);

--
-- Indexes for table `vi_tri_thuc_tap`
--
ALTER TABLE `vi_tri_thuc_tap`
  ADD PRIMARY KEY (`MA_VI_TRI`),
  ADD KEY `fk_vt_tin` (`MA_TIN`);

--
-- Indexes for table `yeu_cau_thuc_tap`
--
ALTER TABLE `yeu_cau_thuc_tap`
  ADD PRIMARY KEY (`MA_YC`),
  ADD KEY `fk_yc_tin` (`MA_TIN`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `bao_cao_thuc_tap`
--
ALTER TABLE `bao_cao_thuc_tap`
  ADD CONSTRAINT `fk_bc_sv` FOREIGN KEY (`MA_SV`) REFERENCES `sinh_vien` (`MA_SV`);

--
-- Constraints for table `dang_ky_thuc_tap`
--
ALTER TABLE `dang_ky_thuc_tap`
  ADD CONSTRAINT `fk_dk_dot` FOREIGN KEY (`MA_DOT`) REFERENCES `dot_thuc_tap` (`MA_DOT`),
  ADD CONSTRAINT `fk_dk_gv` FOREIGN KEY (`MA_GV_DUYET`) REFERENCES `giang_vien` (`MA_GV`),
  ADD CONSTRAINT `fk_dk_sv` FOREIGN KEY (`MA_SV`) REFERENCES `sinh_vien` (`MA_SV`),
  ADD CONSTRAINT `fk_dk_tin` FOREIGN KEY (`MA_TIN`) REFERENCES `tin_tuyen_dung` (`MA_TIN`);

--
-- Constraints for table `danh_gia_thuc_tap`
--
ALTER TABLE `danh_gia_thuc_tap`
  ADD CONSTRAINT `fk_dg_bc` FOREIGN KEY (`MA_BC`) REFERENCES `bao_cao_thuc_tap` (`MA_BC`),
  ADD CONSTRAINT `fk_dg_gv` FOREIGN KEY (`MA_GV`) REFERENCES `giang_vien` (`MA_GV`);

--
-- Constraints for table `doanh_nghiep`
--
ALTER TABLE `doanh_nghiep`
  ADD CONSTRAINT `fk_dn_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `dot_thuc_tap`
--
ALTER TABLE `dot_thuc_tap`
  ADD CONSTRAINT `fk_dot_admin` FOREIGN KEY (`MA_ADMIN`) REFERENCES `admin` (`MA_ADMIN`),
  ADD CONSTRAINT `fk_dot_nam` FOREIGN KEY (`MA_NAM_HOC`) REFERENCES `nam_hoc` (`MA_NAM_HOC`);

--
-- Constraints for table `giang_vien`
--
ALTER TABLE `giang_vien`
  ADD CONSTRAINT `fk_gv_nganh` FOREIGN KEY (`MA_NGANH`) REFERENCES `nganh` (`MA_NGANH`),
  ADD CONSTRAINT `fk_gv_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `ket_qua_hoc_tap`
--
ALTER TABLE `ket_qua_hoc_tap`
  ADD CONSTRAINT `fk_kq_syll` FOREIGN KEY (`MA_SYLL`) REFERENCES `so_yeu_ly_lich` (`MA_SYLL`);

--
-- Constraints for table `lich_phong_van`
--
ALTER TABLE `lich_phong_van`
  ADD CONSTRAINT `fk_lpv_dn` FOREIGN KEY (`MA_DN`) REFERENCES `doanh_nghiep` (`MA_DN`),
  ADD CONSTRAINT `fk_lpv_sv` FOREIGN KEY (`MA_SV`) REFERENCES `sinh_vien` (`MA_SV`);

--
-- Constraints for table `nhat_ky_thuc_tap`
--
ALTER TABLE `nhat_ky_thuc_tap`
  ADD CONSTRAINT `fk_nk_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `sinh_vien`
--
ALTER TABLE `sinh_vien`
  ADD CONSTRAINT `fk_sv_nganh` FOREIGN KEY (`MA_NGANH`) REFERENCES `nganh` (`MA_NGANH`),
  ADD CONSTRAINT `fk_sv_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `so_yeu_ly_lich`
--
ALTER TABLE `so_yeu_ly_lich`
  ADD CONSTRAINT `fk_syll_sv` FOREIGN KEY (`MA_SV`) REFERENCES `sinh_vien` (`MA_SV`);

--
-- Constraints for table `thong_bao_nhan`
--
ALTER TABLE `thong_bao_nhan`
  ADD CONSTRAINT `fk_tbn_tb` FOREIGN KEY (`MA_TB`) REFERENCES `thong_bao` (`MA_TB`),
  ADD CONSTRAINT `fk_tbn_tk` FOREIGN KEY (`MA_TK`) REFERENCES `tai_khoan` (`MA_TK`);

--
-- Constraints for table `tin_nganh`
--
ALTER TABLE `tin_nganh`
  ADD CONSTRAINT `fk_tn_nganh` FOREIGN KEY (`MA_NGANH`) REFERENCES `nganh` (`MA_NGANH`),
  ADD CONSTRAINT `fk_tn_tin` FOREIGN KEY (`MA_TIN`) REFERENCES `tin_tuyen_dung` (`MA_TIN`);

--
-- Constraints for table `tin_tuyen_dung`
--
ALTER TABLE `tin_tuyen_dung`
  ADD CONSTRAINT `fk_tin_dn` FOREIGN KEY (`MA_DN`) REFERENCES `doanh_nghiep` (`MA_DN`);

--
-- Constraints for table `vi_tri_thuc_tap`
--
ALTER TABLE `vi_tri_thuc_tap`
  ADD CONSTRAINT `fk_vt_tin` FOREIGN KEY (`MA_TIN`) REFERENCES `tin_tuyen_dung` (`MA_TIN`);

--
-- Constraints for table `yeu_cau_thuc_tap`
--
ALTER TABLE `yeu_cau_thuc_tap`
  ADD CONSTRAINT `fk_yc_tin` FOREIGN KEY (`MA_TIN`) REFERENCES `tin_tuyen_dung` (`MA_TIN`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
