<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$isEdit = $order !== null;
$minDate = $isEdit ? date('Y-m-d', strtotime($order['NgayDat'])) : date('Y-m-d');
$date = $order['NgayDuKienNhan'] ?? '';
$note = $order['GhiChu'] ?? '';
$supplierSel = $order['MaNCC'] ?? '';
$planSel = $order['MaKeHoach'] ?? '';
$picked = [];
foreach ($items as $it) { $picked[$it['MaHang']] = ['qty' => (float)$it['SoLuongDat'], 'note' => $it['GhiChu'] ?? '']; }
?>
<style>
    .order-table input[type=number]{width:130px;text-align:right}
    .order-table input[type=text]{width:100%;min-width:120px}
    .order-table tr.off td{color:#9aa6b8}
    .modal-bg{position:fixed;inset:0;background:rgba(24,47,81,.45);display:none;align-items:center;justify-content:center;z-index:50;padding:16px}
    .modal-bg.open{display:flex}
    .modal-box{background:#fff;border-radius:14px;max-width:680px;width:100%;max-height:88vh;overflow:auto;padding:22px;box-shadow:0 20px 60px rgba(0,0,0,.25)}
    .modal-box h2{margin:0 0 4px;font-size:18px}
    .sum-grid{display:grid;grid-template-columns:170px 1fr;gap:6px 12px;margin:14px 0}
    .sum-grid dt{color:var(--muted)} .sum-grid dd{margin:0;font-weight:600}
</style>

<div class="page-heading">
    <div>
        <h1><?= $isEdit ? 'Sửa đơn đặt hàng ' . $h($order['MaDonHang']) : 'Tạo đơn đặt hàng' ?></h1>
        <p>Chọn kế hoạch nguyên liệu đã phê duyệt và nhà cung cấp, sau đó nhập số lượng đặt cho từng dòng. Đơn mới có trạng thái “Chờ gửi”.</p>
    </div>
    <a class="btn btn-light" href="<?= BASE_URL ?>/orders">‹ Danh sách</a>
</div>

<form id="order-form" method="post" action="<?= BASE_URL ?>/orders/save" novalidate>
    <input type="hidden" name="id" value="<?= $isEdit ? $h($order['MaDonHang']) : '' ?>">

    <section class="panel">
        <div class="panel-title">1. Kế hoạch nguồn và nhà cung cấp</div>
        <div class="form-grid">
            <div class="field span2">
                <label for="plan">Kế hoạch nguyên liệu đã phê duyệt<?= $isEdit ? '' : ' *' ?></label>
                <?php if ($isEdit): ?>
                    <input type="hidden" id="plan" name="plan" value="<?= $h($planSel) ?>">
                    <div><b><?= $h($planSel) ?></b></div>
                    <p class="hint">Kế hoạch nguồn được giữ nguyên khi sửa đơn.</p>
                <?php else: ?>
                    <select class="select" id="plan" name="plan" required>
                        <option value="">-- Chọn kế hoạch nguyên liệu --</option>
                        <?php foreach ($plans as $p): ?>
                            <option value="<?= $h($p['MaKeHoach']) ?>">
                                <?= $h($p['MaKeHoach'] . ($p['MaKHSX'] ? ' · ' . $p['MaKHSX'] : '') . ' · dùng đến ' . date('d/m/Y', strtotime($p['ThoiGianSuDung'])) . ' · còn ' . $p['SoDongConLai'] . ' dòng chưa đặt hết') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
            <div class="field span2">
                <label for="supplier">Nhà cung cấp *</label>
                <select class="select" id="supplier" name="supplier" required>
                    <option value="">-- Chọn nhà cung cấp --</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $h($s['MaNCC']) ?>" <?= $s['MaNCC'] === $supplierSel ? 'selected' : '' ?>><?= $h($s['TenNCC']) ?> (<?= $h($s['MaNCC']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-title">2. Nguyên liệu cần đặt</div>
        <div id="lines-msg" class="hint">Chọn kế hoạch nguyên liệu để xem danh sách nguyên liệu.</div>
        <div class="table-wrap" id="lines-wrap" style="display:none">
            <table class="order-table">
                <thead>
                    <tr>
                        <th style="width:40px"></th><th>Nguyên liệu</th><th>ĐVT</th>
                        <th style="text-align:right">Được duyệt</th><th style="text-align:right">Đã đặt</th>
                        <th style="text-align:right">Còn được đặt</th><th style="text-align:right">Số lượng đặt</th><th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody id="lines-body"></tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-title">3. Thông tin giao hàng</div>
        <div class="form-grid">
            <div class="field">
                <label for="date">Ngày dự kiến nhận hàng *</label>
                <input class="input" type="date" id="date" name="date" required min="<?= $h($minDate) ?>" value="<?= $h($date) ?>">
            </div>
            <div class="field span2">
                <label for="note">Ghi chú</label>
                <textarea class="textarea" id="note" name="note" maxlength="500" rows="2"><?= $h($note) ?></textarea>
            </div>
        </div>
        <div id="form-error" class="flash error" style="display:none;margin-top:12px"></div>
        <div class="form-actions">
            <a class="btn btn-light" href="<?= BASE_URL ?>/orders">Hủy</a>
            <button class="btn btn-primary" type="button" id="btn-review">Lưu</button>
        </div>
    </section>
</form>

<!-- Hộp thoại xác nhận trước khi lưu -->
<div class="modal-bg" id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div class="modal-box">
        <h2 id="confirm-title"><?= $isEdit ? 'Xác nhận lưu thay đổi' : 'Xác nhận lưu đơn đặt hàng' ?></h2>
        <p class="hint">Vui lòng kiểm tra lại thông tin trước khi lưu.</p>
        <dl class="sum-grid">
            <dt>Kế hoạch nguồn</dt><dd id="s-plan"></dd>
            <dt>Nhà cung cấp</dt><dd id="s-supplier"></dd>
            <dt>Ngày dự kiến nhận</dt><dd id="s-date"></dd>
            <dt>Trạng thái</dt><dd>Chờ gửi</dd>
        </dl>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nguyên liệu</th><th>ĐVT</th><th style="text-align:right">Số lượng đặt</th></tr></thead>
                <tbody id="s-lines"></tbody>
            </table>
        </div>
        <div class="form-actions">
            <button class="btn btn-light" type="button" id="btn-back">Quay lại chỉnh sửa</button>
            <button class="btn btn-primary" type="button" id="btn-confirm">Xác nhận lưu</button>
        </div>
    </div>
</div>

<script>
(function () {
    var BASE = <?= json_encode(BASE_URL) ?>;
    var IS_EDIT = <?= $isEdit ? 'true' : 'false' ?>;
    var picked = <?= json_encode($picked ?: new stdClass(), JSON_UNESCAPED_UNICODE) ?>;
    var initial = <?= json_encode($planLines, JSON_UNESCAPED_UNICODE) ?>;

    var form = document.getElementById('order-form');
    var planEl = document.getElementById('plan');
    var body = document.getElementById('lines-body');
    var wrap = document.getElementById('lines-wrap');
    var msg = document.getElementById('lines-msg');
    var errBox = document.getElementById('form-error');
    var lines = {};

    function fmt(n) { return Number(n).toLocaleString('vi-VN', {maximumFractionDigits: 2}); }
    function el(tag, attrs, text) {
        var e = document.createElement(tag);
        for (var k in (attrs || {})) { e.setAttribute(k, attrs[k]); }
        if (text !== undefined) { e.textContent = text; }
        return e;
    }
    function td(child, align) {
        var c = el('td'); if (align) { c.style.textAlign = align; }
        if (typeof child === 'string') { c.textContent = child; } else if (child) { c.appendChild(child); }
        return c;
    }
    function showError(t) { errBox.textContent = t; errBox.style.display = t ? 'block' : 'none'; if (t) { errBox.scrollIntoView({block: 'center'}); } }

    function render(list) {
        body.innerHTML = ''; lines = {};
        list.forEach(function (l) {
            lines[l.MaHang] = l;
            var p = picked[l.MaHang];
            var full = l.ConLai <= 0 && !p;
            var tr = el('tr'); if (full) { tr.className = 'off'; }

            var cb = el('input', {type: 'checkbox', name: 'sel[' + l.MaHang + ']', value: '1'});
            if (p) { cb.checked = true; } if (full) { cb.disabled = true; }
            var qty = el('input', {type: 'number', name: 'qty[' + l.MaHang + ']', min: '0.01', step: '0.01', max: String(l.ConLai), 'aria-label': 'Số lượng đặt ' + l.MaHang, class: 'input'});
            qty.value = p ? p.qty : ''; qty.disabled = !cb.checked;
            var nt = el('input', {type: 'text', name: 'line_note[' + l.MaHang + ']', maxlength: '300', class: 'input', 'aria-label': 'Ghi chú ' + l.MaHang});
            nt.value = p ? (p.note || '') : ''; nt.disabled = !cb.checked;

            cb.addEventListener('change', function () {
                qty.disabled = nt.disabled = !cb.checked;
                if (cb.checked && !qty.value) { qty.value = l.ConLai; }
            });

            tr.appendChild(td(cb));
            var name = el('td'); name.appendChild(el('b', {}, l.MaHang)); name.appendChild(document.createTextNode(' - ' + l.TenHang));
            tr.appendChild(name);
            tr.appendChild(td(l.DonViTinh));
            tr.appendChild(td(fmt(l.DuocDuyet), 'right'));
            tr.appendChild(td(fmt(l.DaDat), 'right'));
            tr.appendChild(td(full ? 'Đã đặt đủ' : fmt(l.ConLai), 'right'));
            tr.appendChild(td(qty, 'right'));
            tr.appendChild(td(nt));
            body.appendChild(tr);
        });
        wrap.style.display = list.length ? '' : 'none';
        msg.style.display = list.length ? 'none' : '';
        if (!list.length) { msg.textContent = 'Kế hoạch này không có dòng nguyên liệu.'; }
    }

    if (IS_EDIT) { render(initial); }
    else if (planEl) {
        planEl.addEventListener('change', function () {
            picked = {}; showError('');
            if (!planEl.value) { wrap.style.display = 'none'; msg.style.display = ''; msg.textContent = 'Chọn kế hoạch nguyên liệu để xem danh sách nguyên liệu.'; return; }
            msg.style.display = ''; msg.textContent = 'Đang tải...'; wrap.style.display = 'none';
            fetch(BASE + '/orders/plan-lines?id=' + encodeURIComponent(planEl.value), {credentials: 'same-origin'})
                .then(function (r) { return r.json().then(function (d) { if (!r.ok) { throw new Error(d.error || 'Không tải được kế hoạch.'); } return d; }); })
                .then(function (d) { render(d.lines); })
                .catch(function (e) { msg.textContent = e.message; });
        });
    }

    // Kiểm tra phía trình duyệt (server vẫn kiểm tra lại)
    function collect() {
        var out = [], err = '';
        if (!planEl.value) { return {err: 'Vui lòng chọn kế hoạch nguyên liệu nguồn.'}; }
        if (!document.getElementById('supplier').value) { return {err: 'Vui lòng chọn nhà cung cấp.'}; }
        var d = document.getElementById('date');
        if (!d.value) { return {err: 'Vui lòng nhập ngày dự kiến nhận hàng.'}; }
        if (d.value < d.min) { return {err: 'Ngày dự kiến nhận hàng không được trước ngày đặt hàng.'}; }
        Object.keys(lines).forEach(function (code) {
            if (err) { return; }
            var cb = form.elements['sel[' + code + ']'];
            if (!cb || !cb.checked) { return; }
            var q = parseFloat(form.elements['qty[' + code + ']'].value);
            if (!(q > 0)) { err = 'Số lượng đặt của ' + code + ' phải lớn hơn 0.'; return; }
            if (q > lines[code].ConLai + 0.0001) { err = 'Số lượng đặt của ' + code + ' vượt số lượng còn được phép đặt (' + fmt(lines[code].ConLai) + ').'; return; }
            out.push({code: code, name: lines[code].TenHang, unit: lines[code].DonViTinh, qty: q});
        });
        if (!err && !out.length) { err = 'Vui lòng chọn ít nhất một dòng nguyên liệu cần đặt.'; }
        return {err: err, lines: out};
    }

    var modal = document.getElementById('confirm-modal');
    document.getElementById('btn-review').addEventListener('click', function () {
        showError('');
        var r = collect();
        if (r.err) { showError(r.err); return; }
        var sup = document.getElementById('supplier');
        document.getElementById('s-plan').textContent = planEl.value;
        document.getElementById('s-supplier').textContent = sup.options[sup.selectedIndex].text;
        var dv = document.getElementById('date').value.split('-');
        document.getElementById('s-date').textContent = dv[2] + '/' + dv[1] + '/' + dv[0];
        var tb = document.getElementById('s-lines'); tb.innerHTML = '';
        r.lines.forEach(function (l) {
            var tr = el('tr'); tr.appendChild(td(l.code + ' - ' + l.name)); tr.appendChild(td(l.unit)); tr.appendChild(td(fmt(l.qty), 'right')); tb.appendChild(tr);
        });
        modal.classList.add('open');
    });
    document.getElementById('btn-back').addEventListener('click', function () { modal.classList.remove('open'); });
    modal.addEventListener('click', function (e) { if (e.target === modal) { modal.classList.remove('open'); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { modal.classList.remove('open'); } });
    document.getElementById('btn-confirm').addEventListener('click', function () { this.disabled = true; form.submit(); });
})();
</script>
