<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/reviews/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $delete = db()->prepare('DELETE FROM reviews WHERE id = ?');
    $delete->execute([$id]);
    set_flash('success', 'Review deleted.');
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the review.');
}

redirect('admin/reviews/index.php');