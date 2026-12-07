<?php
$h = static fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$num = static fn($value) => number_format((float)$value, 2, ',', '.');
$lineLabels = [
    'KHONG_CHENH_LECH' => ['Không chênh lệch', 'green'],
    'CHO_DUYET' => ['Chờ xử lý', 'amber'],
    'DA_DUYET' => ['Đã duyệt · chờ cập nhật tồn', 'blue'],
    'TU_CHOI' => ['Đã từ chối', 'red'],
    'DA_CAP_NHAT' => ['Đã cập nhật tồn', 'green'],
];
?>
<div class="page-heading">
    <div>
        <h1>Xử lý chênh lệch kiểm kê</h1>
        <p>Xem biên bản đã xác nhận trong UC22, ghi nguyên nhân/biện pháp, duyệt hoặc từ chối và áp dụng tồn đã duyệt.</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="flash error" role="alert"><?= $h($error) ?></div>
<?php endif; ?>

<section class="panel">
    <form class="filters" method="get" action="<?= BASE_URL ?>/inventory-discrepancies">
        <div class="field search">
            <label for="q">Tìm biên bản, kế hoạch, kho hoặc người lập</label>
            <input class="input" id="q" name="q" maxlength="100" value="<?= $h($q) ?>" placeholder="Ví dụ: BB..., KK..., KHO01">
        </div>
        <div class="field">
            <label for="status">Trạng thái biên bản</label>
            <select class="select" id="status" name="status">
                <option value="CHO_XU_LY" <?= $status === 'CHO_XU_LY' ? 'selected' : '' ?>>Chờ xử lý</option>
                <option value="DA_XU_LY" <?= $status === 'DA_XU_LY' ? 'selected' : '' ?>>Đã xử lý</option>
                <option value="" <?= $status === '' ? 'selected' : '' ?>>Tất cả</option>
            </select>
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <button class="btn btn-primary" type="submit">Tìm kiếm</button>
        </div>
    </form>
</section>

<?php if (!$error && !$records): ?>
    <section class="panel"><p>Không có biên bản phù hợp với bộ lọc.</p></section>
<?php endif; ?>

