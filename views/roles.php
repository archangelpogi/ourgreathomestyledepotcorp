<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('roles_view');

require_once __DIR__ . '/../backend/roles.php';

$pageTitle = 'Roles & Permissions';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$canEdit = RBACHelper::hasPermission('roles_edit');
$isSuperSelected = ($selectedRole && $selectedRole['slug'] === 'super_admin');

$selectedPerms = $rolePermMap[$selectedRoleId] ?? [];
if ($isSuperSelected) {
    $selectedPerms = array_map(fn($p) => (int)$p['id'], $permissionsList);
}

include __DIR__ . '/../include/header.php';
?>
<style>
    /* ── ROLE MANAGEMENT — Fully Responsive ── */
    .rm-grid {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .rm-grid { grid-template-columns: 1fr; }
    }

    /* Left: role cards */
    .rm-roles-panel { padding: 0; overflow: visible; min-width: 0; }
    .rm-roles-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 16px; border-bottom: 1px solid var(--border);
    }
    .rm-roles-head h3 { font-size: .92rem; margin: 0; font-weight: 800; color: var(--navy); }
    .rm-count-badge {
        background: var(--warm-white); color: var(--navy);
        font-size: .7rem; font-weight: 700;
        padding: 2px 8px; border-radius: 50px;
        border: 1px solid var(--border);
    }

    /* Laging 1-column list (walang multi-column na pumuputol) */
    .rm-roles-list {
        padding: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .rm-role-card {
        display: block;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 12px;
        text-decoration: none;
        color: inherit;
        transition: border-color .18s, background .18s, box-shadow .18s;
        background: #fff;
        min-width: 0;
    }
    .rm-role-card:hover { border-color: var(--navy); box-shadow: var(--shadow-sm); }
    .rm-role-card.active {
        border-color: #16a34a;
        background: #F0FBF4;
        box-shadow: 0 0 0 3px rgba(22,163,74,.10);
    }
    .rm-role-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
    .rm-role-name { font-family: 'Manrope', sans-serif; font-weight: 800; color: var(--navy); font-size: .92rem; line-height: 1.2; }
    .rm-role-desc { font-size: .76rem; color: var(--muted); margin-top: 2px; }
    .rm-role-badges { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; flex-shrink: 0; }
    .rm-badge-perms {
        font-size: .66rem; font-weight: 700;
        background: #E6F4EA; color: #0f7a3d;
        padding: 2px 7px; border-radius: 50px;
        white-space: nowrap;
    }
    .rm-badge-users {
        font-size: .66rem; font-weight: 700;
        background: var(--warm-white); color: var(--charcoal);
        padding: 2px 7px; border-radius: 50px;
        border: 1px solid var(--border);
        white-space: nowrap;
    }
    .rm-role-actions { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }
    .rm-role-actions .btn { padding: 4px 10px; font-size: .72rem; border-radius: 6px; }
    .rm-role-actions .btn-danger-soft {
        border: 1px solid #f5c2c7; color: var(--danger); background: #fff;
    }
    .rm-role-actions .btn-danger-soft:hover { background: #FBE9EB; }
    .rm-role-actions .btn-danger-soft:disabled { opacity: .45; cursor: not-allowed; }

    /* Right: permission matrix */
    .rm-matrix-panel { padding: 0; overflow: visible; min-width: 0; }
    .rm-matrix-head {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 14px 16px; border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
    }
    .rm-matrix-title { display: flex; align-items: center; gap: 8px; font-weight: 800; color: var(--navy); font-size: .96rem; flex-wrap: wrap; }
    .rm-matrix-title .role-hl { color: #16a34a; }
    .rm-tools { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .rm-search {
        border: 1px solid var(--border); border-radius: 8px;
        padding: 6px 10px; font-size: .8rem; min-width: 170px;
        background: #fff; color: var(--charcoal);
    }
    .rm-search:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(16,27,59,.08); }
    .rm-tool-btn {
        border: 1px solid var(--border); background: #fff; color: var(--navy);
        border-radius: 8px; padding: 5px 10px; font-size: .76rem; font-weight: 700;
        cursor: pointer; transition: background .15s, border-color .15s;
    }
    .rm-tool-btn:hover { border-color: var(--navy); background: var(--warm-white); }
    .rm-tool-btn:disabled { opacity: .45; cursor: not-allowed; }

    /* Horizontal scroll wrapper — para hindi sumabog sa maliit na screen */
    .rm-matrix-scroll {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        max-width: 100%;
    }
    .rm-matrix-body {
        padding: 6px 16px 10px;
        min-width: 680px; /* sapat para sa module + 6 actions */
    }

    .rm-section { margin-top: 12px; }
    .rm-section-head {
        display: flex; align-items: center; justify-content: space-between;
        background: var(--warm-white);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 6px 10px;
        margin-bottom: 4px;
        gap: 8px;
        flex-wrap: wrap;
    }
    .rm-section-name {
        font-size: .68rem; font-weight: 800; letter-spacing: .08em;
        text-transform: uppercase; color: var(--navy);
        display: flex; align-items: center; gap: 6px;
    }
    .rm-section-actions { display: flex; gap: 4px; flex-shrink: 0; }
    .rm-mini-btn {
        border: 1px solid var(--border); background: #fff; color: var(--navy);
        border-radius: 50px; font-size: .62rem; font-weight: 700;
        padding: 2px 8px; cursor: pointer;
    }
    .rm-mini-btn:hover { border-color: var(--navy); background: var(--warm-white); }
    .rm-mini-btn:disabled { opacity: .45; cursor: not-allowed; }

    .rm-row {
        display: grid;
        grid-template-columns: minmax(170px, 1.4fr) repeat(var(--rm-cols), minmax(54px, 1fr));
        align-items: center;
        gap: 4px;
        padding: 8px 4px;
        border-bottom: 1px dashed var(--border);
    }
    .rm-row:last-child { border-bottom: none; }
    .rm-row.rm-hidden { display: none; }

    .rm-mod { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .rm-mod-icon {
        width: 26px; height: 26px; border-radius: 7px;
        background: var(--warm-white); color: var(--navy);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .85rem; flex-shrink: 0;
    }
    .rm-mod-text { min-width: 0; }
    .rm-mod-name {
        font-size: .8rem; font-weight: 700; color: var(--navy);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .rm-mod-slug { font-size: .64rem; color: var(--muted); }

    .rm-col-head {
        font-size: .62rem; font-weight: 800; letter-spacing: .06em;
        text-transform: uppercase; color: var(--muted);
        text-align: center;
    }
    .rm-cell {
        display: flex; align-items: center; justify-content: center;
    }
    .rm-cell input[type="checkbox"] {
        width: 16px; height: 16px; cursor: pointer;
        accent-color: #16a34a;
    }
    .rm-cell input[type="checkbox"]:disabled { cursor: not-allowed; opacity: .55; }
    .rm-cell.rm-empty::after {
        content: '—';
        color: var(--border);
        font-size: .7rem;
    }

    .rm-locked-note {
        margin: 10px 0 0;
        padding: 8px 12px;
        background: var(--gold-tint);
        border: 1px solid #f0d98a;
        border-radius: 8px;
        font-size: .78rem;
        color: #6b5200;
        display: flex; align-items: center; gap: 6px;
    }

    .rm-footer {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 12px 16px; border-top: 1px solid var(--border);
        flex-wrap: wrap;
        background: #fff;
    }
    .rm-selected-count { font-size: .8rem; color: var(--muted); font-weight: 600; }
    .rm-footer-actions { display: flex; gap: 6px; flex-wrap: wrap; }

    .rm-empty-state { padding: 32px 16px; text-align: center; color: var(--muted); font-size: .84rem; }

    /* Mobile tweaks */
    @media (max-width: 576px) {
        .rm-matrix-head { padding: 12px; }
        .rm-tools { width: 100%; }
        .rm-search { flex: 1 1 100%; min-width: 0; }
        .rm-footer { padding: 10px 12px; }
        .rm-roles-head { padding: 12px; }
    }
</style>

<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>
    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="h5 mb-1">Role Management</h2>
                    <p class="text-muted mb-0" style="font-size:.9rem">Create custom roles, assign permissions, and manage employee access.</p>
                </div>
                <?php if ($canEdit): ?>
                    <a href="<?= htmlspecialchars($root) ?>/views/roles?new=1" class="btn-portal-gold">
                        <i class="bi bi-plus-lg"></i> Create New Role
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($rolesList)): ?>
                <div class="p-card">
                    <div class="rm-empty-state">No roles found. Create one to get started.</div>
                </div>
            <?php else: ?>
            <div class="rm-grid">

                <!-- LEFT: ALL ROLES -->
                <div class="p-card rm-roles-panel">
                    <div class="rm-roles-head">
                        <h3>All Roles</h3>
                        <span class="rm-count-badge"><?= count($rolesList) ?></span>
                    </div>
                    <div class="rm-roles-list">
                        <?php foreach ($rolesList as $r):
                            $rid = (int)$r['id'];
                            $isActive = ($rid === $selectedRoleId);
                            $isSys = ((int)$r['is_system'] === 1);
                            $hasUsers = ((int)$r['user_count'] > 0);
                        ?>
                        <div class="rm-role-card <?= $isActive ? 'active' : '' ?>">
                            <a href="<?= htmlspecialchars($root) ?>/views/roles?role_id=<?= $rid ?>"
                               style="text-decoration:none;color:inherit;display:block;">
                                <div class="rm-role-top">
                                    <div style="min-width:0">
                                        <div class="rm-role-name"><?= htmlspecialchars($r['role_name']) ?></div>
                                        <div class="rm-role-desc"><?= htmlspecialchars($r['description'] ?: 'No description') ?></div>
                                    </div>
                                    <div class="rm-role-badges">
                                        <span class="rm-badge-perms">
                                            <i class="bi bi-key"></i> <?= (int)$r['perm_count'] ?> perms
                                        </span>
                                        <span class="rm-badge-users">
                                            <i class="bi bi-people"></i> <?= (int)$r['user_count'] ?> users
                                        </span>
                                    </div>
                                </div>
                            </a>
                            <div class="rm-role-actions">
                                <?php if ($canEdit): ?>
                                    <a href="<?= htmlspecialchars($root) ?>/views/roles?edit=<?= $rid ?>"
                                       class="btn btn-portal-outline">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" class="d-inline" data-delete-role data-name="<?= htmlspecialchars($r['role_name']) ?>">
                                        <input type="hidden" name="action" value="delete_role">
                                        <input type="hidden" name="id" value="<?= $rid ?>">
                                        <input type="hidden" name="role_id" value="<?= $selectedRoleId ?>">
                                        <button type="submit" class="btn btn-danger-soft"
                                            <?= ($isSys || $hasUsers) ? 'disabled' : '' ?>
                                            title="<?= $isSys ? 'System role — cannot delete' : ($hasUsers ? 'Still assigned to users' : 'Delete role') ?>">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- RIGHT: PERMISSION MATRIX -->
                <div class="p-card rm-matrix-panel">
                    <div class="rm-matrix-head">
                        <div class="rm-matrix-title">
                            <i class="bi bi-shield-check"></i>
                            Permissions for <span class="role-hl"><?= htmlspecialchars($selectedRole['role_name'] ?? '') ?></span>
                        </div>
                        <div class="rm-tools">
                            <input type="search" id="rmSearch" class="rm-search" placeholder="🔍 Search permissions...">
                            <button type="button" class="rm-tool-btn" id="rmAll" <?= ($isSuperSelected || !$canEdit) ? 'disabled' : '' ?>>All</button>
                            <button type="button" class="rm-tool-btn" id="rmNone" <?= ($isSuperSelected || !$canEdit) ? 'disabled' : '' ?>>None</button>
                        </div>
                    </div>

                    <form method="POST" id="rmForm">
                        <input type="hidden" name="action" value="save_permissions">
                        <input type="hidden" name="role_id" value="<?= $selectedRoleId ?>">

                        <div class="rm-matrix-scroll">
                            <div class="rm-matrix-body" id="rmBody" style="--rm-cols: <?= max(1, count($actionsList)) ?>;">
                                <?php if (empty($actionsList) || empty($sectionsList)): ?>
                                    <div class="rm-empty-state">No permissions defined in the database.</div>
                                <?php else: ?>

                                    <?php foreach ($sectionsList as $secName => $modules): ?>
                                        <div class="rm-section" data-section>
                                            <div class="rm-section-head">
                                                <div class="rm-section-name">
                                                    <i class="bi bi-folder2-open"></i> <?= htmlspecialchars($secName) ?>
                                                </div>
                                                <div class="rm-section-actions">
                                                    <button type="button" class="rm-mini-btn" data-sec-all <?= ($isSuperSelected || !$canEdit) ? 'disabled' : '' ?>>All</button>
                                                    <button type="button" class="rm-mini-btn" data-sec-none <?= ($isSuperSelected || !$canEdit) ? 'disabled' : '' ?>>None</button>
                                                </div>
                                            </div>

                                            <!-- Column headers -->
                                            <div class="rm-row" style="border-bottom:1px solid var(--border)">
                                                <div class="rm-col-head" style="text-align:left;padding-left:34px">Module</div>
                                                <?php foreach ($actionsList as $act): ?>
                                                    <div class="rm-col-head"><?= htmlspecialchars($act) ?></div>
                                                <?php endforeach; ?>
                                            </div>

                                            <?php foreach ($modules as $modKey => $mod): ?>
                                                <div class="rm-row" data-row data-module="<?= htmlspecialchars(strtolower($mod['menu_name'] . ' ' . $mod['module'])) ?>">
                                                    <div class="rm-mod">
                                                        <span class="rm-mod-icon"><i class="bi <?= htmlspecialchars($mod['icon']) ?>"></i></span>
                                                        <div class="rm-mod-text">
                                                            <div class="rm-mod-name"><?= htmlspecialchars($mod['menu_name']) ?></div>
                                                            <div class="rm-mod-slug"><?= htmlspecialchars($mod['module']) ?></div>
                                                        </div>
                                                    </div>
                                                    <?php foreach ($actionsList as $act):
                                                        $pid = $mod['perms'][$act] ?? null;
                                                        $checked = ($pid !== null && in_array((int)$pid, $selectedPerms, true));
                                                        $disabled = ($isSuperSelected || !$canEdit);
                                                    ?>
                                                        <div class="rm-cell <?= $pid === null ? 'rm-empty' : '' ?>">
                                                            <?php if ($pid !== null): ?>
                                                                <input type="checkbox"
                                                                       name="perms[]"
                                                                       value="<?= (int)$pid ?>"
                                                                       <?= $checked ? 'checked' : '' ?>
                                                                       <?= $disabled ? 'disabled' : '' ?>
                                                                       aria-label="<?= htmlspecialchars($mod['menu_name'] . ' ' . $act) ?>">
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>

                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($isSuperSelected): ?>
                            <div style="padding: 0 16px">
                                <div class="rm-locked-note">
                                    <i class="bi bi-lock-fill"></i>
                                    Super Administrator has full access. Permissions are locked and cannot be modified.
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="rm-footer">
                            <div class="rm-selected-count">
                                <span id="rmSelectedCount"><?= count($selectedPerms) ?></span> permissions selected
                            </div>
                            <div class="rm-footer-actions">
                                <a href="<?= htmlspecialchars($root) ?>/views/roles?role_id=<?= $selectedRoleId ?>"
                                   class="btn-portal-outline btn">Cancel</a>
                                <?php if ($canEdit && !$isSuperSelected): ?>
                                    <button type="submit" class="btn-portal-gold" id="rmSaveBtn">
                                        <i class="bi bi-check2-circle"></i> Save Permissions
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>

<!-- ── CREATE ROLE MODAL ── -->
<?php if (isset($_GET['new']) && $canEdit): ?>
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="create_role">
                <div class="modal-header" style="border-bottom:1px solid var(--border);padding:18px 22px;">
                    <h5 class="modal-title mb-0">Create New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:22px;">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Role Name *</label>
                        <input type="text" name="role_name" class="form-control" required maxlength="100" autofocus>
                        <div class="form-text" style="font-size:.72rem;">Slug ay auto-generate mula sa pangalan.</div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Description</label>
                        <textarea name="description" class="form-control" rows="2" maxlength="255"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 22px;flex-wrap:wrap;gap:8px;">
                    <a href="<?= htmlspecialchars($root) ?>/views/roles?role_id=<?= $selectedRoleId ?>" class="btn-portal-outline btn">Cancel</a>
                    <button type="submit" class="btn-portal-gold"><i class="bi bi-check2"></i> Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const m = document.getElementById('createRoleModal');
    if (m) new bootstrap.Modal(m, { backdrop: 'static' }).show();
});
</script>
<?php endif; ?>

<!-- ── EDIT ROLE MODAL ── -->
<?php
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editRole = null;
if ($editId > 0) {
    foreach ($rolesList as $r) {
        if ((int)$r['id'] === $editId) { $editRole = $r; break; }
    }
}
?>
<?php if ($editRole && $canEdit): ?>
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <form method="POST">
                <input type="hidden" name="action" value="edit_role">
                <input type="hidden" name="id" value="<?= (int)$editRole['id'] ?>">
                <input type="hidden" name="role_id" value="<?= $selectedRoleId ?>">
                <div class="modal-header" style="border-bottom:1px solid var(--border);padding:18px 22px;">
                    <h5 class="modal-title mb-0">Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:22px;">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Role Name *</label>
                        <input type="text" name="role_name" class="form-control" required maxlength="100"
                               value="<?= htmlspecialchars($editRole['role_name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Slug</label>
                        <input type="text" name="slug" class="form-control"
                               value="<?= htmlspecialchars($editRole['slug']) ?>"
                               <?= (int)$editRole['is_system'] === 1 ? 'disabled' : '' ?>>
                        <div class="form-text" style="font-size:.72rem;">
                            <?= (int)$editRole['is_system'] === 1
                                ? 'System role — slug cannot be changed.'
                                : 'Lowercase letters, numbers, underscores only.' ?>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold" style="font-size:.82rem;color:var(--navy)">Description</label>
                        <textarea name="description" class="form-control" rows="2" maxlength="255"><?= htmlspecialchars($editRole['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 22px;flex-wrap:wrap;gap:8px;">
                    <a href="<?= htmlspecialchars($root) ?>/views/roles?role_id=<?= $selectedRoleId ?>" class="btn-portal-outline btn">Cancel</a>
                    <button type="submit" class="btn-portal-gold"><i class="bi bi-check2"></i> Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const m = document.getElementById('editRoleModal');
    if (m) new bootstrap.Modal(m, { backdrop: 'static' }).show();
});
</script>
<?php endif; ?>

<!-- SweetAlert2 + Toastify scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    /* ── Flash toast ── */
    const flash = <?= json_encode($flash) ?>;
    if (flash && flash.msg) {
        const colors = { success: '#198754', error: '#DC3545', warning: '#D99A16', info: '#101B3B' };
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

    /* ── Permission matrix interactions ── */
    const form = document.getElementById('rmForm');
    if (!form) return;

    const body = document.getElementById('rmBody');
    const boxes = () => Array.from(body.querySelectorAll('input[type="checkbox"][name="perms[]"]'));
    const countEl = document.getElementById('rmSelectedCount');

    function updateCount() {
        const n = boxes().filter(b => b.checked).length;
        if (countEl) countEl.textContent = n;
    }

    // Global All / None
    const allBtn  = document.getElementById('rmAll');
    const noneBtn = document.getElementById('rmNone');
    if (allBtn) allBtn.addEventListener('click', () => { boxes().forEach(b => { if (!b.disabled) b.checked = true; }); updateCount(); });
    if (noneBtn) noneBtn.addEventListener('click', () => { boxes().forEach(b => { if (!b.disabled) b.checked = false; }); updateCount(); });

    // Per-section All / None
    body.addEventListener('click', e => {
        const sec = e.target.closest('[data-section]');
        if (!sec) return;
        if (e.target.matches('[data-sec-all]')) {
            sec.querySelectorAll('input[type="checkbox"][name="perms[]"]').forEach(b => { if (!b.disabled) b.checked = true; });
            updateCount();
        } else if (e.target.matches('[data-sec-none]')) {
            sec.querySelectorAll('input[type="checkbox"][name="perms[]"]').forEach(b => { if (!b.disabled) b.checked = false; });
            updateCount();
        }
    });

    // Individual checkbox change
    body.addEventListener('change', e => {
        if (e.target.matches('input[type="checkbox"][name="perms[]"]')) updateCount();
    });

    // Search filter
    const search = document.getElementById('rmSearch');
    if (search) {
        search.addEventListener('input', () => {
            const q = search.value.trim().toLowerCase();
            body.querySelectorAll('[data-section]').forEach(sec => {
                let anyVisible = false;
                sec.querySelectorAll('[data-row]').forEach(row => {
                    const text = (row.dataset.module || row.textContent || '').toLowerCase();
                    const match = q === '' || text.includes(q);
                    row.classList.toggle('rm-hidden', !match);
                    if (match) anyVisible = true;
                });
                sec.style.display = anyVisible ? '' : 'none';
            });
        });
    }

    // Submit loading state
    form.addEventListener('submit', () => {
        const btn = document.getElementById('rmSaveBtn');
        if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...'; }
    });

    /* ── Delete role confirm (SweetAlert2) ── */
    document.querySelectorAll('form[data-delete-role]').forEach(f => {
        f.addEventListener('submit', e => {
            if (f.dataset.confirmed === '1') return;
            e.preventDefault();
            const name = f.dataset.name || 'this role';
            Swal.fire({
                icon: 'warning',
                title: 'Delete role?',
                html: `Are you sure you want to delete <strong>${name}</strong>?<br><span style="font-size:.82rem;color:#6B7280">This cannot be undone.</span>`,
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                confirmButtonColor: '#DC3545',
                cancelButtonColor: '#6B7280'
            }).then(r => {
                if (r.isConfirmed) { f.dataset.confirmed = '1'; f.submit(); }
            });
        });
    });

    updateCount();
})();
</script>