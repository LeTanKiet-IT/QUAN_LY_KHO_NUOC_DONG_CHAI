<?php
class FinishedGoodsController extends BaseController
{
    public function index(): void
    {
        Auth::allow('THANHPHAM_QUANLY');
        $db=Database::conn();
        $items=$db->query("SELECT h.*, COALESCE(SUM(t.SoLuongTon),0) AS Ton FROM hang_hoa h LEFT JOIN ton_kho t ON t.MaHang=h.MaHang WHERE h.LoaiHang='THANH_PHAM' GROUP BY h.MaHang ORDER BY h.MaHang")->fetchAll();
        $editing=null;
        if (!empty($_GET['edit'])) { $s=$db->prepare("SELECT * FROM hang_hoa WHERE MaHang=? AND LoaiHang='THANH_PHAM'"); $s->execute([$_GET['edit']]); $editing=$s->fetch() ?: null; }
        $title='Quản lý thành phẩm';
        $this->render('finished_goods/index',compact('items','editing','title'));
    }
    public function save(): void
    {
        Auth::allow('THANHPHAM_QUANLY');
        $db=Database::conn(); $id=trim($_POST['code']??''); $name=trim($_POST['name']??''); $unit=trim($_POST['unit']??''); $capacity=trim($_POST['capacity']??''); $pack=trim($_POST['packaging']??''); $old=trim($_POST['old_code']??'');
        if($id===''||$name===''||$unit===''||!is_numeric($capacity)||(float)$capacity<=0||$pack===''){ $this->msg('error','Vui lòng nhập đủ thông tin; dung tích phải lớn hơn 0.'); $this->go('/finished-goods'); }
        try {
            if($old!=='') {
                $s=$db->prepare("SELECT MaHang FROM hang_hoa WHERE MaHang=? AND LoaiHang='THANH_PHAM'");$s->execute([$old]); if(!$s->fetch()) throw new RuntimeException('Không tìm thấy thành phẩm.');
                if($id!==$old){$s=$db->prepare('SELECT 1 FROM hang_hoa WHERE MaHang=?');$s->execute([$id]);if($s->fetch())throw new RuntimeException('Mã hàng đã tồn tại.'); $s=$db->prepare('SELECT 1 FROM lo_hang WHERE MaHang=?');$s->execute([$old]);if($s->fetch())throw new RuntimeException('Không đổi mã vì thành phẩm đã có lô.');}
                $s=$db->prepare("UPDATE hang_hoa SET MaHang=?,TenHang=?,DonViTinh=?,DungTich=?,QuyCachBaoBi=? WHERE MaHang=? AND LoaiHang='THANH_PHAM'");$s->execute([$id,$name,$unit,$capacity,$pack,$old]);
            } else { $s=$db->prepare("INSERT INTO hang_hoa(MaHang,TenHang,LoaiHang,DonViTinh,TrangThai,DungTich,QuyCachBaoBi) VALUES(?,?,'THANH_PHAM',?,'ACTIVE',?,?)");$s->execute([$id,$name,$unit,$capacity,$pack]); }
            $this->msg('success','Đã lưu thành phẩm.');
        } catch(Throwable $e){error_log($e->getMessage());$this->msg('error',$e instanceof PDOException && $e->getCode()==='23000'?'Mã hàng đã tồn tại hoặc đang được tham chiếu.':$e->getMessage());}
        $this->go('/finished-goods');
    }
    public function delete(): void
    {
        Auth::allow('THANHPHAM_QUANLY'); $id=trim($_POST['code']??'');$db=Database::conn();
        try{$db->beginTransaction();$s=$db->prepare("SELECT MaHang FROM hang_hoa WHERE MaHang=? AND LoaiHang='THANH_PHAM' FOR UPDATE");$s->execute([$id]);if(!$s->fetch())throw new RuntimeException('Không tìm thấy thành phẩm.');
            $checks=["SELECT COALESCE(SUM(SoLuongTon),0) n FROM ton_kho WHERE MaHang=?","SELECT COUNT(*) n FROM lo_hang WHERE MaHang=?","SELECT COUNT(*) n FROM chi_tiet_phieu_nhap WHERE MaHang=?","SELECT COUNT(*) n FROM chi_tiet_phieu_xuat d JOIN lo_hang l ON l.MaLo=d.MaLo WHERE l.MaHang=?"];
            foreach($checks as $sql){$s=$db->prepare($sql);$s->execute([$id]);if((float)$s->fetch()['n']>0)throw new RuntimeException('Không thể xóa: thành phẩm đã có tồn kho, lô hoặc giao dịch nhập/xuất.');}
            $s=$db->prepare('DELETE FROM hang_hoa WHERE MaHang=?');$s->execute([$id]);$db->commit();$this->msg('success','Đã xóa thành phẩm.');
        }catch(Throwable $e){if($db->inTransaction())$db->rollBack();$this->msg('error',$e->getMessage());}$this->go('/finished-goods');
    }
}
