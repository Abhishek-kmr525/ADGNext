<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';
header('Content-Type: application/json; charset=utf-8');

$default = [
    'header' => [
        ['label' => 'Products', 'href' => 'product.html'],
        ['label' => 'Industries', 'href' => 'industries.html'],
        ['label' => 'Why ADGNext', 'href' => 'why-adgnext.html'],
        ['label' => 'Pricing', 'href' => 'pricing.html'],
        ['label' => 'Blog', 'href' => 'blog.html'],
        ['label' => 'About Us', 'href' => 'about.html'],
        ['label' => 'Contact', 'href' => 'contact.html'],
    ],
    'footer' => [
        'products' => [],
        'company' => [],
        'support' => [],
    ],
    'products' => [],
];

try {
    $stmt = db()->query('SELECT label, href, location, section_key FROM menu_items WHERE is_active = 1 ORDER BY location ASC, section_key ASC, menu_order ASC, id ASC');
    $rows = $stmt->fetchAll();

    $payload = $default;
    $payload['header'] = [];
    foreach ($payload['footer'] as $k => $_) {
        $payload['footer'][$k] = [];
    }

    foreach ($rows as $row) {
        if ($row['location'] === 'header') {
            $payload['header'][] = ['label' => $row['label'], 'href' => $row['href']];
            continue;
        }
        if ($row['location'] === 'footer' && isset($payload['footer'][$row['section_key']])) {
            $payload['footer'][$row['section_key']][] = ['label' => $row['label'], 'href' => $row['href']];
        }
    }

    if (!$payload['header']) {
        $payload['header'] = $default['header'];
    }

    $productsStmt = db()->query("SELECT name, slug FROM products WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 12");
    $productRows = $productsStmt->fetchAll();
    foreach ($productRows as $product) {
        $payload['products'][] = [
            'label' => $product['name'],
            'href' => 'product-details.php?slug=' . rawurlencode((string)$product['slug']),
        ];
    }

    echo json_encode(['ok' => true, 'menus' => $payload], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'menus' => $default], JSON_UNESCAPED_SLASHES);
}
