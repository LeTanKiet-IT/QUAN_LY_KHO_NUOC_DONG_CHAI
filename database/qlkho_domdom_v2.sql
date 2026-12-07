-- BAN CAI DAT MOI; khong ghi de CSDL qlkho_domdom cu
CREATE DATABASE IF NOT EXISTS `qlkho_domdom_v2` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `qlkho_domdom_v2`;
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 07, 2026 lúc 12:28 PM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.5.12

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
('BB26102823363019380226', 'KKDEMO001', 'KHO01', '2026-12-05 21:19:32', 'CHO_XU_LY', 'TK001', '2026-12-05 21:19:32');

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
(10, 'CTTP007', 'TP003', 100.00, 0.00),
(11, 'CTNL_TEST001', 'NL001', 100.00, 100.00),
(12, 'CTNL_TEST001', 'NL002', 500.00, 30.00),
(13, 'CTNL_TEST001', 'NL003', 50.00, 15.00),
(14, 'CTTP_TEST001', 'TP001', 100.00, 2.00),
(15, 'CTTP_TEST001', 'TP002', 50.00, 2.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_dat_hang`
--

CREATE TABLE `chi_tiet_don_dat_hang` (
  `MaChiTiet` bigint(20) UNSIGNED NOT NULL,
  `MaDonHang` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuongDat` decimal(14,2) NOT NULL,
  `GhiChu` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_dat_hang`
--

INSERT INTO `chi_tiet_don_dat_hang` (`MaChiTiet`, `MaDonHang`, `MaHang`, `SoLuongDat`, `GhiChu`) VALUES
(1, 'DH261205001', 'NL001', 300.00, NULL),
(2, 'DH261205002', 'NL002', 3000.00, 'Nắp chai - theo kế hoạch KH261201C001'),
(3, 'DH261205002', 'NL003', 3000.00, 'Nhãn chai - theo kế hoạch KH261201C001'),
(4, 'DH261205002', 'NL004', 200.00, 'Nhãn chai 1.5L - theo kế hoạch KH261201C001'),
(5, 'DH261205003', 'NL001', 200.00, 'Hạt nhựa PET'),
(6, 'DH261205003', 'NL002', 4800.00, 'Nắp chai'),
(7, 'DH261205003', 'NL003', 4800.00, 'Nhãn chai');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_kiem_ke`
--

INSERT INTO `chi_tiet_kiem_ke` (`MaChiTietKiemKe`, `MaBienBan`, `MaHang`, `SoLuongHeThong`, `SoLuongThucTe`, `TinhTrangThucTe`, `GhiChu`, `NguyenNhan`, `BienPhapXuLy`, `TrangThaiXuLy`) VALUES
(4, 'BB26102823363019380226', 'NL001', 520.00, 500.00, NULL, NULL, NULL, NULL, 'CHO_DUYET'),
(5, 'BB26102823363019380226', 'NL002', 12000.00, 11000.00, NULL, NULL, NULL, NULL, 'CHO_DUYET'),
(6, 'BB26102823363019380226', 'NL003', 9000.00, 8888.00, NULL, NULL, NULL, NULL, 'CHO_DUYET'),
(7, 'BB26102823363019380226', 'NL004', 800.00, 500.00, NULL, NULL, NULL, NULL, 'CHO_DUYET'),
(8, 'BB26102823363019380226', 'TP001', 20.00, 5.00, NULL, NULL, NULL, NULL, 'CHO_DUYET'),
(9, 'BB26102823363019380226', 'TP003', 500.00, 200.00, NULL, NULL, NULL, NULL, 'CHO_DUYET');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_phieu_nhap`
--

CREATE TABLE `chi_tiet_phieu_nhap` (
  `MaChiTietNhap` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuNhap` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaChiTietNguon` bigint(20) UNSIGNED NOT NULL,
  `MaLo` varchar(30) DEFAULT NULL,
  `SoLuong` decimal(12,2) NOT NULL,
  `MaViTri` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_phieu_nhap`
--

INSERT INTO `chi_tiet_phieu_nhap` (`MaChiTietNhap`, `MaPhieuNhap`, `MaHang`, `MaChiTietNguon`, `MaLo`, `SoLuong`, `MaViTri`) VALUES
(1, 'PN20261027233933AF4D75', 'NL001', 1, NULL, 500.00, NULL),
(2, 'PN2026102723400410D36F', 'TP003', 3, NULL, 500.00, NULL),
(3, 'PN20261027235514F18E88', 'TP001', 2, NULL, 10.00, NULL),
(4, 'PN202610280004317DF479', 'TP001', 2, NULL, 10.00, NULL),
(5, 'PN202610280007258B5A3B', 'TP001', 2, NULL, 10.00, NULL),
(6, 'PN202610280020590BAA64', 'NL001', 5, NULL, 20.00, NULL),
(7, 'PN20261028004852D432CB', 'NL001', 4, NULL, 20.00, NULL),
(8, 'PN20261128222953573AA8', 'NL001', 11, NULL, 100.00, NULL),
(9, 'PN20261128222953573AA8', 'NL002', 12, NULL, 20.00, NULL),
(10, 'PN20261128222953573AA8', 'NL003', 13, NULL, 10.00, NULL),
(11, 'PN20261128230657A8B4D2', 'NL002', 12, NULL, 10.00, 'VT002'),
(12, 'PN20261128230657A8B4D2', 'NL003', 13, NULL, 5.00, 'VT003'),
(13, 'PN20261201211343D43E5D', 'TP001', 14, NULL, 2.00, 'VT005'),
(14, 'PN20261201211343D43E5D', 'TP002', 15, NULL, 2.00, 'VT006'),
(15, 'PN202612051601517B9D16', 'NL002', 12, 'LO_NL_KD002', 10.00, 'VT002');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_phieu_xuat`
--

CREATE TABLE `chi_tiet_phieu_xuat` (
  `MaChiTiet` bigint(20) UNSIGNED NOT NULL,
  `MaPhieuXuat` varchar(30) NOT NULL,
  `MaLo` varchar(30) NOT NULL,
  `SoLuongXuat` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('CTNL_TEST001', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-11-28'),
('CTNL001', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-20'),
('CTNL002', 'NGUYEN_LIEU', 'DA_DUYET', 'CHO_KIEM_DINH', '2026-10-27'),
('CTNL003', 'NGUYEN_LIEU', 'DA_DUYET', 'KHONG_DAT', '2026-10-27'),
('CTNL004', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-28'),
('CTNL008', 'NGUYEN_LIEU', 'DA_DUYET', 'DAT', '2026-10-28'),
('CTNL009', 'NGUYEN_LIEU', 'DA_DUYET', 'CHO_KIEM_DINH', '2026-10-28'),
('CTNL010', 'NGUYEN_LIEU', 'DA_DUYET', 'KHONG_DAT', '2026-10-28'),
('CTNL011', 'NGUYEN_LIEU', 'CHO_DUYET', 'DAT', '2026-10-28'),
('CTTP_TEST001', 'THANH_PHAM', 'HOAN_THANH', 'DAT', '2026-12-01'),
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
-- Cấu trúc bảng cho bảng `don_dat_hang`
--

CREATE TABLE `don_dat_hang` (
  `MaDonHang` varchar(30) NOT NULL,
  `NgayDat` datetime NOT NULL DEFAULT current_timestamp(),
  `MaKeHoach` varchar(30) NOT NULL COMMENT 'Ke hoach nguyen lieu nguon',
  `MaNCC` varchar(20) NOT NULL,
  `NgayDuKienNhan` date NOT NULL,
  `TrangThai` enum('CHO_GUI','DA_GUI','DA_NHAN','DA_HUY') NOT NULL DEFAULT 'CHO_GUI',
  `GhiChu` varchar(500) DEFAULT NULL,
  `MaNguoiLap` varchar(20) NOT NULL,
  `MaNguoiCapNhat` varchar(20) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_dat_hang`
--

INSERT INTO `don_dat_hang` (`MaDonHang`, `NgayDat`, `MaKeHoach`, `MaNCC`, `NgayDuKienNhan`, `TrangThai`, `GhiChu`, `MaNguoiLap`, `MaNguoiCapNhat`, `NgayCapNhat`) VALUES
('DH261205001', '2026-12-05 08:30:00', 'KH261028A001', 'NCC001', '2026-12-20', 'CHO_GUI', 'Đợt 1 - hạt nhựa PET', 'TK001', NULL, NULL),
('DH261205002', '2026-12-05 09:15:00', 'KH261201C001', 'NCC002', '2026-12-18', 'DA_GUI', 'Dữ liệu mẫu bổ sung để kiểm thử lọc trạng thái', 'TK001', NULL, NULL),
('DH261205003', '2026-12-05 10:00:00', 'KH261028A001', 'NCC003', '2026-12-15', 'DA_NHAN', 'Dữ liệu mẫu bổ sung để kiểm thử lọc trạng thái', 'TK001', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hang_hoa`
--

CREATE TABLE `hang_hoa` (
  `MaHang` varchar(30) NOT NULL,
  `TenHang` varchar(150) NOT NULL,
  `LoaiHang` enum('NGUYEN_LIEU','THANH_PHAM') NOT NULL,
  `DonViTinh` varchar(30) NOT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE',
  `NhomHang` varchar(50) DEFAULT NULL COMMENT 'Nhóm nguyên liệu, dùng cho tra cứu tồn kho'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hang_hoa`
--

INSERT INTO `hang_hoa` (`MaHang`, `TenHang`, `LoaiHang`, `DonViTinh`, `TrangThai`, `NhomHang`) VALUES
('NL001', 'Hạt nhựa PET', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', 'Nhựa'),
('NL002', 'Nắp chai', 'NGUYEN_LIEU', 'Cái', 'ACTIVE', 'Bao bì'),
('NL003', 'Nhãn chai', 'NGUYEN_LIEU', 'Cái', 'ACTIVE', 'Bao bì'),
('NL004', 'Thùng carton', 'NGUYEN_LIEU', 'Cái', 'ACTIVE', 'Bao bì'),
('NL005', 'Mang co dong thung', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', NULL),
('NL006', 'Thung carton 24 chai 500ml', 'NGUYEN_LIEU', 'Thung', 'ACTIVE', NULL),
('NL007', 'Thung carton 12 chai 1.5L', 'NGUYEN_LIEU', 'Thung', 'ACTIVE', NULL),
('NL008', 'Duong tinh luyen', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', NULL),
('NL009', 'Bot sua', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', NULL),
('NL010', 'Huong dau', 'NGUYEN_LIEU', 'Lit', 'ACTIVE', NULL),
('NL011', 'Mau thuc pham', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', NULL),
('NL012', 'Chat bao quan', 'NGUYEN_LIEU', 'Kg', 'ACTIVE', NULL),
('TP001', 'Chai nước đóng chai 500ml', 'THANH_PHAM', 'Thùng', 'ACTIVE', NULL),
('TP002', 'Chai nước đóng chai 1,5L', 'THANH_PHAM', 'Thùng', 'ACTIVE', NULL),
('TP003', 'Chai nước đóng chai 500ml - Lô 3', 'THANH_PHAM', 'Thùng', 'ACTIVE', NULL);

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
('KKDEMO001', '2026-10-28', 'Kiem ke kho thu nghiem', 'HOAN_TAT', 'TK001', '2026-10-28 23:35:53');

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
  `NgayCapNhat` datetime DEFAULT NULL COMMENT 'Thời điểm cập nhật gần nhất',
  `MaNguoiXuLy` varchar(20) DEFAULT NULL COMMENT 'Người (Ban giám đốc) xử lý quyết định phê duyệt gần nhất',
  `NgayXuLy` datetime DEFAULT NULL COMMENT 'Thời điểm xử lý quyết định phê duyệt gần nhất'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ke_hoach_nguyen_lieu`
--

INSERT INTO `ke_hoach_nguyen_lieu` (`MaKeHoach`, `NgayLap`, `MaNguoiLap`, `MaKHSX`, `ThoiGianSuDung`, `TrangThai`, `LyDo`, `GhiChu`, `MaNguoiCapNhat`, `NgayCapNhat`, `MaNguoiXuLy`, `NgayXuLy`) VALUES
('KH261028A001', '2026-10-28 20:38:28', 'TK_NVKHO01', 'KHSX001', '2026-11-11', 'DA_PHE_DUYET', NULL, 'Đợt 1: mua trước một phần, đợt 2 mua sau', NULL, NULL, NULL, NULL),
('KH261028A002', '2026-10-28 20:38:28', 'TK_NVKHO01', 'KHSX002', '2026-12-28', 'CHO_PHE_DUYET', NULL, NULL, NULL, NULL, NULL, NULL),
('KH261201C001', '2026-12-01 09:15:00', 'TK_NVKHO01', 'KHSX003', '2027-01-10', 'DA_PHE_DUYET', NULL, 'Đợt 1', NULL, NULL, NULL, NULL),
('KH261202C003', '2026-12-02 14:20:00', 'TK_NVKHO01', 'KHSX004', '2027-02-01', 'TU_CHOI', 'Chưa đủ ngân sách mua nguyên liệu.', NULL, NULL, NULL, NULL, NULL),
('KH261203C002', '2026-12-03 10:05:00', 'TK_NVKHO01', 'KHSX003', '2027-01-15', 'CHO_CHINH_SUA', 'Đề nghị làm tròn số lượng nắp chai và nhãn chai lên 2.000 cái.', 'Đợt 2', NULL, NULL, NULL, NULL),
('KH261204C004', '2026-12-04 16:40:00', 'TK_NVKHO01', 'KHSX001', '2026-12-14', 'CHO_PHE_DUYET', NULL, 'Đợt 2: phần còn lại của KHSX001', NULL, NULL, NULL, NULL);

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
(12, 'TK001', '2026-10-28 23:36:30', 'LUU_NHAP_KIEM_KE', 'bien_ban_kiem_ke', 'BB26102823363019380226', 'Kế hoạch KKDEMO001; kho KHO01'),
(13, 'TK_NVKHO01', '2026-11-28 18:53:32', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(14, 'TK_NVKHO01', '2026-11-28 21:26:16', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(15, 'TK_NVKHO_NL', '2026-11-28 21:26:31', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(16, 'TK_NVKHO_NL', '2026-11-28 21:47:51', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_NL', 'Người dùng xác nhận đăng xuất'),
(17, 'TK_NVKHO_TP', '2026-11-28 21:48:28', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_TP', 'Đăng nhập thành công'),
(18, 'TK_NVKHO_TP', '2026-11-28 21:58:04', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_TP', 'Người dùng xác nhận đăng xuất'),
(19, 'TK_NVKHO_NL', '2026-11-28 21:58:34', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(20, 'TK_NVKHO_NL', '2026-11-28 22:29:54', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261128222953573AA8', 'Lập phiếu nhập từ chứng từ CTNL_TEST001'),
(21, 'TK_NVKHO_NL', '2026-11-28 23:06:57', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261128230657A8B4D2', 'Lập phiếu nhập từ chứng từ CTNL_TEST001'),
(22, 'TK_NVKHO_NL', '2026-11-28 23:19:12', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_NL', 'Người dùng xác nhận đăng xuất'),
(23, 'TK_NVKHO_TP', '2026-11-28 23:19:24', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_TP', 'Đăng nhập thành công'),
(24, 'TK_NVKHO_TP', '2026-12-01 20:52:45', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_TP', 'Đăng nhập thành công'),
(25, 'TK_NVKHO_TP', '2026-12-01 21:13:43', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN20261201211343D43E5D', 'Lập phiếu nhập từ chứng từ CTTP_TEST001'),
(26, 'TK_NVKHO_TP', '2026-12-01 21:19:58', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_TP', 'Người dùng xác nhận đăng xuất'),
(27, 'TK_NVKHO01', '2026-12-01 21:20:11', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(28, 'TK_NVKHO01', '2026-12-01 21:37:56', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(29, 'TK_NVKHO_NL', '2026-12-01 21:38:10', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(30, 'TK_NVKHO_NL', '2026-12-01 21:38:28', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_NL', 'Người dùng xác nhận đăng xuất'),
(31, 'TK001', '2026-12-01 21:39:51', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(32, 'TK001', '2026-12-01 21:41:33', 'DANG_XUAT', 'tai_khoan', 'TK001', 'Người dùng xác nhận đăng xuất'),
(33, 'TK_NVKHO01', '2026-12-01 21:42:09', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(34, 'TK_NVKHO01', '2026-12-01 22:05:33', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(35, 'TK001', '2026-12-01 22:05:55', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(36, 'TK001', '2026-12-01 22:10:18', 'DANG_XUAT', 'tai_khoan', 'TK001', 'Người dùng xác nhận đăng xuất'),
(37, 'TK_NVKHO01', '2026-12-01 22:10:31', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(38, 'TK_NVKHO01', '2026-12-01 22:13:10', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(39, 'TK_NVKHO01', '2026-12-01 22:13:18', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(40, 'TK_NVKHO01', '2026-12-01 22:20:20', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(41, 'TK_NVKHO_NL', '2026-12-01 22:20:39', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(42, 'TK001', '2026-12-05 11:15:39', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(43, 'TK001', '2026-12-05 13:14:46', 'DANG_XUAT', 'tai_khoan', 'TK001', 'Người dùng xác nhận đăng xuất'),
(44, 'TK_NVKHO_NL', '2026-12-05 13:15:01', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(45, 'TK_NVKHO_NL', '2026-12-05 15:33:54', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_NL', 'Người dùng xác nhận đăng xuất'),
(46, 'TK001', '2026-12-05 15:34:35', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(47, 'TK001', '2026-12-05 16:01:51', 'LAP_PHIEU_NHAP', 'phieu_nhap_kho', 'PN202612051601517B9D16', 'Nhập nguyên liệu theo lô từ chứng từ CTNL_TEST001'),
(48, 'TK001', '2026-12-05 16:03:28', 'DANG_XUAT', 'tai_khoan', 'TK001', 'Người dùng xác nhận đăng xuất'),
(49, 'TK_NVKHO01', '2026-12-05 16:03:45', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO01', 'Đăng nhập thành công'),
(50, 'TK_NVKHO01', '2026-12-05 16:03:53', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO01', 'Người dùng xác nhận đăng xuất'),
(51, 'TK_NVKHO_NL', '2026-12-05 16:03:57', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_NL', 'Đăng nhập thành công'),
(52, 'TK_NVKHO_NL', '2026-12-05 16:04:08', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_NL', 'Người dùng xác nhận đăng xuất'),
(53, 'TK_NVKHO_TP', '2026-12-05 16:04:12', 'DANG_NHAP', 'tai_khoan', 'TK_NVKHO_TP', 'Đăng nhập thành công'),
(54, 'TK_NVKHO_TP', '2026-12-05 16:04:24', 'DANG_XUAT', 'tai_khoan', 'TK_NVKHO_TP', 'Người dùng xác nhận đăng xuất'),
(55, 'TK001', '2026-12-05 16:04:27', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(56, 'TK001', '2026-12-05 18:50:59', 'DANG_NHAP', 'tai_khoan', 'TK001', 'Đăng nhập thành công'),
(57, 'TK001', '2026-12-05 21:19:32', 'LAP_BIEN_BAN_KIEM_KE', 'bien_ban_kiem_ke', 'BB26102823363019380226', 'Kế hoạch KKDEMO001; kho KHO01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_xuat_bao_cao`
--

CREATE TABLE `lich_su_xuat_bao_cao` (
  `MaXuat` varchar(30) NOT NULL,
  `ThoiGian` datetime NOT NULL DEFAULT current_timestamp(),
  `MaTaiKhoan` varchar(20) NOT NULL,
  `LoaiBaoCao` enum('TON_KHO','NHAP_KHO','XUAT_KHO') NOT NULL,
  `MaKho` varchar(20) DEFAULT NULL COMMENT 'NULL = tat ca kho',
  `TuNgay` date NOT NULL,
  `DenNgay` date NOT NULL,
  `DinhDang` enum('EXCEL','PDF') NOT NULL,
  `TenTep` varchar(150) NOT NULL COMMENT 'Ten tep tai ve',
  `TepLuuTru` varchar(100) NOT NULL COMMENT 'Ten tep luu trong storage/reports',
  `SoDong` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lo_hang`
--

CREATE TABLE `lo_hang` (
  `MaLo` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaPhieuNhap` varchar(30) NOT NULL,
  `SoLuongNhap` decimal(12,2) NOT NULL,
  `SoLuongDaNhapKho` decimal(12,2) NOT NULL DEFAULT 0.00,
  `TrangThai` enum('CHO_KIEM_DINH','DA_KIEM_DINH','KHONG_DAT','DA_NHAP_KHO') NOT NULL DEFAULT 'CHO_KIEM_DINH',
  `HanSuDung` date DEFAULT NULL COMMENT 'Ngay het han xac minh tu lo hang',
  `SoLuongDaXuat` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Tong so luong da xuat cua lo',
  `NgayKiemDinh` datetime DEFAULT NULL,
  `GhiChuKiemDinh` text DEFAULT NULL,
  `MaNguoiKiemDinh` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lo_hang`
--

INSERT INTO `lo_hang` (`MaLo`, `MaHang`, `MaPhieuNhap`, `SoLuongNhap`, `SoLuongDaNhapKho`, `TrangThai`, `HanSuDung`, `SoLuongDaXuat`, `NgayKiemDinh`, `GhiChuKiemDinh`, `MaNguoiKiemDinh`) VALUES
('LO_NL_KD001', 'NL001', 'PN20261128222953573AA8', 100.00, 0.00, 'CHO_KIEM_DINH', '2027-12-31', 0.00, NULL, NULL, NULL),
('LO_NL_KD002', 'NL002', 'PN20261128222953573AA8', 200.00, 10.00, 'DA_KIEM_DINH', '2027-10-31', 0.00, '2026-12-05 12:47:42', 'Lô hàng đạt yêu cầu chất lượng theo tiêu chí kiểm định, đủ điều kiện nhập kho.', 'TK001'),
('LO_TEST_KD001', 'NL003', 'PN20261128222953573AA8', 50.00, 0.00, 'DA_KIEM_DINH', '2027-12-31', 0.00, '2026-12-05 16:05:40', 'Lô hàng được kiểm tra đạt yêu cầu về chất lượng, mẫu mã và quy cách đóng gói. Sản phẩm không phát hiện lỗi bất thường, đủ điều kiện đưa vào nhập kho và sử dụng theo quy định.', 'TK001'),
('LO_TEST_KD002', 'NL004', 'PN20261128222953573AA8', 120.00, 0.00, 'CHO_KIEM_DINH', '2027-11-30', 0.00, NULL, NULL, NULL),
('LO_TEST_KD003', 'NL005', 'PN20261128222953573AA8', 75.00, 0.00, 'CHO_KIEM_DINH', '2028-01-31', 0.00, NULL, NULL, NULL),
('LO20261027233933E43CEC', 'NL001', 'PN20261027233933AF4D75', 500.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO20261027234004C8454F', 'TP003', 'PN2026102723400410D36F', 500.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO2026102723551434AB90', 'TP001', 'PN20261027235514F18E88', 10.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO20261028000431986947', 'TP001', 'PN202610280004317DF479', 10.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO2026102800072590159F', 'TP001', 'PN202610280007258B5A3B', 10.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO202610280020597FA170', 'NL001', 'PN202610280020590BAA64', 20.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO2026102800485283CA1D', 'NL001', 'PN20261028004852D432CB', 20.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO202611282229535A29C1', 'NL003', 'PN20261128222953573AA8', 10.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO2026112822295372F7F6', 'NL001', 'PN20261128222953573AA8', 100.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO20261128222953C25E06', 'NL002', 'PN20261128222953573AA8', 20.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO202611282306571286D8', 'NL002', 'PN20261128230657A8B4D2', 10.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO2026112823065780AFE0', 'NL003', 'PN20261128230657A8B4D2', 5.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO20261201211343233186', 'TP001', 'PN20261201211343D43E5D', 2.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL),
('LO202612012113433DE6D7', 'TP002', 'PN20261201211343D43E5D', 2.00, 0.00, 'DA_NHAP_KHO', NULL, 0.00, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nha_cung_cap`
--

CREATE TABLE `nha_cung_cap` (
  `MaNCC` varchar(20) NOT NULL,
  `TenNCC` varchar(150) NOT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `SoDienThoai` varchar(30) DEFAULT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nha_cung_cap`
--

INSERT INTO `nha_cung_cap` (`MaNCC`, `TenNCC`, `DiaChi`, `SoDienThoai`, `Email`, `TrangThai`) VALUES
('NCC001', 'Công ty TNHH Nhựa Việt Tiến', 'KCN Tân Bình, TP.HCM', '0281234567', 'sales@nhuavt.example.com', 'ACTIVE'),
('NCC002', 'Công ty CP Bao bì Hoàng Long', 'KCN Biên Hòa, Đồng Nai', '0251234567', 'info@baobihl.example.com', 'ACTIVE'),
('NCC003', 'Công ty TNHH In ấn Nhãn Sao Mai', 'Q. Bình Tân, TP.HCM', '0287654321', 'lienhe@saomai.example.com', 'ACTIVE'),
('NCC004', 'Công ty TNHH Nguyên liệu Minh Phát', 'KCN Sóng Thần, Bình Dương', '02743880011', 'muahang@minhphat.example.com', 'ACTIVE');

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
  `NguonTraVe` enum('NHA_CUNG_CAP','KHACH_HANG') DEFAULT NULL,
  `TrangThai` enum('CHO_DUYET','DANG_XU_LY','DA_XU_LY','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  `GhiChu` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `MaNguoiLap` varchar(20) NOT NULL,
  `NgayTao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_hang_loi`
--

INSERT INTO `phieu_hang_loi` (`MaPhieu`, `NgayLap`, `LoaiHang`, `MaHang`, `TenHang`, `SoLuong`, `DonViTinh`, `LyDo`, `HuongXuLy`, `NhaCungCap`, `NguonTraVe`, `TrangThai`, `GhiChu`, `HinhAnh`, `MaNguoiLap`, `NgayTao`) VALUES
('HL001', '2026-09-05', 'NGUYEN_LIEU', 'NL002', 'Chai PET 500ml', 500.00, 'Cái', 'Bị móp', 'TRA_NCC', 'Công ty Nhựa ABC', NULL, 'DANG_XU_LY', 'Chai bị móp, không đạt chất lượng.', NULL, 'TK001', '2026-10-27 22:01:04'),
('HL002', '2026-09-08', 'NGUYEN_LIEU', 'NL003', 'Nắp chai', 1000.00, 'Cái', 'Nứt, vỡ', 'TAI_CHE', NULL, NULL, 'DA_XU_LY', 'Đã chuyển sang khu tái chế.', NULL, 'TK001', '2026-10-27 22:01:04');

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
('PN20261028004852D432CB', '2026-10-28 00:48:52', 'NGUYEN_LIEU', 'CTNL004', 'KHO02', 'TK_NVKHO01', 'DA_NHAP'),
('PN20261128222953573AA8', '2026-11-28 22:29:53', 'NGUYEN_LIEU', 'CTNL_TEST001', 'KHO01', 'TK_NVKHO_NL', 'DA_NHAP'),
('PN20261128230657A8B4D2', '2026-11-28 23:06:57', 'NGUYEN_LIEU', 'CTNL_TEST001', 'KHO01', 'TK_NVKHO_NL', 'DA_NHAP'),
('PN20261201211343D43E5D', '2026-12-01 21:13:43', 'THANH_PHAM', 'CTTP_TEST001', 'KHO02', 'TK_NVKHO_TP', 'DA_NHAP'),
('PN202612051601517B9D16', '2026-12-05 16:01:51', 'NGUYEN_LIEU', 'CTNL_TEST001', 'KHO01', 'TK001', 'DA_NHAP');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_xuat_kho`
--

CREATE TABLE `phieu_xuat_kho` (
  `MaPhieuXuat` varchar(30) NOT NULL,
  `MaYeuCau` varchar(30) NOT NULL,
  `RequestNonce` char(64) NOT NULL COMMENT 'Ngan gui trung bieu mau',
  `NgayXuat` datetime NOT NULL DEFAULT current_timestamp(),
  `MaKho` varchar(20) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaNguoiLap` varchar(20) NOT NULL,
  `NguoiNhan` varchar(120) NOT NULL,
  `SoLuongXuat` decimal(12,2) NOT NULL,
  `TrangThai` enum('DA_XUAT') NOT NULL DEFAULT 'DA_XUAT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('BAOCAO_XUAT', 'Xuất file báo cáo', 'Xem trước và xuất báo cáo tồn kho, nhập kho, xuất kho ra Excel hoặc PDF'),
('DONHANG_QUANLY', 'Quản lý đơn đặt hàng', 'Xem, tạo và chỉnh sửa đơn đặt hàng nguyên liệu'),
('HANGLOI_QUANLY', 'Quản lý hàng lỗi', 'Tạo sửa xóa phiếu và xử lý'),
('HANGLOI_XEM', 'Xem hàng lỗi', 'Xem danh sách phiếu'),
('KEHOACH_PHEDUYET', 'Phê duyệt kế hoạch nguyên liệu', 'Phê duyệt, yêu cầu chỉnh sửa hoặc từ chối kế hoạch nguyên liệu'),
('KEHOACH_QUANLY', 'Quản lý kế hoạch nguyên liệu', 'Tạo và chỉnh sửa kế hoạch nguyên liệu'),
('KEHOACH_XEM', 'Xem kế hoạch nguyên liệu', 'Xem danh sách và chi tiết kế hoạch nguyên liệu'),
('KIEMKE_LAP', 'Lập biên bản kiểm kê', 'Kiểm kê, lưu nháp và xác nhận'),
('KIEMKE_XULY', 'Xử lý chênh lệch kiểm kê', 'Duyệt/từ chối chênh lệch UC22 và áp dụng điều chỉnh tồn kho đã duyệt'),
('NHAP_NGUYENLIEU', 'Quản lý nhập nguyên liệu', 'Lập và quản lý phiếu nhập kho nguyên liệu'),
('NHAP_THANHPHAM', 'Quản lý nhập thành phẩm', 'Lập và quản lý phiếu nhập kho thành phẩm'),
('NHAPKHO_QUANLY', 'Quản lý nhập kho', 'Lập và quản lý phiếu nhập kho'),
('TAIKHOAN_QUANLY', 'Quản lý tài khoản', 'Thêm sửa khóa tài khoản và gán vai trò'),
('TAIKHOAN_XEM', 'Xem tài khoản', 'Xem danh sách tài khoản'),
('TONKHO_XEM', 'Tra cứu tồn kho', 'Tra cứu tồn kho theo nguyên liệu, kho và lô hàng (chỉ đọc)'),
('XUATKHO_QUANLY', 'Lap phieu xuat kho', 'Lap va xem phieu xuat kho theo yeu cau FEFO');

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
('TK_NVKHO_NL', 'nvkho_nguyenlieu', '$2y$12$cmRLmZtiJGhccb93wWstV.Hzrn6lN34jEMqRKuLT/V882TslhgtsK', 'Nhân viên kho nguyên liệu', 'nvkho_nguyenlieu@example.com', NULL, 'NVKHO_NL', 'ACTIVE', '2026-11-28 21:22:19', '2026-12-05 16:03:57'),
('TK_NVKHO_TP', 'nvkho_thanhpham', '$2y$12$cmRLmZtiJGhccb93wWstV.Hzrn6lN34jEMqRKuLT/V882TslhgtsK', 'Nhân viên kho thành phẩm', 'nvkho_thanhpham@example.com', NULL, 'NVKHO_TP', 'ACTIVE', '2026-11-28 21:24:07', '2026-12-05 16:04:12'),
('TK_NVKHO01', 'nhanvienkho', '$2y$12$g8DhGy8/EoqrluNGr4T3h.09DRP1OMFWkHpSlnJ7crVRVrpxHSPrC', 'Nhân viên kho', 'nhanvienkho@example.com', NULL, 'NVKHO', 'ACTIVE', '2026-10-27 22:30:26', '2026-10-27 22:35:29'),
('TK001', 'admin', '$2y$12$JD.BvTqEYHKMdoO24ZwsBuiaxVplvBJbhtLz/m4skitxasDt126gG', 'Quản trị hệ thống', 'admin@example.com', NULL, 'ADMIN', 'ACTIVE', '2026-10-27 22:01:04', '2026-12-05 18:50:59');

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
('KHO01', 'NL002', 20.00),
('KHO01', 'NL003', 5.00),
('KHO02', 'TP001', 2.00),
('KHO02', 'TP002', 2.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ton_kho_vi_tri`
--

CREATE TABLE `ton_kho_vi_tri` (
  `MaKho` varchar(20) NOT NULL,
  `MaViTri` varchar(30) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `SoLuongTon` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ton_kho_vi_tri`
--

INSERT INTO `ton_kho_vi_tri` (`MaKho`, `MaViTri`, `MaHang`, `SoLuongTon`) VALUES
('KHO01', 'VT002', 'NL002', 20.00),
('KHO01', 'VT003', 'NL003', 5.00),
('KHO02', 'VT005', 'TP001', 2.00),
('KHO02', 'VT006', 'TP002', 2.00);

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
('BGD', 'Ban giám đốc', 'Phê duyệt kế hoạch nguyên liệu và xuất báo cáo', 'ACTIVE'),
('HOIDONG', 'Hội đồng kiểm kê', 'Lập biên bản kiểm kê', 'ACTIVE'),
('KIEMDINH', 'Bộ phận kiểm định', 'Xem thông tin hàng lỗi', 'ACTIVE'),
('MUAHANG', 'Bộ phận mua hàng', 'Tra cứu tồn kho và quản lý đơn đặt hàng', 'ACTIVE'),
('NVKHO', 'Nhân viên kho', 'Quản lý phiếu hàng lỗi/trả về', 'ACTIVE'),
('NVKHO_NL', 'Nhân viên kho nguyên liệu', 'Quản lý nhập kho nguyên liệu', 'ACTIVE'),
('NVKHO_TP', 'Nhân viên kho thành phẩm', 'Quản lý nhập kho thành phẩm', 'ACTIVE');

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
('ADMIN', 'BAOCAO_XUAT'),
('ADMIN', 'DONHANG_QUANLY'),
('ADMIN', 'HANGLOI_QUANLY'),
('ADMIN', 'HANGLOI_XEM'),
('ADMIN', 'KEHOACH_PHEDUYET'),
('ADMIN', 'KEHOACH_QUANLY'),
('ADMIN', 'KEHOACH_XEM'),
('ADMIN', 'KIEMKE_LAP'),
('ADMIN', 'KIEMKE_XULY'),
('ADMIN', 'NHAP_NGUYENLIEU'),
('ADMIN', 'NHAP_THANHPHAM'),
('ADMIN', 'NHAPKHO_QUANLY'),
('ADMIN', 'TAIKHOAN_QUANLY'),
('ADMIN', 'TAIKHOAN_XEM'),
('ADMIN', 'TONKHO_XEM'),
('ADMIN', 'XUATKHO_QUANLY'),
('BGD', 'BAOCAO_XUAT'),
('BGD', 'KEHOACH_PHEDUYET'),
('BGD', 'KEHOACH_XEM'),
('BGD', 'KIEMKE_XULY'),
('BGD', 'TONKHO_XEM'),
('HOIDONG', 'KIEMKE_LAP'),
('KIEMDINH', 'HANGLOI_XEM'),
('MUAHANG', 'DONHANG_QUANLY'),
('MUAHANG', 'KEHOACH_XEM'),
('MUAHANG', 'TONKHO_XEM'),
('NVKHO', 'HANGLOI_QUANLY'),
('NVKHO', 'HANGLOI_XEM'),
('NVKHO', 'KEHOACH_QUANLY'),
('NVKHO', 'KEHOACH_XEM'),
('NVKHO', 'NHAPKHO_QUANLY'),
('NVKHO', 'TONKHO_XEM'),
('NVKHO', 'XUATKHO_QUANLY'),
('NVKHO_NL', 'NHAP_NGUYENLIEU'),
('NVKHO_TP', 'NHAP_THANHPHAM');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vi_tri_kho`
--

CREATE TABLE `vi_tri_kho` (
  `MaViTri` varchar(30) NOT NULL,
  `MaKho` varchar(20) NOT NULL,
  `TenViTri` varchar(100) NOT NULL,
  `TrangThai` enum('ACTIVE','LOCKED') DEFAULT 'ACTIVE',
  `Ke` varchar(30) DEFAULT NULL,
  `Tang` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vi_tri_kho`
--

INSERT INTO `vi_tri_kho` (`MaViTri`, `MaKho`, `TenViTri`, `TrangThai`, `Ke`, `Tang`) VALUES
('VT001', 'KHO01', 'Khu chai nhựa', 'ACTIVE', 'K01', 'T01'),
('VT002', 'KHO01', 'Khu nắp chai', 'ACTIVE', 'K01', 'T01'),
('VT003', 'KHO01', 'Khu nhãn chai', 'ACTIVE', 'K01', 'T01'),
('VT004', 'KHO01', 'Khu nguyên liệu khác', 'ACTIVE', 'K02', 'T01'),
('VT005', 'KHO02', 'Khu nước 500ml', 'ACTIVE', 'K01', 'T01'),
('VT006', 'KHO02', 'Khu nước 1.5L', 'ACTIVE', 'K01', 'T02'),
('VT007', 'KHO02', 'Khu thành phẩm khác', 'ACTIVE', 'K02', 'T01'),
('VT008', 'KHO02', 'Khu hàng chờ xuất', 'ACTIVE', 'K02', 'T02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_cau_xuat_kho`
--

CREATE TABLE `yeu_cau_xuat_kho` (
  `MaYeuCau` varchar(30) NOT NULL,
  `MaKho` varchar(20) NOT NULL,
  `MaHang` varchar(30) NOT NULL,
  `MaNhanVienDuocGiao` varchar(20) NOT NULL COMMENT 'Nhan vien kho duoc phan cong xu ly',
  `SoLuongYeuCau` decimal(12,2) NOT NULL,
  `SoLuongDaXuat` decimal(12,2) NOT NULL DEFAULT 0.00,
  `NguoiNhan` varchar(120) NOT NULL,
  `MaChungTu` varchar(50) DEFAULT NULL,
  `TrangThai` enum('CHO_XUAT','DA_XUAT_MOT_PHAN','HOAN_THANH','HUY') NOT NULL DEFAULT 'CHO_XUAT',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Chỉ mục cho bảng `chi_tiet_don_dat_hang`
--
ALTER TABLE `chi_tiet_don_dat_hang`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD UNIQUE KEY `uq_ctddh` (`MaDonHang`,`MaHang`),
  ADD KEY `fk_ctddh_hang` (`MaHang`);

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
  ADD KEY `MaChiTietNguon` (`MaChiTietNguon`),
  ADD KEY `fk_ctpn_vitri` (`MaViTri`),
  ADD KEY `fk_ctpn_lo_hang` (`MaLo`);

--
-- Chỉ mục cho bảng `chi_tiet_phieu_xuat`
--
ALTER TABLE `chi_tiet_phieu_xuat`
  ADD PRIMARY KEY (`MaChiTiet`),
  ADD UNIQUE KEY `uq_px_lo` (`MaPhieuXuat`,`MaLo`),
  ADD KEY `fk_ctx_lo` (`MaLo`);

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
-- Chỉ mục cho bảng `don_dat_hang`
--
ALTER TABLE `don_dat_hang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `idx_ddh_kehoach` (`MaKeHoach`),
  ADD KEY `idx_ddh_ncc` (`MaNCC`),
  ADD KEY `idx_ddh_status` (`TrangThai`),
  ADD KEY `fk_ddh_nguoi` (`MaNguoiLap`);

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
-- Chỉ mục cho bảng `lich_su_xuat_bao_cao`
--
ALTER TABLE `lich_su_xuat_bao_cao`
  ADD PRIMARY KEY (`MaXuat`),
  ADD KEY `idx_lsxbc_user` (`MaTaiKhoan`,`ThoiGian`),
  ADD KEY `fk_lsxbc_kho` (`MaKho`);

--
-- Chỉ mục cho bảng `lo_hang`
--
ALTER TABLE `lo_hang`
  ADD PRIMARY KEY (`MaLo`),
  ADD KEY `MaHang` (`MaHang`),
  ADD KEY `MaPhieuNhap` (`MaPhieuNhap`),
  ADD KEY `idx_lo_hsd` (`MaHang`,`HanSuDung`);

--
-- Chỉ mục cho bảng `nha_cung_cap`
--
ALTER TABLE `nha_cung_cap`
  ADD PRIMARY KEY (`MaNCC`);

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
-- Chỉ mục cho bảng `phieu_xuat_kho`
--
ALTER TABLE `phieu_xuat_kho`
  ADD PRIMARY KEY (`MaPhieuXuat`),
  ADD UNIQUE KEY `uq_px_nonce` (`RequestNonce`),
  ADD KEY `idx_px_ycx` (`MaYeuCau`),
  ADD KEY `fk_px_kho` (`MaKho`),
  ADD KEY `fk_px_hang` (`MaHang`),
  ADD KEY `fk_px_user` (`MaNguoiLap`);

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
-- Chỉ mục cho bảng `ton_kho_vi_tri`
--
ALTER TABLE `ton_kho_vi_tri`
  ADD PRIMARY KEY (`MaKho`,`MaViTri`,`MaHang`),
  ADD KEY `MaViTri` (`MaViTri`),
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
-- Chỉ mục cho bảng `vi_tri_kho`
--
ALTER TABLE `vi_tri_kho`
  ADD PRIMARY KEY (`MaViTri`),
  ADD KEY `MaKho` (`MaKho`);

--
-- Chỉ mục cho bảng `yeu_cau_xuat_kho`
--
ALTER TABLE `yeu_cau_xuat_kho`
  ADD PRIMARY KEY (`MaYeuCau`),
  ADD KEY `idx_ycx_status` (`TrangThai`),
  ADD KEY `idx_ycx_assigned` (`MaNhanVienDuocGiao`,`TrangThai`),
  ADD KEY `fk_ycx_kho` (`MaKho`),
  ADD KEY `fk_ycx_hang` (`MaHang`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chi_tiet_chung_tu_nguon`
--
ALTER TABLE `chi_tiet_chung_tu_nguon`
  MODIFY `MaChiTiet` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_don_dat_hang`
--
ALTER TABLE `chi_tiet_don_dat_hang`
  MODIFY `MaChiTiet` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `MaChiTietKiemKe` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  MODIFY `MaChiTietNhap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_phieu_xuat`
--
ALTER TABLE `chi_tiet_phieu_xuat`
  MODIFY `MaChiTiet` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lich_su_thao_tac`
--
ALTER TABLE `lich_su_thao_tac`
  MODIFY `MaLichSu` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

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
-- Ràng buộc cho bảng `chi_tiet_don_dat_hang`
--
ALTER TABLE `chi_tiet_don_dat_hang`
  ADD CONSTRAINT `fk_ctddh_don` FOREIGN KEY (`MaDonHang`) REFERENCES `don_dat_hang` (`MaDonHang`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ctddh_hang` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`);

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
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_3` FOREIGN KEY (`MaChiTietNguon`) REFERENCES `chi_tiet_chung_tu_nguon` (`MaChiTiet`),
  ADD CONSTRAINT `fk_ctpn_lo_hang` FOREIGN KEY (`MaLo`) REFERENCES `lo_hang` (`MaLo`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ctpn_vitri` FOREIGN KEY (`MaViTri`) REFERENCES `vi_tri_kho` (`MaViTri`);

--
-- Ràng buộc cho bảng `chi_tiet_phieu_xuat`
--
ALTER TABLE `chi_tiet_phieu_xuat`
  ADD CONSTRAINT `fk_ctx_lo` FOREIGN KEY (`MaLo`) REFERENCES `lo_hang` (`MaLo`),
  ADD CONSTRAINT `fk_ctx_px` FOREIGN KEY (`MaPhieuXuat`) REFERENCES `phieu_xuat_kho` (`MaPhieuXuat`);

--
-- Ràng buộc cho bảng `don_dat_hang`
--
ALTER TABLE `don_dat_hang`
  ADD CONSTRAINT `fk_ddh_kehoach` FOREIGN KEY (`MaKeHoach`) REFERENCES `ke_hoach_nguyen_lieu` (`MaKeHoach`),
  ADD CONSTRAINT `fk_ddh_ncc` FOREIGN KEY (`MaNCC`) REFERENCES `nha_cung_cap` (`MaNCC`),
  ADD CONSTRAINT `fk_ddh_nguoi` FOREIGN KEY (`MaNguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`);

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
-- Ràng buộc cho bảng `lich_su_xuat_bao_cao`
--
ALTER TABLE `lich_su_xuat_bao_cao`
  ADD CONSTRAINT `fk_lsxbc_kho` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `fk_lsxbc_user` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `tai_khoan` (`MaTaiKhoan`);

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
-- Ràng buộc cho bảng `phieu_xuat_kho`
--
ALTER TABLE `phieu_xuat_kho`
  ADD CONSTRAINT `fk_px_hang` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`),
  ADD CONSTRAINT `fk_px_kho` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `fk_px_user` FOREIGN KEY (`MaNguoiLap`) REFERENCES `tai_khoan` (`MaTaiKhoan`),
  ADD CONSTRAINT `fk_px_ycx` FOREIGN KEY (`MaYeuCau`) REFERENCES `yeu_cau_xuat_kho` (`MaYeuCau`);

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
-- Ràng buộc cho bảng `ton_kho_vi_tri`
--
ALTER TABLE `ton_kho_vi_tri`
  ADD CONSTRAINT `ton_kho_vi_tri_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`),
  ADD CONSTRAINT `ton_kho_vi_tri_ibfk_2` FOREIGN KEY (`MaViTri`) REFERENCES `vi_tri_kho` (`MaViTri`),
  ADD CONSTRAINT `ton_kho_vi_tri_ibfk_3` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`);

--
-- Ràng buộc cho bảng `vai_tro_quyen`
--
ALTER TABLE `vai_tro_quyen`
  ADD CONSTRAINT `vai_tro_quyen_ibfk_1` FOREIGN KEY (`MaVaiTro`) REFERENCES `vai_tro` (`MaVaiTro`),
  ADD CONSTRAINT `vai_tro_quyen_ibfk_2` FOREIGN KEY (`MaQuyen`) REFERENCES `quyen` (`MaQuyen`);

--
-- Ràng buộc cho bảng `vi_tri_kho`
--
ALTER TABLE `vi_tri_kho`
  ADD CONSTRAINT `vi_tri_kho_ibfk_1` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`);

--
-- Ràng buộc cho bảng `yeu_cau_xuat_kho`
--
ALTER TABLE `yeu_cau_xuat_kho`
  ADD CONSTRAINT `fk_ycx_assigned` FOREIGN KEY (`MaNhanVienDuocGiao`) REFERENCES `tai_khoan` (`MaTaiKhoan`),
  ADD CONSTRAINT `fk_ycx_hang` FOREIGN KEY (`MaHang`) REFERENCES `hang_hoa` (`MaHang`),
  ADD CONSTRAINT `fk_ycx_kho` FOREIGN KEY (`MaKho`) REFERENCES `kho` (`MaKho`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- FR06, FR05, FR18: additions missing from the original dump.
ALTER TABLE kho ADD COLUMN LoaiKho VARCHAR(30) NULL AFTER TenKho, ADD COLUMN ViTri VARCHAR(255) NULL AFTER LoaiKho;
ALTER TABLE hang_hoa ADD COLUMN DungTich DECIMAL(10,3) NULL AFTER NhomHang, ADD COLUMN QuyCachBaoBi VARCHAR(100) NULL AFTER DungTich;
ALTER TABLE phieu_hang_loi ADD COLUMN MaLo VARCHAR(30) NULL AFTER MaHang, ADD COLUMN MaKhoXuLy VARCHAR(20) NULL AFTER MaLo;
ALTER TABLE lo_hang ADD COLUMN SoLuongDieuChinh DECIMAL(12,2) NOT NULL DEFAULT 0, ADD COLUMN ThongSoKiemDinh TEXT NULL;
CREATE TABLE yeu_cau_nhap_kho (
 MaYeuCau VARCHAR(30) NOT NULL PRIMARY KEY, MaHang VARCHAR(30) NOT NULL,
 MaChungTu VARCHAR(30) NOT NULL, MaLo VARCHAR(30) NULL,
 SoLuongYeuCau DECIMAL(12,2) NOT NULL, SoLuongDaNhap DECIMAL(12,2) NOT NULL DEFAULT 0,
 MaKho VARCHAR(20) NULL, MaNhanVienDuocGiao VARCHAR(20) NULL, MaNguoiDieuPhoi VARCHAR(20) NULL,
 TrangThai ENUM('CHO_DIEU_PHOI','DA_DIEU_PHOI','DANG_NHAP','HOAN_THANH','HUY') NOT NULL DEFAULT 'CHO_DIEU_PHOI',
 NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, NgayDieuPhoi DATETIME NULL,
 KEY ix_nhap_nguon (MaChungTu,MaHang,MaLo,TrangThai), KEY ix_nhap_nv (MaNhanVienDuocGiao,TrangThai),
 FOREIGN KEY (MaHang) REFERENCES hang_hoa(MaHang), FOREIGN KEY (MaChungTu) REFERENCES chung_tu_nguon(MaChungTu),
 FOREIGN KEY (MaLo) REFERENCES lo_hang(MaLo), FOREIGN KEY (MaKho) REFERENCES kho(MaKho),
 FOREIGN KEY (MaNhanVienDuocGiao) REFERENCES tai_khoan(MaTaiKhoan), FOREIGN KEY (MaNguoiDieuPhoi) REFERENCES tai_khoan(MaTaiKhoan),
 CHECK (SoLuongYeuCau>0 AND SoLuongDaNhap>=0 AND SoLuongDaNhap<=SoLuongYeuCau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE yeu_cau_xuat_cho_dieu_phoi (
 MaYeuCau VARCHAR(30) NOT NULL PRIMARY KEY, MaHang VARCHAR(30) NOT NULL,
 SoLuongYeuCau DECIMAL(12,2) NOT NULL, NguoiNhan VARCHAR(120) NOT NULL, MaChungTu VARCHAR(50) NULL,
 MaNguoiDieuPhoi VARCHAR(20) NULL, TrangThai ENUM('CHO_DIEU_PHOI','DA_DIEU_PHOI','HUY') NOT NULL DEFAULT 'CHO_DIEU_PHOI',
 NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, NgayDieuPhoi DATETIME NULL,
 FOREIGN KEY (MaHang) REFERENCES hang_hoa(MaHang), FOREIGN KEY (MaNguoiDieuPhoi) REFERENCES tai_khoan(MaTaiKhoan),
 CHECK (SoLuongYeuCau>0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE chi_tiet_phieu_nhap ADD COLUMN MaYeuCauNhap VARCHAR(30) NULL, ADD CONSTRAINT fk_ctpn_ycn_v2 FOREIGN KEY (MaYeuCauNhap) REFERENCES yeu_cau_nhap_kho(MaYeuCau);
-- Tồn thực tế theo lô và vị trí; không suy đoán kho từ phiếu tham chiếu QC.
CREATE TABLE ton_lo_vi_tri (
 MaLo VARCHAR(30) NOT NULL, MaKho VARCHAR(20) NOT NULL, MaViTri VARCHAR(30) NOT NULL, SoLuongTon DECIMAL(14,2) NOT NULL DEFAULT 0,
 PRIMARY KEY (MaLo,MaKho,MaViTri), KEY ix_tlvt_kho (MaKho,MaViTri),
 FOREIGN KEY (MaLo) REFERENCES lo_hang(MaLo), FOREIGN KEY (MaKho) REFERENCES kho(MaKho), FOREIGN KEY (MaViTri) REFERENCES vi_tri_kho(MaViTri),
 CHECK (SoLuongTon>=0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE xu_ly_hang_loi (
 MaXuLy BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, MaPhieu VARCHAR(24) NOT NULL, MaLo VARCHAR(30) NOT NULL, MaKho VARCHAR(20) NOT NULL,
 SoLuong DECIMAL(12,2) NOT NULL, HuongXuLy ENUM('TIEU_HUY','TRA_NCC','TAI_CHE') NOT NULL, MaNguoiXuLy VARCHAR(20) NOT NULL,
 NgayXuLy DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq_xu_ly_phieu (MaPhieu),
 FOREIGN KEY (MaPhieu) REFERENCES phieu_hang_loi(MaPhieu), FOREIGN KEY (MaLo) REFERENCES lo_hang(MaLo), FOREIGN KEY (MaKho) REFERENCES kho(MaKho), FOREIGN KEY (MaNguoiXuLy) REFERENCES tai_khoan(MaTaiKhoan), CHECK (SoLuong>0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE dieu_chinh_ton_lo (
 MaChiTietKiemKe BIGINT UNSIGNED NOT NULL PRIMARY KEY, MaLo VARCHAR(30) NOT NULL, MaKho VARCHAR(20) NOT NULL, MaViTri VARCHAR(30) NOT NULL,
 SoLuongDieuChinh DECIMAL(12,2) NOT NULL, MaNguoiXuLy VARCHAR(20) NOT NULL, NgayXuLy DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (MaLo) REFERENCES lo_hang(MaLo), FOREIGN KEY (MaKho) REFERENCES kho(MaKho), FOREIGN KEY (MaViTri) REFERENCES vi_tri_kho(MaViTri), FOREIGN KEY (MaNguoiXuLy) REFERENCES tai_khoan(MaTaiKhoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Phân quyền theo các actor trong báo cáo. Các tài khoản mẫu chỉ dùng localhost.
INSERT INTO vai_tro (MaVaiTro,TenVaiTro,MoTa,TrangThai) VALUES
 ('QLKHO','Bộ phận Quản lý kho','Điều phối và theo dõi kho','ACTIVE'),
 ('KHSX','Bộ phận Lập kế hoạch sản xuất','Lập kế hoạch nguyên liệu','ACTIVE');
INSERT INTO quyen (MaQuyen,TenQuyen,MoTa) VALUES
 ('KHOHANG_QUANLY','Quản lý kho hàng','Quản lý danh mục kho'),
 ('KHO_DIEUPHOI','Điều phối nhập xuất','Tiếp nhận, điều phối lệnh kho'),
 ('NHAPXUATTON_XEM','Theo dõi nhập xuất tồn','Xem giao dịch và tồn kho'),
 ('INPHIEU_THUCHIEN','In phiếu kho','Xem trước, in chứng từ'),
 ('KIEMDINH_QUANLY','Kiểm định lô','Xem và ghi kết quả kiểm định'),
 ('NGUYENLIEU_QUANLY','Quản lý nguyên liệu','Quản lý danh mục nguyên liệu'),
 ('THANHPHAM_QUANLY','Quản lý thành phẩm','Quản lý danh mục thành phẩm'),
 ('BAOCAO_TON_XEM','Xem báo cáo tồn','Xem báo cáo tồn kho tổng hợp');
INSERT IGNORE INTO vai_tro_quyen (MaVaiTro,MaQuyen) SELECT 'ADMIN',MaQuyen FROM quyen;
DELETE FROM vai_tro_quyen WHERE MaVaiTro='NVKHO' AND MaQuyen IN ('KEHOACH_QUANLY','KEHOACH_XEM');
INSERT IGNORE INTO vai_tro_quyen (MaVaiTro,MaQuyen) VALUES
 ('QLKHO','KHO_DIEUPHOI'),('QLKHO','NHAPXUATTON_XEM'),('QLKHO','TONKHO_XEM'),
 ('KHSX','KEHOACH_QUANLY'),('KHSX','KEHOACH_XEM'),('KHSX','TONKHO_XEM'),
 ('BGD','BAOCAO_TON_XEM'),('KIEMDINH','KIEMDINH_QUANLY'),
 ('NVKHO','NHAP_NGUYENLIEU'),('NVKHO','NHAP_THANHPHAM'),('NVKHO','INPHIEU_THUCHIEN'),
 ('NVKHO_NL','INPHIEU_THUCHIEN'),('NVKHO_NL','HANGLOI_XEM'),('NVKHO_NL','HANGLOI_QUANLY'),
 ('NVKHO_TP','INPHIEU_THUCHIEN'),('NVKHO_TP','XUATKHO_QUANLY'),('NVKHO_TP','HANGLOI_XEM'),('NVKHO_TP','HANGLOI_QUANLY');
-- Dữ liệu mẫu từ snapshot: đối soát chính xác 4 dòng tồn tổng/vị trí đã có.
-- Không cộng các phiếu lịch sử chưa xác minh vào tồn hiện tại.
UPDATE kho SET LoaiKho='NGUYEN_LIEU', ViTri='Khu A (demo)' WHERE MaKho='KHO01';
UPDATE kho SET LoaiKho='THANH_PHAM', ViTri='Khu B (demo)' WHERE MaKho='KHO02';
UPDATE hang_hoa SET DungTich=0.500,QuyCachBaoBi='24 chai/thùng (demo)' WHERE MaHang IN ('TP001','TP003');
UPDATE hang_hoa SET DungTich=1.500,QuyCachBaoBi='12 chai/thùng (demo)' WHERE MaHang='TP002';
UPDATE lo_hang SET SoLuongDaNhapKho=10 WHERE MaLo='LO202611282306571286D8';
UPDATE lo_hang SET SoLuongDaNhapKho=5 WHERE MaLo='LO2026112823065780AFE0';
-- HSD GIẢ LẬP dành riêng cho 2 lô demo có tồn thực tế; không sử dụng cho sản xuất.
UPDATE lo_hang SET SoLuongDaNhapKho=2,HanSuDung=DATE_ADD(CURRENT_DATE,INTERVAL 180 DAY) WHERE MaLo='LO20261201211343233186';
UPDATE lo_hang SET SoLuongDaNhapKho=2,HanSuDung=DATE_ADD(CURRENT_DATE,INTERVAL 240 DAY) WHERE MaLo='LO202612012113433DE6D7';
INSERT INTO ton_lo_vi_tri (MaLo,MaKho,MaViTri,SoLuongTon) VALUES
 ('LO_NL_KD002','KHO01','VT002',10),('LO202611282306571286D8','KHO01','VT002',10),
 ('LO2026112823065780AFE0','KHO01','VT003',5),
 ('LO20261201211343233186','KHO02','VT005',2),('LO202612012113433DE6D7','KHO02','VT006',2);
-- Chỉ liên kết các chi tiết phiếu có lô xác định được duy nhất từ chứng từ gốc.
UPDATE chi_tiet_phieu_nhap ct JOIN (SELECT MaPhieuNhap,MaHang,MAX(MaLo) MaLo FROM lo_hang GROUP BY MaPhieuNhap,MaHang HAVING COUNT(*)=1) l ON l.MaPhieuNhap=ct.MaPhieuNhap AND l.MaHang=ct.MaHang SET ct.MaLo=l.MaLo WHERE ct.MaLo IS NULL;
-- Yêu cầu mẫu chờ điều phối (không tăng/giảm tồn kho khi tạo).
INSERT INTO yeu_cau_nhap_kho (MaYeuCau,MaHang,MaChungTu,MaLo,SoLuongYeuCau) VALUES
 ('YCN_DEMO001','NL002','CTNL_TEST001','LO_NL_KD002',10),
 ('YCN_DEMO002','TP001','CTTP_TEST001',NULL,5);
INSERT INTO yeu_cau_xuat_cho_dieu_phoi (MaYeuCau,MaHang,SoLuongYeuCau,NguoiNhan,MaChungTu) VALUES
 ('YCX_DEMO001','TP001',1,'Khách hàng demo','DEMO_XUAT_001');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_QLKHO','quanlykho','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Quản lý kho demo','QLKHO','ACTIVE');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_KHSX','kehoach','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Kế hoạch sản xuất demo','KHSX','ACTIVE');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_BGD','bangiamdoc','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Ban giám đốc demo','BGD','ACTIVE');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_MUA','muahang','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Mua hàng demo','MUAHANG','ACTIVE');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_QC','kiemdinh','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Kiểm định demo','KIEMDINH','ACTIVE');
INSERT INTO tai_khoan (MaTaiKhoan,TenDangNhap,MatKhauHash,HoTen,MaVaiTro,TrangThai) VALUES ('TK_HD','hoidong','$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO','Hội đồng kiểm kê demo','HOIDONG','ACTIVE');
UPDATE tai_khoan SET MatKhauHash='$2y$12$1PWXKGj0l6rKjY/t0YPR5uhEvkC3pvFaYwgVIq7G0RS0uIUY2v3kO' WHERE MaTaiKhoan IN ('TK001','TK_NVKHO01','TK_NVKHO_NL','TK_NVKHO_TP');

-- Ke hoach kiem ke mau, chua co bien ban.
INSERT INTO ke_hoach_kiem_ke (MaKeHoachKiemKe,NgayKiemKe,PhamViKiemKe,TrangThai,NguoiLap) VALUES ('KK_V2_DEMO',CURRENT_DATE,'Kiểm kê demo kho thành phẩm','DA_DUYET','TK_BGD');
INSERT INTO ke_hoach_kiem_ke_kho (MaKeHoachKiemKe,MaKho) VALUES ('KK_V2_DEMO','KHO02');
