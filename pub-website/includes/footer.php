<?php
if (!defined('ROOT_PATH')) {
    exit;
}

$footer_hours = get_opening_hours();
$footer_today = strtolower(date('l'));

$footer_phone_raw = setting('phone', '');
$footer_phone_display = setting('phone_display', $footer_phone_raw);
$footer_phone_tel = preg_replace('/[^0-9+]/', '', (string)$footer_phone_raw);
$footer_email     = setting('email', '');
?>
</main>
<footer class="site-footer">
    <div class="container container-bh">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="brand" href="<?= esc(base_url('index.php')) ?>">
                    <img src="<?= esc(image_src(setting('logo'), 'assets/images/logo/logo.svg')) ?>" alt="" class="brand-mark" aria-hidden="true">
                    <span class="brand-text">
                        <span class="brand-name"><?= esc(site_name()) ?></span>
                        <span class="brand-tagline"><?= esc(setting('tagline', '')) ?></span>
                    </span>
                </a>
                <p class="footer-text mt-3"><?= esc(setting('footer_text', '')) ?></p>
            </div>
            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">Explore</h3>
                <nav aria-label="Footer navigation">
                    <a class="footer-link" href="<?= esc(base_url('index.php')) ?>">Home</a>
                    <a class="footer-link" href="<?= esc(base_url('about.php')) ?>">About</a>
                    <a class="footer-link" href="<?= esc(base_url('menu.php')) ?>">Menu</a>
                    <a class="footer-link" href="<?= esc(base_url('gallery.php')) ?>">Gallery</a>
                    <a class="footer-link" href="<?= esc(base_url('reviews.php')) ?>">Reviews</a>
                    <a class="footer-link" href="<?= esc(base_url('reservations.php')) ?>">Reservations</a>
                    <a class="footer-link" href="<?= esc(base_url('contact.php')) ?>">Contact</a>
                </nav>
            </div>
            <div class="col-6 col-lg-3">
                <h3 class="footer-heading">Opening Hours</h3>
                <div class="footer-hours">
                    <?php foreach ($footer_hours as $hour): ?>
                    <div class="row-day<?= ($hour['day'] ?? '') === $footer_today ? ' text-gold' : '' ?>">
                        <span><?= esc(ucfirst((string)$hour['day'])) ?></span>
                        <?php if (!empty($hour['is_closed'])): ?>
                        <span>Closed</span>
                        <?php elseif (!empty($hour['open_time']) && !empty($hour['close_time'])): ?>
                        <span><?= esc(format_time($hour['open_time']) . ' – ' . format_time($hour['close_time'])) ?></span>
                        <?php else: ?>
                        <span>TBA</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <div class="small text-muted-bh mt-2" style="opacity:0.7;">* Open until 3:00 AM the following day</div>
                </div>
            </div>
            <div class="col-lg-3">
                <h3 class="footer-heading">Find Us</h3>
                <p class="footer-text mb-2">
                    <i class="bi bi-geo-alt text-gold me-2" aria-hidden="true"></i><?= esc(setting('address', '')) ?>
                </p>
                <p class="footer-text mb-2">
                    <i class="bi bi-telephone text-gold me-2" aria-hidden="true"></i><a href="tel:<?= esc($footer_phone_tel) ?>"><?= esc($footer_phone_display) ?></a>
                </p>
                <p class="footer-text mb-4">
                    <i class="bi bi-envelope text-gold me-2" aria-hidden="true"></i>
                    <?php if ($footer_email !== ''): ?>
                    <a href="mailto:<?= esc($footer_email) ?>"><?= esc($footer_email) ?></a>
                    <?php else: ?>
                    Email not provided
                    <?php endif; ?>
                </p>
                <?php $directions_url = setting('map_directions_url', ''); ?>
                <?php if ($directions_url !== ''): ?>
                <a href="<?= esc($directions_url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-gold btn-sm-bh">Get Directions</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="copy">© <span data-year><?= esc(current_year()) ?></span> <?= esc(site_name()) ?>. All rights reserved.</p>
            <p class="copy">Women-Owned · Wheelchair Accessible · Valet Parking</p>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= esc(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>