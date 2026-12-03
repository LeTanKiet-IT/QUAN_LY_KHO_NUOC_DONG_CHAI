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
    public const EDITABLE = ['NHAP', 'CHO_CHINH_SUA'];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function search(string $q, string $status, int $page, int $perPage): array
    {
        $where = '(k.MaKeHoach LIKE ? OR t.HoTen LIKE ?)';
        $params = ['%' . $q . '%', '%' . $q . '%'];
        if ($status !== '' && isset(self::STATUS[$status])) { $where .= ' AND k.TrangThai=?'; $params[] = $status; }

        $c = $this->db->prepare("SELECT COUNT(*) FROM ke_hoach_nguyen_lieu k JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap WHERE $where");
        $c->execute($params);
        $total = (int)$c->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $sql = "SELECT k.*, t.HoTen AS NguoiLap,
                       (SELECT COUNT(*) FROM chi_tiet_ke_hoach d WHERE d.MaKeHoach=k.MaKeHoach) AS SoDong
                FROM ke_hoach_nguyen_lieu k JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap
                WHERE $where ORDER BY k.NgayLap DESC LIMIT $perPage OFFSET $offset";
        $s = $this->db->prepare($sql);
        $s->execute($params);
        return ['rows' => $s->fetchAll(), 'total' => $total];
    }

    public function find(string $id): ?array
    {
        $s = $this->db->prepare('SELECT k.*, t.HoTen AS NguoiLap FROM ke_hoach_nguyen_lieu k JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap WHERE k.MaKeHoach=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /** Dòng chi tiết kèm tồn kho (tổng các kho) và số lượng cần mua thêm dự kiến. */
    public function items(string $id): array
    {
        $s = $this->db->prepare("SELECT d.MaHang, h.TenHang, h.DonViTinh, d.SoLuongCan, d.SoLuongNhuCau, d.GhiChu,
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

    /** Các kế hoạch sản xuất đã duyệt, dùng làm căn cứ lập kế hoạch nguyên liệu. */
    public function productionPlans(): array
    {
        return $this->db->query("SELECT MaKHSX, TenKeHoach, NgayBatDau FROM ke_hoach_san_xuat WHERE TrangThai='DA_DUYET' ORDER BY NgayBatDau")->fetchAll();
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
     * Trả về mảng MaHang => dòng (kèm TonKho, NhuCau).
     */
    public function requirements(string $id): array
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
        return $out;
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
                $s = $this->db->prepare("UPDATE ke_hoach_nguyen_lieu SET MaKHSX=?, ThoiGianSuDung=?, GhiChu=?, TrangThai='CHO_PHE_DUYET' WHERE MaKeHoach=?");
                $s->execute([$d['khsx'], $d['date'], $d['note'] ?: null, $id]);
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
