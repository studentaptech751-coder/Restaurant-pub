<?php
require_once __DIR__ . '/includes/functions.php';

$page_key = 'reservations';

$errors = [];
$old    = [
    'name'            => '',
    'email'           => '',
    'phone'           => '',
    'date'            => '',
    'time'            => '',
    'guests'          => '2',
    'special_request' => '',
];

$minGuests = max(1, (int)setting('reservation_min_guests', '1'));
$maxGuests = max($minGuests, (int)setting('reservation_max_guests', '20'));
$minDate   = date('Y-m-d');
$maxDate   = date('Y-m-d', strtotime('+90 days'));

$timeSlots = [];
for ($m = 12 * 60; $m <= 22 * 60 + 30; $m += 30) {
    $timeSlots[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
}

$postStr = function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

if (is_post()) {
    csrf_check();

    if ($postStr('website') !== '') {
        $_SESSION['booking_success'] = ['name' => 'Client', 'date' => '', 'time' => '', 'guests' => '', 'status' => 'pending'];
        redirect('reservations.php');
    }

    $old['name']            = mb_substr($postStr('name'), 0, 120);
    $old['email']           = mb_substr($postStr('email'), 0, 150);
    $old['phone']           = mb_substr($postStr('phone'), 0, 30);
    $old['date']            = mb_substr($postStr('date'), 0, 10);
    $old['time']            = mb_substr($postStr('time'), 0, 8);
    $old['guests']          = $postStr('guests');
    $old['special_request'] = mb_substr($postStr('special_request'), 0, 1000);

    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Veuillez indiquer votre nom.';
    }

    if ($old['email'] === '' || !valid_email($old['email'])) {
        $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
    }

    if ($old['phone'] === '' || !preg_match('/^[0-9+\-\s()]{6,30}$/', $old['phone'])) {
        $errors['phone'] = 'Veuillez saisir un numéro de téléphone valide.';
    }

    $toMinutes = function (?string $t): int {
        $parts = explode(':', (string)$t);
        return ((int)($parts[0] ?? 0)) * 60 + (int)($parts[1] ?? 0);
    };

    $hours      = get_opening_hours();
    $hoursByDay = [];
    foreach ($hours as $h) {
        $hoursByDay[$h['day']] = $h;
    }

    $dateObj   = DateTime::createFromFormat('Y-m-d', $old['date']);
    $validDate = $dateObj instanceof DateTime && $dateObj->format('Y-m-d') === $old['date'];

    if ($old['date'] === '' || !$validDate) {
        $errors['date'] = 'Veuillez choisir une date valide.';
    } else {
        $today    = new DateTime('today');
        $furthest = (new DateTime('today'))->modify('+90 days');
        if ($dateObj < $today) {
            $errors['date'] = 'Veuillez choisir une date à venir.';
        } elseif ($dateObj > $furthest) {
            $errors['date'] = 'Nous prenons les réservations jusqu’à 90 jours à l’avance.';
        } else {
            $dayKey  = strtolower($dateObj->format('l'));
            $dayFr   = mb_strtolower(fr_day($dayKey));
            $dayRule = $hoursByDay[$dayKey] ?? null;

            if ($dayRule !== null && !empty($dayRule['is_closed'])) {
                $errors['date'] = 'Nous sommes fermés le ' . $dayFr . '. Veuillez choisir un autre jour.';
            } elseif ($dayRule !== null && $old['time'] !== '' && !empty($dayRule['open_time']) && !empty($dayRule['close_time'])) {
                if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $old['time'])) {
                    $errors['time'] = 'Veuillez choisir une heure valide.';
                } else {
                    $requestMinutes = $toMinutes($old['time']);
                    $openMinutes    = $toMinutes($dayRule['open_time']);
                    $closeMinutes   = $toMinutes($dayRule['close_time']);
                    if ($closeMinutes <= $openMinutes) {
                        $closeMinutes += 1440;
                    }
                    if ($requestMinutes < $openMinutes || $requestMinutes > $closeMinutes) {
                        $errors['time'] = 'Le ' . $dayFr . ', nous accueillons de '
                            . format_time($dayRule['open_time']) . ' à ' . format_time($dayRule['close_time']) . '.';
                    }
                }
            }
        }
    }

    if ($old['time'] === '' && !isset($errors['time'])) {
        $errors['time'] = 'Veuillez choisir une heure d’arrivée.';
    }

    $guests = filter_var($old['guests'], FILTER_VALIDATE_INT);
    if ($guests === false || $guests < $minGuests || $guests > $maxGuests) {
        $errors['guests'] = 'La réservation en ligne accepte de ' . $minGuests . ' à ' . $maxGuests . ' personnes.';
    }

    if (empty($errors)) {
        try {
            $pdo = db()->prepare('SELECT id FROM customers WHERE email = ? LIMIT 1');
            $pdo->execute([$old['email']]);
            $customer = $pdo->fetch();

            if ($customer) {
                $update = db()->prepare('UPDATE customers SET name = ?, phone = ? WHERE id = ?');
                $update->execute([$old['name'], $old['phone'], $customer['id']]);
                $customerId = (int)$customer['id'];
            } else {
                $insert = db()->prepare('INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)');
                $insert->execute([$old['name'], $old['email'], $old['phone']]);
                $customerId = (int)db()->lastInsertId();
            }

            $insert = db()->prepare(
                "INSERT INTO reservations
                    (customer_id, name, email, phone, reservation_date, reservation_time, guests, special_request, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
            );
            $insert->execute([
                $customerId,
                $old['name'],
                $old['email'],
                $old['phone'],
                $old['date'],
                $old['time'] . ':00',
                $guests,
                $old['special_request'] !== '' ? $old['special_request'] : null,
            ]);

            $_SESSION['booking_success'] = [
                'name'   => $old['name'],
                'date'   => format_date($old['date'], 'l j F Y'),
                'time'   => format_time($old['time']),
                'guests' => (string)$guests,
                'status' => 'pending',
            ];

            redirect('reservations.php');
        } catch (Throwable $e) {
            $errors['general'] = 'Une erreur est survenue. Veuillez réessayer ou nous appeler.';
        }
    }
}

