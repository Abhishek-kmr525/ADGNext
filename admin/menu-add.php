<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/menu_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = menu_handle_post(['create']);

ob_start();
?>
<h2 class="h4 mb-3">Add New Menu Item</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="create">
  <div class="col-md-3"><label class="form-label">Label</label><input class="form-control" name="label" required></div>
  <div class="col-md-3"><label class="form-label">URL</label><input class="form-control" name="href" placeholder="product.html" required></div>
  <div class="col-md-2"><label class="form-label">Location</label><select class="form-select" name="location" required><option value="header">Header</option><option value="footer">Footer</option></select></div>
  <div class="col-md-2"><label class="form-label">Section</label><select class="form-select" name="section_key"><option value="">No Section</option><option value="products">Products</option><option value="company">Company</option><option value="support">Support</option></select></div>
  <div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="menu_order" value="0"></div>
  <div class="col-md-1 d-flex align-items-end"><label><input type="checkbox" name="is_active" checked> Active</label></div>
  <div class="col-12"><button class="btn btn-success" type="submit">Create</button></div>
</form>
<?php
admin_render('Add Menu Item', 'menu_add', (string)ob_get_clean());
