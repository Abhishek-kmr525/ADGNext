<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/pricing_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = pricing_handle_post(['create_plan']);

ob_start();
?>
<h2 class="h4 mb-3">Add New Pricing Plan</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="create_plan">
  <div class="col-md-3"><label class="form-label">Plan Name</label><input class="form-control" name="name" required></div>
  <div class="col-md-2"><label class="form-label">Price</label><input class="form-control" name="price_label" placeholder="$39" required></div>
  <div class="col-md-2"><label class="form-label">Price Suffix</label><input class="form-control" name="price_suffix" value="Per User/Month"></div>
  <div class="col-md-2"><label class="form-label">Icon Class</label><input class="form-control" name="icon_class" value="fa-regular fa-gem"></div>
  <div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="plan_order" value="0"></div>
  <div class="col-md-2"><label class="form-label">Card Style</label><select class="form-select" name="card_style"><option value="mint">Mint</option><option value="light">Light</option></select></div>
  <div class="col-md-3"><label class="form-label">Button Label</label><input class="form-control" name="button_label" value="Get Started"></div>
  <div class="col-md-3"><label class="form-label">Button Link</label><input class="form-control" name="button_href" value="contact.html"></div>
  <div class="col-md-6"><label class="form-label">Short Description</label><input class="form-control" name="short_description"></div>
  <div class="col-md-6 d-flex align-items-end gap-3"><label><input type="checkbox" name="is_popular"> Most Popular</label><label><input type="checkbox" name="is_active" checked> Active</label></div>
  <div class="col-md-6"><label class="form-label">Included Features (line by line)</label><textarea class="form-control" rows="6" name="included_features"></textarea></div>
  <div class="col-md-6"><label class="form-label">Excluded Features (line by line)</label><textarea class="form-control" rows="6" name="excluded_features"></textarea></div>
  <div class="col-12"><button class="btn btn-success" type="submit">Create Plan</button></div>
</form>
<?php
admin_render('Add Pricing Plan', 'pricing_add', (string)ob_get_clean());
