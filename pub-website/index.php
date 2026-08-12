<?php
require_once __DIR__ . '/includes/functions.php';

$page_key = 'home';

$featured       = [];
$upcomingEvents = [];
$galleryPreview = [];

try {
    $stmt = db()->prepare("SELECT mi.*, mc.name AS category_name FROM menu_items mi JOIN menu_categories mc ON mc.id = mi.category_id WHERE mi.is_featured = 1 AND mi.status = 'active' ORDER BY mi.sort_order ASC, mi.id ASC LIMIT 3");
    $stmt->execute();
    $featured = $stmt->fetchAll();

    $stmt = db()->prepare("SELECT * FROM events WHERE status = 'published' AND event_date >= CURDATE() ORDER BY event_date ASC, event_time ASC LIMIT 3");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();

    $stmt = db()->prepare("SELECT * FROM gallery WHERE status = 'active' ORDER BY sort_order ASC LIMIT 6");
    $stmt->execute();
    $galleryPreview = $stmt->fetchAll();
} catch (Throwable $e) {
}

$hours    = get_opening_hours();
$phoneRaw = setting('phone', '');
$phoneDisplay = setting('phone_display', $phoneRaw);
$phoneTel = preg_replace('/[^0-9+]/', '', (string)$phoneRaw);

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero" id="top">
    <img src="<?= esc(image_src('assets/images/hero/hero-bar.jpg')) ?>" alt="" class="hero-bg-image" aria-hidden="true">
    <div class="hero-content">
        <p class="hero-kicker animate-item">Business Bay · Dubai</p>
        <h1 class="hero-title animate-item delay-1"><span class="text-gold-grad"><?= esc(site_name()) ?></span></h1>
        <p class="hero-sub animate-item delay-2">
            Experience the pulse of Dubai. Live performances, dancing, upscale dining, and an unforgettable atmosphere on Marasi Drive.
        </p>
        <div class="hero-actions animate-item delay-3">
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold btn-lg-bh">Reserve a Table</a>
            <a href="<?= esc(base_url('menu.php')) ?>" class="btn btn-outline-gold btn-lg-bh">Explore the Menu</a>
        </div>
        <p class="hero-address animate-item delay-4">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>Marasi Dr - Business Bay - Dubai
        </p>
    </div>
    <div class="hero-scroll" aria-hidden="true">Scroll</div>
</section>

<section class="section-sm section-alt">
    <div class="container container-narrow">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-4 reveal">
            <p class="mb-0 text-center text-md-start">
                <i class="bi bi-patch-check-fill text-gold me-2"></i>
                <span class="text-cream">Women-Owned</span>
                <span class="text-muted-bh mx-3">|</span>
                <i class="bi bi-arrow-right-circle text-gold me-2"></i>
                <span class="text-cream">Valet Parking</span>
                <span class="text-muted-bh mx-3">|</span>
                <i class="bi bi-universal-access text-gold me-2"></i>
                <span class="text-cream">Fully Accessible</span>
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <span class="img-frame">
                    <img src="<?= esc(image_src('assets/images/interior/velvet.jpg')) ?>" alt="Upscale lounge seating at Triple 7" class="img-fluid" width="640" height="480" loading="lazy">
                </span>
            </div>
            <div class="col-lg-6">
                <div class="section-head text-start mb-0 reveal reveal-delay-1">
                    <span class="kicker">Welcome</span>
                    <h2 class="section-title">A Trendy, Upscale Sanctuary in Business Bay</h2>
                    <div class="divider-gold divider-start"></div>
                    <p class="section-lead ms-0">
                        Welcome to Triple 7 Lounge Bar, where the vibrant energy of Dubai meets refined comfort. 
                        Whether you're joining us for happy hour food, live performances, or a night of dancing, 
                        our cozy yet upscale atmosphere is designed for unforgettable experiences.
                    </p>
                    <p class="text-muted-bh">
                        Perfect for groups, tourists, and solo dining alike. Enjoy our outdoor seating, hit the arcade games, 
                        or relax with table service and free Wi-Fi. We are proudly women-owned and fully wheelchair accessible.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="<?= esc(base_url('about.php')) ?>" class="btn btn-outline-gold">Learn More</a>
                        <a href="<?= esc(base_url('gallery.php')) ?>" class="btn btn-ghost">View Gallery</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container container-bh">
        <div class="section-head reveal">
            <span class="kicker kicker-center">The Experience</span>
            <h2 class="section-title">What Awaits You</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover reveal h-100 p-4">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-music-note-beamed" aria-hidden="true"></i></span>
                        <div>
                            <h3>Live Performances & Dancing</h3>
                            <p class="text-muted-bh small mb-0">Immerse yourself in live music and hit the dance floor as the night progresses.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover reveal reveal-delay-1 h-100 p-4">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-joystick" aria-hidden="true"></i></span>
                        <div>
                            <h3>Arcade Games & Entertainment</h3>
                            <p class="text-muted-bh small mb-0">Challenge your friends at our arcade games while enjoying happy hour food and drinks.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover reveal reveal-delay-2 h-100 p-4">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-cup-hot" aria-hidden="true"></i></span>
                        <div>
                            <h3>Dine-In, Takeout & Outdoor</h3>
                            <p class="text-muted-bh small mb-0">Enjoy full table service indoors, relax on our outdoor seating, or grab takeout on the go.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="section-head reveal">
            <span class="kicker kicker-center">Plan Your Night</span>
            <h2 class="section-title">Hours & Location</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-5 reveal">
                <div class="card-luxe hours-card">
                    <h3 class="h4 mb-4"><i class="bi bi-clock-history text-gold me-2" aria-hidden="true"></i>Opening Hours</h3>
                    <?= render_hours_rows($hours) ?>
                    <p class="small text-muted-bh mt-3 mb-0"><i class="bi bi-info-circle me-1"></i> We are open every day from 6:00 PM until 3:00 AM the next day.</p>
                </div>
            </div>
            <div class="col-lg-7 reveal reveal-delay-1">
                <div class="card-luxe location-card">
                    <h3 class="h4 mb-4"><i class="bi bi-compass text-gold me-2" aria-hidden="true"></i>Find Us in Business Bay</h3>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Address</span>
                            <span class="value"><?= esc(setting('address', '')) ?></span>
                        </div>
                    </div>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Phone</span>
                            <span class="value"><a href="tel:<?= esc($phoneTel) ?>"><?= esc($phoneDisplay) ?></a></span>
                        </div>
                    </div>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-p-car-front" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Parking</span>
                            <span class="value">Valet parking available · Usually plenty of parking</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <?php $directions = setting('map_directions_url', ''); ?>
                        <?php if ($directions !== ''): ?>
                        <a href="<?= esc($directions) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-gold">
                            <i class="bi bi-signpost-split me-2" aria-hidden="true"></i>Get Directions
                        </a>
                        <?php endif; ?>
                        <a href="tel:<?= esc($phoneTel) ?>" class="btn btn-outline-gold">
                            <i class="bi bi-telephone me-2" aria-hidden="true"></i>Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container container-narrow reveal">
        <span class="kicker kicker-center">Reservations</span>
        <h2 class="cta-title section-title mt-3">Your Table Awaits</h2>
        <p class="section-lead">
            Secure your spot at Business Bay's premier lounge bar. We accept reservations for groups, solo dining, and special occasions.
        </p>
        <div class="mt-4 d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold btn-lg-bh">Reserve a Table</a>
            <a href="tel:<?= esc($phoneTel) ?>" class="btn btn-outline-gold btn-lg-bh"><?= esc($phoneDisplay) ?></a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>