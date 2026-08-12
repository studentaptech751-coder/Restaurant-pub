<?php
require_once __DIR__ . '/includes/functions.php';
$page_key = 'about';
$phoneRaw = setting('phone', '');
$phoneDisplay = setting('phone_display', $phoneRaw);
$phoneTel = preg_replace('/[^0-9+]/', '', (string)$phoneRaw);
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">Business Bay · Dubai</span>
        <h1 class="hero-title animate-item delay-1">About Us</h1>
        <p class="hero-sub animate-item delay-2">A trendy, upscale lounge bar on Marasi Drive where Dubai nights come alive.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <span class="img-frame">
                    <img src="<?= esc(image_src('assets/images/about/bartender.jpg')) ?>" alt="Bartender crafting drinks at Triple 7 Lounge Bar" class="img-fluid" width="640" height="480" loading="lazy">
                </span>
            </div>
            <div class="col-lg-6 reveal reveal-delay-1">
                <span class="kicker">Our Vibe</span>
                <h2 class="section-title mb-4">Casual, Cozy, and Unapologetically Upscale</h2>
                <p class="text-muted-bh">
                    Triple 7 Lounge Bar is more than just a place to grab a drink; it’s a destination in the heart of Business Bay. 
                    Proudly women-owned, we’ve designed a space that perfectly balances a trendy, upscale aesthetic with a cozy, 
                    casual atmosphere that makes everyone feel at home.
                </p>
                <p class="text-muted-bh mb-0">
                    Whether you are a tourist exploring Dubai, a group of friends celebrating, or enjoying a solo dining experience, 
                    our lounge offers the perfect backdrop. From live performances and dancing to our popular arcade games, 
                    every night at Triple 7 is curated for maximum enjoyment.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container container-bh">
        <div class="section-head reveal">
            <span class="kicker kicker-center">What We Offer</span>
            <h2 class="section-title">The Triple 7 Experience</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-music-note-beamed" aria-hidden="true"></i></span>
                        <div>
                            <h3>Live Entertainment</h3>
                            <p>Catch live performances, hit the dance floor, and enjoy a vibrant nightlife scene right in Business Bay.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal reveal-delay-1">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-joystick" aria-hidden="true"></i></span>
                        <div>
                            <h3>Arcade & Happy Hour</h3>
                            <p>Enjoy our happy hour food specials while challenging friends at our in-house arcade games.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal reveal-delay-2">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-universal-access" aria-hidden="true"></i></span>
                        <div>
                            <h3>Fully Accessible</h3>
                            <p>We feature a wheelchair-accessible entrance, parking lot, and restrooms to ensure everyone is welcome.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-wifi" aria-hidden="true"></i></span>
                        <div>
                            <h3>Modern Amenities</h3>
                            <p>Stay connected with free Wi-Fi. We also offer gender-neutral restrooms for a modern, inclusive experience.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal reveal-delay-1">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-cup-hot" aria-hidden="true"></i></span>
                        <div>
                            <h3>Dining Options</h3>
                            <p>Choose from comfortable indoor seating with full table service, relaxed outdoor seating, or quick takeout.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-luxe card-luxe-hover p-4 h-100 reveal reveal-delay-2">
                    <div class="value-item">
                        <span class="value-icon"><i class="bi bi-p-car-front" aria-hidden="true"></i></span>
                        <div>
                            <h3>Valet & Parking</h3>
                            <p>Arrive in style with our valet parking service, or use the usually plentiful standard parking nearby.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container container-narrow reveal">
        <span class="kicker kicker-center">Join Us</span>
        <h2 class="cta-title section-title mt-3">Ready for a Great Night Out?</h2>
        <p class="section-lead">We accept reservations for all group sizes. Secure your table today.</p>
        <div class="mt-4 d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-gold btn-lg-bh">Reserve a Table</a>
            <a href="tel:<?= esc($phoneTel) ?>" class="btn btn-outline-gold btn-lg-bh">Call <?= esc($phoneDisplay) ?></a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>