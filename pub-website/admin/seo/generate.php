<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/seo/index.php');
}

csrf_check();

try {
    $base     = rtrim(BASE_URL, '/');
    $basePath = (string)(parse_url(BASE_URL, PHP_URL_PATH) ?: '');
    $basePath = $basePath === '' ? '/' : rtrim($basePath, '/') . '/';

    $pages = [
        ['', '1.0', 'weekly'],
        ['about.php', '0.8', 'monthly'],
        ['menu.php', '0.9', 'weekly'],
        ['events.php', '0.9', 'weekly'],
        ['gallery.php', '0.7', 'monthly'],
        ['reviews.php', '0.6', 'monthly'],
        ['reservations.php', '0.8', 'monthly'],
        ['contact.php', '0.7', 'monthly'],
    ];

    $today = date('Y-m-d');
    $xml   = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml  .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($pages as $page) {
        $loc  = $page[0] === '' ? $base . '/' : $base . '/' . $page[0];
        $xml .= '  <url>' . "\n";
        $xml .= '    <loc>' . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . '</loc>' . "\n";
        $xml .= '    <lastmod>' . $today . '</lastmod>' . "\n";
        $xml .= '    <changefreq>' . $page[2] . '</changefreq>' . "\n";
        $xml .= '    <priority>' . $page[1] . '</priority>' . "\n";
        $xml .= '  </url>' . "\n";
    }

    $xml .= '</urlset>' . "\n";

    $robots  = "User-agent: *\n";
    $robots .= 'Disallow: ' . $basePath . "admin/\n";
    $robots .= 'Disallow: ' . $basePath . "config/\n";
    $robots .= 'Disallow: ' . $basePath . "includes/\n";
    $robots .= 'Disallow: ' . $basePath . "database/\n";
    $robots .= 'Disallow: ' . $basePath . "uploads/\n";
    $robots .= "\n";
    $robots .= 'Sitemap: ' . $base . "/sitemap.xml\n";

    if (file_put_contents(ROOT_PATH . '/sitemap.xml', $xml) === false) {
        throw new RuntimeException('sitemap');
    }
    if (file_put_contents(ROOT_PATH . '/robots.txt', $robots) === false) {
        throw new RuntimeException('robots');
    }

    set_flash('success', 'robots.txt and sitemap.xml generated for ' . $base);
} catch (Throwable $e) {
    set_flash('error', 'Generation failed. Check that the project root is writable.');
}

redirect('admin/seo/index.php');