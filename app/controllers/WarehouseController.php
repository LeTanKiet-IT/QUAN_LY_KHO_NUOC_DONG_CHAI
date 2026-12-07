<?php
/** UC Quản lý kho hàng – Nguyễn Thị Mỹ Oanh. Chỉ Admin được thực hiện. */
final class WarehouseController extends BaseController
{
    private function checkAdmin(): void
    {
        Auth::allow('KHOHANG_QUANLY');
        if (strtoupper(trim((string)(Auth::user()['MaVaiTro'] ?? ''))) !== 'ADMIN') {
            http_response_code(403);
            require dirname(__DIR__) . '/views/errors/403.php';
            exit;
        }
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_warehouses'])) {
            $_SESSION['csrf_warehouses'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_warehouses'];
    }

    private function csrfValid(): bool
    {
        return isset($_SESSION['csrf_warehouses'], $_POST['csrf'])
            && is_string($_POST['csrf'])
            && hash_equals((string)$_SESSION['csrf_warehouses'], $_POST['csrf']);
    }

    private function field(string $key): string
    {
        return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    private function textLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : (int)preg_match_all('/./us', $value);
    }

    public function index(): void
    {
        $this->checkAdmin();
        $model = new WarehouseModel();
        $q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        $q = function_exists('mb_substr') ? mb_substr($q, 0, 100) : substr($q, 0, 100);
        $editId = isset($_GET['edit']) && is_string($_GET['edit']) ? trim($_GET['edit']) : '';
        $addNew = isset($_GET['new']) && $_GET['new'] === '1';
        $csrf = $this->csrfToken();

        $errors = $_SESSION['warehouse_errors'] ?? [];
        $old = $_SESSION['warehouse_old'] ?? null;
        $oldEdit = $_SESSION['warehouse_old_edit'] ?? '';
        unset($_SESSION['warehouse_errors'], $_SESSION['warehouse_old'], $_SESSION['warehouse_old_edit']);
        if (!is_array($errors)) $errors = [];

        $error = '';
        $warehouses = [];
        $summary = ['total' => 0, 'active' => 0, 'locked' => 0, 'withStock' => 0];
        $edit = null;
        try {
            $warehouses = $model->search($q);
            $summary = $model->summary(); // Tổng số thực, không thay đổi khi tìm kiếm.
            if ($editId !== '') {
                $edit = $model->find($editId);
                if ($edit === null) $error = 'Không tìm thấy kho hàng cần chỉnh sửa.';
            }
        } catch (Throwable $e) {
            error_log('Warehouse UC index: ' . $e->getMessage());
            $error = 'Không thể tải dữ liệu kho. Hãy kiểm tra cấu trúc bảng kho và bản cập nhật SQL.';
        }

        $isEditing = $edit !== null;
        $showForm = $isEditing || $addNew || is_array($old);
        $form = ['MaKho' => '', 'TenKho' => '', 'LoaiKho' => '', 'ViTri' => '', 'SucChua' => '', 'TrangThai' => 'ACTIVE'];
        if ($isEditing) $form = array_merge($form, $edit);
        if (is_array($old) && $oldEdit === $editId) $form = array_merge($form, $old);
        $title = 'Quản lý kho hàng';
        $this->render('warehouses/index', compact('title', 'warehouses', 'summary', 'q', 'editId', 'edit', 'form', 'csrf', 'errors', 'error', 'isEditing', 'showForm'));
    }

    /** Kiểm tra cả phía server; thông báo lỗi riêng từng trường theo Use Case. */
    private function validate(array $data): array
    {
        $errors = [];
        if ($data['MaKho'] === '') $errors['MaKho'] = 'Vui lòng nhập mã kho.';
        elseif (!preg_match('/\A[A-Za-z0-9_-]{2,20}\z/D', $data['MaKho']))
            $errors['MaKho'] = 'Mã kho có 2–20 ký tự, chỉ gồm chữ không dấu, số, _ hoặc -.';

        if ($data['TenKho'] === '') $errors['TenKho'] = 'Vui lòng nhập tên kho.';
        elseif ($this->textLength($data['TenKho']) > 100) $errors['TenKho'] = 'Tên kho tối đa 100 ký tự.';

        if (!in_array($data['LoaiKho'], ['NGUYEN_LIEU', 'THANH_PHAM', 'HON_HOP'], true))
            $errors['LoaiKho'] = 'Vui lòng chọn loại kho hợp lệ.';

        if ($data['ViTri'] === '') $errors['ViTri'] = 'Vui lòng nhập vị trí kho.';
        elseif ($this->textLength($data['ViTri']) > 255) $errors['ViTri'] = 'Vị trí kho tối đa 255 ký tự.';

        $value = str_replace(',', '.', $data['SucChua']);
        if (!preg_match('/\A\d{1,12}(?:\.\d{1,2})?\z/D', $value) || (float)$value <= 0)
            $errors['SucChua'] = 'Sức chứa phải lớn hơn 0, tối đa 2 chữ số thập phân.';

        if (!in_array($data['TrangThai'], ['ACTIVE', 'LOCKED'], true))
            $errors['TrangThai'] = 'Trạng thái kho không hợp lệ.';
        return $errors;
    }

    private function redirectErrors(array $errors, array $data, string $originalId): never
    {
        $_SESSION['warehouse_errors'] = $errors;
        $_SESSION['warehouse_old'] = $data;
        $_SESSION['warehouse_old_edit'] = $originalId;
        $this->go('/warehouses' . ($originalId === '' ? '?new=1' : '?edit=' . rawurlencode($originalId)) . '#warehouse-form');
    }

    public function save(): void
    {
        $this->checkAdmin();
        if (!$this->csrfValid()) {
            $this->msg('error', 'Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.');
            $this->go('/warehouses');
        }

        $originalId = $this->field('original_id');
        $data = [
            'MaKho' => strtoupper($this->field('MaKho')),
            'TenKho' => $this->field('TenKho'),
            'LoaiKho' => $this->field('LoaiKho'),
            'ViTri' => $this->field('ViTri'),
            'SucChua' => str_replace(',', '.', $this->field('SucChua')),
            'TrangThai' => $this->field('TrangThai')
        ];
        $errors = $this->validate($data);
        if ($originalId !== '' && $data['MaKho'] !== $originalId)
            $errors['MaKho'] = 'Không được thay đổi mã kho đã tạo.';
        if ($errors) $this->redirectErrors($errors, $data, $originalId);

        $model = new WarehouseModel();
        try {
            if ($originalId === '') {
                if ($model->find($data['MaKho']) !== null) {
                    $this->redirectErrors(['MaKho' => 'Mã kho đã tồn tại.'], $data, '');
                }
                $model->create($data, (string)Auth::user()['MaTaiKhoan']);
                $this->msg('success', 'Thêm kho hàng thành công.');
            } else {
                if (!$model->update($originalId, $data, (string)Auth::user()['MaTaiKhoan'])) {
                    $this->msg('error', 'Không tìm thấy kho hàng để cập nhật.');
                    $this->go('/warehouses');
                }
                $this->msg('success', 'Cập nhật kho hàng thành công.');
            }
        } catch (PDOException $e) {
            error_log('Warehouse UC save: ' . $e->getMessage());
            if ($originalId === '' && (int)($e->errorInfo[1] ?? 0) === 1062)
                $this->redirectErrors(['MaKho' => 'Mã kho đã tồn tại.'], $data, '');
            $this->msg('error', 'Không thể lưu thông tin kho. Vui lòng kiểm tra cơ sở dữ liệu.');
            $this->go('/warehouses');
        } catch (Throwable $e) {
            error_log('Warehouse UC save: ' . $e->getMessage());
            $this->msg('error', 'Không thể lưu thông tin kho hàng.');
            $this->go('/warehouses');
        }
        $this->go('/warehouses');
    }

    public function delete(): void
    {
        $this->checkAdmin();
        if (!$this->csrfValid()) {
            $this->msg('error', 'Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.');
            $this->go('/warehouses');
        }
        $id = $this->field('MaKho');
        if ($id === '') {
            $this->msg('error', 'Chưa chọn kho cần xóa.');
            $this->go('/warehouses');
        }
        try {
            $result = (new WarehouseModel())->delete($id, (string)Auth::user()['MaTaiKhoan']);
            if ($result === 'DELETED') $this->msg('success', 'Xóa kho hàng thành công.');
            elseif ($result === 'HAS_STOCK') $this->msg('error', 'Không thể xóa kho hàng đang có dữ liệu tồn kho.');
            elseif ($result === 'REFERENCED') $this->msg('error', 'Không thể xóa kho: kho vẫn được phiếu nhập, xuất hoặc dữ liệu nghiệp vụ khác tham chiếu.');
            else $this->msg('error', 'Không tìm thấy kho hàng cần xóa.');
        } catch (Throwable $e) {
            error_log('Warehouse UC delete: ' . $e->getMessage());
            $this->msg('error', 'Không thể xóa kho hàng. Hãy kiểm tra dữ liệu liên quan.');
        }
        $this->go('/warehouses');
    }
}
