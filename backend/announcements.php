<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();

require_once __DIR__ . '/../database/config.php';

$announcementTypes = ['News', 'Promotion', 'Announcement'];
$announcements = [];
$myAnnouncements = [];
$editingAnnouncement = null;
$announcementLoadError = false;
$myAnnouncementsLoadError = false;
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$pageMode = ($announcementPageMode ?? '') === 'manage' ? 'manage' : 'feed';
$feedUrl = $root . '/views/announcements';
$manageUrl = $root . '/views/manage_announcements';
$pageUrl = $pageMode === 'manage' ? $manageUrl : $feedUrl;
$redirect = $pageUrl;
$userId = (int)$_SESSION['user_id'];
$maxImageSize = 5 * 1024 * 1024;

if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function announcement_store_uploaded_image($file, int $maxImageSize): ?array
{
    if ($file === null) {
        return null;
    }
    if (
        !is_array($file) ||
        !isset($file['error'], $file['size'], $file['tmp_name']) ||
        !is_int($file['error']) ||
        !is_int($file['size']) ||
        !is_string($file['tmp_name'])
    ) {
        throw new RuntimeException('The uploaded image could not be read. Please try again.');
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed. Choose an image under 5 MB and try again.');
    }
    if ($file['size'] <= 0 || $file['size'] > $maxImageSize || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Choose a valid image file under 5 MB.');
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    $mime = is_array($imageInfo) ? ($imageInfo['mime'] ?? null) : null;
    $imageExtensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!is_string($mime) || !isset($imageExtensions[$mime])) {
        throw new RuntimeException('Images must be JPG, PNG, or WebP files.');
    }

    $uploadDir = __DIR__ . '/../views/uploads/announcements';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('The image could not be saved. Please try again.');
    }

    $imageName = bin2hex(random_bytes(16)) . '.' . $imageExtensions[$mime];
    $imagePath = $uploadDir . '/' . $imageName;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
        throw new RuntimeException('The image could not be saved. Please try again.');
    }

    return ['name' => $imageName, 'path' => $imagePath];
}

