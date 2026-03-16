<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

$fallback = [
    'section_subtitle' => 'FAQ’s',
    'section_title' => 'Frequently Ask Questions',
    'section_description' => 'Get answers to common questions about implementation, customization, security, and support.',
    'button_label' => 'Check More Faq',
    'button_href' => 'contact.html',
    'items' => [],
];

try {
    $settings = db()->query('SELECT section_subtitle, section_title, section_description, button_label, button_href FROM faq_settings WHERE id=1 LIMIT 1')->fetch();
    $items = db()->query('SELECT question, answer FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();

    echo json_encode([
        'ok' => true,
        'data' => [
            'section_subtitle' => (string)($settings['section_subtitle'] ?? $fallback['section_subtitle']),
            'section_title' => (string)($settings['section_title'] ?? $fallback['section_title']),
            'section_description' => (string)($settings['section_description'] ?? $fallback['section_description']),
            'button_label' => (string)($settings['button_label'] ?? $fallback['button_label']),
            'button_href' => (string)($settings['button_href'] ?? $fallback['button_href']),
            'items' => $items ?: $fallback['items'],
        ],
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'data' => $fallback], JSON_UNESCAPED_SLASHES);
}
