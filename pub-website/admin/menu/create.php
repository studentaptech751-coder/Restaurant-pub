<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'New Menu Item';
$errors = [];
$item   = ['status' => 'active', 'sort_order' => 0];
$categories = [];

try {
    $categories = db()->query("SELECT * FROM menu_categories ORDER BY sort_order ASC")->fetchAll();
} catch (Throwable $e) {
}

if (is_post()) {
    csrf_check();

    $item = [
        'name'        => admin_post_str('name', 150),
        'category_id' => admin_post_int('category_id'),
        'description' => admin_post_str('description', 2000),
        'price'       => admin_post_float('price'),
        'sort_order'  => admin_post_int('sort_order'),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status'      => in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active',
        'image'       => null,
    ];

    if (mb_strlen($item['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }

    $validCategory = false;
    foreach ($categories as $category) {
        if ((int)$category['id'] === $item['category_id']) {
            $validCategory = true;
            break;
        }
    }
    if (!$validCategory) {
        $errors['category_id'] = 'Please choose a category.';
    }

    if ($item['price'] < 0) {
        $errors['price'] = 'Price cannot be negative.';
    }

    if (($_FILES['image']['name'] ?? '') !== '') {
        $upload = handle_image_upload($_FILES['image'], 'menu');
        if ($upload['success']) {
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare("INSERT INTO menu_items (category_id, name, slug, description, price, image, is_featured, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $item['category_id'],
                $item['name'],
                admin_unique_slug('menu_items', $item['name']),
                $item['description'] !== '' ? $item['description'] : null,
                $item['price'],
                $item['image'],
                $item['is_featured'],
                $item['status'],
                $item['sort_order'],
            ]);
            set_flash('success', 'Menu item created.');
            redirect('admin/menu/index.php');
        } catch (Throwable $e) {
            $errors['name'] = 'Could not save the item. Please try again.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Create Menu Item</h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/menu/create.php');
        $submitLabel = 'Create Item';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>