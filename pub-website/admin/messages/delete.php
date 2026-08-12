<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/messages/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $delete = db()->prepare('DELETE FROM contact_messages WHERE id = ?');
    $delete->execute([$id]);
    set_flash('success', 'Message deleted.');
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the message.');
}

redirect('admin/messages/index.php');