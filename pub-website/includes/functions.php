<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

if (PHP_SAPI !== 'cli') {
    start_session();
}

function esc($value = null): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    return $path === '' ? BASE_URL : BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return base_url($path);
}

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

function get_settings(): array
{
    static $settings = null;

    if ($settings === null) {
        $settings = [];
        try {
            $stmt = db()->query('SELECT setting_key, setting_value FROM settings');
            while ($row = $stmt->fetch()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            $settings = [];
        }
    }

    return $settings;
}

function setting(string $key, ?string $default = null): ?string
{
    $settings = get_settings();
    return $settings[$key] ?? $default;
}

function site_name(): string
{
    return setting('pub_name', 'Baba Yaga');
}

function money($amount): string
{
    $currency = setting('currency', '€');
    $value    = (float)$amount;
    $decimals = floor(abs($value)) === abs($value) ? 0 : 2;
    return number_format($value, $decimals, ',', ' ') . ' ' . $currency;
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

function render_flash(): string
{
    $html = '';
    $map  = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];

    foreach ($map as $key => $type) {
        $message = get_flash($key);
        if ($message !== null) {
            $html .= '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">'
                   . esc($message)
                   . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>'
                   . '</div>';
        }
    }

    return $html;
}

function format_time(?string $time): string
{
    if ($time === null || $time === '') {
        return '';
    }
    $ts = strtotime($time);
    return $ts === false ? '' : date('g:i A', $ts);
}

function format_date(?string $date, string $format = 'D, M j, Y'): string
{
    if ($date === null || $date === '') {
        return '';
    }
    $ts = strtotime($date);
    return $ts === false ? '' : date($format, $ts);
}

function excerpt(?string $text, int $length = 120): string
{
    $text = trim(strip_tags((string)$text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '…';
}

function get_opening_hours(): array
{
    static $hours = null;

    if ($hours === null) {
        $hours = [];
        try {
            $stmt  = db()->query("SELECT * FROM opening_hours ORDER BY FIELD(day,'monday','tuesday','wednesday','thursday','friday','saturday','sunday')");
            $hours = $stmt->fetchAll();
        } catch (Throwable $e) {
            $hours = [];
        }
    }

    return $hours;
}

function nav_active(string $page): string
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $current === $page ? 'active' : '';
}

function current_year(): string
{
    return date('Y');
}

function valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function image_src(?string $path, string $fallback = 'assets/images/placeholder.svg'): string
{
    if ($path !== null && $path !== '') {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        if (is_file(ROOT_PATH . '/' . ltrim($path, '/'))) {
            return base_url($path);
        }
    }
    return base_url($fallback);
}

function handle_image_upload(array $file, string $subdir): array
{
    $result = ['success' => false, 'message' => '', 'path' => ''];

    if (!isset($file['error']) || is_array($file['error'])) {
        $result['message'] = 'Téléversement invalide.';
        return $result;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'Échec du téléversement. Veuillez réessayer.';
        return $result;
    }

    if ($file['size'] <= 0 || $file['size'] > MAX_UPLOAD_SIZE) {
        $result['message'] = 'Fichier trop volumineux. Taille maximale : 5 Mo.';
        return $result;
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
       $result['message'] = "Le fichier n'est pas une image valide.";
        return $result;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, ALLOWED_IMAGE_MIMES, true)) {
        $result['message'] = 'Seuls les formats JPG, PNG, WEBP ou GIF sont acceptés.';
        return $result;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXTS, true)) {
        $result['message'] = 'Extension de fichier invalide.';
        return $result;
    }

    $targetDir = UPLOADS_PATH . '/' . trim($subdir, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $newName = bin2hex(random_bytes(16)) . '.' . $ext;
    $target  = $targetDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $result['message'] = "Impossible d'enregistrer le fichier.";
        return $result;
    }

    $result['success'] = true;
    $result['path']    = 'uploads/' . trim($subdir, '/') . '/' . $newName;

    return $result;
}

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/performance.php';