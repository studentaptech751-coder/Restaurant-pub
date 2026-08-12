<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Customers';

$customers = [];
try {
    $customers = db()->query("SELECT c.*, (SELECT COUNT(*) FROM reservations r WHERE r.customer_id = c.id) AS res_count FROM customers c ORDER BY c.created_at DESC, c.id DESC")->fetchAll();
} catch (Throwable $e) {
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-end mb-4">
    <input type="search" class="form-control form-control-sm w-auto js-table-search" data-target="#customersTable" placeholder="Search customers…" aria-label="Search customers">
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (empty($customers)): ?>
        <div class="empty-state">
            <i class="bi bi-people" aria-hidden="true"></i>
            No customers yet. They are created automatically from reservations and contact messages.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-bh" id="customersTable">
                <thead>
                    <tr>
                        <th scope="col">Customer</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Reservations</th>
                        <th scope="col">Since</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="review-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($customer['name'], 0, 1))) ?></span>
                                <div>
                                    <strong><?= esc($customer['name']) ?></strong>
                                    <div class="small text-muted-bh"><?= esc($customer['email'] ?? '—') ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= esc($customer['phone'] ?? '—') ?></td>
                        <td><span class="badge-gold"><?= (int)$customer['res_count'] ?></span></td>
                        <td class="small text-muted-bh"><?= esc(format_date($customer['created_at'], 'M j, Y')) ?></td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="<?= esc(base_url('admin/customers/view.php')) ?>?id=<?= (int)$customer['id'] ?>" class="btn btn-outline-gold btn-sm-bh" aria-label="View <?= esc($customer['name']) ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <form method="post" action="<?= esc(base_url('admin/customers/delete.php')) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$customer['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm-bh js-confirm" data-confirm="Delete this customer? Their reservations will be kept but unlinked." aria-label="Delete <?= esc($customer['name']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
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