<?php
require_once __DIR__ . '/../database/config.php';

// Stats para sa dashboard (safe queries)
$stats = [
    'announcements' => 0,
    'products'      => 0,
    'services'      => 0,
    'branches'      => 0,
    'messages'      => 0,
    'users'         => 0,
];
try {
    $stats['announcements'] = (int)$pdo->query("SELECT COUNT(*) FROM announcements WHERE is_active=1")->fetchColumn();
    $stats['products']      = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
    $stats['services']      = (int)$pdo->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn();
    $stats['branches']      = (int)$pdo->query("SELECT COUNT(*) FROM branches WHERE is_active=1")->fetchColumn();
    $stats['messages']      = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='New'")->fetchColumn();
    $stats['users']         = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='Active'")->fetchColumn();
} catch (Exception $e) {}

$recentInquiries = [];
try {
    $recentInquiries = $pdo->query("SELECT reference_no, name, inquiry_type, status, created_at FROM inquiries ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {}