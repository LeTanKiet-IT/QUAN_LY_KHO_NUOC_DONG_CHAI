<?php
/** FR14 - Điều phối yêu cầu nhập/xuất. Điều phối KHÔNG thay đổi số lượng tồn. */
final class DispatchModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function requests(string $kindFilter = ''): array
    {
        $sqls=[];
        if($kindFilter!=='NHAP') {
            // Yêu cầu chưa được điều phối: lưu riêng, chưa thể được FR17 sử dụng.
            $sqls[]="SELECT 'XUAT' AS Loai,y.MaYeuCau,y.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,
                y.SoLuongYeuCau,NULL AS MaKho,NULL AS TenKho,NULL AS MaNhanVienDuocGiao,
                NULL AS TenNhanVien,'CHO_DIEU_PHOI' AS DieuPhoiTrangThai,
                y.TrangThai AS TrangThaiXuLy,y.NgayTao,y.MaChungTu,NULL AS MaLo,0 AS SoLuongDaXuLy
                FROM yeu_cau_xuat_cho_dieu_phoi y
                JOIN hang_hoa h ON h.MaHang=y.MaHang WHERE y.TrangThai='CHO_DIEU_PHOI'";
            // Yêu cầu đã được giao trong bảng FR17, nhưng chưa xuất hàng: được đổi phân công.
            $sqls[]="SELECT 'XUAT' AS Loai,y.MaYeuCau,y.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,
                y.SoLuongYeuCau,y.MaKho,k.TenKho,y.MaNhanVienDuocGiao,t.HoTen AS TenNhanVien,
                'DA_DIEU_PHOI' AS DieuPhoiTrangThai,y.TrangThai AS TrangThaiXuLy,
                y.NgayTao,y.MaChungTu,NULL AS MaLo,y.SoLuongDaXuat AS SoLuongDaXuLy
                FROM yeu_cau_xuat_kho y
                JOIN hang_hoa h ON h.MaHang=y.MaHang
                JOIN kho k ON k.MaKho=y.MaKho
                JOIN tai_khoan t ON t.MaTaiKhoan=y.MaNhanVienDuocGiao
                WHERE y.TrangThai='CHO_XUAT' AND y.SoLuongDaXuat=0";
        }
        if($kindFilter!=='XUAT') {
            $sqls[]="SELECT 'NHAP' AS Loai,y.MaYeuCau,y.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,
                y.SoLuongYeuCau,y.MaKho,k.TenKho,y.MaNhanVienDuocGiao,t.HoTen AS TenNhanVien,
                CASE WHEN y.TrangThai='CHO_DIEU_PHOI' THEN 'CHO_DIEU_PHOI' ELSE 'DA_DIEU_PHOI' END AS DieuPhoiTrangThai,
                y.TrangThai AS TrangThaiXuLy,y.NgayTao,y.MaChungTu,y.MaLo,0 AS SoLuongDaXuLy
                FROM yeu_cau_nhap_kho y JOIN hang_hoa h ON h.MaHang=y.MaHang
                LEFT JOIN kho k ON k.MaKho=y.MaKho
                LEFT JOIN tai_khoan t ON t.MaTaiKhoan=y.MaNhanVienDuocGiao
                WHERE y.TrangThai IN ('CHO_DIEU_PHOI','DA_DIEU_PHOI')";
        }
        return $this->db->query('SELECT * FROM (' . implode(' UNION ALL ', $sqls) .
            ') q ORDER BY q.NgayTao DESC, q.MaYeuCau DESC LIMIT 200')->fetchAll();
    }

    public function warehouses(): array
    {
        return $this->db->query("SELECT MaKho,TenKho,LoaiKho,SucChua FROM kho
            WHERE TrangThai='ACTIVE' ORDER BY TenKho")->fetchAll();
    }

    public function employees(): array
    {
        return $this->db->query("SELECT MaTaiKhoan,HoTen,MaVaiTro FROM tai_khoan
            WHERE TrangThai='ACTIVE' AND MaVaiTro IN ('NVKHO','NVKHO_NL','NVKHO_TP')
            ORDER BY HoTen,MaTaiKhoan")->fetchAll();
    }

    /** Nạp yêu cầu khóa bản ghi trong giao dịch để ngăn điều phối chồng chéo. */
    private function request(string $kind,string $id): ?array
    {
        if($kind==='XUAT'){
            $s=$this->db->prepare("SELECT y.*,h.TenHang,h.DonViTinh,h.LoaiHang,h.TrangThai AS HangTrangThai,
                    'STAGED' AS YeuCauNguon
                FROM yeu_cau_xuat_cho_dieu_phoi y
                JOIN hang_hoa h ON h.MaHang=y.MaHang WHERE y.MaYeuCau=? FOR UPDATE");
            $s->execute([$id]);$v=$s->fetch();
            if($v && $v['TrangThai']==='CHO_DIEU_PHOI')return $v;
            $s=$this->db->prepare("SELECT y.*,h.TenHang,h.DonViTinh,h.LoaiHang,h.TrangThai AS HangTrangThai,
                    'ASSIGNED' AS YeuCauNguon
                FROM yeu_cau_xuat_kho y JOIN hang_hoa h ON h.MaHang=y.MaHang
                WHERE y.MaYeuCau=? FOR UPDATE");
            $s->execute([$id]);return $s->fetch() ?: null;
        }
        $s=$this->db->prepare("SELECT y.*,h.TenHang,h.DonViTinh,h.LoaiHang,h.TrangThai AS HangTrangThai,
                'IMPORT' AS YeuCauNguon
            FROM yeu_cau_nhap_kho y JOIN hang_hoa h ON h.MaHang=y.MaHang
            WHERE y.MaYeuCau=? FOR UPDATE");
        $s->execute([$id]);return $s->fetch() ?: null;
    }

    public function dispatch(string $kind,string $id,string $warehouseId,string $employeeId,string $actor): string
    {
        if(!in_array($kind,['NHAP','XUAT'],true))throw new InvalidArgumentException('Loại yêu cầu không hợp lệ.');
        if($id===''||$warehouseId===''||$employeeId==='')
            throw new InvalidArgumentException('Vui lòng chọn yêu cầu, kho và nhân viên được giao.');
        $this->db->beginTransaction();
        try{
            $req=$this->request($kind,$id);
            if(!$req)throw new RuntimeException('Yêu cầu không còn tồn tại.');
            if($req['HangTrangThai']!=='ACTIVE'||(float)$req['SoLuongYeuCau']<=0)
                throw new RuntimeException('Mặt hàng hoặc số lượng yêu cầu không hợp lệ.');

            if($kind==='XUAT'){
                if($req['LoaiHang']!=='THANH_PHAM')throw new RuntimeException('FR17 chỉ hỗ trợ xuất thành phẩm.');
                if($req['YeuCauNguon']==='ASSIGNED' &&
                   ($req['TrangThai']!=='CHO_XUAT'||(float)$req['SoLuongDaXuat']>0)){
                    throw new RuntimeException('Yêu cầu đã được xử lý; không được thay đổi điều phối.');
                }
            }else{
                if(!in_array($req['TrangThai'],['CHO_DIEU_PHOI','DA_DIEU_PHOI'],true))
                    throw new RuntimeException('Yêu cầu nhập đã xử lý hoặc đã hủy.');
                // Một chứng từ nguồn có thể được nhập một phần trước khi yêu cầu này được tạo.
                // Chỉ chặn đổi điều phối khi phát sinh phiếu nhập sau thời điểm đã giao.
                if($req['TrangThai']==='DA_DIEU_PHOI' && !empty($req['NgayDieuPhoi'])) {
                    $s=$this->db->prepare('SELECT COUNT(*) FROM chi_tiet_phieu_nhap ct
                        JOIN phieu_nhap_kho p ON p.MaPhieuNhap=ct.MaPhieuNhap
                        WHERE p.MaChungTu=? AND ct.MaHang=? AND p.NgayNhap>=?');
                    $s->execute([$req['MaChungTu'],$req['MaHang'],$req['NgayDieuPhoi']]);
                    if((int)$s->fetchColumn()>0)
                        throw new RuntimeException('Đã phát sinh phiếu nhập sau khi điều phối; không thể thay đổi kho hoặc nhân viên.');
                }
                $this->assertImportEligibility($req);
            }

            $s=$this->db->prepare("SELECT MaKho,TenKho,LoaiKho,SucChua FROM kho
                 WHERE MaKho=? AND TrangThai='ACTIVE' FOR UPDATE");
            $s->execute([$warehouseId]);$wh=$s->fetch();
            if(!$wh)throw new RuntimeException('Kho không tồn tại hoặc không hoạt động.');
            if(!in_array($wh['LoaiKho'],[$req['LoaiHang'],'HON_HOP'],true))
                throw new RuntimeException('Kho lưu trữ được chọn không phù hợp hoặc không đủ sức chứa.');
            $s=$this->db->prepare("SELECT MaTaiKhoan,MaVaiTro FROM tai_khoan
                  WHERE MaTaiKhoan=? AND TrangThai='ACTIVE'");
            $s->execute([$employeeId]);$employee=$s->fetch();
            $allowed=$kind==='XUAT'?['NVKHO','NVKHO_TP']:
                ($req['LoaiHang']==='NGUYEN_LIEU'?['NVKHO','NVKHO_NL']:['NVKHO','NVKHO_TP']);
            if(!$employee||!in_array($employee['MaVaiTro'],$allowed,true))
                throw new RuntimeException('Nhân viên không có vai trò phù hợp để xử lý mặt hàng này.');

            if($kind==='XUAT'){
                $s=$this->db->prepare('SELECT SoLuongTon FROM ton_kho WHERE MaKho=? AND MaHang=? FOR UPDATE');
                $s->execute([$warehouseId,$req['MaHang']]);
                if((float)($s->fetchColumn() ?: 0)+0.00001<(float)$req['SoLuongYeuCau'])
                    throw new RuntimeException('Kho lưu trữ được chọn không phù hợp hoặc không đủ số lượng tồn.');
            }else{
                // Sức chứa hiện được lưu bằng số lượng quy ước, chưa quy đổi Kg/Cái/Thùng.
                $s=$this->db->prepare('SELECT COALESCE(SUM(SoLuongTon),0) FROM ton_kho WHERE MaKho=?');
                $s->execute([$warehouseId]);$occupied=(float)$s->fetchColumn();
                if($occupied+(float)$req['SoLuongYeuCau']>(float)$wh['SucChua']+0.00001)
                    throw new RuntimeException('Kho lưu trữ được chọn không phù hợp hoặc không đủ sức chứa.');
            }

            $wasDispatched=$req['YeuCauNguon']==='ASSIGNED' ||
                ($kind==='NHAP'&&$req['TrangThai']==='DA_DIEU_PHOI');
            if($kind==='XUAT' && $req['YeuCauNguon']==='STAGED'){
                // Chỉ khi đã chọn kho + nhân viên mới được ghi vào bảng FR17 đang hoạt động.
                $s=$this->db->prepare("INSERT INTO yeu_cau_xuat_kho
                    (MaYeuCau,MaKho,MaHang,MaNhanVienDuocGiao,SoLuongYeuCau,
                     SoLuongDaXuat,NguoiNhan,MaChungTu,TrangThai)
                    VALUES(?,?,?,?,?,0,?,?,'CHO_XUAT')");
                $s->execute([$id,$warehouseId,$req['MaHang'],$employeeId,$req['SoLuongYeuCau'],
                    $req['NguoiNhan'],$req['MaChungTu']]);
                $s=$this->db->prepare("UPDATE yeu_cau_xuat_cho_dieu_phoi
                    SET TrangThai='DA_DIEU_PHOI',MaNguoiDieuPhoi=?,NgayDieuPhoi=NOW()
                    WHERE MaYeuCau=? AND TrangThai='CHO_DIEU_PHOI'");
                $s->execute([$actor,$id]);
                if($s->rowCount()!==1)throw new RuntimeException('Yêu cầu đã được điều phối ở phiên khác.');
            }elseif($kind==='XUAT'){
                $s=$this->db->prepare("UPDATE yeu_cau_xuat_kho
                    SET MaKho=?,MaNhanVienDuocGiao=? WHERE MaYeuCau=? AND TrangThai='CHO_XUAT' AND SoLuongDaXuat=0");
                $s->execute([$warehouseId,$employeeId,$id]);
            }else{
                $s=$this->db->prepare("UPDATE yeu_cau_nhap_kho SET MaKho=?,MaNhanVienDuocGiao=?,
                    TrangThai='DA_DIEU_PHOI',MaNguoiDieuPhoi=?,NgayDieuPhoi=NOW() WHERE MaYeuCau=?");
                $s->execute([$warehouseId,$employeeId,$actor,$id]);
            }
            $s=$this->db->prepare('INSERT INTO lich_su_thao_tac
                (MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung) VALUES(?,?,?,?,?)');
            $s->execute([$actor,$wasDispatched?'SUA_DIEU_PHOI':'DIEU_PHOI_KHO',
                $kind==='XUAT'?'yeu_cau_xuat_kho':'yeu_cau_nhap_kho',$id,
                'Điều phối '.$kind.' đến kho '.$warehouseId.', nhân viên '.$employeeId]);
            $this->db->commit();
            return $wasDispatched?'Cập nhật điều phối thành công':'Điều phối lệnh thành công';
        }catch(Throwable $e){
            if($this->db->inTransaction())$this->db->rollBack();
            throw $e;
        }
    }

    private function assertImportEligibility(array $req): void
    {
        $s=$this->db->prepare('SELECT MaChungTu,LoaiNhap,TrangThai,KetQuaKiemDinh
            FROM chung_tu_nguon WHERE MaChungTu=?');
        $s->execute([$req['MaChungTu']]);$c=$s->fetch();
        if(!$c||$c['LoaiNhap']!==$req['LoaiHang'])
            throw new RuntimeException('Chứng từ nguồn không khớp với loại hàng.');
        $s=$this->db->prepare('SELECT COALESCE(SUM(SoLuong-SoLuongDaNhap),0)
            FROM chi_tiet_chung_tu_nguon WHERE MaChungTu=? AND MaHang=?');
        $s->execute([$req['MaChungTu'],$req['MaHang']]);
        if((float)$s->fetchColumn()+0.00001<(float)$req['SoLuongYeuCau'])
            throw new RuntimeException('Số lượng yêu cầu nhập vượt số lượng chứng từ nguồn còn lại.');
        if($req['LoaiHang']==='THANH_PHAM'){
            if($c['TrangThai']!=='HOAN_THANH')throw new RuntimeException('Chứng từ thành phẩm chưa hoàn thành.');
        }else{
            if($c['TrangThai']!=='DA_DUYET')throw new RuntimeException('Chứng từ nguyên liệu chưa được duyệt.');
            if(!empty($req['MaLo'])){
                $s=$this->db->prepare('SELECT l.TrangThai,p.MaChungTu,l.MaHang
                    FROM lo_hang l JOIN phieu_nhap_kho p ON p.MaPhieuNhap=l.MaPhieuNhap
                    WHERE l.MaLo=?');
                $s->execute([$req['MaLo']]);$lot=$s->fetch();
                if(!$lot||$lot['MaChungTu']!==$req['MaChungTu']||
                   $lot['MaHang']!==$req['MaHang']||$lot['TrangThai']!=='DA_KIEM_DINH')
                    throw new RuntimeException('Lô nguyên liệu chưa đạt kiểm định hoặc không thuộc chứng từ nguồn.');
            }elseif($c['KetQuaKiemDinh']!=='DAT'){
                throw new RuntimeException('Nhập nguyên liệu cần lô hoặc chứng từ kiểm định đạt.');
            }
        }
    }
}
