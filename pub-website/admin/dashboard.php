<?php
require_once __DIR__ . '/includes/auth.php';

$stats = [
    'reservations_total'     => 0,
    'reservations_pending'   => 0,
    'reservations_confirmed' => 0,
    'customers_total'        => 0,
    'menu_items_total'       => 0,
    'events_upcoming'        => 0,
    'reviews_total'          => 0,
    'messages_unread'        => 0,
];

$chartData      = [];
$statusCounts   = ['pending' => 0, 'confirmed' => 0, 'cancelled' => 0, 'completed' => 0];
$recentReservations = [];
$recentMessages     = [];

for ($i = 6; $i >= 0; $i--) {
    $chartData[date('Y-m-d', strtotime('-' . $i . ' days'))] = 0;
}

try {
    $pdo = db();

    $queries = [
        'reservations_total'     => 'SELECT COUNT(*) FROM reservations',
        'reservations_pending'   => "SELECT COUNT(*) FROM reservations WHERE status = 'pending'",
        'reservations_confirmed' => "SELECT COUNT(*) FROM reservations WHERE status = 'confirmed'",
        'customers_total'        => 'SELECT COUNT(*) FROM customers',
        'menu_items_total'       => "SELECT COUNT(*) FROM menu_items WHERE status = 'active'",
        'events_upcoming'        => "SELECT COUNT(*) FROM events WHERE status = 'published' AND event_date >= CURDATE()",
        'reviews_total'          => "SELECT COUNT(*) FROM reviews WHERE status = 'approved'",
        'messages_unread'        => 'SELECT COUNT(*) FROM contact_messages WHERE is_read = 0',
    ];

    foreach ($queries as $key => $sql) {
        $stats[$key] = (int)$pdo->query($sql)->fetchColumn();
    }

    $rows = $pdo->query('SELECT DATE(created_at) AS d, COUNT(*) AS c FROM reservations WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at)')->fetchAll();
    foreach ($rows as $row) {
        if (isset($chartData[$row['d']])) {
            $chartData[$row['d']] = (int)$row['c'];
        }
    }

    $rows = $pdo->query('SELECT status, COUNT(*) AS c FROM reservations GROUP BY status')->fetchAll();
    foreach ($rows as $row) {
        $statusCounts[$row['status']] = (int)$row['c'];
    }

    $recentReservations = $pdo->query('SELECT * FROM reservations ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();
    $recentMessages     = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 4')->fetchAll();
} catch (Throwable $e) {
}

$chartMax = max(1, max($chartData ?: [1]));

$timeAgo = function (?string $dateTime): string {
    if ($dateTime === null || $dateTime === '') {
        return '';
    }
    $diff = time() - strtotime($dateTime);
    if ($diff < 60) {
        return 'just now';
    }
    if ($diff < 3600) {
        return (string)floor($diff / 60) . ' min ago';
    }
    if ($diff < 86400) {
        return (string)floor($diff / 3600) . ' hr ago';
    }
    return (string)floor($diff / 86400) . ' days ago';
};

$statusBadge = function (string $status): string {
    $map = [
        'pending'   => ['badge-gold', 'Pending'],
        'confirmed' => ['badge-green', 'Confirmed'],
        'cancelled' => ['badge-red', 'Cancelled'],
        'completed' => ['badge-blue', 'Completed'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-outline', ucfirst($status)];
    return '<span class="' . $class . '">' . $label . '</span>';
};

$admin_page_title = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3 g-lg-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['reservations_total'] ?>">0</span></span>
                <span class="stat-key">Total Reservations</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-purple"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['reservations_pending'] ?>">0</span></span>
                <span class="stat-key">Pending Reservations</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['reservations_confirmed'] ?>">0</span></span>
                <span class="stat-key">Confirmed Reservations</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-blue"><i class="bi bi-people" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['customers_total'] ?>">0</span></span>
                <span class="stat-key">Total Customers</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['menu_items_total'] ?>">0</span></span>
                <span class="stat-key">Menu Items</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-purple"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['events_upcoming'] ?>">0</span></span>
                <span class="stat-key">Upcoming Events</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-green"><i class="bi bi-star" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['reviews_total'] ?>">0</span></span>
                <span class="stat-key">Approved Reviews</span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-admin">
            <span class="stat-icon stat-red"><i class="bi bi-envelope" aria-hidden="true"></i></span>
            <div>
                <span class="stat-value"><span data-count="<?= (int)$stats['messages_unread'] ?>">0</span></span>
                <span class="stat-key">Unread Messages</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Reservations — Last 7 Days</h2>
                <span class="badge-outline">Live Data</span>
            </div>
            <div class="admin-card-body">
                <div class="bar-chart" role="img" aria-label="Bar chart of reservations created over the last seven days">
                    <?php foreach ($chartData as $day => $count): ?>
                    <div class="bar-col">
                        <span class="bar-value"><?= (int)$count ?></span>
                        <div class="bar" style="height: <?= max(3, (int)round(($count / $chartMax) * 100)) ?>%"></div>
                        <span class="bar-label"><?= esc(date('D', strtotime($day))) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Reservation Status</h2>
            </div>
            <div class="admin-card-body">
                <?php
                $totalReservations = max(1, (int)$stats['reservations_total']);
                $statusRows = [
                    ['pending', 'Pending', ''],
                    ['confirmed', 'Confirmed', 'fill-green'],
                    ['cancelled', 'Cancelled', 'fill-red'],
                    ['completed', 'Completed', 'fill-blue'],
                ];
                ?>
                <?php foreach ($statusRows as $row): ?>
                    <?php $count = (int)($statusCounts[$row[0]] ?? 0); ?>
                    <?php $percent = (int)round(($count / $totalReservations) * 100); ?>
                    <div class="progress-row">
                        <div class="progress-meta">
                            <span><?= esc($row[1]) ?></span>
                            <span><?= $count ?> · <?= $percent ?>%</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill <?= esc($row[2]) ?>" style="width: <?= $percent ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Latest Reservations</h2>
                <a href="<?= esc(base_url('admin/reservations/index.php')) ?>" class="admin-top-link">View all</a>
            </div>
            <div class="admin-card-body p-0">
                <?php if (empty($recentReservations)): ?>
                <div class="empty-state">
                    <i class="bi bi-journal-x" aria-hidden="true"></i>
                    No reservations yet.
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table-bh">
                        <thead>
                            <tr>
                                <th scope="col">Guest</th>
                                <th scope="col">Date &amp; Time</th>
                                <th scope="col">Guests</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentReservations as $reservation): ?>
                            <tr>
                                <td><?= esc($reservation['name']) ?></td>
                                <td><?= esc(format_date($reservation['reservation_date'], 'M j')) ?> · <?= esc(format_time($reservation['reservation_time'])) ?></td>
                                <td><?= (int)$reservation['guests'] ?></td>
                                <td><?= $statusBadge((string)$reservation['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Latest Messages</h2>
                <a href="<?= esc(base_url('admin/messages/index.php')) ?>" class="admin-top-link">View all</a>
            </div>
            <div class="admin-card-body">
                <?php if (empty($recentMessages)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox" aria-hidden="true"></i>
                    No messages yet.
                </div>
                <?php else: ?>
                    <?php foreach ($recentMessages as $message): ?>
                    <div class="d-flex gap-3 align-items-start mb-3 pb-3 border-bottom">
                        <span class="review-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($message['name'], 0, 1))) ?></span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex justify-content-between gap-2">
                                <strong class="small"><?= esc($message['name']) ?></strong>
                                <?php if (empty($message['is_read'])): ?><span class="badge-gold">New</span><?php endif; ?>
                            </div>
                            <div class="small text-muted-bh text-truncate"><?= esc($message['subject'] ?: $message['message']) ?></div>
                            <div class="small" style="opacity:.6"><?= esc($timeAgo($message['created_at'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>