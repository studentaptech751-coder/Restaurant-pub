<?php
if (!defined('ROOT_PATH')) {
    exit;
}

$nav_logo    = image_src(setting('logo'), 'assets/images/logo/logo.svg');
$nav_name    = site_name();
$nav_tagline = setting('tagline', '');

$nav_items = [
    ['index.php', 'Home'],
    ['about.php', 'About'],
    ['menu.php', 'Menu'],
    ['events.php', 'Events'],
    ['gallery.php', 'Gallery'],
    ['reviews.php', 'Reviews'],
    ['reservations.php', 'Reservations'],
    ['contact.php', 'Contact'],
];
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-bh" id="siteNav" aria-label="Main navigation">
        <div class="container container-bh">
            <a class="brand" href="<?= esc(base_url('index.php')) ?>" aria-label="<?= esc($nav_name) ?> - Home">
                <img src="<?= esc($nav_logo) ?>" alt="" class="brand-mark" aria-hidden="true">
                <span class="brand-text">
                    <span class="brand-name"><?= esc($nav_name) ?></span>
                    <?php if ($nav_tagline !== ''): ?>
                    <span class="brand-tagline"><?= esc($nav_tagline) ?></span>
                    <?php endif; ?>
                </span>
            </a>
            <button class="bh-toggler navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center" role="list">
                    <?php foreach ($nav_items as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= nav_active($item[0]) ?>" href="<?= esc(base_url($item[0])) ?>" <?= nav_active($item[0]) === 'active' ? 'aria-current="page"' : '' ?>><?= esc($item[1]) ?></a>
                    </li>
                    <?php endforeach; ?>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-gold btn-sm-bh navbar-cta" href="<?= esc(base_url('reservations.php')) ?>">Reserve</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>