<?php foreach ($records as $record): ?>
    <section class="panel">
        <div class="page-heading" style="margin-bottom:14px">
            <div>
                <h2 style="margin:0 0 6px">Biên bản <?= $h($record['MaBienBan']) ?></h2>
                <p><?= $h($record['MaKeHoachKiemKe']) ?> · <?= $h($record['TenKho']) ?> (<?= $h($record['MaKho']) ?>) · <?= $h(date('d/m/Y H:i', strtotime($record['NgayKiemKe']))) ?></p>
                <p><?= $h($record['PhamViKiemKe']) ?> · Lập bởi <?= $h($record['NguoiLapTen']) ?></p>
            </div>
            <div>
                <span class="badge <?= $record['TrangThai'] === 'CHO_XU_LY' ? 'amber' : 'green' ?>">
                    <?= $record['TrangThai'] === 'CHO_XU_LY' ? 'Chờ xử lý' : 'Đã xử lý' ?>
                </span>
                <div class="hint">Chờ duyệt: <?= (int)$record['SoChoDuyet'] ?> · Chờ cập nhật: <?= (int)$record['SoDaDuyet'] ?> · Đã cập nhật: <?= (int)$record['SoDaCapNhat'] ?> · Từ chối: <?= (int)$record['SoTuChoi'] ?></div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Mặt hàng</th><th>ĐVT</th><th style="text-align:right">Tồn hệ thống</th>
                    <th style="text-align:right">Thực tế</th><th style="text-align:right">Chênh lệch</th>
                    <th>Tình trạng / ghi chú</th><th>Nguyên nhân / biện pháp</th><th>Trạng thái / thao tác</th>
                </tr></thead>
                <tbody>
                <?php foreach ($record['details'] as $detail): ?>
                    <?php [$lineLabel, $lineColor] = $lineLabels[$detail['TrangThaiXuLy']] ?? [$detail['TrangThaiXuLy'], 'gray']; ?>
                    <tr>
                        <td><b><?= $h($detail['TenHang']) ?></b><small style="display:block"><?= $h($detail['MaHang']) ?></small></td>
                        <td><?= $h($detail['DonViTinh']) ?></td>
                        <td style="text-align:right"><?= $num($detail['SoLuongHeThong']) ?></td>
                        <td style="text-align:right"><?= $detail['SoLuongThucTe'] === null ? 'Chưa đếm' : $num($detail['SoLuongThucTe']) ?></td>
                        <td style="text-align:right"><?= $detail['SoLuongChenhLech'] === null ? '—' : $num($detail['SoLuongChenhLech']) ?></td>
                        <td><?= $h($detail['TinhTrangThucTe'] ?: '—') ?><?= $detail['GhiChu'] ? '<br><small>' . $h($detail['GhiChu']) . '</small>' : '' ?></td>
                        <td>
                            <?php if ($detail['NguyenNhan'] || $detail['BienPhapXuLy']): ?>
                                <b>Nguyên nhân:</b> <?= $h($detail['NguyenNhan'] ?: '—') ?><br>
                                <b>Biện pháp:</b> <?= $h($detail['BienPhapXuLy'] ?: '—') ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $lineColor ?>"><?= $h($lineLabel) ?></span>
                            <?php if ($record['TrangThai'] === 'CHO_XU_LY' && $detail['TrangThaiXuLy'] === 'CHO_DUYET'): ?>
                                <form method="post" action="<?= BASE_URL ?>/inventory-discrepancies/process" style="min-width:240px;margin-top:10px" onsubmit="return confirm('Xác nhận quyết định xử lý chênh lệch này?')">
                                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= $h($detail['MaChiTietKiemKe']) ?>">
                                    <label style="display:block;font-size:11px;margin-bottom:4px" for="cause-<?= $h($detail['MaChiTietKiemKe']) ?>">Nguyên nhân *</label>
                                    <textarea class="textarea" id="cause-<?= $h($detail['MaChiTietKiemKe']) ?>" name="cause" maxlength="500" rows="2" required></textarea>
                                    <label style="display:block;font-size:11px;margin:7px 0 4px" for="resolution-<?= $h($detail['MaChiTietKiemKe']) ?>">Biện pháp xử lý *</label>
                                    <textarea class="textarea" id="resolution-<?= $h($detail['MaChiTietKiemKe']) ?>" name="resolution" maxlength="500" rows="2" required></textarea>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:7px">
                                        <button class="btn btn-primary btn-sm" type="submit" name="action" value="approve">Duyệt</button>
                                        <button class="btn btn-danger btn-sm" type="submit" name="action" value="reject">Từ chối</button>
                                    </div>
                                </form>
                            <?php elseif ($record['TrangThai'] === 'CHO_XU_LY' && $detail['TrangThaiXuLy'] === 'DA_DUYET'): ?>
                                <form method="post" action="<?= BASE_URL ?>/inventory-discrepancies/process" style="margin-top:9px" onsubmit="return confirm('Áp dụng chênh lệch đã duyệt vào tồn hiện tại?')">
                                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= $h($detail['MaChiTietKiemKe']) ?>">
                                    <input type="hidden" name="action" value="apply">
                                    <label>Lô / vị trí kiểm đếm thực tế</label>
                                    <select class="select" name="lot_position" required><option value="">-- Chọn lô / vị trí --</option><?php foreach(($detail['lotPositions']??[]) as $lp): ?><option value="<?= $h($lp['MaLo'].'|'.$lp['MaViTri']) ?>"><?= $h($lp['MaLo'].' / '.$lp['TenViTri'].' (tồn '.$lp['SoLuongTon'].')') ?></option><?php endforeach; ?></select>
                                    <?php if(empty($detail['lotPositions'])): ?><p class="hint">Chưa có lô/vị trí xác định; cần đối soát trước khi cập nhật.</p><?php endif; ?>
                                    <button class="btn btn-primary btn-sm" type="submit">Cập nhật tồn kho</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($record['TrangThai'] === 'CHO_XU_LY' && (int)$record['SoMatHang'] > 0 && (int)$record['SoKhongChenhLech'] === (int)$record['SoMatHang']): ?>
            <form method="post" action="<?= BASE_URL ?>/inventory-discrepancies/complete" class="form-actions" onsubmit="return confirm('Hoàn tất biên bản này? Không có mặt hàng nào bị chênh lệch và tồn kho sẽ không đổi.')">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
                <input type="hidden" name="record_id" value="<?= $h($record['MaBienBan']) ?>">
                <button class="btn btn-primary" type="submit">Hoàn tất · không có chênh lệch</button>
            </form>
        <?php endif; ?>
        <p class="hint">UC22 chỉ ghi nhận số đếm. Khi UC09 cập nhật, hệ thống cộng/trừ phần chênh lệch vào tồn tổng hiện tại trong <code>ton_kho</code> và ghi nhật ký; không tạo phiếu nhập/xuất.</p>
        <p><a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/inventory-counts/detail?id=<?= urlencode($record['MaBienBan']) ?>">Xem biên bản UC22</a></p>
    </section>
<?php endforeach; ?>
