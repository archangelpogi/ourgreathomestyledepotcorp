<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('dashboard_view');

require_once __DIR__ . '/../backend/dashboard.php';

$pageTitle = 'Dashboard';

$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$userName = $_SESSION['user_name'] ?? 'User';
$today = date('l, F j, Y');

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>

    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">

            <!-- Welcome card -->
            <div class="p-card mb-4" style="border-top:4px solid var(--gold)">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h2 class="h5 mb-1"><?= htmlspecialchars($greeting) ?>, <?= htmlspecialchars($userName) ?>!</h2>
                        <p class="mb-0 text-muted" style="font-size:.9rem">Here's an overview of your workspace today.</p>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-muted">Today</div>
                        <div class="fw-bold" style="color:var(--navy);font-size:.9rem"><?= $today ?></div>
                    </div>
                </div>
            </div>

            <!-- KPI cards (permission-filtered) -->
            <div class="row g-3 mb-4">
                <?php
                $cards = [
                    ['label' => 'Announcements', 'value' => $stats['announcements'], 'icon' => 'bi-megaphone', 'perm' => 'announcements_view'],
                    ['label' => 'Products',      'value' => $stats['products'],      'icon' => 'bi-box-seam',  'perm' => 'products_view'],
                    ['label' => 'Services',      'value' => $stats['services'],      'icon' => 'bi-tools',     'perm' => 'services_view'],
                    ['label' => 'Branches',      'value' => $stats['branches'],      'icon' => 'bi-geo-alt',   'perm' => 'branches_view'],
                    ['label' => 'New Inquiries', 'value' => $stats['messages'],      'icon' => 'bi-chat-dots', 'perm' => 'messages_view'],
                    ['label' => 'Active Users',  'value' => $stats['users'],         'icon' => 'bi-people',    'perm' => 'users_view'],
                ];
                $visibleCards = array_filter($cards, fn($c) => RBACHelper::hasPermission($c['perm']));
                ?>
                <?php if ($visibleCards): ?>
                    <?php foreach ($visibleCards as $c): ?>
                        <div class="col-sm-6 col-xl-4">
                            <div class="kpi-card">
                                <div class="kpi-icon"><i class="bi <?= $c['icon'] ?>"></i></div>
                                <div>
                                    <div class="kpi-label"><?= htmlspecialchars($c['label']) ?></div>
                                    <div class="kpi-value"><?= (int)$c['value'] ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="p-card portal-empty">
                            <i class="bi bi-info-circle" style="font-size:1.5rem;display:block;margin-bottom:6px"></i>
                            Walang available na dashboard metrics para sa iyong role.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Inquiries (permission-filtered) -->
            <?php if (RBACHelper::hasPermission('messages_view')): ?>
            <div class="p-card">
                <div class="p-card-title">
                    <span>Recent Inquiries</span>
                    <a href="<?= htmlspecialchars($root) ?>/views/messages" class="btn-portal-outline btn btn-sm">
                        View all <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="p-table">
                        <thead>
                            <tr>
                                <th>Reference #</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($recentInquiries)): foreach ($recentInquiries as $r): ?>
                            <?php
                            $status = strtolower($r['status'] ?? 'new');
                            $badgeClass = match (true) {
                                $status === 'new' => 'badge-new',
                                str_contains($status, 'pending') => 'badge-pending',
                                in_array($status, ['active','approved','completed','resolved'], true) => 'badge-active',
                                in_array($status, ['rejected','inactive','closed'], true) => 'badge-rejected',
                                default => 'badge-new',
                            };
                            ?>
                            <tr>
                                <td><code style="font-size:.78rem"><?= htmlspecialchars($r['reference_no']) ?></code></td>
                                <td><?= htmlspecialchars($r['name']) ?></td>
                                <td><?= htmlspecialchars($r['inquiry_type']) ?></td>
                                <td><span class="badge-status <?= $badgeClass ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="portal-empty">
                                        <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:6px"></i>
                                        No inquiries yet.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>