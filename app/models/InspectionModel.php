<?php

class InspectionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    // Lấy danh sách lô hàng chờ kiểm định
    public function getPendingLots(string $keyword = ''): array
    {
        $sql = "
            SELECT
                l.MaLo,
                l.MaHang,
                h.TenHang,
                h.LoaiHang,
                l.SoLuongNhap,
                l.MaPhieuNhap,
                pn.NgayNhap,
                pn.MaKho,
                k.TenKho,
                l.TrangThai
            FROM lo_hang l
            INNER JOIN hang_hoa h
                ON h.MaHang = l.MaHang
            INNER JOIN phieu_nhap_kho pn
                ON pn.MaPhieuNhap = l.MaPhieuNhap
            INNER JOIN kho k
                ON k.MaKho = pn.MaKho
            WHERE l.TrangThai = 'CHO_KIEM_DINH'
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= "
                AND (
                    l.MaLo LIKE ?
                    OR h.TenHang LIKE ?
                )
            ";

            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        $sql .= " ORDER BY pn.NgayNhap DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getLotDetail(string $maLo): ?array
    {
        $sql = "
            SELECT
                l.MaLo,
                l.MaHang,
                h.TenHang,
                h.LoaiHang,
                h.DonViTinh,
                l.SoLuongNhap,
                l.MaPhieuNhap,
                pn.NgayNhap,
                pn.MaKho,
                k.TenKho,
                l.TrangThai,
                l.HanSuDung, l.ThongSoKiemDinh, l.GhiChuKiemDinh
            FROM lo_hang l
            INNER JOIN hang_hoa h
                ON h.MaHang = l.MaHang
            INNER JOIN phieu_nhap_kho pn
                ON pn.MaPhieuNhap = l.MaPhieuNhap
            LEFT JOIN kho k
                ON k.MaKho = pn.MaKho
            WHERE l.MaLo = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$maLo]);

        $lot = $stmt->fetch(PDO::FETCH_ASSOC);

        return $lot ?: null;
    }
    public function saveInspection(
    string $lotId,
    string $result,
    string $note,
    string $userId,
    string $criteria
): bool {
    $allowedResults = ['DA_KIEM_DINH', 'KHONG_DAT'];

    if (!in_array($result, $allowedResults, true)) {
        return false;
    }

    $db = Database::conn();

    // Kiểm tra lô còn đang chờ kiểm định
    $checkSql = "
        SELECT MaLo
        FROM lo_hang
        WHERE MaLo = ?
          AND TrangThai = 'CHO_KIEM_DINH'
    ";

    $checkStmt = $db->prepare($checkSql);
    $checkStmt->execute([$lotId]);

    if (!$checkStmt->fetch(PDO::FETCH_ASSOC)) {
        return false;
    }

    // Cập nhật kết quả kiểm định
    $sql = "
        UPDATE lo_hang
        SET
            TrangThai = ?,
            NgayKiemDinh = NOW(),
            GhiChuKiemDinh = ?,
            MaNguoiKiemDinh = ?,
            ThongSoKiemDinh = ?
        WHERE MaLo = ?
          AND TrangThai = 'CHO_KIEM_DINH'
    ";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $result,
        $note,
        $userId,
        $criteria,
        $lotId
    ]);
    if ($stmt->rowCount() !== 1) return false;
    Auth::log($userId,'KIEM_DINH_LO','lo_hang',$lotId,$result);
    return true;
}
}