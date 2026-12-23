<?php
$menu = class_exists('RBACHelper')
    ? RBACHelper::getSidebarMenu((int)($_SESSION['user_id'] ?? 0))
    : [];

$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$currentUri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$u = function_exists('currentUser') ? currentUser() : [
    'name' => $_SESSION['user_name'] ?? 'User',
    'role_name' => $_SESSION['role_name'] ?? 'Staff',
];
$initials = strtoupper(substr(preg_replace('/\s+/', '', $u['name']) ?: 'OG', 0, 2));
?>
<aside class="portal-side" id="portalSide" aria-label="Portal navigation">
    <a href="<?= htmlspecialchars($root) ?>/views/dashboard" class="side-brand">
        <span class="side-brand-logo">
            <img src="<?= htmlspecialchars($root) ?>/images/ourgreathome_logo.jpeg" alt="Our Great Home Style">
        </span>
        <span class="side-brand-text">
            <strong>Our Great Home Style</strong>
            <span>Employee Portal</span>
        </span>
    </a>

    <?php foreach ($menu as $section => $items): ?>
        <div class="side-section"><?= htmlspecialchars($section) ?></div>
        <?php foreach ($items as $m): ?>
            <?php
                $url = preg_replace('/\.php$/', '', trim($m['url'], '/'));
                $fullPath = $root . '/' . $url;
                $isActive = str_ends_with($currentUri, $url)
                    || str_ends_with($currentUri, $url . '.php')
                    || ($url === 'views/announcements' && str_ends_with($currentUri, 'views/manage_announcements'));
            ?>
            <a class="side-link <?= $isActive ? 'active' : '' ?>"
               href="<?= htmlspecialchars($fullPath) ?>"
               title="<?= htmlspecialchars($m['menu_name']) ?>">
                <i class="bi <?= htmlspecialchars($m['icon']) ?>"></i>
                <span><?= htmlspecialchars($m['menu_name']) ?></span>
            </a>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <div class="side-foot">
        <div class="side-user">
            <span class="side-user-avatar"><?= htmlspecialchars($initials) ?></span>
            <div class="side-user-info">
                <strong><?= htmlspecialchars($u['name']) ?></strong>
                <span><?= htmlspecialchars($u['role_name']) ?></span>
            </div>
        </div>
    </div>
</aside>
<div class="portal-overlay" id="portalOverlay"></div>