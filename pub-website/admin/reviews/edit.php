<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Edit Review';
$errors = [];

$id = admin_get_int('id');
if ($id <= 0) {
    redirect('admin/reviews/index.php');
}

try {
    $stmt = db()->prepare('SELECT * FROM reviews WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
} catch (Throwable $e) {
    $item = false;
}

if (!$item) {
    set_flash('error', 'Review not found.');
    redirect('admin/reviews/index.php');
}

if (is_post()) {
    csrf_check();

    $item['name']    = admin_post_str('name', 120);
    $item['rating']  = min(5, max(1, admin_post_int('rating', 5)));
    $item['title']   = admin_post_str('title', 150);
    $item['content'] = admin_post_str('content', 3000);
    $item['status']  = in_array($_POST['status'] ?? '', ['approved', 'pending', 'rejected'], true) ? $_POST['status'] : 'approved';

    if (mb_strlen($item['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }
    if (mb_strlen($item['content']) < 5) {
        $errors['content'] = 'Please write the review text.';
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare('UPDATE reviews SET name = ?, rating = ?, title = ?, content = ?, status = ? WHERE id = ?');
            $stmt->execute([
                $item['name'],
                $item['rating'],
                $item['title'] !== '' ? $item['title'] : null,
                $item['content'],
                $item['status'],
                $id,
            ]);
            set_flash('success', 'Review updated.');
            redirect('admin/reviews/index.php');
        } catch (Throwable $e) {
            $errors['name'] = 'Could not update the review.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Edit Review by <?= esc($item['name']) ?></h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/reviews/edit.php') . '?id=' . $id;
        $submitLabel = 'Save Changes';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>