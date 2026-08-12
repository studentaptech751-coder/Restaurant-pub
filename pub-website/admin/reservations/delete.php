<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/reservations/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $delete = db()->prepare('DELETE FROM reservations WHERE id = ?');
    $delete->execute([$id]);
    set_flash('success', 'Reservation deleted.');
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the reservation.');
}

redirect('admin/reservations/index.php');