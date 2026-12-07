<?php
class PlanModel
{
    public const STATUS = [
        'NHAP'          => ['Nháp', 'gray'],
        'CHO_PHE_DUYET' => ['Chờ phê duyệt', 'amber'],
        'CHO_CHINH_SUA' => ['Chờ chỉnh sửa', 'blue'],
        'DA_PHE_DUYET'  => ['Đã phê duyệt', 'green'],
        'TU_CHOI'       => ['Từ chối', 'red'],
    ];
    /** Sửa được khi chưa có quyết định cuối cùng của Ban giám đốc. */
    public const EDITABLE = ['CHO_PHE_DUYET', 'CHO_CHINH_SUA'];
    /** Xóa được khi chưa có quyết định cuối cùng. Kế hoạch đã duyệt hoặc bị từ chối được giữ làm hồ sơ. */
    public const DELETABLE = ['NHAP', 'CHO_PHE_DUYET', 'CHO_CHINH_SUA'];
    /** Các kế hoạch nguyên liệu còn hiệu lực, được tính là đã lập nhu cầu. */
    public const ACTIVE = ['NHAP', 'CHO_PHE_DUYET', 'CHO_CHINH_SUA', 'DA_PHE_DUYET'];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function search(string $q, string $status, int $page, int $perPage): array
    {
        $where = '(k.MaKeHoach LIKE ? OR t.HoTen LIKE ? OR k.MaKHSX LIKE ?)';
        $params = ['%' . $q . '%', '%' . $q . '%', '%' . $q . '%'];
        if ($status !== '' && isset(self::STATUS[$status])) { $where .= ' AND k.TrangThai=?'; $params[] = $status; }

        $c = $this->db->prepare("SELECT COUNT(*) FROM ke_hoach_nguyen_lieu k JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap WHERE $where");
        $c->execute($params);
        $total = (int)$c->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $sql = "SELECT k.*, t.HoTen AS NguoiLap, s.TenKeHoach AS TenKHSX,
                       (SELECT COUNT(*) FROM chi_tiet_ke_hoach d WHERE d.MaKeHoach=k.MaKeHoach) AS SoDong
                FROM ke_hoach_nguyen_lieu k
                JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap
                LEFT JOIN ke_hoach_san_xuat s ON s.MaKHSX=k.MaKHSX
                WHERE $where ORDER BY k.NgayLap DESC LIMIT $perPage OFFSET $offset";
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return ['rows' => $s->fetchAll(), 'total' => $total];
    }

