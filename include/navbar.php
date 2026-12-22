<?php
$u = function_exists('currentUser') ? currentUser() : [
    'id'        => (int)($_SESSION['user_id'] ?? 0),
    'name'      => $_SESSION['user_name'] ?? 'User',
    'email'     => $_SESSION['email'] ?? '',
    'role'      => $_SESSION['role'] ?? 'staff',
    'role_name' => $_SESSION['role_name'] ?? 'Staff',
];
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$initials = strtoupper(substr(preg_replace('/\s+/', '', $u['name']) ?: 'U', 0, 2));

// Optional counters — safe kung existing ang tables
$unreadMessages = 0;
$unreadNotifs = 0;
if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $unreadMessages = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='New'")->fetchColumn();
    } catch (Exception $e) {}
}
?>
<header class="portal-top">
    <div class="portal-top-left">
        <button class="portal-toggle" id="portalToggle" aria-label="Toggle sidebar" aria-expanded="true" aria-controls="portalSide">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-date" id="topbarDate" aria-live="polite"></div>
    </div>

    <div class="portal-top-right">
        <!-- Messages -->
        <a href="<?= htmlspecialchars($root) ?>/views/messages"
           class="top-icon-btn" title="Messages / Inquiries" aria-label="Messages">
            <i class="bi bi-chat-dots"></i>
            <?php if ($unreadMessages > 0): ?>
                <span class="top-badge"><?= $unreadMessages > 99 ? '99+' : $unreadMessages ?></span>
            <?php endif; ?>
        </a>

        <!-- Notifications bell -->
        <button type="button" class="top-icon-btn" title="Notifications" aria-label="Notifications" id="topNotifBtn">
            <i class="bi bi-bell"></i>
            <?php if ($unreadNotifs > 0): ?>
                <span class="top-badge"><?= $unreadNotifs > 99 ? '9+' : $unreadNotifs ?></span>
            <?php endif; ?>
        </button>

        <!-- User profile dropdown -->
        <div class="dropdown">
            <button class="top-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="top-user-avatar"><?= htmlspecialchars($initials) ?></span>
                <span class="top-user-name"><?= htmlspecialchars($u['name']) ?></span>
                <i class="bi bi-caret-down-fill top-user-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end profile-menu">
                <li class="profile-head">
                    <div class="profile-name"><?= htmlspecialchars($u['name']) ?></div>
                    <?php if (!empty($u['email'])): ?>
                        <div class="profile-email"><?= htmlspecialchars($u['email']) ?></div>
                    <?php endif; ?>
                    <span class="profile-role"><?= htmlspecialchars($u['role_name']) ?></span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?= htmlspecialchars($root) ?>/views/profile">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-danger" href="<?= htmlspecialchars($root) ?>/backend/logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>
(function () {
    // Sidebar toggle (desktop collapse + mobile drawer)
    const toggle  = document.getElementById('portalToggle');
    const side    = document.getElementById('portalSide');
    const overlay = document.getElementById('portalOverlay');
    const shell   = document.querySelector('.portal-shell');

    function isMobile() { return window.innerWidth <= 900; }

    function setOpen(open) {
        if (isMobile()) {
            side?.classList.toggle('open', open);
            overlay?.classList.toggle('open', open);
        } else {
            side?.classList.toggle('collapsed', !open);
            shell?.classList.toggle('side-collapsed', !open);
            try { localStorage.setItem('caparal_sidebar', open ? '1' : '0'); } catch (e) {}
        }
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    // Restore collapsed state on desktop
    if (!isMobile()) {
        let saved = '1';
        try { saved = localStorage.getItem('caparal_sidebar') ?? '1'; } catch (e) {}
        if (saved === '0') setOpen(false);
    }

    toggle?.addEventListener('click', () => {
        if (isMobile()) {
            const open = !side.classList.contains('open');
            setOpen(open);
        } else {
            const open = side.classList.contains('collapsed');
            setOpen(open);
        }
    });
    overlay?.addEventListener('click', () => setOpen(false));
    side?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
        if (isMobile()) setOpen(false);
    }));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') setOpen(false);
    });

    // Live date & time
    const el = document.getElementById('topbarDate');
    function tick() {
        if (!el) return;
        const now = new Date();
        const dateStr = now.toLocaleDateString('en-US', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });
        const timeStr = now.toLocaleTimeString('en-US', {
            hour: 'numeric', minute: '2-digit'
        });
        el.innerHTML = `<span class="tb-date">${dateStr}</span><span class="tb-sep">•</span><span class="tb-time">${timeStr}</span>`;
    }
    tick();
    setInterval(tick, 30000);
})();
</script>