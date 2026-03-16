<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

$fallback = [
    'section_subtitle' => 'Testimonial',
    'section_title' => 'Positive Feedback from Our Clients',
    'items' => [],
];

try {
    $settings = db()->query('SELECT section_subtitle, section_title FROM testimonial_settings WHERE id=1 LIMIT 1')->fetch();
    $items = db()->query('SELECT person_name, role_title, company_name, quote_text, rating, image_url FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();

    echo json_encode([
        'ok' => true,
        'data' => [
            'section_subtitle' => (string)($settings['section_subtitle'] ?? $fallback['section_subtitle']),
            'section_title' => (string)($settings['section_title'] ?? $fallback['section_title']),
            'items' => $items ?: $fallback['items'],
        ],
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'data' => $fallback], JSON_UNESCAPED_SLASHES);
}
