/* Chỉ xử lý hiện/ẩn mật khẩu, không gửi dữ liệu ra ngoài. */
(function () {
    'use strict';
    const button = document.getElementById('wl-toggle-pass');
    const password = document.getElementById('password');
    if (!button || !password) return;
    button.addEventListener('click', function () {
        const willShow = password.type === 'password';
        password.type = willShow ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(willShow));
        button.setAttribute('aria-label', willShow ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        button.setAttribute('title', willShow ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    });
})();
