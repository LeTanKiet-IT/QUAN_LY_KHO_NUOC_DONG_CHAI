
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
    }

    static function allow(string $permission): void
    {
        self::loginRequired();

        $u = self::user();

        $roleCode = strtoupper(trim((string)($u['MaVaiTro'] ?? '')));
        $roleName = strtoupper(trim((string)($u['TenVaiTro'] ?? '')));

        // Admin được toàn quyền
        if ($roleCode === 'ADMIN' || $roleName === 'ADMIN') {
            return;
        }

        // Quyền bổ sung theo vai trò
        $rolePermissions = [
            'NVKHO' => [
                'XUATKHO_QUANLY'
            ],

            'NVKHO_NL' => [
                'XUATKHO_QUANLY'
            ],

            'NVKHO_TP' => [
                'XUATKHO_QUANLY'
            ]
        ];

        $permissions = $u['permissions'] ?? [];

        // Bổ sung quyền theo vai trò
        if (isset($rolePermissions[$roleCode])) {
            $permissions = array_merge(
                $permissions,
                $rolePermissions[$roleCode]
            );
        }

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
