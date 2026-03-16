<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/blog_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = blog_handle_post(['create_category', 'update_category', 'delete_category']);
$categories = blog_get_categories();

ob_start();
?>
<h2 class="h4 mb-3">Blog Categories</h2>
<p class="text-muted">Create and manage blog categories.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Add Category</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="create_category">
    <div class="col-md-4"><label class="form-label">Category Name</label><input class="form-control" name="name" required></div>
    <div class="col-md-3"><label class="form-label">Slug (optional)</label><input class="form-control" name="slug"></div>
    <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
    <div class="col-md-2 d-flex align-items-end"><label class="form-check-label"><input type="checkbox" name="is_active" checked> Active</label></div>
    <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success w-100" type="submit">Add</button></div>
  </form>
</div>

<?php foreach ($categories as $category): ?>
  <form method="post" class="row g-2 align-items-end border rounded p-3 mb-2">
    <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
    <div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e((string)$category['name']) ?>" required></div>
    <div class="col-md-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e((string)$category['slug']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)$category['sort_order'] ?>"></div>
    <div class="col-md-1"><label class="form-check-label"><input type="checkbox" name="is_active" <?= (int)$category['is_active'] === 1 ? 'checked' : '' ?>> Active</label></div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary btn-sm" type="submit" name="action" value="update_category">Save</button>
      <button class="btn btn-danger btn-sm" type="submit" name="action" value="delete_category" onclick="return confirm('Delete this category?');">Del</button>
    </div>
  </form>
<?php endforeach; ?>
<?php
admin_render('Blog Categories', 'blog_categories', (string)ob_get_clean());
