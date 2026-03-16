<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $settings = db()->query('SELECT section_title, section_description FROM pricing_settings WHERE id = 1 LIMIT 1')->fetch();
    if (!$settings) {
        $settings = [
            'section_title' => 'Starter Plan For Everyone',
            'section_description' => 'Update this content from admin panel.',
        ];
    }

    $plans = db()->query('
        SELECT id, name, price_label, price_suffix, short_description, icon_class, button_label, button_href, card_style, is_popular
        FROM pricing_plans
        WHERE is_active = 1
        ORDER BY plan_order ASC, id ASC
    ')->fetchAll();

    $features = db()->query('
        SELECT plan_id, feature_text, is_included
        FROM pricing_plan_features
        ORDER BY feature_order ASC, id ASC
    ')->fetchAll();

    $featuresByPlan = [];
    foreach ($features as $feature) {
        $planId = (int)$feature['plan_id'];
        if (!isset($featuresByPlan[$planId])) {
            $featuresByPlan[$planId] = [];
        }
        $featuresByPlan[$planId][] = [
            'text' => (string)$feature['feature_text'],
            'included' => ((int)$feature['is_included'] === 1),
        ];
    }

    $data = [];
    foreach ($plans as $plan) {
        $id = (int)$plan['id'];
        $data[] = [
            'id' => $id,
            'name' => (string)$plan['name'],
            'price_label' => (string)$plan['price_label'],
            'price_suffix' => (string)$plan['price_suffix'],
            'short_description' => (string)$plan['short_description'],
            'icon_class' => (string)$plan['icon_class'],
            'button_label' => (string)$plan['button_label'],
            'button_href' => (string)$plan['button_href'],
            'card_style' => (string)$plan['card_style'],
            'is_popular' => ((int)$plan['is_popular'] === 1),
            'features' => $featuresByPlan[$id] ?? [],
        ];
    }

    echo json_encode([
        'section' => [
            'title' => (string)$settings['section_title'],
            'description' => (string)$settings['section_description'],
        ],
        'plans' => $data,
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Failed to load pricing data.',
    ]);
}
