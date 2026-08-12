<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Reservation Details';

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/reservations/index.php');
}

$reservation = false;
$customer = false;

try {
    $stmt = db()->prepare('SELECT * FROM reservations WHERE id = ?');
    $stmt->execute([$id]);
    $reservation = $stmt->fetch();

    if ($reservation && !empty($reservation['customer_id'])) {
        $stmt = db()->prepare('SELECT * FROM customers WHERE id = ?');
        $stmt->execute([$reservation['customer_id']]);
        $customer = $stmt->fetch();
    }
} catch (Throwable $e) {
}

if (!$reservation) {
    set_flash('error', 'Reservation not found.');
    redirect('admin/reservations/index.php');
}

if (is_post()) {
    csrf_check();

    $action  = admin_post_str('action', 20);
    $allowed = ['confirm' => 'confirmed', 'cancel' => 'cancelled', 'complete' => 'completed'];

    if (isset($allowed[$action])) {
        try {
            $stmt = db()->prepare('UPDATE reservations SET status = ? WHERE id = ?');
            $stmt->execute([$allowed[$action], $id]);
            set_flash('success', 'Reservation marked as ' . $allowed[$action] . '.');
        } catch (Throwable $e) {
            set_flash('error', 'Could not update the reservation.');
        }
        redirect('admin/reservations/view.php?id=' . $id);
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex gap-2 mb-4">
    <a href="<?= esc(base_url('admin/reservations/index.php')) ?>" class="btn btn-ghost btn-sm-bh"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>All Reservations</a>
    <?php if ($customer): ?>
    <a href="<?= esc(base_url('admin/customers/view.php')) ?>?id=<?= (int)$customer['id'] ?>" class="btn btn-outline-gold btn-sm-bh"><i class="bi bi-person me-1" aria-hidden="true"></i>Customer Profile</a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Booking #<?= (int)$reservation['id'] ?></h2>
                <?= admin_status_badge((string)$reservation['status']) ?>
            </div>
            <div class="admin-card-body">
                <div class="hours-row"><span class="day">Guest</span><span class="time"><?= esc($reservation['name']) ?></span></div>
                <div class="hours-row"><span class="day">Email</span><span class="time"><a href="mailto:<?= esc($reservation['email']) ?>"><?= esc($reservation['email']) ?></a></span></div>
                <div class="hours-row"><span class="day">Phone</span><span class="time"><a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', (string)$reservation['phone'])) ?>"><?= esc($reservation['phone']) ?></a></span></div>
                <div class="hours-row"><span class="day">Date</span><span class="time"><?= esc(format_date($reservation['reservation_date'], 'l, F j, Y')) ?></span></div>
                <div class="hours-row"><span class="day">Time</span><span class="time"><?= esc(format_time($reservation['reservation_time'])) ?></span></div>
                <div class="hours-row"><span class="day">Party Size</span><span class="time"><?= (int)$reservation['guests'] ?></span></div>
                <div class="hours-row"><span class="day">Booked On</span><span class="time"><?= esc(format_date($reservation['created_at'], 'M j, Y g:i A')) ?></span></div>
                <?php if (!empty($reservation['special_request'])): ?>
                <div class="mt-3 p-3 rounded" style="background:rgba(201,162,39,.07);border:1px solid var(--bh-gold-border)">
                    <div class="small text-gold text-uppercase letter-wide mb-1">Special Request</div>
                    <div class="small mb-0"><?= esc($reservation['special_request']) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Actions</h2>
            </div>
            <div class="admin-card-body d-grid gap-2">
                <?php if ($reservation['status'] === 'pending'): ?>
                <form method="post" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="confirm">
                    <button type="submit" class="btn btn-gold w-100"><i class="bi bi-check-lg me-2" aria-hidden="true"></i>Confirm Reservation</button>
                </form>
                <?php endif; ?>
                <?php if ($reservation['status'] === 'confirmed'): ?>
                <form method="post" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="complete">
                    <button type="submit" class="btn btn-gold w-100"><i class="bi bi-flag me-2" aria-hidden="true"></i>Mark Completed</button>
                </form>
                <?php endif; ?>
                <?php if (in_array($reservation['status'], ['pending', 'confirmed'], true)): ?>
                <form method="post" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="cancel">
                    <button type="submit" class="btn btn-ghost w-100"><i class="bi bi-x-lg me-2" aria-hidden="true"></i>Cancel Reservation</button>
                </form>
                <?php endif; ?>
                <form method="post" action="<?= esc(base_url('admin/reservations/delete.php')) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>">
                    <button type="submit" class="btn btn-ghost w-100 js-confirm" data-confirm="Delete this reservation permanently?"><i class="bi bi-trash me-2" aria-hidden="true"></i>Delete</button>
                </form>
                <a href="mailto:<?= esc($reservation['email']) ?>" class="btn btn-outline-gold w-100"><i class="bi bi-envelope me-2" aria-hidden="true"></i>Email Guest</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>