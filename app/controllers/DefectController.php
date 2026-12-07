<?php
class DefectController extends BaseController
{
    public function index(): void
    {
        Auth::allow('HANGLOI_XEM'); $model = new DefectModel();
        $q = trim($_GET['q'] ?? ''); $type = $_GET['type'] ?? ''; $status = $_GET['status'] ?? ''; $source = $_GET['source'] ?? '';
        $items = $model->search($q, $type, $status, $source); $editing = null; $lots = $model->availableLots(); $warehouses = Database::conn()->query("SELECT MaKho,TenKho FROM kho WHERE TrangThai='ACTIVE' ORDER BY MaKho")->fetchAll();
        if (!empty($_GET['edit'])) { $editing = $model->find(trim($_GET['edit'])); }
        $title = 'Quản lý hàng lỗi / trả về';
        $this->render('defects/index', compact('title','items','editing','q','type','status','source','lots','warehouses'));
    }

    public function save(): void
    {
        Auth::allow('HANGLOI_QUANLY'); Auth::verifyCsrf('defect');
        $id = trim($_POST['id'] ?? '');
        $data = ['date'=>$_POST['date'] ?? '', 'source'=>$_POST['source'] ?? '', 'type'=>$_POST['type'] ?? '', 'lot'=>trim($_POST['lot'] ?? ''), 'code'=>trim($_POST['code'] ?? ''), 'product'=>trim($_POST['product'] ?? ''), 'qty'=>$_POST['qty'] ?? '', 'unit'=>trim($_POST['unit'] ?? ''), 'reason'=>trim($_POST['reason'] ?? ''), 'action'=>$_POST['action'] ?? '', 'supplier'=>trim($_POST['supplier'] ?? ''), 'status'=>$_POST['status'] ?? 'CHO_DUYET', 'note'=>trim($_POST['note'] ?? '')];
        $date=DateTime::createFromFormat('!Y-m-d',$data['date']);
        $validDate=$date && $date->format('Y-m-d')===$data['date'];
        $valid = $validDate && in_array($data['source'],['NHA_CUNG_CAP','KHACH_HANG'],true) && in_array($data['type'],['NGUYEN_LIEU','THANH_PHAM'],true) && $data['lot']!=='' && $data['code']!=='' && $data['product']!=='' && is_scalar($data['qty']) && preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D',(string)$data['qty']) && (float)$data['qty']>0 && $data['unit']!=='' && $data['reason']!=='' && in_array($data['action'],['TIEU_HUY','TRA_NCC','TAI_CHE'],true) && in_array($data['status'],['CHO_DUYET','DANG_XU_LY','TU_CHOI'],true) && $data['supplier']!=='';
        if (!$valid) { $this->msg('error','Dữ liệu chưa hợp lệ. Số lượng phải lớn hơn 0; chọn Trả nhà cung cấp thì phải nhập nhà cung cấp.'); $this->go('/defects'); }
        try {
            $model = new DefectModel();
            $lotStmt = Database::conn()->prepare("SELECT l.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh FROM lo_hang l JOIN hang_hoa h ON h.MaHang=l.MaHang WHERE l.MaLo=? AND l.TrangThai IN ('DA_NHAP_KHO','DA_KIEM_DINH')");
            $lotStmt->execute([$data['lot']]); $lotInfo=$lotStmt->fetch();
            if (!$lotInfo) throw new RuntimeException('Chọn lô đã nhập kho hợp lệ.');
            $role=Auth::user()['MaVaiTro']??'';
            if(($role==='NVKHO_NL'&&$lotInfo['LoaiHang']!=='NGUYEN_LIEU')||($role==='NVKHO_TP'&&$lotInfo['LoaiHang']!=='THANH_PHAM'))throw new RuntimeException('Không có quyền xử lý loại hàng này.');
            if($data['source']==='KHACH_HANG'&&$lotInfo['LoaiHang']!=='THANH_PHAM')throw new RuntimeException('Chỉ thành phẩm đã xuất mới tiếp nhận trả từ khách hàng.');
            $data['code']=$lotInfo['MaHang']; $data['product']=$lotInfo['TenHang']; $data['type']=$lotInfo['LoaiHang']; $data['unit']=$lotInfo['DonViTinh'];
            if ($id !== '' && !$model->find($id)) { $this->msg('error','Dữ liệu phiếu không tồn tại.'); $this->go('/defects'); }
            $savedId = $model->save($data, $id ?: null, Auth::user()['MaTaiKhoan']);
            Auth::log(Auth::user()['MaTaiKhoan'], $id ? 'CAP_NHAT_PHIEU_HANG_LOI' : 'TAO_PHIEU_HANG_LOI', 'phieu_hang_loi', $savedId, 'Hướng xử lý '.$data['action'].'; trạng thái '.$data['status']);
            $this->msg('success','Đã lưu phiếu hàng lỗi / trả về.');
        } catch (Throwable $e) { error_log($e->getMessage()); $this->msg('error',$e instanceof RuntimeException?$e->getMessage():'Không lưu được phiếu. Vui lòng thử lại.'); }
        $this->go('/defects');
    }

