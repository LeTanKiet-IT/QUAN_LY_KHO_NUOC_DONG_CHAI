<?php
/**
 * FR12 - Tra cứu tồn kho (chỉ đọc, không thay đổi số lượng tồn).
 */
class StockModel
{
    /** Số ngày được coi là "sắp hết hạn". */
    public const NEAR_EXPIRY_DAYS = 30;

    public const LOT_STATUS = [
        'CON_HAN'      => ['Còn hạn', 'green'],
        'SAP_HET_HAN'  => ['Sắp hết hạn', 'amber'],
        'HET_HAN'      => ['Hết hạn', 'red'],
        'KHONG_HSD'    => ['Chưa có hạn dùng', 'gray'],
        'HET_HANG'     => ['Đã xuất hết', 'gray'],
    ];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function warehouses(): array
    {
        return $this->db->query("SELECT MaKho, TenKho FROM kho WHERE TrangThai='ACTIVE' ORDER BY TenKho")->fetchAll();
    }

    /** Kho hợp lệ được phép tra cứu (kho đang hoạt động). */
    public function warehouse(string $id): ?array
    {
        $s = $this->db->prepare("SELECT MaKho, TenKho FROM kho WHERE MaKho=? AND TrangThai='ACTIVE'");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function groups(): array
    {
        return array_column($this->db->query(
            "SELECT DISTINCT NhomHang FROM hang_hoa WHERE LoaiHang='NGUYEN_LIEU' AND NhomHang IS NOT NULL AND NhomHang<>'' ORDER BY NhomHang"
        )->fetchAll(), 'NhomHang');
    }

    /**
     * Danh sách nguyên liệu phù hợp, kèm tổng tồn trong phạm vi kho đã chọn.
     * Nguyên liệu chưa có dòng tồn kho vẫn được trả về (CoBanGhi = 0).
     */
    public function search(string $q, string $group, string $warehouse): array
    {
        $where = "h.LoaiHang='NGUYEN_LIEU'";
        $params = [];
        if ($q !== '') {
            $where .= ' AND (h.MaHang LIKE ? OR h.TenHang LIKE ?)';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
        }
        if ($group !== '') { $where .= ' AND h.NhomHang = ?'; $params[] = $group; }

        $join = 'LEFT JOIN ton_kho t ON t.MaHang = h.MaHang';
        $joinParams = [];
        if ($warehouse !== '') { $join .= ' AND t.MaKho = ?'; $joinParams[] = $warehouse; }

        $sql = "SELECT h.MaHang, h.TenHang, h.DonViTinh, h.NhomHang,
                       COALESCE(SUM(t.SoLuongTon), 0) AS TongTon,
                       COUNT(t.MaKho) AS SoKho
                FROM hang_hoa h $join
                WHERE $where
                GROUP BY h.MaHang, h.TenHang, h.DonViTinh, h.NhomHang
                ORDER BY h.MaHang";
        $s = $this->db->prepare($sql);
        $s->execute(array_merge($joinParams, $params));
        return $s->fetchAll();
    }

    public function material(string $id): ?array
    {
        $s = $this->db->prepare("SELECT MaHang, TenHang, DonViTinh, NhomHang FROM hang_hoa WHERE MaHang=? AND LoaiHang='NGUYEN_LIEU'");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /**
     * Chi tiết tồn kho của một nguyên liệu: theo từng kho, mỗi kho kèm các lô hàng.
     * Thời điểm cập nhật = ngày nhập gần nhất của kho đó (nếu có).
     */
    public function detail(string $item, string $warehouse): array
    {
        $params = [$item];
        $w = '';
        if ($warehouse !== '') { $w = ' AND t.MaKho = ?'; $params[] = $warehouse; }
        $s = $this->db->prepare("SELECT t.MaKho, k.TenKho, t.SoLuongTon
            FROM ton_kho t JOIN kho k ON k.MaKho = t.MaKho
            WHERE t.MaHang = ? $w ORDER BY k.TenKho");
        $s->execute($params);
        $stocks = $s->fetchAll();

        $lp = [$item];
        $lw = '';
        if ($warehouse !== '') { $lw = ' AND t.MaKho = ?'; $lp[] = $warehouse; }
        $s = $this->db->prepare("SELECT l.MaLo,t.MaKho,p.NgayNhap,l.SoLuongNhap, l.SoLuongDaXuat AS DaXuat,l.HanSuDung,SUM(t.SoLuongTon) AS ConLai
            FROM ton_lo_vi_tri t JOIN lo_hang l ON l.MaLo=t.MaLo JOIN phieu_nhap_kho p ON p.MaPhieuNhap=l.MaPhieuNhap
            WHERE l.MaHang = ? $lw GROUP BY l.MaLo,t.MaKho,p.NgayNhap,l.SoLuongNhap,l.SoLuongDaXuat,l.HanSuDung ORDER BY (l.HanSuDung IS NULL),l.HanSuDung,p.NgayNhap");
        $s->execute($lp);

        $lotsByWh = [];
        foreach ($s->fetchAll() as $l) {
            $l['ConLai'] = (float)$l['ConLai'];
            $l['TrangThai'] = self::lotStatus($l['HanSuDung'], $l['ConLai']);
            $lotsByWh[$l['MaKho']][] = $l;
        }

        foreach ($stocks as &$st) {
            $st['Lots'] = $lotsByWh[$st['MaKho']] ?? [];
            $st['CapNhat'] = $st['Lots'] ? max(array_column($st['Lots'], 'NgayNhap')) : null;
        }
        return $stocks;
    }

    public static function lotStatus(?string $expiry, float $remaining): string
    {
        if ($remaining <= 0) return 'HET_HANG';
        if (!$expiry) return 'KHONG_HSD';
        $today = new DateTimeImmutable('today');
        $d = new DateTimeImmutable($expiry);
        if ($d < $today) return 'HET_HAN';
        if ($d <= $today->modify('+' . self::NEAR_EXPIRY_DAYS . ' days')) return 'SAP_HET_HAN';
        return 'CON_HAN';
    }
}
