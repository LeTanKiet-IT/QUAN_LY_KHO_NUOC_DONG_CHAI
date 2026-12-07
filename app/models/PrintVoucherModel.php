<?php
/** FR19 - Truy xuất dữ liệu phiếu hợp lệ để in; không chỉnh sửa phiếu gốc. */
final class PrintVoucherModel
{
    private PDO $db;
    public function __construct(){ $this->db=Database::conn(); }
    public function load(string $type,string $id): ?array
    {
        if(!in_array($type,['NHAP','XUAT'],true)||!preg_match('/\A[A-Za-z0-9_-]{1,30}\z/D',$id))return null;
        if($type==='NHAP'){
            $s=$this->db->prepare('SELECT p.*,k.TenKho,t.HoTen AS NguoiLapTen
                FROM phieu_nhap_kho p JOIN kho k ON k.MaKho=p.MaKho
                LEFT JOIN tai_khoan t ON t.MaTaiKhoan=p.MaNguoiLap WHERE p.MaPhieuNhap=?');
            $s->execute([$id]);$head=$s->fetch();
            if(!$head || $head['TrangThai']!=='DA_NHAP')return null;
            // Chi tiết phiếu nhập KHÔNG có cột MaLo trong database hiện tại.
            // Chỉ hiển thị lô/HSD nếu có duy nhất 1 lô khớp phiếu + mặt hàng;
            // trường hợp nhiều lô không tự gán sai số lượng vào một lô.
            $s=$this->db->prepare('SELECT ct.MaHang,h.TenHang,h.DonViTinh,COALESCE(ct.MaLo,lots.MaLo) AS MaLo,ct.SoLuong AS SoLuong,
                    COALESCE(exactLot.HanSuDung,lots.HanSuDung) AS HanSuDung FROM chi_tiet_phieu_nhap ct
                JOIN hang_hoa h ON h.MaHang=ct.MaHang
                LEFT JOIN lo_hang exactLot ON exactLot.MaLo=ct.MaLo
                LEFT JOIN (
                    SELECT MaPhieuNhap,MaHang,
                       CASE WHEN COUNT(*)=1 THEN MAX(MaLo) ELSE NULL END AS MaLo,
                       CASE WHEN COUNT(*)=1 THEN MAX(HanSuDung) ELSE NULL END AS HanSuDung
                    FROM lo_hang GROUP BY MaPhieuNhap,MaHang
                ) lots ON lots.MaPhieuNhap=ct.MaPhieuNhap AND lots.MaHang=ct.MaHang
                WHERE ct.MaPhieuNhap=? ORDER BY ct.MaChiTietNhap');
        }else{
            $s=$this->db->prepare('SELECT p.*,k.TenKho,t.HoTen AS NguoiLapTen,y.MaChungTu
                FROM phieu_xuat_kho p JOIN kho k ON k.MaKho=p.MaKho
                JOIN yeu_cau_xuat_kho y ON y.MaYeuCau=p.MaYeuCau
                LEFT JOIN tai_khoan t ON t.MaTaiKhoan=p.MaNguoiLap WHERE p.MaPhieuXuat=?');
            $s->execute([$id]);$head=$s->fetch();
            if(!$head || $head['TrangThai']!=='DA_XUAT')return null;
            $s=$this->db->prepare('SELECT h.MaHang,h.TenHang,h.DonViTinh,ct.MaLo,
                    ct.SoLuongXuat AS SoLuong,l.HanSuDung
                FROM chi_tiet_phieu_xuat ct
                JOIN lo_hang l ON l.MaLo=ct.MaLo
                JOIN hang_hoa h ON h.MaHang=l.MaHang
                WHERE ct.MaPhieuXuat=? ORDER BY ct.MaChiTiet');
        }
        $s->execute([$id]);$lines=$s->fetchAll();
        if(!$lines)return null;
        return ['type'=>$type,'id'=>$id,'head'=>$head,'lines'=>$lines];
    }
    public function recordRequest(string $userId,string $type,string $id): void
    {
        $s=$this->db->prepare('INSERT INTO lich_su_thao_tac(MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung)
            VALUES(?,?,?,?,?)');
        $s->execute([$userId,'YEU_CAU_IN_PHIEU',
            $type==='NHAP'?'phieu_nhap_kho':'phieu_xuat_kho',$id,
            'Đã mở hộp thoại in cho phiếu '.$id.'; chưa xác nhận máy in đã hoàn tất']);
    }
}
