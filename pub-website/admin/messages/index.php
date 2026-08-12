<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Messages';

$filter = admin_get_str('filter');
$messages = [];
$unreadCount = 0;

try {
    $unreadCount = (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

    if ($filter === 'unread') {
        $messages = db()->query('SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC, id DESC')->fetchAll();
    } elseif ($filter === 'read') {
        $messages = db()->query('SELECT * FROM contact_messages WHERE is_read = 1 ORDER BY created_at DESC, id DESC')->fetchAll();
    } else {
        $messages = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC')->fetchAll();
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
        <a href="<?= esc(base_url('admin/messages/index.php')) ?>" class="btn <?= $filter === '' ? 'btn-gold' : 'btn-ghost' ?> btn-sm-bh">All</a>
        <a href="<?= esc(base_url('admin/messages/index.php')) ?>?filter=unread" class="btn <?= $filter === 'unread' ? 'btn-gold' : 'btn-ghost' ?> btn-sm-bh">Unread (<?= $unreadCount ?>)</a>
        <a href="<?= esc(base_url('admin/messages/index.php')) ?>?filter=read" class="btn <?= $filter === 'read' ? 'btn-gold' : 'btn-ghost' ?> btn-sm-bh">Read</a>
    </div>
    <input type="search" class="form-control form-control-sm w-auto js-table-search" data-target="#messagesTable" placeholder="Search messages…" aria-label="Search messages">
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($messages)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            No messages here.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh" id="messagesTable">
                <thead>
                    <tr>
                        <th scope="col">From</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Message</th>
                        <th scope="col">Received</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr>
                        <td>
                            <strong><?= esc($message['name']) ?></strong>
                            <div class="small text-muted-bh"><?= esc($message['email']) ?></div>
                        </td>
                        <td><?= esc($message['subject'] ?? '—') ?></td>
                        <td><div class="text-truncate" style="max-width:300px"><?= esc($message['message']) ?></div></td>
                        <td class="small text-muted-bh"><?= esc(format_date($message['created_at'], 'M j, g:i A')) ?></td>
                        <td><?= empty($message['is_read']) ? '<span class="badge-gold">Unread</span>' : '<span class="badge-outline">Read</span>' ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= esc(base_url('admin/messages/view.php')) ?>?id=<?= (int)$message['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="View message"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <form method="post" action="<?= esc(base_url('admin/messages/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete this message?" aria-label="Delete message"><i class="bi bi-trash" aria-hidden="true"></i></button>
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