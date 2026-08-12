<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Edit Menu Item';
$errors = [];

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/menu/index.php');
}

try {
    $stmt = db()->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
} catch (Throwable $e) {
    $item = false;
}

if (!$item) {
    set_flash('error', 'Menu item not found.');
    redirect('admin/menu/index.php');
}

$categories = [];
try {
    $categories = db()->query("SELECT * FROM menu_categories ORDER BY sort_order ASC")->fetchAll();
} catch (Throwable $e) {
}

if (is_post()) {
    csrf_check();

    $item['name']        = admin_post_str('name', 150);
    $item['category_id'] = admin_post_int('category_id');
    $item['description'] = admin_post_str('description', 2000);
    $item['price']       = admin_post_float('price');
    $item['sort_order']  = admin_post_int('sort_order');
    $item['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $item['status']      = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';

    if (mb_strlen($item['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }
    if ($item['price'] < 0) {
        $errors['price'] = 'Price cannot be negative.';
    }

    if (($_FILES['image']['name'] ?? '') !== '') {
        $upload = handle_image_upload($_FILES['image'], 'menu');
        if ($upload['success']) {
            admin_delete_upload($item['image']);
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare("UPDATE menu_items SET category_id = ?, name = ?, description = ?, price = ?, image = ?, is_featured = ?, status = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([
                $item['category_id'],
                $item['name'],
                $item['description'] !== '' ? $item['description'] : null,
                $item['price'],
                $item['image'],
                $item['is_featured'],
                $item['status'],
                $item['sort_order'],
                $id,
            ]);
            set_flash('success', 'Menu item updated.');
            redirect('admin/menu/index.php');
        } catch (Throwable $e) {
            $errors['name'] = 'Could not update the item. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Edit: <?= esc($item['name']) ?></h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/menu/edit.php') . '?id=' . $id;
        $submitLabel = 'Save Changes';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>