<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Menu Categories';

if (is_post()) {
    csrf_check();

    $action = admin_post_str('action', 20);

    try {
        if ($action === 'create') {
            $name = admin_post_str('name', 100);
            if (mb_strlen($name) < 2) {
                set_flash('error', 'Category name must be at least 2 characters.');
            } else {
                $stmt = db()->prepare('INSERT INTO menu_categories (name, slug, description, icon, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([
                    $name,
                    admin_unique_slug('menu_categories', $name),
                    admin_post_str('description', 255) ?: null,
                    admin_post_str('icon', 50) ?: null,
                    admin_post_int('sort_order'),
                    in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active',
                ]);
                set_flash('success', 'Category created.');
            }
        }

        if ($action === 'update') {
            $id = admin_post_int('id');
            $name = admin_post_str('name', 100);
            if ($id <= 0 || mb_strlen($name) < 2) {
                set_flash('error', 'A valid category name is required.');
            } else {
                $stmt = db()->prepare('UPDATE menu_categories SET name = ?, description = ?, icon = ?, sort_order = ?, status = ? WHERE id = ?');
                $stmt->execute([
                    $name,
                    admin_post_str('description', 255) ?: null,
                    admin_post_str('icon', 50) ?: null,
                    admin_post_int('sort_order'),
                    in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active',
                    $id,
                ]);
                set_flash('success', 'Category updated.');
            }
        }

        if ($action === 'delete') {
            $id = admin_post_int('id');
            $count = db()->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ?');
            $count->execute([$id]);
            if ((int)$count->fetchColumn() > 0) {
                set_flash('error', 'This category still contains menu items. Move or delete them first.');
            } else {
                $delete = db()->prepare('DELETE FROM menu_categories WHERE id = ?');
                $delete->execute([$id]);
                set_flash('success', 'Category deleted.');
            }
        }
    } catch (Throwable $e) {
        set_flash('error', 'The operation failed. Please try again.');
    }

    redirect('admin/menu/categories.php');
}

$categories = [];
try {
    $categories = db()->query('SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC')->fetchAll();
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">New Category</h2>
            </div>
            <div class="admin-card-body">
                <form method="post" class="form-luxe" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label" for="cat_name">Name <span class="req">*</span></label>
                        <input type="text" class="form-control" id="cat_name" name="name" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="cat_icon">Icon Class</label>
                        <input type="text" class="form-control" id="cat_icon" name="icon" maxlength="50" placeholder="bi-cup-straw">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="cat_desc">Description</label>
                        <input type="text" class="form-control" id="cat_desc" name="description" maxlength="255">
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label" for="cat_sort">Sort</label>
                            <input type="number" class="form-control" id="cat_sort" name="sort_order" value="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="cat_status">Status</label>
                            <select class="form-select" id="cat_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Create Category</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Existing Categories</h2>
            </div>
            <div class="admin-card-body p-0">
                <?php if (empty($categories)): ?>
                <div class="empty-state">
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    No categories yet.
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table-bh">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Icon</th>
                                <th scope="col">Sort</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                            <?php $formId = 'cat-form-' . (int)$category['id']; ?>
                            <tr>
                                <td>
                                    <form method="post" id="<?= esc($formId) ?>" class="m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
                                        <input type="text" class="form-control form-control-sm" name="name" value="<?= esc($category['name']) ?>" maxlength="100" required>
                                        <?php if (!empty($category['description'])): ?>
                                        <div class="small text-muted-bh mt-1"><?= esc($category['description']) ?></div>
                                        <?php endif; ?>
                                    </form>
                                </td>
                                <td><input type="text" form="<?= esc($formId) ?>" class="form-control form-control-sm" name="icon" value="<?= esc($category['icon']) ?>" maxlength="50"></td>
                                <td><input type="number" form="<?= esc($formId) ?>" class="form-control form-control-sm" name="sort_order" value="<?= (int)$category['sort_order'] ?>" style="width:80px"></td>
                                <td>
                                    <select form="<?= esc($formId) ?>" class="form-select form-select-sm" name="status">
                                        <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button type="submit" form="<?= esc($formId) ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="Save <?= esc($category['name']) ?>"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                                        <form method="post" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
                                            <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete category &quot;<?= esc($category['name']) ?>&quot;?" aria-label="Delete <?= esc($category['name']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>