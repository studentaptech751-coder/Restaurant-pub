<?php
if (!defined('ROOT_PATH')) {
    exit;
}
?>
<form method="post" action="<?= esc($formAction) ?>" enctype="multipart/form-data" class="form-luxe" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="mi_name">Name <span class="req">*</span></label>
            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="mi_name" name="name" value="<?= esc($item['name'] ?? '') ?>" maxlength="150" required>
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= esc($errors['name']) ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="mi_category">Category <span class="req">*</span></label>
            <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="mi_category" name="category_id" required>
                <option value="">Choose…</option>
                <?php foreach ($categories as $category): ?>
                <option value="<?= (int)$category['id'] ?>" <?= (int)($item['category_id'] ?? 0) === (int)$category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?><div class="invalid-feedback d-block"><?= esc($errors['category_id']) ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="mi_price">Price <span class="req">*</span></label>
            <input type="number" step="0.01" min="0" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" id="mi_price" name="price" value="<?= esc((string)($item['price'] ?? '')) ?>" required>
            <?php if (isset($errors['price'])): ?><div class="invalid-feedback d-block"><?= esc($errors['price']) ?></div><?php endif; ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="mi_sort">Sort Order</label>
            <input type="number" class="form-control" id="mi_sort" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="mi_status">Status</label>
            <select class="form-select" id="mi_status" name="status">
                <option value="active" <?= ($item['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($item['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="mi_desc">Description</label>
            <textarea class="form-control" id="mi_desc" name="description" rows="3" maxlength="2000"><?= esc($item['description'] ?? '') ?></textarea>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="mi_image">Image</label>
            <input type="file" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" id="mi_image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
            <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= esc($errors['image']) ?></div><?php endif; ?>
            <div class="small text-muted-bh mt-1">JPG, PNG, WEBP or GIF · max 5MB · leave empty to keep current image</div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <?php if (!empty($item['image'])): ?>
            <img src="<?= esc(image_src($item['image'])) ?>" alt="Current image" width="96" height="72" class="rounded object-fit-cover">
            <?php endif; ?>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="mi_featured" name="is_featured" value="1" <?= !empty($item['is_featured']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="mi_featured">Feature on the homepage</label>
            </div>
        </div>
        <div class="col-12 d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-gold"><?= esc($submitLabel) ?></button>
            <a href="<?= esc(base_url('admin/menu/index.php')) ?>" class="btn btn-ghost">Cancel</a>
        </div>
    </div>
</form>