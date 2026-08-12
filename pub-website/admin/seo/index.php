<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'SEO Manager';

$pages = ['home', 'about', 'menu', 'events', 'gallery', 'reservations', 'contact', 'reviews', '404'];
$page  = admin_get_str('page');
if (!in_array($page, $pages, true)) {
    $page = 'home';
}

function admin_save_setting(string $key, ?string $value): void
{
    $stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute([$key, $value]);
}

$seo = [
    'meta_title' => '', 'meta_description' => '', 'meta_keywords' => '', 'canonical_url' => '',
    'og_title' => '', 'og_description' => '', 'og_image' => '', 'robots' => 'index,follow',
];

try {
    $stmt = db()->prepare('SELECT * FROM seo_settings WHERE page = ?');
    $stmt->execute([$page]);
    $row = $stmt->fetch();
    if ($row) {
        $seo = array_merge($seo, $row);
    }
} catch (Throwable $e) {
}

if (is_post()) {
    csrf_check();

    try {
        $stmt = db()->prepare('UPDATE seo_settings SET meta_title = ?, meta_description = ?, meta_keywords = ?, canonical_url = ?, og_title = ?, og_description = ?, og_image = ?, robots = ? WHERE page = ?');
        $stmt->execute([
            admin_post_str('meta_title', 180) ?: null,
            admin_post_str('meta_description', 320) ?: null,
            admin_post_str('meta_keywords', 255) ?: null,
            admin_post_str('canonical_url', 255) ?: null,
            admin_post_str('og_title', 180) ?: null,
            admin_post_str('og_description', 320) ?: null,
            admin_post_str('og_image', 255) ?: null,
            in_array($_POST['robots'] ?? '', ['index,follow', 'noindex,follow', 'noindex,nofollow'], true) ? $_POST['robots'] : 'index,follow',
            $page,
        ]);

        admin_save_setting('google_verification', admin_post_str('google_verification', 200));

        set_flash('success', 'SEO settings saved for "' . $page . '".');
    } catch (Throwable $e) {
        set_flash('error', 'Could not save the SEO settings.');
    }

    redirect('admin/seo/index.php?page=' . $page);
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card mb-4">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Page</h2>
    </div>
    <div class="admin-card-body">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($pages as $pageKey): ?>
            <a href="<?= esc(base_url('admin/seo/index.php')) ?>?page=<?= esc($pageKey) ?>" class="btn <?= $page === $pageKey ? 'btn-gold' : 'btn-ghost' ?> btn-sm-bh"><?= esc(ucfirst($pageKey)) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<form method="post" class="form-luxe" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-head"><h2 class="admin-card-title">Meta Tags — <?= esc(ucfirst($page)) ?></h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="seo_title">Meta Title <span class="small text-muted-bh">(<?= mb_strlen((string)$seo['meta_title']) ?>/180)</span></label>
                            <input type="text" class="form-control" id="seo_title" name="meta_title" value="<?= esc($seo['meta_title']) ?>" maxlength="180">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="seo_desc">Meta Description <span class="small text-muted-bh">(<?= mb_strlen((string)$seo['meta_description']) ?>/320)</span></label>
                            <textarea class="form-control" id="seo_desc" name="meta_description" rows="3" maxlength="320"><?= esc($seo['meta_description']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="seo_keywords">Meta Keywords</label>
                            <input type="text" class="form-control" id="seo_keywords" name="meta_keywords" value="<?= esc($seo['meta_keywords']) ?>" maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="seo_canonical">Canonical URL</label>
                            <input type="url" class="form-control" id="seo_canonical" name="canonical_url" value="<?= esc($seo['canonical_url']) ?>" maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="seo_robots">Robots</label>
                            <select class="form-select" id="seo_robots" name="robots">
                                <?php foreach (['index,follow', 'noindex,follow', 'noindex,nofollow'] as $robot): ?>
                                <option value="<?= esc($robot) ?>" <?= $seo['robots'] === $robot ? 'selected' : '' ?>><?= esc($robot) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-head"><h2 class="admin-card-title">Open Graph</h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="seo_og_title">OG Title</label>
                            <input type="text" class="form-control" id="seo_og_title" name="og_title" value="<?= esc($seo['og_title']) ?>" maxlength="180">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="seo_og_desc">OG Description</label>
                            <textarea class="form-control" id="seo_og_desc" name="og_description" rows="3" maxlength="320"><?= esc($seo['og_description']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="seo_og_img">OG Image Path</label>
                            <input type="text" class="form-control" id="seo_og_img" name="og_image" value="<?= esc($seo['og_image']) ?>" maxlength="255" placeholder="assets/images/og/home.jpg">
                        </div>
                    </div>
                </div>
            </div>
            <div class="admin-card mb-4">
                <div class="admin-card-head"><h2 class="admin-card-title">Verification</h2></div>
                <div class="admin-card-body">
                    <label class="form-label" for="seo_google">Google Verification Code</label>
                    <input type="text" class="form-control" id="seo_google" name="google_verification" value="<?= esc(setting('google_verification', '')) ?>" maxlength="200" placeholder="AbC123…">
                    <div class="small text-muted-bh mt-1">Rendered as a meta tag on every public page.</div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-head"><h2 class="admin-card-title">Search Engine Files</h2></div>
                <div class="admin-card-body">
                    <p class="small text-muted-bh mb-3">Rewrites <code>robots.txt</code> and <code>sitemap.xml</code> in the project root using the current base URL.</p>
                    <form method="post" action="<?= esc(base_url('admin/seo/generate.php')) ?>" class="m-0">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-gold w-100"><i class="bi bi-file-earmark-arrow-up me-2" aria-hidden="true"></i>Generate robots.txt + sitemap.xml</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-gold btn-lg-bh"><i class="bi bi-check-lg me-2" aria-hidden="true"></i>Save SEO Settings</button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>