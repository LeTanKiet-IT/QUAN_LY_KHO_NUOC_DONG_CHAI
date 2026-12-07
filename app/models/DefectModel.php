<?php
class DefectModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function search(string $q = '', string $type = '', string $status = '', string $source = ''): array
    {
        $sql = "SELECT p.*, t.HoTen AS NguoiLap FROM phieu_hang_loi p JOIN tai_khoan t ON t.MaTaiKhoan=p.MaNguoiLap WHERE (p.MaPhieu LIKE ? OR p.MaHang LIKE ? OR p.TenHang LIKE ? OR COALESCE(p.NhaCungCap,'') LIKE ?)";
        $params = array_fill(0, 4, '%' . $q . '%');
        if ($type !== '') { $sql .= ' AND p.LoaiHang=?'; $params[] = $type; }
        if ($status !== '') { $sql .= ' AND p.TrangThai=?'; $params[] = $status; }
        if ($source !== '') { $sql .= ' AND p.NguonTraVe=?'; $params[] = $source; }
        $sql .= ' ORDER BY p.NgayLap DESC, p.NgayTao DESC';
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(string $id): ?array
    { $stmt = $this->db->prepare('SELECT * FROM phieu_hang_loi WHERE MaPhieu=?'); $stmt->execute([$id]); $row = $stmt->fetch(); return $row ?: null; }

    public function save(array $d, ?string $id, string $creatorId): string
    {
        if (!$id) {
            $id = 'HL' . date('ymd') . strtoupper(bin2hex(random_bytes(2)));
            $stmt = $this->db->prepare('INSERT INTO phieu_hang_loi(MaPhieu,NgayLap,LoaiHang,MaHang,MaLo,TenHang,SoLuong,DonViTinh,LyDo,HuongXuLy,NhaCungCap,NguonTraVe,TrangThai,GhiChu,MaNguoiLap) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$id,$d['date'],$d['type'],$d['code'],$d['lot'],$d['product'],$d['qty'],$d['unit'],$d['reason'],$d['action'],$d['supplier'],$d['source'],$d['status'],$d['note'] ?: null,$creatorId]);
            return $id;
        }
        $stmt = $this->db->prepare("UPDATE phieu_hang_loi SET NgayLap=?,LoaiHang=?,MaHang=?,MaLo=?,TenHang=?,SoLuong=?,DonViTinh=?,LyDo=?,HuongXuLy=?,NhaCungCap=?,NguonTraVe=?,TrangThai=?,GhiChu=? WHERE MaPhieu=? AND TrangThai<>'DA_XU_LY'");
        $stmt->execute([$d['date'],$d['type'],$d['code'],$d['lot'],$d['product'],$d['qty'],$d['unit'],$d['reason'],$d['action'],$d['supplier'],$d['source'],$d['status'],$d['note'] ?: null,$id]);
        if($stmt->rowCount()===0){$existing=$this->find($id);if(!$existing||$existing['TrangThai']==='DA_XU_LY')throw new RuntimeException('Phiếu đã xử lý, không được chỉnh sửa.');}
        return $id;
    }

    public function delete(string $id): int
    { $check=$this->db->prepare('SELECT 1 FROM xu_ly_hang_loi WHERE MaPhieu=?'); $check->execute([$id]); if($check->fetch()) throw new RuntimeException('Phiếu đã xử lý, không thể xóa vì đã phát sinh bút toán tồn kho.'); $stmt = $this->db->prepare("DELETE FROM phieu_hang_loi WHERE MaPhieu=? AND TrangThai<>'DA_XU_LY'"); $stmt->execute([$id]); return $stmt->rowCount(); }

    public function updateStatus(string $id, string $status): int
    { $stmt = $this->db->prepare("UPDATE phieu_hang_loi SET TrangThai=? WHERE MaPhieu=? AND TrangThai NOT IN ('DA_XU_LY','TU_CHOI')"); $stmt->execute([$status,$id]); return $stmt->rowCount(); }

    public function stats(): array
    { return $this->db->query("SELECT COUNT(*) total, COALESCE(SUM(TrangThai='CHO_DUYET'),0) pending, COALESCE(SUM(TrangThai='DANG_XU_LY'),0) processing, COALESCE(SUM(TrangThai='DA_XU_LY'),0) done FROM phieu_hang_loi")->fetch(); }

    public function availableLots(): array
    {
        // Hiển thị cả lô nhập kho có số lượng 0 để người dùng thấy và kiểm tra dữ liệu cũ.
        // Số lượng khả dụng vẫn được tính từ lượng nhập kho trừ lượng đã xuất.
        return $this->db->query(
            "SELECT l.MaLo,l.MaHang,h.TenHang,h.LoaiHang,h.DonViTinh,l.SoLuongDaNhapKho,l.SoLuongDaXuat,
             COALESCE((SELECT SUM(t.SoLuongTon) FROM ton_lo_vi_tri t WHERE t.MaLo=l.MaLo),0) AS SoLuongConLai,
             GREATEST(0,COALESCE((SELECT SUM(d.SoLuongXuat) FROM chi_tiet_phieu_xuat d WHERE d.MaLo=l.MaLo),0)-
             COALESCE((SELECT SUM(x.SoLuong) FROM xu_ly_hang_loi x JOIN phieu_hang_loi p ON p.MaPhieu=x.MaPhieu WHERE x.MaLo=l.MaLo AND p.NguonTraVe='KHACH_HANG'),0)) AS SoLuongDaXuatCoTheTra
             FROM lo_hang l JOIN hang_hoa h ON h.MaHang=l.MaHang WHERE l.TrangThai IN ('DA_NHAP_KHO','DA_KIEM_DINH') ORDER BY l.MaLo DESC"
        )->fetchAll();
    }
}
