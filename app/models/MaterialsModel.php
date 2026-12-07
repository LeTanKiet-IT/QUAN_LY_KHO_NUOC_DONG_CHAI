<?php
/**
 * Quản lý danh mục nguyên liệu.
 * Dữ liệu danh mục nằm trong hang_hoa; tồn kho được đọc từ ton_kho.
 */
class MaterialsModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function search(string $q = ''): array
    {
        $sql = "SELECT h.MaHang, h.TenHang, h.DonViTinh, h.NhomHang, h.TrangThai,
                       COALESCE(SUM(t.SoLuongTon),0) AS SoLuongTon
                FROM hang_hoa h
                LEFT JOIN ton_kho t ON t.MaHang=h.MaHang
                WHERE h.LoaiHang='NGUYEN_LIEU'";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (h.MaHang LIKE ? OR h.TenHang LIKE ? OR COALESCE(h.NhomHang,'') LIKE ?)";
            $like = '%' . $q . '%';
            $params = [$like, $like, $like];
        }
        $sql .= " GROUP BY h.MaHang,h.TenHang,h.DonViTinh,h.NhomHang,h.TrangThai ORDER BY h.MaHang";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(string $code): ?array
    {
        $stmt = $this->db->prepare("SELECT MaHang,TenHang,DonViTinh,NhomHang,TrangThai
            FROM hang_hoa WHERE MaHang=? AND LoaiHang='NGUYEN_LIEU'");
        $stmt->execute([$code]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function save(array $data, ?string $oldCode = null): void
    {
        if ($oldCode === null) {
            $stmt = $this->db->prepare("INSERT INTO hang_hoa
                (MaHang,TenHang,LoaiHang,DonViTinh,TrangThai,NhomHang)
                VALUES (?,?,'NGUYEN_LIEU',?,?,?)");
            $stmt->execute([$data['code'],$data['name'],$data['unit'],$data['status'],$data['group'] ?: null]);
            return;
        }

        $existing = $this->find($oldCode);
        if (!$existing) throw new RuntimeException('Không tìm thấy nguyên liệu cần cập nhật.');
        // Không đổi mã hàng để tránh làm sai liên kết giao dịch/lô/kế hoạch.
        $stmt = $this->db->prepare("UPDATE hang_hoa
            SET TenHang=?,DonViTinh=?,NhomHang=?,TrangThai=?
            WHERE MaHang=? AND LoaiHang='NGUYEN_LIEU'");
        $stmt->execute([$data['name'],$data['unit'],$data['group'] ?: null,$data['status'],$oldCode]);
    }

    /** Ngừng hoạt động (soft lock), không xóa lịch sử nghiệp vụ. */
    public function deactivate(string $code): void
    {
        if (!$this->find($code)) throw new RuntimeException('Không tìm thấy nguyên liệu.');
        $stmt = $this->db->prepare("UPDATE hang_hoa SET TrangThai='LOCKED'
            WHERE MaHang=? AND LoaiHang='NGUYEN_LIEU'");
        $stmt->execute([$code]);
    }
}
