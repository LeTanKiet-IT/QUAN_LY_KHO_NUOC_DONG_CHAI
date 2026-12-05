<?php
/** FR08 - Phê duyệt kế hoạch nguyên liệu. Dành cho Ban giám đốc (quyền KEHOACH_PHEDUYET). */
class ApprovalController extends BaseController
{
    public function index(): void
    {
        Auth::allow('KEHOACH_PHEDUYET');
        $items = []; $recent = []; $loadError = null;
        try {
            $model = new ApprovalModel();
            $items = $model->pending();
            $recent = $model->recent(10);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $loadError = 'Không thể tải danh sách kế hoạch. Hãy kiểm tra đã import file SQL FR08/FR10 chưa.';
        }
        $title = 'Phê duyệt kế hoạch nguyên liệu';
        $this->render('approvals/index', compact('title', 'items', 'recent', 'loadError'));
    }

    public function detail(): void
    {
        Auth::allow('KEHOACH_PHEDUYET');
        $plans = new PlanModel();
        $approvals = new ApprovalModel();
        $plan = $plans->find(trim($_GET['id'] ?? ''));
        if (!$plan) { $this->msg('error', 'Kế hoạch không tồn tại.'); $this->go('/approvals'); }

        $lines = $plans->items($plan['MaKeHoach']);
        $source = null; $sourceLines = []; $siblings = [];
        if (!empty($plan['MaKHSX'])) {
            $source = $plans->productionPlan($plan['MaKHSX']);
            $sourceLines = $source ? $plans->productionLines($plan['MaKHSX']) : [];
            $siblings = $plans->siblings($plan['MaKHSX'], $plan['MaKeHoach']);
        }
        $pending = $plan['TrangThai'] === 'CHO_PHE_DUYET';
        $canApprove = $pending && ApprovalModel::canApprove($source, count($lines));
        $processor = $pending ? null : $approvals->processor($plan['MaKeHoach']);
        $title = 'Phê duyệt kế hoạch ' . $plan['MaKeHoach'];
        $this->render('approvals/detail', compact('title', 'plan', 'lines', 'source', 'sourceLines', 'siblings', 'pending', 'canApprove', 'processor'));
    }

    public function decide(): void
    {
        Auth::allow('KEHOACH_PHEDUYET');
        $id = trim($_POST['id'] ?? '');
        $decision = (string)($_POST['decision'] ?? '');
        $reason = trim((string)($_POST['reason'] ?? ''));
        $back = '/approvals/detail?id=' . urlencode($id);

        if ($id === '' || !isset(ApprovalModel::DECISIONS[$decision])) {
            $this->msg('error', 'Yêu cầu không hợp lệ.'); $this->go('/approvals');
        }
        if (ApprovalModel::DECISIONS[$decision][2]) {
            $label = $decision === 'reject' ? 'lý do từ chối' : 'nội dung yêu cầu chỉnh sửa';
            if ($reason === '') { $this->msg('error', 'Vui lòng nhập ' . $label . '.'); $this->go($back); }
        }
        if (mb_strlen($reason) > 500) { $this->msg('error', 'Nội dung tối đa 500 ký tự.'); $this->go($back); }
        if ($decision === 'approve') { $reason = ''; }

        $user = Auth::user();
        try {
            (new ApprovalModel())->decide($id, $decision, $reason, $user['MaTaiKhoan']);
        } catch (ApprovalConflict $e) {
            // Ngoại lệ 8.1
            $this->msg('error', 'Kế hoạch không đủ điều kiện phê duyệt hoặc đã được người khác xử lý.');
            $this->go('/approvals');
        } catch (Throwable $e) {
            // Ngoại lệ 8.2: giao dịch đã hoàn tác, dữ liệu giữ nguyên
            error_log($e->getMessage());
            $this->msg('error', 'Không thể thực hiện quyết định.');
            $this->go($back);
        }
        $done = [
            'approve' => 'Đã phê duyệt kế hoạch ',
            'revise'  => 'Đã gửi yêu cầu chỉnh sửa kế hoạch ',
            'reject'  => 'Đã từ chối kế hoạch ',
        ];
        $this->msg('success', $done[$decision] . $id . '.');
        $this->go('/approvals');
    }
}
