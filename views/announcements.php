<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();

$announcementPageMode = 'feed';
require_once __DIR__ . '/../backend/announcements.php';

$pageTitle = 'Announcements';
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../include/header.php';
?>
<div class="portal-shell">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>

    <div class="portal-main">
        <?php include __DIR__ . '/../include/navbar.php'; ?>

        <div class="portal-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h1 class="h3 mb-1">Announcements</h1>
                    <p class="text-muted mb-0">Post an update for everyone in the employee portal.</p>
                </div>
                <a class="btn-portal-outline btn" href="<?= htmlspecialchars($manageUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <i class="bi bi-collection me-1"></i> Manage my posts
                </a>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>" role="status">
                    <?= htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($announcementLoadError): ?>
                <div class="alert alert-danger" role="alert">Announcements could not be loaded. Please try again later.</div>
            <?php endif; ?>

            <div class="p-card mb-4">
                <div class="p-card-title">Post an announcement</div>
                <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="create">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="announcement-title" class="form-label fw-bold">Title</label>
                            <input id="announcement-title" class="form-control" type="text" name="title" maxlength="200" required>
                        </div>
                        <div class="col-md-4">
                            <label for="announcement-type" class="form-label fw-bold">Type</label>
                            <select id="announcement-type" class="form-select" name="type" required>
                                <?php foreach ($announcementTypes as $type): ?>
                                    <option value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="announcement-department" class="form-label fw-bold">Department</label>
                            <input id="announcement-department" class="form-control" type="text" name="department_name" maxlength="100" required>
                        </div>
                        <div class="col-12">
                            <label for="announcement-excerpt" class="form-label fw-bold">Announcement</label>
                            <textarea id="announcement-excerpt" class="form-control" name="excerpt" rows="4" maxlength="5000" required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="announcement-image" class="form-label fw-bold">Photo <span class="text-muted fw-normal">(optional)</span></label>
                            <input id="announcement-image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, or WebP; maximum 5 MB.</div>
                        </div>
                        <div class="col-12">
                            <button class="btn-portal-gold" type="submit">
                                <i class="bi bi-megaphone me-1"></i> Post announcement
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Latest announcements for everyone</h2>
                <span class="text-muted small"><?= count($announcements) ?> total</span>
            </div>

            <?php if (!$announcements && !$announcementLoadError): ?>
                <div class="p-card portal-empty">No announcements have been posted yet.</div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach ($announcements as $announcement): ?>
                        <article class="p-card">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <span class="badge text-bg-light"><?= htmlspecialchars($announcement['type'], ENT_QUOTES, 'UTF-8') ?></span>
                                <time class="text-muted small" datetime="<?= htmlspecialchars(date(DATE_ATOM, strtotime($announcement['publish_at'])), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(date('M j, Y g:i a', strtotime($announcement['publish_at'])), ENT_QUOTES, 'UTF-8') ?>
                                </time>
                            </div>
                            <?php if (!empty($announcement['image'])): ?>
                                <img
                                    class="img-fluid rounded mb-3"
                                    src="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/uploads/announcements/<?= rawurlencode($announcement['image']) ?>"
                                    alt="<?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    style="max-height:420px;width:100%;object-fit:contain;background:var(--warm-white)"
                                >
                            <?php endif; ?>
                            <h3 class="h5"><?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="mb-2" style="white-space:pre-wrap"><?= htmlspecialchars($announcement['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="text-muted small"><?= htmlspecialchars($announcement['department_name'], ENT_QUOTES, 'UTF-8') ?></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>