    public function delete(): void
    {
        Auth::allow('HANGLOI_QUANLY'); Auth::verifyCsrf('defect'); $id = trim($_POST['id'] ?? '');
        try { $count = (new DefectModel())->delete($id); if ($count) { Auth::log(Auth::user()['MaTaiKhoan'],'XOA_PHIEU_HANG_LOI','phieu_hang_loi',$id,'Xóa phiếu'); $this->msg('success','Đã xóa phiếu.'); } else { $this->msg('error','Dữ liệu phiếu không tồn tại.'); } }
        catch (Throwable $e) { error_log($e->getMessage()); $this->msg('error','Không thể xóa phiếu.'); }
        $this->go('/defects');
    }

    public function status(): void
    {
        Auth::allow('HANGLOI_QUANLY'); Auth::verifyCsrf('defect'); $id = trim($_POST['id'] ?? ''); $status = $_POST['status'] ?? '';
        if (!in_array($status,['CHO_DUYET','DANG_XU_LY','TU_CHOI'],true)) { $this->msg('error','Trạng thái không hợp lệ.'); $this->go('/defects'); }
        try { $count = (new DefectModel())->updateStatus($id,$status); if ($count) { Auth::log(Auth::user()['MaTaiKhoan'],'CAP_NHAT_TRANG_THAI','phieu_hang_loi',$id,$status); $this->msg('success','Đã cập nhật trạng thái.'); } else { $this->msg('error','Không tìm thấy phiếu hoặc trạng thái không thay đổi.'); } }
        catch (Throwable $e) { error_log($e->getMessage()); $this->msg('error','Không thể cập nhật trạng thái.'); }
        $this->go('/defects');
    }

