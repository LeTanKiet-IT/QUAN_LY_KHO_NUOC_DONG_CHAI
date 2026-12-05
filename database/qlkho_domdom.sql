-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 28, 2026 lúc 05:55 PM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `qlkho_domdom`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bien_ban_kiem_ke`
--

CREATE TABLE `bien_ban_kiem_ke` (
  `MaBienBan` varchar(24) NOT NULL,
  `MaKeHoachKiemKe` varchar(20) NOT NULL,
  `MaKho` varchar(20) NOT NULL,
  `NgayKiemKe` datetime NOT NULL DEFAULT current_timestamp(),
  `TrangThai` enum('NHAP','CHO_XU_LY','DA_XU_LY','HUY') NOT NULL DEFAULT 'NHAP',
  `NguoiLap` varchar(20) NOT NULL,
  `NgayCapNhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bien_ban_kiem_ke`
--

INSERT INTO `bien_ban_kiem_ke` (`MaBienBan`, `MaKeHoachKiemKe`, `MaKho`, `NgayKiemKe`, `TrangThai`, `NguoiLap`, `NgayCapNhat`) VALUES
('BB26102823363019380226', 'KKDEMO001', 'KHO01', '2026-10-28 23:36:30', 'NHAP', 'TK001', '2026-10-28 23:36:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_chung_tu_nguon`
--

