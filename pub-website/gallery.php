<?php
require_once __DIR__ . '/includes/functions.php';

$page_key = 'gallery';

$galleryItems      = [];
$galleryCategories = [];

try {
    $stmt = db()->prepare("SELECT * FROM gallery WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    $galleryItems = $stmt->fetchAll();

    foreach ($galleryItems as $item) {
        if (!empty($item['category'])) {
            $galleryCategories[] = $item['category'];
        }
    }
    $galleryCategories = array_values(array_unique($galleryCategories));
    sort($galleryCategories);
} catch (Throwable $e) {
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center plonger">Plonger dans l&rsquo;univers</span>
        <h1 class="hero-title animate-item delay-1">Galerie</h1>
        <p class="hero-sub animate-item delay-2">Le bar, les cocktails, l&rsquo;ambiance et la nuit parisienne.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <?php if (!empty($galleryItems)): ?>
        <div class="menu-nav reveal" data-filter-bar data-filter-scope="#galleryGrid" role="tablist" aria-label="Filtrer la galerie">
            <button type="button" class="nav-link active" data-filter="all">Tout</button>
            <?php foreach ($galleryCategories as $category): ?>
            <button type="button" class="nav-link" data-filter="<?= esc($category) ?>"><?= esc(ucfirst(str_replace('-', ' ', $category))) ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="gallery-grid" id="galleryGrid">
            <?php foreach ($galleryItems as $item): ?>
                <?= render_gallery_item($item) ?>
            <?php endforeach; ?>
        </div>

        <?php if (empty($galleryItems)): ?>
        <div class="text-center py-5">
            <i class="bi bi-images text-gold fs-1 d-block mb-3" aria-hidden="true"></i>
            <p class="text-muted-bh mb-0">De nouvelles photographies arrivent bientôt.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="cta-band">
    <div class="container container-narrow reveal">
        <span class="kicker kicker-center">Le meilleur angle ?</span>
        <h2 class="cta-title section-title mt-3">Celui de votre tabouret</h2>
        <p class="section-lead">Les photos ne montrent qu&rsquo;une partie du charme. Venez vivre le reste.</p>
        <div class="mt-4">
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold btn-lg-bh">Réserver une table</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>