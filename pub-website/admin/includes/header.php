<?php
require_once __DIR__ . '/auth.php';

require_admin();

$admin_page_title = $admin_page_title ?? 'Dashboard';
$admin_user       = current_admin();
$admin_initial    = mb_strtoupper(mb_substr((string)($admin_user['full_name'] ?? 'A'), 0, 1));
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= esc($admin_page_title) ?> · Admin · <?= esc(site_name()) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= esc(image_src(setting('logo'), 'assets/images/logo/logo.svg')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= esc(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= esc(base_url('admin/assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-layout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileNav" aria-controls="adminMobileNav" aria-label="Open admin menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <h1 class="admin-page-title"><?= esc($admin_page_title) ?></h1>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?= esc(base_url('index.php')) ?>" target="_blank" rel="noopener" class="admin-top-link d-none d-sm-inline">
                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>View Site
                </a>
                <span class="admin-user">
                    <span class="admin-avatar" aria-hidden="true"><?= esc($admin_initial) ?></span>
                    <span class="d-none d-md-inline"><?= esc($admin_user['full_name'] ?? '') ?></span>
                    <span class="badge-outline d-none d-md-inline"><?= esc(str_replace('_', ' ', (string)($admin_user['role'] ?? ''))) ?></span>
                </span>
                <a href="<?= esc(base_url('admin/logout.php')) ?>" class="admin-top-link js-confirm" data-confirm="Sign out of the admin panel?" title="Sign out" aria-label="Sign out">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </header>
        <div class="admin-content">
            <?= render_flash() ?>