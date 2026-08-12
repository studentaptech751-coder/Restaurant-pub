<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Reviews';

if (is_post()) {
    csrf_check();

    $action = admin_post_str('action', 20);
    $id     = admin_post_int('id');

    if (in_array($action, ['approve', 'reject'], true) && $id > 0) {
        try {
            $status = $action === 'approve' ? 'approved' : 'rejected';
            $stmt = db()->prepare('UPDATE reviews SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
            set_flash('success', 'Review ' . $status . '.');
        } catch (Throwable $e) {
            set_flash('error', 'Could not update the review.');
        }
    }

    redirect('admin/reviews/index.php' . (admin_get_str('status') !== '' ? '?status=' . admin_get_str('status') : ''));
}

$statusFilter = admin_get_str('status');
$reviews = [];

try {
    if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
        $stmt = db()->prepare('SELECT * FROM reviews WHERE status = ? ORDER BY created_at DESC, id DESC');
        $stmt->execute([$statusFilter]);
        $reviews = $stmt->fetchAll();
    } else {
        $reviews = db()->query('SELECT * FROM reviews ORDER BY created_at DESC, id DESC')->fetchAll();
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <a href="<?= esc(base_url('admin/reviews/create.php')) ?>" class="btn btn-gold btn-sm-bh"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Review</a>
    <select class="form-select form-select-sm w-auto" onchange="window.location=this.value ? '<?= esc(base_url('admin/reviews/index.php')) ?>?status=' + this.value : '<?= esc(base_url('admin/reviews/index.php')) ?>'" aria-label="Filter by status">
        <option value="">All Statuses</option>
        <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($reviews)): ?>
        <div class="empty-state">
            <i class="bi bi-star" aria-hidden="true"></i>
            No reviews found.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh">
                <thead>
                    <tr>
                        <th scope="col">Guest</th>
                        <th scope="col">Rating</th>
                        <th scope="col">Review</th>
                        <th scope="col">Status</th>
                        <th scope="col">Date</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><strong><?= esc($review['name']) ?></strong></td>
                        <td><span class="stars"><?= render_stars((int)$review['rating']) ?></span></td>
                        <td>
                            <div class="text-truncate" style="max-width:320px"><?= esc($review['content']) ?></div>
                        </td>
                        <td><?= admin_status_badge((string)$review['status']) ?></td>
                        <td><?= esc(format_date($review['created_at'], 'M j, Y')) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end flex-wrap">
                                <?php if ($review['status'] !== 'approved'): ?>
                                <form method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?= (int)$review['id'] ?>">
                                    <button type="submit" class="btn btn-outline-gold btn-sm-bh" title="Approve"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                                </form>
                                <?php endif; ?>
                                <?php if ($review['status'] !== 'rejected'): ?>
                                <form method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="id" value="<?= (int)$review['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh" title="Reject"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                                </form>
                                <?php endif; ?>
                                <a href="<?= esc(base_url('admin/reviews/edit.php')) ?>?id=<?= (int)$review['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="Edit review"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= esc(base_url('admin/reviews/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$review['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete this review permanently?" aria-label="Delete review"><i class="bi bi-trash" aria-hidden="true"></i></button>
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