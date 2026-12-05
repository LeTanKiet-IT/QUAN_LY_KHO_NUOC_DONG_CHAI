<?php
/** Xung đột khi phê duyệt: kế hoạch không còn chờ phê duyệt hoặc không đủ điều kiện. */
class ApprovalConflict extends RuntimeException {}

/** FR08 - Phê duyệt kế hoạch nguyên liệu (Ban giám đốc). */
class ApprovalModel
{
    /** Quyết định => [trạng thái mới, hành động ghi lịch sử, phải nhập nội dung?] */
    public const DECISIONS = [
        'approve' => ['DA_PHE_DUYET', 'PHE_DUYET_KE_HOACH', false],
        'revise'  => ['CHO_CHINH_SUA', 'YEU_CAU_CHINH_SUA_KE_HOACH', true],
        'reject'  => ['TU_CHOI', 'TU_CHOI_KE_HOACH', true],
    ];

    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    /** Kế hoạch đang chờ phê duyệt, cũ nhất lên trước. */
    public function pending(): array
    {
        return $this->db->query("SELECT k.MaKeHoach, k.NgayLap, k.MaKHSX, k.ThoiGianSuDung, t.HoTen AS NguoiLap, s.TenKeHoach AS TenKHSX,
                (SELECT COUNT(*) FROM chi_tiet_ke_hoach d WHERE d.MaKeHoach=k.MaKeHoach) AS SoDong
            FROM ke_hoach_nguyen_lieu k
            JOIN tai_khoan t ON t.MaTaiKhoan=k.MaNguoiLap
            LEFT JOIN ke_hoach_san_xuat s ON s.MaKHSX=k.MaKHSX
            WHERE k.TrangThai='CHO_PHE_DUYET' ORDER BY k.NgayLap, k.MaKeHoach")->fetchAll();
    }

    /** Các quyết định xử lý gần đây (không gồm kế hoạch đã được gửi duyệt lại). */
    public function recent(int $limit = 10): array
    {
        $limit = max(1, $limit);
        return $this->db->query("SELECT k.MaKeHoach, k.TrangThai, k.LyDo, k.NgayXuLy, k.MaKHSX, u.HoTen AS NguoiXuLy
            FROM ke_hoach_nguyen_lieu k
            LEFT JOIN tai_khoan u ON u.MaTaiKhoan=k.MaNguoiXuLy
            WHERE k.MaNguoiXuLy IS NOT NULL AND k.TrangThai IN ('DA_PHE_DUYET','CHO_CHINH_SUA','TU_CHOI')
            ORDER BY k.NgayXuLy DESC LIMIT $limit")->fetchAll();
    }

    /** Thông tin người xử lý cuối cùng của kế hoạch (dùng cho trang chi tiết). */
    public function processor(string $planId): ?array
    {
        $s = $this->db->prepare('SELECT k.NgayXuLy, u.HoTen AS NguoiXuLy FROM ke_hoach_nguyen_lieu k
            LEFT JOIN tai_khoan u ON u.MaTaiKhoan=k.MaNguoiXuLy WHERE k.MaKeHoach=? AND k.MaNguoiXuLy IS NOT NULL');
        $s->execute([$planId]);
        return $s->fetch() ?: null;
    }

    /**
     * Điều kiện được phê duyệt: kế hoạch sản xuất căn cứ còn hiệu lực (Đã duyệt) và kế hoạch có ít nhất một dòng nguyên liệu.
     * Yêu cầu chỉnh sửa hoặc từ chối không cần điều kiện này.
     */
    public static function canApprove(?array $source, int $lineCount): bool
    {
        return $source !== null && $source['TrangThai'] === 'DA_DUYET' && $lineCount > 0;
    }

    /**
     * Ghi quyết định trong một giao dịch: khóa dòng, kiểm tra còn "Chờ phê duyệt", cập nhật trạng thái,
     * người xử lý, thời điểm xử lý, nội dung và ghi lịch sử thao tác. Lỗi bất kỳ thì hoàn tác toàn bộ.
     * @throws ApprovalConflict khi kế hoạch đã được người khác xử lý hoặc không đủ điều kiện
     */
    public function decide(string $planId, string $decision, string $reason, string $userId): void
    {
        [$status, $action] = self::DECISIONS[$decision];
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare("SELECT k.TrangThai, k.MaKHSX, s.TrangThai AS KHSXTrangThai,
                    (SELECT COUNT(*) FROM chi_tiet_ke_hoach d WHERE d.MaKeHoach=k.MaKeHoach) AS SoDong
                FROM ke_hoach_nguyen_lieu k LEFT JOIN ke_hoach_san_xuat s ON s.MaKHSX=k.MaKHSX
                WHERE k.MaKeHoach=? FOR UPDATE");
            $s->execute([$planId]);
            $row = $s->fetch();
            if (!$row || $row['TrangThai'] !== 'CHO_PHE_DUYET') {
                throw new ApprovalConflict('Kế hoạch không còn ở trạng thái chờ phê duyệt.');
            }
            if ($decision === 'approve') {
                $source = $row['KHSXTrangThai'] !== null ? ['TrangThai' => $row['KHSXTrangThai']] : null;
                if (!self::canApprove($source, (int)$row['SoDong'])) {
                    throw new ApprovalConflict('Kế hoạch không đủ điều kiện phê duyệt.');
                }
            }
            $u = $this->db->prepare('UPDATE ke_hoach_nguyen_lieu SET TrangThai=?, LyDo=?, MaNguoiXuLy=?, NgayXuLy=NOW(), MaNguoiCapNhat=?, NgayCapNhat=NOW()
                WHERE MaKeHoach=? AND TrangThai=\'CHO_PHE_DUYET\'');
            $u->execute([$status, $reason !== '' ? $reason : null, $userId, $userId, $planId]);
            if ($u->rowCount() !== 1) { throw new ApprovalConflict('Kế hoạch đã được xử lý.'); }

            $note = 'Chuyển trạng thái CHO_PHE_DUYET -> ' . $status . ($reason !== '' ? '; nội dung: ' . $reason : '');
            $this->db->prepare('INSERT INTO lich_su_thao_tac(MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung) VALUES(?,?,?,?,?)')
                ->execute([$userId, $action, 'ke_hoach_nguyen_lieu', $planId, $note]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }
}
