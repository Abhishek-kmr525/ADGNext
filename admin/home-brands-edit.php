<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_brand_helpers.php';

require_roles(['admin', 'super_admin']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid brand id.');
}

[$message, $error] = home_brands_handle_post(['update_brand']);
$stmt = db()->prepare('SELECT id, name, image_url, target_url, sort_order, is_active FROM home_brands WHERE id=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();
if (!$item) {
    http_response_code(404);
    exit('Brand not found.');
}

ob_start();
?>
<h2 class="h4 mb-3">Edit Brand</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="row g-3 border rounded p-3">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <div class="col-md-4">
    <label class="form-label">Brand Name</label>
    <input class="form-control" name="name" value="<?= e((string)$item['name']) ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Upload New Logo</label>
    <input class="form-control" type="file" name="image_file" accept=".png,.jpg,.jpeg,.webp,.svg,.gif">
  </div>
  <div class="col-md-4">
    <label class="form-label">Image URL</label>
    <input class="form-control" name="image_url" value="<?= e((string)$item['image_url']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Hyperlink URL</label>
    <input class="form-control" name="target_url" value="<?= e((string)$item['target_url']) ?>">
  </div>
  <div class="col-md-2">
    <label class="form-label">Order</label>
    <input class="form-control" type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>">
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <label><input type="checkbox" name="is_active" <?= (int)$item['is_active'] === 1 ? 'checked' : '' ?>> Active</label>
  </div>
  <div class="col-12">
    <?php if ((string)$item['image_url'] !== ''): ?>
      <img src="../<?= e((string)$item['image_url']) ?>" alt="<?= e((string)$item['name']) ?>" style="max-width:180px;max-height:50px;">
    <?php endif; ?>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-primary" type="submit" name="action" value="update_brand">Save</button>
    <a class="btn btn-outline-secondary" href="home-brands-list.php">Back</a>
  </div>
</form>
<?php
admin_render('Edit Brand', 'home_brands_list', (string) ob_get_clean());
