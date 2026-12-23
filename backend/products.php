<?php
require_once __DIR__ . '/../include/Auth.php';
requireLogin();
RBACHelper::requirePermission('products_view');

require_once __DIR__ . '/../database/config.php';

$products = [];
$productCategories = [];
$editingProduct = null;
$productLoadError = false;
$categoriesLoadError = false;
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
$pageUrl = $root . '/views/products';
$messagesUrl = $root . '/views/messages';
$canCreateProducts = RBACHelper::hasPermission('products_create');
$canEditProducts = RBACHelper::hasPermission('products_edit');
$canDeleteProducts = RBACHelper::hasPermission('products_delete');
$canViewMessages = RBACHelper::hasPermission('messages_view');
$maxProductImageSize = 5 * 1024 * 1024;

if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function product_store_uploaded_image($file, int $maxSize): ?array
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
    if ($file['size'] <= 0 || $file['size'] > $maxSize || !is_uploaded_file($file['tmp_name'])) {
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

    $uploadDir = __DIR__ . '/../views/uploads/products';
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

function product_remove_uploaded_image(?string $imageName): void
{
    if ($imageName === null || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $imageName)) {
        return;
    }

    $imagePath = __DIR__ . '/../views/uploads/products/' . $imageName;
    if (is_file($imagePath) && !unlink($imagePath)) {
        error_log('products.php could not remove image: ' . $imagePath);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrf = $_POST['csrf'] ?? '';
    if (!is_string($postedCsrf) || !hash_equals($_SESSION['csrf'], $postedCsrf)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expired. Please refresh and try again.'];
        header('Location: ' . $pageUrl);
        exit;
    }

    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $productId = (int)($_POST['id'] ?? 0);
    $backUrl = $action === 'update' && $productId > 0 ? $pageUrl . '?edit=' . $productId : $pageUrl;
    $requiredPermission = [
        'create' => 'products_create',
        'update' => 'products_edit',
        'toggle_status' => 'products_delete',
    ][$action] ?? null;
    $newImagePath = null;

    if ($requiredPermission === null || !RBACHelper::hasPermission($requiredPermission)) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'You do not have permission to perform this action.'];
        header('Location: ' . $backUrl);
        exit;
    }

    try {
        if ($action === 'toggle_status') {
            $stmt = $pdo->prepare("
                UPDATE products
                SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END
                WHERE id = ?
            ");
            $stmt->execute([$productId]);
            $_SESSION['flash'] = $stmt->rowCount() === 1
                ? ['type' => 'success', 'msg' => 'Product visibility updated.']
                : ['type' => 'error', 'msg' => 'Product not found or its status did not change.'];
        } else {
            $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
            $slugInput = is_string($_POST['slug'] ?? null) ? trim($_POST['slug']) : '';
            $shortDescription = is_string($_POST['short_description'] ?? null) ? trim($_POST['short_description']) : '';
            $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
            $specifications = is_string($_POST['specifications'] ?? null) ? trim($_POST['specifications']) : '';
            $categoryId = is_string($_POST['category_id'] ?? null) ? (int)$_POST['category_id'] : 0;
            $sortOrderRaw = is_string($_POST['sort_order'] ?? null) ? $_POST['sort_order'] : '';
            $sortOrder = filter_var($sortOrderRaw, FILTER_VALIDATE_INT);
            $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            $nameLength = preg_match_all('/./us', $name, $nameChars);
            $shortDescriptionLength = preg_match_all('/./us', $shortDescription, $shortDescriptionChars);
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $slugInput !== '' ? $slugInput : $name), '-'));

            if (
                $name === '' || $nameLength === false || $nameLength > 200 ||
                $slug === '' || strlen($slug) > 220 ||
                $shortDescriptionLength === false || $shortDescriptionLength > 255 ||
                $categoryId <= 0 || $sortOrder === false || $sortOrder < 0
            ) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'msg' => 'Enter a valid product name, category, and non-negative display order. The name must be 200 characters or fewer and the short description 255 characters or fewer.',
                ];
            } else {
                $stmt = $pdo->prepare('SELECT id FROM product_categories WHERE id = ? AND is_active = 1');
                $stmt->execute([$categoryId]);
                if (!$stmt->fetchColumn()) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Choose an existing product category.'];
                } else {
                    $stmt = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id <> ?');
                    $stmt->execute([$slug, $action === 'update' ? $productId : 0]);
                    if ($stmt->fetchColumn()) {
                        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'That product URL slug is already in use.'];
                    } else {
                        $currentProduct = null;
                        if ($action === 'update') {
                            $stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
                            $stmt->execute([$productId]);
                            $currentProduct = $stmt->fetch(PDO::FETCH_ASSOC);
                            if (!$currentProduct) {
                                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Product not found.'];
                            }
                        }

                        if ($action === 'create' || $currentProduct) {
                            $uploadedImage = product_store_uploaded_image($_FILES['image'] ?? null, $maxProductImageSize);
                            $newImagePath = $uploadedImage['path'] ?? null;
                            $removeImage = ($_POST['remove_image'] ?? '') === '1';
                            $imageName = $uploadedImage['name']
                                ?? ($action === 'update' && $removeImage ? null : ($currentProduct['image'] ?? null));

                            if ($action === 'create') {
                                $stmt = $pdo->prepare("
                                    INSERT INTO products
                                        (category_id, name, slug, short_description, description, specifications, image, is_featured, sort_order, is_active)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                                ");
                                $stmt->execute([
                                    $categoryId,
                                    $name,
                                    $slug,
                                    $shortDescription !== '' ? $shortDescription : null,
                                    $description !== '' ? $description : null,
                                    $specifications !== '' ? $specifications : null,
                                    $imageName,
                                    $isFeatured,
                                    $sortOrder,
                                    $isActive,
                                ]);
                                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Product added.'];
                            } else {
                                $stmt = $pdo->prepare("
                                    UPDATE products
                                    SET category_id = ?, name = ?, slug = ?, short_description = ?,
                                        description = ?, specifications = ?, image = ?, is_featured = ?,
                                        sort_order = ?, is_active = ?
                                    WHERE id = ?
                                ");
                                $stmt->execute([
                                    $categoryId,
                                    $name,
                                    $slug,
                                    $shortDescription !== '' ? $shortDescription : null,
                                    $description !== '' ? $description : null,
                                    $specifications !== '' ? $specifications : null,
                                    $imageName,
                                    $isFeatured,
                                    $sortOrder,
                                    $isActive,
                                    $productId,
                                ]);
                                if ($uploadedImage !== null || $removeImage) {
                                    product_remove_uploaded_image($currentProduct['image']);
                                }
                                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Product updated.'];
                            }
                            $newImagePath = null;
                        }
                    }
                }
            }
        }
    } catch (PDOException $e) {
        if ($newImagePath !== null && is_file($newImagePath) && !unlink($newImagePath)) {
            error_log('products.php could not remove unreferenced image: ' . $newImagePath);
        }
        error_log('products.php POST: ' . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'The product could not be saved. Please try again.'];
    } catch (RuntimeException $e) {
        if ($newImagePath !== null && is_file($newImagePath) && !unlink($newImagePath)) {
            error_log('products.php could not remove unreferenced image: ' . $newImagePath);
        }
        $_SESSION['flash'] = ['type' => 'error', 'msg' => $e->getMessage()];
    }

    header('Location: ' . $backUrl);
    exit;
}

if (isset($_GET['edit']) && (int)$_GET['edit'] > 0) {
    if (!$canEditProducts) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'You do not have permission to edit products.'];
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
            $stmt->execute([(int)$_GET['edit']]);
            $editingProduct = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            if (!$editingProduct) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Product not found.'];
            }
        } catch (PDOException $e) {
            error_log('products.php edit query: ' . $e->getMessage());
            $productLoadError = true;
        }
    }
}

try {
    $productCategories = $pdo->query('SELECT id, name, is_active FROM product_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')
        ->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('products.php categories query: ' . $e->getMessage());
    $categoriesLoadError = true;
}

try {
    $products = $pdo->query("
        SELECT p.id, p.category_id, p.name, p.slug, p.short_description,
               p.description, p.specifications, p.image, p.is_featured,
               p.sort_order, p.is_active, c.name AS category_name
        FROM products p
        LEFT JOIN product_categories c ON c.id = p.category_id
        ORDER BY p.sort_order ASC, p.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('products.php products query: ' . $e->getMessage());
    $productLoadError = true;
}
