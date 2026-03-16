<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function catalog_meta(string $module): array
{
    $map = [
        'product' => ['item_table' => 'products', 'category_table' => 'product_categories', 'item_label' => 'Product'],
        'industry' => ['item_table' => 'industries', 'category_table' => 'industry_categories', 'item_label' => 'Industry'],
    ];
    if (!isset($map[$module])) {
        throw new RuntimeException('Invalid module');
    }
    return $map[$module];
}

function catalog_slugify(string $text): string
{
    $text = trim(mb_strtolower($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

function catalog_unique_slug(string $table, string $baseSlug, int $ignoreId = 0): string
{
    $slug = $baseSlug;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug=:slug";
        $params = ['slug' => $slug];
        if ($ignoreId > 0) {
            $sql .= ' AND id<>:id';
            $params['id'] = $ignoreId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if ((int)$stmt->fetchColumn() === 0) return $slug;
        $slug = $baseSlug . '-' . $i;
        $i++;
    }
}

function catalog_get_categories(string $module): array
{
    $meta = catalog_meta($module);
    return db()->query("SELECT id, name, slug, sort_order, is_active FROM {$meta['category_table']} ORDER BY sort_order ASC, name ASC")->fetchAll();
}

function catalog_get_items(string $module): array
{
    $meta = catalog_meta($module);
    $select = "SELECT i.id, i.name, i.slug, i.category_id, c.name AS category_name, i.short_description, i.content_html, i.image_url, i.cta_url, i.sort_order, i.is_active";
    if ($module === 'product') {
        $select .= ', i.icon_url';
    }
    return db()->query($select . " FROM {$meta['item_table']} i LEFT JOIN {$meta['category_table']} c ON c.id=i.category_id ORDER BY i.sort_order ASC, i.id DESC")->fetchAll();
}

function catalog_store_upload(array $file, string $folder): string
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

    $targetDir = dirname(__DIR__) . '/assets/uploads/' . trim($folder, '/');
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Could not create upload folder.');
    }

    $filename = $folder . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $targetPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($tmp, $targetPath)) {
        throw new RuntimeException('Could not save uploaded image.');
    }

    return 'assets/uploads/' . trim($folder, '/') . '/' . $filename;
}

