<?php
if (!defined('ROOT_PATH')) {
    exit;
}
?>
<form method="post" action="<?= esc($formAction) ?>" class="form-luxe" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="rv_name">Guest Name <span class="req">*</span></label>
            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="rv_name" name="name" value="<?= esc($item['name'] ?? '') ?>" maxlength="120" required>
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= esc($errors['name']) ?></div><?php endif; ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="rv_rating">Rating</label>
            <select class="form-select" id="rv_rating" name="rating">
                <?php for ($r = 5; $r >= 1; $r--): ?>
                <option value="<?= $r ?>" <?= (int)($item['rating'] ?? 5) === $r ? 'selected' : '' ?>><?= $r ?> / 5</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="rv_status">Status</label>
            <select class="form-select" id="rv_status" name="status">
                <option value="approved" <?= ($item['status'] ?? 'approved') === 'approved' ? 'selected' : '' ?>>Approved</option>
                <option value="pending" <?= ($item['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="rejected" <?= ($item['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="rv_title">Title</label>
            <input type="text" class="form-control" id="rv_title" name="title" value="<?= esc($item['title'] ?? '') ?>" maxlength="150">
        </div>
        <div class="col-12">
            <label class="form-label" for="rv_content">Review <span class="req">*</span></label>
            <textarea class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>" id="rv_content" name="content" rows="4" maxlength="3000" required><?= esc($item['content'] ?? '') ?></textarea>
            <?php if (isset($errors['content'])): ?><div class="invalid-feedback d-block"><?= esc($errors['content']) ?></div><?php endif; ?>
        </div>
        <div class="col-12 d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-gold"><?= esc($submitLabel) ?></button>
            <a href="<?= esc(base_url('admin/reviews/index.php')) ?>" class="btn btn-ghost">Cancel</a>
        </div>
    </div>
</form>