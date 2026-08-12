<?php
if (!defined('ROOT_PATH')) {
    exit;
}

function render_admin_nav(): string
{
    static $badges = null;

    if ($badges === null) {
        $badges = ['reservations' => 0, 'messages' => 0];
        try {
            $badges['reservations'] = (int)db()->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
            $badges['messages']     = (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
        } catch (Throwable $e) {
        }
    }

    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $html   = '';

    $navItems = [
        'Principal' => [
            ['admin/dashboard.php', 'Tableau de bord', 'bi-speedometer2'],
        ],
        'Contenu' => [
            ['admin/menu/index.php', 'La carte', 'bi-journal-text'],
            ['admin/events/index.php', 'Événements', 'bi-calendar-event'],
            ['admin/gallery/index.php', 'Galerie', 'bi-images'],
            ['admin/reviews/index.php', 'Avis', 'bi-star'],
        ],
        'Opérations' => [
            ['admin/reservations/index.php', 'Réservations', 'bi-journal-check'],
            ['admin/customers/index.php', 'Clients', 'bi-people'],
            ['admin/messages/index.php', 'Messages', 'bi-envelope'],
        ],
        'Système' => [
            ['admin/settings/index.php', 'Réglages', 'bi-gear'],
            ['admin/seo/index.php', 'SEO', 'bi-search'],
            ['admin/performance/index.php', 'Performance', 'bi-speedometer'],
        ],
    ];

    foreach ($navItems as $group => $items) {
        $html .= '<div class="admin-nav-group">' . esc($group) . '</div><ul class="admin-nav-list">';

        foreach ($items as $item) {
            [$path, $label, $icon] = $item;
            $active = substr($script, -strlen($path)) === $path;

            $badge = '';
            if ($path === 'admin/reservations/index.php' && $badges['reservations'] > 0) {
                $badge = '<span class="admin-nav-badge">' . $badges['reservations'] . '</span>';
            }
            if ($path === 'admin/messages/index.php' && $badges['messages'] > 0) {
                $badge = '<span class="admin-nav-badge">' . $badges['messages'] . '</span>';
            }

            $html .= '<li>'
                . '<a class="admin-nav-link' . ($active ? ' active' : '') . '" href="' . esc(base_url($path)) . '" '
                . ($active ? 'aria-current="page"' : '') . '>'
                . '<i class="bi ' . esc($icon) . '" aria-hidden="true"></i>'
                . '<span>' . esc($label) . '</span>'
                . $badge
                . '</a></li>';
        }

        $html .= '</ul>';
    }

    return $html;
}
?>
<aside class="admin-sidebar d-none d-lg-flex">
    <a class="brand" href="<?= esc(base_url('admin/dashboard.php')) ?>">
        <img src="<?= esc(image_src(setting('logo'), 'assets/images/logo/logo.svg')) ?>" alt="" class="brand-mark" aria-hidden="true">
        <span class="brand-text">
            <span class="brand-name"><?= esc(site_name()) ?></span>
            <span class="brand-tagline">Admin Panel</span>
        </span>
    </a>
    <nav class="admin-nav" aria-label="Admin navigation">
        <?= render_admin_nav() ?>
    </nav>
    <div class="admin-sidebar-footer">
        © <?= esc(current_year()) ?> <?= esc(site_name()) ?>
    </div>
</aside>