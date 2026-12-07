<?php
/**
 * Giao diện đăng nhập – Kho nước suối đóng chai / Nhóm Đom Đóm.
 * Chỉ thay đổi HTML/CSS/JS, giữ nguyên POST /login và name username/password.
 */
require_once __DIR__ . '/../../config/config.php';

$f = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$flashType = in_array(($f['type'] ?? ''), ['error', 'success', 'info'], true) ? $f['type'] : 'info';
$flashText = (string) ($f['text'] ?? $f['message'] ?? '');
$base = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075592">
    <meta name="description" content="Đăng nhập hệ thống quản lý kho nước suối đóng chai – nhập xuất tồn, quản lý lô và hạn sử dụng.">
    <title>Đăng nhập | Quản lý kho nước suối đóng chai</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/app.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/water-login.css?v=20261206b">
</head>
<body class="wl-body">
<main class="wl-shell">
    <section class="wl-hero" aria-label="Giới thiệu hệ thống quản lý kho nước suối đóng chai">
        <div class="wl-hero-inner">
            <div class="wl-brand">
                <span class="wl-brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M26 5c-3 8-15 21-15 30a15 15 0 0 0 30 0C41 26 29 13 26 5Z" fill="#F8FFFF"/>
                        <path d="M18 36c1 5 6 8 12 7" stroke="#6ADBEF" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </span>
                <div class="wl-brand-name">
                    <strong>QUẢN LÝ KHO NƯỚC SUỐI ĐÓNG CHAI</strong>
                    <span>HỆ THỐNG QUẢN LÝ KHO · NHÓM ĐOM ĐÓM</span>
                </div>
            </div>

            <div class="wl-hero-copy">
                <div class="wl-kicker"><span class="wl-kicker-dot"></span> GIẢI PHÁP QUẢN LÝ KHO TRỰC QUAN</div>
                <h1>Hệ thống quản lý kho <em>nước suối đóng chai</em></h1>
                <span class="wl-heading-underline" aria-hidden="true"></span>
                <p>Theo dõi nhập – xuất – tồn kho, quản lý lô hàng và hạn sử dụng một cách <strong>chính xác, nhanh chóng, dễ sử dụng.</strong></p>
                <div class="wl-pills" aria-label="Nghiệp vụ nổi bật">
                    <span class="wl-pill">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 17l9 5 9-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Quản lý tồn kho
                    </span>
                    <span class="wl-pill">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4v16m3-16v16m4-16v16m2-16v16m4-16v16m3-16v16m2-16v16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        Theo dõi lô hàng
                    </span>
                    <span class="wl-pill">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M7 2v6M17 2v6M3 10h18M8 15h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        Kiểm soát HSD
                    </span>
                </div>
            </div>
        </div>

        <div class="wl-art" aria-hidden="true">
            <img src="<?= $base ?>/assets/water-login-scene.webp" alt="" width="885" height="427" fetchpriority="high">
        </div>

        <p class="wl-hero-footer">© <?= date('Y') ?> · Nhóm Đom Đóm · Đồ án Phát triển ứng dụng</p>
    </section>

    <section class="wl-login-zone" aria-labelledby="wl-heading">
        <div class="wl-zone-glow wl-zone-glow-one" aria-hidden="true"></div>
        <div class="wl-zone-glow wl-zone-glow-two" aria-hidden="true"></div>

        <div class="wl-card">
            <div class="wl-card-head">
                <span class="wl-card-mark" aria-hidden="true">
                    <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M26 5c-3 8-15 21-15 30a15 15 0 0 0 30 0C41 26 29 13 26 5Z" fill="#fff"/>
                        <path d="M18 36c1 5 6 8 12 7" stroke="#76E2F2" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </span>
                <strong>QUẢN LÝ KHO NƯỚC SUỐI ĐÓNG CHAI</strong>
                <span class="wl-card-head-rule"></span>
            </div>

            <div class="wl-card-intro">
                <h2 id="wl-heading">Chào mừng trở lại</h2>
                <p>Đăng nhập để truy cập các nghiệp vụ quản lý kho theo vai trò được cấp.</p>
            </div>

            <?php if ($f && $flashText !== ''): ?>
                <div class="wl-flash wl-flash-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                    <?= htmlspecialchars($flashText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="wl-form" method="post" action="<?= $base ?>/login">
                <div class="wl-field">
                    <label for="username">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="7.5" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M5 20v-2.5a7 7 0 0 1 14 0V20H5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        Tên đăng nhập <span aria-hidden="true">*</span>
                    </label>
                    <input id="username" name="username" type="text" placeholder="Nhập tên đăng nhập" autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="100" required autofocus>
                </div>
                <div class="wl-field">
                    <label for="password">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.8"/></svg>
                        Mật khẩu <span aria-hidden="true">*</span>
                    </label>
                    <div class="wl-password-field">
                        <input id="password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                        <button type="button" id="wl-toggle-pass" class="wl-password-toggle" aria-label="Hiện mật khẩu" aria-pressed="false" title="Hiện mật khẩu">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12S6.1 6.5 12 6.5s9.5 5.5 9.5 5.5-3.6 5.5-9.5 5.5S2.5 12 2.5 12Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.8"/><path class="wl-eye-slash" d="m4 20 16-16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                </div>
                <button class="wl-submit" type="submit">Đăng nhập <span aria-hidden="true">→</span></button>
            </form>

            <div class="wl-secure-note">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2 20 5v6c0 5.5-3.5 9.2-8 11-4.5-1.8-8-5.5-8-11V5l8-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Tài khoản được bảo vệ. Vui lòng không chia sẻ thông tin đăng nhập cho người khác.</span>
            </div>
        </div>
        <p class="wl-mobile-foot">© <?= date('Y') ?> Nhóm Đom Đóm · Hệ thống quản lý kho nước suối</p>
    </section>
</main>
<script src="<?= $base ?>/assets/water-login.js?v=20261206b" defer></script>
</body>
</html>
