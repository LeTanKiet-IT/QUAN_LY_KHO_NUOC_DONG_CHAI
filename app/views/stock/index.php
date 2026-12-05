<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$num = fn($v) => rtrim(rtrim(number_format((float)$v, 2, ',', '.'), '0'), ',') ?: '0';
$dt = fn($v, $f = 'd/m/Y') => $v ? date($f, strtotime($v)) : '—';
$base = ['q' => $q, 'group' => $group, 'warehouse' => $warehouse, 'search' => 1];
$detailUrl = fn($code) => BASE_URL . '/stock?' . http_build_query($base + ['item' => $code]) . '#chi-tiet';
?>
<div class="page-heading">
    <div>
        <h1>Tra cứu tồn kho</h1>
        <p>Tra cứu số lượng tồn của nguyên liệu theo kho và lô hàng. Màn hình chỉ để xem, không làm thay đổi tồn kho.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="flash error"><?= $h($error) ?></div>
<?php endif; ?>

<section class="panel">
    <form class="filters" method="get" action="<?= BASE_URL ?>/stock">
        <div class="field search">
            <label for="q">Mã hoặc tên nguyên liệu</label>
            <input class="input" id="q" type="text" name="q" maxlength="100" value="<?= $h($q) ?>" placeholder="Ví dụ: NL001 hoặc Hạt nhựa...">
        </div>
        <div class="field">
            <label for="group">Nhóm nguyên liệu</label>
            <select class="select" id="group" name="group">
                <option value="">Tất cả nhóm</option>
                <?php foreach ($groups as $g): ?>
                    <option value="<?= $h($g) ?>" <?= $group === $g ? 'selected' : '' ?>><?= $h($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="warehouse">Kho</label>
            <select class="select" id="warehouse" name="warehouse">
                <option value="">Tất cả</option>
                <?php foreach ($warehouses as $w): ?>
                    <option value="<?= $h($w['MaKho']) ?>" <?= $warehouse === $w['MaKho'] ? 'selected' : '' ?>><?= $h($w['TenKho']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <button class="btn btn-primary" type="submit" name="search" value="1">Tra cứu</button>
        </div>
    </form>

    <?php if (!$searched && $item === '' && !$error): ?>
        <p class="hint" style="margin:16px 0 0">Nhập điều kiện (hoặc để trống để xem tất cả nguyên liệu) rồi nhấn “Tra cứu”.</p>
    <?php elseif (!$error): ?>
        <div class="table-wrap" style="margin-top:16px">
            <table>
                <thead>
                    <tr>
                        <th>Mã nguyên liệu</th><th>Tên nguyên liệu</th><th>Nhóm</th><th>Đơn vị tính</th>
                        <th>Kho</th><th style="text-align:right">Tổng tồn</th><th></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="7">Không tìm thấy nguyên liệu phù hợp với điều kiện tra cứu.</td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $r): $hasStock = (int)$r['SoKho'] > 0; ?>
                    <tr <?= $item === $r['MaHang'] ? 'style="background:#f2f7ff"' : '' ?>>
                        <td><b><?= $h($r['MaHang']) ?></b></td>
                        <td><?= $h($r['TenHang']) ?></td>
                        <td><?= $r['NhomHang'] ? $h($r['NhomHang']) : '—' ?></td>
                        <td><?= $h($r['DonViTinh']) ?></td>
                        <td>
                            <?php if ($hasStock): ?>
                                <?= $warehouse !== '' ? $h(array_column($warehouses, 'TenKho', 'MaKho')[$warehouse] ?? $warehouse) : (int)$r['SoKho'] . ' kho' ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td style="text-align:right">
                            <?php if ($hasStock): ?>
                                <b><?= $num($r['TongTon']) ?></b> <small><?= $h($r['DonViTinh']) ?></small>
                            <?php else: ?>
                                <span class="badge gray">Chưa ghi nhận tồn kho</span>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a class="btn btn-light btn-sm" href="<?= $detailUrl($r['MaHang']) ?>">Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($rows): ?><p class="hint">Tìm thấy <?= count($rows) ?> nguyên liệu.</p><?php endif; ?>
    <?php endif; ?>
</section>

<?php if ($item !== '' && !$error): ?>
<section class="panel" id="chi-tiet">
    <?php if ($detailError): ?>
        <div class="flash error"><?= $h($detailError) ?></div>
    <?php elseif ($material): ?>
        <div class="panel-title">
            Chi tiết tồn kho: <?= $h($material['MaHang']) ?> - <?= $h($material['TenHang']) ?>
            <span class="hint" style="font-weight:400">(đơn vị tính: <?= $h($material['DonViTinh']) ?>)</span>
        </div>

        <?php if (!$detail): ?>
            <div class="flash error" style="background:#f4f7fb;border-color:#e4eaf2;color:#29374d">Chưa ghi nhận tồn kho</div>
        <?php endif; ?>

        <?php foreach ($detail as $st): ?>
            <div style="margin:0 0 22px">
                <div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:8px">
                    <h3 style="margin:0;font-size:15px"><?= $h($st['TenKho']) ?> <small style="color:var(--muted)">(<?= $h($st['MaKho']) ?>)</small></h3>
                    <span>
                        Tồn kho: <b><?= $num($st['SoLuongTon']) ?></b> <?= $h($material['DonViTinh']) ?>
                        <small style="color:var(--muted)"> · Cập nhật gần nhất: <?= $dt($st['CapNhat'], 'd/m/Y H:i') ?></small>
                    </span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã lô</th><th>Ngày nhập</th><th style="text-align:right">Số lượng nhập</th>
                                <th style="text-align:right">Còn lại</th><th>Hạn sử dụng</th><th>Trạng thái lô</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$st['Lots']): ?>
                            <tr><td colspan="6">Kho này chưa ghi nhận lô hàng cho nguyên liệu.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($st['Lots'] as $l): [$lbl, $color] = StockModel::LOT_STATUS[$l['TrangThai']]; ?>
                            <tr>
                                <td><b><?= $h($l['MaLo']) ?></b></td>
                                <td><?= $dt($l['NgayNhap']) ?></td>
                                <td style="text-align:right"><?= $num($l['SoLuongNhap']) ?></td>
                                <td style="text-align:right"><?= $num($l['ConLai']) ?> <small><?= $h($material['DonViTinh']) ?></small></td>
                                <td><?= $dt($l['HanSuDung']) ?></td>
                                <td><span class="badge <?= $color ?>"><?= $h($lbl) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <div class="form-actions">
        <a class="btn btn-light" href="<?= BASE_URL ?>/stock?<?= $h(http_build_query($base)) ?>">Đóng chi tiết</a>
    </div>
</section>
<?php endif; ?>
