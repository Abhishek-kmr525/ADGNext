<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function menu_validate_payload(array $input): array
{
    $label = trim((string)($input['label'] ?? ''));
    $href = trim((string)($input['href'] ?? ''));
    $location = (string)($input['location'] ?? 'header');
    $sectionKey = (string)($input['section_key'] ?? '');
    $menuOrder = (int)($input['menu_order'] ?? 0);
    $isActive = isset($input['is_active']) ? 1 : 0;

    if ($label === '' || $href === '') {
        throw new RuntimeException('Label and URL are required.');
    }
    if (!in_array($location, ['header', 'footer'], true)) {
        throw new RuntimeException('Invalid location.');
    }
    if ($location === 'footer' && !in_array($sectionKey, ['products', 'company', 'support'], true)) {
        throw new RuntimeException('Footer section is required.');
    }
    if ($location === 'header') {
        $sectionKey = null;
    }

    return compact('label', 'href', 'location', 'sectionKey', 'menuOrder', 'isActive');
}

function menu_get_items(): array
{
    return db()->query('SELECT id, label, href, location, section_key, menu_order, is_active FROM menu_items ORDER BY location ASC, section_key ASC, menu_order ASC, id ASC')->fetchAll();
}

function menu_handle_post(array $allowedActions): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ['', ''];
    }

    $action = (string)($_POST['action'] ?? '');
    if (!in_array($action, $allowedActions, true)) {
        return ['', ''];
    }

    try {
        if ($action === 'create') {
            $payload = menu_validate_payload($_POST);
            db()->prepare('INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active) VALUES (:label,:href,:location,:section_key,:menu_order,:is_active)')->execute([
                'label' => $payload['label'],
                'href' => $payload['href'],
                'location' => $payload['location'],
                'section_key' => $payload['sectionKey'],
                'menu_order' => $payload['menuOrder'],
                'is_active' => $payload['isActive'],
            ]);
            return ['Menu item created.', ''];
        }

        if ($action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid menu id.');
            }
            $payload = menu_validate_payload($_POST);
            db()->prepare('UPDATE menu_items SET label=:label, href=:href, location=:location, section_key=:section_key, menu_order=:menu_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'label' => $payload['label'],
                'href' => $payload['href'],
                'location' => $payload['location'],
                'section_key' => $payload['sectionKey'],
                'menu_order' => $payload['menuOrder'],
                'is_active' => $payload['isActive'],
            ]);
            return ['Menu item updated.', ''];
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid menu id.');
            }
            db()->prepare('DELETE FROM menu_items WHERE id=:id')->execute(['id' => $id]);
            return ['Menu item deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
