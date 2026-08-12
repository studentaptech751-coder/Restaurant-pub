<?php
if (!defined('ROOT_PATH')) {
    exit;
}
?>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-start admin-offcanvas d-lg-none" tabindex="-1" id="adminMobileNav" aria-labelledby="adminMobileNavLabel">
    <div class="offcanvas-header border-bottom">
        <span class="brand" id="adminMobileNavLabel">
            <img src="<?= esc(image_src(setting('logo'), 'assets/images/logo/logo.svg')) ?>" alt="" class="brand-mark" aria-hidden="true">
            <span class="brand-text">
                <span class="brand-name"><?= esc(site_name()) ?></span>
                <span class="brand-tagline">Admin Panel</span>
            </span>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body">
        <nav aria-label="Admin mobile navigation">
            <?= render_admin_nav() ?>
        </nav>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= esc(base_url('admin/assets/js/admin.js')) ?>"></script>
</body>
</html>