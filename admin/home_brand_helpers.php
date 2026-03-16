<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function home_brands_get_settings(): array
{
    $row = db()->query('SELECT id, section_text FROM home_brand_settings ORDER BY id ASC LIMIT 1')->fetch();
    if ($row) {
        return $row;
    }

    return [
        'id' => 1,
        'section_text' => 'Trusted by 200+ companies across 15+ industries',
    ];
}

function home_brands_get_items(): array
{
    return db()->query('SELECT id, name, image_url, target_url, sort_order, is_active FROM home_brands ORDER BY sort_order ASC, id ASC')->fetchAll();
}

function home_brand_store_upload(array $file): string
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
    $mime = function_exists('mime_content_type') ? (string) mime_content_type($tmp) : '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only PNG, JPG, WEBP, SVG, and GIF files are allowed.');
    }

    $targetDir = dirname(__DIR__) . '/assets/uploads/brands';
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Could not create upload folder.');
    }

    $filename = 'brand-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $targetPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($tmp, $targetPath)) {
        throw new RuntimeException('Could not save uploaded image.');
    }

    return 'assets/uploads/brands/' . $filename;
}

function home_brand_payload(array $input, array $files, bool $requireImage = false, ?string $currentImage = null): array
{
    $name = trim((string)($input['name'] ?? ''));
    $imageUrl = trim((string)($input['image_url'] ?? ''));
    $targetUrl = trim((string)($input['target_url'] ?? '#'));
    $sortOrder = (int)($input['sort_order'] ?? 0);
    $isActive = isset($input['is_active']) ? 1 : 0;

    if ($name === '') {
        throw new RuntimeException('Brand name is required.');
    }

    $uploadedImage = home_brand_store_upload($files['image_file'] ?? []);
    if ($uploadedImage !== '') {
        $imageUrl = $uploadedImage;
    }

    if ($imageUrl === '') {
        $imageUrl = (string) $currentImage;
    }

    if ($requireImage && $imageUrl === '') {
        throw new RuntimeException('Image is required. Upload a file or provide an image URL.');
    }

    if ($targetUrl === '') {
        $targetUrl = '#';
    }

    return compact('name', 'imageUrl', 'targetUrl', 'sortOrder', 'isActive');
}

function home_brands_handle_post(array $allowedActions): array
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
            $sectionText = trim((string)($_POST['section_text'] ?? ''));
            if ($sectionText === '') {
                throw new RuntimeException('Section text is required.');
            }
            db()->prepare('INSERT INTO home_brand_settings (id, section_text) VALUES (1, :section_text) ON DUPLICATE KEY UPDATE section_text = VALUES(section_text)')->execute([
                'section_text' => $sectionText,
            ]);
            return ['Homepage brand section updated.', ''];
        }

        if ($action === 'create_brand') {
            $payload = home_brand_payload($_POST, $_FILES, true);
            db()->prepare('INSERT INTO home_brands (name, image_url, target_url, sort_order, is_active) VALUES (:name, :image_url, :target_url, :sort_order, :is_active)')->execute([
                'name' => $payload['name'],
                'image_url' => $payload['imageUrl'],
                'target_url' => $payload['targetUrl'],
                'sort_order' => $payload['sortOrder'],
                'is_active' => $payload['isActive'],
            ]);
            return ['Brand created.', ''];
        }

        if ($action === 'update_brand') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid brand id.');
            }
            $stmt = db()->prepare('SELECT image_url FROM home_brands WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            $current = $stmt->fetch();
            if (!$current) {
                throw new RuntimeException('Brand not found.');
            }
            $payload = home_brand_payload($_POST, $_FILES, false, (string)$current['image_url']);
            db()->prepare('UPDATE home_brands SET name=:name, image_url=:image_url, target_url=:target_url, sort_order=:sort_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'name' => $payload['name'],
                'image_url' => $payload['imageUrl'],
                'target_url' => $payload['targetUrl'],
                'sort_order' => $payload['sortOrder'],
                'is_active' => $payload['isActive'],
            ]);
            return ['Brand updated.', ''];
        }

        if ($action === 'delete_brand') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid brand id.');
            }
            db()->prepare('DELETE FROM home_brands WHERE id=:id')->execute(['id' => $id]);
            return ['Brand deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
