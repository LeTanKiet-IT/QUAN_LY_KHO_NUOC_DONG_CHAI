# Biên bản kiểm tra bản tích hợp v2

## Đã thực hiện trong môi trường sửa mã
- PHP CLI: kiểm tra cú pháp toàn bộ 83 file PHP, 83/83 không có lỗi cú pháp.
- Kiểm tra password_verify cho mật khẩu demo: true.
- Kiểm tra tĩnh mã nguồn, các câu SQL, đối chiếu với báo cáo 22 FR, ưu tiên giao dịch kho.
- Không có MySQL/MariaDB server, driver pdo_mysql và mbstring trong môi trường này. Chưa xác nhận import SQL thành công hay kết quả giao dịch trên localhost, chưa chạy 93 test case trong báo cáo.

## Checklist chạy thử trên XAMPP (tất cả các dòng dưới đây chưa chạy thực tế)
| FR | Tình huống | Kết quả mong đợi |
|---|---|---|
| 01–03 | Đăng nhập đúng/sai, đăng xuất, khóa tài khoản, thử URL trái quyền | Chỉ người dùng hợp lệ và đúng quyền được truy cập |
| 04–06 | Thêm/sửa/xóa danh mục, mã trùng, kho chứa hàng | Không xóa dữ liệu được tham chiếu; sức chứa không dưới tồn |
| 07/10/12/15 | So sánh tồn, lọc, xuất file và xem giao dịch sau nhập/xuất | Các số liệu cùng phạm vi khớp nhau |
| 08/11/13 | Tạo kế hoạch, gửi duyệt, duyệt/từ chối/chỉnh sửa, tạo đơn | Trạng thái đúng, lưu chi tiết hợp lệ |
| 14 | Điều phối 3 yêu cầu demo, thử sai kho/sai nhân viên | Chỉ phân công hợp lệ, tồn không đổi |
| 14 | Điều phối hai yêu cầu vượt tổng lượng khả dụng | Từ chối yêu cầu vượt mức |
| 16 | Nhập theo yêu cầu được giao; thử sai nhân viên/kho, vượt số lượng | Từ chối sai; nhập đúng thì đồng bộ ba cấp tồn |
| 16 | Nhập thành phẩm không HSD, hoặc HSD đã qua | Từ chối |
| 17 | Xuất 1 thùng TP001; thử lô hết hạn, vượt tồn, vượt yêu cầu | Chỉ giao dịch hợp lệ giảm đồng thời tồn tổng, lô, vị trí |
| 18 | Lập hàng lỗi có tồn, xử lý một phần, thử xử lý lại | Lập phiếu không giảm tồn; xử lý đúng một lần |
| 18 | Hàng khách trả từ phiếu xuất hợp lệ; thử vượt lượng đã xuất | Không trừ tồn khả dụng lần thứ hai; chặn vượt lượng |
| 19 | Xem/in phiếu nhập, xuất; thử URL trái quyền | Hiển thị phiếu hợp lệ, ghi lịch sử yêu cầu in |
| 20/21 | Đăng nhập kiểm định, lưu thông số và kết luận; thử tài khoản khác | Chỉ quyền kiểm định được ghi kết quả |
| 22/09 | Lập biên bản KK_V2_DEMO, phê duyệt chênh lệch, chọn đúng lô/vị trí và áp dụng | Tồn chỉ thay đổi khi áp dụng đã duyệt, đồng bộ ba cấp tồn |

Sau từng giao dịch chạy database/kiem_tra_ton_kho.sql. Không đánh dấu đạt nếu chưa kiểm tra kết quả thực tế. Dữ liệu lịch sử không xác minh phải được đối soát riêng.
