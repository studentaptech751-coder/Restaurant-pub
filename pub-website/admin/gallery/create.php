<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Add Gallery Image';
$errors = [];
$item   = ['status' => 'active', 'sort_order' => 0];

if (is_post()) {
    csrf_check();

    $item = [
        'title'       => admin_post_str('title', 150),
        'category'    => admin_post_str('category', 80),
        'description' => admin_post_str('description', 255),
        'sort_order'  => admin_post_int('sort_order'),
        'status'      => in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active',
    ];

    if (($_FILES['image']['name'] ?? '') === '') {
        $errors['image'] = 'Please choose an image.';
    } else {
        $upload = handle_image_upload($_FILES['image'], 'gallery');
        if ($upload['success']) {
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare('INSERT INTO gallery (title, description, image, category, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $item['title'] !== '' ? $item['title'] : null,
                $item['description'] !== '' ? $item['description'] : null,
                $item['image'],
                $item['category'] !== '' ? $item['category'] : null,
                $item['sort_order'],
                $item['status'],
            ]);
            set_flash('success', 'Image added to the gallery.');
            redirect('admin/gallery/index.php');
        } catch (Throwable $e) {
            $errors['image'] = 'Could not save the image.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Add Gallery Image</h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction    = base_url('admin/gallery/create.php');
        $submitLabel   = 'Add Image';
        $imageRequired = true;
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>