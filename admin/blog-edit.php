<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/blog_helpers.php';

require_roles(['admin', 'super_admin']);

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid blog id.');
}

[$message, $error] = blog_handle_post(['update_post']);
$categories = blog_get_categories();

$stmt = db()->prepare('SELECT p.id, p.title, p.slug, p.category_id, COALESCE(c.name, p.category) AS category_name, p.author_name, p.published_on, p.image_url, p.excerpt, p.content_html, p.post_order, p.is_active FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE p.id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    exit('Blog post not found.');
}

ob_start();
?>
<h2 class="h4 mb-3">Edit Blog</h2>
<p class="text-muted">Update blog content, category, image, and metadata.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="border rounded p-3">
  <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
  <div class="row g-2">
    <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= e((string)$post['title']) ?>" required></div>
    <div class="col-md-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e((string)$post['slug']) ?>"></div>
    <div class="col-md-2">
      <label class="form-label">Category</label>
      <select class="form-select" name="category_id" required>
        <option value="">Select category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>" <?= (int)$post['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>><?= e((string)$cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><label class="form-label">Author</label><input class="form-control" name="author_name" value="<?= e((string)$post['author_name']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Published On</label><input class="form-control" type="date" name="published_on" value="<?= e((string)$post['published_on']) ?>" required></div>
    <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="post_order" value="<?= (int)$post['post_order'] ?>"></div>
    <div class="col-md-6"><label class="form-label">Image URL</label><input class="form-control" name="image_url" value="<?= e((string)$post['image_url']) ?>" required></div>
    <div class="col-md-2 d-flex align-items-end"><label class="form-check-label"><input type="checkbox" name="is_active" <?= (int)$post['is_active'] === 1 ? 'checked' : '' ?>> Active</label></div>
    <div class="col-md-12"><label class="form-label">Excerpt</label><textarea class="form-control" rows="3" name="excerpt"><?= e((string)$post['excerpt']) ?></textarea></div>
    <div class="col-md-12"><label class="form-label">Full Content (HTML)</label><textarea class="form-control" rows="8" name="content_html"><?= e((string)$post['content_html']) ?></textarea></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary" type="submit" name="action" value="update_post">Update Post</button>
      <a class="btn btn-outline-secondary" href="blog-list.php">Back to All Blogs</a>
      <a class="btn btn-outline-dark" href="../blog-details.php?slug=<?= e((string)$post['slug']) ?>" target="_blank">View Live</a>
    </div>
  </div>
</form>
<?php
admin_render('Edit Blog', 'blog_list', (string)ob_get_clean());
