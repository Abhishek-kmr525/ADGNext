<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function faq_get_settings(): array
{
    $row = db()->query('SELECT id, section_subtitle, section_title, section_description, button_label, button_href FROM faq_settings WHERE id = 1 LIMIT 1')->fetch();
    return $row ?: [
        'id' => 1,
        'section_subtitle' => 'FAQ’s',
        'section_title' => 'Frequently Ask Questions',
        'section_description' => 'Get answers to common questions about implementation, customization, security, and support.',
        'button_label' => 'Check More Faq',
        'button_href' => 'contact.html',
    ];
}

function faq_get_items(): array
{
    return db()->query('SELECT id, question, answer, sort_order, is_active FROM faqs ORDER BY sort_order ASC, id ASC')->fetchAll();
}

function faq_handle_post(array $allowedActions): array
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
            $subtitle = trim((string)($_POST['section_subtitle'] ?? ''));
            $title = trim((string)($_POST['section_title'] ?? ''));
            $description = trim((string)($_POST['section_description'] ?? ''));
            $buttonLabel = trim((string)($_POST['button_label'] ?? 'Check More Faq'));
            $buttonHref = trim((string)($_POST['button_href'] ?? 'contact.html'));
            if ($title === '') {
                throw new RuntimeException('Section title is required.');
            }
            db()->prepare('INSERT INTO faq_settings (id, section_subtitle, section_title, section_description, button_label, button_href) VALUES (1, :section_subtitle, :section_title, :section_description, :button_label, :button_href) ON DUPLICATE KEY UPDATE section_subtitle = VALUES(section_subtitle), section_title = VALUES(section_title), section_description = VALUES(section_description), button_label = VALUES(button_label), button_href = VALUES(button_href)')->execute([
                'section_subtitle' => mb_substr($subtitle, 0, 180),
                'section_title' => mb_substr($title, 0, 255),
                'section_description' => $description,
                'button_label' => mb_substr($buttonLabel, 0, 120),
                'button_href' => mb_substr($buttonHref, 0, 255),
            ]);
            return ['FAQ settings updated.', ''];
        }

        if (in_array($action, ['create_faq', 'update_faq'], true)) {
            $question = trim((string)($_POST['question'] ?? ''));
            $answer = trim((string)($_POST['answer'] ?? ''));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($question === '' || $answer === '') {
                throw new RuntimeException('Question and answer are required.');
            }
            if ($action === 'create_faq') {
                db()->prepare('INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (:question, :answer, :sort_order, :is_active)')->execute([
                    'question' => mb_substr($question, 0, 255),
                    'answer' => $answer,
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]);
                return ['FAQ created.', ''];
            }
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid FAQ id.');
            }
            db()->prepare('UPDATE faqs SET question=:question, answer=:answer, sort_order=:sort_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'question' => mb_substr($question, 0, 255),
                'answer' => $answer,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            return ['FAQ updated.', ''];
        }

        if ($action === 'delete_faq') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid FAQ id.');
            }
            db()->prepare('DELETE FROM faqs WHERE id=:id')->execute(['id' => $id]);
            return ['FAQ deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
