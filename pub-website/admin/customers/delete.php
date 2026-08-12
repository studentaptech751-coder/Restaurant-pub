<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/customers/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $delete = db()->prepare('DELETE FROM customers WHERE id = ?');
    $delete->execute([$id]);
    set_flash('success', 'Customer deleted. Their reservations were kept and unlinked.');
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the customer.');
}

redirect('admin/customers/index.php');