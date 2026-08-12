<?php
declare(strict_types=1);

define('APP_SLUG', 'blackhart');
define('APP_VERSION', '1.0.0');

define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

define('UPLOAD_DIR_MENU', UPLOADS_PATH . '/menu');
define('UPLOAD_DIR_EVENTS', UPLOADS_PATH . '/events');
define('UPLOAD_DIR_GALLERY', UPLOADS_PATH . '/gallery');
define('UPLOAD_DIR_REVIEWS', UPLOADS_PATH . '/reviews');
define('UPLOAD_DIR_SETTINGS', UPLOADS_PATH . '/settings');

define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);
define('ALLOWED_IMAGE_MIMES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('ALLOWED_IMAGE_EXTS', ['jpg', 'jpeg', 'png', 'webp', 'gif']);

define('SESSION_NAME', 'blackhart_session');
define('SESSION_LIFETIME', 7200);

define('ITEMS_PER_PAGE', 12);