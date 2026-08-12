<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Events';

$events = [];
try {
    $events = db()->query("SELECT * FROM events ORDER BY event_date DESC, id DESC")->fetchAll();
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <a href="<?= esc(base_url('admin/events/create.php')) ?>" class="btn btn-gold btn-sm-bh"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Event</a>
    <input type="search" class="form-control form-control-sm w-auto js-table-search" data-target="#eventsTable" placeholder="Search events…" aria-label="Search events">
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($events)): ?>
        <div class="empty-state">
            <i class="bi bi-calendar-x" aria-hidden="true"></i>
            No events yet.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh" id="eventsTable">
                <thead>
                    <tr>
                        <th scope="col">Event</th>
                        <th scope="col">Date &amp; Time</th>
                        <th scope="col">Type</th>
                        <th scope="col">Location</th>
                        <th scope="col">Featured</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= esc(image_src($event['image'])) ?>" alt="" width="44" height="44" class="rounded object-fit-cover" loading="lazy">
                                <strong><?= esc($event['title']) ?></strong>
                            </div>
                        </td>
                        <td><?= esc(format_date($event['event_date'], 'M j, Y')) ?> · <?= esc(format_time($event['event_time'])) ?></td>
                        <td><span class="badge-gold"><?= esc(event_type_label((string)$event['event_type'])) ?></span></td>
                        <td><?= esc($event['location'] ?? '—') ?></td>
                        <td><?= !empty($event['is_featured']) ? '<i class="bi bi-star-fill text-gold" aria-label="Featured"></i>' : '<span class="text-muted-bh">—</span>' ?></td>
                        <td><?= admin_status_badge((string)$event['status']) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= esc(base_url('admin/events/edit.php')) ?>?id=<?= (int)$event['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="Edit <?= esc($event['title']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= esc(base_url('admin/events/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete &quot;<?= esc($event['title']) ?>&quot;?" aria-label="Delete <?= esc($event['title']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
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