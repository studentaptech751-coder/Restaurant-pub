<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Settings';

function admin_save_setting(string $key, ?string $value): void
{
    $stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute([$key, $value]);
}

$days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

if (is_post()) {
    csrf_check();

    try {
        $textKeys = [
            'pub_name', 'tagline', 'footer_text', 'currency',
            'phone', 'email', 'address', 'city', 'map_directions_url', 'map_embed_url',
            'social_facebook', 'social_instagram', 'social_x', 'social_tiktok',
            'reservation_notice',
        ];

        foreach ($textKeys as $key) {
            admin_save_setting($key, admin_post_str($key, 500));
        }

        $minGuests = max(1, admin_post_int('reservation_min_guests', 1));
        $maxGuests = max($minGuests, admin_post_int('reservation_max_guests', 20));
        admin_save_setting('reservation_min_guests', (string)$minGuests);
        admin_save_setting('reservation_max_guests', (string)$maxGuests);

        if (($_FILES['logo']['name'] ?? '') !== '') {
            $upload = handle_image_upload($_FILES['logo'], 'settings');
            if ($upload['success']) {
                admin_delete_upload(setting('logo'));
                admin_save_setting('logo', $upload['path']);
            } else {
                set_flash('warning', 'Logo not updated: ' . $upload['message']);
            }
        }

        foreach ($days as $day) {
            $closed = isset($_POST['closed'][$day]);
            $open   = admin_post_str('open_' . $day, 8);
            $close  = admin_post_str('close_' . $day, 8);
            $note   = admin_post_str('note_' . $day, 100);

            $stmt = db()->prepare('UPDATE opening_hours SET open_time = ?, close_time = ?, is_closed = ?, note = ? WHERE day = ?');
            $stmt->execute([
                $closed || $open === '' ? null : $open . ':00',
                $closed || $close === '' ? null : $close . ':00',
                $closed ? 1 : 0,
                $note !== '' ? $note : null,
                $day,
            ]);
        }

        set_flash('success', 'Settings saved.');
    } catch (Throwable $e) {
        set_flash('error', 'Could not save the settings.');
    }

    redirect('admin/settings/index.php');
}

$hoursByDay = [];
foreach (get_opening_hours() as $hour) {
    $hoursByDay[$hour['day']] = $hour;
}

require_once __DIR__ . '/../includes/header.php';
?>

