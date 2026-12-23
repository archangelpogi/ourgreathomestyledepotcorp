<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();

$announcementPageMode = 'manage';
require_once __DIR__ . '/../backend/announcements.php';

$pageTitle = 'Manage My Posts';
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
                    <h1 class="h3 mb-1">Manage my posts</h1>
                    <p class="text-muted mb-0">View, edit, or delete announcements you posted.</p>
                </div>
                <a class="btn-portal-outline btn" href="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/announcements">
                    <i class="bi bi-arrow-left me-1"></i> Back to announcements
                </a>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>" role="status">
                    <?= htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($myAnnouncementsLoadError): ?>
                <div class="alert alert-danger" role="alert">Your announcements could not be loaded. Please try again later.</div>
            <?php endif; ?>

            <?php if ($editingAnnouncement): ?>
                <div class="p-card mb-4">
                    <div class="p-card-title">
                        Edit announcement
                        <a class="btn-portal-outline btn btn-sm" href="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/manage_announcements">Cancel</a>
                    </div>
                    <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?= (int)$editingAnnouncement['id'] ?>">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="announcement-title" class="form-label fw-bold">Title</label>
                                <input id="announcement-title" class="form-control" type="text" name="title" maxlength="200" value="<?= htmlspecialchars($editingAnnouncement['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="announcement-type" class="form-label fw-bold">Type</label>
                                <select id="announcement-type" class="form-select" name="type" required>
                                    <?php foreach ($announcementTypes as $type): ?>
                                        <option value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>" <?= $editingAnnouncement['type'] === $type ? 'selected' : '' ?>><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="announcement-department" class="form-label fw-bold">Department</label>
                                <input id="announcement-department" class="form-control" type="text" name="department_name" maxlength="100" value="<?= htmlspecialchars($editingAnnouncement['department_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="announcement-excerpt" class="form-label fw-bold">Announcement</label>
                                <textarea id="announcement-excerpt" class="form-control" name="excerpt" rows="4" maxlength="5000" required><?= htmlspecialchars($editingAnnouncement['excerpt'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="announcement-image" class="form-label fw-bold">Photo <span class="text-muted fw-normal">(optional; upload to replace)</span></label>
                                <input id="announcement-image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">JPG, PNG, or WebP; maximum 5 MB.</div>
                                <?php if (!empty($editingAnnouncement['image'])): ?>
                                    <div class="mt-3">
                                        <img
                                            class="img-fluid rounded mb-2"
                                            src="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/uploads/announcements/<?= rawurlencode($editingAnnouncement['image']) ?>"
                                            alt="<?= htmlspecialchars($editingAnnouncement['title'], ENT_QUOTES, 'UTF-8') ?>"
                                            style="max-height:220px;width:100%;object-fit:contain;background:var(--warm-white)"
                                        >
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove-announcement-image" name="remove_image" value="1">
                                            <label class="form-check-label" for="remove-announcement-image">Remove current photo</label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <button class="btn-portal-gold" type="submit">
                                    <i class="bi bi-check2 me-1"></i> Save changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">My announcements</h2>
                <span class="text-muted small"><?= count($myAnnouncements) ?> total</span>
            </div>

            <?php if (!$myAnnouncementsLoadError && !$myAnnouncements): ?>
                <div class="p-card portal-empty">You haven't posted any announcements yet.</div>
            <?php elseif (!$myAnnouncementsLoadError): ?>
                <div class="d-grid gap-3">
                    <?php foreach ($myAnnouncements as $announcement): ?>
                        <article class="p-card">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    <span class="badge text-bg-light"><?= htmlspecialchars($announcement['type'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="badge <?= (int)$announcement['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                        <?= (int)$announcement['is_active'] === 1 ? 'Published' : 'Inactive' ?>
                                    </span>
                                </div>
                                <time class="text-muted small" datetime="<?= htmlspecialchars(date(DATE_ATOM, strtotime($announcement['publish_at'])), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(date('M j, Y g:i a', strtotime($announcement['publish_at'])), ENT_QUOTES, 'UTF-8') ?>
                                </time>
                            </div>
                            <?php if (!empty($announcement['image'])): ?>
                                <img
                                    class="img-fluid rounded mb-3"
                                    src="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/uploads/announcements/<?= rawurlencode($announcement['image']) ?>"
                                    alt="<?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    style="max-height:320px;width:100%;object-fit:contain;background:var(--warm-white)"
                                >
                            <?php endif; ?>
                            <h3 class="h5"><?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="mb-3" style="white-space:pre-wrap"><?= htmlspecialchars($announcement['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="d-flex align-items-center gap-2">
                                <a class="btn-portal-outline btn btn-sm" href="<?= htmlspecialchars($root, ENT_QUOTES, 'UTF-8') ?>/views/manage_announcements?edit=<?= (int)$announcement['id'] ?>">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form method="post" action="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>" onsubmit="return confirm('Delete this announcement? This cannot be undone.');">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$announcement['id'] ?>">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/../include/footer.php'; ?>
    </div>
</div>
