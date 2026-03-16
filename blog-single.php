<?php
declare(strict_types=1);

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '') {
    http_response_code(404);
    exit('Post not found.');
}

header('Location: blog-details.php?slug=' . rawurlencode($slug), true, 302);
exit;
