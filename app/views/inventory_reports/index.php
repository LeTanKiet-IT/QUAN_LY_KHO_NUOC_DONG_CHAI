<?php
$h = static fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$pageUrl = static function (int $number) use ($flt): string {
    return BASE_URL . '/inventory-report?' . http_build_query($flt + ['page' => $number]);
};
$exportUrl = BASE_URL . '/reports?' . http_build_query([
    'type' => 'TON_KHO',
    'warehouse' => $flt['warehouse'],
    'from' => $flt['from'],
    'to' => $flt['to'],
    'preview' => 1,
]);
?>
<div class="page-heading">
    <div>
        <h1>Xem báo cáo tồn kho</h1>
        <p>Tồn hiện tại theo kho và mặt hàng, kèm tổng nhập/xuất trong kỳ được chọn.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="flash error" role="alert"><?= $h($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-title">Điều kiện báo cáo</div>
    <form class="filters" method="get" action="<?= BASE_URL ?>/inventory-report">
        <div class="field">
            <label for="warehouse">Kho</label>
            <select class="select" id="warehouse" name="warehouse">
                <option value="">Tất cả kho</option>
                <?php foreach ($warehouses as $warehouse): ?>
                    <option value="<?= $h($warehouse['MaKho']) ?>" <?= $flt['warehouse'] === $warehouse['MaKho'] ? 'selected' : '' ?>>
                        <?= $h($warehouse['TenKho']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="from">Từ ngày</label>
            <input class="input" id="from" type="date" name="from" value="<?= $h($flt['from']) ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="field">
            <label for="to">Đến ngày</label>
            <input class="input" id="to" type="date" name="to" value="<?= $h($flt['to']) ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <button class="btn btn-primary" type="submit">Xem báo cáo</button>
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <a class="btn btn-light" href="<?= BASE_URL ?>/inventory-report">Đặt lại</a>
        </div>
    </form>
    <p class="hint">Kỳ báo cáo tối đa <?= ReportModel::MAX_DAYS ?> ngày. “Tồn hiện tại” là số tồn tại thời điểm xem; nhập và xuất trong kỳ được tính theo phiếu kho.</p>
</section>

<?php if (!$error): ?>
<section class="panel">
    <div class="panel-title">
        <div>
            Kết quả: <?= count($rows) ?> dòng
            <span class="hint">· Trang <?= $page ?> / <?= $pageCount ?></span>
        </div>
        <?php if ($canExport): ?>
            <a class="btn btn-light" href="<?= $h($exportUrl) ?>">Xuất Excel / PDF</a>
        <?php endif; ?>
    </div>
    <?php if (!$rows): ?>
        <p>Không có dữ liệu tồn kho phù hợp với bộ lọc.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <?php foreach ($columns as $column): ?>
                        <th <?= ($column['align'] ?? '') === 'R' ? 'style="text-align:right"' : '' ?>><?= $h($column['label']) ?></th>
                    <?php endforeach; ?>
                </tr></thead>
                <tbody>
                <?php foreach ($pageRows as $row): ?>
                    <tr>
                        <?php foreach ($columns as $column): ?>
                            <td <?= ($column['align'] ?? '') === 'R' ? 'style="text-align:right"' : '' ?>><?= $h(ReportModel::display($column, $row)) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pageCount > 1): ?>
            <div class="form-actions" style="justify-content:space-between;align-items:center">
                <span class="hint">Hiển thị tối đa 100 dòng mỗi trang.</span>
                <span>
                    <?php if ($page > 1): ?><a class="btn btn-light btn-sm" href="<?= $h($pageUrl($page - 1)) ?>">‹ Trước</a><?php endif; ?>
                    <?php if ($page < $pageCount): ?><a class="btn btn-light btn-sm" href="<?= $h($pageUrl($page + 1)) ?>">Sau ›</a><?php endif; ?>
                </span>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php endif; ?>