$bookingSuccess = null;
if (isset($_SESSION['booking_success']) && is_array($_SESSION['booking_success'])) {
    $bookingSuccess = $_SESSION['booking_success'];
    unset($_SESSION['booking_success']);
}

$hours    = get_opening_hours();
$phoneRaw = setting('phone', '');
$phoneTel = preg_replace('/[^0-9+]/', '', (string)$phoneRaw);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="kicker kicker-center animate-item">Votre soirée</span>
        <h1 class="hero-title animate-item delay-1">Réserver une table</h1>
        <p class="hero-sub animate-item delay-2">Quelques secondes suffisent — nous nous occupons du reste.</p>
    </div>
</section>

<section class="section">
    <div class="container container-bh">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="card-luxe p-4 p-lg-5 reveal">
                    <?php if ($bookingSuccess !== null): ?>
                        <div class="text-center py-4">
                            <span class="icon-ring mx-auto mb-4"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                            <h2 class="section-title mb-3">Demande reçue</h2>
                            <p class="text-muted-bh mb-4">
                                Merci <?= esc($bookingSuccess['name']) ?>. Votre demande de table est enregistrée ;
                                nous vous la confirmons dans les plus brefs délais.
                            </p>
                            <div class="card-luxe p-4 text-start mb-4">
                                <div class="hours-row">
                                    <span class="day">Date</span>
                                    <span class="time"><?= esc($bookingSuccess['date']) ?></span>
                                </div>
                                <div class="hours-row">
                                    <span class="day">Heure</span>
                                    <span class="time"><?= esc($bookingSuccess['time']) ?></span>
                                </div>
                                <div class="hours-row">
                                    <span class="day">Personnes</span>
                                    <span class="time"><?= esc($bookingSuccess['guests']) ?></span>
                                </div>
                                <div class="hours-row">
                                    <span class="day">Statut</span>
                                    <span class="time"><span class="badge-gold">En attente de confirmation</span></span>
                                </div>
                            </div>
                            <a href="<?= esc(base_url('reservations.php')) ?>" class="btn btn-outline-gold">Faire une autre demande</a>
                        </div>
                    <?php else: ?>
                        <h2 class="h3 mb-1">Votre réservation</h2>
                        <p class="text-muted-bh small mb-4">Les champs marqués <span class="text-gold">*</span> sont obligatoires.</p>

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Veuillez vérifier les champs signalés ci-dessous.
                        </div>
                        <?php endif; ?>

                        <form method="post" action="<?= esc(base_url('reservations.php')) ?>" class="form-luxe" novalidate>
                            <?= csrf_field() ?>
                            <div class="d-none" aria-hidden="true">
                                <label for="res_website">Laissez ce champ vide</label>
                                <input type="text" id="res_website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="res_name">Nom complet <span class="req">*</span></label>
                                    <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="res_name" name="name" value="<?= esc($old['name']) ?>" maxlength="120" required>
                                    <?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= esc($errors['name']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="res_email">Adresse e-mail <span class="req">*</span></label>
                                    <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="res_email" name="email" value="<?= esc($old['email']) ?>" maxlength="150" required>
                                    <?php if (isset($errors['email'])): ?><div class="invalid-feedback d-block"><?= esc($errors['email']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="res_phone">Téléphone <span class="req">*</span></label>
                                    <input type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="res_phone" name="phone" value="<?= esc($old['phone']) ?>" maxlength="30" required>
                                    <?php if (isset($errors['phone'])): ?><div class="invalid-feedback d-block"><?= esc($errors['phone']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="res_guests">Nombre de personnes <span class="req">*</span></label>
                                    <select class="form-select <?= isset($errors['guests']) ? 'is-invalid' : '' ?>" id="res_guests" name="guests" required>
                                        <?php for ($g = $minGuests; $g <= $maxGuests; $g++): ?>
                                        <option value="<?= $g ?>" <?= (string)$g === $old['guests'] ? 'selected' : '' ?>><?= $g ?> <?= $g === 1 ? 'personne' : 'personnes' ?></option>
                                        <?php endfor; ?>
                                    </select>
                                    <?php if (isset($errors['guests'])): ?><div class="invalid-feedback d-block"><?= esc($errors['guests']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="res_date">Date <span class="req">*</span></label>
                                    <input type="date" class="form-control <?= isset($errors['date']) ? 'is-invalid' : '' ?>" id="res_date" name="date" value="<?= esc($old['date']) ?>" min="<?= esc($minDate) ?>" max="<?= esc($maxDate) ?>" required>
                                    <?php if (isset($errors['date'])): ?><div class="invalid-feedback d-block"><?= esc($errors['date']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="res_time">Heure <span class="req">*</span></label>
                                    <select class="form-select <?= isset($errors['time']) ? 'is-invalid' : '' ?>" id="res_time" name="time" required>
                                        <option value="" disabled <?= $old['time'] === '' ? 'selected' : '' ?>>Choisir une heure</option>
                                        <?php foreach ($timeSlots as $slot): ?>
                                        <option value="<?= esc($slot) ?>" <?= $slot === $old['time'] ? 'selected' : '' ?>><?= esc(format_time($slot)) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (isset($errors['time'])): ?><div class="invalid-feedback d-block"><?= esc($errors['time']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="res_request">Demande particulière</label>
                                    <textarea class="form-control" id="res_request" name="special_request" maxlength="1000" placeholder="Anniversaire, table au calme, allergie…"><?= esc($old['special_request']) ?></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-gold btn-lg-bh w-100">
                                        <i class="bi bi-journal-check me-2" aria-hidden="true"></i>Confirmer la réservation
                                    </button>
                                    <p class="text-muted-bh small text-center mt-3 mb-0"><?= esc(setting('reservation_notice', '')) ?></p>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-luxe hours-card reveal reveal-delay-1">
                    <h3 class="h4 mb-4"><i class="bi bi-clock-history text-gold me-2" aria-hidden="true"></i>Horaires d&rsquo;ouverture</h3>
                    <?= render_hours_rows($hours) ?>
                </div>
                <div class="card-luxe location-card mt-4 reveal reveal-delay-2">
                    <h3 class="h4 mb-4"><i class="bi bi-info-circle text-gold me-2" aria-hidden="true"></i>Bon à savoir</h3>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Groupes</span>
                            <span class="value">Au-delà de <?= esc(setting('reservation_max_guests', '20')) ?> personnes, appelez-nous au <a href="tel:<?= esc($phoneTel) ?>"><?= esc($phoneRaw) ?></a></span>
                        </div>
                    </div>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Adresse</span>
                            <span class="value"><?= esc(setting('address', '')) ?></span>
                        </div>
                    </div>
                    <div class="location-item">
                        <span class="icon"><i class="bi bi-chat-left-text" aria-hidden="true"></i></span>
                        <div>
                            <span class="label">Demande particulière</span>
                            <span class="value">Indiquez-la dans le formulaire, nous ferons notre possible.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>