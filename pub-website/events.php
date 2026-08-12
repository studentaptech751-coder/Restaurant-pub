<?php
require_once __DIR__ . '/includes/functions.php';

$page_key = 'events';

$upcomingEvents = [];
$pastEvents     = [];
$presentTypes   = [];

try {
    $stmt = db()->prepare("SELECT * FROM events WHERE status = 'published' AND event_date >= CURDATE() ORDER BY event_date ASC, event_time ASC");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();

    $stmt = db()->prepare("SELECT * FROM events WHERE status = 'published' AND event_date < CURDATE() ORDER BY event_date DESC LIMIT 3");
    $stmt->execute();
    $pastEvents = $stmt->fetchAll();

    foreach ($upcomingEvents as $event) {
        $presentTypes[] = $event['event_type'];
    }
    $presentTypes = array_values(array_unique($presentTypes));
} catch (Throwable $e) {
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">La vie du bar</span>
        <h1 class="hero-title animate-item delay-1">Événements</h1>
        <p class="hero-sub animate-item delay-2">Soirées, musique et rendez-vous uniques au cœur de Paris.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="section-head reveal">
            <span class="kicker kicker-center">À venir</span>
            <h2 class="section-title">Événements à venir</h2>
            <div class="divider-gold"></div>
        </div>

        <?php if (!empty($upcomingEvents)): ?>
        <div class="menu-nav reveal" data-filter-bar data-filter-scope="#eventsGrid" role="tablist" aria-label="Filtrer les événements">
            <button type="button" class="nav-link active" data-filter="all">Toutes les soirées</button>
            <?php foreach ($presentTypes as $type): ?>
            <button type="button" class="nav-link" data-filter="<?= esc($type) ?>"><?= esc(event_type_label($type)) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="eventsGrid">
            <?php foreach ($upcomingEvents as $event): ?>
            <div class="col-md-6 col-lg-4" data-filter-item="<?= esc($event['event_type']) ?>" id="<?= esc($event['slug']) ?>">
                <?= render_event_card($event) ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="card-luxe p-5 text-center reveal">
            <i class="bi bi-music-note-beamed text-gold fs-1 d-block mb-3" aria-hidden="true"></i>
            <h2 class="h4">Événements à venir</h2>
            <p class="text-muted-bh mb-4">Découvrez prochainement nos soirées et événements.</p>
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-outline-gold">Réserver une table</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($pastEvents)): ?>
<section class="section section-alt">
    <div class="container container-bh">
        <div class="section-head reveal">
            <span class="kicker kicker-center">Les archives</span>
            <h2 class="section-title">Nuits passées</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($pastEvents as $event): ?>
            <div class="col-md-6 col-lg-4">
                <?= render_event_card($event) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-band">
    <div class="container container-narrow reveal">
        <span class="kicker kicker-center">Envie d&rsquo;une soirée privée ?</span>
        <h2 class="cta-title section-title mt-3">Le bar se privatise aussi</h2>
        <p class="section-lead">Appelez-nous pour imaginer votre événement au cœur de Paris.</p>
        <div class="mt-4 d-flex flex-wrap gap-3 justify-content-center">
            <a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', setting('phone', ''))) ?>" class="btn btn-gold btn-lg-bh">Appeler</a>
            <a href="<?= esc(base_url('contact.php')) ?>" class="btn btn-outline-gold btn-lg-bh">Nous contacter</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>