function announcement_remove_image(?string $imageName): void
{
    if ($imageName === null || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $imageName)) {
        return;
    }

    $imagePath = __DIR__ . '/../views/uploads/announcements/' . $imageName;
    if (is_file($imagePath) && !unlink($imagePath)) {
        error_log('announcements.php could not remove image: ' . $imagePath);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrf = $_POST['csrf'] ?? '';
    if (!is_string($postedCsrf) || !hash_equals($_SESSION['csrf'], $postedCsrf)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expired. Please refresh and try again.'];
        header('Location: ' . $redirect);
        exit;
    }

    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $announcementId = (int)($_POST['id'] ?? 0);
    $backToForm = $action === 'update' && $announcementId > 0
        ? $redirect . '?edit=' . $announcementId
        : $redirect;
    $newImagePath = null;

    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('SELECT image FROM announcements WHERE id = ? AND created_by = ?');
            $stmt->execute([$announcementId, $userId]);
            $announcement = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$announcement) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Announcement not found or you cannot manage it.'];
            } else {
                $stmt = $pdo->prepare('DELETE FROM announcements WHERE id = ? AND created_by = ?');
                $stmt->execute([$announcementId, $userId]);
                if ($stmt->rowCount() === 1) {
                    announcement_remove_image($announcement['image']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Announcement deleted.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Announcement could not be deleted. Please try again.'];
                }
            }
        } elseif ($action === 'create' || $action === 'update') {
            $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
            $excerpt = is_string($_POST['excerpt'] ?? null) ? trim($_POST['excerpt']) : '';
            $type = is_string($_POST['type'] ?? null) ? $_POST['type'] : '';
            $department = is_string($_POST['department_name'] ?? null) ? trim($_POST['department_name']) : '';

            $titleLength = preg_match_all('/./us', $title, $titleChars);
            $excerptLength = preg_match_all('/./us', $excerpt, $excerptChars);
            $departmentLength = preg_match_all('/./us', $department, $departmentChars);
            if (
                $title === '' || $titleLength === false || $titleLength > 200 ||
                $excerpt === '' || $excerptLength === false || $excerptLength > 5000 ||
                $department === '' || $departmentLength === false || $departmentLength > 100 ||
                !in_array($type, $announcementTypes, true)
            ) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'msg' => 'Enter a title (up to 200 characters), announcement text (up to 5,000 characters), department (up to 100 characters), and a valid type.',
                ];
            } else {
                $currentAnnouncement = null;
                if ($action === 'update') {
                    $stmt = $pdo->prepare('SELECT image FROM announcements WHERE id = ? AND created_by = ?');
                    $stmt->execute([$announcementId, $userId]);
                    $currentAnnouncement = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (!$currentAnnouncement) {
                        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Announcement not found or you cannot manage it.'];
                    }
                }

                if ($action === 'create' || $currentAnnouncement) {
                    $uploadedImage = announcement_store_uploaded_image($_FILES['image'] ?? null, $maxImageSize);
                    $newImagePath = $uploadedImage['path'] ?? null;
                    $removeImage = ($_POST['remove_image'] ?? '') === '1';
                    $imageName = $uploadedImage['name']
                        ?? ($action === 'update' && $removeImage ? null : ($currentAnnouncement['image'] ?? null));

                    if ($action === 'create') {
                        $stmt = $pdo->prepare("
                            INSERT INTO announcements
                                (title, excerpt, type, department_name, image, created_by, publish_at, is_active, is_public)
                            VALUES (?, ?, ?, ?, ?, ?, NOW(), 1, 0)
                        ");
                        $stmt->execute([$title, $excerpt, $type, $department, $imageName, $userId]);
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Announcement posted for all signed-in portal users.'];
                    } else {
                        $stmt = $pdo->prepare("
                            UPDATE announcements
                            SET title = ?, excerpt = ?, type = ?, department_name = ?, image = ?
                            WHERE id = ? AND created_by = ?
                        ");
                        $stmt->execute([$title, $excerpt, $type, $department, $imageName, $announcementId, $userId]);
                        if ($uploadedImage !== null || $removeImage) {
                            announcement_remove_image($currentAnnouncement['image']);
                        }
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Announcement updated.'];
                    }
                    $newImagePath = null;
                }
            }
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid announcement action.'];
        }
    } catch (PDOException $e) {
        if ($newImagePath !== null && is_file($newImagePath) && !unlink($newImagePath)) {
            error_log('announcements.php could not remove unreferenced image: ' . $newImagePath);
        }
        error_log('announcements.php POST: ' . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'The announcement could not be saved. Please try again.'];
    } catch (RuntimeException $e) {
        if ($newImagePath !== null && is_file($newImagePath) && !unlink($newImagePath)) {
            error_log('announcements.php could not remove unreferenced image: ' . $newImagePath);
        }
        $_SESSION['flash'] = ['type' => 'error', 'msg' => $e->getMessage()];
    }

    header('Location: ' . $backToForm);
    exit;
}

if ($pageMode === 'manage') {
    $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
    if ($editId > 0) {
        try {
            $stmt = $pdo->prepare('SELECT id, title, excerpt, type, department_name, image FROM announcements WHERE id = ? AND created_by = ?');
            $stmt->execute([$editId, $userId]);
            $editingAnnouncement = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            if (!$editingAnnouncement) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Announcement not found or you cannot manage it.'];
            }
        } catch (PDOException $e) {
            error_log('announcements.php edit query: ' . $e->getMessage());
            $myAnnouncementsLoadError = true;
        }
    }

    try {
        $stmt = $pdo->prepare("
            SELECT id, title, excerpt, type, department_name, image, publish_at, is_active
            FROM announcements
            WHERE created_by = ?
            ORDER BY publish_at DESC, id DESC
        ");
        $stmt->execute([$userId]);
        $myAnnouncements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('announcements.php manage query: ' . $e->getMessage());
        $myAnnouncementsLoadError = true;
    }
} else {
    try {
        $announcements = $pdo->query("
            SELECT id, title, excerpt, type, department_name, image, publish_at
            FROM announcements
            WHERE is_active = 1 AND publish_at <= NOW()
            ORDER BY publish_at DESC, id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('announcements.php query: ' . $e->getMessage());
        $announcementLoadError = true;
    }
}
