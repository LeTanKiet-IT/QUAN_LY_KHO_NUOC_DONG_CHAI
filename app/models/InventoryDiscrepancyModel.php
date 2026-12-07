<?php
/** UC09 - Xử lý các chênh lệch đã được ghi nhận trong UC22. */
class InventoryDiscrepancyModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    /** Danh sách biên bản đã xác nhận, có thể lọc theo trạng thái và từ khóa. */
    public function records(string $q = '', string $status = 'CHO_XU_LY'): array
    {
        $where = ["b.TrangThai IN ('CHO_XU_LY','DA_XU_LY')"];
        $params = [];

        if (in_array($status, ['CHO_XU_LY', 'DA_XU_LY'], true)) {
            $where[] = 'b.TrangThai = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[] = '(b.MaBienBan LIKE ? OR b.MaKeHoachKiemKe LIKE ? OR b.MaKho LIKE ? OR k.TenKho LIKE ? OR kh.PhamViKiemKe LIKE ? OR tk.HoTen LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }

        $sql = "SELECT b.MaBienBan,b.MaKeHoachKiemKe,b.MaKho,b.NgayKiemKe,b.TrangThai,b.NguoiLap,
                       k.TenKho,kh.PhamViKiemKe,tk.HoTen AS NguoiLapTen,
                       COUNT(d.MaChiTietKiemKe) AS SoMatHang,
                       COALESCE(SUM(d.TrangThaiXuLy='CHO_DUYET'),0) AS SoChoDuyet,
                       COALESCE(SUM(d.TrangThaiXuLy='DA_DUYET'),0) AS SoDaDuyet,
                       COALESCE(SUM(d.TrangThaiXuLy='DA_CAP_NHAT'),0) AS SoDaCapNhat,
                       COALESCE(SUM(d.TrangThaiXuLy='TU_CHOI'),0) AS SoTuChoi,
                       COALESCE(SUM(d.TrangThaiXuLy='KHONG_CHENH_LECH'),0) AS SoKhongChenhLech
                FROM bien_ban_kiem_ke b
                JOIN kho k ON k.MaKho=b.MaKho
                JOIN ke_hoach_kiem_ke kh ON kh.MaKeHoachKiemKe=b.MaKeHoachKiemKe
                JOIN tai_khoan tk ON tk.MaTaiKhoan=b.NguoiLap
                LEFT JOIN chi_tiet_kiem_ke d ON d.MaBienBan=b.MaBienBan
                WHERE " . implode(' AND ', $where) . "
                GROUP BY b.MaBienBan,b.MaKeHoachKiemKe,b.MaKho,b.NgayKiemKe,b.TrangThai,b.NguoiLap,
                         k.TenKho,kh.PhamViKiemKe,tk.HoTen
                ORDER BY CASE b.TrangThai WHEN 'CHO_XU_LY' THEN 0 ELSE 1 END,
                         b.NgayKiemKe DESC,b.MaBienBan DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Các mặt hàng và kết quả đã ghi nhận trong một biên bản. */
    public function detailRows(string $recordId): array
    {
        $stmt = $this->db->prepare("SELECT d.MaChiTietKiemKe,d.MaBienBan,d.MaHang,h.TenHang,h.DonViTinh,
                       d.SoLuongHeThong,d.SoLuongThucTe,d.SoLuongChenhLech,
                       d.TinhTrangThucTe,d.GhiChu,d.NguyenNhan,d.BienPhapXuLy,d.TrangThaiXuLy
                FROM chi_tiet_kiem_ke d
                JOIN hang_hoa h ON h.MaHang=d.MaHang
                WHERE d.MaBienBan=?
                ORDER BY h.TenHang,d.MaHang");
        $stmt->execute([$recordId]);
        return $stmt->fetchAll();
    }

    public function lotPositions(string $warehouse,string $item): array
    {
        $s=$this->db->prepare("SELECT t.MaLo,t.MaViTri,t.SoLuongTon,v.TenViTri FROM ton_lo_vi_tri t JOIN lo_hang l ON l.MaLo=t.MaLo JOIN vi_tri_kho v ON v.MaViTri=t.MaViTri WHERE t.MaKho=? AND l.MaHang=? AND v.TrangThai='ACTIVE' AND l.TrangThai IN ('DA_NHAP_KHO','DA_KIEM_DINH') ORDER BY t.MaLo,t.MaViTri");$s->execute([$warehouse,$item]);return $s->fetchAll();
    }

    /** Duyệt hoặc từ chối một dòng chênh lệch; không thay đổi tồn kho ở bước này. */
    public function decide(string $detailId, string $decision, string $cause, string $resolution, string $userId): string
    {
        if (!in_array($decision, ['approve', 'reject'], true)) {
            throw new InvalidArgumentException('Quyết định xử lý không hợp lệ.');
        }
        $cause = trim($cause);
        $resolution = trim($resolution);
        if ($cause === '' || $resolution === '') {
            throw new InvalidArgumentException('Cần nhập nguyên nhân và biện pháp xử lý.');
        }
        if (mb_strlen($cause) > 500 || mb_strlen($resolution) > 500) {
            throw new InvalidArgumentException('Nguyên nhân và biện pháp xử lý tối đa 500 ký tự.');
        }
        if ($userId === '') {
            throw new InvalidArgumentException('Không xác định được tài khoản xử lý.');
        }

        $this->db->beginTransaction();
        try {
            [$recordId, $row] = $this->lockPendingDetail($detailId);
            if ($row['TrangThaiXuLy'] !== 'CHO_DUYET' || $row['SoLuongThucTe'] === null ||
                round((float)$row['SoLuongChenhLech'], 2) === 0.0) {
                throw new RuntimeException('Dòng kiểm kê không còn chờ xử lý hoặc không có chênh lệch.');
            }

            $newStatus = $decision === 'approve' ? 'DA_DUYET' : 'TU_CHOI';
            $action = $decision === 'approve' ? 'DUYET_CHENH_LECH_KIEM_KE' : 'TU_CHOI_CHENH_LECH_KIEM_KE';
            $stmt = $this->db->prepare("UPDATE chi_tiet_kiem_ke
                SET NguyenNhan=?,BienPhapXuLy=?,TrangThaiXuLy=?
                WHERE MaChiTietKiemKe=? AND TrangThaiXuLy='CHO_DUYET'");
            $stmt->execute([$cause, $resolution, $newStatus, $detailId]);
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('Dòng chênh lệch đã được người khác xử lý.');
            }

            $this->writeLog($userId, $action, $detailId,
                'Biên bản ' . $recordId . '; mặt hàng ' . $row['MaHang'] .
                '; chênh lệch ' . $row['SoLuongChenhLech'] . ' ' . $row['DonViTinh'] .
                '; nguyên nhân: ' . $cause . '; biện pháp: ' . $resolution);
            $this->syncRecordStatus($recordId);
            $this->db->commit();
            return $newStatus;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Áp dụng phần chênh lệch đã duyệt vào tồn tổng, cộng/trừ trên tồn hiện tại. */
    public function apply(string $detailId, string $userId, string $lotId, string $position): void
    {
        if ($userId === '') {
            throw new InvalidArgumentException('Không xác định được tài khoản xử lý.');
        }
        $this->db->beginTransaction();
        try {
            [$recordId, $row] = $this->lockPendingDetail($detailId);
            if ($row['TrangThaiXuLy'] !== 'DA_DUYET' || $row['SoLuongThucTe'] === null) {
                throw new RuntimeException('Chỉ có thể cập nhật tồn cho chênh lệch đã được duyệt.');
            }

            $delta = self::toCents($row['SoLuongThucTe']) - self::toCents($row['SoLuongHeThong']);
            if ($delta === 0) {
                throw new RuntimeException('Số lượng thực tế không còn chênh lệch với snapshot kiểm kê.');
            }

            StockLedger::lockWarehouse($this->db,$row['MaKho']);
            StockLedger::assertBalanced($this->db,$row['MaKho'],$row['MaHang']);
            $stmt = $this->db->prepare('SELECT SoLuongTon FROM ton_kho WHERE MaKho=? AND MaHang=? FOR UPDATE');
            $stmt->execute([$row['MaKho'], $row['MaHang']]);
            $current = $stmt->fetchColumn();
            if ($current === false) {
                throw new RuntimeException('Không tìm thấy dòng tồn kho hiện tại để cập nhật.');
            }
            $before = self::toCents($current);
            $after = $before + $delta;
            if ($after < 0) {
                throw new RuntimeException('Không thể áp dụng chênh lệch vì số tồn hiện tại sẽ nhỏ hơn 0.');
            }

            // Không tự gán chênh lệch vào lô/vị trí bất kỳ. Phải dùng dữ liệu kiểm đếm thật.
            $stmt=$this->db->prepare("SELECT l.MaLo FROM ton_lo_vi_tri t JOIN lo_hang l ON l.MaLo=t.MaLo WHERE t.MaKho=? AND t.MaViTri=? AND t.MaLo=? AND l.MaHang=? AND l.TrangThai IN ('DA_NHAP_KHO','DA_KIEM_DINH') FOR UPDATE");
            $stmt->execute([$row['MaKho'],$position,$lotId,$row['MaHang']]);
            if(!$stmt->fetch()) throw new RuntimeException('Chọn đúng lô và vị trí đã ghi nhận của mặt hàng kiểm kê.');
            StockLedger::change($this->db,$lotId,$row['MaKho'],$position,$row['MaHang'],$delta/100);
            $stmt=$this->db->prepare('UPDATE lo_hang SET SoLuongDieuChinh=SoLuongDieuChinh+? WHERE MaLo=?');$stmt->execute([$delta/100,$lotId]);
            $stmt=$this->db->prepare('INSERT INTO dieu_chinh_ton_lo(MaChiTietKiemKe,MaLo,MaKho,MaViTri,SoLuongDieuChinh,MaNguoiXuLy) VALUES(?,?,?,?,?,?)');
            $stmt->execute([$detailId,$lotId,$row['MaKho'],$position,$delta/100,$userId]);

            $stmt = $this->db->prepare("UPDATE chi_tiet_kiem_ke SET TrangThaiXuLy='DA_CAP_NHAT'
                WHERE MaChiTietKiemKe=? AND TrangThaiXuLy='DA_DUYET'");
            $stmt->execute([$detailId]);
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('Dòng chênh lệch vừa thay đổi trạng thái.');
            }

            $this->writeLog($userId, 'CAP_NHAT_TON_KHO_SAU_KIEM_KE', $detailId,
                'Biên bản ' . $recordId . '; mặt hàng ' . $row['MaHang'] .
                '; tồn trước ' . self::fromCents($before) .
                '; điều chỉnh ' . ($delta > 0 ? '+' : '') . self::fromCents($delta) .
                '; tồn sau ' . self::fromCents($after));
            $this->syncRecordStatus($recordId);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Hoàn tất biên bản không có chênh lệch mà không ghi thay đổi tồn kho. */
    public function completeNoDiscrepancy(string $recordId, string $userId): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT TrangThai FROM bien_ban_kiem_ke WHERE MaBienBan=? FOR UPDATE');
            $stmt->execute([$recordId]);
            $record = $stmt->fetch();
            if (!$record || $record['TrangThai'] !== 'CHO_XU_LY') {
                throw new RuntimeException('Biên bản không còn chờ xử lý.');
            }

            $stmt = $this->db->prepare("SELECT COUNT(*) AS Total,
                    COALESCE(SUM(TrangThaiXuLy='KHONG_CHENH_LECH'),0) AS NoDifference
                FROM chi_tiet_kiem_ke WHERE MaBienBan=?");
            $stmt->execute([$recordId]);
            $counts = $stmt->fetch();
            if ((int)$counts['Total'] === 0 || (int)$counts['Total'] !== (int)$counts['NoDifference']) {
                throw new RuntimeException('Chỉ hoàn tất nhanh khi mọi mặt hàng đều không có chênh lệch.');
            }

            $this->db->prepare("UPDATE bien_ban_kiem_ke SET TrangThai='DA_XU_LY' WHERE MaBienBan=? AND TrangThai='CHO_XU_LY'")
                ->execute([$recordId]);
            $this->writeLog($userId, 'HOAN_TAT_KIEM_KE_KHONG_CHENH_LECH', $recordId,
                'Hoàn tất biên bản; không thay đổi tồn kho.');
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Khóa theo thứ tự biên bản rồi đến chi tiết để tránh xử lý lặp đồng thời. */
    private function lockPendingDetail(string $detailId): array
    {
        $stmt = $this->db->prepare('SELECT MaBienBan FROM chi_tiet_kiem_ke WHERE MaChiTietKiemKe=?');
        $stmt->execute([$detailId]);
        $recordId = $stmt->fetchColumn();
        if ($recordId === false) {
            throw new RuntimeException('Không tìm thấy dòng kiểm kê.');
        }

        $stmt = $this->db->prepare('SELECT TrangThai FROM bien_ban_kiem_ke WHERE MaBienBan=? FOR UPDATE');
        $stmt->execute([$recordId]);
        $record = $stmt->fetch();
        if (!$record || $record['TrangThai'] !== 'CHO_XU_LY') {
            throw new RuntimeException('Biên bản không còn chờ xử lý.');
        }

        $stmt = $this->db->prepare('SELECT d.*,b.MaKho,h.DonViTinh FROM chi_tiet_kiem_ke d
            JOIN bien_ban_kiem_ke b ON b.MaBienBan=d.MaBienBan
            JOIN hang_hoa h ON h.MaHang=d.MaHang
            WHERE d.MaChiTietKiemKe=? AND d.MaBienBan=? FOR UPDATE');
        $stmt->execute([$detailId, $recordId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Không tìm thấy dòng kiểm kê.');
        }
        return [(string)$recordId, $row];
    }

    /** Chỉ đóng biên bản khi không còn dòng chờ duyệt hoặc chờ cập nhật. */
    private function syncRecordStatus(string $recordId): void
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM chi_tiet_kiem_ke
            WHERE MaBienBan=? AND TrangThaiXuLy IN ('CHO_DUYET','DA_DUYET')");
        $stmt->execute([$recordId]);
        if ((int)$stmt->fetchColumn() === 0) {
            $this->db->prepare("UPDATE bien_ban_kiem_ke SET TrangThai='DA_XU_LY'
                WHERE MaBienBan=? AND TrangThai='CHO_XU_LY'")->execute([$recordId]);
        }
    }

    private function writeLog(string $userId, string $action, string $objectId, string $note): void
    {
        $stmt = $this->db->prepare('INSERT INTO lich_su_thao_tac
            (MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung) VALUES (?,?,?,?,?)');
        $stmt->execute([$userId, $action, 'chi_tiet_kiem_ke', $objectId, $note]);
    }

    private static function toCents($value): int
    {
        $raw = trim((string)$value);
        if (!preg_match('/^(\d{1,12})(?:\.(\d{1,2}))?$/D', $raw, $matches)) {
            throw new RuntimeException('Số lượng tồn không đúng định dạng.');
        }
        return ((int)$matches[1] * 100) + (int)str_pad($matches[2] ?? '', 2, '0');
    }

    private static function fromCents(int $cents): string
    {
        $sign = $cents < 0 ? '-' : '';
        $absolute = abs($cents);
        return $sign . intdiv($absolute, 100) . '.' . str_pad((string)($absolute % 100), 2, '0', STR_PAD_LEFT);
    }
}
