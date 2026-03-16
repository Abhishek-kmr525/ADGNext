<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/blog_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = blog_handle_post(['create_post']);
$activeCategories = blog_get_active_categories();

ob_start();
?>
<h2 class="h4 mb-3">Add New Blog</h2>
<p class="text-muted">Create a new blog post with category, content, and image.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3">
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="create_post">
    <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" required></div>
    <div class="col-md-3"><label class="form-label">Slug (optional)</label><input class="form-control" name="slug" placeholder="auto-from-title"></div>
    <div class="col-md-2">
      <label class="form-label">Category</label>
      <select class="form-select" name="category_id" required>
        <option value="">Select category</option>
        <?php foreach ($activeCategories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>"><?= e((string)$cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3"><label class="form-label">Author</label><input class="form-control" name="author_name" value="ADGNext Team"></div>
    <div class="col-md-2"><label class="form-label">Published On</label><input class="form-control" type="date" name="published_on" required></div>
    <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="post_order" value="0"></div>
    <div class="col-md-6"><label class="form-label">Image URL</label><input class="form-control" name="image_url" value="assets/img/post-img-7.jpg" required></div>
    <div class="col-md-2 d-flex align-items-end"><label class="form-check-label"><input type="checkbox" name="is_active" checked> Active</label></div>
    <div class="col-md-12"><label class="form-label">Excerpt</label><textarea class="form-control" rows="3" name="excerpt"></textarea></div>
    <div class="col-md-12"><label class="form-label">Full Content (HTML)</label><textarea class="form-control" rows="8" name="content_html"><p>Write your full blog content here.</p></textarea></div>
    <div class="col-12"><button class="btn btn-success" type="submit">Publish Blog</button></div>
  </form>
</div>
<?php
admin_render('Add New Blog', 'blog_add', (string)ob_get_clean());
