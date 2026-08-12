<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Customer Profile';

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/customers/index.php');
}

$customer = false;
$reservations = [];
$reviews = [];
$messages = [];

try {
    $stmt = db()->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->execute([$id]);
    $customer = $stmt->fetch();

    if ($customer) {
        $stmt = db()->prepare('SELECT * FROM reservations WHERE customer_id = ? ORDER BY created_at DESC');
        $stmt->execute([$id]);
        $reservations = $stmt->fetchAll();

        $stmt = db()->prepare('SELECT * FROM reviews WHERE customer_id = ? ORDER BY created_at DESC');
        $stmt->execute([$id]);
        $reviews = $stmt->fetchAll();

        if (!empty($customer['email'])) {
            $stmt = db()->prepare('SELECT * FROM contact_messages WHERE email = ? ORDER BY created_at DESC LIMIT 5');
            $stmt->execute([$customer['email']]);
            $messages = $stmt->fetchAll();
        }
    }
} catch (Throwable $e) {
}

if (!$customer) {
    set_flash('error', 'Customer not found.');
    redirect('admin/customers/index.php');
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex gap-2 mb-4">
    <a href="<?= esc(base_url('admin/customers/index.php')) ?>" class="btn btn-ghost btn-sm-bh"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>All Customers</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-body text-center">
                <span class="review-avatar mx-auto mb-3" style="width:72px;height:72px;font-size:1.6rem" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($customer['name'], 0, 1))) ?></span>
                <h2 class="h4 mb-1"><?= esc($customer['name']) ?></h2>
                <div class="small text-muted-bh mb-3">Customer since <?= esc(format_date($customer['created_at'], 'M Y')) ?></div>
                <div class="hours-row"><span class="day">Email</span><span class="time"><?= esc($customer['email'] ?? '—') ?></span></div>
                <div class="hours-row"><span class="day">Phone</span><span class="time"><?= esc($customer['phone'] ?? '—') ?></span></div>
                <?php if (!empty($customer['notes'])): ?>
                <div class="small text-muted-bh mt-3 text-start"><?= esc($customer['notes']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Reservations (<?= count($reservations) ?>)</h2>
            </div>
            <div class="admin-card-body p-0">
                <?php if (empty($reservations)): ?>
                <div class="empty-state"><i class="bi bi-journal-x" aria-hidden="true"></i>No reservations.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table-bh">
                        <thead>
                            <tr><th scope="col">Date</th><th scope="col">Time</th><th scope="col">Guests</th><th scope="col">Status</th><th scope="col" class="text-end">View</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?= esc(format_date($reservation['reservation_date'], 'M j, Y')) ?></td>
                                <td><?= esc(format_time($reservation['reservation_time'])) ?></td>
                                <td><?= (int)$reservation['guests'] ?></td>
                                <td><?= admin_status_badge((string)$reservation['status']) ?></td>
                                <td class="text-end"><a href="<?= esc(base_url('admin/reservations/view.php')) ?>?id=<?= (int)$reservation['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="View reservation"><i class="bi bi-eye" aria-hidden="true"></i></a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="admin-card h-100">
                    <div class="admin-card-head"><h2 class="admin-card-title">Reviews (<?= count($reviews) ?>)</h2></div>
                    <div class="admin-card-body">
                        <?php if (empty($reviews)): ?>
                        <div class="small text-muted-bh">No reviews linked.</div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="stars mb-1"><?= render_stars((int)$review['rating']) ?></div>
                                <div class="small"><?= esc(excerpt($review['content'], 90)) ?></div>
                                <div class="mt-1"><?= admin_status_badge((string)$review['status']) ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="admin-card h-100">
                    <div class="admin-card-head"><h2 class="admin-card-title">Messages (<?= count($messages) ?>)</h2></div>
                    <div class="admin-card-body">
                        <?php if (empty($messages)): ?>
                        <div class="small text-muted-bh">No contact messages.</div>
                        <?php else: ?>
                            <?php foreach ($messages as $message): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between gap-2">
                                    <strong class="small"><?= esc($message['subject'] ?? 'Message') ?></strong>
                                    <span class="small text-muted-bh"><?= esc(format_date($message['created_at'], 'M j')) ?></span>
                                </div>
                                <div class="small text-muted-bh text-truncate"><?= esc(excerpt($message['message'], 80)) ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>