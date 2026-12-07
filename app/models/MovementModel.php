<?php
/** FR15 - Theo dõi tình hình nhập - xuất - tồn, chỉ truy vấn, không ghi dữ liệu. */
final class MovementModel
{
    private PDO $db;
    public function __construct() { $this->db=Database::conn(); }
    public function warehouses(): array {
        return $this->db->query('SELECT MaKho,TenKho FROM kho ORDER BY TenKho')->fetchAll();
    }
    private function where(string $alias, array $f): array
    {
        $sql=" WHERE $alias.NgayGiaoDich >= ? AND $alias.NgayGiaoDich < ?";
        $args=[$f['from'].' 00:00:00',date('Y-m-d',strtotime($f['to'].' +1 day')).' 00:00:00'];
        if($f['warehouse']!==''){$sql.=" AND $alias.MaKho=?";$args[]=$f['warehouse'];}
        if($f['type']!==''){$sql.=" AND $alias.LoaiHang=?";$args[]=$f['type'];}
        return [$sql,$args];
    }
    /** Mỗi dòng là một mặt hàng/lô thực tế trên phiếu; tối đa 500 giao dịch để bảo vệ trang. */
    public function entries(array $f): array
    {
        $all=[];
        if($f['kind']!== 'XUAT') {
            $sub="SELECT p.MaPhieuNhap AS MaPhieu,p.NgayNhap AS NgayGiaoDich,
                       p.MaKho, k.TenKho,h.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,
                       COALESCE(ct.MaLo,lots.MaLo) AS MaLo,ct.SoLuong,p.TrangThai, t.HoTen AS NguoiThucHien,
                       p.MaChungTu, 'NHAP' AS LoaiGiaoDich
                   FROM chi_tiet_phieu_nhap ct
                   JOIN phieu_nhap_kho p ON p.MaPhieuNhap=ct.MaPhieuNhap
                   JOIN hang_hoa h ON h.MaHang=ct.MaHang
                   JOIN kho k ON k.MaKho=p.MaKho
                   LEFT JOIN (
                       SELECT MaPhieuNhap,MaHang,
                           CASE WHEN COUNT(*)=1 THEN MAX(MaLo) ELSE NULL END AS MaLo
                       FROM lo_hang GROUP BY MaPhieuNhap,MaHang
                   ) lots ON lots.MaPhieuNhap=ct.MaPhieuNhap AND lots.MaHang=ct.MaHang
                   LEFT JOIN tai_khoan t ON t.MaTaiKhoan=p.MaNguoiLap";
            [$where,$args]=$this->where('src',$f);
            $s=$this->db->prepare('SELECT * FROM ('.$sub.') src'.$where.' ORDER BY src.NgayGiaoDich DESC LIMIT 250');
            $s->execute($args);
            $all=array_merge($all,$s->fetchAll());
        }
        if($f['kind']!=='NHAP') {
            $sub="SELECT p.MaPhieuXuat AS MaPhieu,p.NgayXuat AS NgayGiaoDich,
                       p.MaKho, k.TenKho,h.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,
                       ct.MaLo,ct.SoLuongXuat AS SoLuong,p.TrangThai,
                       t.HoTen AS NguoiThucHien, y.MaChungTu, 'XUAT' AS LoaiGiaoDich
                   FROM chi_tiet_phieu_xuat ct
                   JOIN phieu_xuat_kho p ON p.MaPhieuXuat=ct.MaPhieuXuat
                   JOIN yeu_cau_xuat_kho y ON y.MaYeuCau=p.MaYeuCau
                   JOIN hang_hoa h ON h.MaHang=p.MaHang
                   JOIN kho k ON k.MaKho=p.MaKho
                   LEFT JOIN tai_khoan t ON t.MaTaiKhoan=p.MaNguoiLap";
            [$where,$args]=$this->where('src',$f);
            $s=$this->db->prepare('SELECT * FROM ('.$sub.') src'.$where.' ORDER BY src.NgayGiaoDich DESC LIMIT 250');
            $s->execute($args);
            $all=array_merge($all,$s->fetchAll());
        }
        usort($all, static fn($a,$b)=>strcmp((string)$b['NgayGiaoDich'],(string)$a['NgayGiaoDich']));
        return $all;
    }

    public function stocks(array $f): array
    {
        $sql='SELECT k.MaKho,k.TenKho,h.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,t.SoLuongTon
              FROM ton_kho t JOIN kho k ON k.MaKho=t.MaKho JOIN hang_hoa h ON h.MaHang=t.MaHang WHERE 1=1';
        $args=[];
        if ($f['warehouse']!==''){$sql.=' AND t.MaKho=?';$args[]=$f['warehouse'];}
        if ($f['type']!==''){$sql.=' AND h.LoaiHang=?';$args[]=$f['type'];}
        $sql.=' ORDER BY k.TenKho,h.TenHang LIMIT 150';
        $s=$this->db->prepare($sql);$s->execute($args);
        return $s->fetchAll();
    }
}
