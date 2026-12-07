<?php
class MaterialsController extends BaseController
{
    private function permission(): void { Auth::allow('NGUYENLIEU_QUANLY'); }

    public function index(): void
    {
        $this->permission();
        $q = trim((string)($_GET['q'] ?? ''));
        $materials = (new MaterialsModel())->search($q);
        $title = 'Quản lý nguyên liệu';
        $this->render('materials/layout', compact('materials','q','title'));
    }

    public function save(): void
    {
        $this->permission();
        $code = strtoupper(trim((string)($_POST['code'] ?? '')));
        $oldCode = trim((string)($_POST['old_code'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $unit = trim((string)($_POST['unit'] ?? ''));
        $group = trim((string)($_POST['group'] ?? ''));
        $status = (string)($_POST['status'] ?? 'ACTIVE');

        if ($code === '' || $name === '' || $unit === '') {
            $this->msg('error','Vui lòng nhập mã, tên và đơn vị tính.');
            $this->go('/materials');
        }
        if (strlen($code) > 30 || mb_strlen($name) > 150 || mb_strlen($unit) > 30 || mb_strlen($group) > 50) {
            $this->msg('error','Dữ liệu vượt quá độ dài cho phép.');
            $this->go('/materials');
        }
        if (!preg_match('/^[A-Z0-9_-]+$/', $code)) {
            $this->msg('error','Mã nguyên liệu chỉ gồm chữ in hoa, số, dấu gạch ngang hoặc gạch dưới.');
            $this->go('/materials');
        }
        if (!in_array($status,['ACTIVE','LOCKED'],true)) {
            $this->msg('error','Trạng thái không hợp lệ.');
            $this->go('/materials');
        }

        try {
            $model = new MaterialsModel();
            if ($oldCode !== '') {
                if ($code !== $oldCode) {
                    $this->msg('error','Không hỗ trợ đổi mã nguyên liệu đã tạo; mã được giữ nguyên để bảo toàn liên kết nghiệp vụ.');
                    $this->go('/materials');
                }
            } else {
                if ($model->find($code)) {
                    $this->msg('error','Mã nguyên liệu đã tồn tại.');
                    $this->go('/materials');
                }
                // Tránh trùng mã với thành phẩm, vì MaHang là khóa chung.
                $s=Database::conn()->prepare('SELECT 1 FROM hang_hoa WHERE MaHang=?');
                $s->execute([$code]);
                if ($s->fetchColumn()) {
                    $this->msg('error','Mã hàng đã được sử dụng.');
                    $this->go('/materials');
                }
            }
            $model->save(['code'=>$code,'name'=>$name,'unit'=>$unit,'group'=>$group,'status'=>$status],$oldCode ?: null);
            Auth::log(Auth::user()['MaTaiKhoan'] ?? null,$oldCode ? 'CAP_NHAT_NGUYEN_LIEU' : 'TAO_NGUYEN_LIEU','hang_hoa',$oldCode ?: $code);
            $this->msg('success',$oldCode ? 'Đã cập nhật nguyên liệu.' : 'Đã thêm nguyên liệu.');
        } catch (Throwable $e) {
            error_log('Materials save: '.$e->getMessage());
            $this->msg('error',$e instanceof PDOException && $e->getCode()==='23000'
                ? 'Mã nguyên liệu bị trùng hoặc dữ liệu đang được tham chiếu.'
                : 'Không lưu được nguyên liệu. Vui lòng kiểm tra dữ liệu và thử lại.');
        }
        $this->go('/materials');
    }

    public function delete(): void
    {
        $this->permission();
        $code = strtoupper(trim((string)($_POST['code'] ?? '')));
        if ($code === '') { $this->msg('error','Thiếu mã nguyên liệu.'); $this->go('/materials'); }
        try {
            (new MaterialsModel())->deactivate($code);
            Auth::log(Auth::user()['MaTaiKhoan'] ?? null,'NGUNG_NGUYEN_LIEU','hang_hoa',$code,'Chuyển trạng thái LOCKED, không xóa lịch sử');
            $this->msg('success','Đã ngừng hoạt động nguyên liệu. Lịch sử nhập/xuất được giữ nguyên.');
        } catch (Throwable $e) {
            error_log('Materials deactivate: '.$e->getMessage());
            $this->msg('error','Không thể ngừng nguyên liệu. Vui lòng kiểm tra mã và thử lại.');
        }
        $this->go('/materials');
    }
}
