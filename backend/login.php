<?php
require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../include/RBACHelper.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_name('ourgreathome_portal');
session_start();

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

$error = '';
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please refresh and try again.';
    } else {
        $password = $_POST['password'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        // Rate limit: 5 failed attempts in last 15 min
        try {
            $rl = $pdo->prepare("
                SELECT COUNT(*) FROM login_attempts
                WHERE (email = :email OR ip_address = :ip)
                  AND success = 0
                  AND attempted_at > (NOW() - INTERVAL 15 MINUTE)
            ");
            $rl->execute([':email' => $email, ':ip' => $ip]);
            if ((int)$rl->fetchColumn() >= 5) {
                $error = 'Too many failed attempts. Please try again after 15 minutes.';
            }
        } catch (Exception $e) { /* skip if table missing */ }

        if (!$error) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Incorrect email or password.';
                try {
                    $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (?,?,0)")
                        ->execute([$email, $ip]);
                } catch (Exception $e) {}
            } elseif ($user['status'] !== 'Active') {
                $error = 'Your account is inactive. Please contact IT Administrator.';
            } else {
                // Success
                try {
                    $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (?,?,1)")
                        ->execute([$email, $ip]);
                } catch (Exception $e) {}

                session_regenerate_id(true);
                $_SESSION['user_id']   = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['email']     = $user['email'];

                // Load roles (multi-role)
                $rStmt = $pdo->prepare("
                    SELECT r.slug, r.role_name
                    FROM user_roles ur
                    JOIN roles r ON r.id = ur.role_id
                    WHERE ur.user_id = ?
                    ORDER BY r.id ASC
                ");
                $rStmt->execute([$user['id']]);
                $roles = $rStmt->fetchAll(PDO::FETCH_ASSOC);

                $_SESSION['role']      = $roles[0]['slug'] ?? 'viewer';
                $_SESSION['role_name'] = implode(', ', array_column($roles, 'role_name')) ?: 'Staff';
                $_SESSION['roles']     = $roles;

                // Load permissions
                RBACHelper::init($pdo);
                RBACHelper::loadPermissionsToSession((int)$user['id']);

                // Update last login
                $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

                // Redirect to portal dashboard
                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                $base = preg_replace('#/backend$#', '', $base);
                header('Location: ' . $base . '/views/dashboard');
                exit;
            }
        }
    }
}