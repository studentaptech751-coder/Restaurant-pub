<?php
if (!defined('ROOT_PATH')) {
    exit;
}
?>
<form method="post" action="<?= esc($formAction) ?>" enctype="multipart/form-data" class="form-luxe" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="ga_title">Title</label>
            <input type="text" class="form-control" id="ga_title" name="title" value="<?= esc($item['title'] ?? '') ?>" maxlength="150">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="ga_category">Category</label>
            <input type="text" class="form-control" id="ga_category" name="category" value="<?= esc($item['category'] ?? '') ?>" maxlength="80" list="galleryCategories" placeholder="interior, drinks, food…">
            <datalist id="galleryCategories">
                <option value="interior"></option>
                <option value="drinks"></option>
                <option value="food"></option>
                <option value="events"></option>
                <option value="people"></option>
            </datalist>
        </div>
        <div class="col-12">
            <label class="form-label" for="ga_desc">Description</label>
            <input type="text" class="form-control" id="ga_desc" name="description" value="<?= esc($item['description'] ?? '') ?>" maxlength="255">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ga_sort">Sort Order</label>
            <input type="number" class="form-control" id="ga_sort" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ga_status">Status</label>
            <select class="form-select" id="ga_status" name="status">
                <option value="active" <?= ($item['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($item['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ga_image">Image <?= $imageRequired ? '<span class="req">*</span>' : '' ?></label>
            <input type="file" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" id="ga_image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" <?= $imageRequired ? 'required' : '' ?>>
            <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= esc($errors['image']) ?></div><?php endif; ?>
        </div>
        <?php if (!empty($item['image'])): ?>
        <div class="col-12">
            <img src="<?= esc(image_src($item['image'])) ?>" alt="Current image" width="140" height="100" class="rounded object-fit-cover">
        </div>
        <?php endif; ?>
        <div class="col-12 d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-gold"><?= esc($submitLabel) ?></button>
            <a href="<?= esc(base_url('admin/gallery/index.php')) ?>" class="btn btn-ghost">Cancel</a>
        </div>
    </div>
</form>