    public function process(): void
    {
        Auth::allow('HANGLOI_QUANLY'); Auth::verifyCsrf('defect');
        $id=trim($_POST['id']??''); $warehouse=trim($_POST['warehouse']??'');
        $db=Database::conn();
        try {
            $db->beginTransaction();
            $s=$db->prepare("SELECT p.*,l.MaHang AS LotMaHang,l.SoLuongDaNhapKho,l.SoLuongDaXuat,l.SoLuongDieuChinh FROM phieu_hang_loi p JOIN lo_hang l ON l.MaLo=p.MaLo WHERE p.MaPhieu=? FOR UPDATE");
            $s->execute([$id]);$p=$s->fetch(); if(!$p) throw new RuntimeException('Phiếu chưa gắn lô hợp lệ. Hãy cập nhật phiếu và chọn lô.');
            if($p['TrangThai']==='DA_XU_LY') throw new RuntimeException('Phiếu đã xử lý, không thể trừ tồn lần nữa.');
            if($p['TrangThai']==='TU_CHOI') throw new RuntimeException('Phiếu bị từ chối, không thể xử lý.');
            if($p['LotMaHang']!==$p['MaHang']) throw new RuntimeException('Lô không khớp mã hàng trên phiếu.');
            $role=Auth::user()['MaVaiTro']??'';
            if(($role==='NVKHO_NL'&&$p['LoaiHang']!=='NGUYEN_LIEU')||($role==='NVKHO_TP'&&$p['LoaiHang']!=='THANH_PHAM'))throw new RuntimeException('Không có quyền xử lý loại hàng này.');
            $wh=StockLedger::lockWarehouse($db,$warehouse);
            if(!in_array($wh['LoaiKho'],[$p['LoaiHang'],'HON_HOP'],true))throw new RuntimeException('Kho xử lý không phù hợp loại hàng.');
            if($p['NguonTraVe']==='KHACH_HANG'){
                // Hàng khách trả được cách ly và xử lý trực tiếp, chưa nhập vào tồn khả dụng.
                // Phải có phiếu xuất gốc đúng lô, kho, người nhận; không trừ tồn khả dụng lần hai.
                $s=$db->prepare('SELECT COALESCE(SUM(d.SoLuongXuat),0) FROM chi_tiet_phieu_xuat d JOIN phieu_xuat_kho x ON x.MaPhieuXuat=d.MaPhieuXuat WHERE d.MaLo=? AND x.MaKho=? AND x.NguoiNhan=?');$s->execute([$p['MaLo'],$warehouse,$p['NhaCungCap']]);$exported=(float)$s->fetchColumn();
                $s=$db->prepare("SELECT COALESCE(SUM(x.SoLuong),0) FROM xu_ly_hang_loi x JOIN phieu_hang_loi h ON h.MaPhieu=x.MaPhieu WHERE x.MaLo=? AND x.MaKho=? AND h.NguonTraVe='KHACH_HANG' AND h.NhaCungCap=?");$s->execute([$p['MaLo'],$warehouse,$p['NhaCungCap']]);$returned=(float)$s->fetchColumn();
                if($exported-$returned+0.00001<(float)$p['SoLuong'])throw new RuntimeException('Số lượng trả vượt phiếu xuất gốc còn được trả; kiểm tra đúng kho và tên người nhận.');
            }elseif($p['NguonTraVe']==='NHA_CUNG_CAP'){
                // Hàng lỗi đã nhập, còn trong kho: trừ đúng lô và vị trí thực tế.
                StockLedger::debitLot($db,$warehouse,$p['MaLo'],$p['MaHang'],(float)$p['SoLuong']);
                $s=$db->prepare('UPDATE lo_hang SET SoLuongDaXuat=SoLuongDaXuat+? WHERE MaLo=? AND SoLuongDaNhapKho+SoLuongDieuChinh-SoLuongDaXuat>=?');$s->execute([$p['SoLuong'],$p['MaLo'],$p['SoLuong']]);if($s->rowCount()!==1)throw new RuntimeException('Tồn lô không hợp lệ.');
            }else throw new RuntimeException('Cần xác định nguồn hàng lỗi/trả về trước khi xử lý.');
            $s=$db->prepare("INSERT INTO xu_ly_hang_loi(MaPhieu,MaLo,MaKho,SoLuong,HuongXuLy,MaNguoiXuLy) VALUES(?,?,?,?,?,?)");$s->execute([$id,$p['MaLo'],$warehouse,$p['SoLuong'],$p['HuongXuLy'],Auth::user()['MaTaiKhoan']]);
            $s=$db->prepare("UPDATE phieu_hang_loi SET MaKhoXuLy=?,TrangThai='DA_XU_LY' WHERE MaPhieu=?");$s->execute([$warehouse,$id]);
            Auth::log(Auth::user()['MaTaiKhoan'],'XU_LY_HANG_LOI','phieu_hang_loi',$id,'Kho '.$warehouse.'; lô '.$p['MaLo'].'; nguồn '.$p['NguonTraVe']);
            $db->commit();$this->msg('success',$p['NguonTraVe']==='KHACH_HANG'?'Đã xử lý hàng trả cách ly; tồn khả dụng không thay đổi.':'Đã xử lý và trừ tồn đúng lô/vị trí.');
        } catch(Throwable $e){if($db->inTransaction())$db->rollBack();$this->msg('error',$e->getMessage());}
        $this->go('/defects');
    }
}
