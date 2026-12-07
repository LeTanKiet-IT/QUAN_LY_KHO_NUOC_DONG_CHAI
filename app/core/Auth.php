
<?php

class Auth
{
    static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    static function loginRequired(): void
    {
        if (!self::user()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        static $checked = false;
        if (!$checked) {
            $checked = true;
            $u = self::user();
            $stmt = Database::conn()->prepare("SELECT t.MaVaiTro,t.TrangThai,v.TenVaiTro,v.TrangThai AS VaiTroTrangThai FROM tai_khoan t JOIN vai_tro v ON v.MaVaiTro=t.MaVaiTro WHERE t.MaTaiKhoan=?");
            $stmt->execute([$u['MaTaiKhoan']]);
            $row = $stmt->fetch();
            if (!$row || $row['TrangThai'] !== 'ACTIVE' || $row['VaiTroTrangThai'] !== 'ACTIVE') {
                unset($_SESSION['user']); header('Location: '.BASE_URL.'/login'); exit;
            }
            $_SESSION['user']['MaVaiTro'] = $row['MaVaiTro'];
            $_SESSION['user']['TenVaiTro'] = $row['TenVaiTro'];
            $_SESSION['user']['permissions'] = (new UserModel())->permissions($row['MaVaiTro']);
        }
    }

    static function csrf(string $scope): string
    {
        return $_SESSION['csrf_'.$scope] ??= bin2hex(random_bytes(32));
    }
    static function verifyCsrf(string $scope): void
    {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals(self::csrf($scope), $_POST['csrf'])) {
            http_response_code(403); exit('Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.');
        }
    }

    static function allow(string $permission): void
    {
        self::loginRequired();

        $u = self::user();

        $roleCode = strtoupper(trim((string)($u['MaVaiTro'] ?? '')));
        $roleName = strtoupper(trim((string)($u['TenVaiTro'] ?? '')));

        // Admin được toàn quyền
        if ($roleCode === 'ADMIN') {
            return;
        }

        $permissions = $u['permissions'] ?? [];

        // Kiểm tra quyền
        if (!in_array($permission, $permissions, true)) {
            http_response_code(403);

            require dirname(__DIR__) . '/views/errors/403.php';

            exit;
        }
    }

    static function log(
        ?string $id,
        string $action,
        string $obj = '',
        string $objId = '',
        string $note = ''
    ): void {
        try {
            $s = Database::conn()->prepare(
                'INSERT INTO lich_su_thao_tac
                (MaTaiKhoan,HanhDong,DoiTuong,MaDoiTuong,NoiDung)
                VALUES(?,?,?,?,?)'
            );

            $s->execute([
                $id,
                $action,
                $obj ?: null,
                $objId ?: null,
                $note ?: null
            ]);

        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }
}
