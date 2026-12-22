<?php
// ============================================================
// backend/users.php — User Management logic
// Walang HTML. Pure processing + queries.
// ============================================================
require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../include/RBACHelper.php';

$userStats = ['total' => 0, 'active' => 0, 'inactive' => 0];
$usersList = [];
$rolesList = [];
$departmentsList = [];
$branchesList = [];

try {
    $userStats['total']    = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $userStats['active']   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='Active'")->fetchColumn();
    $userStats['inactive'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='Inactive'")->fetchColumn();

    // Users + aggregated roles
    $usersList = $pdo->query("
        SELECT u.id, u.name, u.email, u.status, u.last_login,
               u.department_id, u.branch_id, u.must_change_password,
               GROUP_CONCAT(DISTINCT r.role_name ORDER BY r.id SEPARATOR ', ') AS role_names,
               GROUP_CONCAT(DISTINCT r.id ORDER BY r.id SEPARATOR ',') AS role_ids
        FROM users u
        LEFT JOIN user_roles ur ON ur.user_id = u.id
        LEFT JOIN roles r ON r.id = ur.role_id
        GROUP BY u.id
        ORDER BY u.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $rolesList       = $pdo->query("SELECT id, role_name, slug FROM roles ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $departmentsList = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    $branchesList    = $pdo->query("SELECT id, name FROM branches ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log('users.php query: ' . $e->getMessage());
}

// ── Handle POST actions ──
$formMessage = '';
$formType = '';
$editingUser = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    $redirect = $root . '/views/users';

    // ── Inline resolver: name → id, auto-create kung wala pa ──
    // (closure para hindi duplicate sa create/edit)
    $resolveOrCreate = function (string $table, string $raw) use ($pdo): ?int {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        // Numeric → verify existing ID
        if (ctype_digit($raw)) {
            $s = $pdo->prepare("SELECT id FROM {$table} WHERE id = ?");
            $s->execute([(int)$raw]);
            $found = $s->fetchColumn();
            return $found !== false ? (int)$found : null;
        }
        // Name → look up case-insensitive
        $s = $pdo->prepare("SELECT id FROM {$table} WHERE LOWER(name) = LOWER(?) LIMIT 1");
        $s->execute([$raw]);
        $found = $s->fetchColumn();
        if ($found !== false) {
            return (int)$found;
        }
        // Not found → auto-create
        if ($table === 'branches') {
            // branches may have NOT NULL sort_order; compute next value
            $ins = $pdo->prepare("INSERT INTO branches (name, sort_order) VALUES (?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM branches b2))");
        } else {
            $ins = $pdo->prepare("INSERT INTO {$table} (name) VALUES (?)");
        }
        $ins->execute([$raw]);
        return (int)$pdo->lastInsertId();
    };

    try {
        if ($action === 'create' && RBACHelper::hasPermission('users_create')) {
            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $roleIds  = array_map('intval', $_POST['roles'] ?? []);
            $status   = $_POST['status'] ?? 'Active';
            $mustChg  = isset($_POST['must_change_password']) ? 1 : 0;

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || empty($roleIds)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please fill in name, valid email, password (min 8 chars), and at least one role.'];
            } else {
                $dup = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $dup->execute([$email]);
                if ($dup->fetch()) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email already exists.'];
                } else {
                    $pdo->beginTransaction();
                    $deptId   = $resolveOrCreate('departments', $_POST['department_id'] ?? '');
                    $branchId = $resolveOrCreate('branches',    $_POST['branch_id'] ?? '');

                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, department_id, branch_id, status, must_change_password) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $deptId, $branchId, $status, $mustChg]);
                    $newId = (int)$pdo->lastInsertId();

                    $ins = $pdo->prepare("INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (?, ?)");
                    foreach ($roleIds as $rid) $ins->execute([$newId, $rid]);

                    $pdo->commit();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "User \"$name\" created successfully."];
                }
            }
            header('Location: ' . $redirect); exit;
        }

        elseif ($action === 'edit' && RBACHelper::hasPermission('users_edit')) {
            $id       = (int)($_POST['id'] ?? 0);
            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $roleIds  = array_map('intval', $_POST['roles'] ?? []);
            $status   = $_POST['status'] ?? 'Active';
            $mustChg  = isset($_POST['must_change_password']) ? 1 : 0;

            if ($id <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($roleIds)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please fill in required fields.'];
            } else {
                $isSuper = in_array($_SESSION['role'] ?? '', ['super_admin', 'Super Administrator'], true);
                $targetSuper = (int)$pdo->query("SELECT COUNT(*) FROM user_roles WHERE user_id = $id AND role_id = 1")->fetchColumn() > 0;
                if ($targetSuper && !$isSuper) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Only Super Administrator can edit another Super Administrator.'];
                } elseif ($password !== '' && strlen($password) < 8) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Password must be at least 8 characters.'];
                } else {
                    $pdo->beginTransaction();
                    $deptId   = $resolveOrCreate('departments', $_POST['department_id'] ?? '');
                    $branchId = $resolveOrCreate('branches',    $_POST['branch_id'] ?? '');

                    if ($password !== '') {
                        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password_hash=?, department_id=?, branch_id=?, status=?, must_change_password=? WHERE id=?");
                        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $deptId, $branchId, $status, $mustChg, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, department_id=?, branch_id=?, status=?, must_change_password=? WHERE id=?");
                        $stmt->execute([$name, $email, $deptId, $branchId, $status, $mustChg, $id]);
                    }

                    $pdo->prepare("DELETE FROM user_roles WHERE user_id = ?")->execute([$id]);
                    $ins = $pdo->prepare("INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (?, ?)");
                    foreach ($roleIds as $rid) $ins->execute([$id, $rid]);

                    $pdo->commit();
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "User \"$name\" updated successfully."];
                }
            }
            header('Location: ' . $redirect); exit;
        }

        elseif ($action === 'toggle_status' && RBACHelper::hasPermission('users_delete')) {
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)($_SESSION['user_id'] ?? 0)) {
                $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'You cannot deactivate your own account.'];
            } elseif ($id > 0) {
                $cur = $pdo->prepare("SELECT status FROM users WHERE id = ?");
                $cur->execute([$id]);
                $curStatus = $cur->fetchColumn();
                $newStatus = $curStatus === 'Active' ? 'Inactive' : 'Active';
                $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$newStatus, $id]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => "User status changed to $newStatus."];
            }
            header('Location: ' . $redirect); exit;
        }

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('users.php POST: ' . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Something went wrong. Please try again.'];
        header('Location: ' . $redirect); exit;
    }
}