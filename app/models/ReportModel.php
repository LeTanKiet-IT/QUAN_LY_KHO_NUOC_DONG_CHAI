<?php
/** FR10 - Xuất file báo cáo (Ban giám đốc): báo cáo tồn kho / nhập kho / xuất kho ra Excel hoặc PDF. */
class ReportModel
{
    public const TYPES = [
        'TON_KHO'  => 'Báo cáo tồn kho',
        'NHAP_KHO' => 'Báo cáo nhập kho',
        'XUAT_KHO' => 'Báo cáo xuất kho',
    ];
    public const FORMATS = ['EXCEL' => 'Excel (.xlsx)', 'PDF' => 'PDF (.pdf)'];
    public const MAX_ROWS = 5000;      // vượt quá thì yêu cầu thu hẹp bộ lọc
    public const MAX_DAYS = 366;

    private const KIND = ['NGUYEN_LIEU' => 'Nguyên liệu', 'THANH_PHAM' => 'Thành phẩm'];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    /** Thư mục lưu tệp đã xuất (nằm ngoài public, có .htaccess chặn truy cập trực tiếp). */
    public static function storageDir(): string { return dirname(__DIR__, 2) . '/storage/reports'; }

    /** Kho được phép xem báo cáo. */
    public function warehouses(): array
    {
        return $this->db->query("SELECT MaKho, TenKho FROM kho WHERE TrangThai='ACTIVE' ORDER BY MaKho")->fetchAll();
    }

    /**
     * Cột của từng loại báo cáo.
     * w = trọng số độ rộng trong PDF, xw = độ rộng cột Excel, type = text | num | datetime, align = L | R
     */
    public static function columns(string $type): array
    {
        switch ($type) {
            case 'TON_KHO':
                return [
                    ['key' => 'TenKho',     'label' => 'Kho',            'w' => 16, 'xw' => 20, 'type' => 'text'],
                    ['key' => 'MaHang',     'label' => 'Mã hàng',        'w' => 9,  'xw' => 12, 'type' => 'text'],
                    ['key' => 'TenHang',    'label' => 'Tên hàng',       'w' => 26, 'xw' => 36, 'type' => 'text'],
                    ['key' => 'Loai',       'label' => 'Loại hàng',      'w' => 11, 'xw' => 13, 'type' => 'text'],
                    ['key' => 'NhomHang',   'label' => 'Nhóm',           'w' => 10, 'xw' => 12, 'type' => 'text'],
                    ['key' => 'DonViTinh',  'label' => 'ĐVT',            'w' => 7,  'xw' => 9,  'type' => 'text'],
                    ['key' => 'NhapTrongKy', 'label' => 'Nhập trong kỳ', 'w' => 12, 'xw' => 15, 'type' => 'num', 'align' => 'R'],
                    ['key' => 'XuatTrongKy', 'label' => 'Xuất trong kỳ', 'w' => 12, 'xw' => 15, 'type' => 'num', 'align' => 'R'],
                    ['key' => 'SoLuongTon', 'label' => 'Tồn hiện tại',   'w' => 12, 'xw' => 15, 'type' => 'num', 'align' => 'R'],
                ];
            case 'NHAP_KHO':
                return [
                    ['key' => 'MaPhieuNhap', 'label' => 'Mã phiếu nhập', 'w' => 21, 'xw' => 28, 'type' => 'text'],
                    ['key' => 'NgayNhap',    'label' => 'Ngày nhập',     'w' => 14, 'xw' => 18, 'type' => 'datetime'],
                    ['key' => 'Loai',        'label' => 'Loại nhập',     'w' => 11, 'xw' => 13, 'type' => 'text'],
                    ['key' => 'TenKho',      'label' => 'Kho',           'w' => 15, 'xw' => 20, 'type' => 'text'],
                    ['key' => 'MaHang',      'label' => 'Mã hàng',       'w' => 9,  'xw' => 12, 'type' => 'text'],
                    ['key' => 'TenHang',     'label' => 'Tên hàng',      'w' => 24, 'xw' => 34, 'type' => 'text'],
                    ['key' => 'DonViTinh',   'label' => 'ĐVT',           'w' => 7,  'xw' => 9,  'type' => 'text'],
                    ['key' => 'SoLuong',     'label' => 'Số lượng',      'w' => 11, 'xw' => 14, 'type' => 'num', 'align' => 'R'],
                    ['key' => 'NguoiLap',    'label' => 'Người lập',     'w' => 15, 'xw' => 20, 'type' => 'text'],
                ];
            case 'XUAT_KHO':
                return [
                    ['key' => 'MaPhieuXuat', 'label' => 'Mã phiếu xuất', 'w' => 19, 'xw' => 26, 'type' => 'text'],
                    ['key' => 'NgayXuat',    'label' => 'Ngày xuất',     'w' => 14, 'xw' => 18, 'type' => 'datetime'],
                    ['key' => 'MaYeuCau',    'label' => 'Mã yêu cầu',    'w' => 13, 'xw' => 18, 'type' => 'text'],
                    ['key' => 'TenKho',      'label' => 'Kho',           'w' => 14, 'xw' => 20, 'type' => 'text'],
                    ['key' => 'MaHang',      'label' => 'Mã hàng',       'w' => 8,  'xw' => 12, 'type' => 'text'],
                    ['key' => 'TenHang',     'label' => 'Tên hàng',      'w' => 22, 'xw' => 34, 'type' => 'text'],
                    ['key' => 'DonViTinh',   'label' => 'ĐVT',           'w' => 6,  'xw' => 9,  'type' => 'text'],
                    ['key' => 'SoLuongXuat', 'label' => 'Số lượng xuất', 'w' => 11, 'xw' => 14, 'type' => 'num', 'align' => 'R'],
                    ['key' => 'NguoiNhan',   'label' => 'Người nhận',    'w' => 14, 'xw' => 20, 'type' => 'text'],
                    ['key' => 'NguoiLap',    'label' => 'Người lập',     'w' => 14, 'xw' => 20, 'type' => 'text'],
                ];
        }
        throw new InvalidArgumentException('Loại báo cáo không hợp lệ.');
    }

