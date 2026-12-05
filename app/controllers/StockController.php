<?php
/** FR12 - Tra cứu tồn kho (Bộ phận mua hàng). Chỉ đọc. */
class StockController extends BaseController
{
    public function index(): void
    {
        Auth::allow('TONKHO_XEM');
        $model = new StockModel();

        $q         = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $group     = trim($_GET['group'] ?? '');
        $warehouse = trim($_GET['warehouse'] ?? '');
        $item      = trim($_GET['item'] ?? '');
        $searched  = isset($_GET['search']);   // đã bấm "Tra cứu"

        $error = null; $rows = []; $detail = null; $material = null; $detailError = null;
        $warehouses = []; $groups = [];

        try {
            $warehouses = $model->warehouses();
            $groups = $model->groups();

            // Ngoại lệ 4.1: kho được chọn không thuộc phạm vi được phép xem
            if ($warehouse !== '' && !$model->warehouse($warehouse)) {
                $error = 'Kho được chọn không thuộc phạm vi được phép tra cứu.';
                $warehouse = '';
            } elseif ($searched || $item !== '') {
                $rows = $model->search($q, $group, $warehouse);
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Không thể tải dữ liệu tồn kho.';   // Ngoại lệ 4.2
        }

        if (!$error && $item !== '') {
            try {
                $material = $model->material($item);
                if ($material) { $detail = $model->detail($item, $warehouse); }
                else { $detailError = 'Không thể tải thông tin chi tiết tồn kho.'; }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $detailError = 'Không thể tải thông tin chi tiết tồn kho.';   // Ngoại lệ 4.3
            }
        }

        $title = 'Tra cứu tồn kho';
        $this->render('stock/index', compact(
            'title', 'q', 'group', 'warehouse', 'item', 'searched',
            'rows', 'detail', 'material', 'detailError', 'error', 'warehouses', 'groups'
        ));
    }
}
