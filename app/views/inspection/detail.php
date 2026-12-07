
<?php
$e = static fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');

$isWaiting = ($lot['TrangThai'] ?? '') === 'CHO_KIEM_DINH';
?>

<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<style>
    .inspection-detail {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px 30px;
        color: #1e293b;
    }

    .inspection-header {
        margin-bottom: 24px;
    }

    .inspection-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #1e293b;
    }

    .inspection-header p {
        color: #64748b;
        margin: 0;
    }

    .inspection-card {
        background: #fff;
        border: 1px solid #dbe5f1;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .inspection-card-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .lot-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 30px;
    }

    .lot-info-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .lot-info-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .lot-info-value {
        font-size: 15px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-block;
        width: fit-content;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        background: #fff7ed;
        color: #c2410c;
    }

    .status-badge.success {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .inspection-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
        color: #1e293b;
        outline: none;
    }

    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    textarea.form-control {
        min-height: 130px;
        resize: vertical;
    }

    .form-hint {
        color: #64748b;
        font-size: 12px;
    }

    .inspection-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-primary {
        color: #fff;
        background: #2563eb;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-secondary {
        color: #334155;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    .alert-info {
        padding: 14px 16px;
        border-radius: 8px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .inspection-detail {
            padding: 16px;
        }

        .lot-info-grid {
            grid-template-columns: 1fr;
        }

        .inspection-card {
            padding: 18px;
        }
    }
</style>

<div class="inspection-detail">

    <div class="inspection-header">
        <h2>Chi tiết lô hàng kiểm định</h2>
        <p>Xem thông tin lô hàng và thực hiện kiểm định chất lượng.</p>
    </div>

    <!-- THÔNG TIN LÔ HÀNG -->
    <div class="inspection-card">

        <div class="inspection-card-title">
            Thông tin lô hàng
        </div>

        <div class="lot-info-grid">

            <div class="lot-info-item">
                <span class="lot-info-label">Mã lô</span>
                <span class="lot-info-value"><?= $e($lot['MaLo'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Mã mặt hàng</span>
                <span class="lot-info-value"><?= $e($lot['MaHang'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Tên mặt hàng</span>
                <span class="lot-info-value"><?= $e($lot['TenHang'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Loại hàng</span>
                <span class="lot-info-value"><?= $e($lot['LoaiHang'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Số lượng lô</span>
                <span class="lot-info-value">
                    <?= $e($lot['SoLuongNhap'] ?? 0) ?>
                    <?= $e($lot['DonViTinh'] ?? '') ?>
                </span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Mã phiếu nhập</span>
                <span class="lot-info-value"><?= $e($lot['MaPhieuNhap'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Ngày nhập</span>
                <span class="lot-info-value"><?= $e($lot['NgayNhap'] ?? '') ?></span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Kho lưu trữ</span>
                <span class="lot-info-value">
                    <?= $e($lot['TenKho'] ?? 'Chưa xác định') ?>
                </span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Hạn sử dụng</span>
                <span class="lot-info-value">
                    <?= $e($lot['HanSuDung'] ?? 'Chưa xác định') ?>
                </span>
            </div>

            <div class="lot-info-item">
                <span class="lot-info-label">Trạng thái hiện tại</span>

                <?php
                $status = $lot['TrangThai'] ?? '';
                $statusClass = '';

                if ($status === 'DA_KIEM_DINH') {
                    $statusClass = 'success';
                } elseif ($status === 'KHONG_DAT') {
                    $statusClass = 'danger';
                }
                ?>

                <span class="status-badge <?= $e($statusClass) ?>">
                    <?= $e($status === 'CHO_KIEM_DINH' ? 'Chờ kiểm định' : $status) ?>
                </span>
            </div>

            <?php if (!empty($lot['NgayKiemDinh'])): ?>
                <div class="lot-info-item">
                    <span class="lot-info-label">Ngày kiểm định</span>
                    <span class="lot-info-value"><?= $e($lot['NgayKiemDinh']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($lot['MaNguoiKiemDinh'])): ?>
                <div class="lot-info-item">
                    <span class="lot-info-label">Người kiểm định</span>
                    <span class="lot-info-value"><?= $e($lot['MaNguoiKiemDinh']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($lot['GhiChuKiemDinh'])): ?>
                <div class="lot-info-item">
                    <span class="lot-info-label">Ghi chú kiểm định</span>
                    <span class="lot-info-value"><?= nl2br($e($lot['GhiChuKiemDinh'])) ?></span>
                </div>
            <?php endif; ?>

        </div>
    </div>

<!-- KHU VỰC KIỂM ĐỊNH -->
<?php if ($mode === 'entry' && $isWaiting): ?>

    <div class="inspection-card">

        <div class="inspection-card-title">
            Thực hiện kiểm định
        </div>

        <div class="alert-info">
            Vui lòng kiểm tra chất lượng lô hàng trước khi xác nhận kết quả.
        </div>

        <form
            method="POST"
            action="<?= BASE_URL ?>/inspection/save"
            class="inspection-form"
        >

            <input
                type="hidden"
                name="MaLo"
                value="<?= $e($lot['MaLo'] ?? '') ?>"
            >

            <input type="hidden" name="csrf" value="<?= $e(Auth::csrf('inspection')) ?>">
            <div class="form-group">
                <label for="ThongSoKiemDinh">Tiêu chí và thông số kiểm định *</label>
                <textarea name="ThongSoKiemDinh" id="ThongSoKiemDinh" class="form-control" required maxlength="4000" placeholder="Ghi từng tiêu chí, giá trị đo, đơn vị và kết quả; không tự đặt ngưỡng nếu chưa có tiêu chuẩn."></textarea>
            </div>
            <div class="form-group">
                <label for="KetQua">Kết quả kiểm định <span style="color:red">*</span></label>

                <select
                    name="KetQua"
                    id="KetQua"
                    class="form-control"
                    required
                >
                    <option value="">-- Chọn kết quả kiểm định --</option>
                    <option value="DA_KIEM_DINH">Đạt</option>
                    <option value="KHONG_DAT">Không đạt</option>
                </select>

                <span class="form-hint">
                    Lô hàng chỉ được nhập kho khi kết quả kiểm định đạt.
                </span>
            </div>

            <div class="form-group">
                <label for="GhiChu">Ghi chú kiểm định</label>

                <textarea
                    name="GhiChu"
                    id="GhiChu"
                    class="form-control"
                    placeholder="Nhập nhận xét, tình trạng chất lượng hoặc lý do không đạt..."
                ></textarea>
            </div>

            <div class="inspection-actions">
                <button type="submit" class="btn btn-primary">
                    Xác nhận kết quả
                </button>

                <a
                    href="<?= BASE_URL ?>/inspection?mode=entry"
                    class="btn btn-secondary"
                >
                    Quay lại danh sách
                </a>
            </div>

        </form>

    </div>

<?php elseif (!$isWaiting): ?>

    <div class="inspection-card">
        <div class="alert-info">
            Lô hàng này đã được kiểm định hoặc không còn ở trạng thái chờ kiểm định.
        </div>

        <a
            href="<?= BASE_URL ?>/inspection"
            class="btn btn-secondary"
        >
            Quay lại danh sách
        </a>
    </div>

<?php endif; ?>

</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
