<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'Add Review';
$errors = [];
$item   = ['rating' => 5, 'status' => 'approved'];

if (is_post()) {
    csrf_check();

    $item = [
        'name'    => admin_post_str('name', 120),
        'rating'  => min(5, max(1, admin_post_int('rating', 5))),
        'title'   => admin_post_str('title', 150),
        'content' => admin_post_str('content', 3000),
        'status'  => in_array($_POST['status'] ?? '', ['approved', 'pending', 'rejected'], true) ? $_POST['status'] : 'approved',
    ];

    if (mb_strlen($item['name']) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }
    if (mb_strlen($item['content']) < 5) {
        $errors['content'] = 'Please write the review text.';
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare('INSERT INTO reviews (name, rating, title, content, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                $item['name'],
                $item['rating'],
                $item['title'] !== '' ? $item['title'] : null,
                $item['content'],
                $item['status'],
            ]);
            set_flash('success', 'Review added.');
            redirect('admin/reviews/index.php');
        } catch (Throwable $e) {
            $errors['name'] = 'Could not save the review.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Add Review</h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/reviews/create.php');
        $submitLabel = 'Add Review';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>