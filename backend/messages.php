<?php
require_once __DIR__ . '/../database/config.php';

$messages = [];
$messagesLoadError = false;
$productContext = is_string($_GET['product'] ?? null) ? trim($_GET['product']) : '';
$productContext = substr($productContext, 0, 200);

try {
    $messages = $pdo->query("
        SELECT id, reference_no, name, email, phone, company, inquiry_type,
               product_or_service, message, status, created_at
        FROM inquiries
        ORDER BY created_at DESC, id DESC
        LIMIT 200
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('messages.php inquiries query: ' . $e->getMessage());
    $messagesLoadError = true;
}
