<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$whName = 'Tất cả kho';
foreach ($warehouses as $w) { if ($w['MaKho'] === $flt['warehouse']) { $whName = $w['TenKho']; } }
$period = ($flt['from'] && $flt['to']) ? date('d/m/Y', strtotime($flt['from'])) . ' - ' . date('d/m/Y', strtotime($flt['to'])) : '';
$typeLabel = ReportModel::TYPES[$flt['type']] ?? '';
?>
<style>
    .modal-bg{position:fixed;inset:0;background:rgba(24,47,81,.45);display:none;align-items:center;justify-content:center;z-index:50;padding:16px}
    .modal-bg.open{display:flex}
    .modal-box{background:#fff;border-radius:14px;max-width:520px;width:100%;max-height:88vh;overflow:auto;padding:22px;box-shadow:0 20px 60px rgba(0,0,0,.25)}
    .modal-box h2{margin:0 0 4px;font-size:18px}
    .sum-grid{display:grid;grid-template-columns:130px 1fr;gap:6px 12px;margin:14px 0}
    .sum-grid dt{color:var(--muted)} .sum-grid dd{margin:0;font-weight:600}
    .fmt-row{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
    .fmt-row label{display:inline-flex;gap:6px;align-items:center;font-weight:600;cursor:pointer}
    .download-box{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
</style>

<div class="page-heading">
    <div>
        <h1>Xuất file báo cáo</h1>
        <p>Chọn loại báo cáo, kho và kỳ báo cáo, xem trước dữ liệu rồi xuất ra tệp Excel hoặc PDF.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="flash error"><?= $h($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-title">1. Chọn điều kiện báo cáo</div>
    <form class="filters" method="get" action="<?= BASE_URL ?>/reports">
        <div class="field">
            <label for="type">Loại báo cáo</label>
            <select class="select" id="type" name="type">
                <?php foreach (ReportModel::TYPES as $k => $label): ?>
                    <option value="<?= $h($k) ?>" <?= $flt['type'] === $k ? 'selected' : '' ?>><?= $h($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="warehouse">Kho</label>
            <select class="select" id="warehouse" name="warehouse">
                <option value="">Tất cả kho</option>
                <?php foreach ($warehouses as $w): ?>
                    <option value="<?= $h($w['MaKho']) ?>" <?= $flt['warehouse'] === $w['MaKho'] ? 'selected' : '' ?>><?= $h($w['TenKho']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="from">Từ ngày</label>
            <input class="input" id="from" type="date" name="from" value="<?= $h($flt['from']) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <div class="field">
            <label for="to">Đến ngày</label>
            <input class="input" id="to" type="date" name="to" value="<?= $h($flt['to']) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <button class="btn btn-primary" type="submit" name="preview" value="1">Xem trước</button>
        </div>
    </form>
    <p class="hint" style="margin:12px 0 0">Báo cáo tồn kho hiển thị số lượng tồn tại thời điểm xuất cùng tổng nhập, tổng xuất trong kỳ. Kỳ báo cáo tối đa <?= ReportModel::MAX_DAYS ?> ngày.</p>
</section>

<?php if ($done): ?>
<section class="panel">
    <div class="download-box">
        <div>
            <b>Tệp báo cáo đã sẵn sàng</b><br>
            <small><?= $h($done['TenTep']) ?> · <?= (int)$done['SoDong'] ?> dòng · xuất lúc <?= $h(date('d/m/Y H:i', strtotime($done['ThoiGian']))) ?></small>
        </div>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/reports/download?id=<?= urlencode($done['MaXuat']) ?>">⭳ Tải xuống</a>
    </div>
</section>
<?php endif; ?>

<?php if ($preview !== null): ?>
<section class="panel">
    <div class="panel-title">2. Xem trước: <?= $h($typeLabel) ?> · <?= $h($whName) ?> · <?= $h($period) ?></div>
    <?php if ($preview['total'] === 0): ?>
        <p>Không có dữ liệu phù hợp với điều kiện báo cáo. Hãy thay đổi bộ lọc rồi chọn “Xem trước” lại.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <?php foreach ($preview['columns'] as $c): ?>
                            <th <?= ($c['align'] ?? '') === 'R' ? 'style="text-align:right"' : '' ?>><?= $h($c['label']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($preview['rows'] as $r): ?>
                    <tr>
                        <?php foreach ($preview['columns'] as $c): ?>
                            <td <?= ($c['align'] ?? '') === 'R' ? 'style="text-align:right"' : '' ?>><?= $h(ReportModel::display($c, $r)) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="hint">
            Tổng <?= (int)$preview['total'] ?> dòng.
            <?php if ($preview['total'] > count($preview['rows'])): ?>Đang hiển thị <?= count($preview['rows']) ?> dòng đầu; tệp xuất sẽ có đầy đủ dữ liệu.<?php endif; ?>
        </p>

        <form id="export-form" method="post" action="<?= BASE_URL ?>/reports/export">
            <input type="hidden" name="type" value="<?= $h($flt['type']) ?>">
            <input type="hidden" name="warehouse" value="<?= $h($flt['warehouse']) ?>">
            <input type="hidden" name="from" value="<?= $h($flt['from']) ?>">
            <input type="hidden" name="to" value="<?= $h($flt['to']) ?>">
            <div class="panel-title" style="margin-top:18px">3. Chọn định dạng và xuất file</div>
            <div class="fmt-row">
                <?php foreach (ReportModel::FORMATS as $k => $label): ?>
                    <label><input type="radio" name="format" value="<?= $h($k) ?>" <?= $k === 'EXCEL' ? 'checked' : '' ?>> <?= $h($label) ?></label>
                <?php endforeach; ?>
                <button class="btn btn-primary" type="button" id="btn-export">Xuất file</button>
            </div>
        </form>

        <div class="modal-bg" id="export-modal" role="dialog" aria-modal="true" aria-labelledby="export-title">
            <div class="modal-box">
                <h2 id="export-title">Xác nhận xuất báo cáo</h2>
                <dl class="sum-grid">
                    <dt>Loại báo cáo</dt><dd><?= $h($typeLabel) ?></dd>
                    <dt>Kho</dt><dd><?= $h($whName) ?></dd>
                    <dt>Kỳ báo cáo</dt><dd><?= $h($period) ?></dd>
                    <dt>Số dòng</dt><dd><?= (int)$preview['total'] ?></dd>
                    <dt>Định dạng</dt><dd id="export-fmt"></dd>
                </dl>
                <div class="form-actions">
                    <button class="btn btn-light" type="button" id="btn-cancel">Hủy</button>
                    <button class="btn btn-primary" type="button" id="btn-confirm">Xác nhận xuất</button>
                </div>
            </div>
        </div>
        <script>
        (function () {
            var form = document.getElementById('export-form'), modal = document.getElementById('export-modal');
            function close() { modal.classList.remove('open'); }
            document.getElementById('btn-export').addEventListener('click', function () {
                var r = form.querySelector('input[name=format]:checked');
                document.getElementById('export-fmt').textContent = r ? r.parentNode.textContent.trim() : '';
                modal.classList.add('open');
            });
            document.getElementById('btn-cancel').addEventListener('click', close);
            modal.addEventListener('click', function (e) { if (e.target === modal) { close(); } });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { close(); } });
            document.getElementById('btn-confirm').addEventListener('click', function () { this.disabled = true; form.submit(); });
        })();
        </script>
    <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($history): ?>
<section class="panel">
    <div class="panel-title">Lịch sử xuất báo cáo gần đây</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Thời điểm</th><th>Báo cáo</th><th>Kho</th><th>Kỳ báo cáo</th><th>Định dạng</th><th>Số dòng</th><th>Người xuất</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($history as $r): ?>
                <tr>
                    <td><?= $h(date('d/m/Y H:i', strtotime($r['ThoiGian']))) ?></td>
                    <td><?= $h(ReportModel::TYPES[$r['LoaiBaoCao']] ?? $r['LoaiBaoCao']) ?></td>
                    <td><?= $h($r['TenKho'] ?? 'Tất cả kho') ?></td>
                    <td><?= $h(date('d/m/Y', strtotime($r['TuNgay']))) ?> - <?= $h(date('d/m/Y', strtotime($r['DenNgay']))) ?></td>
                    <td><?= $r['DinhDang'] === 'EXCEL' ? 'Excel' : 'PDF' ?></td>
                    <td><?= (int)$r['SoDong'] ?></td>
                    <td><?= $h($r['NguoiXuat']) ?></td>
                    <td class="actions"><a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/reports/download?id=<?= urlencode($r['MaXuat']) ?>">Tải lại</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>
