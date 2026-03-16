<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/pricing_helpers.php';

require_roles(['admin', 'super_admin']);
[$message, $error] = pricing_handle_post(['delete_plan', 'update_settings']);
$settings = pricing_get_settings();
$plans = pricing_get_plans();

ob_start();
?>
<h2 class="h4 mb-3">All Pricing Plans</h2>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<div class="border rounded p-3 mb-4">
  <h3 class="h5">Section Content</h3>
  <form method="post" class="row g-2">
    <input type="hidden" name="action" value="update_settings">
    <div class="col-md-6"><label class="form-label">Section Title</label><input class="form-control" name="section_title" value="<?= e((string)$settings['section_title']) ?>" required></div>
    <div class="col-md-12"><label class="form-label">Section Description</label><textarea class="form-control" rows="3" name="section_description"><?= e((string)$settings['section_description']) ?></textarea></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Save</button></div>
  </form>
</div>

<div class="table-responsive border rounded">
  <table class="table table-striped align-middle mb-0">
    <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Price</th><th>Style</th><th>Popular</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$plans): ?><tr><td colspan="8" class="text-center text-muted py-4">No plans found.</td></tr><?php endif; ?>
      <?php foreach ($plans as $plan): ?>
        <tr>
          <td><?= (int)$plan['id'] ?></td>
          <td><?= e((string)$plan['name']) ?></td>
          <td><?= e((string)$plan['price_label']) ?> <small class="text-muted"><?= e((string)$plan['price_suffix']) ?></small></td>
          <td><?= e((string)$plan['card_style']) ?></td>
          <td><?= (int)$plan['is_popular'] === 1 ? 'Yes' : 'No' ?></td>
          <td><?= (int)$plan['is_active'] === 1 ? 'Active' : 'Inactive' ?></td>
          <td><?= (int)$plan['plan_order'] ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="pricing-edit.php?id=<?= (int)$plan['id'] ?>">Edit</a>
            <form method="post" class="d-inline"><input type="hidden" name="id" value="<?= (int)$plan['id'] ?>"><button class="btn btn-sm btn-danger" type="submit" name="action" value="delete_plan" onclick="return confirm('Delete this plan?');">Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
admin_render('All Pricing Plans', 'pricing_list', (string)ob_get_clean());
