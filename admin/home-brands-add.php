<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_brand_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = home_brands_handle_post(['create_brand']);

ob_start();
?>
<h2 class="h4 mb-3">Add New Brand</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-3 border rounded p-3">
  <div class="col-md-4">
    <label class="form-label">Brand Name</label>
    <input class="form-control" name="name" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Upload Logo</label>
    <input class="form-control" type="file" name="image_file" accept=".png,.jpg,.jpeg,.webp,.svg,.gif">
  </div>
  <div class="col-md-4">
    <label class="form-label">Image URL</label>
    <input class="form-control" name="image_url" placeholder="assets/img/brand-11.svg">
  </div>
  <div class="col-md-6">
    <label class="form-label">Hyperlink URL</label>
    <input class="form-control" name="target_url" value="#">
  </div>
  <div class="col-md-2">
    <label class="form-label">Order</label>
    <input class="form-control" type="number" name="sort_order" value="0">
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <label><input type="checkbox" name="is_active" checked> Active</label>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary" type="submit" name="action" value="create_brand">Save</button>
    <a class="btn btn-outline-secondary" href="home-brands-list.php">Back</a>
  </div>
</form>
<?php
admin_render('Add New Brand', 'home_brands_add', (string) ob_get_clean());
