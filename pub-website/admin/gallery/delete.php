<?php
require_once __DIR__ . '/../includes/crud.php';

require_admin();

if (!is_post()) {
    redirect('admin/gallery/index.php');
}

csrf_check();

$id = admin_post_int('id');

try {
    $stmt = db()->prepare('SELECT image FROM gallery WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();

    if ($item) {
        admin_delete_upload($item['image']);
        $delete = db()->prepare('DELETE FROM gallery WHERE id = ?');
        $delete->execute([$id]);
        set_flash('success', 'Image deleted.');
    } else {
        set_flash('error', 'Image not found.');
    }
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the image.');
}

redirect('admin/gallery/index.php');