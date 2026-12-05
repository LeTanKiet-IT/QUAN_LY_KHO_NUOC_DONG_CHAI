<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$dt = fn($v, $f = 'd/m/Y H:i') => $v ? date($f, strtotime($v)) : '—';
?>
<div class="page-heading">
    <div>
        <h1>Phê duyệt kế hoạch nguyên liệu</h1>
        <p>Danh sách kế hoạch nguyên liệu đang chờ Ban giám đốc xem xét. Chọn một kế hoạch để phê duyệt, yêu cầu chỉnh sửa hoặc từ chối.</p>
    </div>
</div>

<?php if ($loadError): ?>
    <div class="flash error"><?= $h($loadError) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-title">Chờ phê duyệt (<?= count($items) ?>)</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Mã kế hoạch</th><th>Ngày lập</th><th>Người lập</th><th>Kế hoạch sản xuất</th><th>Kỳ sử dụng</th><th>Số dòng</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (!$items): ?>
                <tr><td colspan="7">Hiện không có kế hoạch nguyên liệu nào chờ phê duyệt.</td></tr>
            <?php endif; ?>
            <?php foreach ($items as $r): ?>
                <tr>
                    <td><b><?= $h($r['MaKeHoach']) ?></b></td>
                    <td><?= $h($dt($r['NgayLap'])) ?></td>
                    <td><?= $h($r['NguoiLap']) ?></td>
                    <td><?= $r['MaKHSX'] ? $h($r['MaKHSX']) . '<br><small>' . $h($r['TenKHSX'] ?? '') . '</small>' : '—' ?></td>
                    <td>Đến ngày <?= $h($dt($r['ThoiGianSuDung'], 'd/m/Y')) ?></td>
                    <td><?= (int)$r['SoDong'] ?></td>
                    <td class="actions">
                        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/approvals/detail?id=<?= urlencode($r['MaKeHoach']) ?>">Xem xét</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if ($recent): ?>
<section class="panel">
    <div class="panel-title">Đã xử lý gần đây</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Mã kế hoạch</th><th>Quyết định</th><th>Người xử lý</th><th>Thời điểm</th><th>Nội dung</th></tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $r): [$label, $color] = PlanModel::STATUS[$r['TrangThai']] ?? [$r['TrangThai'], 'gray']; ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/approvals/detail?id=<?= urlencode($r['MaKeHoach']) ?>"><b><?= $h($r['MaKeHoach']) ?></b></a></td>
                    <td><span class="badge <?= $color ?>"><?= $h($label) ?></span></td>
                    <td><?= $h($r['NguoiXuLy'] ?? '—') ?></td>
                    <td><?= $h($dt($r['NgayXuLy'])) ?></td>
                    <td><?= $r['LyDo'] ? $h($r['LyDo']) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>
