<?php
/** FR13 - Quản lý đơn đặt hàng (Bộ phận mua hàng). */
class OrderController extends BaseController
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $q = mb_substr(trim($_GET['q'] ?? ''), 0, 100);
        $status = $_GET['status'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $res = (new OrderModel())->search($q, $status, $page, self::PER_PAGE);
        $items = $res['rows'];
        $total = $res['total'];
        $pages = max(1, (int)ceil($total / self::PER_PAGE));
        $title = 'Quản lý đơn đặt hàng';
        $this->render('orders/index', compact('title', 'items', 'q', 'status', 'page', 'pages', 'total'));
    }

    public function create(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $model = new OrderModel();
        $plans = $model->availablePlans();
        if (!$plans) {
            $this->msg('error', 'Không có kế hoạch nguyên liệu đã phê duyệt nào còn số lượng cần mua chưa đặt hàng.');
            $this->go('/orders');
        }
        if (!$model->suppliers()) {
            $this->msg('error', 'Chưa có nhà cung cấp nào được khai báo trong hệ thống.');
            $this->go('/orders');
        }
        $title = 'Tạo đơn đặt hàng';
        $this->render('orders/form', ['title' => $title, 'order' => null, 'items' => [], 'plans' => $plans, 'suppliers' => $model->suppliers(), 'planLines' => []]);
    }

    public function edit(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $model = new OrderModel();
        $order = $model->find(trim($_GET['id'] ?? ''));
        if (!$order) { $this->msg('error', 'Đơn đặt hàng không tồn tại.'); $this->go('/orders'); }
        if (!in_array($order['TrangThai'], OrderModel::EDITABLE, true)) {
            $this->msg('error', 'Chỉ sửa được đơn đặt hàng ở trạng thái “Chờ gửi”.');
            $this->go('/orders/detail?id=' . urlencode($order['MaDonHang']));
        }
        $title = 'Sửa đơn đặt hàng ' . $order['MaDonHang'];
        $this->render('orders/form', [
            'title' => $title, 'order' => $order, 'items' => $model->items($order['MaDonHang']),
            'plans' => [], 'suppliers' => $model->suppliers(),
            'planLines' => array_values($model->planLines($order['MaKeHoach'], $order['MaDonHang'])),
        ]);
    }

    public function detail(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $model = new OrderModel();
        $order = $model->find(trim($_GET['id'] ?? ''));
        if (!$order) { $this->msg('error', 'Đơn đặt hàng không tồn tại.'); $this->go('/orders'); }
        $title = 'Chi tiết đơn đặt hàng ' . $order['MaDonHang'];
        $this->render('orders/detail', ['title' => $title, 'order' => $order, 'items' => $model->items($order['MaDonHang'])]);
    }

    /** JSON: các dòng nguyên liệu của kế hoạch đã chọn (bước 5-6 của Basic Flow). */
    public function planLines(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $model = new OrderModel();
        $id = trim($_GET['id'] ?? '');
        $plan = $id !== '' ? $model->plan($id) : null;
        header('Content-Type: application/json; charset=utf-8');
        if (!$plan || $plan['TrangThai'] !== 'DA_PHE_DUYET') {
            http_response_code(404);
            echo json_encode(['error' => 'Kế hoạch nguyên liệu chưa được phê duyệt hoặc không tồn tại.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        echo json_encode([
            'plan'  => $plan,
            'lines' => array_values($model->planLines($id)),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function save(): void
    {
        Auth::allow('DONHANG_QUANLY');
        $model = new OrderModel();
        $id = trim($_POST['id'] ?? '');
        $isEdit = $id !== '';
        $order = null;
        $back = $isEdit ? '/orders/edit?id=' . urlencode($id) : '/orders/create';

        if ($isEdit) {
            $order = $model->find($id);
            if (!$order) { $this->msg('error', 'Đơn đặt hàng không tồn tại.'); $this->go('/orders'); }
            if (!in_array($order['TrangThai'], OrderModel::EDITABLE, true)) {
                $this->msg('error', 'Chỉ sửa được đơn đặt hàng ở trạng thái “Chờ gửi”.'); $this->go('/orders');
            }
        }

        $planId   = $isEdit ? $order['MaKeHoach'] : trim($_POST['plan'] ?? '');
        $supplier = trim($_POST['supplier'] ?? '');
        $date     = trim($_POST['date'] ?? '');
        $note     = trim($_POST['note'] ?? '');
        $sel      = $_POST['sel'] ?? [];
        $qtys     = $_POST['qty'] ?? [];
        $notes    = $_POST['line_note'] ?? [];
        $err = null;

        $plan = $planId !== '' ? $model->plan($planId) : null;
        if (!$plan) { $err = 'Vui lòng chọn kế hoạch nguyên liệu nguồn.'; }
        elseif (!$isEdit && $plan['TrangThai'] !== 'DA_PHE_DUYET') { $err = 'Chỉ được đặt hàng từ kế hoạch nguyên liệu đã phê duyệt.'; }
        elseif ($supplier === '' || !$model->supplier($supplier)) { $err = 'Vui lòng chọn nhà cung cấp hợp lệ.'; }

        if (!$err) {
            $d = DateTime::createFromFormat('Y-m-d', $date);
            $orderDay = $isEdit ? date('Y-m-d', strtotime($order['NgayDat'])) : date('Y-m-d');
            if (!$d || $d->format('Y-m-d') !== $date) { $err = 'Ngày dự kiến nhận hàng không hợp lệ.'; }
            elseif ($date < $orderDay) { $err = 'Ngày dự kiến nhận hàng không được trước ngày đặt hàng (' . date('d/m/Y', strtotime($orderDay)) . ').'; }
            elseif (mb_strlen($note) > 500) { $err = 'Ghi chú tối đa 500 ký tự.'; }
        }

        $lines = [];
        if (!$err) {
            if (!is_array($sel) || !$sel) { $err = 'Vui lòng chọn ít nhất một dòng nguyên liệu cần đặt.'; }
            else {
                $avail = $model->planLines($planId, $isEdit ? $id : null);
                foreach (array_keys($sel) as $code) {
                    $code = (string)$code;
                    if (!isset($avail[$code])) { $err = 'Nguyên liệu ' . $code . ' không thuộc kế hoạch đã chọn.'; break; }
                    $qty = $qtys[$code] ?? '';
                    if (!is_numeric($qty) || (float)$qty <= 0) { $err = 'Số lượng đặt của ' . $code . ' phải lớn hơn 0.'; break; }
                    $qty = round((float)$qty, 2);
                    if ($qty > $avail[$code]['ConLai'] + 0.0001) {
                        $err = 'Số lượng đặt của ' . $code . ' (' . $qty . ') vượt số lượng còn được phép đặt (' . $avail[$code]['ConLai'] . ').'; break;
                    }
                    $lines[] = ['code' => $code, 'qty' => $qty, 'note' => mb_substr(trim((string)($notes[$code] ?? '')), 0, 300)];
                }
            }
        }
        if ($err) { $this->msg('error', $err); $this->go($back); }

        try {
            $user = Auth::user();
            $savedId = $model->save(['plan' => $planId, 'supplier' => $supplier, 'date' => $date, 'note' => $note], $lines, $isEdit ? $id : null, $user['MaTaiKhoan']);
            Auth::log($user['MaTaiKhoan'], $isEdit ? 'CAP_NHAT_DON_HANG' : 'TAO_DON_HANG', 'don_dat_hang', $savedId,
                'Kế hoạch ' . $planId . '; NCC ' . $supplier . '; ' . count($lines) . ' dòng; trạng thái CHO_GUI');
            $this->msg('success', ($isEdit ? 'Cập nhật đơn đặt hàng thành công. ' : 'Tạo đơn đặt hàng thành công. ')
                . 'Mã đơn: ' . $savedId . ' · Trạng thái: Chờ gửi.');
            $this->go('/orders/detail?id=' . urlencode($savedId));
        } catch (DomainException $e) {
            $this->msg('error', $e->getMessage());
            $this->go($back);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->msg('error', 'Lưu đơn đặt hàng thất bại. Vui lòng thử lại.');
            $this->go($back);
        }
    }
}
