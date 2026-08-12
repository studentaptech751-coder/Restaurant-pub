<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/events/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $stmt = db()->prepare('SELECT image FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $event = $stmt->fetch();

    if ($event) {
        admin_delete_upload($event['image']);
        $delete = db()->prepare('DELETE FROM events WHERE id = ?');
        $delete->execute([$id]);
        set_flash('success', 'Event deleted.');
    } else {
        set_flash('error', 'Event not found.');
    }
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the event.');
}

redirect('admin/events/index.php');