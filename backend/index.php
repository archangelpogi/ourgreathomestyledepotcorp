<?php
require_once __DIR__ . '/../database/config.php';

// Settings
$settings = [];
foreach ($pdo->query("SELECT setting_key, setting_value FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Branches (with lat/lng for Leaflet map)
$branches = $pdo->query("
    SELECT id, name, address, contact_number, hours, lat, lng
    FROM branches WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Services
$services = $pdo->query("
    SELECT id, icon, title, description, category
    FROM services WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Departments
$departments = $pdo->query("
    SELECT id, icon, name, description
    FROM departments WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Announcements
$announcements = $pdo->query("
    SELECT id, title, excerpt, type, department_name, publish_at
    FROM announcements
    WHERE is_active = 1 AND is_public = 1 AND publish_at <= NOW()
    ORDER BY publish_at DESC, id DESC LIMIT 3
")->fetchAll();

// Inquiry types
$inquiryTypes = $pdo->query("
    SELECT id, label, recipient
    FROM inquiry_types WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Product categories
$productCategories = $pdo->query("
    SELECT id, name, slug, icon, description
    FROM product_categories WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Products (no prices)
$products = $pdo->query("
    SELECT p.id, p.category_id, p.name, p.slug, p.short_description,
           p.description, p.specifications, p.image, p.is_featured,
           c.name AS category_name, c.slug AS category_slug
    FROM products p
    INNER JOIN product_categories c ON c.id = p.category_id
    WHERE p.is_active = 1 AND c.is_active = 1
    ORDER BY p.is_featured DESC, p.sort_order ASC, p.id ASC
")->fetchAll();

// Brands / suppliers
$brands = $pdo->query("
    SELECT id, name, logo, website, description
    FROM brands WHERE is_active = 1
    ORDER BY sort_order ASC, id ASC
")->fetchAll();

// Handle Contact / RFQ form submit
$formSuccess = '';
$formError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $type    = trim($_POST['inquiry_type'] ?? 'General Contact');
    $item    = trim($_POST['product_or_service'] ?? '');
    $branch  = !empty($_POST['branch_id']) ? (int)$_POST['branch_id'] : null;
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please fill in your name, a valid email, and your message.';
    } else {
        try {
            $ref = 'CAP-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $stmt = $pdo->prepare("
                INSERT INTO inquiries (reference_no, name, email, phone, company, inquiry_type, product_or_service, branch_id, message, ip_address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $ref, $name, $email, $phone, $company, $type, $item, $branch, $message,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            $formSuccess = "Thank you, {$name}! Your inquiry was submitted. Reference No: {$ref}.";
        } catch (Exception $e) {
            $formError = 'Could not submit inquiry. Please try again or contact us directly.';
        }
    }
}