CREATE TABLE `chi_tiet_chung_tu_nguon` (
  `MaChiTiet` bigint(20) UNSIGNED NOT NULL,
  `MaChungTu` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuong` decimal(12,2) NOT NULL,
  `SoLuongDaNhap` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_chung_tu_nguon`
--

INSERT INTO `chi_tiet_chung_tu_nguon` (`MaChiTiet`, `MaChungTu`, `MaHang`, `SoLuong`, `SoLuongDaNhap`) VALUES
(1, 'CTNL001', 'NL001', 500.00, 500.00),
(2, 'CTTP001', 'TP001', 200.00, 30.00),
(3, 'CTTP003', 'TP003', 500.00, 500.00),
(4, 'CTNL004', 'NL001', 300.00, 20.00),
(5, 'CTNL008', 'NL001', 300.00, 20.00),
(6, 'CTNL009', 'NL001', 200.00, 0.00),
(7, 'CTNL010', 'NL001', 150.00, 0.00),
(8, 'CTNL011', 'NL001', 100.00, 0.00),
(9, 'CTTP006', 'TP001', 250.00, 0.00),
(10, 'CTTP007', 'TP003', 100.00, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_ke_hoach`
--

CREATE TABLE `chi_tiet_ke_hoach` (
  `MaChiTiet` int(11) NOT NULL,
  `MaKeHoach` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuongCan` decimal(14,2) NOT NULL,
  `SoLuongNhuCau` decimal(14,2) DEFAULT NULL COMMENT 'Nhu cầu tính theo định mức (NULL = dòng thêm tay)',
  `GhiChu` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_ke_hoach`
--

INSERT INTO `chi_tiet_ke_hoach` (`MaChiTiet`, `MaKeHoach`, `MaHang`, `SoLuongCan`, `SoLuongNhuCau`, `GhiChu`) VALUES
(1, 'KH261028A001', 'NL001', 500.00, 840.00, 'Đợt 1'),
(2, 'KH261028A001', 'NL002', 10000.00, 16800.00, 'Đợt 1'),
(3, 'KH261028A001', 'NL003', 10000.00, 16800.00, 'Đợt 1'),
(4, 'KH261028A002', 'NL001', 600.00, 360.00, 'Dự phòng hao hụt'),
(5, 'KH261028A002', 'NL002', 7200.00, 7200.00, NULL),
(6, 'KH261028A002', 'NL003', 7200.00, 7200.00, NULL),
(7, 'KH261204C004', 'NL001', 340.00, 340.00, 'Đợt 2'),
(8, 'KH261204C004', 'NL002', 6800.00, 6800.00, 'Đợt 2'),
(9, 'KH261204C004', 'NL003', 6800.00, 6800.00, 'Đợt 2'),
(10, 'KH261201C001', 'NL001', 400.00, 720.00, 'Đợt 1'),
(11, 'KH261201C001', 'NL002', 3000.00, 4800.00, 'Đợt 1'),
(12, 'KH261201C001', 'NL003', 3000.00, 4800.00, 'Đợt 1'),
(13, 'KH261201C001', 'NL004', 200.00, 400.00, 'Đợt 1'),
(14, 'KH261203C002', 'NL001', 320.00, 320.00, 'Đợt 2'),
(15, 'KH261203C002', 'NL002', 1800.00, 1800.00, 'Đợt 2'),
(16, 'KH261203C002', 'NL003', 1800.00, 1800.00, 'Đợt 2'),
(17, 'KH261203C002', 'NL004', 200.00, 200.00, 'Đợt 2'),
(18, 'KH261202C003', 'NL001', 480.00, 480.00, NULL),
(19, 'KH261202C003', 'NL002', 7200.00, 7200.00, NULL),
(20, 'KH261202C003', 'NL003', 7200.00, 7200.00, NULL),
(21, 'KH261202C003', 'NL004', 100.00, 100.00, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_ke_hoach_san_xuat`
--

CREATE TABLE `chi_tiet_ke_hoach_san_xuat` (
  `MaChiTiet` int(11) NOT NULL,
  `MaKHSX` varchar(30) NOT NULL,
  `MaThanhPham` varchar(30) NOT NULL,
  `SoLuong` decimal(14,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_ke_hoach_san_xuat`
--

INSERT INTO `chi_tiet_ke_hoach_san_xuat` (`MaChiTiet`, `MaKHSX`, `MaThanhPham`, `SoLuong`) VALUES
(1, 'KHSX001', 'TP001', 500.00),
(2, 'KHSX001', 'TP003', 200.00),
(3, 'KHSX002', 'TP001', 300.00),
(4, 'KHSX003', 'TP002', 400.00),
(5, 'KHSX004', 'TP001', 250.00),
(6, 'KHSX004', 'TP002', 100.00),
(7, 'KHSX005', 'TP002', 200.00),
(8, 'KHSX006', 'TP001', 150.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_kiem_ke`
--

CREATE TABLE `chi_tiet_kiem_ke` (
  `MaChiTietKiemKe` bigint(20) UNSIGNED NOT NULL,
  `MaBienBan` varchar(24) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuongHeThong` decimal(14,2) NOT NULL,
  `SoLuongThucTe` decimal(14,2) DEFAULT NULL,
  `SoLuongChenhLech` decimal(15,2) GENERATED ALWAYS AS (case when `SoLuongThucTe` is null then NULL else `SoLuongThucTe` - `SoLuongHeThong` end) STORED,
  `TinhTrangThucTe` varchar(100) DEFAULT NULL,
  `GhiChu` varchar(500) DEFAULT NULL,
  `NguyenNhan` varchar(500) DEFAULT NULL,
  `BienPhapXuLy` varchar(500) DEFAULT NULL,
  `TrangThaiXuLy` enum('KHONG_CHENH_LECH','CHO_DUYET','DA_DUYET','TU_CHOI','DA_CAP_NHAT') NOT NULL DEFAULT 'KHONG_CHENH_LECH'
) ;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_kiem_ke`
--

INSERT INTO `chi_tiet_kiem_ke` (`MaChiTietKiemKe`, `MaBienBan`, `MaHang`, `SoLuongHeThong`, `SoLuongThucTe`, `TinhTrangThucTe`, `GhiChu`, `NguyenNhan`, `BienPhapXuLy`, `TrangThaiXuLy`) VALUES
(1, 'BB26102823363019380226', 'NL001', 520.00, NULL, NULL, NULL, NULL, NULL, 'KHONG_CHENH_LECH'),
(2, 'BB26102823363019380226', 'TP001', 20.00, NULL, NULL, NULL, NULL, NULL, 'KHONG_CHENH_LECH'),
(3, 'BB26102823363019380226', 'TP003', 500.00, NULL, NULL, NULL, NULL, NULL, 'KHONG_CHENH_LECH');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_phieu_nhap`
--

CREATE TABLE `chi_tiet_phieu_nhap` (
  `MaChiTietNhap` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhap` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaChiTietNguon` bigint(20) UNSIGNED NOT NULL,
  `SoLuong` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_phieu_nhap`
--

INSERT INTO `chi_tiet_phieu_nhap` (`MaChiTietNhap`, `MaPhieuNhap`, `MaHang`, `MaChiTietNguon`, `SoLuong`) VALUES
(1, 'PN20261027233933AF4D75', 'NL001', 1, 500.00),
(2, 'PN2026102723400410D36F', 'TP003', 3, 500.00),
(3, 'PN20261027235514F18E88', 'TP001', 2, 10.00),
(4, 'PN202610280004317DF479', 'TP001', 2, 10.00),
(5, 'PN202610280007258B5A3B', 'TP001', 2, 10.00),
(6, 'PN202610280020590BAA64', 'NL001', 5, 20.00),
(7, 'PN20261028004852D432CB', 'NL001', 4, 20.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chung_tu_nguon`
--

CREATE TABLE `chung_tu_nguon` (
  `MaChungTu` varchar(30) NOT NULL,
  `LoaiNhap` enum('NGUYEN_LIEU','THANH_PHAM') NOT NULL,
  `TrangThai` enum('CHO_DUYET','DA_DUYET','HOAN_THANH','HUY') NOT NULL DEFAULT 'CHO_DUYET',
  `KetQuaKiemDinh` enum('CHO_KIEM_DINH','DAT','KHONG_DAT') DEFAULT NULL,
  `NgayChungTu` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chung_tu_nguon`
--

INSERT INTO `chung_tu_nguon` (`MaChungTu`, `LoaiNhap`, `TrangThai`, `KetQuaKiemDinh`, `NgayChungTu`) VALUES
('CTNL001', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-20'),
('CTNL002', 'NGUYEN_LIEU', 'DA_DUYET', 'CHO_KIEM_DINH', '2026-10-27'),
('CTNL003', 'NGUYEN_LIEU', 'DA_DUYET', 'KHONG_DAT', '2026-10-27'),
('CTNL004', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-28'),
('CTNL008', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-28'),
('CTNL009', 'NGUYEN_LIEU', 'DA_DUYET', 'CHO_KIEM_DINH', '2026-10-28'),
('CTNL010', 'NGUYEN_LIEU', 'DA_DUYET', 'KHONG_DAT', '2026-10-28'),
('CTNL011', 'NGUYEN_LIEU', 'CHO_DUYET', 'DAT', '2026-10-28'),
('CTTP001', 'THANH_PHAM', 'HOAN_THANH', 'DAT', '2026-10-21'),
('CTTP003', 'THANH_PHAM', 'HOAN_THANH', NULL, '2026-10-27'),
('CTTP006', 'THANH_PHAM', 'HOAN_THANH', NULL, '2026-10-28'),
('CTTP007', 'THANH_PHAM', 'CHO_DUYET', NULL, '2026-10-28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dinh_muc_nguyen_lieu`
--

CREATE TABLE `dinh_muc_nguyen_lieu` (
  `MaThanhPham` varchar(30) NOT NULL,
  `MaNguyenLieu` varchar(30) NOT NULL,
  `SoLuong` decimal(14,4) NOT NULL COMMENT 'Số lượng nguyên liệu cho 1 đơn vị thành phẩm'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dinh_muc_nguyen_lieu`
--

INSERT INTO `dinh_muc_nguyen_lieu` (`MaThanhPham`, `MaNguyenLieu`, `SoLuong`) VALUES
('TP001', 'NL001', 1.2000),
('TP001', 'NL002', 24.0000),
('TP001', 'NL003', 24.0000),
('TP002', 'NL001', 1.8000),
('TP002', 'NL002', 12.0000),
('TP002', 'NL003', 12.0000),
('TP002', 'NL004', 1.0000),
('TP003', 'NL001', 1.2000),
('TP003', 'NL002', 24.0000),
('TP003', 'NL003', 24.0000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hang_hoa`
--

CREATE TABLE `hang_hoa` (
  `MaHang` varchar(30) NOT NULL,
  `TenHang` varchar(150) NOT NULL,
  `LoaiHang` enum('NGUYEN_LIEU','THANH_PHAM') NOT NULL,
  `DonViTinh` varchar(30) NOT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hang_hoa`
--

INSERT INTO `hang_hoa` (`MaHang`, `TenHang`, `LoaiHang`, `DonViTinh`, `TrangThai`) VALUES
('NL001', 'Hạt nhựa PET', 'NGUYEN_LIEU', 'Kg', 'ACTIVE'),
('NL002', 'Nắp chai', 'NGUYEN_LIEU', 'Cái', 'ACTIVE'),
('NL003', 'Nhãn chai', 'NGUYEN_LIEU', 'Cái', 'ACTIVE'),
('NL004', 'Thùng carton', 'NGUYEN_LIEU', 'Cái', 'ACTIVE'),
('TP001', 'Chai nước đóng chai 500ml', 'THANH_PHAM', 'Thùng', 'ACTIVE'),
('TP002', 'Chai nước đóng chai 1,5L', 'THANH_PHAM', 'Thùng', 'ACTIVE'),
('TP003', 'Chai nước đóng chai 500ml - Lô 3', 'THANH_PHAM', 'Thùng', 'ACTIVE');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ke_hoach_kiem_ke`
--

CREATE TABLE `ke_hoach_kiem_ke` (
  `MaKeHoachKiemKe` varchar(20) NOT NULL,
  `NgayKiemKe` date NOT NULL,
  `PhamViKiemKe` varchar(300) NOT NULL,
  `TrangThai` enum('NHAP','DA_DUYET','DANG_KIEM_KE','HOAN_TAT','HUY') NOT NULL DEFAULT 'NHAP',
  `NguoiLap` varchar(20) NOT NULL,
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ke_hoach_kiem_ke`
--

INSERT INTO `ke_hoach_kiem_ke` (`MaKeHoachKiemKe`, `NgayKiemKe`, `PhamViKiemKe`, `TrangThai`, `NguoiLap`, `NgayTao`) VALUES
('KKDEMO001', '2026-10-28', 'Kiem ke kho thu nghiem', 'DANG_KIEM_KE', 'TK001', '2026-10-28 23:35:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ke_hoach_kiem_ke_kho`
--

CREATE TABLE `ke_hoach_kiem_ke_kho` (
  `MaKeHoachKiemKe` varchar(20) NOT NULL,
  `MaKho` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ke_hoach_kiem_ke_kho`
--

INSERT INTO `ke_hoach_kiem_ke_kho` (`MaKeHoachKiemKe`, `MaKho`) VALUES
('KKDEMO001', 'KHO01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ke_hoach_nguyen_lieu`
--

CREATE TABLE `ke_hoach_nguyen_lieu` (
  `MaKeHoach` varchar(30) NOT NULL,
  `NgayLap` datetime NOT NULL DEFAULT current_timestamp(),
  `MaNguoiLap` varchar(20) NOT NULL,
  `MaKHSX` varchar(30) DEFAULT NULL COMMENT 'Kế hoạch sản xuất làm căn cứ',
  `ThoiGianSuDung` date NOT NULL,
  `TrangThai` enum('NHAP','CHO_PHE_DUYET','CHO_CHINH_SUA','DA_PHE_DUYET','TU_CHOI') NOT NULL DEFAULT 'NHAP',
  `LyDo` varchar(500) DEFAULT NULL COMMENT 'Lý do từ chối / nội dung yêu cầu chỉnh sửa của Ban giám đốc',
  `GhiChu` varchar(500) DEFAULT NULL,
  `MaNguoiCapNhat` varchar(20) DEFAULT NULL COMMENT 'Người cập nhật gần nhất',
  `NgayCapNhat` datetime DEFAULT NULL COMMENT 'Thời điểm cập nhật gần nhất'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ke_hoach_nguyen_lieu`
--

INSERT INTO `ke_hoach_nguyen_lieu` (`MaKeHoach`, `NgayLap`, `MaNguoiLap`, `MaKHSX`, `ThoiGianSuDung`, `TrangThai`, `LyDo`, `GhiChu`) VALUES
('KH261028A001', '2026-10-28 20:38:28', 'TK_NVKHO01', 'KHSX001', '2026-11-11', 'DA_PHE_DUYET', NULL, 'Đợt 1: mua trước một phần, đợt 2 mua sau'),
('KH261028A002', '2026-10-28 20:38:28', 'TK_NVKHO01', 'KHSX002', '2026-12-28', 'CHO_PHE_DUYET', NULL, NULL),
('KH261201C001', '2026-12-01 09:15:00', 'TK_NVKHO01', 'KHSX003', '2027-01-10', 'DA_PHE_DUYET', NULL, 'Đợt 1'),
('KH261202C003', '2026-12-02 14:20:00', 'TK_NVKHO01', 'KHSX004', '2027-02-01', 'TU_CHOI', 'Chưa đủ ngân sách mua nguyên liệu.', NULL),
('KH261203C002', '2026-12-03 10:05:00', 'TK_NVKHO01', 'KHSX003', '2027-01-15', 'CHO_CHINH_SUA', 'Đề nghị làm tròn số lượng nắp chai và nhãn chai lên 2.000 cái.', 'Đợt 2'),
('KH261204C004', '2026-12-04 16:40:00', 'TK_NVKHO01', 'KHSX001', '2026-12-14', 'CHO_PHE_DUYET', NULL, 'Đợt 2: phần còn lại của KHSX001');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ke_hoach_san_xuat`
--

CREATE TABLE `ke_hoach_san_xuat` (
  `MaKHSX` varchar(30) NOT NULL,
  `TenKeHoach` varchar(150) NOT NULL,
  `NgayBatDau` date NOT NULL,
  `TrangThai` enum('DA_DUYET','HUY') NOT NULL DEFAULT 'DA_DUYET',
  `GhiChu` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ke_hoach_san_xuat`
--

INSERT INTO `ke_hoach_san_xuat` (`MaKHSX`, `TenKeHoach`, `NgayBatDau`, `TrangThai`, `GhiChu`) VALUES
('KHSX001', 'Sản xuất nước đóng chai đợt 1', '2026-12-17', 'DA_DUYET', NULL),
('KHSX002', 'Sản xuất nước đóng chai đợt 2', '2027-01-02', 'DA_DUYET', NULL),
('KHSX003', 'Sản xuất chai 1,5L đợt 1', '2027-01-20', 'DA_DUYET', NULL),
('KHSX004', 'Sản xuất nước đóng chai 500ml và 1,5L tháng 2', '2027-02-10', 'DA_DUYET', NULL),
('KHSX005', 'Sản xuất chai 1,5L đợt 2', '2027-03-01', 'DA_DUYET', NULL),
('KHSX006', 'Sản xuất nước đóng chai đợt 6 (đã hủy)', '2027-03-15', 'HUY', 'Kế hoạch bị hủy nên không dùng làm căn cứ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kho`
--

CREATE TABLE `kho` (
  `MaKho` varchar(20) NOT NULL,
  `TenKho` varchar(100) NOT NULL,
  `SucChua` decimal(14,2) NOT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `kho`
--

INSERT INTO `kho` (`MaKho`, `TenKho`, `SucChua`, `TrangThai`) VALUES
('KHO01', 'Kho nguyên liệu A', 10000.00, 'ACTIVE'),
('KHO02', 'Kho thành phẩm B', 5000.00, 'ACTIVE');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_thao_tac`
--

CREATE TABLE `lich_su_thao_tac` (
  `MaLichSu` bigint(20) UNSIGNED NOT NULL,
  `MaTaiKhoan` varchar(20) DEFAULT NULL,
  `ThoiGian` datetime DEFAULT current_timestamp(),
  `HanhDong` varchar(100) NOT NULL,
  `DoiTuong` varchar(100) DEFAULT NULL,
  `MaDoiTuong` varchar(30) DEFAULT NULL,
  `NoiDung` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_thao_tac`
--

INSERT INTO `lich_su_thao_tac` (`MaLichSu`, `MaTaiKhoan`, `ThoiGian`, `HanhDong`, `DoiTuong`, `MaDoiTuong`, `NoiDung`) VALUES
(1, 'TK_NVKHO01', '2026-10-27 22:35:29', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(2, 'TK_NVKHO01', '2026-10-27 23:39:33', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261027233933AF4D75', 'Lập phiếu nhập từ chứng từ CTNL001'),
(3, 'TK_NVKHO01', '2026-10-27 23:40:04', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN2026102723400410D36F', 'Lập phiếu nhập từ chứng từ CTTP003'),
(4, 'TK_NVKHO01', '2026-10-27 23:55:14', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261027235514F18E88', 'Lập phiếu nhập từ chứng từ CTTP001'),
(5, 'TK_NVKHO01', '2026-10-28 00:04:31', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN202610280004317DF479', 'Lập phiếu nhập từ chứng từ CTTP001'),
(6, 'TK_NVKHO01', '2026-10-28 00:07:25', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN202610280007258B5A3B', 'Lập phiếu nhập từ chứng từ CTTP001'),
(7, 'TK_NVKHO01', '2026-10-28 00:20:59', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN202610280020590BAA64', 'Lập phiếu nhập từ chứng từ CTNL008'),
(8, 'TK_NVKHO01', '2026-10-28 00:48:52', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261028004852D432CB', 'Lập phiếu nhập từ chứng từ CTNL004'),
(9, 'TK001', '2026-10-28 20:49:40', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(10, 'TK001', '2026-10-28 23:29:56', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(11, 'TK001', '2026-10-28 23:31:43', 'CAP_NHAT_KE_HOACH', 'ke_hoach_nguyen_lieu', 'KH261028A001', 'Chuyển trạng thái CHO_PHE_DUYET'),
(12, 'TK001', '2026-10-28 23:36:30', 'LUU_NHAP_KIEM_KE', 'bien_ban_kiem_ke', 'BB26102823363019380226', 'Kế hoạch KKDEMO001; kho KHO01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lo_hang`
--

CREATE TABLE `lo_hang` (
  `MaLo` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaPhieuNhap` varchar(30) NOT NULL,
  `SoLuongNhap` decimal(12,2) NOT NULL,
  `TrangThai` enum('DA_NHAP_KHO') NOT NULL DEFAULT 'DA_NHAP_KHO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lo_hang`
--

INSERT INTO `lo_hang` (`MaLo`, `MaHang`, `MaPhieuNhap`, `SoLuongNhap`, `TrangThai`) VALUES
('LO20261027233933E43CEC', 'NL001', 'PN20261027233933AF4D75', 500.00, 'DA_NHAP_KHO'),
('LO20261027234004C8454F', 'TP003', 'PN2026102723400410D36F', 500.00, 'DA_NHAP_KHO'),
('LO2026102723551434AB90', 'TP001', 'PN20261027235514F18E88', 10.00, 'DA_NHAP_KHO'),
('LO20261028000431986947', 'TP001', 'PN202610280004317DF479', 10.00, 'DA_NHAP_KHO'),
('LO2026102800072590159F', 'TP001', 'PN202610280007258B5A3B', 10.00, 'DA_NHAP_KHO'),
('LO202610280020597FA170', 'NL001', 'PN202610280020590BAA64', 20.00, 'DA_NHAP_KHO'),
('LO2026102800485283CA1D', 'NL001', 'PN20261028004852D432CB', 20.00, 'DA_NHAP_KHO');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_hang_loi`
--

CREATE TABLE `phieu_hang_loi` (
  `MaPhieu` varchar(24) NOT NULL,
  `NgayLap` date NOT NULL,
  `LoaiHang` enum('NGUYEN_LIEU','THANH_PHAM') NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `TenHang` varchar(150) NOT NULL,
  `SoLuong` decimal(12,2) NOT NULL,
  `DonViTinh` varchar(30) NOT NULL,
  `LyDo` varchar(250) NOT NULL,
  `HuongXuLy` enum('TIEU_HUY','TRA_NCC','TAI_CHE') NOT NULL,
  `NhaCungCap` varchar(150) DEFAULT NULL,
  `TrangThai` enum('CHO_DUYET','DANG_XU_LY','DA_XU_LY','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  `GhiChu` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `MaNguoiLap` varchar(20) NOT NULL,
  `NgayTao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_hang_loi`
--

INSERT INTO `phieu_hang_loi` (`MaPhieu`, `NgayLap`, `LoaiHang`, `MaHang`, `TenHang`, `SoLuong`, `DonViTinh`, `LyDo`, `HuongXuLy`, `NhaCungCap`, `TrangThai`, `GhiChu`, `HinhAnh`, `MaNguoiLap`, `NgayTao`) VALUES
('HL001', '2026-09-05', 'NGUYEN_LIEU', 'NL002', 'Chai PET 500ml', 500.00, 'Cái', 'Bị móp', 'TRA_NCC', 'Công ty Nhựa ABC', 'DANG_XU_LY', 'Chai bị móp, không đạt chất lượng.', NULL, 'TK001', '2026-10-27 22:01:04'),
('HL002', '2026-09-08', 'NGUYEN_LIEU', 'NL003', 'Nắp chai', 1000.00, 'Cái', 'Nứt, vỡ', 'TAI_CHE', NULL, 'DA_XU_LY', 'Đã chuyển sang khu tái chế.', NULL, 'TK001', '2026-10-27 22:01:04');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_nhap_kho`
--

CREATE TABLE `phieu_nhap_kho` (
  `MaPhieuNhap` varchar(30) NOT NULL,
  `NgayNhap` datetime NOT NULL DEFAULT current_timestamp(),
  `LoaiNhap` enum('NGUYEN_LIEU','THANH_PHAM') NOT NULL,
  `MaChungTu` varchar(30) NOT NULL,
  `MaKho` varchar(20) NOT NULL,
  `MaNguoiLap` varchar(20) NOT NULL,
  `TrangThai` enum('DA_NHAP') NOT NULL DEFAULT 'DA_NHAP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_nhap_kho`
--

INSERT INTO `phieu_nhap_kho` (`MaPhieuNhap`, `NgayNhap`, `LoaiNhap`, `MaChungTu`, `MaKho`, `MaNguoiLap`, `TrangThai`) VALUES
('PN20261027233933AF4D75', '2026-10-27 23:39:33', 'NGUYEN_LIEU', 'CTNL001', 'KHO01', 'TK_NVKHO01', 'DA_NHAP'),
('PN2026102723400410D36F', '2026-10-27 23:40:04', 'THANH_PHAM', 'CTTP003', 'KHO01', 'TK_NVKHO01', 'DA_NHAP'),
('PN20261027235514F18E88', '2026-10-27 23:55:14', 'THANH_PHAM', 'CTTP001', 'KHO01', 'TK_NVKHO01', 'DA_NHAP'),
('PN202610280004317DF479', '2026-10-28 00:04:31', 'THANH_PHAM', 'CTTP001', 'KHO02', 'TK_NVKHO01', 'DA_NHAP'),
('PN202610280007258B5A3B', '2026-10-28 00:07:25', 'THANH_PHAM', 'CTTP001', 'KHO01', 'TK_NVKHO01', 'DA_NHAP'),
('PN202610280020590BAA64', '2026-10-28 00:20:59', 'NGUYEN_LIEU', 'CTNL008', 'KHO01', 'TK_NVKHO01', 'DA_NHAP'),
('PN20261028004852D432CB', '2026-10-28 00:48:52', 'NGUYEN_LIEU', 'CTNL004', 'KHO02', 'TK_NVKHO01', 'DA_NHAP');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quyen`
--

CREATE TABLE `quyen` (
  `MaQuyen` varchar(30) NOT NULL,
  `TenQuyen` varchar(100) NOT NULL,
  `MoTa` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `quyen`
--

INSERT INTO `quyen` (`MaQuyen`, `TenQuyen`, `MoTa`) VALUES
('HANGLOI_QUANLY', 'Quản lý hàng lỗi', 'Tạo sửa xóa phiếu và xử lý'),
('HANGLOI_XEM', 'Xem hàng lỗi', 'Xem danh sách phiếu'),
('KEHOACH_QUANLY', 'Quản lý kế hoạch nguyên liệu', 'Tạo và chỉnh sửa kế hoạch nguyên liệu'),
('KEHOACH_XEM', 'Xem kế hoạch nguyên liệu', 'Xem danh sách và chi tiết kế hoạch nguyên liệu'),
('KIEMKE_LAP', 'Lập biên bản kiểm kê', 'Kiểm kê, lưu nháp và xác nhận'),
('NHAPKHO_QUANLY', 'Quản lý nhập kho', 'Lập và quản lý phiếu nhập kho'),
('TAIKHOAN_QUANLY', 'Quản lý tài khoản', 'Thêm sửa khóa tài khoản và gán vai trò'),
('TAIKHOAN_XEM', 'Xem tài khoản', 'Xem danh sách tài khoản');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `MaTaiKhoan` varchar(20) NOT NULL,
  `TenDangNhap` varchar(50) NOT NULL,
  `MatKhauHash` varchar(255) NOT NULL,
  `HoTen` varchar(120) NOT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `SoDienThoai` varchar(30) DEFAULT NULL,
  `MaVaiTro` varchar(20) NOT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE',
  `NgayTao` datetime DEFAULT current_timestamp(),
  `LanDangNhapCuoi` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`MaTaiKhoan`, `TenDangNhap`, `MatKhauHash`, `HoTen`, `Email`, `SoDienThoai`, `MaVaiTro`, `TrangThai`, `NgayTao`, `LanDangNhapCuoi`) VALUES
('TK_NVKHO01', 'nhanvienkho', '$2y$12$g8DhGy8/EoqrluNGr4T3h.09DRP1OMFWkHpSlnJ7crVRVrpxHSPrC', 'Nhân viên kho', 'nhanvienkho@example.com', NULL, 'NVKHO', 'ACTIVE', '2026-10-27 22:30:26', '2026-10-27 22:35:29'),
('TK001', 'admin', '$2y$12$JD.BvTqEYHKMdoO24ZwsBuiaxVplvBJbhtLz/m4skitxasDt126gG', 'Quản trị hệ thống', 'admin@example.com', NULL, 'ADMIN', 'ACTIVE', '2026-10-27 22:01:04', '2026-10-28 23:29:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ton_kho`
--

CREATE TABLE `ton_kho` (
  `MaKho` varchar(20) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuongTon` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ton_kho`
--

INSERT INTO `ton_kho` (`MaKho`, `MaHang`, `SoLuongTon`) VALUES
('KHO01', 'NL001', 520.00),
('KHO01', 'NL002', 12000.00),
('KHO01', 'NL003', 9000.00),
('KHO01', 'NL004', 800.00),
('KHO01', 'TP001', 20.00),
('KHO01', 'TP003', 500.00),
('KHO02', 'NL001', 20.00),
('KHO02', 'TP001', 10.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vai_tro`
--

CREATE TABLE `vai_tro` (
  `MaVaiTro` varchar(20) NOT NULL,
  `TenVaiTro` varchar(100) NOT NULL,
  `MoTa` varchar(300) DEFAULT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vai_tro`
--

INSERT INTO `vai_tro` (`MaVaiTro`, `TenVaiTro`, `MoTa`, `TrangThai`) VALUES
('ADMIN', 'Admin', 'Quản trị tài khoản và quyền', 'ACTIVE'),
('HOIDONG', 'Hội đồng kiểm kê', 'Lập biên bản kiểm kê', 'ACTIVE'),
('KIEMDINH', 'Bộ phận kiểm định', 'Xem thông tin hàng lỗi', 'ACTIVE'),
('NVKHO', 'Nhân viên kho', 'Quản lý phiếu hàng lỗi/trả về', 'ACTIVE');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vai_tro_quyen`
--

CREATE TABLE `vai_tro_quyen` (
  `MaVaiTro` varchar(20) NOT NULL,
  `MaQuyen` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vai_tro_quyen`
--

INSERT INTO `vai_tro_quyen` (`MaVaiTro`, `MaQuyen`) VALUES
('ADMIN', 'HANGLOI_QUANLY'),
('ADMIN', 'HANGLOI_XEM'),
('ADMIN', 'KEHOACH_QUANLY'),
('ADMIN', 'KEHOACH_XEM'),
('ADMIN', 'KIEMKE_LAP'),
('ADMIN', 'NHAPKHO_QUANLY'),
('ADMIN', 'TAIKHOAN_QUANLY'),
('ADMIN', 'TAIKHOAN_XEM'),
('HOIDONG', 'KIEMKE_LAP'),
('KIEMDINH', 'HANGLOI_XEM'),
('NVKHO', 'HANGLOI_QUANLY'),
('NVKHO', 'HANGLOI_XEM'),
('NVKHO', 'KEHOACH_QUANLY'),
('NVKHO', 'KEHOACH_XEM'),
('NVKHO', 'NHAPKHO_QUANLY');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bien_ban_kiem_ke`
--
ALTER TABLE `bien_ban_kiem_ke`
  ADD PRIMARY KEY (`MaBienBan`),
  ADD UNIQUE KEY `uq_uc22_kehoach_kho` (`MaKeHoachKiemKe`,`MaKho`),
  ADD KEY `fk_uc22_bb_nguoilap` (`NguoiLap`);

--
-- Chỉ mục cho bảng `chi_tiet_chung_tu_nguon`
--
ALTER TABLE `chi_tiet_chung_tu_nguon`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD KEY `MaChungTu` (`MaChungTu`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Chỉ mục cho bảng `chi_tiet_ke_hoach`
--
ALTER TABLE `chi_tiet_ke_hoach`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD UNIQUE KEY `uq_kehoach_hang` (`MaKeHoach`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Chỉ mục cho bảng `chi_tiet_ke_hoach_san_xuat`
--
ALTER TABLE `chi_tiet_ke_hoach_san_xuat`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD UNIQUE KEY `uq_khsx_tp` (`MaKHSX`,`MaThanhPham`);

--
-- Chỉ mục cho bảng `chi_tiet_kiem_ke`
--
ALTER TABLE `chi_tiet_kiem_ke`
  ADD PRIMARY KEY (`MaChiTietKiemKe`),
  ADD UNIQUE KEY `uq_uc22_bb_hang` (`MaBienBan`,`MaHang`),
  ADD KEY `fk_uc22_ct_hang` (`MaHang`);

--
-- Chỉ mục cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  ADD PRIMARY KEY (`MaChiTietNhap`),
  ADD KEY `MaPhieuNhap` (`MaPhieuNhap`),
  ADD KEY `MaHang` (`MaHang`),
  ADD KEY `MaChiTietNguon` (`MaChiTietNguon`);

--
-- Chỉ mục cho bảng `chung_tu_nguon`
--
ALTER TABLE `chung_tu_nguon`
  ADD PRIMARY KEY (`MaChungTu`);

--
-- Chỉ mục cho bảng `dinh_muc_nguyen_lieu`
--
ALTER TABLE `dinh_muc_nguyen_lieu`
  ADD PRIMARY KEY (`MaThanhPham`,`MaNguyenLieu`),
  ADD KEY `MaNguyenLieu` (`MaNguyenLieu`);

--
-- Chỉ mục cho bảng `hang_hoa`
--
ALTER TABLE `hang_hoa`
  ADD PRIMARY KEY (`MaHang`);

--
-- Chỉ mục cho bảng `ke_hoach_kiem_ke`
--
ALTER TABLE `ke_hoach_kiem_ke`
  ADD PRIMARY KEY (`MaKeHoachKiemKe`),
  ADD KEY `fk_uc22_kh_nguoilap` (`NguoiLap`);

--
-- Chỉ mục cho bảng `ke_hoach_kiem_ke_kho`
--
ALTER TABLE `ke_hoach_kiem_ke_kho`
  ADD PRIMARY KEY (`MaKeHoachKiemKe`,`MaKho`),
  ADD KEY `fk_uc22_scope_kho` (`MaKho`);

--
-- Chỉ mục cho bảng `ke_hoach_nguyen_lieu`
--
ALTER TABLE `ke_hoach_nguyen_lieu`
  ADD PRIMARY KEY (`MaKeHoach`),
  ADD KEY `MaNguoiLap` (`MaNguoiLap`),
  ADD KEY `MaKHSX` (`MaKHSX`),
  ADD KEY `TrangThai` (`TrangThai`);

--
-- Chỉ mục cho bảng `ke_hoach_san_xuat`
--
ALTER TABLE `ke_hoach_san_xuat`
  ADD PRIMARY KEY (`MaKHSX`);

--
-- Chỉ mục cho bảng `kho`
--
ALTER TABLE `kho`
  ADD PRIMARY KEY (`MaKho`);

--
-- Chỉ mục cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  ADD PRIMARY KEY (`MaLichSu`),
  ADD KEY `MaTaiKhoan` (`MaTaiKhoan`);

--
-- Chỉ mục cho bảng `lo_hang`
--
ALTER TABLE `lo_hang`
  ADD PRIMARY KEY (`MaLo`),
  ADD KEY `MaHang` (`MaHang`),
  ADD KEY `MaPhieuNhap` (`MaPhieuNhap`);

--
-- Chỉ mục cho bảng `phieu_hang_loi`
--
ALTER TABLE `phieu_hang_loi`
  ADD PRIMARY KEY (`MaPhieu`),
  ADD KEY `MaNguoiLap` (`MaNguoiLap`);

--
-- Chỉ mục cho bảng `phieu_nhap_kho`
--
ALTER TABLE `phieu_nhap_kho`
  ADD PRIMARY KEY (`MaPhieuNhap`),
  ADD KEY `MaChungTu` (`MaChungTu`),
  ADD KEY `MaKho` (`MaKho`),
  ADD KEY `MaNguoiLap` (`MaNguoiLap`);

--
-- Chỉ mục cho bảng `quyen`
--
ALTER TABLE `quyen`
  ADD PRIMARY KEY (`MaQuyen`),
  ADD UNIQUE KEY `TenQuyen` (`TenQuyen`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`MaTaiKhoan`),
  ADD UNIQUE KEY `TenDangNhap` (`TenDangNhap`),
  ADD KEY `MaVaiTro` (`MaVaiTro`);

--
-- Chỉ mục cho bảng `ton_kho`
--
ALTER TABLE `ton_kho`
  ADD PRIMARY KEY (`MaKho`,`MaHang`),
  ADD KEY `MaHang` (`MaHang`);

--
-- Chỉ mục cho bảng `vai_tro`
--
ALTER TABLE `vai_tro`
  ADD PRIMARY KEY (`MaVaiTro`),
  ADD UNIQUE KEY `TenVaiTro` (`TenVaiTro`);

--
-- Chỉ mục cho bảng `vai_tro_quyen`
--
ALTER TABLE `vai_tro_quyen`
  ADD PRIMARY KEY (`MaVaiTro`,`MaQuyen`),
  ADD KEY `MaQuyen` (`MaQuyen`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chi_tiet_chung_tu_nguon`
--
ALTER TABLE `chi_tiet_chung_tu_nguon`
  MODIFY `MaChiTiet` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_ke_hoach`
--
ALTER TABLE `chi_tiet_ke_hoach`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_ke_hoach_san_xuat`
--
ALTER TABLE `chi_tiet_ke_hoach_san_xuat`
  MODIFY `MaChiTiet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_kiem_ke`
--
ALTER TABLE `chi_tiet_kiem_ke`
  MODIFY `MaChiTietKiemKe` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  MODIFY `MaChiTietNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `bien_ban_kiem_ke`
--
ALTER TABLE `bien_ban_kiem_ke`
  ADD CONSTRAINT `fk_uc22_bb_nguoilap` FOREIGN KEY (`NguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`),
  ADD CONSTRAINT `fk_uc22_bb_scope` FOREIGN KEY (`MaKeHoachKiemKe`,`MaKho`) REFERENCES `ke_hoach_kiem_ke_kho` (`MaKeHoachKiemKe`, `MaKho`);

--
-- Ràng buộc cho bảng `chi_tiet_chung_tu_nguon`
--
ALTER TABLE `chi_tiet_chung_tu_nguon`
  ADD CONSTRAINT `chi_tiet_chung_tu_nguon_ibfk_1` FOREIGN KEY (`MaChungTu`) REFERENCES `chung_tu_nguon` (`MaChungTu`),
  ADD CONSTRAINT `chi_tiet_chung_tu_nguon_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`);

--
-- Ràng buộc cho bảng `chi_tiet_ke_hoach`
--
ALTER TABLE `chi_tiet_ke_hoach`
  ADD CONSTRAINT `fk_ctkh_kehoach` FOREIGN KEY (`MaKeHoach`) REFERENCES `ke_hoach_nguyen_lieu` (`MaKeHoach`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `chi_tiet_ke_hoach_san_xuat`
--
ALTER TABLE `chi_tiet_ke_hoach_san_xuat`
  ADD CONSTRAINT `fk_ctkhsx` FOREIGN KEY (`MaKHSX`) REFERENCES `ke_hoach_san_xuat` (`MaKHSX`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `chi_tiet_kiem_ke`
--
ALTER TABLE `chi_tiet_kiem_ke`
  ADD CONSTRAINT `fk_uc22_ct_bb` FOREIGN KEY (`MaBienBan`) REFERENCES `bien_ban_kiem_ke` (`MaBienBan`),
  ADD CONSTRAINT `fk_uc22_ct_hang` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`);

--
-- Ràng buộc cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_1` FOREIGN KEY (`MaPhieuNhap`) REFERENCES `phieu_nhap_kho` (`MaPhieuNhap`),
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`),
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_3` FOREIGN KEY (`MaChiTietNguon`) REFERENCES `chi_tiet_chung_tu_nguon` (`MaChiTiet`);

--
-- Ràng buộc cho bảng `ke_hoach_kiem_ke`
--
ALTER TABLE `ke_hoach_kiem_ke`
  ADD CONSTRAINT `fk_uc22_kh_nguoilap` FOREIGN KEY (`NguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`);

--
-- Ràng buộc cho bảng `ke_hoach_kiem_ke_kho`
--
ALTER TABLE `ke_hoach_kiem_ke_kho`
  ADD CONSTRAINT `fk_uc22_scope_kh` FOREIGN KEY (`MaKeHoachKiemKe`) REFERENCES `ke_hoach_kiem_ke` (`MaKeHoachKiemKe`),
  ADD CONSTRAINT `fk_uc22_scope_kho` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`);

--
-- Ràng buộc cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  ADD CONSTRAINT `lich_su_thao_tac_ibfk_1` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `lo_hang`
--
ALTER TABLE `lo_hang`
  ADD CONSTRAINT `lo_hang_ibfk_1` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`),
  ADD CONSTRAINT `lo_hang_ibfk_2` FOREIGN KEY (`MaPhieuNhap`) REFERENCES `phieu_nhap_kho` (`MaPhieuNhap`);

--
-- Ràng buộc cho bảng `phieu_hang_loi`
--
ALTER TABLE `phieu_hang_loi`
  ADD CONSTRAINT `phieu_hang_loi_ibfk_1` FOREIGN KEY (`MaNguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`);

--
-- Ràng buộc cho bảng `phieu_nhap_kho`
--
ALTER TABLE `phieu_nhap_kho`
  ADD CONSTRAINT `phieu_nhap_kho_ibfk_1` FOREIGN KEY (`MaChungTu`) REFERENCES `chung_tu_nguon` (`MaChungTu`),
  ADD CONSTRAINT `phieu_nhap_kho_ibfk_2` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `phieu_nhap_kho_ibfk_3` FOREIGN KEY (`MaNguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`);

--
-- Ràng buộc cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD CONSTRAINT `tai_khoan_ibfk_1` FOREIGN KEY (`MaVaiTro`) REFERENCES `vai_tro` (`MaVaiTro`);

--
-- Ràng buộc cho bảng `ton_kho`
--
ALTER TABLE `ton_kho`
  ADD CONSTRAINT `ton_kho_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `ton_kho_ibfk_2` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`);

--
-- Ràng buộc cho bảng `vai_tro_quyen`
--
ALTER TABLE `vai_tro_quyen`
  ADD CONSTRAINT `vai_tro_quyen_ibfk_1` FOREIGN KEY (`MaVaiTro`) REFERENCES `vai_tro` (`MaVaiTro`),
  ADD CONSTRAINT `vai_tro_quyen_ibfk_2` FOREIGN KEY (`MaQuyen`) REFERENCES `quyen` (`MaQuyen`);

-- #####################################################
-- GOP MIGRATION: FR17 (phieu xuat kho), FR12 (ton kho), FR13 (don hang)
-- #####################################################

-- =====================================================
-- FR17 - LAP PHIEU XUAT KHO
-- Nguyen Thi My Oanh - Nhom Dom Dom
-- Migration bo sung, khong xoa du lieu cu
-- CHI CHAY MOT LAN sau khi sao luu database
-- =====================================================

-- 1. BO SUNG THONG TIN LO HANG
-- HanSuDung: han su dung thuc te cua lo
-- SoLuongDaXuat: tong so luong da xuat theo lo

ALTER TABLE lo_hang
    ADD COLUMN HanSuDung DATE NULL
        COMMENT 'Ngay het han xac minh tu lo hang',
    ADD COLUMN SoLuongDaXuat DECIMAL(12,2)
        NOT NULL DEFAULT 0.00
        COMMENT 'Tong so luong da xuat cua lo',
    ADD INDEX idx_lo_hsd (MaHang, HanSuDung);


-- =====================================================
-- 2. BANG YEU CAU XUAT KHO
-- =====================================================

CREATE TABLE IF NOT EXISTS yeu_cau_xuat_kho (
    MaYeuCau VARCHAR(30) NOT NULL PRIMARY KEY,
    MaKho VARCHAR(20) NOT NULL,
    MaHang VARCHAR(30) NOT NULL,

    MaNhanVienDuocGiao VARCHAR(20) NOT NULL
        COMMENT 'Nhan vien kho duoc phan cong xu ly',

    SoLuongYeuCau DECIMAL(12,2) NOT NULL,
    SoLuongDaXuat DECIMAL(12,2) NOT NULL DEFAULT 0,

    NguoiNhan VARCHAR(120) NOT NULL,
    MaChungTu VARCHAR(50) NULL,

    TrangThai ENUM(
        'CHO_XUAT',
        'DA_XUAT_MOT_PHAN',
        'HOAN_THANH',
        'HUY'
    ) NOT NULL DEFAULT 'CHO_XUAT',

    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    KEY idx_ycx_status (TrangThai),

    KEY idx_ycx_assigned (
        MaNhanVienDuocGiao,
        TrangThai
    ),

    CONSTRAINT fk_ycx_assigned
        FOREIGN KEY (MaNhanVienDuocGiao)
        REFERENCES tai_khoan(MaTaiKhoan),

    CONSTRAINT fk_ycx_kho
        FOREIGN KEY (MaKho)
        REFERENCES kho(MaKho),

    CONSTRAINT fk_ycx_hang
        FOREIGN KEY (MaHang)
        REFERENCES hang_hoa(MaHang),

    CONSTRAINT chk_ycx_qty
        CHECK (
            SoLuongYeuCau > 0
            AND SoLuongDaXuat >= 0
            AND SoLuongDaXuat <= SoLuongYeuCau
        )

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- 3. BANG PHIEU XUAT KHO
-- =====================================================

CREATE TABLE IF NOT EXISTS phieu_xuat_kho (
    MaPhieuXuat VARCHAR(30) NOT NULL PRIMARY KEY,
    MaYeuCau VARCHAR(30) NOT NULL,

    RequestNonce CHAR(64) NOT NULL
        COMMENT 'Ngan gui trung bieu mau',

    NgayXuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    MaKho VARCHAR(20) NOT NULL,
    MaHang VARCHAR(30) NOT NULL,
    MaNguoiLap VARCHAR(20) NOT NULL,

    NguoiNhan VARCHAR(120) NOT NULL,
    SoLuongXuat DECIMAL(12,2) NOT NULL,

    TrangThai ENUM('DA_XUAT')
        NOT NULL DEFAULT 'DA_XUAT',

    UNIQUE KEY uq_px_nonce (RequestNonce),
    KEY idx_px_ycx (MaYeuCau),

    CONSTRAINT fk_px_ycx
        FOREIGN KEY (MaYeuCau)
        REFERENCES yeu_cau_xuat_kho(MaYeuCau),

    CONSTRAINT fk_px_kho
        FOREIGN KEY (MaKho)
        REFERENCES kho(MaKho),

    CONSTRAINT fk_px_hang
        FOREIGN KEY (MaHang)
        REFERENCES hang_hoa(MaHang),

    CONSTRAINT fk_px_user
        FOREIGN KEY (MaNguoiLap)
        REFERENCES tai_khoan(MaTaiKhoan),

    CONSTRAINT chk_px_qty
        CHECK (SoLuongXuat > 0)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- 4. BANG CHI TIET PHIEU XUAT
-- =====================================================

CREATE TABLE IF NOT EXISTS chi_tiet_phieu_xuat (
    MaChiTiet BIGINT UNSIGNED
        NOT NULL AUTO_INCREMENT PRIMARY KEY,

    MaPhieuXuat VARCHAR(30) NOT NULL,
    MaLo VARCHAR(30) NOT NULL,
    SoLuongXuat DECIMAL(12,2) NOT NULL,

    UNIQUE KEY uq_px_lo (MaPhieuXuat, MaLo),

    CONSTRAINT fk_ctx_px
        FOREIGN KEY (MaPhieuXuat)
        REFERENCES phieu_xuat_kho(MaPhieuXuat),

    CONSTRAINT fk_ctx_lo
        FOREIGN KEY (MaLo)
        REFERENCES lo_hang(MaLo),

    CONSTRAINT chk_ctx_qty
        CHECK (SoLuongXuat > 0)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- 5. PHAN QUYEN LAP PHIEU XUAT KHO
-- =====================================================

INSERT IGNORE INTO quyen (
    MaQuyen,
    TenQuyen,
    MoTa
) VALUES (
    'XUATKHO_QUANLY',
    'Lap phieu xuat kho',
    'Lap va xem phieu xuat kho theo yeu cau FEFO'
);

INSERT IGNORE INTO vai_tro_quyen (
    MaVaiTro,
    MaQuyen
) VALUES
    ('ADMIN', 'XUATKHO_QUANLY'),
    ('NVKHO', 'XUATKHO_QUANLY');


-- =====================================================
-- 6. GHI CHU
-- =====================================================
-- Yeu cau xuat kho phai duoc phan cong nhan vien.
-- Khong tu tao yeu cau xuat kho gia.
-- Khong tu gan HanSuDung khi chua duoc xac minh.
-- Khong thay doi SoLuongTon hien tai.
-- Khong chay lai migration neu da import thanh cong.
-- =====================================================


-- =====================================================
-- FR12 - TRA CUU TON KHO  |  FR13 - QUAN LY DON HANG
-- Tran Gia Bao - Nhom Dom Dom
-- Migration bo sung, khong xoa du lieu cu.
-- =====================================================

SET NAMES utf8mb4;

-- 1. NHOM NGUYEN LIEU (de tra cuu theo "nhom nguyen lieu")
ALTER TABLE hang_hoa
    ADD COLUMN NhomHang VARCHAR(50) NULL
        COMMENT 'Nhom nguyen lieu, dung cho tra cuu ton kho';

UPDATE hang_hoa SET NhomHang = 'Nhựa'    WHERE MaHang = 'NL001';
UPDATE hang_hoa SET NhomHang = 'Bao bì'  WHERE MaHang IN ('NL002','NL003','NL004');

-- 2. NHA CUNG CAP
CREATE TABLE IF NOT EXISTS nha_cung_cap (
    MaNCC       VARCHAR(20)  NOT NULL PRIMARY KEY,
    TenNCC      VARCHAR(150) NOT NULL,
    DiaChi      VARCHAR(255) NULL,
    SoDienThoai VARCHAR(30)  NULL,
    Email       VARCHAR(150) NULL,
    TrangThai   ENUM('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO nha_cung_cap (MaNCC, TenNCC, DiaChi, SoDienThoai, Email) VALUES
('NCC001', 'Công ty TNHH Nhựa Việt Tiến',      'KCN Tân Bình, TP.HCM',  '0281234567', 'sales@nhuavt.example.com'),
('NCC002', 'Công ty CP Bao bì Hoàng Long',     'KCN Biên Hòa, Đồng Nai', '0251234567', 'info@baobihl.example.com'),
('NCC003', 'Công ty TNHH In ấn Nhãn Sao Mai',  'Q. Bình Tân, TP.HCM',    '0287654321', 'lienhe@saomai.example.com');

-- 3. DON DAT HANG
CREATE TABLE IF NOT EXISTS don_dat_hang (
    MaDonHang       VARCHAR(30) NOT NULL PRIMARY KEY,
    NgayDat         DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    MaKeHoach       VARCHAR(30) NOT NULL COMMENT 'Ke hoach nguyen lieu nguon',
    MaNCC           VARCHAR(20) NOT NULL,
    NgayDuKienNhan  DATE        NOT NULL,
    TrangThai       ENUM('CHO_GUI','DA_GUI','DA_NHAN','DA_HUY') NOT NULL DEFAULT 'CHO_GUI',
    GhiChu          VARCHAR(500) NULL,
    MaNguoiLap      VARCHAR(20) NOT NULL,
    MaNguoiCapNhat  VARCHAR(20) NULL,
    NgayCapNhat     DATETIME    NULL,
    KEY idx_ddh_kehoach (MaKeHoach),
    KEY idx_ddh_ncc (MaNCC),
    KEY idx_ddh_status (TrangThai),
    CONSTRAINT fk_ddh_kehoach FOREIGN KEY (MaKeHoach) REFERENCES ke_hoach_nguyen_lieu(MaKeHoach),
    CONSTRAINT fk_ddh_ncc     FOREIGN KEY (MaNCC)     REFERENCES nha_cung_cap(MaNCC),
    CONSTRAINT fk_ddh_nguoi   FOREIGN KEY (MaNguoiLap) REFERENCES tai_khoan(MaTaiKhoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chi_tiet_don_dat_hang (
    MaChiTiet  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    MaDonHang  VARCHAR(30)  NOT NULL,
    MaHang     VARCHAR(30)  NOT NULL,
    SoLuongDat DECIMAL(14,2) NOT NULL,
    GhiChu     VARCHAR(300) NULL,
    UNIQUE KEY uq_ctddh (MaDonHang, MaHang),
    CONSTRAINT fk_ctddh_don  FOREIGN KEY (MaDonHang) REFERENCES don_dat_hang(MaDonHang) ON DELETE CASCADE,
    CONSTRAINT fk_ctddh_hang FOREIGN KEY (MaHang)    REFERENCES hang_hoa(MaHang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. QUYEN VA VAI TRO BO PHAN MUA HANG
INSERT IGNORE INTO quyen (MaQuyen, TenQuyen, MoTa) VALUES
('TONKHO_XEM',      'Tra cứu tồn kho',     'Tra cứu tồn kho theo nguyên liệu, kho và lô hàng (chỉ đọc)'),
('DONHANG_QUANLY',  'Quản lý đơn đặt hàng', 'Xem, tạo và chỉnh sửa đơn đặt hàng nguyên liệu');

INSERT IGNORE INTO vai_tro (MaVaiTro, TenVaiTro, MoTa, TrangThai) VALUES
('MUAHANG', 'Bộ phận mua hàng', 'Tra cứu tồn kho và quản lý đơn đặt hàng', 'ACTIVE');

INSERT IGNORE INTO vai_tro_quyen (MaVaiTro, MaQuyen) VALUES
('ADMIN',   'TONKHO_XEM'),
('ADMIN',   'DONHANG_QUANLY'),
('MUAHANG', 'TONKHO_XEM'),
('MUAHANG', 'DONHANG_QUANLY'),
('MUAHANG', 'KEHOACH_XEM'),
('NVKHO',   'TONKHO_XEM');

-- 5. DU LIEU MAU DON HANG (KH261028A001 da phe duyet: NL001 500, NL002 10000, NL003 10000)
INSERT IGNORE INTO don_dat_hang (MaDonHang, NgayDat, MaKeHoach, MaNCC, NgayDuKienNhan, TrangThai, GhiChu, MaNguoiLap) VALUES
('DH261205001', '2026-12-05 08:30:00', 'KH261028A001', 'NCC001', '2026-12-20', 'CHO_GUI', 'Đợt 1 - hạt nhựa PET', 'TK001');
INSERT IGNORE INTO chi_tiet_don_dat_hang (MaDonHang, MaHang, SoLuongDat, GhiChu) VALUES
('DH261205001', 'NL001', 300.00, NULL);

-- =====================================================
-- FR08 - PHE DUYET KE HOACH NGUYEN LIEU
-- FR10 - XUAT FILE BAO CAO (EXCEL / PDF)
-- Tran Gia Bao - Nhom Dom Dom
-- Migration bo sung, khong xoa du lieu cu. Chay lai nhieu lan van an toan.
-- Can MariaDB (XAMPP) vi dung ADD COLUMN IF NOT EXISTS.
-- =====================================================

SET NAMES utf8mb4;

-- 1. FR08: luu nguoi xu ly va thoi diem xu ly quyet dinh cua Ban giam doc
ALTER TABLE ke_hoach_nguyen_lieu
    ADD COLUMN IF NOT EXISTS MaNguoiXuLy VARCHAR(20) NULL
        COMMENT 'Nguoi (Ban giam doc) xu ly quyet dinh phe duyet gan nhat',
    ADD COLUMN IF NOT EXISTS NgayXuLy DATETIME NULL
        COMMENT 'Thoi diem xu ly quyet dinh phe duyet gan nhat';

-- 2. FR10: lich su xuat bao cao
CREATE TABLE IF NOT EXISTS lich_su_xuat_bao_cao (
    MaXuat      VARCHAR(30)  NOT NULL PRIMARY KEY,
    ThoiGian    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    MaTaiKhoan  VARCHAR(20)  NOT NULL,
    LoaiBaoCao  ENUM('TON_KHO','NHAP_KHO','XUAT_KHO') NOT NULL,
    MaKho       VARCHAR(20)  NULL COMMENT 'NULL = tat ca kho',
    TuNgay      DATE         NOT NULL,
    DenNgay     DATE         NOT NULL,
    DinhDang    ENUM('EXCEL','PDF') NOT NULL,
    TenTep      VARCHAR(150) NOT NULL COMMENT 'Ten tep tai ve',
    TepLuuTru   VARCHAR(100) NOT NULL COMMENT 'Ten tep luu trong storage/reports',
    SoDong      INT UNSIGNED NOT NULL DEFAULT 0,
    KEY idx_lsxbc_user (MaTaiKhoan, ThoiGian),
    CONSTRAINT fk_lsxbc_user FOREIGN KEY (MaTaiKhoan) REFERENCES tai_khoan(MaTaiKhoan),
    CONSTRAINT fk_lsxbc_kho  FOREIGN KEY (MaKho)      REFERENCES kho(MaKho)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. QUYEN VA VAI TRO BAN GIAM DOC
INSERT IGNORE INTO quyen (MaQuyen, TenQuyen, MoTa) VALUES
('KEHOACH_PHEDUYET', 'Phê duyệt kế hoạch nguyên liệu', 'Phê duyệt, yêu cầu chỉnh sửa hoặc từ chối kế hoạch nguyên liệu'),
('BAOCAO_XUAT',      'Xuất file báo cáo',              'Xem trước và xuất báo cáo tồn kho, nhập kho, xuất kho ra Excel hoặc PDF');

INSERT IGNORE INTO vai_tro (MaVaiTro, TenVaiTro, MoTa, TrangThai) VALUES
('BGD', 'Ban giám đốc', 'Phê duyệt kế hoạch nguyên liệu và xuất báo cáo', 'ACTIVE');

INSERT IGNORE INTO vai_tro_quyen (MaVaiTro, MaQuyen) VALUES
('ADMIN', 'KEHOACH_PHEDUYET'),
('ADMIN', 'BAOCAO_XUAT'),
('BGD',   'KEHOACH_PHEDUYET'),
('BGD',   'BAOCAO_XUAT'),
('BGD',   'KEHOACH_XEM'),
('BGD',   'TONKHO_XEM');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