    /** Giá trị hiển thị (đã định dạng kiểu Việt Nam) của một ô. */
    public static function display(array $col, array $row): string
    {
        $v = $row[$col['key']] ?? null;
        if ($v === null || $v === '') { return $col['type'] === 'num' ? '0' : ''; }
        if ($col['type'] === 'num') { return rtrim(rtrim(number_format((float)$v, 2, ',', '.'), '0'), ',') ?: '0'; }
        if ($col['type'] === 'datetime') { return date('d/m/Y H:i', strtotime((string)$v)); }
        return (string)$v;
    }

    /**
     * Kiểm tra bộ lọc. Trả về [lỗi|null, kho|null]; $warehouse rỗng nghĩa là tất cả kho.
     */
    public function validate(string $type, string $warehouse, string $from, string $to): ?string
    {
        if (!isset(self::TYPES[$type])) { return 'Loại báo cáo không hợp lệ.'; }
        if ($warehouse !== '' && !in_array($warehouse, array_column($this->warehouses(), 'MaKho'), true)) {
            return 'Kho được chọn không thuộc phạm vi được phép xem.';
        }
        $d1 = DateTime::createFromFormat('Y-m-d', $from);
        $d2 = DateTime::createFromFormat('Y-m-d', $to);
        if (!$d1 || $d1->format('Y-m-d') !== $from || !$d2 || $d2->format('Y-m-d') !== $to) {
            return 'Kỳ báo cáo không hợp lệ. Vui lòng chọn đủ ngày bắt đầu và ngày kết thúc.';
        }
        if ($from > $to) { return 'Ngày bắt đầu không được sau ngày kết thúc.'; }
        if ($to > date('Y-m-d')) { return 'Ngày kết thúc không được lớn hơn ngày hôm nay.'; }
        if ((int)$d1->diff($d2)->days + 1 > self::MAX_DAYS) { return 'Kỳ báo cáo tối đa ' . self::MAX_DAYS . ' ngày.'; }
        return null;
    }