function catalog_handle_post(string $module, array $allowedActions): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return ['', ''];
    $action = (string)($_POST['action'] ?? '');
    if (!in_array($action, $allowedActions, true)) return ['', ''];

    $meta = catalog_meta($module);
    $itemTable = $meta['item_table'];
    $catTable = $meta['category_table'];

    try {
        if ($action === 'create_category' || $action === 'update_category') {
            $name = trim((string)($_POST['name'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($name === '') throw new RuntimeException('Category name is required.');
            $id = (int)($_POST['id'] ?? 0);
            if ($action === 'update_category' && $id <= 0) throw new RuntimeException('Invalid category id.');
            $baseSlug = catalog_slugify($slugInput !== '' ? $slugInput : $name);
            $finalSlug = catalog_unique_slug($catTable, $baseSlug, $id);
            if ($action === 'create_category') {
                db()->prepare("INSERT INTO {$catTable} (name, slug, sort_order, is_active) VALUES (:name,:slug,:sort_order,:is_active)")->execute(['name' => mb_substr($name, 0, 120), 'slug' => mb_substr($finalSlug, 0, 140), 'sort_order' => $sortOrder, 'is_active' => $isActive]);
                return ['Category created.', ''];
            }
            db()->prepare("UPDATE {$catTable} SET name=:name, slug=:slug, sort_order=:sort_order, is_active=:is_active WHERE id=:id")->execute(['id' => $id, 'name' => mb_substr($name, 0, 120), 'slug' => mb_substr($finalSlug, 0, 140), 'sort_order' => $sortOrder, 'is_active' => $isActive]);
            return ['Category updated.', ''];
        }

        if ($action === 'delete_category') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Invalid category id.');
            $stmt = db()->prepare("SELECT COUNT(*) FROM {$itemTable} WHERE category_id=:id");
            $stmt->execute(['id' => $id]);
            if ((int)$stmt->fetchColumn() > 0) throw new RuntimeException('Cannot delete category with assigned items.');
            db()->prepare("DELETE FROM {$catTable} WHERE id=:id")->execute(['id' => $id]);
            return ['Category deleted.', ''];
        }

        if (in_array($action, ['create_item', 'update_item'], true)) {
            $name = trim((string)($_POST['name'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $shortDescription = trim((string)($_POST['short_description'] ?? ''));
            $contentHtml = trim((string)($_POST['content_html'] ?? ''));
            $imageUrl = trim((string)($_POST['image_url'] ?? ''));
            $iconUrl = trim((string)($_POST['icon_url'] ?? ''));
            $ctaUrl = trim((string)($_POST['cta_url'] ?? 'contact.html'));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($name === '' || $categoryId <= 0) throw new RuntimeException('Name and category are required.');
            $id = (int)($_POST['id'] ?? 0);
            if ($action === 'update_item' && $id <= 0) throw new RuntimeException('Invalid item id.');
            $baseSlug = catalog_slugify($slugInput !== '' ? $slugInput : $name);
            $finalSlug = catalog_unique_slug($itemTable, $baseSlug, $id);

            $current = null;
            if ($action === 'update_item' && $module === 'product') {
                $stmt = db()->prepare("SELECT image_url, icon_url FROM {$itemTable} WHERE id=:id LIMIT 1");
                $stmt->execute(['id' => $id]);
                $current = $stmt->fetch();
            }

            $imageUpload = catalog_store_upload($_FILES['image_file'] ?? [], 'products/images');
            if ($imageUpload !== '') {
                $imageUrl = $imageUpload;
            } elseif ($current && $imageUrl === '') {
                $imageUrl = (string)($current['image_url'] ?? '');
            }

            if ($module === 'product') {
                $iconUpload = catalog_store_upload($_FILES['icon_file'] ?? [], 'products/icons');
                if ($iconUpload !== '') {
                    $iconUrl = $iconUpload;
                } elseif ($current && $iconUrl === '') {
                    $iconUrl = (string)($current['icon_url'] ?? '');
                }
            }

            if ($action === 'create_item') {
                if ($module === 'product') {
                    db()->prepare("INSERT INTO {$itemTable} (name, slug, category_id, short_description, content_html, image_url, icon_url, cta_url, sort_order, is_active) VALUES (:name,:slug,:category_id,:short_description,:content_html,:image_url,:icon_url,:cta_url,:sort_order,:is_active)")->execute([
                        'name' => mb_substr($name, 0, 180), 'slug' => mb_substr($finalSlug, 0, 220), 'category_id' => $categoryId,
                        'short_description' => $shortDescription, 'content_html' => $contentHtml, 'image_url' => mb_substr($imageUrl, 0, 255), 'icon_url' => mb_substr($iconUrl, 0, 255), 'cta_url' => mb_substr($ctaUrl, 0, 255),
                        'sort_order' => $sortOrder, 'is_active' => $isActive,
                    ]);
                } else {
                    db()->prepare("INSERT INTO {$itemTable} (name, slug, category_id, short_description, content_html, image_url, cta_url, sort_order, is_active) VALUES (:name,:slug,:category_id,:short_description,:content_html,:image_url,:cta_url,:sort_order,:is_active)")->execute([
                        'name' => mb_substr($name, 0, 180), 'slug' => mb_substr($finalSlug, 0, 220), 'category_id' => $categoryId,
                        'short_description' => $shortDescription, 'content_html' => $contentHtml, 'image_url' => mb_substr($imageUrl, 0, 255), 'cta_url' => mb_substr($ctaUrl, 0, 255),
                        'sort_order' => $sortOrder, 'is_active' => $isActive,
                    ]);
                }
                return [$meta['item_label'] . ' created.', ''];
            }

            if ($module === 'product') {
                db()->prepare("UPDATE {$itemTable} SET name=:name, slug=:slug, category_id=:category_id, short_description=:short_description, content_html=:content_html, image_url=:image_url, icon_url=:icon_url, cta_url=:cta_url, sort_order=:sort_order, is_active=:is_active WHERE id=:id")->execute([
                    'id' => $id, 'name' => mb_substr($name, 0, 180), 'slug' => mb_substr($finalSlug, 0, 220), 'category_id' => $categoryId,
                    'short_description' => $shortDescription, 'content_html' => $contentHtml, 'image_url' => mb_substr($imageUrl, 0, 255), 'icon_url' => mb_substr($iconUrl, 0, 255), 'cta_url' => mb_substr($ctaUrl, 0, 255),
                    'sort_order' => $sortOrder, 'is_active' => $isActive,
                ]);
            } else {
                db()->prepare("UPDATE {$itemTable} SET name=:name, slug=:slug, category_id=:category_id, short_description=:short_description, content_html=:content_html, image_url=:image_url, cta_url=:cta_url, sort_order=:sort_order, is_active=:is_active WHERE id=:id")->execute([
                    'id' => $id, 'name' => mb_substr($name, 0, 180), 'slug' => mb_substr($finalSlug, 0, 220), 'category_id' => $categoryId,
                    'short_description' => $shortDescription, 'content_html' => $contentHtml, 'image_url' => mb_substr($imageUrl, 0, 255), 'cta_url' => mb_substr($ctaUrl, 0, 255),
                    'sort_order' => $sortOrder, 'is_active' => $isActive,
                ]);
            }
            return [$meta['item_label'] . ' updated.', ''];
        }

        if ($action === 'delete_item') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Invalid item id.');
            db()->prepare("DELETE FROM {$itemTable} WHERE id=:id")->execute(['id' => $id]);
            return [$meta['item_label'] . ' deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
