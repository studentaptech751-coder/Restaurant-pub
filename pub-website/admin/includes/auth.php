<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/functions.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/renderers.php';

function require_admin(): void
{
    require_login();
}

function admin_nav_items(): array
{
    return [
        'Main' => [
            ['admin/dashboard.php', 'Dashboard', 'bi-speedometer2'],
        ],
        'Content' => [
            ['admin/menu/index.php', 'Menu', 'bi-journal-text'],
            ['admin/events/index.php', 'Events', 'bi-calendar-event'],
            ['admin/gallery/index.php', 'Gallery', 'bi-images'],
            ['admin/reviews/index.php', 'Reviews', 'bi-star'],
        ],
        'Operations' => [
            ['admin/reservations/index.php', 'Reservations', 'bi-journal-check'],
            ['admin/customers/index.php', 'Customers', 'bi-people'],
            ['admin/messages/index.php', 'Messages', 'bi-envelope'],
        ],
        'System' => [
            ['admin/settings/index.php', 'Settings', 'bi-gear'],
            ['admin/seo/index.php', 'SEO', 'bi-search'],
        ],
    ];
}