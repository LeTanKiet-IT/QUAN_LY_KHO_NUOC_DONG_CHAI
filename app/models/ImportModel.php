
<?php

class ImportModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    /**
 * Lấy danh sách kho đang hoạt động theo loại nhập.
 *
 * NGUYEN_LIEU  -> KHO01
 * THANH_PHAM   -> KHO02
 */
    public function getActiveWarehouses(string $type): array
    {
        $warehouseId = match ($type) {
            'NGUYEN_LIEU' => 'KHO01',
            'THANH_PHAM'  => 'KHO02',
            default => throw new InvalidArgumentException(
                'Loại nhập kho không hợp lệ.'
            ),
        };

        $sql = "SELECT
                    k.MaKho,
                    k.TenKho,
                    k.SucChua,
                    COALESCE(t.TongTon, 0) AS TongTon,
                    k.SucChua - COALESCE(t.TongTon, 0) AS SucChuaConLai
                FROM kho k
                LEFT JOIN (
                    SELECT MaKho, SUM(SoLuongTon) AS TongTon
                    FROM ton_kho
                    GROUP BY MaKho
                ) t ON t.MaKho = k.MaKho
                WHERE k.MaKho = ?
                AND k.TrangThai = 'ACTIVE'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$warehouseId]);

        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách chứng từ nguồn đủ điều kiện nhập.
     *
     * Nguyên liệu:
     * - Đơn mua đã duyệt.
     * - Kết quả kiểm định đạt.
     *
     * Thành phẩm:
     * - Chứng từ sản xuất hoàn thành.
     */
    public function getEligibleSources(string $type): array
    {
        if (!in_array($type, ['NGUYEN_LIEU', 'THANH_PHAM'], true)) {
            return [];
        }

        if ($type === 'NGUYEN_LIEU') {
            // Eligibility is per lot: do not require the document-level
            // KetQuaKiemDinh='DAT', since a document may contain pass/fail lots.
            $sql = "
                SELECT c.MaChungTu, c.LoaiNhap, c.NgayChungTu,
                       COUNT(DISTINCT l.MaLo) AS SoMatHang
                FROM chung_tu_nguon c
                INNER JOIN phieu_nhap_kho p ON p.MaChungTu = c.MaChungTu
                INNER JOIN lo_hang l ON l.MaPhieuNhap = p.MaPhieuNhap
                INNER JOIN hang_hoa h ON h.MaHang = l.MaHang
                WHERE c.LoaiNhap = 'NGUYEN_LIEU'
                  AND c.TrangThai = 'DA_DUYET'
                  AND l.TrangThai = 'DA_KIEM_DINH'
                  AND l.SoLuongNhap > l.SoLuongDaNhapKho
                GROUP BY c.MaChungTu, c.LoaiNhap, c.NgayChungTu
                ORDER BY c.NgayChungTu DESC, c.MaChungTu
            ";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        // Thành phẩm: giữ nguyên workflow theo chi tiết chứng từ đã hoàn thành.
        $sql = "
            SELECT c.MaChungTu, c.LoaiNhap, c.NgayChungTu,
                   COUNT(ct.MaChiTiet) AS SoMatHang
            FROM chung_tu_nguon c
            INNER JOIN chi_tiet_chung_tu_nguon ct ON ct.MaChungTu = c.MaChungTu
            WHERE c.LoaiNhap = 'THANH_PHAM'
              AND c.TrangThai = 'HOAN_THANH'
              AND ct.SoLuong > ct.SoLuongDaNhap
            GROUP BY c.MaChungTu, c.LoaiNhap, c.NgayChungTu
            ORDER BY c.NgayChungTu DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy chi tiết hàng hóa của chứng từ nguồn.
     */
    
    public function getSourceDetails(string $sourceId): array
    {
        $sql = "
    SELECT
        ct.MaChiTiet,
        ct.MaHang,
        h.TenHang,
        h.LoaiHang,
        h.DonViTinh,
        ct.SoLuong,
        ct.SoLuongDaNhap,
        (ct.SoLuong - ct.SoLuongDaNhap) AS SoLuongConLai
    FROM chi_tiet_chung_tu_nguon ct
    INNER JOIN hang_hoa h
        ON h.MaHang = ct.MaHang
    INNER JOIN chung_tu_nguon c
        ON c.MaChungTu = ct.MaChungTu
    WHERE c.MaChungTu = ?
      AND (
          (
              c.LoaiNhap = 'NGUYEN_LIEU'
              AND c.TrangThai = 'DA_DUYET'
              AND c.KetQuaKiemDinh = 'DAT'
          )
          OR
          (
              c.LoaiNhap = 'THANH_PHAM'
              AND c.TrangThai = 'HOAN_THANH'
          )
      )
      AND h.TrangThai = 'ACTIVE'
      AND ct.SoLuong > ct.SoLuongDaNhap
";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$sourceId]);

        return $stmt->fetchAll();
    }
        
    
/**
 * Lưu phiếu nhập kho và cập nhật tồn kho trong một transaction.
 *
 * $quantities có dạng:
 * [
 *     MaChiTietNguon => SoLuongThucNhan
 * ]/** Lưu phiếu nhập kho. */
/**
 * Lưu phiếu nhập. Dữ liệu nguyên liệu được gửi theo MaLo;
 * dữ liệu thành phẩm vẫn gửi theo MaChiTietNguon như luồng cũ.
 */
public function saveImport(
    string $sourceId,
    string $warehouseId,
    string $userId,
    array $quantities,
    array $locations
): string {
    $keys = array_map('strval', array_keys($quantities));
    $isLotPayload = !empty($keys) && count(array_filter(
        $keys,
        static fn($key) => str_starts_with($key, 'LO')
    )) === count($keys);

    if ($isLotPayload) {
        return $this->saveRawMaterialLotImport(
            $sourceId, $warehouseId, $userId, $quantities, $locations
        );
    }

    return $this->saveFinishedOrSourceImport(
        $sourceId, $warehouseId, $userId, $quantities, $locations
    );
}

/** Nhập một phần/multiple lần từ các lô nguyên liệu đã kiểm định đạt. */
private function saveRawMaterialLotImport(
    string $sourceId,
    string $warehouseId,
    string $userId,
    array $quantities,
    array $locations
): string {
    if ($sourceId === '' || $warehouseId === '' || empty($quantities)) {
        throw new InvalidArgumentException('Vui lòng chọn chứng từ nguồn, kho và số lượng lô.');
    }

    $this->db->beginTransaction();
    try {
        $stmt = $this->db->prepare("SELECT MaChungTu, LoaiNhap, TrangThai, KetQuaKiemDinh
            FROM chung_tu_nguon WHERE MaChungTu = ? FOR UPDATE");
        $stmt->execute([$sourceId]);
        $source = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$source || $source['LoaiNhap'] !== 'NGUYEN_LIEU'
            || $source['TrangThai'] !== 'DA_DUYET') {
            throw new RuntimeException('Chứng từ nguồn nguyên liệu chưa đủ điều kiện nhập.');
        }

        $stmt = $this->db->prepare("SELECT MaKho, SucChua FROM kho
            WHERE MaKho = ? AND TrangThai = 'ACTIVE' FOR UPDATE");
        $stmt->execute([$warehouseId]);
        $warehouse = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$warehouse) throw new RuntimeException('Kho không tồn tại hoặc đã bị khóa.');

        $stmt = $this->db->prepare("SELECT MaTaiKhoan FROM tai_khoan
            WHERE MaTaiKhoan = ? AND TrangThai = 'ACTIVE'");
        $stmt->execute([$userId]);
        if (!$stmt->fetch()) throw new RuntimeException('Tài khoản lập phiếu không hợp lệ.');

        $items = [];
        $total = 0.0;
        foreach ($quantities as $lotId => $rawQty) {
            $lotId = (string)$lotId;
            if ($rawQty === '' || $rawQty === null) continue;
            if (!is_numeric($rawQty) || (float)$rawQty <= 0) {
                throw new RuntimeException('Số lượng nhập của mỗi lô phải lớn hơn 0.');
            }
            $qty = round((float)$rawQty, 2);
            $stmt = $this->db->prepare("SELECT l.MaLo,l.MaHang,l.MaPhieuNhap,l.SoLuongNhap,
                    l.SoLuongDaNhapKho,l.TrangThai,h.TenHang,h.LoaiHang,h.TrangThai AS TrangThaiHang,
                    origin.MaChungTu AS ChungTuGoc,
                    (SELECT c0.MaChiTietNguon FROM chi_tiet_phieu_nhap c0
                     WHERE c0.MaPhieuNhap=l.MaPhieuNhap AND c0.MaHang=l.MaHang
                       AND c0.MaChiTietNguon IS NOT NULL ORDER BY c0.MaChiTietNhap LIMIT 1) AS MaChiTietNguon
                FROM lo_hang l JOIN hang_hoa h ON h.MaHang=l.MaHang
                LEFT JOIN phieu_nhap_kho origin ON origin.MaPhieuNhap=l.MaPhieuNhap
                WHERE l.MaLo=? FOR UPDATE");
            $stmt->execute([$lotId]);
            $lot = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$lot) throw new RuntimeException("Không tìm thấy lô {$lotId}.");
            if ($lot['LoaiHang'] !== 'NGUYEN_LIEU' || $lot['TrangThaiHang'] !== 'ACTIVE'
                || $lot['TrangThai'] !== 'DA_KIEM_DINH') {
                throw new RuntimeException("Lô {$lotId} không phải nguyên liệu đạt kiểm định.");
            }
            if ($lot['ChungTuGoc'] !== $sourceId) {
                throw new RuntimeException("Lô {$lotId} không thuộc chứng từ nguồn đang chọn.");
            }
            $remaining = (float)$lot['SoLuongNhap'] - (float)$lot['SoLuongDaNhapKho'];
            if ($remaining <= 0 || $qty > $remaining + 0.00001) {
                throw new RuntimeException("Số lượng nhập lô {$lotId} vượt lượng còn được nhập ({$remaining}).");
            }
            $locationId = trim((string)($locations[$lotId] ?? ''));
            if ($locationId === '') throw new RuntimeException("Vui lòng chọn vị trí cho lô {$lotId}.");
            $stmt = $this->db->prepare("SELECT MaViTri FROM vi_tri_kho
                WHERE MaViTri=? AND MaKho=? AND TrangThai='ACTIVE'");
            $stmt->execute([$locationId,$warehouseId]);
            if (!$stmt->fetch()) throw new RuntimeException('Vị trí không hợp lệ hoặc không thuộc kho tiếp nhận.');
            if (empty($lot['MaChiTietNguon'])) {
                throw new RuntimeException("Không xác định được chi tiết chứng từ nguồn của lô {$lotId}; cần bổ sung truy vết trước khi nhập.");
            }
            $items[] = ['lotId'=>$lotId,'maHang'=>$lot['MaHang'],'detailId'=>$lot['MaChiTietNguon'],
                'quantity'=>$qty,'locationId'=>$locationId];
            $total += $qty;
        }
        if (!$items) throw new RuntimeException('Bạn chưa nhập số lượng lô.');

        $stmt = $this->db->prepare("SELECT COALESCE(SUM(SoLuongTon),0) FROM ton_kho WHERE MaKho=?");
        $stmt->execute([$warehouseId]);
        if ((float)$stmt->fetchColumn() + $total > (float)$warehouse['SucChua']) {
            throw new RuntimeException('Kho không đủ sức chứa cho số lượng nhập này.');
        }

        $importId = 'PN'.date('YmdHis').strtoupper(bin2hex(random_bytes(3)));
        $stmt = $this->db->prepare("INSERT INTO phieu_nhap_kho
            (MaPhieuNhap,LoaiNhap,MaChungTu,MaKho,MaNguoiLap,TrangThai)
            VALUES (?, 'NGUYEN_LIEU', ?, ?, ?, 'DA_NHAP')");
        $stmt->execute([$importId,$sourceId,$warehouseId,$userId]);

        foreach ($items as $item) {
            $stmt = $this->db->prepare("INSERT INTO chi_tiet_phieu_nhap
                (MaPhieuNhap,MaHang,MaChiTietNguon,MaLo,SoLuong,MaViTri)
                VALUES (?,?,?,?,?,?)");
            $stmt->execute([$importId,$item['maHang'],$item['detailId'],$item['lotId'],
                $item['quantity'],$item['locationId']]);

            $stmt = $this->db->prepare("UPDATE lo_hang SET SoLuongDaNhapKho=SoLuongDaNhapKho+?
                WHERE MaLo=? AND SoLuongDaNhapKho+? <= SoLuongNhap");
            $stmt->execute([$item['quantity'],$item['lotId'],$item['quantity']]);
            if ($stmt->rowCount() !== 1) throw new RuntimeException('Không thể cập nhật lượng đã nhập của lô '.$item['lotId']);

            $stmt = $this->db->prepare("INSERT INTO ton_kho (MaKho,MaHang,SoLuongTon) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE SoLuongTon=SoLuongTon+VALUES(SoLuongTon)");
            $stmt->execute([$warehouseId,$item['maHang'],$item['quantity']]);
            $stmt = $this->db->prepare("INSERT INTO ton_kho_vi_tri (MaKho,MaViTri,MaHang,SoLuongTon)
                VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE SoLuongTon=SoLuongTon+VALUES(SoLuongTon)");
            $stmt->execute([$warehouseId,$item['locationId'],$item['maHang'],$item['quantity']]);
        }

        $stmt = $this->db->prepare("INSERT INTO lich_su_thao_tac
            (MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung) VALUES (?,?,?,?,?)");
        $stmt->execute([$userId,'LAP_PHIEU_NHAP','phieu_nhap_kho',$importId,
            'Nhập nguyên liệu theo lô từ chứng từ '.$sourceId]);
        $this->db->commit();
        return $importId;
    } catch (Throwable $e) {
        if ($this->db->inTransaction()) $this->db->rollBack();
        throw $e;
    }
}

private function saveFinishedOrSourceImport(
    string $sourceId,
    string $warehouseId,
    string $userId,
    array $quantities,
    array $locations
): string {
    if (
        $sourceId === ''
        || $warehouseId === ''
        || empty($quantities)
    ) {
        throw new InvalidArgumentException(
            'Vui lòng chọn chứng từ, kho và nhập số lượng.'
        );
    }

    $this->db->beginTransaction();

    try {
        // 1. Khóa chứng từ nguồn.
        $stmt = $this->db->prepare("
            SELECT MaChungTu, LoaiNhap, TrangThai, KetQuaKiemDinh
            FROM chung_tu_nguon
            WHERE MaChungTu = ?
            FOR UPDATE
        ");
        $stmt->execute([$sourceId]);
        $source = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$source) {
            throw new RuntimeException(
                'Chứng từ nguồn không tồn tại.'
            );
        }

        $type = $source['LoaiNhap'];

        $eligible =
            ($type === 'NGUYEN_LIEU'
                && $source['TrangThai'] === 'DA_DUYET'
                && $source['KetQuaKiemDinh'] === 'DAT')
            ||
            ($type === 'THANH_PHAM'
                && $source['TrangThai'] === 'HOAN_THANH');

        if (!$eligible) {
            throw new RuntimeException(
                'Chứng từ chưa đủ điều kiện nhập kho.'
            );
        }

        // 2. Kiểm tra kho tiếp nhận.
        $stmt = $this->db->prepare("
            SELECT MaKho, SucChua
            FROM kho
            WHERE MaKho = ? AND TrangThai = 'ACTIVE'
            FOR UPDATE
        ");
        $stmt->execute([$warehouseId]);
        $warehouse = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$warehouse) {
            throw new RuntimeException(
                'Kho không tồn tại hoặc đã bị khóa.'
            );
        }

        // 3. Kiểm tra tài khoản.
        $stmt = $this->db->prepare("
            SELECT MaTaiKhoan
            FROM tai_khoan
            WHERE MaTaiKhoan = ? AND TrangThai = 'ACTIVE'
        ");
        $stmt->execute([$userId]);

        if (!$stmt->fetch()) {
            throw new RuntimeException(
                'Tài khoản lập phiếu không hợp lệ.'
            );
        }

        // 4. Đọc và khóa chi tiết chứng từ nguồn.
        $stmt = $this->db->prepare("
            SELECT
                ct.MaChiTiet,
                ct.MaHang,
                ct.SoLuong,
                ct.SoLuongDaNhap,
                h.TenHang,
                h.TrangThai AS TrangThaiHang
            FROM chi_tiet_chung_tu_nguon ct
            INNER JOIN hang_hoa h ON h.MaHang = ct.MaHang
            WHERE ct.MaChungTu = ?
            ORDER BY ct.MaChiTiet
            FOR UPDATE
        ");
        $stmt->execute([$sourceId]);
        $sourceDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $detailMap = [];

        foreach ($sourceDetails as $row) {
            $detailMap[(string)$row['MaChiTiet']] = $row;
        }

        $items = [];
        $totalQuantity = 0.0;

        foreach ($quantities as $detailId => $rawQuantity) {
            $detailId = (string)$detailId;

            // Bỏ qua dòng không nhập số lượng.
            if ($rawQuantity === '' || $rawQuantity === null) {
                continue;
            }

            if (!isset($detailMap[$detailId])) {
                throw new RuntimeException(
                    'Chi tiết hàng hóa không thuộc chứng từ đã chọn.'
                );
            }

            $row = $detailMap[$detailId];

            if ($row['TrangThaiHang'] !== 'ACTIVE') {
                throw new RuntimeException(
                    'Có hàng hóa đã bị khóa.'
                );
            }

            if (
                !is_numeric($rawQuantity)
                || (float)$rawQuantity <= 0
            ) {
                throw new RuntimeException(
                    'Số lượng thực nhận phải lớn hơn 0.'
                );
            }

            $quantity = (float)$rawQuantity;

            $remaining = (float)$row['SoLuong']
                - (float)$row['SoLuongDaNhap'];

            if ($quantity > $remaining) {
                throw new RuntimeException(
                    'Số lượng nhập vượt số lượng còn lại của hàng '
                    . $row['MaHang'] . '.'
                );
            }

            // 5. Kiểm tra vị trí được chọn.
            $locationId = trim(
                (string)($locations[$detailId] ?? '')
            );

            if ($locationId === '') {
                throw new RuntimeException(
                    'Vui lòng chọn vị trí lưu trữ cho hàng '
                    . $row['MaHang'] . '.'
                );
            }

            $stmt = $this->db->prepare("
                SELECT MaViTri, MaKho
                FROM vi_tri_kho
                WHERE MaViTri = ?
                  AND MaKho = ?
                  AND TrangThai = 'ACTIVE'
            ");
            $stmt->execute([
                $locationId,
                $warehouseId
            ]);

            $location = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$location) {
                throw new RuntimeException(
                    'Vị trí lưu trữ không hợp lệ '
                    . 'hoặc không thuộc kho tiếp nhận.'
                );
            }

            $items[] = [
                'detailId' => $detailId,
                'maHang' => $row['MaHang'],
                'quantity' => $quantity,
                'locationId' => $locationId
            ];

            $totalQuantity += $quantity;
        }

        if (empty($items)) {
            throw new RuntimeException(
                'Bạn chưa nhập số lượng thực nhận.'
            );
        }

        // 6. Kiểm tra sức chứa kho.
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(SoLuongTon), 0)
            FROM ton_kho
            WHERE MaKho = ?
        ");
        $stmt->execute([$warehouseId]);
        $currentStock = (float)$stmt->fetchColumn();

        if (
            $currentStock + $totalQuantity
            > (float)$warehouse['SucChua']
        ) {
            throw new RuntimeException(
                'Kho không đủ sức chứa cho số lượng nhập này.'
            );
        }

        // 7. Tạo mã phiếu nhập.
        $importId = 'PN' . date('YmdHis')
            . strtoupper(bin2hex(random_bytes(3)));

        $stmt = $this->db->prepare("
            INSERT INTO phieu_nhap_kho
                (MaPhieuNhap, LoaiNhap, MaChungTu,
                 MaKho, MaNguoiLap, TrangThai)
            VALUES (?, ?, ?, ?, ?, 'DA_NHAP')
        ");
        $stmt->execute([
            $importId,
            $type,
            $sourceId,
            $warehouseId,
            $userId
        ]);

        // 8. Lưu chi tiết, vị trí, lô hàng và tồn kho.
        foreach ($items as $item) {

            // 8.1. Lưu chi tiết phiếu nhập và vị trí.
            $stmt = $this->db->prepare("
                INSERT INTO chi_tiet_phieu_nhap
                    (MaPhieuNhap, MaHang, MaChiTietNguon,
                     SoLuong, MaViTri)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $importId,
                $item['maHang'],
                $item['detailId'],
                $item['quantity'],
                $item['locationId']
            ]);

            // 8.2. Tạo lô hàng.
            $lotId = 'LO' . date('YmdHis')
                . strtoupper(bin2hex(random_bytes(3)));

            $stmt = $this->db->prepare("
                INSERT INTO lo_hang
                    (MaLo, MaHang, MaPhieuNhap,
                     SoLuongNhap, TrangThai)
                VALUES (?, ?, ?, ?, 'DA_NHAP_KHO')
            ");
            $stmt->execute([
                $lotId,
                $item['maHang'],
                $importId,
                $item['quantity']
            ]);

            // 8.3. Cập nhật tồn kho tổng.
            $stmt = $this->db->prepare("
                INSERT INTO ton_kho
                    (MaKho, MaHang, SoLuongTon)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    SoLuongTon = SoLuongTon + VALUES(SoLuongTon)
            ");
            $stmt->execute([
                $warehouseId,
                $item['maHang'],
                $item['quantity']
            ]);

            // 8.4. Cập nhật tồn kho theo vị trí.
            $stmt = $this->db->prepare("
                INSERT INTO ton_kho_vi_tri
                    (MaKho, MaViTri, MaHang, SoLuongTon)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    SoLuongTon = SoLuongTon + VALUES(SoLuongTon)
            ");
            $stmt->execute([
                $warehouseId,
                $item['locationId'],
                $item['maHang'],
                $item['quantity']
            ]);

            // 8.5. Cập nhật số lượng đã nhập của chứng từ.
            $stmt = $this->db->prepare("
                UPDATE chi_tiet_chung_tu_nguon
                SET SoLuongDaNhap = SoLuongDaNhap + ?
                WHERE MaChiTiet = ?
            ");
            $stmt->execute([
                $item['quantity'],
                $item['detailId']
            ]);
        }

        // 9. Ghi nhật ký thao tác.
        $stmt = $this->db->prepare("
            INSERT INTO lich_su_thao_tac
                (MaTaiKhoan, HanhDong, DoiTuong,
                 MaDoiTuong, NoiDung)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $userId,
            'LAP_PHIEU_NHAP',
            'phieu_nhap_kho',
            $importId,
            'Lập phiếu nhập từ chứng từ ' . $sourceId
        ]);

        $this->db->commit();

        return $importId;

    } catch (Throwable $e) {

        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $e;
    }
}
/** Lấy các dòng hàng hóa và vị trí lưu trữ thuộc một phiếu nhập kho. */
public function getImportDetails(string $importId): array
{
    $sql = "
        SELECT
            ctpn.MaHang,
            h.TenHang,
            h.DonViTinh,
            ctpn.SoLuong,
            ctpn.MaChiTietNguon,
            ctpn.MaLo,
            ctpn.MaViTri,
            vk.TenViTri,
            vk.Ke,
            vk.Tang
        FROM chi_tiet_phieu_nhap ctpn
        LEFT JOIN hang_hoa h ON h.MaHang = ctpn.MaHang
        LEFT JOIN vi_tri_kho vk ON vk.MaViTri = ctpn.MaViTri
        WHERE ctpn.MaPhieuNhap = ?
        ORDER BY ctpn.MaHang
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$importId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getFilteredImportHistory(array $filters = []): array
{
    $sql = "
        SELECT
            pn.MaPhieuNhap,
            pn.NgayNhap,
            pn.LoaiNhap,
            pn.MaChungTu,
            pn.MaKho,
            k.TenKho,
            pn.MaNguoiLap,
            pn.TrangThai
        FROM phieu_nhap_kho pn
        LEFT JOIN kho k ON k.MaKho = pn.MaKho
        WHERE 1 = 1
    ";

    $params = [];

    // Tim theo ma phieu, chung tu nguon, ma kho hoac nguoi lap.
    if (!empty($filters['q'])) {
        $sql .= " AND (
            pn.MaPhieuNhap LIKE ?
            OR pn.MaChungTu LIKE ?
            OR pn.MaKho LIKE ?
            OR k.TenKho LIKE ?
            OR pn.MaNguoiLap LIKE ?
        )";

        $keyword = '%' . $filters['q'] . '%';
        array_push($params, $keyword, $keyword, $keyword, $keyword, $keyword);
    }

    if (!empty($filters['type'])) {
        $sql .= " AND pn.LoaiNhap = ?";
        $params[] = $filters['type'];
    }

    if (!empty($filters['status'])) {
        $sql .= " AND pn.TrangThai = ?";
        $params[] = $filters['status'];
    }

    if (!empty($filters['date_from'])) {
        $sql .= " AND pn.NgayNhap >= ?";
        $params[] = $filters['date_from'] . ' 00:00:00';
    }

    if (!empty($filters['date_to'])) {
        $sql .= " AND pn.NgayNhap < DATE_ADD(?, INTERVAL 1 DAY)";
        $params[] = $filters['date_to'];
    }

    $sql .= " ORDER BY pn.NgayNhap DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Lấy danh sách vị trí kho đang hoạt động.
 */
    public function getActiveLocations(): array
    {
        $sql = "
            SELECT
                MaViTri,
                MaKho,
                TenViTri,
                Ke,
                Tang
            FROM vi_tri_kho
            WHERE TrangThai = 'ACTIVE'
            ORDER BY MaKho, TenViTri, Ke, Tang
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
    /**
 * Lấy thông tin phiếu nhập kho theo mã.
 */
    public function getImportById(string $importId): ?array
    {
        $sql = "
            SELECT
                pn.MaPhieuNhap,
                pn.NgayNhap,
                pn.LoaiNhap,
                pn.MaChungTu,
                pn.MaKho,
                k.TenKho,
                pn.MaNguoiLap,
                pn.TrangThai
            FROM phieu_nhap_kho pn
            LEFT JOIN kho k
                ON k.MaKho = pn.MaKho
            WHERE pn.MaPhieuNhap = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$importId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }
    public function getQualifiedMaterialLots(string $sourceId): array
    {
        $sourceId = trim($sourceId);
        if ($sourceId === '') return [];

        $sql = "
            SELECT l.MaLo, l.MaHang, h.TenHang, h.DonViTinh,
                   l.MaPhieuNhap, l.SoLuongNhap, l.SoLuongDaNhapKho,
                   (l.SoLuongNhap - l.SoLuongDaNhapKho) AS SoLuongCon,
                   l.SoLuongDaXuat, l.TrangThai, l.HanSuDung, l.NgayKiemDinh
            FROM lo_hang l
            INNER JOIN hang_hoa h ON h.MaHang = l.MaHang
            INNER JOIN phieu_nhap_kho p ON p.MaPhieuNhap = l.MaPhieuNhap
            INNER JOIN chung_tu_nguon c ON c.MaChungTu = p.MaChungTu
            WHERE p.MaChungTu = ?
              AND c.LoaiNhap = 'NGUYEN_LIEU'
              AND c.TrangThai = 'DA_DUYET'
              AND l.TrangThai = 'DA_KIEM_DINH'
              AND l.SoLuongNhap > l.SoLuongDaNhapKho
            ORDER BY l.NgayKiemDinh ASC, l.MaLo ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$sourceId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
