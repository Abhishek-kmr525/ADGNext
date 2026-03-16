<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

$fallback = [
    'section_text' => 'Trusted by 200+ companies across 15+ industries',
    'brands' => [
        ['name' => 'Brand 11', 'image_url' => 'assets/img/brand-11.svg', 'target_url' => '#'],
        ['name' => 'Brand 12', 'image_url' => 'assets/img/brand-12.svg', 'target_url' => '#'],
        ['name' => 'Brand 13', 'image_url' => 'assets/img/brand-13.svg', 'target_url' => '#'],
        ['name' => 'Brand 14', 'image_url' => 'assets/img/brand-14.svg', 'target_url' => '#'],
        ['name' => 'Brand 15', 'image_url' => 'assets/img/brand-15.svg', 'target_url' => '#'],
        ['name' => 'Brand 13 Secondary', 'image_url' => 'assets/img/brand-13.svg', 'target_url' => '#'],
    ],
];

try {
    $settings = db()->query('SELECT section_text FROM home_brand_settings ORDER BY id ASC LIMIT 1')->fetch();
    $brands = db()->query('SELECT name, image_url, target_url FROM home_brands WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();

    echo json_encode([
        'ok' => true,
        'data' => [
            'section_text' => $settings['section_text'] ?? $fallback['section_text'],
            'brands' => $brands ?: $fallback['brands'],
        ],
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'data' => $fallback], JSON_UNESCAPED_SLASHES);
}
