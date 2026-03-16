<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/blog_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = blog_handle_post(['delete_post', 'update_settings']);
$settings = blog_get_settings();
$posts = blog_get_posts();

ob_start();
?>
<h2 class="h4 mb-3">All Blogs</h2>
<p class="text-muted">List view of all blog posts.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Blog Page Settings</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-6"><label class="form-label">Hero Title</label><input class="form-control" name="page_heading_title" value="<?= e((string)$settings['page_heading_title']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Hero Subtitle</label><input class="form-control" name="page_heading_subtitle" value="<?= e((string)$settings['page_heading_subtitle']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Section Title</label><input class="form-control" name="section_title" value="<?= e((string)$settings['section_title']) ?>" required></div>
    <div class="col-md-12"><label class="form-label">Section Description</label><textarea class="form-control" rows="3" name="section_description"><?= e((string)$settings['section_description']) ?></textarea></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Save Settings</button></div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Author</th>
        <th>Date</th>
        <th>Status</th>
        <th>Order</th>
        <th style="min-width: 240px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$posts): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No blog posts found.</td></tr>
      <?php endif; ?>
      <?php foreach ($posts as $post): ?>
        <tr>
          <td><?= (int)$post['id'] ?></td>
          <td>
            <strong><?= e((string)$post['title']) ?></strong><br>
            <small class="text-muted">Slug: <?= e((string)$post['slug']) ?></small>
          </td>
          <td><?= e((string)$post['category_name']) ?></td>
          <td><?= e((string)$post['author_name']) ?></td>
          <td><?= e((string)$post['published_on']) ?></td>
          <td>
            <?php if ((int)$post['is_active'] === 1): ?>
              <span class="badge text-bg-success">Active</span>
            <?php else: ?>
              <span class="badge text-bg-secondary">Draft</span>
            <?php endif; ?>
          </td>
          <td><?= (int)$post['post_order'] ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="blog-edit.php?id=<?= (int)$post['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-outline-secondary" href="../blog-details.php?slug=<?= e((string)$post['slug']) ?>" target="_blank">View</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_post" onclick="return confirm('Delete this blog post?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('All Blogs', 'blog_list', (string)ob_get_clean());
