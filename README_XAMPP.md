# Hướng dẫn cài đặt bản tích hợp v2 – Nhóm Đom Đóm

## Cài đặt độc lập trên XAMPP (PHP 8.1+, MySQL/MariaDB, PDO MySQL, mbstring)
1. Sao lưu thư mục dự án cũ và xuất database `qlkho_domdom` bằng phpMyAdmin. Không xóa database cũ.
2. Giải nén thư mục `QUAN_LY_KHO_NUOC_DONG_CHAI` vào `C:\xampp\htdocs` (hoặc thư mục htdocs thực tế). Nếu trùng tên, đổi tên thư mục cũ trước, không chép đè.
3. Bật Apache và MySQL trong XAMPP. Vào http://localhost/phpmyadmin/ ở cấp máy chủ, chọn Nhập (Import), chọn duy nhất `database/qlkho_domdom_v2.sql` rồi thực hiện. Script tự tạo database `qlkho_domdom_v2`. Chỉ nhập một lần vào database mới, chưa chứa bảng. Không nhập các file trong `database/legacy`.
4. Mở http://localhost/QUAN_LY_KHO_NUOC_DONG_CHAI/public/login . Đăng nhập admin / password.
5. Nếu MySQL dùng mật khẩu, cổng hoặc host khác, chỉnh `app/config/config.php` cho phù hợp (DB_HOST có thể chứa `;port=3307`).

## Tài khoản demo – mật khẩu tất cả: password
| Tên đăng nhập | Vai trò |
|---|---|
| admin | Quản trị |
| quanlykho | Quản lý kho / điều phối |
| kehoach | Lập kế hoạch |
| bangiamdoc | Ban giám đốc |
| muahang | Mua hàng |
| kiemdinh | Kiểm định |
| hoidong | Hội đồng kiểm kê |
| nhanvienkho | Nhân viên kho chung |
| nvkho_nguyenlieu | Nhân viên nguyên liệu |
| nvkho_thanhpham | Nhân viên thành phẩm |

Chỉ sử dụng tài khoản/mật khẩu và dữ liệu này ở môi trường demo nội bộ. Không đưa bản này lên Internet mà chưa đổi mật khẩu, kiểm tra quyền và cấu hình máy chủ.

## Demo liên chức năng
- Đăng nhập `quanlykho`, vào Điều phối, chọn YCN_DEMO001 (NL002, 10 cái, KHO01, nvkho_nguyenlieu) hoặc YCN_DEMO002 (TP001, 5 thùng, KHO02, nvkho_thanhpham). Điều phối YCX_DEMO001 cho kho KHO02 và nvkho_thanhpham.
- Đăng nhập nhân viên được giao, mở Nhập kho, chọn chứng từ và yêu cầu tương ứng, vị trí, số lượng; thành phẩm phải khai báo HSD hợp lệ. Sau khi lưu, kiểm tra tồn và trạng thái yêu cầu.
- Đăng nhập nvkho_thanhpham, vào Lập phiếu xuất, chọn yêu cầu đã giao, lô còn HSD và số lượng 1. Kiểm tra phiếu và tồn.
- Đăng nhập hoidong, chọn kế hoạch KK_V2_DEMO để kiểm kê.
- Dùng file `database/kiem_tra_ton_kho.sql` trong tab SQL của database v2 để đọc kết quả đối soát. Các dòng tồn demo phải nhất quán.

## Dữ liệu và giới hạn
- Database v2 dựa trên snapshot SQL của ZIP, không phải bản database đang chạy trên máy người dùng. Các chỉnh sửa SQL thực hiện riêng trên máy sau khi xuất snapshot không tự chuyển sang đây.
- HSD của hai lô thành phẩm demo, quy cách và vị trí mô tả là dữ liệu giả lập. Không suy đoán HSD hay khôi phục tồn từ mọi phiếu lịch sử. Những bản ghi lịch sử thiếu căn cứ cần đối soát bằng chứng từ gốc.
- Điều phối nhập có liên kết với phiếu nhập, yêu cầu xuất được tiếp nhận từ chứng từ tham chiếu nhập tay; không triển khai hệ thống bán hàng ngoài phạm vi báo cáo.
- Kiểm định ghi nhận thông số dạng văn bản, kết luận và ghi chú; không tự động kết luận theo ngưỡng chưa được đặc tả.
- Xử lý chênh lệch kiểm kê yêu cầu một lô/vị trí xác định cho mỗi dòng; nếu chênh lệch phân tán nhiều lô hoặc phát hiện lô mới chưa có hồ sơ thì cần quy trình phân bổ/đối soát bổ sung.
- Hàng khách trả về được xử lý ngoài tồn khả dụng, không tự cộng hàng chưa đạt QC; chưa có khu cách ly vật lý được quản lý riêng.
- Sức chứa vẫn dùng đơn vị quy ước của đề tài, chưa quy đổi thể tích/khối lượng vật lý. FR15 giữ giới hạn dòng của phiên bản gốc. In phiếu dùng trình duyệt.
- PHP lint đã chạy, chưa chạy giao dịch MySQL/MariaDB trong môi trường tạo bản vá. Xem KIEM_THU.md trước khi sử dụng để bảo vệ báo cáo.
