<?php
$h = static fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$fmt = static fn($v) => number_format((float)$v, 2, ',', '.');
$types = [
    'NGUYEN_LIEU' => 'Kho nguyên liệu',
    'THANH_PHAM' => 'Kho thành phẩm',
    'HON_HOP' => 'Kho hỗn hợp',
];
$shown = count($warehouses);
$total = (int)$summary['total'];
$active = (int)$summary['active'];
$locked = (int)$summary['locked'];
$withStock = (int)$summary['withStock'];
$missingOldFields = $isEditing && (empty($form['LoaiKho']) || empty($form['ViTri']));
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/warehouse-admin.css?v=2">
<div class="warehouses-page">
    <div class="warehouse-intro">
        <div>
            <div class="warehouse-eyebrow">DANH MỤC HỆ THỐNG <span>/</span> QUẢN LÝ KHO</div>
            <h1>Quản lý kho hàng</h1>
            <p>Quản lý kho nước suối đóng chai: thêm, cập nhật, kiểm tra và theo dõi trạng thái kho.</p>
        </div>
        <a class="warehouse-primary" href="<?= BASE_URL ?>/warehouses?new=1#warehouse-form">+ Thêm mới kho hàng</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="warehouse-alert warehouse-alert-error" role="alert"><?= $h($error) ?></div>
    <?php endif; ?>

    <div class="warehouse-stats" aria-label="Tổng quan các kho">
        <div class="warehouse-stat"><span class="warehouse-stat-icon" aria-hidden="true">▦</span><div><small>Tổng số kho</small><strong><?= $total ?></strong></div></div>
        <div class="warehouse-stat"><span class="warehouse-stat-icon is-success" aria-hidden="true">✓</span><div><small>Kho hoạt động</small><strong><?= $active ?></strong></div></div>
        <div class="warehouse-stat"><span class="warehouse-stat-icon is-warm" aria-hidden="true">◷</span><div><small>Kho tạm khóa</small><strong><?= $locked ?></strong></div></div>
        <div class="warehouse-stat"><span class="warehouse-stat-icon is-info" aria-hidden="true">▤</span><div><small>Kho có dữ liệu tồn</small><strong><?= $withStock ?></strong></div></div>
    </div>

    <section class="warehouse-box warehouse-list" aria-labelledby="warehouse-list-title">
        <div class="warehouse-box-heading">
            <div>
                <h2 id="warehouse-list-title">Danh sách kho hàng</h2>
                <p><?= $q === '' ? 'Hiện có ' . $total . ' kho trong hệ thống.' : 'Tìm thấy ' . $shown . ' trong tổng số ' . $total . ' kho.' ?> Chọn “Chỉnh sửa” để cập nhật.</p>
            </div>
        </div>
        <form method="get" action="<?= BASE_URL ?>/warehouses" class="warehouse-search" role="search">
            <label class="warehouse-search-field" for="warehouse-search-input">
                <span aria-hidden="true">⌕</span>
                <input id="warehouse-search-input" name="q" type="search" maxlength="100"
                       placeholder="Tìm theo mã, tên hoặc vị trí kho..." value="<?= $h($q) ?>">
            </label>
            <button class="warehouse-secondary" type="submit">Tìm kiếm</button>
            <?php if ($q !== ''): ?><a class="warehouse-clear" href="<?= BASE_URL ?>/warehouses">Xóa lọc</a><?php endif; ?>
        </form>

        <div class="warehouse-table-scroll">
            <table class="warehouse-table">
                <colgroup><col class="wk-col-code"><col class="wk-col-info"><col class="wk-col-capacity"><col class="wk-col-status"><col class="wk-col-stock"><col class="wk-col-actions"></colgroup>
                <thead><tr>
                    <th scope="col">Mã kho</th>
                    <th scope="col">Thông tin kho</th>
                    <th scope="col">Sức chứa</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col">Dòng tồn</th>
                    <th scope="col">Thao tác</th>
                </tr></thead>
                <tbody>
                <?php if (!$warehouses): ?>
                    <tr><td class="warehouse-empty" colspan="6"><strong>Không tìm thấy kho hàng phù hợp</strong><span>Thay đổi từ khóa tìm kiếm hoặc thêm mới kho hàng.</span></td></tr>
                <?php endif; ?>
                <?php foreach ($warehouses as $w): ?>
                    <tr>
                        <td data-label="Mã kho"><strong class="warehouse-code"><?= $h($w['MaKho']) ?></strong></td>
                        <td data-label="Thông tin kho">
                            <strong class="warehouse-name"><?= $h($w['TenKho']) ?></strong>
                            <span class="warehouse-line-meta"><?= $h($types[$w['LoaiKho']] ?? 'Chưa cập nhật loại kho') ?></span>
                            <span class="warehouse-line-meta"><?= !empty($w['ViTri']) ? $h($w['ViTri']) : 'Chưa cập nhật vị trí' ?></span>
                        </td>
                        <td data-label="Sức chứa" class="warehouse-number"><?= $fmt($w['SucChua']) ?></td>
                        <td data-label="Trạng thái"><span class="warehouse-status <?= $w['TrangThai'] === 'ACTIVE' ? 'warehouse-status-active' : 'warehouse-status-locked' ?>"><span aria-hidden="true">●</span><?= $w['TrangThai'] === 'ACTIVE' ? 'Hoạt động' : 'Tạm khóa' ?></span></td>
                        <td data-label="Dòng tồn">
                            <strong><?= (int)$w['SoDongTon'] ?></strong>
                            <?php if ((int)$w['SoDongTon'] > 0): ?><small class="warehouse-secondary-text">Đang có dữ liệu</small><?php endif; ?>
                        </td>
                        <td data-label="Thao tác">
                            <div class="warehouse-actions">
                                <a class="warehouse-mini-btn" href="<?= BASE_URL ?>/warehouses?edit=<?= rawurlencode($w['MaKho']) ?>#warehouse-form">Chỉnh sửa</a>
                                <form method="post" action="<?= BASE_URL ?>/warehouses/delete" class="warehouse-delete-form" data-warehouse-code="<?= $h($w['MaKho']) ?>">
                                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
                                    <input type="hidden" name="MaKho" value="<?= $h($w['MaKho']) ?>">
                                    <button class="warehouse-mini-btn warehouse-mini-danger" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="warehouse-footnote"><span aria-hidden="true">ⓘ</span> Xóa kho cần xác nhận. Kho còn bản ghi tồn kho hoặc dữ liệu nghiệp vụ liên quan sẽ không được xóa.</p>
    </section>

    <?php if ($showForm): ?>
        <section class="warehouse-box warehouse-editor" id="warehouse-form" aria-labelledby="warehouse-form-title">
            <div class="warehouse-box-heading warehouse-editor-heading">
                <div>
                    <h2 id="warehouse-form-title"><?= $isEditing ? 'Chỉnh sửa kho ' . $h($edit['MaKho']) : 'Thêm mới kho hàng' ?></h2>
                    <p><?= $isEditing ? 'Cập nhật thông tin kho, giữ nguyên mã kho để đảm bảo liên kết dữ liệu.' : 'Điền đầy đủ 6 thông tin theo đặc tả Use Case.' ?></p>
                </div>
                <a class="warehouse-close" href="<?= BASE_URL ?>/warehouses" aria-label="Đóng biểu mẫu">×</a>
            </div>
            <?php if ($missingOldFields): ?>
                <div class="warehouse-alert warehouse-alert-info" role="status">Kho này được tạo trước khi bổ sung Loại kho và Vị trí. Hãy chọn đúng loại kho và nhập vị trí thực tế rồi mới lưu cập nhật.</div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="warehouse-alert warehouse-alert-error" role="alert">Thông tin chưa hợp lệ. Hãy kiểm tra các trường được đánh dấu bên dưới.</div>
            <?php endif; ?>
            <form method="post" action="<?= BASE_URL ?>/warehouses/save" class="warehouse-form" novalidate>
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
                <input type="hidden" name="original_id" value="<?= $isEditing ? $h($edit['MaKho']) : '' ?>">
                <div class="warehouse-field">
                    <label for="wk-code">Mã kho <em>*</em></label>
                    <input id="wk-code" name="MaKho" type="text" maxlength="20" required autocomplete="off"
                           value="<?= $h($form['MaKho']) ?>" placeholder="Ví dụ: KHO03" pattern="[A-Za-z0-9_-]{2,20}"
                           <?= $isEditing ? 'readonly' : '' ?> aria-invalid="<?= isset($errors['MaKho']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['MaKho'])): ?><small class="warehouse-field-error"><?= $h($errors['MaKho']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-field">
                    <label for="wk-name">Tên kho <em>*</em></label>
                    <input id="wk-name" name="TenKho" type="text" maxlength="100" required
                           value="<?= $h($form['TenKho']) ?>" placeholder="Ví dụ: Kho nước suối thành phẩm B"
                           aria-invalid="<?= isset($errors['TenKho']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['TenKho'])): ?><small class="warehouse-field-error"><?= $h($errors['TenKho']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-field">
                    <label for="wk-type">Loại kho <em>*</em></label>
                    <select id="wk-type" name="LoaiKho" required aria-invalid="<?= isset($errors['LoaiKho']) ? 'true' : 'false' ?>">
                        <option value="">-- Chọn loại kho --</option>
                        <?php foreach ($types as $code => $label): ?>
                            <option value="<?= $h($code) ?>" <?= ($form['LoaiKho'] ?? '') === $code ? 'selected' : '' ?>><?= $h($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['LoaiKho'])): ?><small class="warehouse-field-error"><?= $h($errors['LoaiKho']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-field">
                    <label for="wk-capacity">Sức chứa <em>*</em></label>
                    <input id="wk-capacity" name="SucChua" type="number" min="0.01" max="999999999999.99" step="0.01" required
                           value="<?= $h($form['SucChua']) ?>" placeholder="Ví dụ: 5000"
                           aria-invalid="<?= isset($errors['SucChua']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['SucChua'])): ?><small class="warehouse-field-error"><?= $h($errors['SucChua']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-field warehouse-field-full">
                    <label for="wk-position">Vị trí kho <em>*</em></label>
                    <input id="wk-position" name="ViTri" type="text" maxlength="255" required
                           value="<?= $h($form['ViTri']) ?>" placeholder="Ví dụ: Khu A, Nhà máy nước suối"
                           aria-invalid="<?= isset($errors['ViTri']) ? 'true' : 'false' ?>">
                    <?php if (isset($errors['ViTri'])): ?><small class="warehouse-field-error"><?= $h($errors['ViTri']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-field warehouse-field-full">
                    <label for="wk-status">Trạng thái <em>*</em></label>
                    <select id="wk-status" name="TrangThai" required aria-invalid="<?= isset($errors['TrangThai']) ? 'true' : 'false' ?>">
                        <option value="ACTIVE" <?= ($form['TrangThai'] ?? '') === 'ACTIVE' ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="LOCKED" <?= ($form['TrangThai'] ?? '') === 'LOCKED' ? 'selected' : '' ?>>Tạm khóa</option>
                    </select>
                    <?php if (isset($errors['TrangThai'])): ?><small class="warehouse-field-error"><?= $h($errors['TrangThai']) ?></small><?php endif; ?>
                </div>
                <div class="warehouse-form-note warehouse-field-full">Các trường có dấu <strong>*</strong> là bắt buộc. Sức chứa là thông số quy ước của kho; không tự cộng các mặt hàng khác đơn vị tính.</div>
                <div class="warehouse-form-buttons warehouse-field-full">
                    <button type="submit" class="warehouse-primary"><?= $isEditing ? 'Lưu cập nhật' : 'Lưu thông tin' ?></button>
                    <a class="warehouse-secondary" href="<?= BASE_URL ?>/warehouses">Hủy</a>
                </div>
            </form>
        </section>
    <?php endif; ?>
</div>
<script>
(function () {
    document.querySelectorAll('.warehouse-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const code = form.getAttribute('data-warehouse-code') || '';
            if (!window.confirm('Xác nhận xóa kho ' + code + '? Dữ liệu đã xóa không thể khôi phục.')) {
                event.preventDefault();
            }
        });
    });
})();
</script>
