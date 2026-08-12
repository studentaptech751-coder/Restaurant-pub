<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Edit Gallery Image';
$errors = [];

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/gallery/index.php');
}

try {
    $stmt = db()->prepare('SELECT * FROM gallery WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
} catch (Throwable $e) {
    $item = false;
}

if (!$item) {
    set_flash('error', 'Image not found.');
    redirect('admin/gallery/index.php');
}

if (is_post()) {
    csrf_check();

    $item['title']       = admin_post_str('title', 150);
    $item['category']    = admin_post_str('category', 80);
    $item['description'] = admin_post_str('description', 255);
    $item['sort_order']  = admin_post_int('sort_order');
    $item['status']      = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';

    if (($_FILES['image']['name'] ?? '') !== '') {
        $upload = handle_image_upload($_FILES['image'], 'gallery');
        if ($upload['success']) {
            admin_delete_upload($item['image']);
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare('UPDATE gallery SET title = ?, description = ?, image = ?, category = ?, sort_order = ?, status = ? WHERE id = ?');
            $stmt->execute([
                $item['title'] !== '' ? $item['title'] : null,
                $item['description'] !== '' ? $item['description'] : null,
                $item['image'],
                $item['category'] !== '' ? $item['category'] : null,
                $item['sort_order'],
                $item['status'],
                $id,
            ]);
            set_flash('success', 'Image updated.');
            redirect('admin/gallery/index.php');
        } catch (Throwable $e) {
            $errors['image'] = 'Could not update the image.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Edit: <?= esc($item['title'] ?? 'Gallery image') ?></h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction    = base_url('admin/gallery/edit.php') . '?id=' . $id;
        $submitLabel   = 'Save Changes';
        $imageRequired = false;
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>