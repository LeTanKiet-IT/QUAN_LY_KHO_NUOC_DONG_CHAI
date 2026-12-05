<?php
/** FR10 - Xuất file báo cáo (Excel/PDF). Dành cho Ban giám đốc (quyền BAOCAO_XUAT). */
class ReportController extends BaseController
{
    private const PREVIEW_LIMIT = 100;

    /** Bộ lọc từ query/form, có giá trị mặc định. */
    private function filters(array $src): array
    {
        return [
            'type'      => (string)($src['type'] ?? 'TON_KHO'),
            'warehouse' => trim((string)($src['warehouse'] ?? '')),
            'from'      => trim((string)($src['from'] ?? date('Y-m-01'))),
            'to'        => trim((string)($src['to'] ?? date('Y-m-d'))),
        ];
    }

    private function isAdmin(): bool
    {
        $u = Auth::user();
        return strtoupper(trim((string)($u['MaVaiTro'] ?? ''))) === 'ADMIN' || strtoupper(trim((string)($u['TenVaiTro'] ?? ''))) === 'ADMIN';
    }

    public function index(): void
    {
        Auth::allow('BAOCAO_XUAT');
        $user = Auth::user();
        $flt = $this->filters($_GET);
        $model = new ReportModel();

        $warehouses = []; $history = []; $error = null; $preview = null; $done = null;
        try {
            $warehouses = $model->warehouses();
            $history = $model->recent($user['MaTaiKhoan'], $this->isAdmin(), 10);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Không thể tải dữ liệu báo cáo. Hãy kiểm tra đã import file SQL FR08/FR10 chưa.';
        }

        if (!$error && isset($_GET['preview'])) {
            $error = $model->validate($flt['type'], $flt['warehouse'], $flt['from'], $flt['to']);   // Ngoại lệ 4.1
            if (!$error) {
                try {
                    $rows = $model->rows($flt['type'], $flt['warehouse'], $flt['from'], $flt['to']);
                    if (count($rows) > ReportModel::MAX_ROWS) {
                        $error = 'Báo cáo có hơn ' . ReportModel::MAX_ROWS . ' dòng. Vui lòng thu hẹp kỳ báo cáo hoặc chọn một kho.';
                    } else {
                        $preview = ['total' => count($rows), 'rows' => array_slice($rows, 0, self::PREVIEW_LIMIT), 'columns' => ReportModel::columns($flt['type'])];
                    }
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $error = 'Không thể tải dữ liệu báo cáo.';                                // Ngoại lệ 4.2
                }
            }
        }

        // Nút "Tải xuống" sau khi xuất thành công
        $doneId = trim((string)($_GET['done'] ?? ''));
        if ($doneId !== '' && !$error) {
            try {
                $d = $model->find($doneId);
                if ($d && ($d['MaTaiKhoan'] === $user['MaTaiKhoan'] || $this->isAdmin())) { $done = $d; }
            } catch (Throwable $e) { error_log($e->getMessage()); }
        }

        $title = 'Xuất file báo cáo';
        $this->render('reports/index', compact('title', 'flt', 'warehouses', 'history', 'error', 'preview', 'done'));
    }

