<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $settings = db()->query('SELECT page_heading_title, page_heading_subtitle, section_title, section_description FROM blog_settings WHERE id = 1 LIMIT 1')->fetch();
    if (!$settings) {
        $settings = [
            'page_heading_title' => 'Our Blog',
            'page_heading_subtitle' => 'Home / Blog',
            'section_title' => 'Insights for the Modern Enterprise',
            'section_description' => 'ERP best practices, industry trends, product updates, and expert perspectives.',
        ];
    }

    $posts = db()->query('
        SELECT
          p.id,
          p.title,
          p.slug,
          COALESCE(c.name, p.category) AS category,
          p.author_name,
          p.published_on,
          p.image_url,
          p.excerpt
        FROM blog_posts p
        LEFT JOIN blog_categories c ON c.id = p.category_id
        WHERE p.is_active = 1
        ORDER BY p.post_order ASC, p.published_on DESC, p.id DESC
    ')->fetchAll();

    echo json_encode([
        'settings' => $settings,
        'posts' => $posts,
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Failed to load blog data.',
    ]);
}
