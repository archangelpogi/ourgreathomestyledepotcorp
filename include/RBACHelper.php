<?php
class RBACHelper
{
    private static ?PDO $pdo = null;

    public static function init(PDO $pdo): void { self::$pdo = $pdo; }

    public static function hasPermission(string $permission): bool
    {
        if (empty($_SESSION['user_id'])) return false;
        $role = $_SESSION['role'] ?? '';
        if (in_array($role, ['super_admin', 'Super Administrator', 'SuperAdmin'], true)) return true;
        return in_array($permission, self::getSessionPermissions(), true);
    }

    public static function requirePermission(string $permission, string $redirect = 'views/dashboard'): void
    {
        if (!self::hasPermission($permission)) {
            http_response_code(403);
            include __DIR__ . '/403.php';
            exit;
        }
    }

    public static function loadPermissionsToSession(int $userId): void
    {
        $_SESSION['permissions'] = self::getUserPermissions($userId);
    }

    public static function getSessionPermissions(): array
    {
        if (!isset($_SESSION['permissions'])) {
            $uid = (int)($_SESSION['user_id'] ?? 0);
            if ($uid > 0) self::loadPermissionsToSession($uid);
            else return [];
        }
        return $_SESSION['permissions'] ?? [];
    }

    public static function getUserPermissions(int $userId): array
    {
        if (!self::$pdo) return [];
        try {
            $sql = "
                SELECT DISTINCT p.permission_name
                FROM user_roles ur
                INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE ur.user_id = :uid
            ";
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
        } catch (PDOException $e) {
            error_log('RBAC error: ' . $e->getMessage());
            return [];
        }
    }

    public static function getSidebarMenu(int $userId): array
    {
        if (!self::$pdo) return [];
        $role = $_SESSION['role'] ?? '';
        $isSuper = in_array($role, ['super_admin', 'Super Administrator', 'SuperAdmin'], true);
        $perms = self::getSessionPermissions();

        $rows = self::$pdo->query("
            SELECT menu_name, icon, url, permission_required, module, section, sort_order
            FROM menu_items WHERE is_active = 1
            ORDER BY FIELD(section,'WORKSPACE','PEOPLE & UPDATES','ADMIN'), sort_order ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $menu = [];
        foreach ($rows as $r) {
            if ($isSuper || empty($r['permission_required']) || in_array($r['permission_required'], $perms, true)) {
                $menu[$r['section']][] = $r;
            }
        }
        return $menu;
    }
}