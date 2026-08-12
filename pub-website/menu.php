<?php
require_once __DIR__ . '/includes/functions.php';

$page_key = 'menu';

$categories      = [];
$itemsByCategory = [];
$totalItems      = 0;

try {
    $stmt = db()->prepare("SELECT * FROM menu_categories WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll();

    $stmt = db()->prepare("SELECT * FROM menu_items WHERE status = 'active' ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    foreach ($stmt->fetchAll() as $item) {
        $itemsByCategory[(int)$item['category_id']][] = $item;
        $totalItems++;
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">Boire &amp; déguster</span>
        <h1 class="hero-title animate-item delay-1">La carte</h1>
        <p class="hero-sub animate-item delay-2">Cocktails signature, grands classiques et spiritueux, au cœur de Paris.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <?php if ($totalItems > 0): ?>
        <div class="menu-nav reveal" data-filter-bar data-filter-scope="#menuList" role="tablist" aria-label="Catégories de la carte">
            <button type="button" class="nav-link active" data-filter="all">
                <i class="bi bi-grid" aria-hidden="true"></i>Tout
            </button>
            <?php foreach ($categories as $category): ?>
            <button type="button" class="nav-link" data-filter="<?= esc($category['slug']) ?>">
                <i class="bi <?= esc($category['icon'] ?? 'bi-cup-straw') ?>" aria-hidden="true"></i><?= esc($category['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div id="menuList">
            <?php foreach ($categories as $category): ?>
                <?php
                $items = $itemsByCategory[(int)$category['id']] ?? [];
                if (empty($items)) {
                    continue;
                }
                $half    = (int)ceil(count($items) / 2);
                $columnA = array_slice($items, 0, $half);
                $columnB = array_slice($items, $half);
                ?>
                <div class="menu-section mb-5 pb-3 reveal" data-filter-item="<?= esc($category['slug']) ?>">
                    <h2 class="menu-category-title">
                        <i class="bi <?= esc($category['icon'] ?? 'bi-cup-straw') ?>" aria-hidden="true"></i><?= esc($category['name']) ?>
                    </h2>
                    <?php if (!empty($category['description'])): ?>
                    <p class="menu-category-desc"><?= esc($category['description']) ?></p>
                    <?php endif; ?>
                    <div class="row g-lg-5">
                        <div class="col-lg-6">
                            <?php foreach ($columnA as $item): ?>
                                <?= render_menu_row($item) ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-lg-6">
                            <?php foreach ($columnB as $item): ?>
                                <?= render_menu_row($item) ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="card-luxe p-5 text-center reveal mb-5">
            <i class="bi bi-journal-text text-gold fs-1 d-block mb-3" aria-hidden="true"></i>
            <h2 class="h4">Notre carte arrive bientôt</h2>
            <p class="text-muted-bh mb-0">
                La carte détaillée est en cours de finalisation. En attendant, découvrez nos univers
                directement au comptoir — ou appelez-nous pour en savoir plus.
            </p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi <?= esc($category['icon'] ?? 'bi-cup-straw') ?>" aria-hidden="true"></i></span>
                        <div>
                            <h3><?= esc($category['name']) ?></h3>
                            <p><?= esc($category['description'] ?? '') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-5 reveal">
            <p class="text-muted-bh small mb-1">
                <i class="bi bi-info-circle text-gold me-1" aria-hidden="true"></i>
                Prix en euros, susceptibles d&rsquo;évoluer selon la saison et les arrivages.
            </p>
            <p class="text-muted-bh small mb-0">
                <i class="bi bi-chat-left-text text-gold me-1" aria-hidden="true"></i>
                Pour toute allergie ou demande particulière, parlez-en à notre équipe.
            </p>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container container-narrow reveal">
        <span class="kicker kicker-center">Ce soir ?</span>
        <h2 class="cta-title section-title mt-3">Un comptoir vous attend</h2>
        <p class="section-lead">Réservez votre table et laissez-vous guider par nos bartenders.</p>
        <div class="mt-4">
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold btn-lg-bh">Réserver une table</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>