<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Message';

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/messages/index.php');
}

$message = false;

try {
    $stmt = db()->prepare('SELECT * FROM contact_messages WHERE id = ?');
    $stmt->execute([$id]);
    $message = $stmt->fetch();

    if ($message && empty($message['is_read'])) {
        $mark = db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?');
        $mark->execute([$id]);
        $message['is_read'] = 1;
    }
} catch (Throwable $e) {
}

if (!$message) {
    set_flash('error', 'Message not found.');
    redirect('admin/messages/index.php');
}

if (is_post()) {
    csrf_check();

    if (admin_post_str('action', 20) === 'unread') {
        try {
            $mark = db()->prepare('UPDATE contact_messages SET is_read = 0 WHERE id = ?');
            $mark->execute([$id]);
            set_flash('info', 'Message marked as unread.');
        } catch (Throwable $e) {
            set_flash('error', 'Could not update the message.');
        }
        redirect('admin/messages/view.php?id=' . $id);
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex gap-2 mb-4">
    <a href="<?= esc(base_url('admin/messages/index.php')) ?>" class="btn btn-ghost btn-sm-bh"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>All Messages</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title"><?= esc($message['subject'] ?? 'Message') ?></h2>
                <span class="badge-outline"><?= esc(format_date($message['created_at'], 'M j, Y g:i A')) ?></span>
            </div>
            <div class="admin-card-body">
                <p class="mb-0" style="white-space:pre-line"><?= esc($message['message']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Sender</h2>
            </div>
            <div class="admin-card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="review-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($message['name'], 0, 1))) ?></span>
                    <div>
                        <strong><?= esc($message['name']) ?></strong>
                        <div class="small text-muted-bh"><?= esc($message['email']) ?></div>
                    </div>
                </div>
                <?php if (!empty($message['phone'])): ?>
                <div class="hours-row"><span class="day">Phone</span><span class="time"><?= esc($message['phone']) ?></span></div>
                <?php endif; ?>
                <div class="d-grid gap-2 mt-3">
                    <a href="mailto:<?= esc($message['email']) ?>?subject=<?= rawurlencode('Re: ' . ($message['subject'] ?? 'Your message to ' . site_name())) ?>" class="btn btn-gold w-100"><i class="bi bi-reply me-2" aria-hidden="true"></i>Reply by Email</a>
                    <form method="post" class="m-0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="unread">
                        <button type="submit" class="btn btn-ghost w-100"><i class="bi bi-envelope me-2" aria-hidden="true"></i>Mark as Unread</button>
                    </form>
                    <form method="post" action="<?= esc(base_url('admin/messages/delete.php')) ?>" class="m-0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                        <button type="submit" class="btn btn-ghost w-100 js-confirm" data-confirm="Delete this message?"><i class="bi bi-trash me-2" aria-hidden="true"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>