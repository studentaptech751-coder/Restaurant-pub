<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function admin_post_str(string $key, int $max = 255): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}

function admin_post_int(string $key, int $default = 0): int
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
    return $value === false ? $default : $value;
}

function admin_post_float(string $key, float $default = 0.0): float
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_FLOAT);
    return $value === false ? $default : $value;
}

function admin_get_int(string $key): int
{
    $value = filter_var($_GET[$key] ?? null, FILTER_VALIDATE_INT);
    return $value === false ? 0 : $value;
}

function admin_get_str(string $key, int $max = 100): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}

function admin_delete_upload(?string $path): void
{
    if ($path === null || $path === '') {
        return;
    }
    if (strpos($path, 'uploads/') !== 0) {
        return;
    }
    $full = ROOT_PATH . '/' . $path;
    if (is_file($full)) {
        @unlink($full);
    }
}

function admin_unique_slug(string $table, string $base, ?int $excludeId = null): string
{
    $slug = slugify($base);
    if ($slug === '') {
        $slug = 'item-' . time();
    }
    $candidate = $slug;
    $suffix = 2;

    while (true) {
        $sql = "SELECT COUNT(*) FROM `$table` WHERE slug = ?";
        $params = [$candidate];
        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if ((int)$stmt->fetchColumn() === 0) {
            break;
        }
        $candidate = $slug . '-' . $suffix;
        $suffix++;
    }

    return $candidate;
}

function admin_status_badge(string $status): string
{
    $map = [
        'active'    => ['badge-green', 'Active'],
        'inactive'  => ['badge-red', 'Inactive'],
        'published' => ['badge-green', 'Published'],
        'draft'     => ['badge-outline', 'Draft'],
        'cancelled' => ['badge-red', 'Cancelled'],
        'pending'   => ['badge-gold', 'Pending'],
        'approved'  => ['badge-green', 'Approved'],
        'rejected'  => ['badge-red', 'Rejected'],
        'confirmed' => ['badge-green', 'Confirmed'],
        'completed' => ['badge-blue', 'Completed'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-outline', ucfirst($status)];
    return '<span class="' . $class . '">' . $label . '</span>';
}