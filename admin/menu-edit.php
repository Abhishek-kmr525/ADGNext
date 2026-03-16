<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/menu_helpers.php';

require_roles(['admin', 'super_admin']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit('Invalid menu id.'); }
[$message, $error] = menu_handle_post(['update']);

$stmt = db()->prepare('SELECT id, label, href, location, section_key, menu_order, is_active FROM menu_items WHERE id=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();
if (!$item) { http_response_code(404); exit('Menu item not found.'); }

ob_start();
?>
<h2 class="h4 mb-3">Edit Menu Item</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <div class="col-md-3"><label class="form-label">Label</label><input class="form-control" name="label" value="<?= e((string)$item['label']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">URL</label><input class="form-control" name="href" value="<?= e((string)$item['href']) ?>" required></div>
  <div class="col-md-2"><label class="form-label">Location</label><select class="form-select" name="location" required><option value="header" <?= $item['location']==='header'?'selected':'' ?>>Header</option><option value="footer" <?= $item['location']==='footer'?'selected':'' ?>>Footer</option></select></div>
  <div class="col-md-2"><label class="form-label">Section</label><select class="form-select" name="section_key"><option value="" <?= empty($item['section_key'])?'selected':'' ?>>No Section</option><option value="products" <?= $item['section_key']==='products'?'selected':'' ?>>Products</option><option value="company" <?= $item['section_key']==='company'?'selected':'' ?>>Company</option><option value="support" <?= $item['section_key']==='support'?'selected':'' ?>>Support</option></select></div>
  <div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="menu_order" value="<?= (int)$item['menu_order'] ?>"></div>
  <div class="col-md-1 d-flex align-items-end"><label><input type="checkbox" name="is_active" <?= (int)$item['is_active']===1?'checked':'' ?>> Active</label></div>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit" name="action" value="update">Save</button><a class="btn btn-outline-secondary" href="menu-list.php">Back</a></div>
</form>
<?php
admin_render('Edit Menu Item', 'menu_list', (string)ob_get_clean());
