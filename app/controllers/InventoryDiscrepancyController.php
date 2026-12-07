<?php
/** UC09 - Xử lý chênh lệch kiểm kê đã được xác nhận trong UC22. */
class InventoryDiscrepancyController extends BaseController
{
    private function authorize(): array
    {
        Auth::allow('KIEMKE_XULY');
        return Auth::user() ?? [];
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['uc09_csrf'])) {
            $_SESSION['uc09_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['uc09_csrf'];
    }

    private function verifyCsrf(): void
    {
        $expected = $this->csrfToken();
        $received = $_POST['csrf'] ?? '';
        if (!is_string($received) || !hash_equals($expected, $received)) {
            http_response_code(403);
            exit('Phiên gửi biểu mẫu không hợp lệ. Hãy tải lại trang.');
        }
    }

    public function index(): void
    {
        $this->authorize();
        $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        $status = (string)($_GET['status'] ?? 'CHO_XU_LY');
        if (!in_array($status, ['', 'CHO_XU_LY', 'DA_XU_LY'], true)) {
            $status = 'CHO_XU_LY';
        }

        $records = [];
        $error = null;
        try {
            $model = new InventoryDiscrepancyModel();
            $records = $model->records($q, $status);
            foreach ($records as &$record) {
                $record['details'] = $model->detailRows($record['MaBienBan']);
                foreach($record['details'] as &$line) $line['lotPositions']=$model->lotPositions($record['MaKho'],$line['MaHang']);
                unset($line);
            }
            unset($record);
        } catch (Throwable $e) {
            error_log('[UC09] ' . $e->getMessage());
            $error = 'Không thể tải dữ liệu xử lý chênh lệch. Hãy kiểm tra database đã có các bảng kiểm kê UC22.';
        }

        $csrf = $this->csrfToken();
        $title = 'UC09 – Xử lý chênh lệch kiểm kê';
        $this->render('inventory_discrepancies/index', compact('title', 'records', 'q', 'status', 'csrf', 'error'));
    }

    public function process(): void
    {
        $user = $this->authorize();
        $this->verifyCsrf();
        $detailId = trim((string)($_POST['id'] ?? ''));
        $action = (string)($_POST['action'] ?? '');
        if (!preg_match('/^\d{1,20}$/D', $detailId)) {
            $this->msg('error', 'Mã dòng kiểm kê không hợp lệ.');
            $this->go('/inventory-discrepancies');
        }

        try {
            $model = new InventoryDiscrepancyModel();
            if (in_array($action, ['approve', 'reject'], true)) {
                $model->decide(
                    $detailId,
                    $action,
                    trim((string)($_POST['cause'] ?? '')),
                    trim((string)($_POST['resolution'] ?? '')),
                    (string)($user['MaTaiKhoan'] ?? '')
                );
                $this->msg('success', $action === 'approve'
                    ? 'Đã duyệt chênh lệch. Hãy cập nhật tồn kho sau khi kiểm tra biện pháp xử lý.'
                    : 'Đã từ chối xử lý chênh lệch. Tồn kho được giữ nguyên.');
            } elseif ($action === 'apply') {
                $parts=explode('|',(string)($_POST['lot_position']??''));
                if(count($parts)!==2)throw new RuntimeException('Vui lòng chọn lô và vị trí cần điều chỉnh.');
                $model->apply($detailId,(string)($user['MaTaiKhoan']??''),$parts[0],$parts[1]);
                $this->msg('success', 'Đã áp dụng chênh lệch vào số tồn hiện tại và ghi nhật ký thao tác.');
            } else {
                throw new InvalidArgumentException('Thao tác xử lý không hợp lệ.');
            }
        } catch (InvalidArgumentException | RuntimeException $e) {
            $this->msg('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('[UC09 process] ' . $e->getMessage());
            $this->msg('error', 'Không thể cập nhật chênh lệch. Dữ liệu chưa được thay đổi.');
        }
        $this->go('/inventory-discrepancies?status=CHO_XU_LY');
    }

    public function complete(): void
    {
        $user = $this->authorize();
        $this->verifyCsrf();
        $recordId = trim((string)($_POST['record_id'] ?? ''));
        if ($recordId === '') {
            $this->msg('error', 'Thiếu mã biên bản kiểm kê.');
            $this->go('/inventory-discrepancies');
        }
        try {
            (new InventoryDiscrepancyModel())->completeNoDiscrepancy(
                $recordId,
                (string)($user['MaTaiKhoan'] ?? '')
            );
            $this->msg('success', 'Đã hoàn tất biên bản không có chênh lệch; tồn kho không thay đổi.');
        } catch (Throwable $e) {
            error_log('[UC09 complete] ' . $e->getMessage());
            $this->msg('error', $e instanceof RuntimeException ? $e->getMessage() : 'Không thể hoàn tất biên bản.');
        }
        $this->go('/inventory-discrepancies?status=CHO_XU_LY');
    }
}
