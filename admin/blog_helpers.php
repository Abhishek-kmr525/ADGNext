<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';

function blog_slugify(string $text): string
{
    $text = trim(mb_strtolower($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

function blog_unique_slug(string $table, string $baseSlug, int $ignoreId = 0): string
{
    $slug = $baseSlug;
    $i = 2;

    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug = :slug";
        $params = ['slug' => $slug];
        if ($ignoreId > 0) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if ((int)$stmt->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $baseSlug . '-' . $i;
        $i++;
    }
}

function blog_category_name_by_id(int $categoryId): string
{
    $stmt = db()->prepare('SELECT name FROM blog_categories WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $categoryId]);
    $name = $stmt->fetchColumn();
    if (!$name) {
        throw new RuntimeException('Selected category not found.');
    }
    return (string)$name;
}

function blog_get_settings(): array
{
    $settings = db()->query('SELECT page_heading_title, page_heading_subtitle, section_title, section_description FROM blog_settings WHERE id=1 LIMIT 1')->fetch();
    if (!$settings) {
        return [
            'page_heading_title' => 'Our Blog',
            'page_heading_subtitle' => 'Home / Blog',
            'section_title' => 'Insights for the Modern Enterprise',
            'section_description' => 'ERP best practices, industry trends, product updates, and expert perspectives.',
        ];
    }
    return $settings;
}

function blog_get_categories(): array
{
    return db()->query('SELECT id, name, slug, sort_order, is_active FROM blog_categories ORDER BY sort_order ASC, name ASC')->fetchAll();
}

function blog_get_active_categories(): array
{
    $cats = blog_get_categories();
    return array_values(array_filter($cats, static fn($c) => (int)$c['is_active'] === 1));
}

function blog_get_posts(): array
{
    return db()->query('SELECT p.id, p.title, p.slug, p.category_id, COALESCE(c.name, p.category) AS category_name, p.author_name, p.published_on, p.image_url, p.excerpt, p.content_html, p.post_order, p.is_active FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id ORDER BY p.post_order ASC, p.published_on DESC, p.id DESC')->fetchAll();
}

function blog_handle_post(array $allowedActions): array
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
            $headingTitle = trim((string)($_POST['page_heading_title'] ?? ''));
            $headingSubtitle = trim((string)($_POST['page_heading_subtitle'] ?? ''));
            $sectionTitle = trim((string)($_POST['section_title'] ?? ''));
            $sectionDescription = trim((string)($_POST['section_description'] ?? ''));
            if ($headingTitle === '' || $sectionTitle === '') {
                throw new RuntimeException('Heading title and section title are required.');
            }
            db()->prepare('UPDATE blog_settings SET page_heading_title=:page_heading_title, page_heading_subtitle=:page_heading_subtitle, section_title=:section_title, section_description=:section_description WHERE id=1')->execute([
                'page_heading_title' => mb_substr($headingTitle, 0, 180),
                'page_heading_subtitle' => mb_substr($headingSubtitle, 0, 255),
                'section_title' => mb_substr($sectionTitle, 0, 180),
                'section_description' => $sectionDescription,
            ]);
            return ['Blog page settings updated.', ''];
        }

        if ($action === 'create_category') {
            $name = trim((string)($_POST['name'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($name === '') {
                throw new RuntimeException('Category name is required.');
            }
            $baseSlug = blog_slugify($slugInput !== '' ? $slugInput : $name);
            $finalSlug = blog_unique_slug('blog_categories', $baseSlug);
            db()->prepare('INSERT INTO blog_categories (name, slug, sort_order, is_active) VALUES (:name,:slug,:sort_order,:is_active)')->execute([
                'name' => mb_substr($name, 0, 120),
                'slug' => mb_substr($finalSlug, 0, 140),
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            return ['Category created.', ''];
        }

        if ($action === 'update_category') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim((string)($_POST['name'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($id <= 0 || $name === '') {
                throw new RuntimeException('Invalid category payload.');
            }
            $baseSlug = blog_slugify($slugInput !== '' ? $slugInput : $name);
            $finalSlug = blog_unique_slug('blog_categories', $baseSlug, $id);
            db()->prepare('UPDATE blog_categories SET name=:name, slug=:slug, sort_order=:sort_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'name' => mb_substr($name, 0, 120),
                'slug' => mb_substr($finalSlug, 0, 140),
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ]);
            db()->prepare('UPDATE blog_posts SET category = :name WHERE category_id = :id')->execute([
                'name' => mb_substr($name, 0, 120),
                'id' => $id,
            ]);
            return ['Category updated.', ''];
        }

        if ($action === 'delete_category') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid category id.');
            }
            $countStmt = db()->prepare('SELECT COUNT(*) FROM blog_posts WHERE category_id = :id');
            $countStmt->execute(['id' => $id]);
            if ((int)$countStmt->fetchColumn() > 0) {
                throw new RuntimeException('Cannot delete category with assigned posts. Reassign posts first.');
            }
            db()->prepare('DELETE FROM blog_categories WHERE id = :id')->execute(['id' => $id]);
            return ['Category deleted.', ''];
        }

        if ($action === 'create_post') {
            $title = trim((string)($_POST['title'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $author = trim((string)($_POST['author_name'] ?? 'ADGNext Team'));
            $publishedOn = (string)($_POST['published_on'] ?? '');
            $imageUrl = trim((string)($_POST['image_url'] ?? ''));
            $excerpt = trim((string)($_POST['excerpt'] ?? ''));
            $contentHtml = trim((string)($_POST['content_html'] ?? ''));
            $postOrder = (int)($_POST['post_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($title === '' || $publishedOn === '' || $imageUrl === '' || $categoryId <= 0) {
                throw new RuntimeException('Title, category, published date, and image URL are required.');
            }
            $categoryName = blog_category_name_by_id($categoryId);
            $baseSlug = blog_slugify($slugInput !== '' ? $slugInput : $title);
            $finalSlug = blog_unique_slug('blog_posts', $baseSlug);
            db()->prepare('INSERT INTO blog_posts (title, slug, category_id, category, author_name, published_on, image_url, excerpt, content_html, post_order, is_active) VALUES (:title,:slug,:category_id,:category,:author_name,:published_on,:image_url,:excerpt,:content_html,:post_order,:is_active)')->execute([
                'title' => mb_substr($title, 0, 220),
                'slug' => mb_substr($finalSlug, 0, 220),
                'category_id' => $categoryId,
                'category' => mb_substr($categoryName, 0, 120),
                'author_name' => mb_substr($author, 0, 120),
                'published_on' => $publishedOn,
                'image_url' => mb_substr($imageUrl, 0, 255),
                'excerpt' => $excerpt,
                'content_html' => $contentHtml,
                'post_order' => $postOrder,
                'is_active' => $isActive,
            ]);
            return ['Blog post created.', ''];
        }

        if ($action === 'update_post') {
            $id = (int)($_POST['id'] ?? 0);
            $title = trim((string)($_POST['title'] ?? ''));
            $slugInput = trim((string)($_POST['slug'] ?? ''));
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $author = trim((string)($_POST['author_name'] ?? 'ADGNext Team'));
            $publishedOn = (string)($_POST['published_on'] ?? '');
            $imageUrl = trim((string)($_POST['image_url'] ?? ''));
            $excerpt = trim((string)($_POST['excerpt'] ?? ''));
            $contentHtml = trim((string)($_POST['content_html'] ?? ''));
            $postOrder = (int)($_POST['post_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            if ($id <= 0 || $title === '' || $publishedOn === '' || $imageUrl === '' || $categoryId <= 0) {
                throw new RuntimeException('Invalid post payload.');
            }
            $categoryName = blog_category_name_by_id($categoryId);
            $baseSlug = blog_slugify($slugInput !== '' ? $slugInput : $title);
            $finalSlug = blog_unique_slug('blog_posts', $baseSlug, $id);
            db()->prepare('UPDATE blog_posts SET title=:title, slug=:slug, category_id=:category_id, category=:category, author_name=:author_name, published_on=:published_on, image_url=:image_url, excerpt=:excerpt, content_html=:content_html, post_order=:post_order, is_active=:is_active WHERE id=:id')->execute([
                'id' => $id,
                'title' => mb_substr($title, 0, 220),
                'slug' => mb_substr($finalSlug, 0, 220),
                'category_id' => $categoryId,
                'category' => mb_substr($categoryName, 0, 120),
                'author_name' => mb_substr($author, 0, 120),
                'published_on' => $publishedOn,
                'image_url' => mb_substr($imageUrl, 0, 255),
                'excerpt' => $excerpt,
                'content_html' => $contentHtml,
                'post_order' => $postOrder,
                'is_active' => $isActive,
            ]);
            return ['Blog post updated.', ''];
        }

        if ($action === 'delete_post') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new RuntimeException('Invalid post id.');
            }
            db()->prepare('DELETE FROM blog_posts WHERE id = :id')->execute(['id' => $id]);
            return ['Blog post deleted.', ''];
        }

        throw new RuntimeException('Invalid action.');
    } catch (Throwable $e) {
        return ['', $e->getMessage()];
    }
}
