# Hướng dẫn chạy và kiểm thử trên XAMPP

## 1. Sao lưu và giải nén source

1. Nếu đang có database `qlkho_domdom`, mở phpMyAdmin và xuất một bản sao lưu trước khi thay đổi.
2. Giải nén `QUAN_LY_KHO_NUOC_DONG_CHAI.zip` vào `C:\xampp\htdocs`.
3. Kiểm tra đường dẫn sau khi giải nén là `C:\xampp\htdocs\QUAN_LY_KHO_NUOC_DONG_CHAI\public\index.php` (không bị lồng thêm một thư mục cùng tên).

## 2. Khởi động Apache và MySQL

1. Mở XAMPP Control Panel.
2. Bấm **Start** cho **Apache** và **MySQL**.
3. Mở `http://localhost/phpmyadmin/` để quản lý MySQL.

## 3. Tạo hoặc cập nhật database

### Cài mới

1. Trong phpMyAdmin, tạo database tên `qlkho_domdom`, collation `utf8mb4_unicode_ci`.
2. Chọn database vừa tạo, mở tab **Import**, chọn `database/qlkho_domdom.sql`, rồi bấm **Import**.
3. Vẫn chọn database `qlkho_domdom`, import tiếp `database/uc07_uc09_migration.sql` để cấp quyền xử lý UC09.

### Đã có database từ bản trước

1. Không import lại `database/qlkho_domdom.sql` vì file này chứa dữ liệu khởi tạo.
2. Sao lưu database, chọn `qlkho_domdom` trong phpMyAdmin, rồi import **chỉ** `database/uc07_uc09_migration.sql`.
3. Migration dùng `INSERT IGNORE`, có thể chạy lại mà không tạo quyền trùng.

UC07 dùng lại quyền `TONKHO_XEM` hiện có. UC09 dùng quyền mới `KIEMKE_XULY`, được cấp mặc định cho `ADMIN` và `BGD`. Migration không tạo bảng mới và không sửa/xóa dữ liệu kiểm kê UC22.

## 4. Kiểm tra cấu hình kết nối

Mở `app/config/config.php` và xác nhận các giá trị phù hợp với XAMPP:

```php
define('BASE_URL', '/QUAN_LY_KHO_NUOC_DONG_CHAI/public');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'qlkho_domdom');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Nếu MySQL của bạn có mật khẩu khác, cập nhật `DB_PASS`. XAMPP cần bật `pdo_mysql` và `mbstring` trong PHP. Nếu route trả về 404, bật Apache `mod_rewrite` và cho phép `.htaccess` bằng `AllowOverride All`.

## 5. Mở ứng dụng và đăng nhập

1. Truy cập `http://localhost/QUAN_LY_KHO_NUOC_DONG_CHAI/public/`.
2. Đăng nhập bằng tài khoản demo `admin`, mật khẩu `password` (được mô tả trong màn hình đăng nhập).
3. Trong **Quản lý tài khoản**, có thể tạo tài khoản kiểm thử và chọn vai trò **Ban giám đốc (BGD)**. Vai trò này có `TONKHO_XEM` và sau migration có `KIEMKE_XULY`.

## 6. Kiểm thử UC07 – Xem báo cáo tồn kho

1. Đăng nhập bằng `admin` hoặc tài khoản có quyền `TONKHO_XEM`.
2. Mở **Báo cáo tồn kho** trên menu hoặc truy cập `/inventory-report`.
3. Chọn một kho hoặc **Tất cả kho**, chọn kỳ ngày hợp lệ (không quá 366 ngày), rồi bấm **Xem báo cáo**.
4. Đối chiếu các cột **Nhập trong kỳ**, **Xuất trong kỳ**, **Tồn hiện tại**. Màn hình này chỉ đọc dữ liệu.
5. Tài khoản có thêm quyền `BAOCAO_XUAT` sẽ thấy nút **Xuất Excel / PDF**, dẫn sang chức năng xuất báo cáo hiện có.

