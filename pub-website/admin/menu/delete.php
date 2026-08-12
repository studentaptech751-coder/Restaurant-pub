<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/menu/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $stmt = db()->prepare('SELECT image FROM menu_items WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();

    if ($item) {
        admin_delete_upload($item['image']);
        $delete = db()->prepare('DELETE FROM menu_items WHERE id = ?');
        $delete->execute([$id]);
        set_flash('success', 'Menu item deleted.');
    } else {
        set_flash('error', 'Menu item not found.');
    }
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the item.');
}

redirect('admin/menu/index.php');