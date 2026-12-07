
<?php

$u = \Auth::user();

$f = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';

$role = strtoupper(trim($u['TenVaiTro'] ?? ''));
$isAdmin = ($role === 'ADMIN');

$permissions = $u['permissions'] ?? [];

$hasPermission = function (string $permission) use ($isAdmin, $permissions): bool {
    return $isAdmin || in_array($permission, $permissions, true);
};

?>

<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($title ?? APP_NAME) ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/ui-pro.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/water-ui.css?v=20261206">
</head>

<body>

<?php if (($layout ?? '') === 'auth') return; ?>

<header class="topbar">

    <a class="brand" href="<?= BASE_URL ?>/">
        <span class="brand-mark" aria-hidden="true">💧</span>
        KHO NƯỚC SUỐI ĐÓNG CHAI
    </a>

    <div class="top-user">

        <span class="avatar">
            <?= htmlspecialchars(mb_substr($u['HoTen'] ?? 'U', 0, 1)) ?>
        </span>

        <div class="uname">
            <b><?= htmlspecialchars($u['HoTen'] ?? '') ?></b>

            <small>
                <?= htmlspecialchars($u['TenVaiTro'] ?? '') ?>
            </small>
        </div>

    </div>

</header>

<div class="app-shell">

    <aside class="sidebar">

        <div class="nav-label">
            KHÔNG GIAN LÀM VIỆC
        </div>

        <!-- Trang chủ -->
        <a
            class="nav-link <?= str_ends_with($path, '/') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/">

            <span class="ico">⌂</span>
            <span class="nav-text">Trang chủ</span>

        </a>

                <!-- BEGIN UC_WAREHOUSE_MY_OANH -->
        <?php if (strtoupper(trim((string)($u['MaVaiTro'] ?? ''))) === 'ADMIN'): ?>
        <a class="nav-link <?= str_contains($path, '/warehouses') ? 'active' : '' ?>"
           href="<?= BASE_URL ?>/warehouses">
            <span class="ico" aria-hidden="true">▦</span>
            <span class="nav-text">Quản lý kho hàng</span>
        </a>
        <?php endif; ?>
        <!-- END UC_WAREHOUSE_MY_OANH -->

        <!-- Quản lý tài khoản: Admin -->
        <a
            class="nav-link <?= str_contains($path, 'accounts') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/accounts"
            <?= !$hasPermission('TAIKHOAN_XEM') ? 'data-denied="true"' : '' ?>>

            <span class="ico">♙</span>
            <span class="nav-text">Quản lý tài khoản</span>

        </a>

        <!-- Quản lý hàng lỗi / trả về -->
        <a
            class="nav-link <?= str_contains($path, 'defects') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/defects">

            <span class="ico">▤</span>
            <span class="nav-text">Hàng lỗi / Trả về</span>

        </a>

        <!-- Nhập kho: tất cả vai trò đều được vào giao diện danh sách -->
        <a
            class="nav-link <?= str_contains($path, 'imports') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/imports">

            <span class="ico">▤</span>
            <span class="nav-text">Nhập kho</span>

        </a>
        
        <!-- Lập phiếu xuất kho -->
        <a
            class="nav-link <?= str_contains($path, 'exports') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/exports"
            <?= !$hasPermission('XUATKHO_QUANLY') ? 'data-denied="true"' : '' ?>>

            <span class="ico">▤</span>
            <span class="nav-text">Lập phiếu xuất kho</span>

        </a>

        <!-- Kế hoạch nguyên liệu -->
        <a
            class="nav-link <?= str_contains($path, 'plans') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/plans"
            <?= !$hasPermission('KEHOACH_XEM') ? 'data-denied="true"' : '' ?>>

            <span class="ico">▤</span>
            <span class="nav-text">Kế hoạch nguyên liệu</span>

        </a>

        
    <!-- Tra cứu tồn kho -->
    <a class="nav-link <?= str_contains($path, '/stock') ? 'active' : '' ?>" href="<?= BASE_URL ?>/stock"
        <?= !$hasPermission('TONKHO_XEM') ? 'data-denied="true"' : '' ?>>
    <span class="ico">▤</span><span class="nav-text">Tra cứu tồn kho</span>
    </a>

    <!-- UC07 - Xem báo cáo tồn kho -->
    <a class="nav-link <?= str_contains($path, '/inventory-report') ? 'active' : '' ?>" href="<?= BASE_URL ?>/inventory-report"
        <?= !$hasPermission('BAOCAO_TON_XEM') ? 'data-denied="true"' : '' ?>>
        <span class="ico">▤</span><span class="nav-text">Báo cáo tồn kho</span>
    </a>

    <!-- Quản lý đơn hàng -->
    <a class="nav-link <?= str_contains($path, '/orders') ? 'active' : '' ?>" href="<?= BASE_URL ?>/orders"
        <?= !$hasPermission('DONHANG_QUANLY') ? 'data-denied="true"' : '' ?>>
        <span class="ico">▤</span><span class="nav-text">Quản lý đơn hàng</span>
    </a>
        <!-- FR08 - Phê duyệt kế hoạch nguyên liệu -->
    <a class="nav-link <?= str_contains($path, '/approvals') ? 'active' : '' ?>" href="<?= BASE_URL ?>/approvals"
        <?= !$hasPermission('KEHOACH_PHEDUYET') ? 'data-denied="true"' : '' ?>>
        <span class="ico">▤</span><span class="nav-text">Phê duyệt kế hoạch</span>
    </a>

    <!-- FR10 - Xuất file báo cáo -->
    <a class="nav-link <?= str_contains($path, '/reports') ? 'active' : '' ?>" href="<?= BASE_URL ?>/reports"
        <?= !$hasPermission('BAOCAO_XUAT') ? 'data-denied="true"' : '' ?>>
        <span class="ico">▤</span><span class="nav-text">Xuất file báo cáo</span>
    </a>
        <!-- Lập biên bản kiểm kê -->
        <a
            class="nav-link <?= str_contains($path, 'inventory-counts') ? 'active' : '' ?>"
            href="<?= BASE_URL ?>/inventory-counts"
            <?= !$hasPermission('KIEMKE_LAP') ? 'data-denied="true"' : '' ?>>

            <span class="ico">▤</span>
            <span class="nav-text">Lập biên bản kiểm kê</span>

        </a>
        <!-- UC09 - Xử lý chênh lệch kiểm kê -->
        <a class="nav-link <?= str_contains($path, '/inventory-discrepancies') ? 'active' : '' ?>" href="<?= BASE_URL ?>/inventory-discrepancies"
            <?= !$hasPermission('KIEMKE_XULY') ? 'data-denied="true"' : '' ?>>
            <span class="ico">▤</span><span class="nav-text">Xử lý chênh lệch kiểm kê</span>
        </a>
        <!--Kiểm định -->
        <a class="nav-link"
        href="<?= BASE_URL ?>/inspection" <?= !$hasPermission('KIEMDINH_QUANLY') ? 'data-denied="true"' : '' ?>>
            <span class="ico">▤</span>
            <span class="nav-text">Xem danh sách lô hàng chờ kiểm định</span>
        </a>
        <a class="nav-link"
        href="<?= BASE_URL ?>/inspection?mode=entry" <?= !$hasPermission('KIEMDINH_QUANLY') ? 'data-denied="true"' : '' ?>>
            <span class="ico">▤</span>
            <span class="nav-text">Nhập kết quả kiểm định</span>
        </a>
        <!-- Quản lí nguyên liệu -->
        <a href="<?= BASE_URL ?>/materials" class="nav-link" <?= !$hasPermission('NGUYENLIEU_QUANLY') ? 'data-denied="true"' : '' ?>>
            <span class="ico">▤</span>
            <span class="nav-text">Quản lí nguyên liệu </span>
        </a>
        <a href="<?= BASE_URL ?>/finished-goods" class="nav-link <?= str_contains($path, '/finished-goods') ? 'active' : '' ?>" <?= !$hasPermission('THANHPHAM_QUANLY') ? 'data-denied="true"' : '' ?>>
            <span class="ico">▤</span>
            <span class="nav-text">Quản lý thành phẩm</span>
        </a>
                <!-- BEGIN FR14_FR15_FR19_MY_OANH -->
        <?php if (($u['MaVaiTro'] ?? '') === 'ADMIN' || in_array('KHO_DIEUPHOI', $u['permissions'] ?? [], true)): ?>
        <a class="nav-link <?= str_contains($path, '/dispatch') ? 'active' : '' ?>" href="<?= BASE_URL ?>/dispatch">
            <span class="ico">⇄</span><span class="nav-text">Điều phối nhập / xuất kho</span>
        </a>
        <?php endif; ?>
        <?php if (($u['MaVaiTro'] ?? '') === 'ADMIN' || in_array('NHAPXUATTON_XEM', $u['permissions'] ?? [], true)): ?>
        <a class="nav-link <?= str_contains($path, '/movements') ? 'active' : '' ?>" href="<?= BASE_URL ?>/movements">
            <span class="ico">▥</span><span class="nav-text">Theo dõi Nhập - Xuất - Tồn</span>
        </a>
        <?php endif; ?>
        <!-- END FR14_FR15_FR19_MY_OANH -->

        <!-- Đăng xuất -->
        <div class="sidebar-bottom">

            <form
                method="post"
                action="<?= BASE_URL ?>/logout"
                onsubmit="return confirm('Bạn có chắc chắn muốn đăng xuất?')">

                <button class="nav-link" type="submit">

                    <span class="ico">⇥</span>
                    <span class="nav-text">Đăng xuất</span>

                </button>

            </form>

        </div>

    </aside>

    <main class="main">

        <!-- Thông báo -->
        <?php if ($f): ?>
            <div class="flash <?= htmlspecialchars($f['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($f['message'] ?? $f['text'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-denied="true"]').forEach(function (link) {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            alert('Bạn không có quyền truy cập chức năng này.');

        });

    });

});
</script>
