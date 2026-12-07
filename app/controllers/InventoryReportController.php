<?php
/** UC07 - Xem báo cáo tồn kho. Dùng dữ liệu báo cáo TON_KHO có sẵn. */
class InventoryReportController extends BaseController
{
    private const PER_PAGE = 100;

    public function index(): void
    {
        Auth::allow('BAOCAO_TON_XEM');

        $user = Auth::user() ?? [];
        $flt = [
            'warehouse' => trim((string)($_GET['warehouse'] ?? '')),
            'from' => trim((string)($_GET['from'] ?? date('Y-m-01'))),
            'to' => trim((string)($_GET['to'] ?? date('Y-m-d'))),
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $model = new ReportModel();
        $warehouses = [];
        $columns = ReportModel::columns('TON_KHO');
        $rows = [];
        $pageRows = [];
        $pageCount = 1;
        $error = null;

        try {
            $warehouses = $model->warehouses();
            $error = $model->validate('TON_KHO', $flt['warehouse'], $flt['from'], $flt['to']);
            if ($error === null) {
                $rows = $model->rows('TON_KHO', $flt['warehouse'], $flt['from'], $flt['to']);
                if (count($rows) > ReportModel::MAX_ROWS) {
                    $rows = [];
                    $error = 'Báo cáo có hơn ' . ReportModel::MAX_ROWS . ' dòng. Vui lòng chọn một kho để thu hẹp dữ liệu.';
                } else {
                    $pageCount = max(1, (int)ceil(count($rows) / self::PER_PAGE));
                    $page = min($page, $pageCount);
                    $pageRows = array_slice($rows, ($page - 1) * self::PER_PAGE, self::PER_PAGE);
                }
            }
        } catch (Throwable $e) {
            error_log('[UC07] ' . $e->getMessage());
            $error = 'Không thể tải báo cáo tồn kho. Hãy kiểm tra kết nối MySQL.';
        }

        $canExport = strtoupper(trim((string)($user['MaVaiTro'] ?? ''))) === 'ADMIN'
            || strtoupper(trim((string)($user['TenVaiTro'] ?? ''))) === 'ADMIN'
            || in_array('BAOCAO_XUAT', $user['permissions'] ?? [], true);
        $title = 'UC07 – Xem báo cáo tồn kho';
        $this->render('inventory_reports/index', compact(
            'title', 'flt', 'warehouses', 'columns', 'rows', 'pageRows', 'page', 'pageCount', 'error', 'canExport'
        ));
    }
}
