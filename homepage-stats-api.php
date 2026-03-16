<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

$fallback = [
    'section_title' => 'Why Businesses Choose ADGNext',
    'stats' => [
        ['label' => 'Businesses Served', 'stat_value' => '200', 'suffix' => '+'],
        ['label' => 'Industries Supported', 'stat_value' => '15', 'suffix' => '+'],
        ['label' => 'Avg. Reduction in Operational Costs', 'stat_value' => '40', 'suffix' => '%'],
        ['label' => 'Uptime SLA', 'stat_value' => '99.9', 'suffix' => '%'],
    ],
];

try {
    $settings = db()->query('SELECT section_title FROM homepage_stats_settings WHERE id=1 LIMIT 1')->fetch();
    $stats = db()->query('SELECT label, stat_value, suffix FROM homepage_stats WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();

    echo json_encode([
        'ok' => true,
        'data' => [
            'section_title' => (string)($settings['section_title'] ?? $fallback['section_title']),
            'stats' => $stats ?: $fallback['stats'],
        ],
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'data' => $fallback], JSON_UNESCAPED_SLASHES);
}
