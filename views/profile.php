<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();

$u = currentUser();
$pageTitle = 'My Profile';

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>
    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">
            <div class="p-card">
                <div class="p-card-title">My Profile</div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="top-user-avatar" style="width:64px;height:64px;font-size:1.4rem;border-radius:14px;">
                        <?= htmlspecialchars(strtoupper(substr(preg_replace('/\s+/', '', $u['name']) ?: 'U', 0, 2))) ?>
                    </span>
                    <div>
                        <h2 class="h5 mb-1"><?= htmlspecialchars($u['name']) ?></h2>
                        <div class="text-muted" style="font-size:.86rem"><?= htmlspecialchars($u['role_name']) ?></div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input class="form-control" value="<?= htmlspecialchars($u['email']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Role</label>
                        <input class="form-control" value="<?= htmlspecialchars($u['role_name']) ?>" readonly>
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">To update your profile details or password, contact your IT Administrator.</p>
            </div>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>