<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('messages_view');

require_once __DIR__ . '/../backend/messages.php';

$pageTitle = 'Messages / Inquiries';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>

    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">
            <div class="mb-4">
                <h1 class="h3 mb-1">Messages / Inquiries</h1>
                <p class="text-muted mb-0">Review recent inquiries received by the business.</p>
            </div>

            <?php if ($productContext !== ''): ?>
                <div class="alert alert-info" role="status">
                    Product selected: <strong><?= htmlspecialchars($productContext, ENT_QUOTES, 'UTF-8') ?></strong>.
                    This opens the inbox with product context; it does not submit an inquiry.
                </div>
            <?php endif; ?>

            <?php if ($messagesLoadError): ?>
                <div class="alert alert-danger" role="alert">Messages could not be loaded. Please try again later.</div>
            <?php elseif (!$messages): ?>
                <div class="p-card portal-empty">There are no inquiries yet.</div>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Recent inquiries</h2>
                    <span class="small text-muted">Showing up to 200</span>
                </div>

                <?php foreach ($messages as $message): ?>
                    <?php
                    $status = $message['status'] ?? 'New';
                    $statusClass = match ($status) {
                        'New' => 'text-bg-primary',
                        'In Progress' => 'text-bg-warning',
                        'Resolved' => 'text-bg-success',
                        'Closed' => 'text-bg-secondary',
                        default => 'text-bg-secondary',
                    };
                    $timestamp = strtotime($message['created_at']);
                    ?>
                    <article class="p-card mb-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h2 class="h6 mb-1"><?= htmlspecialchars($message['reference_no'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <div class="small text-muted">
                                    <?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?>
                                    &middot;
                                    <?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php if (!empty($message['company'])): ?>
                                        &middot; <?= htmlspecialchars($message['company'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                    <?php if (!empty($message['phone'])): ?>
                                        &middot; <?= htmlspecialchars($message['phone'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span>
                                <div class="small text-muted mt-1">
                                    <?= $timestamp !== false ? date('M j, Y g:i A', $timestamp) : htmlspecialchars($message['created_at'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </div>
                        </div>

                        <div class="small text-muted mb-2">
                            <strong><?= htmlspecialchars($message['inquiry_type'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <?php if (!empty($message['product_or_service'])): ?>
                                &middot; <?= htmlspecialchars($message['product_or_service'], ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </div>
                        <p class="mb-0" style="white-space:pre-wrap"><?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>
