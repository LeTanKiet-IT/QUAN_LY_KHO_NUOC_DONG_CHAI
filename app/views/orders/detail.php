<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$num = fn($v) => rtrim(rtrim(number_format((float)$v, 2, ',', '.'), '0'), ',') ?: '0';
[$label, $color] = OrderModel::STATUS[$order['TrangThai']] ?? [$order['TrangThai'], 'gray'];
?>
<div class="page-heading">
    <div>
        <h1>Đơn đặt hàng <?= $h($order['MaDonHang']) ?></h1>
        <p>Thông tin chi tiết đơn đặt hàng và các dòng nguyên liệu.</p>
    </div>
    <div>
        <a class="btn btn-light" href="<?= BASE_URL ?>/orders">‹ Danh sách</a>
        <?php if (in_array($order['TrangThai'], OrderModel::EDITABLE, true)): ?>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/orders/edit?id=<?= urlencode($order['MaDonHang']) ?>">Sửa đơn</a>
        <?php endif; ?>
    </div>
</div>

<section class="panel">
    <div class="panel-title">Thông tin đơn hàng</div>
    <div class="form-grid">
        <div class="field"><label>Mã đơn hàng</label><div><b><?= $h($order['MaDonHang']) ?></b></div></div>
        <div class="field"><label>Trạng thái</label><div><span class="badge <?= $color ?>"><?= $h($label) ?></span></div></div>
        <div class="field"><label>Ngày đặt</label><div><?= $h(date('d/m/Y H:i', strtotime($order['NgayDat']))) ?></div></div>
        <div class="field"><label>Kế hoạch nguyên liệu nguồn</label>
            <div><a href="<?= BASE_URL ?>/plans/detail?id=<?= urlencode($order['MaKeHoach']) ?>"><b><?= $h($order['MaKeHoach']) ?></b></a></div></div>
        <div class="field"><label>Nhà cung cấp</label>
            <div><?= $h($order['TenNCC']) ?><?= $order['DienThoaiNCC'] ? ' <small>· ' . $h($order['DienThoaiNCC']) . '</small>' : '' ?></div></div>
        <div class="field"><label>Ngày dự kiến nhận hàng</label><div><?= $h(date('d/m/Y', strtotime($order['NgayDuKienNhan']))) ?></div></div>
        <div class="field"><label>Người lập</label><div><?= $h($order['NguoiLap']) ?></div></div>
        <?php if ($order['NgayCapNhat']): ?>
            <div class="field"><label>Cập nhật gần nhất</label>
                <div><?= $h(date('d/m/Y H:i', strtotime($order['NgayCapNhat']))) ?> · <?= $h($order['NguoiCapNhat'] ?? '') ?></div></div>
        <?php endif; ?>
        <div class="field span2"><label>Ghi chú</label><div><?= $order['GhiChu'] ? nl2br($h($order['GhiChu'])) : '—' ?></div></div>
    </div>
</section>

<section class="panel">
    <div class="panel-title">Danh sách nguyên liệu đặt</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mã</th><th>Nguyên liệu</th><th>Đơn vị tính</th><th style="text-align:right">Số lượng đặt</th><th>Ghi chú</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><b><?= $h($it['MaHang']) ?></b></td>
                    <td><?= $h($it['TenHang']) ?></td>
                    <td><?= $h($it['DonViTinh']) ?></td>
                    <td style="text-align:right"><b><?= $num($it['SoLuongDat']) ?></b></td>
                    <td><?= $it['GhiChu'] ? $h($it['GhiChu']) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
