<?php
/**
 * UC Quản lý kho hàng. Không thay đổi dữ liệu tồn kho.
 * Các thao tác ghi và lịch sử thao tác cùng một giao dịch MySQL.
 */
final class WarehouseModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function search(string $keyword = ''): array
    {
        $sql = 'SELECT k.MaKho, k.TenKho, k.LoaiKho, k.ViTri, k.SucChua, k.TrangThai,
                   (SELECT COUNT(*) FROM ton_kho t WHERE t.MaKho = k.MaKho) AS SoDongTon,
                   (SELECT COUNT(*) FROM ton_kho t WHERE t.MaKho = k.MaKho AND t.SoLuongTon > 0) AS SoMatHangCon
                FROM kho k
                WHERE k.MaKho LIKE ? OR k.TenKho LIKE ? OR COALESCE(k.ViTri, \'\') LIKE ?
                ORDER BY k.MaKho';
        $query = $this->db->prepare($sql);
        $like = '%' . $keyword . '%';
        $query->execute([$like, $like, $like]);
        return $query->fetchAll();
    }

    /** Thống kê trên tất cả kho, không phụ thuộc bộ lọc tìm kiếm. */
    public function summary(): array
    {
        $s = $this->db->query("SELECT COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN TrangThai = 'ACTIVE' THEN 1 ELSE 0 END), 0) AS active,
            COALESCE(SUM(CASE WHEN TrangThai = 'LOCKED' THEN 1 ELSE 0 END), 0) AS locked,
            (SELECT COUNT(DISTINCT MaKho) FROM ton_kho) AS withStock
            FROM kho");
        return $s->fetch() ?: ['total' => 0, 'active' => 0, 'locked' => 0, 'withStock' => 0];
    }

    public function find(string $id): ?array
    {
        $query = $this->db->prepare('SELECT MaKho, TenKho, LoaiKho, ViTri, SucChua, TrangThai FROM kho WHERE MaKho = ?');
        $query->execute([$id]);
        $row = $query->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $data, string $actorId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO kho (MaKho, TenKho, LoaiKho, ViTri, SucChua, TrangThai)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['MaKho'], $data['TenKho'], $data['LoaiKho'],
                $data['ViTri'], $data['SucChua'], $data['TrangThai']
            ]);
            $this->audit($actorId, 'THEM_KHO', $data['MaKho'],
                'Thêm kho hàng: ' . $this->auditData($data));
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function update(string $id, array $data, string $actorId): bool
    {
        $this->db->beginTransaction();
        try {
            $get = $this->db->prepare('SELECT * FROM kho WHERE MaKho = ? FOR UPDATE');
            $get->execute([$id]);
            $before = $get->fetch();
            if ($before === false) {
                $this->db->rollBack();
                return false;
            }
            $stock=$this->db->prepare('SELECT COALESCE(SUM(SoLuongTon),0) FROM ton_kho WHERE MaKho=?');
            $stock->execute([$id]);
            if ((float)$stock->fetchColumn()>(float)$data['SucChua']) throw new RuntimeException('Sức chứa mới nhỏ hơn tồn hiện tại.');
            if ($data['LoaiKho']!=='HON_HOP') {
                $stock=$this->db->prepare('SELECT COUNT(*) FROM ton_kho t JOIN hang_hoa h ON h.MaHang=t.MaHang WHERE t.MaKho=? AND t.SoLuongTon>0 AND h.LoaiHang<>?');
                $stock->execute([$id,$data['LoaiKho']]);
                if ((int)$stock->fetchColumn()>0) throw new RuntimeException('Loại kho mới không phù hợp với hàng đang tồn.');
            }
            $stmt = $this->db->prepare(
                'UPDATE kho SET TenKho = ?, LoaiKho = ?, ViTri = ?, SucChua = ?, TrangThai = ? WHERE MaKho = ?'
            );
            $stmt->execute([
                $data['TenKho'], $data['LoaiKho'], $data['ViTri'],
                $data['SucChua'], $data['TrangThai'], $id
            ]);
            $this->audit($actorId, 'CAP_NHAT_KHO', $id,
                'Trước: ' . $this->auditData($before) . ' | Sau: ' . $this->auditData($data));
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Trả về DELETED / NOT_FOUND / HAS_STOCK / REFERENCED.
     * Kiểm tra mọi dòng tồn kho (kể cả tồn = 0), đúng quy tắc "còn dữ liệu tồn kho".
     * Những FK khác do MySQL bảo vệ: vị trí, nhập/xuất, kiểm kê, kế hoạch...
     */
    public function delete(string $id, string $actorId): string
    {
        $this->db->beginTransaction();
        try {
            $find = $this->db->prepare('SELECT MaKho, TenKho FROM kho WHERE MaKho = ? FOR UPDATE');
            $find->execute([$id]);
            $warehouse = $find->fetch();
            if ($warehouse === false) {
                $this->db->rollBack();
                return 'NOT_FOUND';
            }

            $stock = $this->db->prepare('SELECT COUNT(*) FROM ton_kho WHERE MaKho = ?');
            $stock->execute([$id]);
            if ((int)$stock->fetchColumn() > 0) {
                $this->db->rollBack();
                return 'HAS_STOCK';
            }

            try {
                $del = $this->db->prepare('DELETE FROM kho WHERE MaKho = ?');
                $del->execute([$id]);
            } catch (PDOException $e) {
                // MySQL/MariaDB foreign key: mã lỗi 1451 hoặc SQLSTATE 23000.
                if ((int)($e->errorInfo[1] ?? 0) === 1451 || $e->getCode() === '23000') {
                    $this->db->rollBack();
                    return 'REFERENCED';
                }
                throw $e;
            }
            $this->audit($actorId, 'XOA_KHO', $id, 'Xóa kho ' . $id . ' - ' . $warehouse['TenKho']);
            $this->db->commit();
            return 'DELETED';
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    private function audit(string $actorId, string $action, string $warehouseId, string $note): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO lich_su_thao_tac (MaTaiKhoan, HanhDong, DoiTuong, MaDoiTuong, NoiDung)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$actorId, $action, 'kho', $warehouseId, $note]);
    }

    private function auditData(array $data): string
    {
        return (string)json_encode([
            'MaKho' => $data['MaKho'] ?? '', 'TenKho' => $data['TenKho'] ?? '',
            'LoaiKho' => $data['LoaiKho'] ?? '', 'ViTri' => $data['ViTri'] ?? '',
            'SucChua' => $data['SucChua'] ?? '', 'TrangThai' => $data['TrangThai'] ?? ''
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
