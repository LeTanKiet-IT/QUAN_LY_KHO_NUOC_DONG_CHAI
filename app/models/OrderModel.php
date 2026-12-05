<?php
/**
 * FR13 - Quản lý đơn đặt hàng (Bộ phận mua hàng).
 * Số lượng được phép đặt = số lượng cần mua đã được phê duyệt (SoLuongCan) trừ số đã đặt ở các đơn khác chưa hủy.
 */
class OrderModel
{
    public const STATUS = [
        'CHO_GUI' => ['Chờ gửi', 'amber'],
        'DA_GUI'  => ['Đã gửi', 'blue'],
        'DA_NHAN' => ['Đã nhận hàng', 'green'],
        'DA_HUY'  => ['Đã hủy', 'red'],
    ];
    /** Chỉ sửa được khi đơn còn ở trạng thái Chờ gửi. */
    public const EDITABLE = ['CHO_GUI'];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function search(string $q, string $status, int $page, int $perPage): array
    {
        $where = '(d.MaDonHang LIKE ? OR d.MaKeHoach LIKE ? OR n.TenNCC LIKE ?)';
        $params = ['%' . $q . '%', '%' . $q . '%', '%' . $q . '%'];
        if ($status !== '' && isset(self::STATUS[$status])) { $where .= ' AND d.TrangThai=?'; $params[] = $status; }

        $c = $this->db->prepare("SELECT COUNT(*) FROM don_dat_hang d JOIN nha_cung_cap n ON n.MaNCC=d.MaNCC WHERE $where");
        $c->execute($params);
        $total = (int)$c->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $s = $this->db->prepare("SELECT d.*, n.TenNCC,
                (SELECT COUNT(*) FROM chi_tiet_don_dat_hang x WHERE x.MaDonHang=d.MaDonHang) AS SoDong
            FROM don_dat_hang d JOIN nha_cung_cap n ON n.MaNCC=d.MaNCC
            WHERE $where ORDER BY d.NgayDat DESC, d.MaDonHang DESC LIMIT $perPage OFFSET $offset");
        $s->execute($params);
        return ['rows' => $s->fetchAll(), 'total' => $total];
    }

    public function find(string $id): ?array
    {
        $s = $this->db->prepare('SELECT d.*, n.TenNCC, n.SoDienThoai AS DienThoaiNCC, t.HoTen AS NguoiLap, u.HoTen AS NguoiCapNhat
            FROM don_dat_hang d
            JOIN nha_cung_cap n ON n.MaNCC=d.MaNCC
            JOIN tai_khoan t ON t.MaTaiKhoan=d.MaNguoiLap
            LEFT JOIN tai_khoan u ON u.MaTaiKhoan=d.MaNguoiCapNhat
            WHERE d.MaDonHang=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function items(string $id): array
    {
        $s = $this->db->prepare('SELECT x.MaHang, h.TenHang, h.DonViTinh, x.SoLuongDat, x.GhiChu
            FROM chi_tiet_don_dat_hang x JOIN hang_hoa h ON h.MaHang=x.MaHang
            WHERE x.MaDonHang=? ORDER BY x.MaChiTiet');
        $s->execute([$id]);
        return $s->fetchAll();
    }

    public function suppliers(): array
    {
        return $this->db->query("SELECT MaNCC, TenNCC FROM nha_cung_cap WHERE TrangThai='ACTIVE' ORDER BY TenNCC")->fetchAll();
    }

    public function supplier(string $id): ?array
    {
        $s = $this->db->prepare("SELECT MaNCC, TenNCC FROM nha_cung_cap WHERE MaNCC=? AND TrangThai='ACTIVE'");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function plan(string $id): ?array
    {
        $s = $this->db->prepare('SELECT MaKeHoach, MaKHSX, TrangThai, ThoiGianSuDung FROM ke_hoach_nguyen_lieu WHERE MaKeHoach=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /**
     * Các dòng của kế hoạch kèm: số lượng được duyệt, đã đặt, còn được phép đặt.
     * $exclude: mã đơn đang sửa (số đã đặt của đơn đó không tính vào "đã đặt").
     * $lock: khóa các dòng khi đang lưu để tránh hai đơn cùng đặt vượt số lượng.
     */
    public function planLines(string $plan, ?string $exclude = null, bool $lock = false): array
    {
        $sql = "SELECT d.MaHang, h.TenHang, h.DonViTinh, d.SoLuongCan AS DuocDuyet,
                COALESCE((SELECT SUM(x.SoLuongDat) FROM chi_tiet_don_dat_hang x
                          JOIN don_dat_hang o ON o.MaDonHang=x.MaDonHang
                          WHERE o.MaKeHoach=d.MaKeHoach AND x.MaHang=d.MaHang
                            AND o.TrangThai<>'DA_HUY' AND o.MaDonHang<>?),0) AS DaDat
            FROM chi_tiet_ke_hoach d JOIN hang_hoa h ON h.MaHang=d.MaHang
            WHERE d.MaKeHoach=? ORDER BY d.MaChiTiet" . ($lock ? ' FOR UPDATE' : '');
        $s = $this->db->prepare($sql);
        $s->execute([$exclude ?? '', $plan]);
        $rows = [];
        foreach ($s->fetchAll() as $r) {
            $r['DuocDuyet'] = (float)$r['DuocDuyet'];
            $r['DaDat'] = (float)$r['DaDat'];
            $r['ConLai'] = max(0.0, round($r['DuocDuyet'] - $r['DaDat'], 2));
            $rows[$r['MaHang']] = $r;
        }
        return $rows;
    }

    /** Kế hoạch đã phê duyệt còn số lượng chưa đặt hàng. */
    public function availablePlans(?string $include = null): array
    {
        $s = $this->db->query("SELECT k.MaKeHoach, k.MaKHSX, k.ThoiGianSuDung, k.NgayLap FROM ke_hoach_nguyen_lieu k
            WHERE k.TrangThai='DA_PHE_DUYET' ORDER BY k.NgayLap DESC");
        $out = [];
        foreach ($s->fetchAll() as $p) {
            $lines = $this->planLines($p['MaKeHoach']);
            $left = array_sum(array_column($lines, 'ConLai'));
            if ($left > 0 || $p['MaKeHoach'] === $include) { $p['SoDongConLai'] = count(array_filter($lines, fn($l) => $l['ConLai'] > 0)); $out[] = $p; }
        }
        return $out;
    }

    /** Lưu đơn (tạo mới hoặc cập nhật) trong một giao dịch, kiểm tra lại số lượng còn được đặt. */
    public function save(array $head, array $lines, ?string $id, string $userId): string
    {
        $this->db->beginTransaction();
        try {
            // Khóa dòng kế hoạch rồi tính lại phần còn được phép đặt
            $avail = $this->planLines($head['plan'], $id, true);
            foreach ($lines as $l) {
                if (!isset($avail[$l['code']])) { throw new DomainException('Nguyên liệu ' . $l['code'] . ' không thuộc kế hoạch đã chọn.'); }
                if ($l['qty'] > $avail[$l['code']]['ConLai'] + 0.0001) {
                    throw new DomainException('Số lượng đặt của ' . $l['code'] . ' vượt số lượng còn được phép đặt (' . $avail[$l['code']]['ConLai'] . ').');
                }
            }

            if ($id === null) {
                $id = $this->newId();
                $this->db->prepare("INSERT INTO don_dat_hang (MaDonHang,NgayDat,MaKeHoach,MaNCC,NgayDuKienNhan,TrangThai,GhiChu,MaNguoiLap)
                    VALUES (?,NOW(),?,?,?,'CHO_GUI',?,?)")
                    ->execute([$id, $head['plan'], $head['supplier'], $head['date'], $head['note'] ?: null, $userId]);
            } else {
                $this->db->prepare("UPDATE don_dat_hang SET MaNCC=?, NgayDuKienNhan=?, GhiChu=?, MaNguoiCapNhat=?, NgayCapNhat=NOW()
                    WHERE MaDonHang=? AND TrangThai='CHO_GUI'")
                    ->execute([$head['supplier'], $head['date'], $head['note'] ?: null, $userId, $id]);
                $this->db->prepare('DELETE FROM chi_tiet_don_dat_hang WHERE MaDonHang=?')->execute([$id]);
            }

            $ins = $this->db->prepare('INSERT INTO chi_tiet_don_dat_hang (MaDonHang,MaHang,SoLuongDat,GhiChu) VALUES (?,?,?,?)');
            foreach ($lines as $l) { $ins->execute([$id, $l['code'], $l['qty'], $l['note'] ?: null]); }

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }

    /** Mã đơn dạng DH + yyMMdd + số thứ tự 3 chữ số trong ngày. */
    private function newId(): string
    {
        $prefix = 'DH' . date('ymd');
        $s = $this->db->prepare('SELECT MAX(MaDonHang) FROM don_dat_hang WHERE MaDonHang LIKE ? FOR UPDATE');
        $s->execute([$prefix . '%']);
        $last = $s->fetchColumn();
        $n = $last ? (int)substr($last, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
    }
}
