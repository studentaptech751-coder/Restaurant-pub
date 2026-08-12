<?php
declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    exit;
}

function render_stars(int $rating): string
{
    $rating = max(1, min(5, $rating));
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<i class="bi ' . ($i <= $rating ? 'bi-star-fill' : 'bi-star') . '" aria-hidden="true"></i>';
    }
    return $html;
}

function event_type_label(string $type): string
{
    $labels = [
        'live_music'    => 'Live Performance',
        'dj_night'      => 'DJ & Dancing',
        'quiz_night'    => 'Arcade & Games',
        'karaoke'       => 'Karaoke',
        'sports_night'  => 'Sports Night',
        'comedy_night'  => 'Comedy Night',
        'special_event' => 'Special Event',
    ];
    return $labels[$type] ?? 'Event';
}

function render_event_card(array $event): string
{
    $date  = strtotime((string)($event['event_date'] ?? ''));
    $day   = $date !== false ? date('j', $date) : '';
    $month = $date !== false ? date('M', $date) : '';

    $time      = format_time($event['event_time'] ?? null);
    $endTime   = format_time($event['end_time'] ?? null);
    $timeLabel = $time !== '' ? ($endTime !== '' ? $time . ' – ' . $endTime : $time) : 'TBA';

    return '<article class="card-luxe card-luxe-hover event-card h-100 reveal">'
        . '<div class="card-img-wrap ratio ratio-16x10">'
        . '<img src="' . esc(image_src($event['image'] ?? null)) . '" alt="' . esc($event['title']) . '" class="img-cover"' . perf_lazy_attr() . '>'
        . '<div class="event-date-badge" aria-hidden="true"><span class="day">' . esc($day) . '</span><span class="month">' . esc($month) . '</span></div>'
        . '</div>'
        . '<div class="event-body">'
        . '<div class="d-flex flex-wrap gap-2">'
        . '<span class="badge-gold">' . esc(event_type_label((string)($event['event_type'] ?? ''))) . '</span>'
        . (!empty($event['is_featured']) ? '<span class="badge-burgundy">Featured</span>' : '')
        . '</div>'
        . '<h3 class="event-title"><a href="' . esc(base_url('events.php')) . '#' . esc($event['slug']) . '">' . esc($event['title']) . '</a></h3>'
        . '<p class="text-muted-bh small mb-0">' . esc(excerpt($event['description'] ?? '', 110)) . '</p>'
        . '<div class="event-meta">'
        . '<span><i class="bi bi-calendar-event" aria-hidden="true"></i>' . esc(format_date($event['event_date'] ?? null, 'D, M j, Y')) . '</span>'
        . '<span><i class="bi bi-clock" aria-hidden="true"></i>' . esc($timeLabel) . '</span>'
        . (!empty($event['location']) ? '<span><i class="bi bi-geo-alt" aria-hidden="true"></i>' . esc($event['location']) . '</span>' : '')
        . '</div>'
        . '<div class="event-footer">'
        . '<a href="' . esc(base_url('reservations.php')) . '" class="btn btn-outline-gold btn-sm-bh">Reserve a Spot</a>'
        . '</div>'
        . '</div>'
        . '</article>';
}

function render_review_card(array $review): string
{
    $rating  = max(1, min(5, (int)($review['rating'] ?? 5)));
    $name    = (string)($review['name'] ?? 'Guest');
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $when    = format_date($review['created_at'] ?? null, 'M Y');

    return '<article class="card-luxe card-luxe-hover review-card reveal">'
        . '<span class="quote-mark" aria-hidden="true">&rdquo;</span>'
        . '<div class="stars" role="img" aria-label="' . esc((string)$rating) . ' out of 5 stars">' . render_stars($rating) . '</div>'
        . (!empty($review['title']) ? '<h3 class="h5 mb-0">' . esc($review['title']) . '</h3>' : '')
        . '<p class="review-text">' . esc((string)($review['content'] ?? '')) . '</p>'
        . '<div class="review-author">'
        . '<span class="review-avatar" aria-hidden="true">' . esc($initial) . '</span>'
        . '<div><span class="name">' . esc($name) . '</span><span class="meta">' . esc($when) . '</span></div>'
        . '</div>'
        . '</article>';
}

function render_gallery_item(array $item): string
{
    $src     = image_src($item['image'] ?? null);
    $title   = (string)($item['title'] ?? '');
    $cat     = (string)($item['category'] ?? '');
    $caption = trim($title . ($cat !== '' ? ' — ' . ucfirst(str_replace('-', ' ', $cat)) : ''));
    $alt     = $caption !== '' ? $caption : 'Lounge bar photography';

    return '<button type="button" class="gallery-item" data-lightbox '
        . 'data-filter-item="' . esc($cat) . '" '
        . 'data-full="' . esc($src) . '" '
        . 'data-caption="' . esc($caption) . '" '
        . 'aria-label="View image: ' . esc($alt) . '">'
        . '<img src="' . esc($src) . '" alt="' . esc($alt) . '"' . perf_lazy_attr() . '>'
        . '<span class="gallery-icon" aria-hidden="true"><i class="bi bi-zoom-in"></i></span>'
        . ($caption !== ''
            ? '<span class="gallery-caption"><span class="cat">' . esc(ucfirst(str_replace('-', ' ', $cat))) . '</span><span class="title">' . esc($title) . '</span></span>'
            : '')
        . '</button>';
}

function render_menu_row(array $item): string
{
    return '<div class="menu-item">'
        . '<div class="menu-item-info">'
        . '<h3 class="menu-item-name">' . esc($item['name'])
        . (!empty($item['is_featured']) ? ' <span class="badge-gold menu-item-badge">Signature</span>' : '')
        . '</h3>'
        . (!empty($item['description']) ? '<p class="menu-item-desc">' . esc($item['description']) . '</p>' : '')
        . '</div>'
        . '<span class="menu-item-dots" aria-hidden="true"></span>'
        . '<span class="menu-item-price">' . esc(money($item['price'])) . '</span>'
        . '</div>';
}

function render_hours_rows(array $hours): string
{
    $today = strtolower(date('l'));
    $html  = '';

    foreach ($hours as $h) {
        $classes = 'hours-row';
        if (($h['day'] ?? '') === $today) {
            $classes .= ' is-today';
        }

        if (!empty($h['is_closed'])) {
            $classes .= ' is-closed';
            $time = 'Closed';
        } elseif (!empty($h['open_time']) && !empty($h['close_time'])) {
            $time = format_time($h['open_time']) . ' – ' . format_time($h['close_time']);
            
            // "Next Day" Logic for 3:00 AM closings
            $openTs = strtotime($h['open_time']);
            $closeTs = strtotime($h['close_time']);
            if ($closeTs <= $openTs) {
                $time .= ' <span class="badge-outline ms-2" style="font-size:0.6rem; padding:0.2em 0.6em;">Next Day</span>';
            }
        } else {
            $classes .= ' is-unconfirmed';
            $time = !empty($h['note']) ? $h['note'] : 'Hours to be confirmed';
        }

        $html .= '<div class="' . $classes . '">'
            . '<span class="day">' . esc(ucfirst((string)$h['day'])) . '</span>'
            . '<span class="time">' . $time . '</span>'
            . '</div>';
    }

    return $html;
}