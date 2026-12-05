<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$isEdit = $plan !== null;
$date = $plan['ThoiGianSuDung'] ?? '';
$note = $plan['GhiChu'] ?? '';
$khsx = $plan['MaKHSX'] ?? '';
?>
<div class="page-heading">
    <div>
        <h1><?= $isEdit ? 'Chỉnh sửa kế hoạch ' . $h($plan['MaKeHoach']) : 'Lập kế hoạch nguyên liệu' ?></h1>
        <p>Nguyên liệu được tính từ kế hoạch sản xuất và định mức của từng thành phẩm. Sau khi lưu, kế hoạch chuyển sang “Chờ phê duyệt”.</p>
    </div>
    <a class="btn btn-light" href="<?= BASE_URL ?>/plans">‹ Danh sách</a>
</div>

<?php if ($isEdit && !empty($plan['LyDo'])): ?>
    <div class="flash error">Ban giám đốc yêu cầu: <?= $h($plan['LyDo']) ?></div>
<?php endif; ?>

<form id="plan-form" method="post" action="<?= BASE_URL ?>/plans/save">
    <input type="hidden" name="id" value="<?= $isEdit ? $h($plan['MaKeHoach']) : '' ?>">

    <section class="panel">
        <div class="panel-title">1. Căn cứ lập kế hoạch</div>
        <?php $locked = $isEdit && $khsx !== ''; ?>
        <div class="form-grid">
            <div class="field span2">
                <label for="khsx">Kế hoạch sản xuất<?= $locked ? '' : ' *' ?></label>
                <?php if ($locked): ?>
                    <input type="hidden" id="khsx" name="khsx" value="<?= $h($khsx) ?>">
                    <div>
                        <b><?= $h($khsx) ?></b>
                        <?php if ($sourcePlan): ?> - <?= $h($sourcePlan['TenKeHoach']) ?> (bắt đầu <?= $h(date('d/m/Y', strtotime($sourcePlan['NgayBatDau']))) ?>)<?php endif; ?>
                    </div>
                    <p class="hint">Kế hoạch sản xuất nguồn được giữ nguyên khi chỉnh sửa.</p>
                <?php else: ?>
                    <select class="select" id="khsx" name="khsx" required>
                        <option value="">-- Chọn kế hoạch sản xuất (chỉ để xem, làm căn cứ) --</option>
                        <?php foreach ($productionPlans as $p): ?>
                            <option value="<?= $h($p['MaKHSX']) ?>" <?= $p['MaKHSX'] === $khsx ? 'selected' : '' ?>>
                                <?= $h($p['MaKHSX'] . ' - ' . $p['TenKeHoach'] . ' (bắt đầu ' . date('d/m/Y', strtotime($p['NgayBatDau'])) . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
        </div>
        <div id="source-box" class="hint" style="margin-top:10px"></div>
    </section>

    <section class="panel">
        <div class="panel-title">2. Thông tin kế hoạch</div>
        <div class="form-grid">
            <div class="field">
                <label for="date">Thời gian sử dụng *</label>
                <input class="input" type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= $h($date) ?>">
            </div>
            <div class="field span2">
                <label for="note">Ghi chú</label>
                <textarea class="textarea" id="note" name="note" maxlength="500" rows="2"><?= $h($note) ?></textarea>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-title">3. Nguyên liệu cần nhập</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="min-width:220px">Nguyên liệu</th><th>ĐVT</th><th>Nhu cầu còn lại</th>
                        <th>Tồn kho</th><th>Số lượng cần *</th><th>Cần mua thêm</th><th>Ghi chú</th><th></th>
                    </tr>
                </thead>
                <tbody id="lines"></tbody>
            </table>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-light" id="add-line">＋ Thêm nguyên liệu ngoài định mức</button>
        </div>
        <p class="hint">Dòng nguyên liệu theo định mức được tạo tự động, không xóa được. Nhu cầu còn lại = nhu cầu theo định mức trừ phần đã có trong các kế hoạch nguyên liệu khác cùng căn cứ. Cần mua thêm = số lượng cần − tồn kho (không âm). Tồn kho là tổng các kho, chỉ để tham khảo.</p>
    </section>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Lưu và gửi phê duyệt</button>
        <a class="btn btn-light" id="cancel-btn" href="<?= BASE_URL ?>/plans">Hủy</a>
    </div>
</form>

<script>
(function () {
    const BASE = <?= json_encode(BASE_URL) ?>;
    let dirty = false; // có thay đổi chưa lưu
    const PLAN_ID = <?= json_encode($isEdit ? $plan['MaKeHoach'] : '') ?>;
    const materials = <?= json_encode($materials, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const existing = <?= json_encode(array_map(fn($l) => [
        'code' => $l['MaHang'], 'name' => $l['TenHang'], 'unit' => $l['DonViTinh'], 'stock' => (float)$l['TonKho'],
        'need' => $l['SoLuongNhuCau'] !== null ? (float)$l['SoLuongNhuCau'] : null, 'qty' => $l['SoLuongCan'], 'note' => $l['GhiChu'],
    ], $lines), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    const tbody = document.getElementById('lines');
    const khsxSel = document.getElementById('khsx');
    const box = document.getElementById('source-box');
    const fmt = n => new Intl.NumberFormat('vi-VN', { maximumFractionDigits: 2 }).format(n);
    const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

    // Dòng tự động (theo định mức): nguyên liệu cố định, không xóa được
    function addAuto(v) {
        const tr = document.createElement('tr');
        tr.dataset.auto = '1';
        tr.dataset.code = v.code;
        tr.innerHTML = `
            <td><input type="hidden" name="code[]" value="${esc(v.code)}"><b>${esc(v.code)}</b> - ${esc(v.name)}</td>
            <td>${esc(v.unit)}</td>
            <td>${fmt(v.need)}</td>
            <td>${fmt(v.stock)}</td>
            <td><input class="input qty" type="number" name="qty[]" min="0.01" step="0.01" required value="${v.qty ?? v.need}" style="width:120px"></td>
            <td class="buy"><b>0</b></td>
            <td><input class="input" type="text" name="line_note[]" maxlength="300" value="${esc(v.note)}"></td>
            <td></td>`;
        wire(tr, v.stock, v.need);
        tbody.appendChild(tr);
    }

    // Dòng thêm tay (ngoài định mức)
    function addManual(v) {
        v = v || {};
        const tr = document.createElement('tr');
        const opts = materials.map(m => `<option value="${esc(m.MaHang)}" ${m.MaHang === v.code ? 'selected' : ''}>${esc(m.MaHang)} - ${esc(m.TenHang)}</option>`).join('');
        tr.innerHTML = `
            <td><select class="select" name="code[]" required><option value="">-- Chọn --</option>${opts}</select></td>
            <td class="unit">—</td>
            <td>—</td>
            <td class="stock">—</td>
            <td><input class="input qty" type="number" name="qty[]" min="0.01" step="0.01" required value="${v.qty ?? ''}" style="width:120px"></td>
            <td class="buy"><b>0</b></td>
            <td><input class="input" type="text" name="line_note[]" maxlength="300" value="${esc(v.note)}"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove">Xóa</button></td>`;
        const sel = tr.querySelector('select');
        let stock = 0;
        const sync = () => {
            const m = materials.find(x => x.MaHang === sel.value);
            stock = m ? Number(m.TonKho) : 0;
            tr.querySelector('.unit').textContent = m ? m.DonViTinh : '—';
            tr.querySelector('.stock').textContent = m ? fmt(stock) : '—';
            buy(tr, stock);
        };
        sel.addEventListener('change', sync);
        tr.querySelector('.qty').addEventListener('input', () => buy(tr, stock));
        tr.querySelector('.remove').addEventListener('click', () => { dirty = true; tr.remove(); });
        tbody.appendChild(tr);
        sync();
    }

    function buy(tr, stock) {
        const q = parseFloat(tr.querySelector('.qty').value) || 0;
        tr.querySelector('.buy').innerHTML = '<b>' + fmt(Math.max(0, q - stock)) + '</b>';
    }

    function wire(tr, stock, need) {
        const qty = tr.querySelector('.qty');
        const update = () => {
            buy(tr, stock);
            qty.style.borderColor = (parseFloat(qty.value) || 0) < need ? '#dc2626' : '';
            qty.title = (parseFloat(qty.value) || 0) < need ? 'Thấp hơn nhu cầu theo định mức' : '';
        };
        qty.addEventListener('input', update);
        update();
    }

    // Lấy nhu cầu từ server khi chọn kế hoạch sản xuất
    async function loadSource(keepQty) {
        const id = khsxSel.value;
        // giữ lại dòng thêm tay, bỏ dòng tự động cũ
        [...tbody.querySelectorAll('tr[data-auto]')].forEach(tr => tr.remove());
        if (!id) { box.textContent = 'Chọn kế hoạch sản xuất để hệ thống tính nhu cầu nguyên liệu.'; return; }
        box.textContent = 'Đang tính nhu cầu nguyên liệu...';
        try {
            const res = await fetch(BASE + '/plans/requirements?id=' + encodeURIComponent(id) + '&exclude=' + encodeURIComponent(PLAN_ID), { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!res.ok) { box.textContent = data.error || 'Không tải được dữ liệu.'; return; }
            const prods = data.products.map(p => `${esc(p.TenHang)}: ${fmt(p.SoLuong)} ${esc(p.DonViTinh)}`).join('; ');
            const sib = (data.siblings || []).map(s => esc(s.MaKeHoach) + ' (' + esc(s.TrangThai) + ')').join(', ');
            box.innerHTML = '<b>Thành phẩm cần sản xuất:</b> ' + prods
                + (sib ? '<br><b>Đã có kế hoạch nguyên liệu khác cùng căn cứ:</b> ' + sib + '. Số lượng ở các kế hoạch này đã được trừ khỏi nhu cầu còn lại.' : '')
                + (!data.lines.length ? '<br><span style="color:#dc2626">Nhu cầu của kế hoạch sản xuất này đã được lập đủ.</span>' : '')
                + (data.missing.length ? '<br><span style="color:#dc2626">Chưa có định mức cho: ' + data.missing.map(esc).join(', ') + ' (không tính được nguyên liệu cho thành phẩm này).</span>' : '');
            // dòng thêm tay trùng nguyên liệu theo định mức thì gộp vào dòng tự động (giữ số lượng, ghi chú đã nhập)
            const autoCodes = new Set(data.lines.map(l => l.MaHang));
            const keep = Object.assign({}, keepQty || {});
            const manual = [];
            [...tbody.children].forEach(tr => {
                const sel = tr.querySelector('select');
                if (sel && autoCodes.has(sel.value)) {
                    keep[sel.value] = { qty: tr.querySelector('.qty').value, note: tr.querySelector('[name="line_note[]"]').value };
                } else { manual.push(tr); }
            });
            tbody.innerHTML = '';
            data.lines.forEach(l => {
                const old = keep[l.MaHang];
                addAuto({ code: l.MaHang, name: l.TenHang, unit: l.DonViTinh, stock: Number(l.TonKho), need: Number(l.NhuCau), qty: old ? old.qty : Number(l.NhuCau), note: old ? old.note : '' });
            });
            manual.forEach(tr => tbody.appendChild(tr));
        } catch (e) { box.textContent = 'Không tải được dữ liệu. Vui lòng thử lại.'; }
    }

    document.getElementById('add-line').addEventListener('click', () => { dirty = true; addManual(); });
    khsxSel.addEventListener('change', () => loadSource(null));

    // Khởi tạo: khi sửa, dựng lại các dòng đã lưu rồi đồng bộ nhu cầu mới nhất
    if (existing.length) {
        const saved = {};
        existing.forEach(l => { saved[l.code] = l; });
        existing.filter(l => l.need === null).forEach(l => addManual({ code: l.code, qty: l.qty, note: l.note }));
        if (khsxSel.value) loadSource(saved); else existing.filter(l => l.need !== null).forEach(l => addAuto({ ...l, qty: l.qty }));
    } else if (khsxSel.value) {
        loadSource(null);
    } else {
        box.textContent = 'Chọn kế hoạch sản xuất để hệ thống tính nhu cầu nguyên liệu.';
    }

    const formEl = document.getElementById('plan-form');
    ['input', 'change'].forEach(ev => formEl.addEventListener(ev, () => { dirty = true; }));
    document.getElementById('cancel-btn').addEventListener('click', function (e) {
        if (dirty && !confirm('Bạn có thông tin chưa lưu. Hủy thao tác?')) e.preventDefault();
    });

    document.getElementById('plan-form').addEventListener('submit', function (e) {
        const codes = [...tbody.querySelectorAll('[name="code[]"]')].map(s => s.value).filter(Boolean);
        if (!khsxSel.value) { alert('Vui lòng chọn kế hoạch sản xuất làm căn cứ.'); e.preventDefault(); return; }
        if (!codes.length) { alert('Chưa có nguyên liệu nào trong kế hoạch.'); e.preventDefault(); return; }
        if (new Set(codes).size !== codes.length) { alert('Có nguyên liệu bị trùng trong kế hoạch.'); e.preventDefault(); return; }
        const low = [...tbody.querySelectorAll('tr[data-auto]')].filter(tr => {
            return (parseFloat(tr.querySelector('.qty').value) || 0) < parseFloat(tr.children[2].textContent.replace(/\./g, '').replace(',', '.'));
        });
        const msg = low.length ? 'Có ' + low.length + ' nguyên liệu có số lượng thấp hơn nhu cầu theo định mức. Vẫn lưu và gửi phê duyệt?' : 'Xác nhận lưu kế hoạch và gửi chờ phê duyệt?';
        if (!confirm(msg)) e.preventDefault();
    });
})();
</script>
