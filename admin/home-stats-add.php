<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/home_stats_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = home_stats_handle_post(['create_stat']);

ob_start();
?>
<h2 class="h4 mb-3">Add Homepage Stat</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="row g-2 border rounded p-3">
  <input type="hidden" name="action" value="create_stat">
  <div class="col-md-6"><label class="form-label">Label</label><input class="form-control" name="label" required></div>
  <div class="col-md-3"><label class="form-label">Value</label><input class="form-control" name="stat_value" placeholder="200" required></div>
  <div class="col-md-3"><label class="form-label">Suffix</label><input class="form-control" name="suffix" value="+"></div>
  <div class="col-md-3"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" value="0"></div>
  <div class="col-md-3 d-flex align-items-end"><label><input type="checkbox" name="is_active" checked> Active</label></div>
  <div class="col-12"><button class="btn btn-success" type="submit">Create Stat</button></div>
</form>
<?php
admin_render('Add Homepage Stat', 'home_stats_add', (string) ob_get_clean());
