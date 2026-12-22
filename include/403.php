<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); $base = preg_replace('#/(include|views|backend)$#', '', $base); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Access Denied</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="min-vh-100 d-flex align-items-center justify-content-center p-4">
<div class="text-center" style="max-width:420px"><h1 class="h3 mb-2">Access Denied</h1>
<p class="text-secondary">You don't have permission to view this page.</p>
<a href="<?= $base ?>/views/dashboard.php" class="btn btn-dark mt-3">Back to Dashboard</a>
</div></div></body></html>