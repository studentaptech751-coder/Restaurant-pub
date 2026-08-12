<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/renderers.php';

$page_key   = $page_key ?? 'home';
$body_class = $body_class ?? '';

$seo = null;
try {
    $stmt = db()->prepare('SELECT * FROM seo_settings WHERE page = ? LIMIT 1');
    $stmt->execute([$page_key]);
    $seo = $stmt->fetch() ?: null;
} catch (Throwable $e) {
    $seo = null;
}

$site_name = site_name();
$tagline   = setting('tagline', '');

$meta_title       = $seo['meta_title'] ?? ($site_name . ($tagline !== '' ? ' — ' . $tagline : ''));
$meta_description = $seo['meta_description'] ?? ($tagline !== '' ? $tagline : 'Upscale lounge bar in Business Bay, Dubai.');
$meta_keywords    = $seo['meta_keywords'] ?? '';
$robots           = $seo['robots'] ?? 'index,follow';
$canonical        = !empty($seo['canonical_url']) ? $seo['canonical_url'] : base_url(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$og_title         = !empty($seo['og_title']) ? $seo['og_title'] : $meta_title;
$og_description   = !empty($seo['og_description']) ? $seo['og_description'] : $meta_description;
$og_image         = image_src($seo['og_image'] ?? null);

$google_verification = setting('google_verification', '');
$logo_src            = image_src(setting('logo'), 'assets/images/logo/logo.svg');
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0A0A0A">
<title><?= esc($meta_title) ?></title>
<meta name="description" content="<?= esc($meta_description) ?>">
<?php if ($meta_keywords !== ''): ?>
<meta name="keywords" content="<?= esc($meta_keywords) ?>">
<?php endif; ?>
<meta name="robots" content="<?= esc($robots) ?>">
<?php if ($google_verification !== ''): ?>
<meta name="google-site-verification" content="<?= esc($google_verification) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= esc($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="<?= esc($site_name) ?>">
<meta property="og:title" content="<?= esc($og_title) ?>">
<meta property="og:description" content="<?= esc($og_description) ?>">
<meta property="og:image" content="<?= esc($og_image) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= esc($og_title) ?>">
<meta name="twitter:description" content="<?= esc($og_description) ?>">
<link rel="icon" type="image/svg+xml" href="<?= esc($logo_src) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= esc(base_url('assets/css/style.css')) ?>">
</head>
<body class="<?= esc(trim($body_class)) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?php require __DIR__ . '/navbar.php'; ?>
<main id="main">