## 7. Kiểm thử UC09 – Xử lý chênh lệch kiểm kê

1. Đăng nhập bằng `admin` hoặc tài khoản BGD đã được cấp quyền `KIEMKE_XULY`.
2. Nếu chưa có biên bản, mở UC22 **Lập biên bản kiểm kê**, chọn một kế hoạch kiểm kê đã duyệt và kho trong phạm vi. Database mẫu có kế hoạch `KKDEMO001` cho `KHO01`.
3. Nhập số thực tế khác tồn hệ thống ở ít nhất một dòng, lưu tạm nếu cần, rồi bấm **Xác nhận lập biên bản**. UC22 ghi nhận snapshot/chênh lệch và chuyển biên bản sang chờ xử lý; thao tác này chưa đổi tồn.
4. Mở **Xử lý chênh lệch kiểm kê**. Nhập nguyên nhân và biện pháp, sau đó bấm **Duyệt** hoặc **Từ chối**.
5. Dòng đã duyệt chuyển sang **Đã duyệt · chờ cập nhật tồn**. Bấm **Cập nhật tồn kho** để cộng/trừ đúng phần chênh lệch vào tồn hiện tại. Dòng bị từ chối không làm đổi tồn.
6. Khi mọi chênh lệch của biên bản đã được cập nhật hoặc từ chối, biên bản chuyển sang **Đã xử lý**. Biên bản không có chênh lệch có nút hoàn tất riêng và không đổi tồn.
7. Quay lại UC07 để kiểm tra số tồn sau khi cập nhật. UC22 vẫn có thể mở xem chi tiết tại `/inventory-counts/detail?id=...`.

## 8. Kiểm tra phân quyền

1. Tạo tài khoản thử với vai trò **Nhân viên kho nguyên liệu (NVKHO_NL)**.
2. Đăng nhập tài khoản đó và truy cập trực tiếp `/inventory-discrepancies`.
3. Hệ thống phải trả về trang **403 – Không đủ quyền truy cập** vì vai trò này không có `KIEMKE_XULY`.
4. Đăng nhập lại bằng admin/BGD để tiếp tục kiểm thử nghiệp vụ.

Khi triển khai thật, hãy đổi mật khẩu demo và cấp `KIEMKE_XULY` cho đúng vai trò theo quy trình của đơn vị.

## Bổ sung FR18 — Thành phẩm và xử lý hàng lỗi
1. Sao lưu database trước khi nâng cấp.
2. Mở phpMyAdmin, chọn database của dự án và chạy một lần file `database/fr18_finished_goods_and_defects.sql`.
3. Chạy dự án như hướng dẫn bên trên; truy cập mục **Quản lý thành phẩm** trong menu.
4. Phiếu hàng lỗi mới cần chọn lô đã nhập kho. Khi xác nhận xử lý, chọn kho; hệ thống khóa bản ghi tồn trong giao dịch, kiểm tra tồn kho và lượng còn lại của lô, ghi sổ `xu_ly_hang_loi`, cập nhật tồn và chuyển phiếu sang Đã xử lý. Phiếu đã xử lý không thể trừ tồn lần nữa.

Migration thêm trường `DungTich` (lít) và `QuyCachBaoBi` vào `hang_hoa`, thêm liên kết lô/kho vào phiếu hàng lỗi và tạo sổ xử lý. Hai trường thành phẩm được để NULL cho dữ liệu cũ; form mới bắt buộc nhập khi tạo/cập nhật thành phẩm.


### Bổ sung nguồn hàng lỗi / trả về (NCC hoặc khách hàng)

Nếu bạn đã cài database trước đó, chạy một lần file `database/fr18_return_source.sql` trong phpMyAdmin. Phiếu mới yêu cầu chọn nguồn trả về và nhập tên nhà cung cấp/khách hàng; danh sách có cột nguồn, đối tác và bộ lọc theo nguồn. Phiếu cũ được giữ nguyên, nguồn chưa xác định hiển thị là “Chưa phân loại”.