    public function export(): void
    {
        Auth::allow('BAOCAO_XUAT');
        $user = Auth::user();
        $f = $this->filters($_POST);
        $format = (string)($_POST['format'] ?? '');
        $back = '/reports?' . http_build_query($f + ['preview' => 1]);
        $model = new ReportModel();

        try {
            $err = $model->validate($f['type'], $f['warehouse'], $f['from'], $f['to']);
            if (!$err && !isset(ReportModel::FORMATS[$format])) { $err = 'Vui lòng chọn định dạng Excel hoặc PDF.'; }
            if ($err) { $this->msg('error', $err); $this->go('/reports?' . http_build_query($f)); }

            $rows = $model->rows($f['type'], $f['warehouse'], $f['from'], $f['to']);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->msg('error', 'Không thể tải dữ liệu báo cáo.');
            $this->go('/reports?' . http_build_query($f));
        }
        if (!$rows) { $this->msg('error', 'Không có dữ liệu phù hợp với điều kiện báo cáo.'); $this->go($back); }
        if (count($rows) > ReportModel::MAX_ROWS) {
            $this->msg('error', 'Báo cáo có hơn ' . ReportModel::MAX_ROWS . ' dòng. Vui lòng thu hẹp kỳ báo cáo hoặc chọn một kho.');
            $this->go($back);
        }

        $whName = '';
        foreach ($model->warehouses() as $w) { if ($w['MaKho'] === $f['warehouse']) { $whName = $w['TenKho']; } }
        $id = 'BC' . date('ymdHis') . strtoupper(bin2hex(random_bytes(3)));
        $ext = $format === 'EXCEL' ? 'xlsx' : 'pdf';
        $stored = $id . '.' . $ext;
        $dir = ReportModel::storageDir();
        $path = $dir . '/' . $stored;
        $names = ['TON_KHO' => 'BaoCaoTonKho', 'NHAP_KHO' => 'BaoCaoNhapKho', 'XUAT_KHO' => 'BaoCaoXuatKho'];
        $fileName = $names[$f['type']] . '_' . str_replace('-', '', $f['from']) . '_' . str_replace('-', '', $f['to']) . '.' . $ext;

        // Ngoại lệ 7.1: lỗi tạo tệp
        try {
            if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) { throw new RuntimeException('Không tạo được thư mục lưu báo cáo.'); }
            $meta = ReportModel::metaLines($f['type'], $whName, $f['from'], $f['to'], $user['HoTen'], count($rows));
            $model->generate($format, $path, $f['type'], $meta, $rows, $user['HoTen']);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            if (is_file($path)) { @unlink($path); }
            $this->msg('error', 'Xuất báo cáo thất bại. Vui lòng thử lại.');
            $this->go($back);
        }

        // Ngoại lệ 7.2: lỗi ghi lịch sử -> không xác nhận thành công, không cung cấp tệp
        try {
            $model->record(['id' => $id, 'user' => $user['MaTaiKhoan'], 'type' => $f['type'], 'warehouse' => $f['warehouse'],
                'from' => $f['from'], 'to' => $f['to'], 'format' => $format, 'name' => $fileName, 'stored' => $stored, 'rows' => count($rows)]);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            @unlink($path);
            $this->msg('error', 'Chưa thể hoàn tất thao tác xuất báo cáo.');
            $this->go($back);
        }
        Auth::log($user['MaTaiKhoan'], 'XUAT_BAO_CAO', 'lich_su_xuat_bao_cao', $id, ReportModel::TYPES[$f['type']] . ' (' . $format . '), ' . count($rows) . ' dòng, kỳ ' . $f['from'] . ' đến ' . $f['to']);

        $this->msg('success', 'Xuất báo cáo thành công. Nhấn “Tải xuống” để lưu tệp về máy.');
        $this->go('/reports?' . http_build_query($f + ['preview' => 1, 'done' => $id]));
    }

    public function download(): void
    {
        Auth::allow('BAOCAO_XUAT');
        $user = Auth::user();
        $id = trim((string)($_GET['id'] ?? ''));
        $path = null; $rec = null;
        try {
            $rec = $id !== '' ? (new ReportModel())->find($id) : null;
            if ($rec && ($rec['MaTaiKhoan'] === $user['MaTaiKhoan'] || $this->isAdmin())) {
                $p = ReportModel::storageDir() . '/' . basename($rec['TepLuuTru']);
                if (is_file($p) && is_readable($p)) { $path = $p; }
            }
        } catch (Throwable $e) { error_log($e->getMessage()); }

        if ($path === null) {                         // Ngoại lệ 9.1
            $this->msg('error', 'Tải tệp thất bại. Tệp không còn tồn tại hoặc bạn không có quyền tải.');
            $this->go('/reports');
        }
        while (ob_get_level() > 0) { ob_end_clean(); }
        $mime = $rec['DinhDang'] === 'EXCEL' ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' : 'application/pdf';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: attachment; filename="' . str_replace(['"', "\r", "\n"], '', $rec['TenTep']) . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        readfile($path);
        exit;
    }
}
