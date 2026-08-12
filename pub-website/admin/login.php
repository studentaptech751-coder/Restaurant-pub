<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('admin/dashboard.php');
}

$errors   = [];
$username = '';

if (is_post()) {
    csrf_check();

    $now       = time();
    $lockUntil = $_SESSION['login_lock_until'] ?? 0;

    if ($lockUntil > $now) {
        $errors[] = 'Trop de tentatives. Veuillez patienter ' . ($lockUntil - $now) . ' secondes.';
    } else {
        $rawUser  = $_POST['username'] ?? '';
        $rawPass  = $_POST['password'] ?? '';
        $username = is_string($rawUser) ? trim($rawUser) : '';
        $password = is_string($rawPass) ? $rawPass : '';

        if ($username === '' || $password === '') {
            $errors[] = 'Veuillez saisir l’identifiant et le mot de passe.';
        } else {
            try {
                if (attempt_login($username, $password)) {
                    unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
                    $admin = current_admin();
                    set_flash('success', 'Bienvenue, ' . ($admin['full_name'] ?? '') . '.');
                    redirect('admin/dashboard.php');
                }
            } catch (Throwable $e) {
            }

            usleep(250000);
            $_SESSION['login_attempts'] = (int)($_SESSION['login_attempts'] ?? 0) + 1;

            if ($_SESSION['login_attempts'] >= 5) {
                $_SESSION['login_lock_until'] = time() + 60;
                $_SESSION['login_attempts']   = 0;
                $errors[] = 'Trop de tentatives échouées. Veuillez patienter une minute.';
            } else {
                $errors[] = 'Identifiant ou mot de passe invalide.';
            }
        }
    }
}

$login_logo = image_src(setting('logo'), 'assets/images/logo/logo.svg');
?>
<!doctype html>
<html lang="fr" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Connexion · <?= esc(site_name()) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= esc($login_logo) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= esc(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= esc(base_url('admin/assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="text-center">
            <img src="<?= esc($login_logo) ?>" alt="" class="brand-mark admin-login-mark">
        </div>
        <h1 class="admin-login-title">Espace administration</h1>
        <p class="admin-login-sub"><?= esc(site_name()) ?> — réservé au personnel</p>

        <?= render_flash() ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="post" action="<?= esc(base_url('admin/login.php')) ?>" class="form-luxe" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="login_username">Identifiant</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="login_username" name="username" value="<?= esc($username) ?>" required autofocus autocomplete="username">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="login_password">Mot de passe</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input type="password" class="form-control" id="login_password" name="password" required autocomplete="current-password">
                    <button type="button" class="pass-toggle js-toggle-pass" data-target="#login_password" aria-label="Afficher ou masquer le mot de passe">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-gold w-100 btn-lg-bh">Se connecter</button>
        </form>

        <p class="text-center mt-4 mb-0">
            <a href="<?= esc(base_url('index.php')) ?>" class="small text-muted-bh">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Retour au site
            </a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= esc(base_url('admin/assets/js/admin.js')) ?>"></script>
</body>
</html>