<form method="post" enctype="multipart/form-data" class="form-luxe" novalidate>
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-head"><h2 class="admin-card-title">Identity</h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="st_name">Pub Name <span class="req">*</span></label>
                            <input type="text" class="form-control" id="st_name" name="pub_name" value="<?= esc(setting('pub_name', '')) ?>" maxlength="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_tagline">Tagline</label>
                            <input type="text" class="form-control" id="st_tagline" name="tagline" value="<?= esc(setting('tagline', '')) ?>" maxlength="120">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="st_footer">Footer Text</label>
                            <textarea class="form-control" id="st_footer" name="footer_text" rows="2" maxlength="300"><?= esc(setting('footer_text', '')) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_currency">Currency Symbol</label>
                            <input type="text" class="form-control" id="st_currency" name="currency" value="<?= esc(setting('currency', '$')) ?>" maxlength="5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_logo">Logo Upload</label>
                            <input type="file" class="form-control" id="st_logo" name="logo" accept="image/jpeg,image/png,image/webp,image/gif">
                            <div class="small text-muted-bh mt-1">PNG, JPG, WEBP or GIF · max 5MB · SVG is not accepted for security reasons</div>
                        </div>
                        <div class="col-12 d-flex align-items-center gap-3">
                            <img src="<?= esc(image_src(setting('logo'), 'assets/images/logo/logo.svg')) ?>" alt="Current logo" width="64" height="64">
                            <span class="small text-muted-bh">Current logo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-head"><h2 class="admin-card-title">Contact &amp; Location</h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="st_phone">Phone</label>
                            <input type="text" class="form-control" id="st_phone" name="phone" value="<?= esc(setting('phone', '')) ?>" maxlength="40">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_email">Email</label>
                            <input type="email" class="form-control" id="st_email" name="email" value="<?= esc(setting('email', '')) ?>" maxlength="150">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="st_address">Address</label>
                            <input type="text" class="form-control" id="st_address" name="address" value="<?= esc(setting('address', '')) ?>" maxlength="200">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="st_city">City / District</label>
                            <input type="text" class="form-control" id="st_city" name="city" value="<?= esc(setting('city', '')) ?>" maxlength="100">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="st_directions">Directions URL</label>
                            <input type="url" class="form-control" id="st_directions" name="map_directions_url" value="<?= esc(setting('map_directions_url', '')) ?>" maxlength="300">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="st_embed">Map Embed URL (optional)</label>
                            <input type="url" class="form-control" id="st_embed" name="map_embed_url" value="<?= esc(setting('map_embed_url', '')) ?>" maxlength="300">
                            <div class="small text-muted-bh mt-1">OpenStreetMap or Google Maps embed link. Leave empty for the default map.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-head"><h2 class="admin-card-title">Social Media</h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="st_fb">Facebook URL</label>
                            <input type="url" class="form-control" id="st_fb" name="social_facebook" value="<?= esc(setting('social_facebook', '')) ?>" maxlength="300">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_ig">Instagram URL</label>
                            <input type="url" class="form-control" id="st_ig" name="social_instagram" value="<?= esc(setting('social_instagram', '')) ?>" maxlength="300">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_x">X / Twitter URL</label>
                            <input type="url" class="form-control" id="st_x" name="social_x" value="<?= esc(setting('social_x', '')) ?>" maxlength="300">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="st_tt">TikTok URL</label>
                            <input type="url" class="form-control" id="st_tt" name="social_tiktok" value="<?= esc(setting('social_tiktok', '')) ?>" maxlength="300">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-head"><h2 class="admin-card-title">Reservations</h2></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label" for="st_min">Min Guests</label>
                            <input type="number" min="1" class="form-control" id="st_min" name="reservation_min_guests" value="<?= (int)setting('reservation_min_guests', '1') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="st_max">Max Guests</label>
                            <input type="number" min="1" class="form-control" id="st_max" name="reservation_max_guests" value="<?= (int)setting('reservation_max_guests', '20') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="st_notice">Notice Shown on Booking Form</label>
                            <textarea class="form-control" id="st_notice" name="reservation_notice" rows="2" maxlength="300"><?= esc(setting('reservation_notice', '')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="admin-card">
                <div class="admin-card-head"><h2 class="admin-card-title">Opening Hours</h2></div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="table-bh">
                            <thead>
                                <tr>
                                    <th scope="col">Day</th>
                                    <th scope="col">Opens</th>
                                    <th scope="col">Closes</th>
                                    <th scope="col">Closed</th>
                                    <th scope="col">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($days as $day): ?>
                                <?php $hour = $hoursByDay[$day] ?? ['open_time' => null, 'close_time' => null, 'is_closed' => 0, 'note' => null]; ?>
                                <tr>
                                    <td><strong><?= esc(ucfirst($day)) ?></strong></td>
                                    <td><input type="time" class="form-control form-control-sm" name="open_<?= esc($day) ?>" value="<?= $hour['open_time'] !== null ? esc(substr((string)$hour['open_time'], 0, 5)) : '' ?>" style="max-width:130px"></td>
                                    <td><input type="time" class="form-control form-control-sm" name="close_<?= esc($day) ?>" value="<?= $hour['close_time'] !== null ? esc(substr((string)$hour['close_time'], 0, 5)) : '' ?>" style="max-width:130px"></td>
                                    <td><input type="checkbox" class="form-check-input" name="closed[<?= esc($day) ?>]" value="1" <?= !empty($hour['is_closed']) ? 'checked' : '' ?> aria-label="Closed on <?= esc(ucfirst($day)) ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="note_<?= esc($day) ?>" value="<?= esc($hour['note'] ?? '') ?>" maxlength="100" placeholder="e.g. Kitchen until 10pm"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-gold btn-lg-bh"><i class="bi bi-check-lg me-2" aria-hidden="true"></i>Save All Settings</button>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>