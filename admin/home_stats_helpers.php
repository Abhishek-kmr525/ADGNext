<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function home_stats_get_settings(): array
{
    $row = db()->query('SELECT id, section_title FROM homepage_stats_settings WHERE id = 1 LIMIT 1')->fetch();
    return $row ?: ['id' => 1, 'section_title' => 'Why Businesses Choose ADGNext'];
}

function home_stats_get_items(): array
{
    return db()->query('SELECT id, label, stat_value, suffix, sort_order, is_active FROM homepage_stats ORDER BY sort_order ASC, id ASC')->fetchAll();
}

function home_stats_handle_post(array $allowedActions): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ['', ''];
    }

    $action = (string)($_POST['action'] ?? '');
    if (!in_array($action, $allowedActions, true)) {
        return ['', ''];
    }

    try {
        if ($action === 'update_settings') {
            $title = trim((string)($_POST['section_title'] ?? ''));
            if ($title === '') {
                throw new RuntimeException('Section title is required.');
            }
            db()->prepare('INSERT INTO homepage_stats_settings (id, section_title) VALUES (1, :section_title) ON DUPLICATE KEY UPDATE section_title = VALUES(section_title)')->execute([
                'section_title' => mb_substr($title, 0, 180),
            ]);
            return ['Homepage stats settings updated.', ''];
        }

        if (in_array($action, ['create_stat', 'update_stat'], true)) {
            $label = trim((string)($_POST['label'] ?? ''));
            $value = trim((string)($_POST['stat_value'] ?? ''));
            $suffix = trim((string)($_POST['suffix'] ?? '+'));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($label === '' || $value === '') {
                throw new RuntimeException('Label and value are required.');
            }

            if ($action === 'create_stat') {
                db()->prepare('INSERT INTO homepage_stats (label, stat_value, suffix, sort_order, is_active) VALUES (:label, :stat_value, :suffix, :sort_order, :is_active)')->execute([
                    'label' => mb_substr($label, 0, 180),
                    'stat_value' => mb_substr($value, 0, 40),
                    'suffix' => mb_substr($suffix, 0, 20),
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]);
                return ['Homepage stat created.', ''];
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid stat id.');
            }
            db()->prepare('UPDATE homepage_stats SET label=:label, stat_value=:stat_value, suffix=:suffix, sort_order=:sort_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'label' => mb_substr($label, 0, 180),
                'stat_value' => mb_substr($value, 0, 40),
                'suffix' => mb_substr($suffix, 0, 20),
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            return ['Homepage stat updated.', ''];
        }

        if ($action === 'delete_stat') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid stat id.');
            }
            db()->prepare('DELETE FROM homepage_stats WHERE id = :id')->execute(['id' => $id]);
            return ['Homepage stat deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
