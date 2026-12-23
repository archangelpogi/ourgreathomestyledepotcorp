<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('messages_view');

require_once __DIR__ . '/../backend/messages.php';

$pageTitle = 'Messages / Inquiries';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$employeeEmail = filter_var(currentUser()['email'], FILTER_VALIDATE_EMAIL);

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
                    $visitorEmail = filter_var($message['email'], FILTER_VALIDATE_EMAIL);
                    $composeParams = [
                        'view' => 'cm',
                        'fs' => '1',
                        'to' => $visitorEmail ?: '',
                        'su' => 'Re: ' . $message['reference_no'],
                        'body' => "Hello {$message['name']},\n\nThank you for your inquiry.\n\nReference: {$message['reference_no']}",
                    ];
                    if ($employeeEmail !== false) {
                        $composeParams['authuser'] = $employeeEmail;
                    }
                    $gmailComposeUrl = 'https://mail.google.com/mail/?' . http_build_query($composeParams, '', '&', PHP_QUERY_RFC3986);
                    ?>
                    <article class="p-card mb-3">
                        <details>
                            <summary class="mb-3" style="cursor:pointer">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h2 class="h6 mb-1"><?= htmlspecialchars($message['reference_no'], ENT_QUOTES, 'UTF-8') ?></h2>
                                        <div class="small text-muted">
                                            <?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?>
                                            &middot;
                                            <?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <span class="small text-primary">Open inquiry</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></span>
                                        <div class="small text-muted mt-1">
                                            <?= $timestamp !== false ? date('M j, Y g:i A', $timestamp) : htmlspecialchars($message['created_at'], ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    </div>
                                </div>
                            </summary>

                            <div class="border-top pt-3">
                                <div class="small text-muted mb-2">
                                    <strong><?= htmlspecialchars($message['inquiry_type'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <?php if (!empty($message['product_or_service'])): ?>
                                        &middot; <?= htmlspecialchars($message['product_or_service'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($message['company']) || !empty($message['phone'])): ?>
                                    <div class="small text-muted mb-2">
                                        <?php if (!empty($message['company'])): ?>
                                            <?= htmlspecialchars($message['company'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php endif; ?>
                                        <?php if (!empty($message['company']) && !empty($message['phone'])): ?>&middot;<?php endif; ?>
                                        <?php if (!empty($message['phone'])): ?>
                                            <?= htmlspecialchars($message['phone'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <p class="mb-3" style="white-space:pre-wrap"><?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if ($visitorEmail !== false): ?>
                                    <a class="btn-portal-gold btn btn-sm" href="<?= htmlspecialchars($gmailComposeUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
                                        <i class="bi bi-envelope me-1"></i> Email visitor
                                    </a>
                                <?php endif; ?>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>
