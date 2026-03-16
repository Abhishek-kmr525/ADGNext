<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function pricing_parse_features(string $input, int $isIncluded): array
{
    $lines = preg_split('/\r\n|\r|\n/', $input) ?: [];
    $rows = [];
    foreach ($lines as $line) {
        $text = trim($line);
        if ($text === '') continue;
        $rows[] = ['feature_text' => mb_substr($text, 0, 255), 'is_included' => $isIncluded];
    }
    return $rows;
}

function pricing_upsert_features(int $planId, string $includedInput, string $excludedInput): void
{
    $all = array_merge(pricing_parse_features($includedInput, 1), pricing_parse_features($excludedInput, 0));
    db()->prepare('DELETE FROM pricing_plan_features WHERE plan_id=:id')->execute(['id' => $planId]);
    if (!$all) return;
    $stmt = db()->prepare('INSERT INTO pricing_plan_features (plan_id, feature_text, is_included, feature_order) VALUES (:plan_id,:feature_text,:is_included,:feature_order)');
    $order = 1;
    foreach ($all as $row) {
        $stmt->execute(['plan_id' => $planId, 'feature_text' => $row['feature_text'], 'is_included' => $row['is_included'], 'feature_order' => $order++]);
    }
}

function pricing_get_settings(): array
{
    $settings = db()->query('SELECT section_title, section_description FROM pricing_settings WHERE id=1 LIMIT 1')->fetch();
    if (!$settings) {
        return ['section_title' => 'Starter Plan For Everyone', 'section_description' => 'Update this content from admin panel.'];
    }
    return $settings;
}

function pricing_get_plans(): array
{
    return db()->query('SELECT id, name, price_label, price_suffix, short_description, icon_class, button_label, button_href, card_style, is_popular, plan_order, is_active FROM pricing_plans ORDER BY plan_order ASC, id ASC')->fetchAll();
}

function pricing_get_features_map(): array
{
    $rows = db()->query('SELECT plan_id, feature_text, is_included FROM pricing_plan_features ORDER BY plan_id ASC, feature_order ASC, id ASC')->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $id = (int)$r['plan_id'];
        if (!isset($map[$id])) $map[$id] = ['included' => [], 'excluded' => []];
        $key = (int)$r['is_included'] === 1 ? 'included' : 'excluded';
        $map[$id][$key][] = (string)$r['feature_text'];
    }
    return $map;
}

function pricing_handle_post(array $allowedActions): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return ['', ''];
    $action = (string)($_POST['action'] ?? '');
    if (!in_array($action, $allowedActions, true)) return ['', ''];

    try {
        if ($action === 'update_settings') {
            $title = trim((string)($_POST['section_title'] ?? ''));
            $description = trim((string)($_POST['section_description'] ?? ''));
            if ($title === '') throw new RuntimeException('Section title is required.');
            $exists = (int)db()->query('SELECT COUNT(*) FROM pricing_settings')->fetchColumn() > 0;
            if ($exists) {
                db()->prepare('UPDATE pricing_settings SET section_title=:title, section_description=:description WHERE id=1')->execute(['title' => mb_substr($title, 0, 180), 'description' => $description]);
            } else {
                db()->prepare('INSERT INTO pricing_settings (id, section_title, section_description) VALUES (1,:title,:description)')->execute(['title' => mb_substr($title, 0, 180), 'description' => $description]);
            }
            return ['Pricing settings updated.', ''];
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $priceLabel = trim((string)($_POST['price_label'] ?? ''));
        $priceSuffix = trim((string)($_POST['price_suffix'] ?? ''));
        $shortDescription = trim((string)($_POST['short_description'] ?? ''));
        $iconClass = trim((string)($_POST['icon_class'] ?? 'fa-regular fa-gem'));
        $buttonLabel = trim((string)($_POST['button_label'] ?? 'Get Started'));
        $buttonHref = trim((string)($_POST['button_href'] ?? 'contact.html'));
        $cardStyle = (string)($_POST['card_style'] ?? 'mint');
        $isPopular = isset($_POST['is_popular']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $planOrder = (int)($_POST['plan_order'] ?? 0);
        $included = (string)($_POST['included_features'] ?? '');
        $excluded = (string)($_POST['excluded_features'] ?? '');

        if (in_array($action, ['create_plan', 'update_plan'], true)) {
            if ($name === '' || $priceLabel === '') throw new RuntimeException('Plan name and price are required.');
            if (!in_array($cardStyle, ['mint', 'light'], true)) throw new RuntimeException('Invalid card style.');
        }

        if ($action === 'create_plan') {
            db()->prepare('INSERT INTO pricing_plans (name, price_label, price_suffix, short_description, icon_class, button_label, button_href, card_style, is_popular, plan_order, is_active) VALUES (:name,:price_label,:price_suffix,:short_description,:icon_class,:button_label,:button_href,:card_style,:is_popular,:plan_order,:is_active)')->execute([
                'name' => mb_substr($name, 0, 120), 'price_label' => mb_substr($priceLabel, 0, 80), 'price_suffix' => mb_substr($priceSuffix, 0, 120), 'short_description' => $shortDescription,
                'icon_class' => mb_substr($iconClass, 0, 80), 'button_label' => mb_substr($buttonLabel, 0, 80), 'button_href' => mb_substr($buttonHref, 0, 255),
                'card_style' => $cardStyle, 'is_popular' => $isPopular, 'plan_order' => $planOrder, 'is_active' => $isActive,
            ]);
            pricing_upsert_features((int)db()->lastInsertId(), $included, $excluded);
            return ['Pricing plan created.', ''];
        }

        if ($action === 'update_plan') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Invalid plan id.');
            db()->prepare('UPDATE pricing_plans SET name=:name, price_label=:price_label, price_suffix=:price_suffix, short_description=:short_description, icon_class=:icon_class, button_label=:button_label, button_href=:button_href, card_style=:card_style, is_popular=:is_popular, plan_order=:plan_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id, 'name' => mb_substr($name, 0, 120), 'price_label' => mb_substr($priceLabel, 0, 80), 'price_suffix' => mb_substr($priceSuffix, 0, 120),
                'short_description' => $shortDescription, 'icon_class' => mb_substr($iconClass, 0, 80), 'button_label' => mb_substr($buttonLabel, 0, 80),
                'button_href' => mb_substr($buttonHref, 0, 255), 'card_style' => $cardStyle, 'is_popular' => $isPopular, 'plan_order' => $planOrder, 'is_active' => $isActive,
            ]);
            pricing_upsert_features($id, $included, $excluded);
            return ['Pricing plan updated.', ''];
        }

        if ($action === 'delete_plan') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Invalid plan id.');
            db()->prepare('DELETE FROM pricing_plans WHERE id=:id')->execute(['id' => $id]);
            return ['Pricing plan deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
