<?php
class PlanController extends BaseController
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        Auth::allow('KEHOACH_XEM');
        $q = trim($_GET['q'] ?? '');
        $status = $_GET['status'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $res = (new PlanModel())->search($q, $status, $page, self::PER_PAGE);
        $items = $res['rows'];
        $pages = max(1, (int)ceil($res['total'] / self::PER_PAGE));
        $total = $res['total'];
        $title = 'Kế hoạch nguyên liệu';
        $this->render('plans/index', compact('title', 'items', 'q', 'status', 'page', 'pages', 'total'));
    }

    public function create(): void
    {
        Auth::allow('KEHOACH_QUANLY');
        if (!(new PlanModel())->productionPlans()) {
            $this->msg('error', 'Không có kế hoạch sản xuất nào còn nhu cầu nguyên liệu chưa được lập kế hoạch.');
            $this->go('/plans');
        }
        $this->form(null);
    }

    public function edit(): void
    {
        Auth::allow('KEHOACH_QUANLY');
        $this->form(trim($_GET['id'] ?? ''));
    }

    public function detail(): void
    {
        Auth::allow('KEHOACH_XEM');
        $model = new PlanModel();
        $plan = $model->find(trim($_GET['id'] ?? ''));
        if (!$plan) { $this->msg('error', 'Kế hoạch không tồn tại.'); $this->go('/plans'); }
        $lines = $model->items($plan['MaKeHoach']);
        $source = null; $sourceLines = []; $siblings = [];
        if (!empty($plan['MaKHSX'])) {
            $siblings = $model->siblings($plan['MaKHSX'], $plan['MaKeHoach']);
            $source = $model->productionPlan($plan['MaKHSX']);
            $sourceLines = $source ? $model->productionLines($plan['MaKHSX']) : [];
        }
        $title = 'Chi tiết kế hoạch ' . $plan['MaKeHoach'];
        $this->render('plans/detail', compact('title', 'plan', 'lines', 'source', 'sourceLines', 'siblings'));
    }

    /** JSON: nhu cầu nguyên liệu tính từ kế hoạch sản xuất được chọn. */
    public function requirements(): void
    {
        Auth::allow('KEHOACH_QUANLY');
        $model = new PlanModel();
        $id = trim($_GET['id'] ?? '');
        $exclude = trim($_GET['exclude'] ?? '') ?: null;
        $source = $model->productionPlan($id);
        header('Content-Type: application/json; charset=utf-8');
        if (!$source || $source['TrangThai'] === 'HUY') {
            http_response_code(404);
            echo json_encode(['error' => 'Không tìm thấy kế hoạch sản xuất.']);
            exit;
        }
        $products = $model->productionLines($id);
        echo json_encode([
            'plan'     => $source,
            'products' => $products,
            'lines'    => array_values(array_filter($model->requirements($id, $exclude), fn($r) => (float)$r['ConLai'] > 0)),
            'siblings' => $model->siblings($id, $exclude),
            'missing'  => array_values(array_map(fn($p) => $p['TenHang'], array_filter($products, fn($p) => (int)$p['SoDinhMuc'] === 0))),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function save(): void
    {
        Auth::allow('KEHOACH_QUANLY');
        $model = new PlanModel();
        $id = trim($_POST['id'] ?? '');
        $isEdit = $id !== '';

        if ($isEdit) {
            $plan = $model->find($id);
            if (!$plan) { $this->msg('error', 'Kế hoạch không tồn tại.'); $this->go('/plans'); }
            if (!in_array($plan['TrangThai'], PlanModel::EDITABLE, true)) {
                $this->msg('error', 'Kế hoạch ở trạng thái hiện tại không được chỉnh sửa.'); $this->go('/plans');
            }
        }

        $khsx = trim($_POST['khsx'] ?? '');
        if ($isEdit && !empty($plan['MaKHSX'])) { $khsx = $plan['MaKHSX']; } // không đổi nguồn khi chỉnh sửa
        $date = $_POST['date'] ?? '';
        $note = trim($_POST['note'] ?? '');
        $codes = $_POST['code'] ?? []; $qtys = $_POST['qty'] ?? []; $notes = $_POST['line_note'] ?? [];
        $back = $isEdit ? '/plans/edit?id=' . urlencode($id) : '/plans/create';
        $err = null;

        $source = $khsx !== '' ? $model->productionPlan($khsx) : null;
        $req = [];
        if (!$source) { $err = 'Vui lòng chọn kế hoạch sản xuất làm căn cứ.'; }
        elseif ($source['TrangThai'] === 'HUY') { $err = 'Kế hoạch sản xuất nguồn đã bị hủy nên không lập được kế hoạch nguyên liệu.'; }
        else {
            $req = $model->requirements($khsx, $isEdit ? $id : null);
            if (!$req) { $err = 'Kế hoạch sản xuất này chưa có định mức nguyên liệu nên không tính được nhu cầu.'; }
            elseif (!$model->remaining($khsx, $isEdit ? $id : null)) { $err = 'Nhu cầu nguyên liệu của kế hoạch sản xuất này đã được lập đủ ở các kế hoạch khác.'; }
        }

        if (!$err) {
            $d = DateTime::createFromFormat('Y-m-d', $date);
            if (!$d || $d->format('Y-m-d') !== $date) { $err = 'Thời gian sử dụng không hợp lệ.'; }
            elseif ($date < date('Y-m-d')) { $err = 'Thời gian sử dụng không được nhỏ hơn ngày hôm nay.'; }
            elseif (mb_strlen($note) > 500) { $err = 'Ghi chú tối đa 500 ký tự.'; }
        }

        $valid = array_flip($model->validMaterialCodes());
        $lines = []; $seen = [];
        if (!$err && (!is_array($codes) || count($codes) === 0)) { $err = 'Vui lòng thêm ít nhất một nguyên liệu.'; }
        if (!$err) {
            foreach ($codes as $i => $code) {
                $code = trim((string)$code); $qty = $qtys[$i] ?? '';
                if (!isset($valid[$code])) { $err = 'Có nguyên liệu không hợp lệ.'; break; }
                if (isset($seen[$code])) { $err = 'Nguyên liệu ' . $code . ' bị trùng trong kế hoạch.'; break; }
                if (!is_numeric($qty) || (float)$qty <= 0) { $err = 'Số lượng của ' . $code . ' phải lớn hơn 0.'; break; }
                $seen[$code] = true;
                // Nhu cầu luôn tính lại ở server, không tin dữ liệu từ trình duyệt
                $lines[] = ['code' => $code, 'qty' => round((float)$qty, 2), 'need' => isset($req[$code]) ? $req[$code]['ConLai'] : null,
                            'note' => mb_substr(trim((string)($notes[$i] ?? '')), 0, 300)];
            }
        }
        if (!$err) {
            foreach ($req as $code => $r) {
                if ((float)$r['ConLai'] > 0 && !isset($seen[$code])) { $err = 'Thiếu nguyên liệu ' . $r['TenHang'] . ' (' . $code . ') theo nhu cầu còn lại của kế hoạch sản xuất.'; break; }
            }
        }
        if ($err) { $this->msg('error', $err); $this->go($back); }

        try {
            $user = Auth::user();
            $savedId = $model->save(['khsx' => $khsx, 'date' => $date, 'note' => $note], $lines, $isEdit ? $id : null, $user['MaTaiKhoan']);
            Auth::log($user['MaTaiKhoan'], $isEdit ? 'CAP_NHAT_KE_HOACH' : 'TAO_KE_HOACH', 'ke_hoach_nguyen_lieu', $savedId, 'Căn cứ ' . $khsx . '; chuyển trạng thái CHO_PHE_DUYET');
            $this->msg('success', 'Đã lưu kế hoạch ' . $savedId . ' và gửi chờ phê duyệt.');
            $this->go('/plans/detail?id=' . urlencode($savedId));
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->msg('error', 'Không lưu được kế hoạch. Vui lòng thử lại.');
            $this->go($back);
        }
    }

    public function delete(): void
    {
        Auth::allow('KEHOACH_QUANLY');
        $model = new PlanModel();
        $id = trim($_POST['id'] ?? '');
        $plan = $id !== '' ? $model->find($id) : null;
        if (!$plan) { $this->msg('error', 'Kế hoạch không tồn tại.'); $this->go('/plans'); }
        if (!in_array($plan['TrangThai'], PlanModel::DELETABLE, true)) {
            $this->msg('error', 'Chỉ xóa được kế hoạch chưa có quyết định cuối cùng (Chờ phê duyệt hoặc Chờ chỉnh sửa).');
            $this->go('/plans/detail?id=' . urlencode($id));
        }
        try {
            $model->delete($id);
            $user = Auth::user();
            Auth::log($user['MaTaiKhoan'], 'XOA_KE_HOACH', 'ke_hoach_nguyen_lieu', $id, 'Xóa kế hoạch ở trạng thái ' . $plan['TrangThai'] . ', căn cứ ' . ($plan['MaKHSX'] ?? ''));
            $this->msg('success', 'Đã xóa kế hoạch ' . $id . '.');
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->msg('error', 'Không xóa được kế hoạch. Vui lòng thử lại.');
        }
        $this->go('/plans');
    }

    private function form(?string $id): void
    {
        $model = new PlanModel();
        $plan = null; $lines = [];
        if ($id !== null) {
            $plan = $model->find($id);
            if (!$plan) { $this->msg('error', 'Kế hoạch không tồn tại.'); $this->go('/plans'); }
            if (!in_array($plan['TrangThai'], PlanModel::EDITABLE, true)) {
                $this->msg('error', 'Chỉ sửa được kế hoạch ở trạng thái Chờ phê duyệt hoặc Chờ chỉnh sửa.'); $this->go('/plans');
            }
            $lines = $model->items($id);
        }
        $materials = $model->materials();
        $productionPlans = $model->productionPlans($id);
        $sourcePlan = ($plan && !empty($plan['MaKHSX'])) ? $model->productionPlan($plan['MaKHSX']) : null;
        $title = $plan ? 'Chỉnh sửa kế hoạch ' . $plan['MaKeHoach'] : 'Lập kế hoạch nguyên liệu';
        $this->render('plans/form', compact('title', 'plan', 'lines', 'materials', 'productionPlans', 'sourcePlan'));
    }
}
