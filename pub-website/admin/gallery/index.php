<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Gallery';

$categoryFilter = admin_get_str('category');
$items = [];

try {
    if ($categoryFilter !== '') {
        $stmt = db()->prepare('SELECT * FROM gallery WHERE category = ? ORDER BY sort_order ASC, id ASC');
        $stmt->execute([$categoryFilter]);
        $items = $stmt->fetchAll();
    } else {
        $items = db()->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC')->fetchAll();
    }
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <a href="<?= esc(base_url('admin/gallery/create.php')) ?>" class="btn btn-gold btn-sm-bh"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add Image</a>
    <select class="form-select form-select-sm w-auto" onchange="window.location=this.value ? '<?= esc(base_url('admin/gallery/index.php')) ?>?category=' + encodeURIComponent(this.value) : '<?= esc(base_url('admin/gallery/index.php')) ?>'" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach (['interior', 'drinks', 'food', 'events', 'people'] as $category): ?>
        <option value="<?= esc($category) ?>" <?= $categoryFilter === $category ? 'selected' : '' ?>><?= esc(ucfirst($category)) ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="admin-card">
    <div class="admin-card-body">
        <?php if (empty($items)): ?>
        <div class="empty-state">
            <i class="bi bi-images" aria-hidden="true"></i>
            No gallery images yet.
        </div>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($items as $item): ?>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="admin-card overflow-hidden">
                    <img src="<?= esc(image_src($item['image'])) ?>" alt="<?= esc($item['title'] ?? 'Gallery image') ?>" class="w-100 object-fit-cover" style="height:140px" loading="lazy">
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <strong class="small text-truncate"><?= esc($item['title'] ?? 'Untitled') ?></strong>
                            <?= admin_status_badge((string)$item['status']) ?>
                        </div>
                        <div class="small text-muted-bh mb-2"><?= esc(ucfirst((string)$item['category'])) ?> · Sort <?= (int)$item['sort_order'] ?></div>
                        <div class="d-flex gap-2">
                            <a href="<?= esc(base_url('admin/gallery/edit.php')) ?>?id=<?= (int)$item['id'] ?>" class="btn btn-outline-gold btn-sm-bh flex-fill">Edit</a>
                            <form method="post" action="<?= esc(base_url('admin/gallery/delete.php')) ?>" class="m-0">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete this image?" aria-label="Delete image"><i class="bi bi-trash" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>