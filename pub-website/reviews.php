<?php
require_once __DIR__ . '/includes/functions.php';
$page_key = 'reviews';

$reviews = [];
try {
    $stmt = db()->prepare("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC, id DESC");
    $stmt->execute();
    $reviews = $stmt->fetchAll();
} catch (Throwable $e) {}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">Guest Experiences</span>
        <h1 class="hero-title animate-item delay-1">Reviews</h1>
        <p class="hero-sub animate-item delay-2">See what our guests are saying about their nights at Triple 7 Lounge Bar.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <?php if (!empty($reviews)): ?>
        <div class="row g-4">
            <?php foreach ($reviews as $review): ?>
            <div class="col-md-6 col-lg-4">
                <?= render_review_card($review) ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="card-luxe p-5 text-center reveal">
            <i class="bi bi-chat-quote text-gold fs-1 d-block mb-3" aria-hidden="true"></i>
            <h2 class="h4">Be the First to Share Your Experience</h2>
            <p class="text-muted-bh mb-4">
                We love hearing from our guests. Visit us in Business Bay and let us know how we did!
            </p>
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold">Reserve Your Table</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>