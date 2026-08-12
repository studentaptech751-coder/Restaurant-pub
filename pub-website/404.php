<?php
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);
$page_key = '404';

require_once __DIR__ . '/includes/header.php';
?>

<section class="error-wrap">
    <span class="kicker kicker-center animate-item">Page introuvable</span>
    <h1 class="error-code animate-item delay-1">404</h1>
    <h2 class="error-title animate-item delay-2">Cette page s&rsquo;est éclipsée par la porte de service</h2>
    <p class="error-text animate-item delay-3">
        Ce que vous cherchiez n&rsquo;est pas ici. Laissez-nous vous raccompagner
        vers le comptoir, la carte ou la réservation.
    </p>
    <div class="d-flex flex-wrap gap-3 justify-content-center animate-item delay-4">
        <a href="<?= esc(base_url('index.php')) ?>" class="btn btn-gold">Retour à l&rsquo;accueil</a>
        <a href="<?= esc(base_url('menu.php')) ?>" class="btn btn-outline-gold">Voir la carte</a>
        <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-ghost">Réserver</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>