<?php
require_once __DIR__ . '/../includes/crud.php';

$admin_page_title = 'New Event';
$errors = [];
$item   = ['status' => 'published', 'event_type' => 'special_event'];

if (is_post()) {
    csrf_check();

    $item = [
        'title'       => admin_post_str('title', 180),
        'event_type'  => admin_post_str('event_type', 30),
        'event_date'  => admin_post_str('event_date', 10),
        'event_time'  => admin_post_str('event_time', 8),
        'end_time'    => admin_post_str('end_time', 8),
        'location'    => admin_post_str('location', 150),
        'description' => admin_post_str('description', 4000),
        'status'      => in_array($_POST['status'] ?? '', ['published', 'draft', 'cancelled'], true) ? $_POST['status'] : 'published',
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'image'       => null,
    ];

    if (mb_strlen($item['title']) < 2) {
        $errors['title'] = 'Title must be at least 2 characters.';
    }

    $date = DateTime::createFromFormat('Y-m-d', $item['event_date']);
    if (!$date || $date->format('Y-m-d') !== $item['event_date']) {
        $errors['event_date'] = 'Please provide a valid date.';
    }

    if (($_FILES['image']['name'] ?? '') !== '') {
        $upload = handle_image_upload($_FILES['image'], 'events');
        if ($upload['success']) {
            $item['image'] = $upload['path'];
        } else {
            $errors['image'] = $upload['message'];
        }
    }

    if (empty($errors)) {
        try {
            $stmt = db()->prepare("INSERT INTO events (title, slug, description, event_date, event_time, end_time, image, location, event_type, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $item['title'],
                admin_unique_slug('events', $item['title']),
                $item['description'] !== '' ? $item['description'] : null,
                $item['event_date'],
                $item['event_time'] !== '' ? $item['event_time'] . ':00' : null,
                $item['end_time'] !== '' ? $item['end_time'] . ':00' : null,
                $item['image'],
                $item['location'] !== '' ? $item['location'] : null,
                $item['event_type'],
                $item['is_featured'],
                $item['status'],
            ]);
            set_flash('success', 'Event created.');
            redirect('admin/events/index.php');
        } catch (Throwable $e) {
            $errors['title'] = 'Could not save the event.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Create Event</h2>
    </div>
    <div class="admin-card-body">
        <?php
        $formAction  = base_url('admin/events/create.php');
        $submitLabel = 'Create Event';
        require __DIR__ . '/_form.php';
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>