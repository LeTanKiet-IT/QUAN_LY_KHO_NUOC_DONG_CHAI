-- Chạy một lần trên CSDL hiện hữu để phân biệt hàng lỗi/trả về từ NCC hay khách hàng.
-- Các phiếu cũ được giữ nguyên; nguồn chưa xác định sẽ hiển thị là "Chưa phân loại".
ALTER TABLE phieu_hang_loi
  ADD COLUMN NguonTraVe ENUM('NHA_CUNG_CAP','KHACH_HANG') NULL AFTER NhaCungCap;

-- Với phiếu mới, ứng dụng yêu cầu chọn nguồn và nhập tên đối tác.
