<?php
require_once __DIR__ . '/../../config/config.php';

$f = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102a46">
    <title>Đăng nhập | Quản lý kho nước đóng chai</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/ui-pro.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/auth-login-v2.css?v=2">
</head>
<body class="login-v2-body">
<div class="login-v2">
    <section class="login-v2-intro" aria-labelledby="login-intro-title">
        <div class="login-v2-brand">
            <span class="login-v2-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="5" y="7" width="22" height="21" rx="3" stroke="currentColor" stroke-width="2"/>
                    <path d="M5 13H27M11 7V13M20 7V13M11 18H16M11 23H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M12 3H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <span>ĐOM ĐÓM <small>HỆ THỐNG QUẢN LÝ KHO</small></span>
        </div>

        <div class="login-v2-intro-main">
            <span class="login-v2-eyebrow"><span class="login-v2-eyebrow-dot"></span> NỀN TẢNG QUẢN LÝ KHO HÀNG</span>
            <div class="login-v2-art" aria-hidden="true">
                <div class="login-v2-art-glow"></div>
                <div class="login-v2-warehouse">
                    <div class="login-v2-roof"></div>
                    <div class="login-v2-warehouse-body">
                        <span class="login-v2-window"></span><span class="login-v2-window"></span><span class="login-v2-window"></span>
                        <div class="login-v2-door"><span></span><span></span><span></span></div>
                    </div>
                    <div class="login-v2-ground"></div>
                </div>
                <div class="login-v2-tag login-v2-tag-a">✓ Kiểm soát tồn kho</div>
                <div class="login-v2-tag login-v2-tag-b">▤ Nhập · Xuất · Kiểm kê</div>
            </div>
            <h1 id="login-intro-title">Quản lý kho hàng<br><em>chính xác và hiệu quả.</em></h1>
            <p>Quản lý nhập – xuất – tồn, theo dõi lô hàng và kiểm kê trong một hệ thống tập trung, dễ thao tác.</p>
            <div class="login-v2-features">
                <span><i aria-hidden="true">✓</i> Dữ liệu đồng bộ</span>
                <span><i aria-hidden="true">✓</i> Phân quyền rõ ràng</span>
            </div>
        </div>
        <div class="login-v2-credit">© <?= date('Y') ?> Nhóm Đom Đóm <span>·</span> Đồ án Phát triển ứng dụng</div>
    </section>

    <main class="login-v2-side">
        <div class="login-v2-mobile-brand">ĐOM ĐÓM <span>· QUẢN LÝ KHO</span></div>
        <div class="login-v2-card">
            <div class="login-v2-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="4" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.8"/><path d="M9 11V9a3 3 0 0 1 6 0v2M8.5 11h7v6h-7v-6Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
            </div>
            <span class="login-v2-welcome">CHÀO MỪNG BẠN QUAY LẠI</span>
            <h2>Đăng nhập hệ thống</h2>
            <p class="login-v2-subtitle">Nhập thông tin tài khoản được cấp để tiếp tục công việc.</p>

            <?php if ($f): ?>
                <div class="flash <?= htmlspecialchars($f['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?>" role="alert">
                    <?= htmlspecialchars($f['text'] ?? $f['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/login" class="login-v2-form">
                <div class="login-v2-field">
                    <label for="username">Tên đăng nhập <span aria-hidden="true">*</span></label>
                    <input id="username" name="username" type="text" placeholder="Nhập tên đăng nhập" autocomplete="username" maxlength="120" required autofocus>
                </div>
                <div class="login-v2-field">
                    <div class="login-v2-label-row"><label for="password">Mật khẩu <span aria-hidden="true">*</span></label></div>
                    <div class="login-v2-password-wrap">
                        <input id="password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                        <button type="button" class="login-v2-eye" id="toggle-password" aria-label="Hiện mật khẩu" aria-pressed="false" title="Hiện/ẩn mật khẩu">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="2.8" stroke="currentColor" stroke-width="1.8"/></svg>
                        </button>
                    </div>
                </div>
                <button class="login-v2-submit" type="submit"><span>Đăng nhập</span><span aria-hidden="true">→</span></button>
            </form>
            <div class="login-v2-note"><span aria-hidden="true">ⓘ</span> Sử dụng tài khoản do quản trị viên cấp. Không chia sẻ mật khẩu của bạn.</div>
        </div>
        <p class="login-v2-bottom">Hệ thống quản lý kho nước đóng chai <span>·</span> Nhóm Đom Đóm</p>
    </main>
</div>
<script>
(function () {
    var btn = document.getElementById('toggle-password');
    var input = document.getElementById('password');
    if (!btn || !input) return;
    btn.addEventListener('click', function () {
        var visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        btn.setAttribute('aria-pressed', visible ? 'true' : 'false');
        btn.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    });
}());
</script>
</body>
</html>
