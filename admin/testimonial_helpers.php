<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function testimonial_get_settings(): array
{
    $row = db()->query('SELECT id, section_subtitle, section_title FROM testimonial_settings WHERE id = 1 LIMIT 1')->fetch();
    return $row ?: ['id' => 1, 'section_subtitle' => 'Testimonial', 'section_title' => 'Positive Feedback from Our Clients'];
}

function testimonial_get_items(): array
{
    return db()->query('SELECT id, person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active FROM testimonials ORDER BY sort_order ASC, id ASC')->fetchAll();
}

function testimonial_store_upload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed. Please try again.');
    }
    $allowed = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'image/gif' => 'gif',
    ];
    $tmp = (string)($file['tmp_name'] ?? '');
    $mime = function_exists('mime_content_type') ? (string)mime_content_type($tmp) : '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only PNG, JPG, WEBP, SVG, and GIF files are allowed.');
    }
    $targetDir = dirname(__DIR__) . '/assets/uploads/testimonials';
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Could not create upload folder.');
    }
    $filename = 'testimonial-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $targetPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($tmp, $targetPath)) {
        throw new RuntimeException('Could not save uploaded image.');
    }
    return 'assets/uploads/testimonials/' . $filename;
}

function testimonial_handle_post(array $allowedActions): array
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
            if ($title === '') {
                throw new RuntimeException('Section title is required.');
            }
            db()->prepare('INSERT INTO testimonial_settings (id, section_subtitle, section_title) VALUES (1, :section_subtitle, :section_title) ON DUPLICATE KEY UPDATE section_subtitle = VALUES(section_subtitle), section_title = VALUES(section_title)')->execute([
                'section_subtitle' => mb_substr($subtitle, 0, 180),
                'section_title' => mb_substr($title, 0, 255),
            ]);
            return ['Testimonial settings updated.', ''];
        }

        if (in_array($action, ['create_testimonial', 'update_testimonial'], true)) {
            $personName = trim((string)($_POST['person_name'] ?? ''));
            $roleTitle = trim((string)($_POST['role_title'] ?? ''));
            $companyName = trim((string)($_POST['company_name'] ?? ''));
            $quoteText = trim((string)($_POST['quote_text'] ?? ''));
            $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
            $imageUrl = trim((string)($_POST['image_url'] ?? ''));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($personName === '' || $roleTitle === '' || $quoteText === '') {
                throw new RuntimeException('Name, role title, and quote are required.');
            }

            $id = (int)($_POST['id'] ?? 0);
            $currentImage = '';
            if ($action === 'update_testimonial') {
                if ($id <= 0) {
                    throw new RuntimeException('Invalid testimonial id.');
                }
                $stmt = db()->prepare('SELECT image_url FROM testimonials WHERE id=:id LIMIT 1');
                $stmt->execute(['id' => $id]);
                $current = $stmt->fetch();
                if (!$current) {
                    throw new RuntimeException('Testimonial not found.');
                }
                $currentImage = (string)($current['image_url'] ?? '');
            }

            $upload = testimonial_store_upload($_FILES['image_file'] ?? []);
            if ($upload !== '') {
                $imageUrl = $upload;
            } elseif ($imageUrl === '') {
                $imageUrl = $currentImage;
            }

            if ($action === 'create_testimonial') {
                db()->prepare('INSERT INTO testimonials (person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active) VALUES (:person_name, :role_title, :company_name, :quote_text, :rating, :image_url, :sort_order, :is_active)')->execute([
                    'person_name' => mb_substr($personName, 0, 180),
                    'role_title' => mb_substr($roleTitle, 0, 180),
                    'company_name' => mb_substr($companyName, 0, 180),
                    'quote_text' => $quoteText,
                    'rating' => $rating,
                    'image_url' => mb_substr($imageUrl, 0, 255),
                    'sort_order' => $sortOrder,
                    'is_active' => $isActive,
                ]);
                return ['Testimonial created.', ''];
            }

            db()->prepare('UPDATE testimonials SET person_name=:person_name, role_title=:role_title, company_name=:company_name, quote_text=:quote_text, rating=:rating, image_url=:image_url, sort_order=:sort_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'person_name' => mb_substr($personName, 0, 180),
                'role_title' => mb_substr($roleTitle, 0, 180),
                'company_name' => mb_substr($companyName, 0, 180),
                'quote_text' => $quoteText,
                'rating' => $rating,
                'image_url' => mb_substr($imageUrl, 0, 255),
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            return ['Testimonial updated.', ''];
        }

        if ($action === 'delete_testimonial') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid testimonial id.');
            }
            db()->prepare('DELETE FROM testimonials WHERE id=:id')->execute(['id' => $id]);
            return ['Testimonial deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
