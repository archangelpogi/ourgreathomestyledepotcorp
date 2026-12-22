<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('users_view');

require_once __DIR__ . '/../backend/users.php';

$pageTitle = 'Users';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');

// Pop flash (isang beses lang)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editingUser = null;
$editingRoleIds = [];
$deptName = '';
$branchName = '';

if ($editId > 0) {
    foreach ($usersList as $u) {
        if ((int)$u['id'] === $editId) {
            $editingUser = $u;
            $editingRoleIds = array_map('intval', explode(',', $u['role_ids'] ?? ''));
            break;
        }
    }
    if ($editingUser) {
        if (!empty($editingUser['department_id'])) {
            foreach ($departmentsList as $d) {
                if ((int)$d['id'] === (int)$editingUser['department_id']) { $deptName = $d['name']; break; }
            }
        }
        if (!empty($editingUser['branch_id'])) {
            foreach ($branchesList as $b) {
                if ((int)$b['id'] === (int)$editingUser['branch_id']) { $branchName = $b['name']; break; }
            }
        }
    }
}

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>
    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="h5 mb-1">User Management</h2>
                    <p class="text-muted mb-0" style="font-size:.9rem">Manage employee accounts and their roles.</p>
                </div>
                <?php if (RBACHelper::hasPermission('users_create')): ?>
                    <a href="<?= htmlspecialchars($root) ?>/views/users?new=1" class="btn-portal-gold">
                        <i class="bi bi-person-plus"></i> Add User
                    </a>
                <?php endif; ?>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="kpi-card">
                        <div class="kpi-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="kpi-label">Total Users</div>
                            <div class="kpi-value"><?= $userStats['total'] ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background:#E6F4EA;color:var(--success)"><i class="bi bi-person-check"></i></div>
                        <div>
                            <div class="kpi-label">Active</div>
                            <div class="kpi-value"><?= $userStats['active'] ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background:#FBE9EB;color:var(--danger)"><i class="bi bi-person-x"></i></div>
                        <div>
                            <div class="kpi-label">Inactive</div>
                            <div class="kpi-value"><?= $userStats['inactive'] ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-card">
                <div class="p-card-title"><span>All Users</span></div>
                <div class="table-responsive">
                    <table class="p-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($usersList)): foreach ($usersList as $u): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="top-user-avatar" style="width:32px;height:32px;border-radius:8px;font-size:.75rem;">
                                            <?= htmlspecialchars(strtoupper(substr(preg_replace('/\s+/', '', $u['name']) ?: 'U', 0, 2))) ?>
                                        </span>
                                        <div>
                                            <strong><?= htmlspecialchars($u['name']) ?></strong>
                                            <div class="small text-muted">ID #<?= (int)$u['id'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <?php foreach (explode(',', $u['role_names'] ?? '') as $roleName): if (trim($roleName) === '') continue; ?>
                                        <span class="badge-status" style="background:var(--gold-tint);color:var(--navy);margin-right:4px;">
                                            <?= htmlspecialchars(trim($roleName)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <span class="badge-status <?= $u['status'] === 'Active' ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= htmlspecialchars($u['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $u['last_login'] ? date('M d, Y g:i A', strtotime($u['last_login'])) : '<span class="text-muted">Never</span>' ?>
                                </td>
                                <td class="text-end">
                                    <?php if (RBACHelper::hasPermission('users_edit')): ?>
                                        <a href="<?= htmlspecialchars($root) ?>/views/users?edit=<?= (int)$u['id'] ?>" class="btn-portal-outline btn btn-sm me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (RBACHelper::hasPermission('users_delete') && (int)$u['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                                        <form method="POST" class="d-inline" data-toggle-status data-name="<?= htmlspecialchars($u['name']) ?>">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                            <button type="submit" class="btn-portal-outline btn btn-sm" title="Activate/Deactivate">
                                                <i class="bi <?= $u['status'] === 'Active' ? 'bi-person-x' : 'bi-person-check' ?>"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="6"><div class="portal-empty">No users found.</div></td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>

<?php if (isset($_GET['new']) || $editingUser): ?>
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST" id="userForm">
                <div class="modal-header" style="border-bottom:1px solid var(--border);padding:18px 22px;">
                    <h5 class="modal-title mb-0"><?= $editingUser ? 'Edit User' : 'Add New User' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:22px;">
                    <input type="hidden" name="action" value="<?= $editingUser ? 'edit' : 'create' ?>">
                    <?php if ($editingUser): ?>
                        <input type="hidden" name="id" value="<?= (int)$editingUser['id'] ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Full Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editingUser['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Email Address *</label>
                            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($editingUser['email'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">
                                <?= $editingUser ? 'New Password (leave blank to keep)' : 'Temporary Password *' ?>
                            </label>
                            <input type="text" name="password" class="form-control" <?= $editingUser ? '' : 'required' ?> minlength="8" placeholder="Minimum 8 characters">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Status</label>
                            <select name="status" class="form-select">
                                <option value="Active" <?= ($editingUser['status'] ?? 'Active') === 'Active' ? 'selected' : '' ?>>Active</option>
                                <option value="Inactive" <?= ($editingUser['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Department</label>
                            <input type="text" name="department_id" class="form-control" list="deptList"
                                   placeholder="Type or select department..."
                                   value="<?= htmlspecialchars($deptName) ?>">
                            <datalist id="deptList">
                                <?php foreach ($departmentsList as $d): ?>
                                    <option value="<?= htmlspecialchars($d['name']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                            <div class="form-text" style="font-size:.72rem;">Type a new name to auto-create.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Branch</label>
                            <input type="text" name="branch_id" class="form-control" list="branchList"
                                   placeholder="Type or select branch..."
                                   value="<?= htmlspecialchars($branchName) ?>">
                            <datalist id="branchList">
                                <?php foreach ($branchesList as $b): ?>
                                    <option value="<?= htmlspecialchars($b['name']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                            <div class="form-text" style="font-size:.72rem;">Type a new name to auto-create.</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Roles * (select one or more)</label>
                            <div class="row g-2">
                                <?php foreach ($rolesList as $r): ?>
                                    <div class="col-md-6">
                                        <div class="form-check p-2 border rounded-2" style="border-color:var(--border)!important">
                                            <input class="form-check-input" type="checkbox" name="roles[]" value="<?= (int)$r['id'] ?>"
                                                   id="role<?= (int)$r['id'] ?>"
                                                   <?= in_array((int)$r['id'], $editingRoleIds, true) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="role<?= (int)$r['id'] ?>">
                                                <?= htmlspecialchars($r['role_name']) ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="must_change_password" id="mustChg"
                                       <?= !empty($editingUser['must_change_password']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="mustChg" style="font-size:.86rem;">
                                    Require password change on next login
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 22px;">
                    <a href="<?= htmlspecialchars($root) ?>/views/users" class="btn-portal-outline btn">Cancel</a>
                    <button type="submit" class="btn-portal-gold" id="userSubmitBtn">
                        <i class="bi bi-check2"></i> <?= $editingUser ? 'Update User' : 'Create User' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('userModal');
    if (modalEl) new bootstrap.Modal(modalEl, { backdrop: 'static' }).show();
    const form = document.getElementById('userForm');
    const btn = document.getElementById('userSubmitBtn');
    if (form && btn) {
        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
        });
    }
});
</script>
<?php endif; ?>

<!-- SweetAlert2 (confirm only) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    // Toastify flash message
    const flash = <?= json_encode($flash) ?>;
    if (flash && flash.msg) {
        const colors = {
            success: '#198754',
            error:   '#DC3545',
            warning: '#D99A16',
            info:    '#101B3B'
        };
        Toastify({
            text: flash.msg,
            duration: 3200,
            gravity: 'top',
            position: 'right',
            close: true,
            stopOnFocus: true,
            style: {
                background: colors[flash.type] || colors.info,
                borderRadius: '10px',
                boxShadow: '0 8px 24px rgba(16,27,59,.18)',
                fontFamily: "'DM Sans', system-ui, sans-serif",
                fontWeight: '600',
                fontSize: '.86rem',
                padding: '14px 18px'
            }
        }).showToast();
    }

    // SweetAlert2 confirm para sa toggle status
    document.querySelectorAll('form[data-toggle-status]').forEach(form => {
        form.addEventListener('submit', e => {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            const name = form.dataset.name || 'this user';
            Swal.fire({
                icon: 'question',
                title: 'Toggle user status?',
                html: `Are you sure you want to activate/deactivate<br><strong>${name}</strong>?`,
                showCancelButton: true,
                confirmButtonText: 'Yes, toggle',
                confirmButtonColor: '#101B3B',
                cancelButtonColor: '#6B7280'
            }).then(result => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = '1';
                    form.submit();
                }
            });
        });
    });
})();
</script>