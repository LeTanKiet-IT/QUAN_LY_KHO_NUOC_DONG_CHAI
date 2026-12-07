-- UC Quản lý kho hàng – Nguyễn Thị Mỹ Oanh
-- Phiên bản dành cho qlkho_domdom từ main GitHub ngày 06/12/2026.
-- CHẠY 1 LẦN, SAU KHI BACKUP DATABASE.
-- KHÔNG import lại file qlkho_domdom.sql gốc lên CSDL đang có dữ liệu.

-- Hai thuộc tính còn thiếu trong bảng kho theo đặc tả Use Case.
-- NULL để giữ nguyên bản ghi KHO01/KHO02 hiện có; Admin bổ sung vị trí/loại thực tế sau.
-- ViTri ở đây là vị trí/địa chỉ tổng thể của kho; bảng vi_tri_kho quản lý vị trí trong kho.
ALTER TABLE `kho`
  ADD COLUMN `LoaiKho` VARCHAR(30) NULL COMMENT 'NGUYEN_LIEU, THANH_PHAM, HON_HOP' AFTER `TenKho`,
  ADD COLUMN `ViTri` VARCHAR(255) NULL COMMENT 'Vi tri hoac dia chi kho' AFTER `LoaiKho`;

-- Cấp quyền nghiệp vụ riêng; Controller cũng yêu cầu MaVaiTro = ADMIN.
INSERT INTO `quyen` (`MaQuyen`, `TenQuyen`, `MoTa`)
VALUES ('KHOHANG_QUANLY', 'Quản lý kho hàng', 'Admin thêm, sửa, xóa kho và xem danh sách kho');

INSERT IGNORE INTO `vai_tro_quyen` (`MaVaiTro`, `MaQuyen`)
VALUES ('ADMIN', 'KHOHANG_QUANLY');

-- Không xóa dữ liệu, không tự đoán vị trí của các kho cũ,
-- không thay đổi tồn kho hay lịch sử đã có.
