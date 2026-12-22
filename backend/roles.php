<?php
// ============================================================
// backend/roles.php — Role & Permission Management logic
// Pure processing + queries. Walang HTML.
// 100% dynamic: modules, actions, sections, roles — lahat galing DB.
// ============================================================
require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../include/RBACHelper.php';

$rolesList       = [];
$permissionsList = [];
$sectionsList    = [];   // [section => [module => ['meta'=>..., 'perms'=>[action=>perm_id]]]]
$actionsList     = [];   // distinct actions, DB order
$rolePermMap     = [];   // [role_id => [perm_id, ...]]
$roleUserMap     = [];   // [role_id => user_count]
$selectedRoleId  = 0;
$selectedRole    = null;

try {
    // ── Roles + counts (dynamic) ──
    $rolesList = $pdo->query("
        SELECT r.id, r.role_name, r.slug, r.description, r.is_system,
               (SELECT COUNT(*) FROM role_permissions rp WHERE rp.role_id = r.id) AS perm_count,
               (SELECT COUNT(*) FROM user_roles ur WHERE ur.role_id = r.id) AS user_count
        FROM roles r
        ORDER BY r.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── All permissions + menu meta (dynamic rows/columns) ──
    $permissionsList = $pdo->query("
        SELECT p.id, p.permission_name, p.module, p.action,
               COALESCE(m.menu_name, p.module) AS menu_name,
               COALESCE(m.icon, 'bi-key')      AS icon,
               COALESCE(m.section, 'OTHER')    AS section,
               COALESCE(m.sort_order, 999)     AS sort_order,
               m.id AS menu_id
        FROM permissions p
        LEFT JOIN menu_items m ON m.module = p.module
        ORDER BY FIELD(COALESCE(m.section,'OTHER'),'WORKSPACE','PEOPLE & UPDATES','ADMIN'),
                 COALESCE(m.sort_order, 999) ASC,
                 p.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Role → permission ids map ──
    foreach ($pdo->query("SELECT role_id, permission_id FROM role_permissions")->fetchAll(PDO::FETCH_ASSOC) as $rp) {
        $rolePermMap[(int)$rp['role_id']][] = (int)$rp['permission_id'];
    }

    // ── Role → user count map ──
    foreach ($rolesList as $r) {
        $roleUserMap[(int)$r['id']] = (int)$r['user_count'];
    }

} catch (Exception $e) {
    error_log('roles.php query: ' . $e->getMessage());
}

// ── Build dynamic matrix: sections → modules → actions ──
// Columns = distinct actions na ACTUALLY meron sa DB (walang hardcoded list)
$actionsList = [];
$sectionsList = [];
foreach ($permissionsList as $p) {
    $sec = $p['section'] ?: 'OTHER';
    $mod = $p['module'];
    $act = $p['action'];

    if (!in_array($act, $actionsList, true)) {
        $actionsList[] = $act;
    }

    if (!isset($sectionsList[$sec])) {
        $sectionsList[$sec] = [];
    }
    if (!isset($sectionsList[$sec][$mod])) {
        $sectionsList[$sec][$mod] = [
            'module'     => $mod,
            'menu_name'  => $p['menu_name'],
            'icon'       => $p['icon'],
            'sort_order' => (int)$p['sort_order'],
            'perms'      => [], // action => permission_id
        ];
    }
    $sectionsList[$sec][$mod]['perms'][$act] = (int)$p['id'];
}

// ── Selected role (GET ?role_id= or first role) ──
$selectedRoleId = isset($_GET['role_id']) ? (int)$_GET['role_id'] : 0;
if ($selectedRoleId <= 0 && !empty($rolesList)) {
    $selectedRoleId = (int)$rolesList[0]['id'];
}
foreach ($rolesList as $r) {
    if ((int)$r['id'] === $selectedRoleId) {
        $selectedRole = $r;
        break;
    }
}
if (!$selectedRole && !empty($rolesList)) {
    $selectedRole   = $rolesList[0];
    $selectedRoleId = (int)$selectedRole['id'];
}

// ── Handle POST actions ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    $backRoleId = (int)($_POST['role_id'] ?? 0);
    $redirect = $root . '/views/roles' . ($backRoleId > 0 ? '?role_id=' . $backRoleId : '');

    try {
        // Lahat ng write actions ay naka-gate sa roles_edit (walang roles_create/delete sa DB)
        if (!RBACHelper::hasPermission('roles_edit')) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'You do not have permission to modify roles.'];
            header('Location: ' . $redirect); exit;
        }

        // ── CREATE ROLE ──
        if ($action === 'create_role') {
            $name = trim($_POST['role_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            // Auto-slug (dynamic mula sa name)
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '_', $name), '_'));

            if ($name === '' || $slug === '') {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role name is required.'];
            } else {
                $dup = $pdo->prepare("SELECT id FROM roles WHERE role_name = ? OR slug = ?");
                $dup->execute([$name, $slug]);
                if ($dup->fetch()) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role name or slug already exists.'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO roles (role_name, slug, description, is_system) VALUES (?, ?, ?, 0)");
                    $stmt->execute([$name, $slug, $desc !== '' ? $desc : null]);
                    $newId = (int)$pdo->lastInsertId();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Role \"$name\" created."];
                    header('Location: ' . $root . '/views/roles?role_id=' . $newId); exit;
                }
            }
            header('Location: ' . $redirect); exit;
        }

        // ── EDIT ROLE (name + description; slug locked kung is_system) ──
        elseif ($action === 'edit_role') {
            $id   = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['role_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if ($id <= 0 || $name === '') {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role name is required.'];
            } else {
                $cur = $pdo->prepare("SELECT * FROM roles WHERE id = ?");
                $cur->execute([$id]);
                $role = $cur->fetch(PDO::FETCH_ASSOC);

                if (!$role) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role not found.'];
                } else {
                    // Check duplicate name (excluding self)
                    $dup = $pdo->prepare("SELECT id FROM roles WHERE role_name = ? AND id <> ?");
                    $dup->execute([$name, $id]);
                    if ($dup->fetch()) {
                        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role name already exists.'];
                    } else {
                        // Slug: kung is_system=1, hindi pwedeng baguhin
                        $newSlug = $role['slug'];
                        if ((int)$role['is_system'] === 0 && isset($_POST['slug']) && trim($_POST['slug']) !== '') {
                            $candidate = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '_', $_POST['slug']), '_'));
                            if ($candidate !== '' && $candidate !== $role['slug']) {
                                $dupSlug = $pdo->prepare("SELECT id FROM roles WHERE slug = ? AND id <> ?");
                                $dupSlug->execute([$candidate, $id]);
                                if ($dupSlug->fetch()) {
                                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Slug already exists.'];
                                    header('Location: ' . $redirect); exit;
                                }
                                $newSlug = $candidate;
                            }
                        }

                        $stmt = $pdo->prepare("UPDATE roles SET role_name = ?, slug = ?, description = ? WHERE id = ?");
                        $stmt->execute([$name, $newSlug, $desc !== '' ? $desc : null, $id]);
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Role \"$name\" updated."];

                        // Kung ang current user ay may ganitong role, i-refresh ang session perms
                        self_refresh_session_if_affected($pdo, $id);
                    }
                }
            }
            header('Location: ' . $redirect); exit;
        }

        // ── DELETE ROLE ──
        elseif ($action === 'delete_role') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid role.'];
            } else {
                $cur = $pdo->prepare("SELECT * FROM roles WHERE id = ?");
                $cur->execute([$id]);
                $role = $cur->fetch(PDO::FETCH_ASSOC);

                if (!$role) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role not found.'];
                } elseif ((int)$role['is_system'] === 1) {
                    $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'System roles cannot be deleted.'];
                } else {
                    $uc = $pdo->prepare("SELECT COUNT(*) FROM user_roles WHERE role_id = ?");
                    $uc->execute([$id]);
                    if ((int)$uc->fetchColumn() > 0) {
                        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Cannot delete role: it is still assigned to users.'];
                    } else {
                        $pdo->prepare("DELETE FROM roles WHERE id = ?")->execute([$id]);
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Role \"{$role['role_name']}\" deleted."];
                        header('Location: ' . $root . '/views/roles'); exit;
                    }
                }
            }
            header('Location: ' . $redirect); exit;
        }

        // ── SAVE PERMISSIONS ──
        elseif ($action === 'save_permissions') {
            $roleId   = (int)($_POST['role_id'] ?? 0);
            $permIds  = array_values(array_unique(array_map('intval', $_POST['perms'] ?? [])));

            if ($roleId <= 0) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid role.'];
            } else {
                $cur = $pdo->prepare("SELECT * FROM roles WHERE id = ?");
                $cur->execute([$roleId]);
                $role = $cur->fetch(PDO::FETCH_ASSOC);

                if (!$role) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Role not found.'];
                } elseif ($role['slug'] === 'super_admin') {
                    $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Super Administrator permissions cannot be modified.'];
                } else {
                    // Filter to existing permission IDs (dynamic validation)
                    $validIds = [];
                    if (!empty($permIds)) {
                        $ph = implode(',', array_fill(0, count($permIds), '?'));
                        $v = $pdo->prepare("SELECT id FROM permissions WHERE id IN ($ph)");
                        $v->execute($permIds);
                        $validIds = array_map('intval', $v->fetchAll(PDO::FETCH_COLUMN));
                    }

                    $pdo->beginTransaction();
                    $pdo->prepare("DELETE FROM role_permissions WHERE role_id = ?")->execute([$roleId]);
                    if (!empty($validIds)) {
                        $ins = $pdo->prepare("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
                        foreach ($validIds as $pid) {
                            $ins->execute([$roleId, $pid]);
                        }
                    }
                    $pdo->commit();

                    self_refresh_session_if_affected($pdo, $roleId);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Permissions saved for "' . $role['role_name'] . '".'];
                }
            }
            header('Location: ' . $redirect); exit;
        }

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('roles.php POST: ' . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Something went wrong. Please try again.'];
        header('Location: ' . $redirect); exit;
    }
}

/**
 * Kung ang current logged-in user ay may role na na-modify, i-refresh ang
 * cached permissions sa session para agad na-update ang sidebar/menus.
 */
function self_refresh_session_if_affected(PDO $pdo, int $roleId): void
{
    $uid = (int)($_SESSION['user_id'] ?? 0);
    if ($uid <= 0) return;

    $chk = $pdo->prepare("SELECT COUNT(*) FROM user_roles WHERE user_id = ? AND role_id = ?");
    $chk->execute([$uid, $roleId]);
    if ((int)$chk->fetchColumn() > 0) {
        RBACHelper::loadPermissionsToSession($uid);
    }
}