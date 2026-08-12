<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Reservations';

if (is_post()) {
    csrf_check();

    $action = admin_post_str('action', 20);
    $id     = admin_post_int('id');
    $allowed = ['confirm' => 'confirmed', 'cancel' => 'cancelled', 'complete' => 'completed'];

    if (isset($allowed[$action]) && $id > 0) {
        try {
            $stmt = db()->prepare('UPDATE reservations SET status = ? WHERE id = ?');
            $stmt->execute([$allowed[$action], $id]);
            set_flash('success', 'Reservation marked as ' . $allowed[$action] . '.');
        } catch (Throwable $e) {
            set_flash('error', 'Could not update the reservation.');
        }
    }

    $keep = admin_get_str('status');
    redirect('admin/reservations/index.php' . ($keep !== '' ? '?status=' . $keep : ''));
}

$statusFilter = admin_get_str('status');
$reservations = [];

try {
    if (in_array($statusFilter, ['pending', 'confirmed', 'cancelled', 'completed'], true)) {
        $stmt = db()->prepare('SELECT * FROM reservations WHERE status = ? ORDER BY reservation_date DESC, id DESC');
        $stmt->execute([$statusFilter]);
        $reservations = $stmt->fetchAll();
    } else {
        $reservations = db()->query('SELECT * FROM reservations ORDER BY reservation_date DESC, id DESC')->fetchAll();
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2 flex-wrap">
        <?php foreach (['' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'completed' => 'Completed'] as $value => $label): ?>
        <a href="<?= esc(base_url('admin/reservations/index.php')) ?><?= $value !== '' ? '?status=' . $value : '' ?>" class="btn <?= $statusFilter === $value ? 'btn-gold' : 'btn-ghost' ?> btn-sm-bh"><?= esc($label) ?></a>
        <?php endforeach; ?>
    </div>
    <input type="search" class="form-control form-control-sm w-auto js-table-search" data-target="#resTable" placeholder="Search guest, email, phone…" aria-label="Search reservations">
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($reservations)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x" aria-hidden="true"></i>
            No reservations found.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh" id="resTable">
                <thead>
                    <tr>
                        <th scope="col">Guest</th>
                        <th scope="col">Date &amp; Time</th>
                        <th scope="col">Guests</th>
                        <th scope="col">Status</th>
                        <th scope="col">Booked</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td>
                            <strong><?= esc($reservation['name']) ?></strong>
                            <div class="small text-muted-bh"><?= esc($reservation['email']) ?> · <?= esc($reservation['phone']) ?></div>
                        </td>
                        <td><?= esc(format_date($reservation['reservation_date'], 'D, M j, Y')) ?> · <?= esc(format_time($reservation['reservation_time'])) ?></td>
                        <td><?= (int)$reservation['guests'] ?></td>
                        <td><?= admin_status_badge((string)$reservation['status']) ?></td>
                        <td class="small text-muted-bh"><?= esc(format_date($reservation['created_at'], 'M j')) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end flex-wrap">
                                <a href="<?= esc(base_url('admin/reservations/view.php')) ?>?id=<?= (int)$reservation['id'] ?>" class="btn btn-outline-gold btn-sm-bh" title="View"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <?php if ($reservation['status'] === 'pending'): ?>
                                <form method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="confirm">
                                    <input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>">
                                    <button type="submit" class="btn btn-outline-gold btn-sm-bh" title="Confirm"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                                </form>
                                <?php endif; ?>
                                <?php if ($reservation['status'] === 'confirmed'): ?>
                                <form method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="complete">
                                    <input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>">
                                    <button type="submit" class="btn btn-outline-gold btn-sm-bh" title="Mark completed"><i class="bi bi-flag" aria-hidden="true"></i></button>
                                </form>
                                <?php endif; ?>
                                <?php if (in_array($reservation['status'], ['pending', 'confirmed'], true)): ?>
                                <form method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh" title="Cancel"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                                </form>
                                <?php endif; ?>
                                <form method="post" action="<?= esc(base_url('admin/reservations/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$reservation['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete this reservation permanently?" aria-label="Delete reservation"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>