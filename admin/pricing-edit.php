<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/pricing_helpers.php';

require_roles(['admin', 'super_admin']);
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) { http_response_code(400); exit('Invalid plan id.'); }
[$message, $error] = pricing_handle_post(['update_plan']);

$stmt = db()->prepare('SELECT id, name, price_label, price_suffix, short_description, icon_class, button_label, button_href, card_style, is_popular, plan_order, is_active FROM pricing_plans WHERE id=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$plan = $stmt->fetch();
if (!$plan) { http_response_code(404); exit('Plan not found.'); }

$featureRows = db()->prepare('SELECT feature_text, is_included FROM pricing_plan_features WHERE plan_id=:id ORDER BY feature_order ASC, id ASC');
$featureRows->execute(['id' => $id]);
$included = [];
$excluded = [];
foreach ($featureRows->fetchAll() as $f) {
    if ((int)$f['is_included'] === 1) $included[] = (string)$f['feature_text']; else $excluded[] = (string)$f['feature_text'];
}

ob_start();
?>
<h2 class="h4 mb-3">Edit Pricing Plan</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="id" value="<?= (int)$plan['id'] ?>">
  <div class="col-md-3"><label class="form-label">Plan Name</label><input class="form-control" name="name" value="<?= e((string)$plan['name']) ?>" required></div>
  <div class="col-md-2"><label class="form-label">Price</label><input class="form-control" name="price_label" value="<?= e((string)$plan['price_label']) ?>" required></div>
  <div class="col-md-2"><label class="form-label">Price Suffix</label><input class="form-control" name="price_suffix" value="<?= e((string)$plan['price_suffix']) ?>"></div>
  <div class="col-md-2"><label class="form-label">Icon Class</label><input class="form-control" name="icon_class" value="<?= e((string)$plan['icon_class']) ?>"></div>
  <div class="col-md-1"><label class="form-label">Order</label><input class="form-control" type="number" name="plan_order" value="<?= (int)$plan['plan_order'] ?>"></div>
  <div class="col-md-2"><label class="form-label">Card Style</label><select class="form-select" name="card_style"><option value="mint" <?= $plan['card_style']==='mint'?'selected':'' ?>>Mint</option><option value="light" <?= $plan['card_style']==='light'?'selected':'' ?>>Light</option></select></div>
  <div class="col-md-3"><label class="form-label">Button Label</label><input class="form-control" name="button_label" value="<?= e((string)$plan['button_label']) ?>"></div>
  <div class="col-md-3"><label class="form-label">Button Link</label><input class="form-control" name="button_href" value="<?= e((string)$plan['button_href']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Short Description</label><input class="form-control" name="short_description" value="<?= e((string)$plan['short_description']) ?>"></div>
  <div class="col-md-6 d-flex align-items-end gap-3"><label><input type="checkbox" name="is_popular" <?= (int)$plan['is_popular']===1?'checked':'' ?>> Most Popular</label><label><input type="checkbox" name="is_active" <?= (int)$plan['is_active']===1?'checked':'' ?>> Active</label></div>
  <div class="col-md-6"><label class="form-label">Included Features</label><textarea class="form-control" rows="6" name="included_features"><?= e(implode("\n", $included)) ?></textarea></div>
  <div class="col-md-6"><label class="form-label">Excluded Features</label><textarea class="form-control" rows="6" name="excluded_features"><?= e(implode("\n", $excluded)) ?></textarea></div>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit" name="action" value="update_plan">Save</button><a class="btn btn-outline-secondary" href="pricing-list.php">Back</a></div>
</form>
<?php
admin_render('Edit Pricing Plan', 'pricing_list', (string)ob_get_clean());
