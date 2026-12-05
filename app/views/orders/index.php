<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$qs = fn(int $p) => BASE_URL . '/orders?' . http_build_query(['q' => $q, 'status' => $status, 'page' => $p]);
?>
<div class="page-heading">
    <div>
        <h1>Quản lý đơn đặt hàng</h1>
        <p>Lập đơn đặt nguyên liệu từ kế hoạch đã được phê duyệt và theo dõi trạng thái đơn.</p>
    </div>
    <a class="btn btn-primary" href="<?= BASE_URL ?>/orders/create">＋ Tạo đơn mới</a>
</div>

<section class="panel">
    <form class="filters" method="get" action="<?= BASE_URL ?>/orders">
        <div class="field search">
            <label for="q">Tìm kiếm</label>
            <input class="input" id="q" type="text" name="q" value="<?= $h($q) ?>" placeholder="Mã đơn, kế hoạch nguồn hoặc nhà cung cấp...">
        </div>
        <div class="field">
            <label for="status">Trạng thái</label>
            <select class="select" id="status" name="status">
                <option value="">Tất cả</option>
                <?php foreach (OrderModel::STATUS as $k => [$label]): ?>
                    <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $h($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label>&nbsp;</label>
            <button class="btn btn-primary" type="submit">Tìm kiếm / Lọc</button>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mã đơn hàng</th><th>Ngày đặt</th><th>Kế hoạch nguyên liệu</th><th>Nhà cung cấp</th>
                    <th>Ngày dự kiến nhận</th><th>Số dòng</th><th>Trạng thái</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$items): ?>
                <tr><td colspan="8">Chưa có đơn đặt hàng nào phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($items as $r): [$label, $color] = OrderModel::STATUS[$r['TrangThai']] ?? [$r['TrangThai'], 'gray']; ?>
                <tr>
                    <td><b><?= $h($r['MaDonHang']) ?></b></td>
                    <td><?= $h(date('d/m/Y H:i', strtotime($r['NgayDat']))) ?></td>
                    <td><a href="<?= BASE_URL ?>/plans/detail?id=<?= urlencode($r['MaKeHoach']) ?>"><?= $h($r['MaKeHoach']) ?></a></td>
                    <td><?= $h($r['TenNCC']) ?></td>
                    <td><?= $h(date('d/m/Y', strtotime($r['NgayDuKienNhan']))) ?></td>
                    <td><?= (int)$r['SoDong'] ?></td>
                    <td><span class="badge <?= $color ?>"><?= $h($label) ?></span></td>
                    <td class="actions">
                        <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/orders/detail?id=<?= urlencode($r['MaDonHang']) ?>">Xem</a>
                        <?php if (in_array($r['TrangThai'], OrderModel::EDITABLE, true)): ?>
                            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/orders/edit?id=<?= urlencode($r['MaDonHang']) ?>">Sửa</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <div class="form-actions" style="justify-content:space-between;align-items:center">
            <span class="hint">Tổng <?= (int)$total ?> đơn · Trang <?= $page ?>/<?= $pages ?></span>
            <span>
                <?php if ($page > 1): ?><a class="btn btn-light btn-sm" href="<?= $qs($page - 1) ?>">‹ Trước</a><?php endif; ?>
                <?php if ($page < $pages): ?><a class="btn btn-light btn-sm" href="<?= $qs($page + 1) ?>">Sau ›</a><?php endif; ?>
            </span>
        </div>
    <?php endif; ?>
</section>
