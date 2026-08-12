<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Edit Event';
$errors = [];

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/events/index.php');
}

try {
    $stmt = db()->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
} catch (Throwable $e) {
    $item = false;
}

if (!$item) {
    set_flash('error', 'Event not found.');
    redirect('admin/events/index.php');
}

$item['event_time'] = $item['event_time'] !== null ? substr((string)$item['event_time'], 0, 5) : '';
$item['end_time']   = $item['end_time'] !== null ? substr((string)$item['end_time'], 0, 5) : '';

if (is_post()) {
    csrf_check();

    $item['title']       = admin_post_str('title', 180);
    $item['event_type']  = admin_post_str('event_type', 30);
    $item['event_date']  = admin_post_str('event_date', 10);
    $item['event_time']  = admin_post_str('event_time', 8);
    $item['end_time']    = admin_post_str('end_time', 8);
    $item['location']    = admin_post_str('location', 150);
    $item['description'] = admin_post_str('description', 4000);
    $item['status']      = in_array($_POST['status'] ?? '', ['published', 'draft', 'cancelled'], true) ? $_POST['status'] : 'published';
    $item['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;

    if (mb_strlen($item['title']) < 2) {
        $errors['title'] = 'Title must be at least 2 characters.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $item['event_date']);
    if (!$date || $date->format('Y-m-d') !== $item['event_date']) {
        $errors['event_date'] = 'Please provide a valid date.';
    }

    if (($_FILES['image']['name'] ?? '') !== '') {
        $upload = handle_image_upload($_FILES['image'], 'events');
        if ($upload['success']) {
            admin_delete_upload($item['image']);
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, end_time = ?, image = ?, location = ?, event_type = ?, is_featured = ?, status = ? WHERE id = ?");
            $stmt->execute([
                $item['title'],
                $item['description'] !== '' ? $item['description'] : null,
                $item['event_date'],
                $item['event_time'] !== '' ? $item['event_time'] . ':00' : null,
                $item['end_time'] !== '' ? $item['end_time'] . ':00' : null,
                $item['image'],
                $item['location'] !== '' ? $item['location'] : null,
                $item['event_type'],
                $item['is_featured'],
                $item['status'],
                $id,
            ]);
            set_flash('success', 'Event updated.');
            redirect('admin/events/index.php');
        } catch (Throwable $e) {
            $errors['title'] = 'Could not update the event.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Edit: <?= esc($item['title']) ?></h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/events/edit.php') . '?id=' . $id;
        $submitLabel = 'Save Changes';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>