    /** Dữ liệu báo cáo, mỗi dòng là mảng kết hợp theo khóa của columns(). */
    public function rows(string $type, string $warehouse, string $from, string $to): array
    {
        $start = $from . ' 00:00:00';
        $end = date('Y-m-d', strtotime($to . ' +1 day')) . ' 00:00:00';

        if ($type === 'TON_KHO') {
            $sql = "SELECT k.TenKho, h.MaHang, h.TenHang, h.LoaiHang, h.NhomHang, h.DonViTinh, tk.SoLuongTon,
                    COALESCE((SELECT SUM(ct.SoLuong) FROM chi_tiet_phieu_nhap ct JOIN phieu_nhap_kho pn ON pn.MaPhieuNhap=ct.MaPhieuNhap
                              WHERE pn.MaKho=tk.MaKho AND ct.MaHang=tk.MaHang AND pn.NgayNhap>=? AND pn.NgayNhap<?),0) AS NhapTrongKy,
                    COALESCE((SELECT SUM(px.SoLuongXuat) FROM phieu_xuat_kho px
                              WHERE px.MaKho=tk.MaKho AND px.MaHang=tk.MaHang AND px.NgayXuat>=? AND px.NgayXuat<?),0) AS XuatTrongKy
                FROM ton_kho tk
                JOIN kho k ON k.MaKho=tk.MaKho
                JOIN hang_hoa h ON h.MaHang=tk.MaHang
                WHERE k.TrangThai='ACTIVE'";
            $params = [$start, $end, $start, $end];
            if ($warehouse !== '') { $sql .= ' AND tk.MaKho=?'; $params[] = $warehouse; }
            $sql .= ' ORDER BY k.MaKho, h.LoaiHang, h.MaHang LIMIT ' . (self::MAX_ROWS + 1);
        } elseif ($type === 'NHAP_KHO') {
            $sql = "SELECT pn.MaPhieuNhap, pn.NgayNhap, pn.LoaiNhap, k.TenKho, h.MaHang, h.TenHang, h.DonViTinh, ct.SoLuong, t.HoTen AS NguoiLap
                FROM phieu_nhap_kho pn
                JOIN chi_tiet_phieu_nhap ct ON ct.MaPhieuNhap=pn.MaPhieuNhap
                JOIN hang_hoa h ON h.MaHang=ct.MaHang
                JOIN kho k ON k.MaKho=pn.MaKho
                JOIN tai_khoan t ON t.MaTaiKhoan=pn.MaNguoiLap
                WHERE pn.NgayNhap>=? AND pn.NgayNhap<?";
            $params = [$start, $end];
            if ($warehouse !== '') { $sql .= ' AND pn.MaKho=?'; $params[] = $warehouse; }
            $sql .= ' ORDER BY pn.NgayNhap, pn.MaPhieuNhap, h.MaHang LIMIT ' . (self::MAX_ROWS + 1);
        } else {
            $sql = "SELECT px.MaPhieuXuat, px.NgayXuat, px.MaYeuCau, k.TenKho, h.MaHang, h.TenHang, h.DonViTinh, px.SoLuongXuat, px.NguoiNhan, t.HoTen AS NguoiLap
                FROM phieu_xuat_kho px
                JOIN hang_hoa h ON h.MaHang=px.MaHang
                JOIN kho k ON k.MaKho=px.MaKho
                JOIN tai_khoan t ON t.MaTaiKhoan=px.MaNguoiLap
                WHERE px.NgayXuat>=? AND px.NgayXuat<?";
            $params = [$start, $end];
            if ($warehouse !== '') { $sql .= ' AND px.MaKho=?'; $params[] = $warehouse; }
            $sql .= ' ORDER BY px.NgayXuat, px.MaPhieuXuat, h.MaHang LIMIT ' . (self::MAX_ROWS + 1);
        }
        $s = $this->db->prepare($sql);
        $s->execute($params);
        $rows = $s->fetchAll();
        foreach ($rows as &$r) {
            $r['Loai'] = self::KIND[$r['LoaiHang'] ?? ($r['LoaiNhap'] ?? '')] ?? '';
            $r['NhomHang'] = $r['NhomHang'] ?? '';
        }
        return $rows;
    }

