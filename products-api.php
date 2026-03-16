<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

$fallback = [
    'section_title' => 'One ERP. Every Function. Zero Silos.',
    'section_description' => 'ADGNext is a modern ERP platform built for businesses that need agility. Whether you are managing a manufacturing floor, a service operation, or multiple business entities, ADGNext brings every department into one unified platform, removes data silos, and helps teams make better decisions.',
    'products' => [],
];

try {
    $stmt = db()->query("SELECT id, name, slug, short_description, icon_url, image_url, cta_url FROM products WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 8");
    $items = $stmt->fetchAll();

    $products = array_map(static function (array $item): array {
        $detailUrl = 'product-details.php?slug=' . rawurlencode((string)$item['slug']);
        return [
            'id' => (int)$item['id'],
            'name' => (string)$item['name'],
            'slug' => (string)$item['slug'],
            'short_description' => (string)($item['short_description'] ?? ''),
            'icon_url' => (string)($item['icon_url'] ?? ''),
            'image_url' => (string)($item['image_url'] ?? ''),
            'detail_url' => $detailUrl,
            'read_more_url' => $detailUrl,
        ];
    }, $items);

    echo json_encode([
        'ok' => true,
        'data' => [
            'section_title' => $fallback['section_title'],
            'section_description' => $fallback['section_description'],
            'products' => $products,
        ],
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'data' => $fallback], JSON_UNESCAPED_SLASHES);
}
