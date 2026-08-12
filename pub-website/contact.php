<?php
require_once __DIR__ . '/includes/functions.php';
$page_key = 'contact';

$errors = [];
$old    = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
$postStr = function (string $key): string { return is_string($_POST[$key] ?? '') ? trim($_POST[$key]) : ''; };

if (is_post()) {
    csrf_check();
    if ($postStr('website') !== '') { $_SESSION['contact_success'] = true; redirect('contact.php'); }

    $old['name'] = mb_substr($postStr('name'), 0, 120);
    $old['email'] = mb_substr($postStr('email'), 0, 150);
    $old['phone'] = mb_substr($postStr('phone'), 0, 30);
    $old['subject'] = mb_substr($postStr('subject'), 0, 180);
    $old['message'] = mb_substr($postStr('message'), 0, 3000);

    if ($old['name'] === '' || mb_strlen($old['name']) < 2) $errors['name'] = 'Please enter your name.';
    if ($old['email'] === '' || !valid_email($old['email'])) $errors['email'] = 'Please enter a valid email.';
    if ($old['message'] === '' || mb_strlen($old['message']) < 10) $errors['message'] = 'Message must be at least 10 characters.';

    if (empty($errors)) {
        try {
            $insert = db()->prepare('INSERT INTO contact_messages (name, email, phone, subject, message, is_read) VALUES (?, ?, ?, ?, ?, 0)');
            $insert->execute([$old['name'], $old['email'], $old['phone'] ?: null, $old['subject'] ?: null, $old['message']]);
            $_SESSION['contact_success'] = true;
            redirect('contact.php');
        } catch (Throwable $e) {
            $errors['general'] = 'An error occurred. Please try again.';
        }
    }
}

$messageSuccess = !empty($_SESSION['contact_success']);
if ($messageSuccess) unset($_SESSION['contact_success']);

$hours = get_opening_hours();
$phoneRaw = setting('phone', '');
$phoneDisplay = setting('phone_display', $phoneRaw);
$phoneTel = preg_replace('/[^0-9+]/', '', (string)$phoneRaw);
$email = setting('email', '');
$map_embed = setting('map_embed_url', '');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">Get in Touch</span>
        <h1 class="hero-title animate-item delay-1">Contact Us</h1>
        <p class="hero-sub animate-item delay-2">Questions, VIP bookings, or private events? We're here to help.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <div class="card-luxe p-4 p-lg-5 reveal">
                    <h2 class="h3 mb-1">Send a Message</h2>
                    <p class="text-muted-bh small mb-4">We typically respond within one business day.</p>

                    <?php if ($messageSuccess): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>Thank you! Your message has been sent successfully.
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Please correct the highlighted fields below.
                    </div>
                    <?php endif; ?>

                    <form method="post" action="<?= esc(base_url('contact.php')) ?>" class="form-luxe" novalidate>
                        <?= csrf_field() ?>
                        <div class="d-none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="ct_name">Name <span class="req">*</span></label>
                                <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="ct_name" name="name" value="<?= esc($old['name']) ?>" required>
                                <?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= esc($errors['name']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="ct_email">Email <span class="req">*</span></label>
                                <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="ct_email" name="email" value="<?= esc($old['email']) ?>" required>
                                <?php if (isset($errors['email'])): ?><div class="invalid-feedback d-block"><?= esc($errors['email']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="ct_subject">Subject</label>
                                <input type="text" class="form-control" id="ct_subject" name="subject" value="<?= esc($old['subject']) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="ct_message">Message <span class="req">*</span></label>
                                <textarea class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" id="ct_message" name="message" rows="5" required><?= esc($old['message']) ?></textarea>
                                <?php if (isset($errors['message'])): ?><div class="invalid-feedback d-block"><?= esc($errors['message']) ?></div><?php endif; ?>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-gold btn-lg-bh w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-luxe location-card reveal reveal-delay-1 h-100">
                    <h3 class="h4 mb-4"><i class="bi bi-compass text-gold me-2" aria-hidden="true"></i>Triple 7 Lounge Bar</h3>
                    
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
                        <span class="icon"><i class="bi bi-credit-card" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Payments</span>
                            <span class="value">Credit Cards, Debit Cards, NFC Mobile Payments</span>
                        </div>
                    </div>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                        <div class="w-100">
                            <span class="label mb-2 d-block">Opening Hours</span>
                            <?= render_hours_rows($hours) ?>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="tel:<?= esc($phoneTel) ?>" class="btn btn-gold">
                            <i class="bi bi-telephone me-2" aria-hidden="true"></i>Call Now
                        </a>
                        <?php $directions_url = setting('map_directions_url', ''); ?>
                        <?php if ($directions_url !== ''): ?>
                        <a href="<?= esc($directions_url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-gold">
                            <i class="bi bi-signpost-split me-2" aria-hidden="true"></i>Get Directions
                        </a>
                        <?php endif; ?>
                        <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-ghost">
                            <i class="bi bi-journal-check me-2" aria-hidden="true"></i>Reserve a Table
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($map_embed !== ''): ?>
        <div class="map-frame mt-4 mt-lg-5 reveal" role="region" aria-label="Map showing Triple 7 Lounge Bar location">
            <iframe src="<?= esc($map_embed) ?>" title="Map showing Triple 7 Lounge Bar in Business Bay, Dubai" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>