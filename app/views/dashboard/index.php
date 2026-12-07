<?php
$waterUser = \Auth::user();
$waterName = htmlspecialchars((string)($waterUser['HoTen'] ?? 'bạn'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$waterRole = strtoupper(trim((string)($waterUser['MaVaiTro'] ?? '')));
$waterPerms = $waterUser['permissions'] ?? [];
$waterIsAdmin = $waterRole === 'ADMIN' || strtoupper(trim((string)($waterUser['TenVaiTro'] ?? ''))) === 'ADMIN';
$waterCan = static function (string $permission) use ($waterIsAdmin, $waterPerms): bool {
    return $waterIsAdmin || in_array($permission, $waterPerms, true);
};
$waterActions = [
    ['Tra cứu tồn kho', 'Xem số lượng hàng hóa hiện có', '/stock', 'TONKHO_XEM', '◫'],
    ['Lập phiếu xuất kho', 'Chọn yêu cầu và lô hàng theo FEFO', '/exports', 'XUATKHO_QUANLY', '↗'],
    ['Kế hoạch nguyên liệu', 'Lập và theo dõi kế hoạch sản xuất', '/plans', 'KEHOACH_XEM', '▦'],
    ['Lập biên bản kiểm kê', 'Đối chiếu số lượng thực tế', '/inventory-counts', 'KIEMKE_LAP', '☷'],
    ['Hàng lỗi / Trả về', 'Theo dõi và xử lý hàng lỗi', '/defects', 'HANGLOI_XEM', '△'],
    ['Báo cáo tồn kho', 'Xem tình hình tồn kho', '/inventory-report', 'TONKHO_XEM', '▥'],
    ['Quản lý đơn hàng', 'Theo dõi kế hoạch đặt hàng', '/orders', 'DONHANG_QUANLY', '▣'],
    ['Phê duyệt kế hoạch', 'Xem các kế hoạch chờ duyệt', '/approvals', 'KEHOACH_PHEDUYET', '✓'],
    ['Quản lý tài khoản', 'Tài khoản và phân quyền người dùng', '/accounts', 'TAIKHOAN_XEM', '♙'],
];
?>
<section class="water-dash-hero">
  <div class="water-hero-content">
    <p class="water-eyebrow">KHÔNG GIAN QUẢN LÝ KHO NƯỚC SUỐI</p>
    <h1>Xin chào, <?= $waterName ?> 👋</h1>
    <p>Theo dõi nghiệp vụ kho nước suối đóng chai tập trung. Chọn chức năng bên dưới để bắt đầu công việc.</p>
  </div>
  <div class="water-hero-symbol" aria-hidden="true">
    <svg viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg"><path d="M50 8C43 26 18 52 18 77c0 23 14 36 32 36s32-13 32-36C82 52 57 26 50 8Z"/><path d="M29 79c0 13 8 22 19 24" fill="none" stroke-linecap="round"/></svg>
  </div>
</section>

<div class="water-section-heading">
  <h2>Tình hình hàng lỗi và trả về</h2>
  <p>Số liệu hiện có trong hệ thống</p>
</div>
<div class="stat-grid">
  <div class="stat"><span class="stat-icon" aria-hidden="true">▤</span><div><small>Tổng phiếu hàng lỗi</small><strong><?= number_format((int)($stats['total'] ?? 0)) ?></strong></div></div>
  <div class="stat"><span class="stat-icon" aria-hidden="true">◷</span><div><small>Chờ duyệt</small><strong><?= number_format((int)($stats['pending'] ?? 0)) ?></strong></div></div>
  <div class="stat"><span class="stat-icon" aria-hidden="true">⚙</span><div><small>Đang xử lý</small><strong><?= number_format((int)($stats['processing'] ?? 0)) ?></strong></div></div>
  <div class="stat"><span class="stat-icon" aria-hidden="true">✓</span><div><small>Đã xử lý</small><strong><?= number_format((int)($stats['done'] ?? 0)) ?></strong></div></div>
</div>

<section class="water-action-section">
  <div class="water-section-heading">
    <h2>Nghiệp vụ thường dùng</h2>
    <p>Chỉ hiển thị các chức năng bạn được cấp quyền</p>
  </div>
  <div class="water-action-grid">
  <?php $waterCount = 0; foreach ($waterActions as [$label, $desc, $route, $perm, $icon]): ?>
    <?php if (!$waterCan($perm)) continue; $waterCount++; ?>
    <a class="water-action-card" href="<?= BASE_URL . htmlspecialchars($route, ENT_QUOTES, 'UTF-8') ?>">
      <span class="water-action-icon" aria-hidden="true"><?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?></span>
      <strong><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></strong>
      <small><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></small>
    </a>
  <?php endforeach; ?>
  <?php if ($waterCount === 0): ?>
    <div class="water-no-features">Chưa có nghiệp vụ nào được cấp quyền cho tài khoản này. Vui lòng liên hệ quản trị viên.</div>
  <?php endif; ?>
  </div>
</section>