    public function find(string $id): ?array
    {
        $s = $this->db->prepare('SELECT k.*, t.HoTen AS NguoiLap, u.HoTen AS NguoiCapNhat
            FROM ke_hoach_nguyen_lieu k
            JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap
            LEFT JOIN tai_khoan u ON u.MaTaiKhoan=k.MaNguoiCapNhat
            WHERE k.MaKeHoach=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /** Dòng chi tiết kèm tồn kho (tổng các kho) và số lượng cần mua thêm dự kiến. */
    public function items(string $id): array
    {
        $s = $this->db->prepare("SELECT d.MaHang, h.TenHang, h.DonViTinh, d.SoLuongCan, d.SoLuongCan AS SoLuongNhuCau, d.GhiChu,
                COALESCE((SELECT SUM(tk.SoLuongTon) FROM ton_kho tk WHERE tk.MaHang=d.MaHang),0) AS TonKho
            FROM chi_tiet_ke_hoach d JOIN hang_hoa h ON h.MaHang=d.MaHang WHERE d.MaKeHoach=? ORDER BY d.MaChiTiet");
        $s->execute([$id]);
        $rows = $s->fetchAll();
        foreach ($rows as &$r) { $r['CanMua'] = max(0, (float)$r['SoLuongCan'] - (float)$r['TonKho']); }
        return $rows;
    }

    /** Danh sách nguyên liệu đang hoạt động (dùng cho dòng thêm tay). */
    public function materials(): array
    {
        return $this->db->query("SELECT h.MaHang, h.TenHang, h.DonViTinh,
                COALESCE((SELECT SUM(tk.SoLuongTon) FROM ton_kho tk WHERE tk.MaHang=h.MaHang),0) AS TonKho
            FROM hang_hoa h WHERE h.LoaiHang='NGUYEN_LIEU' AND h.TrangThai='ACTIVE' ORDER BY h.TenHang")->fetchAll();
    }

    public function validMaterialCodes(): array
    {
        return array_column($this->materials(), 'MaHang');
    }

    // ---------- Căn cứ: kế hoạch sản xuất + định mức ----------

    /**
     * Kế hoạch sản xuất dùng làm căn cứ (chỉ để xem, không phê duyệt ở đây):
     * còn hiệu lực (không bị hủy) và còn nhu cầu nguyên liệu chưa được lập kế hoạch.
     * $excludePlanId: bỏ qua chính kế hoạch đang sửa khi tính phần đã lập.
     */
    public function productionPlans(?string $excludePlanId = null): array
    {
        $rows = $this->db->query("SELECT MaKHSX, TenKeHoach, NgayBatDau FROM ke_hoach_san_xuat WHERE TrangThai<>'HUY' ORDER BY NgayBatDau")->fetchAll();
        return array_values(array_filter($rows, fn($r) => $this->remaining($r['MaKHSX'], $excludePlanId)));
    }

    /** Có nguyên liệu nào của kế hoạch sản xuất này còn nhu cầu chưa lập kế hoạch không? */
    public function remaining(string $khsx, ?string $excludePlanId = null): bool
    {
        foreach ($this->requirements($khsx, $excludePlanId) as $r) { if ((float)$r['ConLai'] > 0) return true; }
        return false;
    }

    /** Các kế hoạch nguyên liệu khác cùng căn cứ (để người lập và Ban giám đốc đối chiếu). */
    public function siblings(string $khsx, ?string $excludePlanId = null): array
    {
        $s = $this->db->prepare("SELECT k.MaKeHoach, k.TrangThai, k.ThoiGianSuDung FROM ke_hoach_nguyen_lieu k
            WHERE k.MaKHSX=? AND k.TrangThai<>'TU_CHOI' AND (? IS NULL OR k.MaKeHoach<>?) ORDER BY k.NgayLap");
        $s->execute([$khsx, $excludePlanId, $excludePlanId]);
        return $s->fetchAll();
    }

    public function productionPlan(string $id): ?array
    {
        $s = $this->db->prepare('SELECT MaKHSX, TenKeHoach, NgayBatDau, TrangThai FROM ke_hoach_san_xuat WHERE MaKHSX=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /** Thành phẩm cần sản xuất trong kế hoạch sản xuất. */
    public function productionLines(string $id): array
    {
        $s = $this->db->prepare("SELECT c.MaThanhPham AS MaHang, h.TenHang, h.DonViTinh, c.SoLuong,
                (SELECT COUNT(*) FROM dinh_muc_nguyen_lieu dm WHERE dm.MaThanhPham=c.MaThanhPham) AS SoDinhMuc
            FROM chi_tiet_ke_hoach_san_xuat c JOIN hang_hoa h ON h.MaHang=c.MaThanhPham WHERE c.MaKHSX=? ORDER BY c.MaChiTiet");
        $s->execute([$id]);
        return $s->fetchAll();
    }

    /**
     * Nhu cầu nguyên liệu = SUM(số lượng thành phẩm x định mức), gộp theo nguyên liệu.
     * DaLap  = số lượng đã nằm trong các kế hoạch nguyên liệu khác cùng căn cứ (còn hiệu lực).
     * ConLai = max(0, NhuCau - DaLap). Trả về mảng MaHang => dòng.
     */
    public function requirements(string $id, ?string $excludePlanId = null): array
    {
        $s = $this->db->prepare("SELECT dm.MaNguyenLieu AS MaHang, h.TenHang, h.DonViTinh,
                SUM(c.SoLuong * dm.SoLuong) AS NhuCau,
                COALESCE((SELECT SUM(tk.SoLuongTon) FROM ton_kho tk WHERE tk.MaHang=dm.MaNguyenLieu),0) AS TonKho
            FROM chi_tiet_ke_hoach_san_xuat c
            JOIN dinh_muc_nguyen_lieu dm ON dm.MaThanhPham=c.MaThanhPham
            JOIN hang_hoa h ON h.MaHang=dm.MaNguyenLieu
            WHERE c.MaKHSX=? GROUP BY dm.MaNguyenLieu, h.TenHang, h.DonViTinh ORDER BY h.TenHang");
        $s->execute([$id]);
        $out = [];
        foreach ($s->fetchAll() as $r) {
            $r['NhuCau'] = ceil((float)$r['NhuCau'] * 100) / 100;
            $out[$r['MaHang']] = $r;
        }
        $d = $this->db->prepare("SELECT d.MaHang, SUM(d.SoLuongCan) AS Tong
            FROM chi_tiet_ke_hoach d JOIN ke_hoach_nguyen_lieu k ON k.MaKeHoach=d.MaKeHoach
            WHERE k.MaKHSX=? AND k.TrangThai IN ('NHAP','CHO_PHE_DUYET','CHO_CHINH_SUA','DA_PHE_DUYET')
              AND (? IS NULL OR k.MaKeHoach<>?) GROUP BY d.MaHang");
        $d->execute([$id, $excludePlanId, $excludePlanId]);
        $done = [];
        foreach ($d->fetchAll() as $r) { $done[$r['MaHang']] = (float)$r['Tong']; }
        foreach ($out as $code => &$r) {
            $r['DaLap']  = $done[$code] ?? 0.0;
            $r['ConLai'] = max(0.0, round($r['NhuCau'] - $r['DaLap'], 2));
        }
        return $out;
    }

    /** Xóa kế hoạch (chi tiết xóa theo nhờ khóa ngoại ON DELETE CASCADE). */
    public function delete(string $id): void
    {
        $this->db->prepare('DELETE FROM ke_hoach_nguyen_lieu WHERE MaKeHoach=?')->execute([$id]);
    }

    /** Tạo mới (id = null) hoặc cập nhật. Lưu xong chuyển sang "Chờ phê duyệt". */
    public function save(array $d, array $items, ?string $id, string $userId): string
    {
        $this->db->beginTransaction();
        try {
            if ($id === null) {
                $id = 'KH' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
                $s = $this->db->prepare("INSERT INTO ke_hoach_nguyen_lieu(MaKeHoach,MaNguoiLap,MaKHSX,ThoiGianSuDung,TrangThai,GhiChu) VALUES(?,?,?,?,'CHO_PHE_DUYET',?)");
                $s->execute([$id, $userId, $d['khsx'], $d['date'], $d['note'] ?: null]);
            } else {
                $s = $this->db->prepare("UPDATE ke_hoach_nguyen_lieu SET MaKHSX=?, ThoiGianSuDung=?, GhiChu=?, TrangThai='CHO_PHE_DUYET', MaNguoiCapNhat=?, NgayCapNhat=NOW() WHERE MaKeHoach=?");
                $s->execute([$d['khsx'], $d['date'], $d['note'] ?: null, $userId, $id]);
                $this->db->prepare('DELETE FROM chi_tiet_ke_hoach WHERE MaKeHoach=?')->execute([$id]);
            }
            $ins = $this->db->prepare('INSERT INTO chi_tiet_ke_hoach(MaKeHoach,MaHang,SoLuongCan,SoLuongNhuCau,GhiChu) VALUES(?,?,?,?,?)');
            foreach ($items as $it) { $ins->execute([$id, $it['code'], $it['qty'], $it['need'], $it['note'] ?: null]); }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