    // ---------------- Tạo tệp ----------------

    /** Dòng thông tin dưới tiêu đề báo cáo. */
    public static function metaLines(string $type, string $warehouseName, string $from, string $to, string $by, int $count): array
    {
        $lines = [
            'Kho: ' . ($warehouseName !== '' ? $warehouseName : 'Tất cả kho'),
            'Kỳ báo cáo: ' . date('d/m/Y', strtotime($from)) . ' - ' . date('d/m/Y', strtotime($to)),
        ];
        if ($type === 'TON_KHO') {
            $lines[] = 'Lưu ý: "Tồn hiện tại" là số lượng tồn tại thời điểm xuất báo cáo; "Nhập trong kỳ" và "Xuất trong kỳ" tính theo phiếu nhập, phiếu xuất trong kỳ báo cáo.';
        }
        $lines[] = 'Số dòng: ' . $count . ' · Xuất bởi: ' . $by . ' lúc ' . date('d/m/Y H:i');
        return $lines;
    }

    /** Tạo tệp báo cáo tại $path. Ném ngoại lệ nếu lỗi. */
    public function generate(string $format, string $path, string $type, array $meta, array $rows, string $by): void
    {
        $cols = self::columns($type);
        $title = self::TYPES[$type];
        if ($format === 'EXCEL') {
            $xc = []; foreach ($cols as $c) { $xc[] = ['label' => $c['label'], 'w' => $c['xw'], 'type' => $c['type'] === 'num' ? 'num' : 'text']; }
            $xr = [];
            foreach ($rows as $r) {
                $line = [];
                foreach ($cols as $c) { $line[] = $c['type'] === 'num' ? (float)($r[$c['key']] ?? 0) : self::display($c, $r); }
                $xr[] = $line;
            }
            (new XlsxWriter())->save($path, $title, $title, $meta, $xc, $xr);
        } else {
            $pc = []; foreach ($cols as $c) { $pc[] = ['label' => $c['label'], 'w' => $c['w'], 'align' => $c['align'] ?? 'L']; }
            $pr = [];
            foreach ($rows as $r) { $line = []; foreach ($cols as $c) { $line[] = self::display($c, $r); } $pr[] = $line; }
            $pdf = (new PdfWriter())->build('Quản lý kho hàng - Nhóm Đom Đóm', $title, $meta, $pc, $pr, 'Xuất bởi ' . $by);
            if (file_put_contents($path, $pdf) === false) { throw new RuntimeException('Không ghi được tệp PDF.'); }
        }
        if (!is_file($path) || filesize($path) === 0) { throw new RuntimeException('Tệp báo cáo rỗng.'); }
    }

    // ---------------- Lịch sử xuất ----------------

    public function record(array $d): void
    {
        $this->db->prepare('INSERT INTO lich_su_xuat_bao_cao(MaXuat,MaTaiKhoan,LoaiBaoCao,MaKho,TuNgay,DenNgay,DinhDang,TenTep,TepLuuTru,SoDong)
            VALUES(?,?,?,?,?,?,?,?,?,?)')
            ->execute([$d['id'], $d['user'], $d['type'], $d['warehouse'] ?: null, $d['from'], $d['to'], $d['format'], $d['name'], $d['stored'], $d['rows']]);
    }

    public function find(string $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM lich_su_xuat_bao_cao WHERE MaXuat=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function recent(string $userId, bool $all, int $limit = 10): array
    {
        $limit = max(1, $limit);
        $sql = 'SELECT l.*, t.HoTen AS NguoiXuat, k.TenKho FROM lich_su_xuat_bao_cao l
                JOIN tai_khoan t ON t.MaTaiKhoan=l.MaTaiKhoan LEFT JOIN kho k ON k.MaKho=l.MaKho'
             . ($all ? '' : ' WHERE l.MaTaiKhoan=?') . ' ORDER BY l.ThoiGian DESC LIMIT ' . $limit;
        $s = $this->db->prepare($sql);
        $s->execute($all ? [] : [$userId]);
        return $s->fetchAll();
    }
}
