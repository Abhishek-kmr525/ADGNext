<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_brand_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = home_brands_handle_post(['delete_brand', 'update_settings']);
$settings = home_brands_get_settings();
$items = home_brands_get_items();

ob_start();
?>
<h2 class="h4 mb-3">Trusted Brands</h2>
<p class="text-muted">Manage the homepage logo strip, images, order, and hyperlinks.</p>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Section Content</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-10">
      <label class="form-label">Section Text</label>
      <input class="form-control" name="section_text" value="<?= e((string)$settings['section_text']) ?>" required>
    </div>
    <div class="col-md-2 d-flex align-items-end">
      <button class="btn btn-primary w-100" type="submit">Save</button>
    </div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light">
      <tr><th>ID</th><th>Logo</th><th>Name</th><th>Link</th><th>Order</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (!$items): ?><tr><td colspan="7" class="text-center text-muted py-4">No brands found.</td></tr><?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?php if ((string)$item['image_url'] !== ''): ?><img src="../<?= e((string)$item['image_url']) ?>" alt="<?= e((string)$item['name']) ?>" style="max-width:120px;max-height:34px;"><?php endif; ?></td>
          <td><?= e((string)$item['name']) ?></td>
          <td><code><?= e((string)$item['target_url']) ?></code></td>
          <td><?= (int)$item['sort_order'] ?></td>
          <td><?= (int)$item['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="home-brands-edit.php?id=<?= (int)$item['id'] ?>">Edit</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_brand" onclick="return confirm('Delete this brand?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('Trusted Brands', 'home_brands_list', (string) ob_get_clean());
