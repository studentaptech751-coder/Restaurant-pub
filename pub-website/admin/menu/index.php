<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Menu Items';

$categoryFilter = admin_get_int('category');
$categories = [];
$items = [];

try {
    $categories = db()->query("SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC")->fetchAll();

    if ($categoryFilter > 0) {
        $stmt = db()->prepare("SELECT mi.*, mc.name AS category_name FROM menu_items mi JOIN menu_categories mc ON mc.id = mi.category_id WHERE mi.category_id = ? ORDER BY mi.sort_order ASC, mi.id ASC");
        $stmt->execute([$categoryFilter]);
        $items = $stmt->fetchAll();
    } else {
        $items = db()->query("SELECT mi.*, mc.name AS category_name FROM menu_items mi JOIN menu_categories mc ON mc.id = mi.category_id ORDER BY mc.sort_order ASC, mi.sort_order ASC, mi.id ASC")->fetchAll();
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= esc(base_url('admin/menu/create.php')) ?>" class="btn btn-gold btn-sm-bh"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New Item</a>
        <a href="<?= esc(base_url('admin/menu/categories.php')) ?>" class="btn btn-outline-gold btn-sm-bh"><i class="bi bi-tags me-1" aria-hidden="true"></i>Categories</a>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <select class="form-select form-select-sm w-auto" onchange="window.location=this.value ? '<?= esc(base_url('admin/menu/index.php')) ?>?category=' + this.value : '<?= esc(base_url('admin/menu/index.php')) ?>'" aria-label="Filter by category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= $categoryFilter === (int)$category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="search" class="form-control form-control-sm w-auto js-table-search" data-target="#menuTable" placeholder="Search items…" aria-label="Search menu items">
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($items)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x" aria-hidden="true"></i>
            No menu items found. Create the first one.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh" id="menuTable">
                <thead>
                    <tr>
                        <th scope="col">Item</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Featured</th>
                        <th scope="col">Sort</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= esc(image_src($item['image'])) ?>" alt="" width="44" height="44" class="rounded object-fit-cover" loading="lazy">
                                <div>
                                    <strong><?= esc($item['name']) ?></strong>
                                    <div class="small text-muted-bh text-truncate" style="max-width:280px"><?= esc(excerpt($item['description'], 60)) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= esc($item['category_name']) ?></td>
                        <td class="text-gold"><?= esc(money($item['price'])) ?></td>
                        <td><?= !empty($item['is_featured']) ? '<i class="bi bi-star-fill text-gold" aria-label="Featured"></i>' : '<span class="text-muted-bh">—</span>' ?></td>
                        <td><?= (int)$item['sort_order'] ?></td>
                        <td><?= admin_status_badge((string)$item['status']) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= esc(base_url('admin/menu/edit.php')) ?>?id=<?= (int)$item['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="Edit <?= esc($item['name']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="post" action="<?= esc(base_url('admin/menu/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete &quot;<?= esc($item['name']) ?>&quot; permanently?" aria-label="Delete <?= esc($item['name']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>