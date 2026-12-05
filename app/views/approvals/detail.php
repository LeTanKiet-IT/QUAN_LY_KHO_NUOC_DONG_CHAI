<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$num = fn($v) => rtrim(rtrim(number_format((float)$v, 2, ',', '.'), '0'), ',') ?: '0';
[$label, $color] = PlanModel::STATUS[$plan['TrangThai']] ?? [$plan['TrangThai'], 'gray'];
?>
<style>
    .modal-bg{position:fixed;inset:0;background:rgba(24,47,81,.45);display:none;align-items:center;justify-content:center;z-index:50;padding:16px}
    .modal-bg.open{display:flex}
    .modal-box{background:#fff;border-radius:14px;max-width:560px;width:100%;max-height:88vh;overflow:auto;padding:22px;box-shadow:0 20px 60px rgba(0,0,0,.25)}
    .modal-box h2{margin:0 0 4px;font-size:18px}
    .modal-box textarea{width:100%;min-height:110px;resize:vertical}
    .decision-bar{display:flex;gap:8px;flex-wrap:wrap}
    .field-err{color:#b92d3b;font-size:12px;margin-top:4px;display:none}
</style>

<div class="page-heading">
    <div>
        <h1>Kế hoạch <?= $h($plan['MaKeHoach']) ?></h1>
        <p>Lập bởi <?= $h($plan['NguoiLap']) ?> lúc <?= $h(date('d/m/Y H:i', strtotime($plan['NgayLap']))) ?></p>
    </div>
    <div class="actions">
        <a class="btn btn-light" href="<?= BASE_URL ?>/approvals">‹ Danh sách chờ duyệt</a>
    </div>
</div>

<?php if (!$pending): ?>
    <div class="flash error">Kế hoạch này không còn ở trạng thái chờ phê duyệt nên không thể xử lý thêm.</div>
<?php elseif (!$canApprove): ?>
    <div class="flash error">Kế hoạch chưa đủ điều kiện phê duyệt (kế hoạch sản xuất căn cứ không còn hiệu lực hoặc kế hoạch chưa có nguyên liệu). Bạn vẫn có thể yêu cầu chỉnh sửa hoặc từ chối.</div>
<?php endif; ?>

<section class="panel">
    <div class="panel-title">Thông tin kế hoạch</div>
    <div class="form-grid">
        <div class="field"><label>Trạng thái</label><div><span class="badge <?= $color ?>"><?= $h($label) ?></span></div></div>
        <div class="field"><label>Thời gian sử dụng</label><div>Đến ngày <?= $h(date('d/m/Y', strtotime($plan['ThoiGianSuDung']))) ?></div></div>
        <?php if ($processor): ?>
            <div class="field span2"><label>Xử lý bởi</label><div><?= $h($processor['NguoiXuLy'] ?? '—') ?> lúc <?= $h(date('d/m/Y H:i', strtotime($processor['NgayXuLy']))) ?></div></div>
        <?php endif; ?>
        <div class="field span2">
            <label>Kế hoạch sản xuất liên quan</label>
            <div>
                <?php if ($source): ?>
                    <b><?= $h($source['MaKHSX']) ?></b> - <?= $h($source['TenKeHoach']) ?>
                    (bắt đầu <?= $h(date('d/m/Y', strtotime($source['NgayBatDau']))) ?>)
                    <?php if ($source['TrangThai'] !== 'DA_DUYET'): ?><span class="badge red">Đã hủy</span><?php endif; ?>
                    <?php if ($sourceLines): ?>
                        <br><small>Thành phẩm cần sản xuất:
                        <?= $h(implode('; ', array_map(fn($p) => $p['TenHang'] . ': ' . $num($p['SoLuong']) . ' ' . $p['DonViTinh'], $sourceLines))) ?></small>
                    <?php endif; ?>
                <?php else: ?>—<?php endif; ?>
            </div>
        </div>
        <?php if ($siblings): ?>
            <div class="field span2">
                <label>Các kế hoạch nguyên liệu khác cùng căn cứ</label>
                <div>
                    <?php foreach ($siblings as $sb): [$sl, $sc] = PlanModel::STATUS[$sb['TrangThai']] ?? [$sb['TrangThai'], 'gray']; ?>
                        <b><?= $h($sb['MaKeHoach']) ?></b> <span class="badge <?= $sc ?>"><?= $h($sl) ?></span>
                        (sử dụng đến <?= $h(date('d/m/Y', strtotime($sb['ThoiGianSuDung']))) ?>)&nbsp;&nbsp;
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="field span2"><label>Ghi chú của người lập</label><div><?= $plan['GhiChu'] ? nl2br($h($plan['GhiChu'])) : '—' ?></div></div>
        <?php if (!empty($plan['LyDo']) && in_array($plan['TrangThai'], ['CHO_CHINH_SUA', 'TU_CHOI'], true)): ?>
            <div class="field span2">
                <label><?= $plan['TrangThai'] === 'TU_CHOI' ? 'Lý do từ chối' : 'Nội dung yêu cầu chỉnh sửa' ?></label>
                <div class="flash error" style="margin:0"><?= nl2br($h($plan['LyDo'])) ?></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-title">Chi tiết nguyên liệu</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Mã</th><th>Tên nguyên liệu</th><th>ĐVT</th><th style="text-align:right">Nhu cầu nguyên liệu</th><th style="text-align:right">Số lượng cần</th><th style="text-align:right">Tồn kho tham khảo</th><th style="text-align:right">Lượng cần mua</th><th>Ghi chú</th></tr>
            </thead>
            <tbody>
            <?php if (!$lines): ?><tr><td colspan="8">Kế hoạch chưa có dòng nguyên liệu.</td></tr><?php endif; ?>
            <?php foreach ($lines as $l): ?>
                <tr>
                    <td><?= $h($l['MaHang']) ?></td>
                    <td><?= $h($l['TenHang']) ?></td>
                    <td><?= $h($l['DonViTinh']) ?></td>
                    <td style="text-align:right"><?= $l['SoLuongNhuCau'] !== null ? $num($l['SoLuongNhuCau']) : '<small>Thêm tay</small>' ?></td>
                    <td style="text-align:right"><?= $num($l['SoLuongCan']) ?></td>
                    <td style="text-align:right"><?= $num($l['TonKho']) ?></td>
                    <td style="text-align:right"><b><?= $num($l['CanMua']) ?></b></td>
                    <td><?= $h($l['GhiChu'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="hint">Nhu cầu nguyên liệu là phần còn lại khi người lập tạo kế hoạch (số lượng thành phẩm × định mức, trừ phần đã nằm trong kế hoạch khác cùng căn cứ). Tồn kho là tổng các kho tại thời điểm xem. Lượng cần mua = số lượng cần − tồn kho (không âm).</p>

    <?php if ($pending): ?>
        <div class="form-actions decision-bar">
            <button type="button" class="btn btn-danger" data-decision="reject">Từ chối</button>
            <button type="button" class="btn btn-light" data-decision="revise">Yêu cầu chỉnh sửa</button>
            <button type="button" class="btn btn-primary" data-decision="approve" <?= $canApprove ? '' : 'disabled title="Kế hoạch chưa đủ điều kiện phê duyệt"' ?>>Phê duyệt</button>
        </div>
    <?php endif; ?>
</section>

<?php if ($pending): ?>
<form id="decide-form" method="post" action="<?= BASE_URL ?>/approvals/decide" novalidate>
    <input type="hidden" name="id" value="<?= $h($plan['MaKeHoach']) ?>">
    <input type="hidden" name="decision" id="decision" value="">

    <div class="modal-bg" id="decide-modal" role="dialog" aria-modal="true" aria-labelledby="decide-title">
        <div class="modal-box">
            <h2 id="decide-title"></h2>
            <p id="decide-desc" class="hint" style="margin:6px 0 14px"></p>
            <div id="reason-wrap" style="display:none">
                <div class="field">
                    <label for="reason" id="reason-label"></label>
                    <textarea class="input" id="reason" name="reason" maxlength="500"></textarea>
                    <div class="field-err" id="reason-err"></div>
                    <small class="hint" id="reason-count">0/500</small>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-light" type="button" id="btn-cancel">Hủy</button>
                <button class="btn btn-primary" type="button" id="btn-confirm">Xác nhận</button>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    var plan = <?= json_encode($plan['MaKeHoach']) ?>;
    var cfg = {
        approve: { title: 'Xác nhận phê duyệt', desc: 'Quyết định dự kiến: kế hoạch ' + plan + ' chuyển sang trạng thái “Đã phê duyệt”. Hệ thống ghi nhận người xử lý và thời điểm xử lý.', label: '', btn: 'Xác nhận phê duyệt', cls: 'btn btn-primary' },
        revise:  { title: 'Yêu cầu chỉnh sửa kế hoạch', desc: 'Kế hoạch ' + plan + ' sẽ chuyển sang “Chờ chỉnh sửa” để người lập cập nhật và gửi duyệt lại.', label: 'Nội dung yêu cầu chỉnh sửa *', btn: 'Gửi yêu cầu', cls: 'btn btn-primary' },
        reject:  { title: 'Từ chối kế hoạch', desc: 'Kế hoạch ' + plan + ' sẽ chuyển sang trạng thái “Từ chối”.', label: 'Lý do từ chối *', btn: 'Xác nhận từ chối', cls: 'btn btn-danger' }
    };
    var modal = document.getElementById('decide-modal'), form = document.getElementById('decide-form');
    var reason = document.getElementById('reason'), err = document.getElementById('reason-err'), wrap = document.getElementById('reason-wrap');
    var btn = document.getElementById('btn-confirm'), current = null;

    function open(kind) {
        current = kind; var c = cfg[kind];
        document.getElementById('decision').value = kind;
        document.getElementById('decide-title').textContent = c.title;
        document.getElementById('decide-desc').textContent = c.desc;
        document.getElementById('reason-label').textContent = c.label;
        wrap.style.display = kind === 'approve' ? 'none' : 'block';
        reason.value = ''; err.style.display = 'none'; document.getElementById('reason-count').textContent = '0/500';
        btn.textContent = c.btn; btn.className = c.cls; btn.disabled = false;
        modal.classList.add('open');
        if (kind !== 'approve') { reason.focus(); }
    }
    function close() { modal.classList.remove('open'); }

    document.querySelectorAll('[data-decision]').forEach(function (b) {
        b.addEventListener('click', function () { if (!b.disabled) { open(b.getAttribute('data-decision')); } });
    });
    reason.addEventListener('input', function () { document.getElementById('reason-count').textContent = reason.value.length + '/500'; });
    document.getElementById('btn-cancel').addEventListener('click', close);
    modal.addEventListener('click', function (e) { if (e.target === modal) { close(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { close(); } });
    btn.addEventListener('click', function () {
        if (current !== 'approve' && reason.value.trim() === '') {
            err.textContent = current === 'reject' ? 'Vui lòng nhập lý do từ chối.' : 'Vui lòng nhập nội dung yêu cầu chỉnh sửa.';
            err.style.display = 'block'; reason.focus(); return;
        }
        btn.disabled = true; form.submit();
    });
})();
</script>
<?php endif; ?>
